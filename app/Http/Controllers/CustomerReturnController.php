<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerReturn;
use App\Models\CustomerReturnItem;
use App\Models\Customer;
use App\Models\Dealer;
use App\Models\GasType;
use App\Models\CylinderSize;
use App\Services\InventoryService;
use App\Services\CylinderTrackingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerReturnController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $query = CustomerReturn::where('company_id', $companyId)->with(['customer', 'dealer', 'items.gasType', 'items.cylinderSize'])->latest();

        if ($isDealer) {
            $query->where('dealer_id', $user->dealer_id);
        }
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $returns = $query->paginate(20);
        $customers = $isDealer 
            ? Customer::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->where('is_active', true)->get()
            : Customer::where('company_id', $companyId)->where('is_active', true)->get();

        return view('gas.customer_returns.index', compact('returns', 'customers', 'isDealer'));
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
        $nextRet = 'RET-' . (CustomerReturn::where('company_id', $companyId)->max('id') + 1001);

        return view('gas.customer_returns.create', compact('customers', 'dealers', 'gasTypes', 'cylinderSizes', 'nextRet', 'isDealer'));
    }

    public function store(
        Request $request,
        InventoryService $inventoryService,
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
            'return_number' => 'required|string|max:50',
            'date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.gas_type_id' => 'required|exists:gas_types,id',
            'items.*.cylinder_size_id' => 'required|exists:cylinder_sizes,id',
            'items.*.empty_qty_returned' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($validated, $companyId, $inventoryService, $cylinderService) {
            $dealerId = !empty($validated['dealer_id']) ? (int) $validated['dealer_id'] : null;
            $totalReturned = 0;
            foreach ($validated['items'] as $item) {
                $totalReturned += (int) $item['empty_qty_returned'];
            }

            $returnRecord = CustomerReturn::create([
                'company_id' => $companyId,
                'dealer_id' => $dealerId,
                'customer_id' => $validated['customer_id'],
                'return_number' => $validated['return_number'],
                'date' => $validated['date'],
                'total_cylinders_returned' => $totalReturned,
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            foreach ($validated['items'] as $itemData) {
                $qty = (int) $itemData['empty_qty_returned'];

                CustomerReturnItem::create([
                    'customer_return_id' => $returnRecord->id,
                    'gas_type_id' => $itemData['gas_type_id'],
                    'cylinder_size_id' => $itemData['cylinder_size_id'],
                    'empty_qty_returned' => $qty,
                ]);

                // Inventory: increase empty_qty, decrease with_customers_qty
                $inventoryService->recordMovement(
                    $companyId,
                    $dealerId,
                    $itemData['gas_type_id'],
                    $itemData['cylinder_size_id'],
                    'RETURN_IN',
                    [
                        'empty_change' => $qty,
                        'with_customers_change' => -$qty,
                    ],
                    'CustomerReturn',
                    $returnRecord->id,
                    "Empty Cylinder Return (Ret #{$returnRecord->return_number})",
                    Auth::id()
                );

                // Update customer cylinder holding balance
                $cylinderService->updateCustomerBalance(
                    $companyId,
                    $dealerId,
                    $validated['customer_id'],
                    $itemData['gas_type_id'],
                    $itemData['cylinder_size_id'],
                    0,
                    $qty
                );
            }

            return redirect()->route('customer-returns.index')->with('success', "Cylinder return #{$returnRecord->return_number} saved and balances updated!");
        });
    }
}
