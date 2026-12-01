<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CylinderSize;
use App\Models\Supply;
use App\Models\Sale;
use App\Models\Dealer;
use App\Models\GasType;
use App\Models\CompanyLedger;
use Illuminate\Support\Facades\Auth;

class DynamicRegisterController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id ?? 1;

        $user = Auth::user();
        $isDealer = !empty($user->dealer_id);

        // Fetch active cylinder sizes dynamically (NEVER hardcoded!)
        $sizes = CylinderSize::where('company_id', $companyId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        if ($isDealer) {
            $dealers = Dealer::where('id', $user->dealer_id)->get();
            $selectedDealerId = $user->dealer_id;
        } else {
            $dealers = Dealer::where('company_id', $companyId)->where('is_active', true)->get();
            $selectedDealerId = $request->dealer_id ?? ($dealers->first()->id ?? null);
        }

        $matrixRows = [];
        $runningBalance = 0;

        if ($selectedDealerId) {
            // Load Supplies with their items
            $suppliesQuery = Supply::where('company_id', $companyId)
                ->where('dealer_id', $selectedDealerId)
                ->with(['items', 'dealer']);

            if ($request->filled('start_date')) {
                $suppliesQuery->where('date', '>=', $request->start_date);
            }
            if ($request->filled('end_date')) {
                $suppliesQuery->where('date', '<=', $request->end_date);
            }

            $supplies = $suppliesQuery->orderBy('date', 'asc')->orderBy('id', 'asc')->get();

            foreach ($supplies as $supply) {
                // Map items by cylinder_size_id
                $sizeQuantities = [];
                foreach ($sizes as $size) {
                    $item = $supply->items->firstWhere('cylinder_size_id', $size->id);
                    $sizeQuantities[$size->id] = $item ? $item->filled_qty_supplied : 0;
                }

                $chequePayment = ($supply->payment_method === 'cheque') ? $supply->paid_amount : 0;
                $cashPayment = in_array($supply->payment_method, ['cash', 'bank_transfer', 'online']) ? $supply->paid_amount : 0;
                
                $runningBalance += ($supply->net_amount - $supply->paid_amount);

                $matrixRows[] = [
                    'id' => $supply->id,
                    'type' => 'SUPPLY',
                    'date' => $supply->date->format('d-m-Y'),
                    'dc_number' => $supply->dc_number,
                    'party' => $supply->dealer->name ?? '-',
                    'party_code' => $supply->dealer->code ?? '-',
                    'sizes' => $sizeQuantities,
                    'total_cyl' => $supply->total_cylinders,
                    'cum' => $supply->total_volume_cum,
                    'rate' => $supply->total_cylinders > 0 ? round($supply->subtotal / $supply->total_cylinders, 2) : 0,
                    'amount' => $supply->net_amount,
                    'cheque' => $chequePayment,
                    'cash' => $cashPayment,
                    'balance' => $runningBalance,
                    'notes' => $supply->notes,
                ];
            }
        }

        return view('gas.register.index', compact('sizes', 'dealers', 'selectedDealerId', 'matrixRows', 'runningBalance'));
    }
}
