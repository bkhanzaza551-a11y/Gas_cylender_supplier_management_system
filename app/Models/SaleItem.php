<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'gas_type_id',
        'cylinder_size_id',
        'quantity_issued',
        'empty_returned_qty',
        'unit_rate',
        'weight_kg',
        'total_amount',
    ];

    protected $casts = [
        'unit_rate' => 'decimal:2',
        'weight_kg' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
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
