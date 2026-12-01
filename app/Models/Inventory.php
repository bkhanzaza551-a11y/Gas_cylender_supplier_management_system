<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'dealer_id',
        'gas_type_id',
        'cylinder_size_id',
        'total_owned_qty',
        'filled_qty',
        'empty_qty',
        'at_company_qty',
        'with_customers_qty',
        'damaged_qty',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }

    public function gasType()
    {
        return $this->belongsTo(GasType::class);
    }

    public function cylinderSize()
    {
        return $this->belongsTo(CylinderSize::class);
    }

    public function movements()
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function getAvailableQtyAttribute(): int
    {
        return $this->filled_qty;
    }
}
