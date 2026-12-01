<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Dealer;
use App\Models\Customer;
use App\Services\LedgerService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $query = Payment::where('company_id', $companyId)->with(['dealer', 'customer', 'creator'])->latest();

        if ($isDealer) {
            $query->where('dealer_id', $user->dealer_id);
        }

        if ($request->filled('payer_type')) {
            $query->where('payer_type', $request->payer_type);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query->paginate(20);
        $dealers = $isDealer 
            ? Dealer::where('id', $user->dealer_id)->get() 
            : Dealer::where('company_id', $companyId)->where('is_active', true)->get();
        $customers = $isDealer 
            ? Customer::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->where('is_active', true)->get() 
            : Customer::where('company_id', $companyId)->where('is_active', true)->get();

        return view('gas.payments.index', compact('payments', 'dealers', 'customers', 'isDealer'));
    }

    public function create()
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        $dealers = $isDealer 
            ? Dealer::where('id', $user->dealer_id)->get() 
            : Dealer::where('company_id', $companyId)->where('is_active', true)->get();
        $customers = $isDealer 
            ? Customer::where('company_id', $companyId)->where('dealer_id', $user->dealer_id)->where('is_active', true)->get() 
            : Customer::where('company_id', $companyId)->where('is_active', true)->get();

        $nextReceipt = 'PAY-' . (Payment::where('company_id', $companyId)->max('id') + 1001);

        return view('gas.payments.create', compact('dealers', 'customers', 'nextReceipt', 'isDealer'));
    }

    public function store(Request $request, LedgerService $ledgerService)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        if ($isDealer) {
            $request->merge(['dealer_id' => $user->dealer_id]);
        }

        $validated = $request->validate([
            'payer_type' => 'required|in:dealer,customer',
            'dealer_id' => 'nullable|exists:dealers,id',
            'customer_id' => 'nullable|exists:customers,id',
            'payment_date' => 'required|date',
            'receipt_number' => 'required|string|max:50',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,cheque,bank_transfer,online,other',
            'cheque_number' => 'nullable|string|max:50',
            'cheque_date' => 'nullable|date',
            'bank_name' => 'nullable|string|max:100',
            'cheque_status' => 'nullable|in:pending,cleared,bounced',
            'reference_no' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        if ($isDealer) {
            $validated['dealer_id'] = $user->dealer_id;
            if ($validated['payer_type'] === 'customer') {
                Customer::where('id', $validated['customer_id'])->where('dealer_id', $user->dealer_id)->firstOrFail();
            }
        }

        return DB::transaction(function () use ($validated, $companyId, $ledgerService) {
            $payment = Payment::create([
                'company_id' => $companyId,
                'dealer_id' => $validated['dealer_id'] ?? null,
                'customer_id' => $validated['customer_id'] ?? null,
                'payer_type' => $validated['payer_type'],
                'direction' => 'received',
                'payment_date' => $validated['payment_date'],
                'receipt_number' => $validated['receipt_number'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'cheque_number' => $validated['cheque_number'] ?? null,
                'cheque_date' => $validated['cheque_date'] ?? null,
                'bank_name' => $validated['bank_name'] ?? null,
                'cheque_status' => $validated['cheque_status'] ?? ($validated['payment_method'] === 'cheque' ? 'pending' : null),
                'reference_no' => $validated['reference_no'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            $desc = "Payment Received ({$validated['payment_method']}) - Rec #{$payment->receipt_number}";
            if (!empty($validated['cheque_number'])) {
                $desc .= " [Cheque #{$validated['cheque_number']} - {$validated['bank_name']}]";
            }

            // Post to ledger:
            if ($validated['payer_type'] === 'dealer' && !empty($validated['dealer_id'])) {
                $ledgerService->postCompanyLedger(
                    $companyId,
                    $validated['dealer_id'],
                    $validated['payment_date'],
                    'PAYMENT',
                    $payment->receipt_number,
                    $payment->id,
                    $desc,
                    0, // Debit
                    $validated['amount'], // Credit reduces dealer outstanding payable
                    $validated['notes'] ?? null,
                    Auth::id()
                );
            } elseif ($validated['payer_type'] === 'customer' && !empty($validated['customer_id'])) {
                $customer = Customer::findOrFail($validated['customer_id']);
                $ledgerService->postCustomerLedger(
                    $companyId,
                    $customer->dealer_id ?? null,
                    $customer->id,
                    $validated['payment_date'],
                    'PAYMENT',
                    $payment->receipt_number,
                    $payment->id,
                    $desc,
                    0, // Debit
                    $validated['amount'], // Credit reduces customer receivable
                    $validated['notes'] ?? null,
                    Auth::id()
                );
            }

            return redirect()->route('payments.index')->with('success', "Payment receipt #{$payment->receipt_number} recorded and ledger updated!");
        });
    }

    public function updateChequeStatus(Request $request, Payment $payment)
    {
        $user = Auth::user();
        if (!empty($user->dealer_id) && $payment->dealer_id !== $user->dealer_id) {
            abort(403, 'Unauthorized access to payment.');
        }

        $validated = $request->validate([
            'cheque_status' => 'required|in:pending,cleared,bounced',
        ]);

        $payment->update(['cheque_status' => $validated['cheque_status']]);

        return redirect()->route('payments.index')->with('success', 'Cheque status updated successfully!');
    }
}
