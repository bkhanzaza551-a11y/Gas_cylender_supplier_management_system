<?php

namespace App\Services;

use App\Models\CompanyLedger;
use App\Models\CustomerLedger;
use App\Models\Dealer;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class LedgerService
{
    /**
     * Post a transaction to the B2B Company-Dealer Ledger.
     */
    public function postCompanyLedger(
        int $companyId,
        ?int $dealerId,
        string $date,
        string $voucherType,
        ?string $voucherNo,
        ?int $referenceId,
        string $description,
        float $debit = 0.00,
        float $credit = 0.00,
        ?string $notes = null,
        ?int $userId = null
    ): CompanyLedger {
        return DB::transaction(function () use (
            $companyId,
            $dealerId,
            $date,
            $voucherType,
            $voucherNo,
            $referenceId,
            $description,
            $debit,
            $credit,
            $notes,
            $userId
        ) {
            // Get last ledger balance for this dealer/company
            $query = CompanyLedger::where('company_id', $companyId);
            if ($dealerId) {
                $query->where('dealer_id', $dealerId);
            } else {
                $query->whereNull('dealer_id');
            }
            $lastEntry = $query->orderBy('date', 'desc')
                ->orderBy('id', 'desc')
                ->lockForUpdate()
                ->first();

            $previousBalance = $lastEntry ? (float) $lastEntry->running_balance : 0.00;
            
            // Debit increases payable/outstanding, credit (payment) reduces it
            $newBalance = $previousBalance + $debit - $credit;

            $entry = CompanyLedger::create([
                'company_id' => $companyId,
                'dealer_id' => $dealerId,
                'date' => $date,
                'voucher_type' => $voucherType,
                'voucher_no' => $voucherNo,
                'reference_id' => $referenceId,
                'description' => $description,
                'debit' => $debit,
                'credit' => $credit,
                'running_balance' => $newBalance,
                'notes' => $notes,
                'created_by' => $userId,
            ]);

            // Sync dealer current balance
            Dealer::where('id', $dealerId)->update(['current_balance' => $newBalance]);

            return $entry;
        });
    }

    /**
     * Post a transaction to the B2C Customer Financial Ledger.
     */
    public function postCustomerLedger(
        int $companyId,
        ?int $dealerId,
        int $customerId,
        string $date,
        string $voucherType,
        ?string $voucherNo,
        ?int $referenceId,
        string $description,
        float $debit = 0.00,
        float $credit = 0.00,
        ?string $notes = null,
        ?int $userId = null
    ): CustomerLedger {
        return DB::transaction(function () use (
            $companyId,
            $dealerId,
            $customerId,
            $date,
            $voucherType,
            $voucherNo,
            $referenceId,
            $description,
            $debit,
            $credit,
            $notes,
            $userId
        ) {
            // Get last ledger balance for this customer
            $lastEntry = CustomerLedger::where('company_id', $companyId)
                ->where('customer_id', $customerId)
                ->orderBy('date', 'desc')
                ->orderBy('id', 'desc')
                ->lockForUpdate()
                ->first();

            $previousBalance = $lastEntry ? (float) $lastEntry->running_balance : 0.00;

            // Debit increases receivable from customer, credit (payment) decreases receivable
            $newBalance = $previousBalance + $debit - $credit;

            $entry = CustomerLedger::create([
                'company_id' => $companyId,
                'dealer_id' => $dealerId,
                'customer_id' => $customerId,
                'date' => $date,
                'voucher_type' => $voucherType,
                'voucher_no' => $voucherNo,
                'reference_id' => $referenceId,
                'description' => $description,
                'debit' => $debit,
                'credit' => $credit,
                'running_balance' => $newBalance,
                'notes' => $notes,
                'created_by' => $userId,
            ]);

            // Sync customer current balance
            Customer::where('id', $customerId)->update(['current_balance' => $newBalance]);

            return $entry;
        });
    }
}
