<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FillingOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'filling_order_id',
        'gas_type_id',
        'cylinder_size_id',
        'sent_empty_qty',
        'received_filled_qty',
        'unit_filling_charge',
        'total_charge',
    ];

    protected $casts = [
        'unit_filling_charge' => 'decimal:2',
        'total_charge' => 'decimal:2',
    ];

    public function fillingOrder()
    {
        return $this->belongsTo(FillingOrder::class);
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
