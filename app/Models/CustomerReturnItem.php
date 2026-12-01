<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerReturnItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_return_id',
        'gas_type_id',
        'cylinder_size_id',
        'empty_qty_returned',
    ];

    public function customerReturn()
    {
        return $this->belongsTo(CustomerReturn::class);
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
