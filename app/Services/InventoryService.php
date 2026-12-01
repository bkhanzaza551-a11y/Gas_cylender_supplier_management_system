<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\InventoryMovement;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Update stock and record audit movement atomically.
     *
     * $changes array keys:
     * - filled_change (+ / -)
     * - empty_change (+ / -)
     * - at_company_change (+ / -)
     * - with_customers_change (+ / -)
     * - damaged_change (+ / -)
     * - total_owned_change (+ / -)
     */
    public function recordMovement(
        int $companyId,
        ?int $dealerId,
        int $gasTypeId,
        int $cylinderSizeId,
        string $movementType,
        array $changes,
        ?string $refType = null,
        ?int $refId = null,
        ?string $notes = null,
        ?int $userId = null
    ): Inventory {
        return DB::transaction(function () use (
            $companyId,
            $dealerId,
            $gasTypeId,
            $cylinderSizeId,
            $movementType,
            $changes,
            $refType,
            $refId,
            $notes,
            $userId
        ) {
            $inventory = Inventory::firstOrCreate(
                [
                    'company_id' => $companyId,
                    'dealer_id' => $dealerId,
                    'gas_type_id' => $gasTypeId,
                    'cylinder_size_id' => $cylinderSizeId,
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

            $filledChange = $changes['filled_change'] ?? 0;
            $emptyChange = $changes['empty_change'] ?? 0;
            $atCompanyChange = $changes['at_company_change'] ?? 0;
            $withCustomersChange = $changes['with_customers_change'] ?? 0;
            $damagedChange = $changes['damaged_change'] ?? 0;
            $totalOwnedChange = $changes['total_owned_change'] ?? 0;

            $inventory->filled_qty = max(0, $inventory->filled_qty + $filledChange);
            $inventory->empty_qty = max(0, $inventory->empty_qty + $emptyChange);
            $inventory->at_company_qty = max(0, $inventory->at_company_qty + $atCompanyChange);
            $inventory->with_customers_qty = max(0, $inventory->with_customers_qty + $withCustomersChange);
            $inventory->damaged_qty = max(0, $inventory->damaged_qty + $damagedChange);

            if ($totalOwnedChange !== 0) {
                $inventory->total_owned_qty = max(0, $inventory->total_owned_qty + $totalOwnedChange);
            } else {
                // Auto-sync total owned if not explicitly given
                $calculatedTotal = $inventory->filled_qty + $inventory->empty_qty + $inventory->at_company_qty + $inventory->with_customers_qty + $inventory->damaged_qty;
                if ($calculatedTotal > $inventory->total_owned_qty) {
                    $inventory->total_owned_qty = $calculatedTotal;
                }
            }

            $inventory->save();

            InventoryMovement::create([
                'company_id' => $companyId,
                'inventory_id' => $inventory->id,
                'movement_type' => $movementType,
                'reference_type' => $refType,
                'reference_id' => $refId,
                'filled_change' => $filledChange,
                'empty_change' => $emptyChange,
                'at_company_change' => $atCompanyChange,
                'with_customers_change' => $withCustomersChange,
                'damaged_change' => $damagedChange,
                'notes' => $notes,
                'created_by' => $userId,
            ]);

            return $inventory;
        });
    }
}
