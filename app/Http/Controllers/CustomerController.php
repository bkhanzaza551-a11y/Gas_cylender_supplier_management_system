<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Dealer;
use App\Services\LedgerService;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index()
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $query = Customer::where('company_id', $companyId)->with(['dealer', 'cylinderBalances'])->latest();

        if ($isDealer) {
            $query->where('dealer_id', $user->dealer_id);
            $dealers = Dealer::where('id', $user->dealer_id)->get();
        } else {
            $dealers = Dealer::where('company_id', $companyId)->where('is_active', true)->get();
        }

        $customers = $query->get();
        return view('gas.customers.index', compact('customers', 'dealers', 'isDealer'));
    }

    public function create()
    {
        return redirect()->route('customers.index');
    }

    public function store(Request $request, LedgerService $ledgerService)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'dealer_id' => 'nullable|exists:dealers,id',
            'contact_person' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'credit_limit' => 'nullable|numeric|min:0',
            'opening_balance' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        if ($isDealer) {
            $validated['dealer_id'] = $user->dealer_id;
        }

        $validated['company_id'] = $companyId;
        $validated['credit_limit'] = $validated['credit_limit'] ?? 0;
        $validated['opening_balance'] = $validated['opening_balance'] ?? 0;
        $validated['current_balance'] = $validated['opening_balance'];
        $validated['is_active'] = true;

        $customer = Customer::create($validated);

        if ($customer->opening_balance != 0) {
            $ledgerService->postCustomerLedger(
                $companyId,
                $customer->dealer_id ?? null,
                $customer->id,
                now()->toDateString(),
                'OPENING_BALANCE',
                'OB-'.$customer->id,
                $customer->id,
                'Opening Balance',
                $customer->opening_balance > 0 ? $customer->opening_balance : 0,
                $customer->opening_balance < 0 ? abs($customer->opening_balance) : 0,
                'Initial customer balance setup',
                Auth::id()
            );
        }

        return redirect()->route('customers.index')->with('success', 'Customer registered successfully!');
    }

    public function update(Request $request, Customer $customer)
    {
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        if ($isDealer && $customer->dealer_id !== $user->dealer_id) {
            abort(403, 'Unauthorized access to customer record.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'dealer_id' => 'nullable|exists:dealers,id',
            'contact_person' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'credit_limit' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        if ($isDealer) {
            $validated['dealer_id'] = $user->dealer_id;
        }

        $validated['is_active'] = $request->has('is_active');
        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully!');
    }

    public function destroy(Customer $customer)
    {
        $user = Auth::user();
        if (!empty($user->dealer_id) && $customer->dealer_id !== $user->dealer_id) {
            abort(403, 'Unauthorized access.');
        }

        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully!');
    }
}
