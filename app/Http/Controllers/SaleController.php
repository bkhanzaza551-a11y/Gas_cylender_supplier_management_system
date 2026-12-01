<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Customer;
use App\Models\Dealer;
use App\Models\GasType;
use App\Models\CylinderSize;
use App\Services\InventoryService;
use App\Services\LedgerService;
use App\Services\CylinderTrackingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $query = Sale::where('company_id', $companyId)->with(['customer', 'dealer', 'items.gasType', 'items.cylinderSize'])->latest();

        if ($isDealer) {
            $query->where('dealer_id', $user->dealer_id);
        }
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }
        if ($request->filled('search')) {
            $query->where('invoice_number', 'like', '%' . $request->search . '%');
        }

        $sales = $query->paginate(20);
        $customers = $isDealer 
            ? Customer::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->where('is_active', true)->get()
            : Customer::where('company_id', $companyId)->where('is_active', true)->get();

        return view('gas.sales.index', compact('sales', 'customers', 'isDealer'));
    }

    public function create()
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $customers = $isDealer 
            ? Customer::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->where('is_active', true)->get()
            : Customer::where('company_id', $companyId)->where('is_active', true)->get();

        $dealers = $isDealer 
            ? Dealer::where('id', $user->dealer_id)->get() 
            : Dealer::where('company_id', $companyId)->where('is_active', true)->get();

        $gasTypes = GasType::where('company_id', $companyId)->where('is_active', true)->get();
        $cylinderSizes = CylinderSize::where('company_id', $companyId)->where('is_active', true)->orderBy('sort_order')->get();
        
        $nextInv = 'INV-' . (Sale::where('company_id', $companyId)->max('id') + 5001);

        return view('gas.sales.create', compact('customers', 'dealers', 'gasTypes', 'cylinderSizes', 'nextInv', 'isDealer'));
    }

    public function store(
        Request $request,
        InventoryService $inventoryService,
        LedgerService $ledgerService,
        CylinderTrackingService $cylinderService
    ) {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        if ($isDealer) {
            $request->merge(['dealer_id' => $user->dealer_id]);
        }

        $validated = $request->validate([
            'dealer_id' => 'nullable|exists:dealers,id',
            'customer_id' => 'required|exists:customers,id',
            'invoice_number' => 'required|string|max:50',
            'date' => 'required|date',
            'payment_method' => 'required|in:cash,cheque,bank_transfer,credit',
            'paid_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.gas_type_id' => 'required|exists:gas_types,id',
            'items.*.cylinder_size_id' => 'required|exists:cylinder_sizes,id',
            'items.*.quantity_issued' => 'required|integer|min:1',
            'items.*.empty_returned_qty' => 'nullable|integer|min:0',
            'items.*.unit_rate' => 'required|numeric|min:0',
            'items.*.weight_kg' => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated, $companyId, $inventoryService, $ledgerService, $cylinderService) {
            $dealerId = !empty($validated['dealer_id']) ? (int) $validated['dealer_id'] : null;
            $totalIssued = 0;
            $totalReturned = 0;
            $totalWeight = 0;
            $subtotal = 0;

            foreach ($validated['items'] as $item) {
                $issued = (int) $item['quantity_issued'];
                $returned = (int) ($item['empty_returned_qty'] ?? 0);
                $rate = (float) $item['unit_rate'];

                $totalIssued += $issued;
                $totalReturned += $returned;
                $totalWeight += (float) ($item['weight_kg'] ?? 0) * $issued;
                $subtotal += ($issued * $rate);
            }

            $paidAmount = (float) ($validated['paid_amount'] ?? 0);
            $paymentStatus = 'unpaid';
            if ($paidAmount >= $subtotal && $subtotal > 0) {
                $paymentStatus = 'paid';
            } elseif ($paidAmount > 0) {
                $paymentStatus = 'partial';
            }

            $sale = Sale::create([
                'company_id' => $companyId,
                'dealer_id' => $dealerId,
                'customer_id' => $validated['customer_id'],
                'invoice_number' => $validated['invoice_number'],
                'date' => $validated['date'],
                'total_cylinders_issued' => $totalIssued,
                'total_cylinders_returned' => $totalReturned,
                'total_weight_kg' => $totalWeight,
                'subtotal' => $subtotal,
                'discount' => 0,
                'net_amount' => $subtotal,
                'paid_amount' => $paidAmount,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $paymentStatus,
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            foreach ($validated['items'] as $itemData) {
                $issued = (int) $itemData['quantity_issued'];
                $returned = (int) ($itemData['empty_returned_qty'] ?? 0);
                $rate = (float) $itemData['unit_rate'];
                $itemTotal = $issued * $rate;

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'gas_type_id' => $itemData['gas_type_id'],
                    'cylinder_size_id' => $itemData['cylinder_size_id'],
                    'quantity_issued' => $issued,
                    'empty_returned_qty' => $returned,
                    'unit_rate' => $rate,
                    'weight_kg' => (float) ($itemData['weight_kg'] ?? 0),
                    'total_amount' => $itemTotal,
                ]);

                // 1. Inventory update:
                // - decrease filled_qty by $issued
                // - increase empty_qty by $returned
                // - update with_customers_qty (+issued - returned)
                $inventoryService->recordMovement(
                    $companyId,
                    $dealerId,
                    $itemData['gas_type_id'],
                    $itemData['cylinder_size_id'],
                    'SALE_OUT',
                    [
                        'filled_change' => -$issued,
                        'empty_change' => $returned,
                        'with_customers_change' => ($issued - $returned),
                    ],
                    'Sale',
                    $sale->id,
                    "Customer Sale (Inv #{$sale->invoice_number})",
                    Auth::id()
                );

                // 2. Customer cylinder possession balance:
                $cylinderService->updateCustomerBalance(
                    $companyId,
                    $dealerId,
                    $validated['customer_id'],
                    $itemData['gas_type_id'],
                    $itemData['cylinder_size_id'],
                    $issued,
                    $returned
                );
            }

            // 3. Post Customer Ledger:
            $ledgerService->postCustomerLedger(
                $companyId,
                $dealerId,
                $validated['customer_id'],
                $validated['date'],
                'SALE_INVOICE',
                $sale->invoice_number,
                $sale->id,
                "Gas Cylinder Sale (Inv #{$sale->invoice_number} - Issued: {$totalIssued}, Returned: {$totalReturned})",
                $subtotal, // Debit increases receivable
                $paidAmount, // Credit reduces receivable
                $validated['notes'] ?? null,
                Auth::id()
            );

            return redirect()->route('sales.show', $sale->id)->with('success', "Invoice #{$sale->invoice_number} created, stock & customer ledger updated!");
        });
    }

    public function show(Sale $sale)
    {
        $user = Auth::user();
        if (!empty($user->dealer_id) && $sale->dealer_id !== $user->dealer_id) {
            abort(403, 'Unauthorized access to customer sale invoice.');
        }

        $sale->load(['customer', 'dealer', 'items.gasType', 'items.cylinderSize', 'company']);
        return view('gas.sales.show', compact('sale'));
    }
}
