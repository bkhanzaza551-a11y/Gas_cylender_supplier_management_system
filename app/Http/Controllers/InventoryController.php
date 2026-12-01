<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\GasType;
use App\Models\CylinderSize;
use App\Models\Dealer;
use App\Services\InventoryService;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $query = Inventory::where('company_id', $companyId)->with(['gasType', 'cylinderSize', 'dealer']);

        if ($isDealer) {
            $query->where('dealer_id', $user->dealer_id);
        } elseif ($request->filled('dealer_id')) {
            $query->where('dealer_id', $request->dealer_id);
        }
        if ($request->filled('gas_type_id')) {
            $query->where('gas_type_id', $request->gas_type_id);
        }
        if ($request->filled('cylinder_size_id')) {
            $query->where('cylinder_size_id', $request->cylinder_size_id);
        }

        $inventories = $query->get();
        $gasTypes = GasType::where('company_id', $companyId)->where('is_active', true)->get();
        $cylinderSizes = CylinderSize::where('company_id', $companyId)->where('is_active', true)->orderBy('sort_order')->get();
        $dealers = $isDealer 
            ? Dealer::where('id', $user->dealer_id)->get() 
            : Dealer::where('company_id', $companyId)->where('is_active', true)->get();

        return view('gas.inventory.index', compact('inventories', 'gasTypes', 'cylinderSizes', 'dealers', 'isDealer'));
    }

    public function movements(Request $request)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $query = InventoryMovement::where('company_id', $companyId)
            ->with(['inventory.gasType', 'inventory.cylinderSize', 'inventory.dealer', 'creator'])
            ->latest();

        if ($isDealer) {
            $query->whereHas('inventory', function ($q) use ($user) {
                $q->where('dealer_id', $user->dealer_id);
            });
        }

        if ($request->filled('movement_type')) {
            $query->where('movement_type', $request->movement_type);
        }

        $movements = $query->paginate(25);

        return view('gas.inventory.movements', compact('movements', 'isDealer'));
    }

    public function adjustStock(Request $request, InventoryService $inventoryService)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $validated = $request->validate([
            'dealer_id' => 'nullable|exists:dealers,id',
            'gas_type_id' => 'required|exists:gas_types,id',
            'cylinder_size_id' => 'required|exists:cylinder_sizes,id',
            'filled_qty' => 'required|integer|min:0',
            'empty_qty' => 'required|integer|min:0',
            'damaged_qty' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $dealerId = $isDealer ? $user->dealer_id : ($validated['dealer_id'] ?? null);
        $inventory = Inventory::firstOrCreate(
            [
                'company_id' => $companyId,
                'dealer_id' => $dealerId,
                'gas_type_id' => $validated['gas_type_id'],
                'cylinder_size_id' => $validated['cylinder_size_id'],
            ],
            [
                'total_owned_qty' => 0,
                'filled_qty' => 0,
                'empty_qty' => 0,
                'at_company_qty' => 0,
                'with_customers_qty' => 0,
                'damaged_qty' => 0,
            ]
        );

        $filledDiff = $validated['filled_qty'] - $inventory->filled_qty;
        $emptyDiff = $validated['empty_qty'] - $inventory->empty_qty;
        $damagedDiff = ($validated['damaged_qty'] ?? 0) - $inventory->damaged_qty;

        $inventoryService->recordMovement(
            $companyId,
            $dealerId,
            $validated['gas_type_id'],
            $validated['cylinder_size_id'],
            'STOCK_ADJUSTMENT',
            [
                'filled_change' => $filledDiff,
                'empty_change' => $emptyDiff,
                'damaged_change' => $damagedDiff,
                'total_owned_change' => ($filledDiff + $emptyDiff + $damagedDiff),
            ],
            'Inventory',
            $inventory->id,
            $validated['notes'] ?? 'Manual stock adjustment',
            Auth::id()
        );

        return redirect()->route('inventory.index')->with('success', 'Inventory stock adjusted successfully!');
    }
}
