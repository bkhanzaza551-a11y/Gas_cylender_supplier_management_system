<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyLedger;
use App\Models\CustomerLedger;
use App\Models\CustomerCylinderBalance;
use App\Models\Dealer;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class LedgerController extends Controller
{
    /**
     * B2B Company-Dealer Ledger
     */
    public function companyLedger(Request $request)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        if ($isDealer) {
            $dealers = Dealer::where('id', $user->dealer_id)->get();
            $selectedDealerId = $user->dealer_id;
        } else {
            $dealers = Dealer::where('company_id', $companyId)->where('is_active', true)->get();
            $selectedDealerId = $request->dealer_id ?? ($dealers->first()->id ?? null);
        }

        $entries = collect();
        $selectedDealer = null;

        if ($selectedDealerId) {
            $selectedDealer = Dealer::find($selectedDealerId);
            $query = CompanyLedger::where('company_id', $companyId)
                ->where('dealer_id', $selectedDealerId)
                ->orderBy('date', 'asc')
                ->orderBy('id', 'asc');

            if ($request->filled('start_date')) {
                $query->where('date', '>=', $request->start_date);
            }
            if ($request->filled('end_date')) {
                $query->where('date', '<=', $request->end_date);
            }

            $entries = $query->get();
        }

        return view('gas.ledgers.company_ledger', compact('dealers', 'selectedDealerId', 'selectedDealer', 'entries', 'isDealer'));
    }

    /**
     * B2C Customer Financial Ledger
     */
    public function customerLedger(Request $request)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        if ($isDealer) {
            $customers = Customer::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->where('is_active', true)->get();
            $selectedCustomerId = $request->customer_id ?? ($customers->first()->id ?? null);
            if ($selectedCustomerId && ! $customers->pluck('id')->contains((int)$selectedCustomerId)) {
                $selectedCustomerId = $customers->first()->id ?? null;
            }
        } else {
            $customers = Customer::where('company_id', $companyId)->where('is_active', true)->get();
            $selectedCustomerId = $request->customer_id ?? ($customers->first()->id ?? null);
        }

        $entries = collect();
        $selectedCustomer = null;
        $cylinderBalances = collect();

        if ($selectedCustomerId) {
            $selectedCustomer = Customer::find($selectedCustomerId);
            $query = CustomerLedger::where('company_id', $companyId)
                ->where('customer_id', $selectedCustomerId)
                ->orderBy('date', 'asc')
                ->orderBy('id', 'asc');

            if ($request->filled('start_date')) {
                $query->where('date', '>=', $request->start_date);
            }
            if ($request->filled('end_date')) {
                $query->where('date', '<=', $request->end_date);
            }

            $entries = $query->get();

            $cylinderBalances = CustomerCylinderBalance::where('company_id', $companyId)
                ->where('customer_id', $selectedCustomerId)
                ->with(['gasType', 'cylinderSize'])
                ->get();
        }

        return view('gas.ledgers.customer_ledger', compact('customers', 'selectedCustomerId', 'selectedCustomer', 'entries', 'cylinderBalances', 'isDealer'));
    }
}
