<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplyItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'supply_id',
        'gas_type_id',
        'cylinder_size_id',
        'filled_qty_supplied',
        'empty_qty_returned',
        'unit_rate',
        'volume_cum',
        'weight_kg',
        'total_amount',
    ];

    protected $casts = [
        'unit_rate' => 'decimal:2',
        'volume_cum' => 'decimal:3',
        'weight_kg' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function supply()
    {
        return $this->belongsTo(Supply::class);
    }

    public function gasType()
    {
        return $this->belongsTo(GasType::class);
    }

    public function cylinderSize()
    {
        return $this->belongsTo(CylinderSize::class);
    }
}
