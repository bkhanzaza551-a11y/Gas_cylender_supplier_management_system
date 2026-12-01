<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\User;
use App\Models\Dealer;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\Supply;
use App\Models\Sale;
use App\Models\Payment;
use App\Models\GasType;
use App\Models\CylinderSize;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ========================================================
        // 1. Super Admin View (Only Users, Companies & Their Dealers)
        // ========================================================
        if ($user && $user->isSuperAdmin()) {
            $totalCompanies = Company::count();
            $activeCompanies = Company::where('is_active', true)->count();
            $totalUsers = User::count();
            $totalDealers = Dealer::count();
            $totalCustomers = Customer::count();

            $companies = Company::withCount(['dealers', 'users', 'customers'])
                ->with(['users' => function ($q) {
                    $q->where('role', 'company_admin');
                }])
                ->latest()
                ->get();

            $recentUsers = User::with(['company', 'dealer'])->latest()->take(6)->get();

            return view('admin.dashboard', compact(
                'totalCompanies',
                'activeCompanies',
                'totalUsers',
                'totalDealers',
                'totalCustomers',
                'companies',
                'recentUsers'
            ));
        }

        // ========================================================
        // 2. Company Admin & Dealer View (Cylinders & Operations)
        // ========================================================
        $companyId = $user->company_id ?? 1;
        $isDealer = !empty($user->dealer_id);
        $dealer = $isDealer ? Dealer::find($user->dealer_id) : null;

        // Inventory Query (filtered by dealer if dealer user)
        $invQuery = Inventory::where('company_id', $companyId);
        if ($isDealer) {
            $invQuery->where('dealer_id', $user->dealer_id);
        }

        $inventoryStats = (clone $invQuery)->selectRaw('
            SUM(total_owned_qty) as total_owned,
            SUM(filled_qty) as total_filled,
            SUM(empty_qty) as total_empty,
            SUM(at_company_qty) as total_at_company,
            SUM(with_customers_qty) as total_with_customers,
            SUM(damaged_qty) as total_damaged
        ')->first();

        $today = now()->toDateString();

        if ($isDealer) {
            $totalCustomers = Customer::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->count();
            $totalDealers = 1;
            $todaySupplies = Supply::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->where('date', $today)->sum('net_amount');
            $todaySales = Sale::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->where('date', $today)->sum('net_amount');
            $totalReceivables = Customer::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->sum('current_balance');
            $myPayableToCompany = $dealer ? (float)$dealer->current_balance : 0.00;
            $totalDealerPayables = $myPayableToCompany;

            $recentSupplies = Supply::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->latest()->take(5)->get();
            $recentSales = Sale::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->with('customer')->latest()->take(5)->get();
            $recentPayments = Payment::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->with(['dealer', 'customer'])->latest()->take(5)->get();
        } else {
            $totalDealers = Dealer::where('company_id', $companyId)->count();
            $totalCustomers = Customer::where('company_id', $companyId)->count();
            $todaySupplies = Supply::where('company_id', $companyId)->where('date', $today)->sum('net_amount');
            $todaySales = Sale::where('company_id', $companyId)->where('date', $today)->sum('net_amount');
            $totalReceivables = Customer::where('company_id', $companyId)->sum('current_balance');
            $totalDealerPayables = Dealer::where('company_id', $companyId)->sum('current_balance');
            $myPayableToCompany = 0.00;

            $recentSupplies = Supply::where('company_id', $companyId)->with('dealer')->latest()->take(5)->get();
            $recentSales = Sale::where('company_id', $companyId)->with('customer')->latest()->take(5)->get();
            $recentPayments = Payment::where('company_id', $companyId)->with(['dealer', 'customer'])->latest()->take(5)->get();
        }

        $inventories = $invQuery->with(['gasType', 'cylinderSize', 'dealer'])
            ->orderBy('gas_type_id')
            ->get();

        $gasTypes = GasType::where('company_id', $companyId)->where('is_active', true)->get();
        $cylinderSizes = CylinderSize::where('company_id', $companyId)->where('is_active', true)->orderBy('sort_order')->get();

        return view('gas.dashboard', compact(
            'isDealer',
            'dealer',
            'totalDealers',
            'totalCustomers',
            'inventoryStats',
            'todaySupplies',
            'todaySales',
            'totalReceivables',
            'totalDealerPayables',
            'myPayableToCompany',
            'recentSupplies',
            'recentSales',
            'recentPayments',
            'inventories',
            'gasTypes',
            'cylinderSizes'
        ));
    }
}
