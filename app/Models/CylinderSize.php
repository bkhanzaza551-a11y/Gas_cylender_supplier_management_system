<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CylinderSize extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'size_label',
        'water_capacity_liters',
        'volume_cum',
        'gas_capacity_kg',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'water_capacity_liters' => 'decimal:2',
        'volume_cum' => 'decimal:3',
        'gas_capacity_kg' => 'decimal:2',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }
}
