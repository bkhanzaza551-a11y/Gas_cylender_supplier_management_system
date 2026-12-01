<?php

namespace App\Services;

use App\Models\CustomerCylinderBalance;
use App\Models\Cylinder;
use App\Models\CylinderMovement;
use Illuminate\Support\Facades\DB;

class CylinderTrackingService
{
    /**
     * Update customer cylinder quantity holding balance.
     */
    public function updateCustomerBalance(
        int $companyId,
        ?int $dealerId,
        int $customerId,
        int $gasTypeId,
        int $cylinderSizeId,
        int $issuedQty = 0,
        int $returnedQty = 0
    ): CustomerCylinderBalance {
        return DB::transaction(function () use (
            $companyId,
            $dealerId,
            $customerId,
            $gasTypeId,
            $cylinderSizeId,
            $issuedQty,
            $returnedQty
        ) {
            $record = CustomerCylinderBalance::firstOrCreate(
                [
                    'company_id' => $companyId,
                    'dealer_id' => $dealerId,
                    'customer_id' => $customerId,
                    'gas_type_id' => $gasTypeId,
                    'cylinder_size_id' => $cylinderSizeId,
                ],
                [
                    'total_issued_qty' => 0,
                    'total_returned_qty' => 0,
                    'holding_balance_qty' => 0,
                ]
            );

            $record->total_issued_qty += $issuedQty;
            $record->total_returned_qty += $returnedQty;
            $record->holding_balance_qty = max(0, $record->total_issued_qty - $record->total_returned_qty);
            $record->save();

            return $record;
        });
    }

    /**
     * Optional: Transfer physical cylinder possession by Serial Number.
     */
    public function transferCylinder(
        int $cylinderId,
        string $toHolderType,
        ?int $toHolderId,
        string $newStatus,
        ?string $refType = null,
        ?int $refId = null,
        ?string $notes = null,
        ?int $userId = null
    ): Cylinder {
        return DB::transaction(function () use (
            $cylinderId,
            $toHolderType,
            $toHolderId,
            $newStatus,
            $refType,
            $refId,
            $notes,
            $userId
        ) {
            $cylinder = Cylinder::findOrFail($cylinderId);

            $fromHolderType = $cylinder->current_holder_type;
            $fromHolderId = $cylinder->current_holder_id;
            $statusBefore = $cylinder->status;

            $cylinder->current_holder_type = $toHolderType;
            $cylinder->current_holder_id = $toHolderId;
            $cylinder->status = $newStatus;
            $cylinder->save();

            CylinderMovement::create([
                'cylinder_id' => $cylinder->id,
                'from_holder_type' => $fromHolderType,
                'from_holder_id' => $fromHolderId,
                'to_holder_type' => $toHolderType,
                'to_holder_id' => $toHolderId,
                'status_before' => $statusBefore,
                'status_after' => $newStatus,
                'reference_type' => $refType,
                'reference_id' => $refId,
                'movement_date' => now()->toDateString(),
                'notes' => $notes,
                'created_by' => $userId,
            ]);

            return $cylinder;
        });
    }
}
