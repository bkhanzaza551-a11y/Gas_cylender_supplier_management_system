<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FillingOrder;
use App\Models\FillingOrderItem;
use App\Models\Dealer;
use App\Models\GasType;
use App\Models\CylinderSize;
use App\Services\InventoryService;
use App\Services\LedgerService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FillingOrderController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $query = FillingOrder::where('company_id', $companyId)->with(['dealer', 'items.gasType', 'items.cylinderSize'])->latest();

        if ($isDealer) {
            $query->where('dealer_id', $user->dealer_id);
        } elseif ($request->filled('dealer_id')) {
            $query->where('dealer_id', $request->dealer_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(20);
        $dealers = $isDealer 
            ? Dealer::where('id', $user->dealer_id)->get() 
            : Dealer::where('company_id', $companyId)->where('is_active', true)->get();

        return view('gas.filling_orders.index', compact('orders', 'dealers', 'isDealer'));
    }

    public function create()
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $dealers = $isDealer 
            ? Dealer::where('id', $user->dealer_id)->get() 
            : Dealer::where('company_id', $companyId)->where('is_active', true)->get();

        $gasTypes = GasType::where('company_id', $companyId)->where('is_active', true)->get();
        $cylinderSizes = CylinderSize::where('company_id', $companyId)->where('is_active', true)->orderBy('sort_order')->get();
        $nextRef = 'FIL-' . (FillingOrder::where('company_id', $companyId)->max('id') + 101);

        return view('gas.filling_orders.create', compact('dealers', 'gasTypes', 'cylinderSizes', 'nextRef', 'isDealer'));
    }

    public function store(Request $request, InventoryService $inventoryService)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        if ($isDealer) {
            $request->merge(['dealer_id' => $user->dealer_id]);
        }

        $validated = $request->validate([
            'dealer_id' => 'nullable|exists:dealers,id',
            'ref_number' => 'required|string|max:50',
            'order_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.gas_type_id' => 'required|exists:gas_types,id',
            'items.*.cylinder_size_id' => 'required|exists:cylinder_sizes,id',
            'items.*.sent_empty_qty' => 'required|integer|min:1',
            'items.*.unit_filling_charge' => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated, $companyId, $inventoryService) {
            $totalSent = 0;
            foreach ($validated['items'] as $item) {
                $totalSent += (int) $item['sent_empty_qty'];
            }

            $order = FillingOrder::create([
                'company_id' => $companyId,
                'dealer_id' => $validated['dealer_id'] ?? null,
                'ref_number' => $validated['ref_number'],
                'order_date' => $validated['order_date'],
                'status' => 'sent',
                'total_sent_empty' => $totalSent,
                'total_received_filled' => 0,
                'filling_charge_total' => 0,
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            foreach ($validated['items'] as $itemData) {
                $sentQty = (int) $itemData['sent_empty_qty'];
                $charge = (float) ($itemData['unit_filling_charge'] ?? 0);

                FillingOrderItem::create([
                    'filling_order_id' => $order->id,
                    'gas_type_id' => $itemData['gas_type_id'],
                    'cylinder_size_id' => $itemData['cylinder_size_id'],
                    'sent_empty_qty' => $sentQty,
                    'received_filled_qty' => 0,
                    'unit_filling_charge' => $charge,
                    'total_charge' => ($sentQty * $charge),
                ]);

                // Inventory: Decrease empty cylinders, increase at_company cylinders
                $inventoryService->recordMovement(
                    $companyId,
                    $validated['dealer_id'] ?? null,
                    $itemData['gas_type_id'],
                    $itemData['cylinder_size_id'],
                    'SEND_FILLING',
                    [
                        'empty_change' => -$sentQty,
                        'at_company_change' => $sentQty,
                    ],
                    'FillingOrder',
                    $order->id,
                    "Sent for refilling (Ref #{$order->ref_number})",
                    Auth::id()
                );
            }

            return redirect()->route('filling-orders.index')->with('success', "Cylinders dispatched for filling (Ref #{$order->ref_number})!");
        });
    }

    public function receive(Request $request, FillingOrder $fillingOrder, InventoryService $inventoryService, LedgerService $ledgerService)
    {
        $user = Auth::user();
        if (!empty($user->dealer_id) && $fillingOrder->dealer_id !== $user->dealer_id) {
            abort(403, 'Unauthorized access to refilling order.');
        }

        $validated = $request->validate([
            'received_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:filling_order_items,id',
            'items.*.received_qty' => 'required|integer|min:0',
            'items.*.unit_filling_charge' => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated, $fillingOrder, $inventoryService, $ledgerService) {
            $totalReceived = 0;
            $totalCharges = 0;

            foreach ($validated['items'] as $itemData) {
                $orderItem = FillingOrderItem::findOrFail($itemData['item_id']);
                $received = (int) $itemData['received_qty'];
                $charge = (float) ($itemData['unit_filling_charge'] ?? $orderItem->unit_filling_charge);

                $orderItem->received_filled_qty += $received;
                $orderItem->unit_filling_charge = $charge;
                $orderItem->total_charge = $orderItem->received_filled_qty * $charge;
                $orderItem->save();

                $totalReceived += $received;
                $totalCharges += ($received * $charge);

                // Inventory: Decrease at_company, Increase filled
                $inventoryService->recordMovement(
                    $fillingOrder->company_id,
                    $fillingOrder->dealer_id,
                    $orderItem->gas_type_id,
                    $orderItem->cylinder_size_id,
                    'RECEIVE_FILLING',
                    [
                        'at_company_change' => -$received,
                        'filled_change' => $received,
                    ],
                    'FillingOrder',
                    $fillingOrder->id,
                    "Received filled cylinders back (Ref #{$fillingOrder->ref_number})",
                    Auth::id()
                );
            }

            $fillingOrder->total_received_filled += $totalReceived;
            $fillingOrder->filling_charge_total += $totalCharges;
            $fillingOrder->received_date = $validated['received_date'];

            if ($fillingOrder->total_received_filled >= $fillingOrder->total_sent_empty) {
                $fillingOrder->status = 'completed';
            } else {
                $fillingOrder->status = 'partially_received';
            }
            $fillingOrder->save();

            if ($totalCharges > 0) {
                $ledgerService->postCompanyLedger(
                    $fillingOrder->company_id,
                    $fillingOrder->dealer_id,
                    $validated['received_date'],
                    'FILLING_CHARGE',
                    $fillingOrder->ref_number,
                    $fillingOrder->id,
                    "Refilling charges for {$totalReceived} cylinders (Ref #{$fillingOrder->ref_number})",
                    $totalCharges,
                    0,
                    'Filling order refilling service fee',
                    Auth::id()
                );
            }

            return redirect()->route('filling-orders.index')->with('success', 'Filled cylinders received and inventory updated successfully!');
        });
    }
}
