<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supply;
use App\Models\SupplyItem;
use App\Models\Dealer;
use App\Models\GasType;
use App\Models\CylinderSize;
use App\Services\InventoryService;
use App\Services\LedgerService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SupplyController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $query = Supply::where('company_id', $companyId)->with(['dealer', 'items.gasType', 'items.cylinderSize'])->latest();

        if ($isDealer) {
            $query->where('dealer_id', $user->dealer_id);
        } elseif ($request->filled('dealer_id')) {
            $query->where('dealer_id', $request->dealer_id);
        }
        if ($request->filled('search')) {
            $query->where('dc_number', 'like', '%' . $request->search . '%');
        }

        $supplies = $query->paginate(20);
        $dealers = $isDealer 
            ? Dealer::where('id', $user->dealer_id)->get() 
            : Dealer::where('company_id', $companyId)->where('is_active', true)->get();

        return view('gas.supplies.index', compact('supplies', 'dealers', 'isDealer'));
    }

    public function create()
    {
        if (!empty(Auth::user()->dealer_id)) {
            abort(403, 'Delivery Challans (DC) are issued and dispatched by the Company Plant.');
        }

        $companyId = Auth::user()->company_id ?? 1;
        $dealers = Dealer::where('company_id', $companyId)->where('is_active', true)->get();
        $gasTypes = GasType::where('company_id', $companyId)->where('is_active', true)->get();
        $cylinderSizes = CylinderSize::where('company_id', $companyId)->where('is_active', true)->orderBy('sort_order')->get();
        
        $nextDc = 'DC-' . (Supply::where('company_id', $companyId)->max('id') + 3320);

        return view('gas.supplies.create', compact('dealers', 'gasTypes', 'cylinderSizes', 'nextDc'));
    }

    public function store(Request $request, InventoryService $inventoryService, LedgerService $ledgerService)
    {
        if (!empty(Auth::user()->dealer_id)) {
            abort(403, 'Delivery Challans (DC) are issued and dispatched by the Company Plant.');
        }

        $companyId = Auth::user()->company_id ?? 1;

        $validated = $request->validate([
            'dealer_id' => 'required|exists:dealers,id',
            'dc_number' => 'required|string|max:50',
            'date' => 'required|date',
            'payment_method' => 'required|in:credit,cash,cheque,bank_transfer',
            'paid_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.gas_type_id' => 'required|exists:gas_types,id',
            'items.*.cylinder_size_id' => 'required|exists:cylinder_sizes,id',
            'items.*.filled_qty_supplied' => 'required|integer|min:0',
            'items.*.empty_qty_returned' => 'nullable|integer|min:0',
            'items.*.unit_rate' => 'required|numeric|min:0',
            'items.*.volume_cum' => 'nullable|numeric|min:0',
            'items.*.weight_kg' => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated, $companyId, $inventoryService, $ledgerService) {
            $totalCylinders = 0;
            $totalVolume = 0;
            $totalWeight = 0;
            $subtotal = 0;

            foreach ($validated['items'] as $item) {
                $qty = (int) $item['filled_qty_supplied'];
                $rate = (float) $item['unit_rate'];
                $totalCylinders += $qty;
                $totalVolume += (float) ($item['volume_cum'] ?? 0) * $qty;
                $totalWeight += (float) ($item['weight_kg'] ?? 0) * $qty;
                $subtotal += ($qty * $rate);
            }

            $paidAmount = (float) ($validated['paid_amount'] ?? 0);

            $supply = Supply::create([
                'company_id' => $companyId,
                'dealer_id' => $validated['dealer_id'],
                'dc_number' => $validated['dc_number'],
                'date' => $validated['date'],
                'total_cylinders' => $totalCylinders,
                'total_volume_cum' => $totalVolume,
                'total_weight_kg' => $totalWeight,
                'subtotal' => $subtotal,
                'discount' => 0,
                'net_amount' => $subtotal,
                'paid_amount' => $paidAmount,
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            foreach ($validated['items'] as $itemData) {
                $qtySupplied = (int) $itemData['filled_qty_supplied'];
                $emptyReturned = (int) ($itemData['empty_qty_returned'] ?? 0);
                $rate = (float) $itemData['unit_rate'];
                $itemTotal = $qtySupplied * $rate;

                SupplyItem::create([
                    'supply_id' => $supply->id,
                    'gas_type_id' => $itemData['gas_type_id'],
                    'cylinder_size_id' => $itemData['cylinder_size_id'],
                    'filled_qty_supplied' => $qtySupplied,
                    'empty_qty_returned' => $emptyReturned,
                    'unit_rate' => $rate,
                    'volume_cum' => (float) ($itemData['volume_cum'] ?? 0),
                    'weight_kg' => (float) ($itemData['weight_kg'] ?? 0),
                    'total_amount' => $itemTotal,
                ]);

                // Inventory update for dealer warehouse
                $inventoryService->recordMovement(
                    $companyId,
                    $validated['dealer_id'],
                    $itemData['gas_type_id'],
                    $itemData['cylinder_size_id'],
                    'SUPPLY_IN',
                    [
                        'filled_change' => $qtySupplied,
                        'empty_change' => -$emptyReturned, // empties handed back to company
                    ],
                    'Supply',
                    $supply->id,
                    "Supply DC: {$supply->dc_number}",
                    Auth::id()
                );
            }

            // Post Supply to Company-Dealer Ledger
            $ledgerService->postCompanyLedger(
                $companyId,
                $validated['dealer_id'],
                $validated['date'],
                'SUPPLY_INVOICE',
                $supply->dc_number,
                $supply->id,
                "Gas Supply Delivered (DC #{$supply->dc_number} - {$totalCylinders} Cylinders)",
                $subtotal, // Debit increases dealer payable
                $paidAmount, // Credit if paid upfront
                $validated['notes'] ?? null,
                Auth::id()
            );

            return redirect()->route('supplies.show', $supply->id)->with('success', "Supply DC #{$supply->dc_number} saved and ledger updated!");
        });
    }

    public function show(Supply $supply)
    {
        $user = Auth::user();
        if (!empty($user->dealer_id) && $supply->dealer_id !== $user->dealer_id) {
            abort(403, 'Unauthorized access to delivery challan.');
        }

        $supply->load(['dealer', 'items.gasType', 'items.cylinderSize', 'company']);
        return view('gas.supplies.show', compact('supply'));
    }
}
