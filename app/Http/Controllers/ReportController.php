<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Dealer;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\Supply;
use App\Models\GasType;
use App\Models\CylinderSize;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Comprehensive Inventory Report
     */
    public function inventoryReport(Request $request)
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

        $inventories = $query->get();
        $dealers = $isDealer ? Dealer::where('id', $user->dealer_id)->get() : Dealer::where('company_id', $companyId)->where('is_active', true)->get();
        $gasTypes = GasType::where('company_id', $companyId)->where('is_active', true)->get();

        return view('gas.reports.inventory', compact('inventories', 'dealers', 'gasTypes', 'isDealer'));
    }

    /**
     * Cylinder Movement Tracking Report (Company -> Dealer -> Customer -> Dealer -> Company)
     */
    public function cylinderMovementReport(Request $request)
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
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $movements = $query->paginate(25);

        return view('gas.reports.cylinder_movements', compact('movements', 'isDealer'));
    }

    /**
     * Sales & Purchase Reports
     */
    public function salesReport(Request $request)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $query = Sale::where('company_id', $companyId)->with(['customer', 'dealer', 'items'])->latest();

        if ($isDealer) {
            $query->where('dealer_id', $user->dealer_id);
        }
        if ($request->filled('start_date')) {
            $query->where('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('date', '<=', $request->end_date);
        }
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $sales = $query->paginate(25);
        $totalSalesAmount = (clone $query)->sum('net_amount');
        $totalPaid = (clone $query)->sum('paid_amount');
        $customers = $isDealer 
            ? Customer::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->where('is_active', true)->get()
            : Customer::where('company_id', $companyId)->where('is_active', true)->get();

        return view('gas.reports.sales', compact('sales', 'totalSalesAmount', 'totalPaid', 'customers', 'isDealer'));
    }

    /**
     * Outstanding Balances Report (Dealers & Customers)
     */
    public function outstandingReport()
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        if ($isDealer) {
            $dealers = Dealer::where('id', $user->dealer_id)->get();
            $customers = Customer::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->where('current_balance', '!=', 0)->orderBy('current_balance', 'desc')->get();
        } else {
            $dealers = Dealer::where('company_id', $companyId)->where('current_balance', '!=', 0)->orderBy('current_balance', 'desc')->get();
            $customers = Customer::where('company_id', $companyId)->where('current_balance', '!=', 0)->orderBy('current_balance', 'desc')->get();
        }

        $totalDealerPayable = $dealers->sum('current_balance');
        $totalCustomerReceivable = $customers->sum('current_balance');

        return view('gas.reports.outstanding', compact('dealers', 'customers', 'totalDealerPayable', 'totalCustomerReceivable', 'isDealer'));
    }
}
