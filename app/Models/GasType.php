<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GasType extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'code',
        'measurement_type', // cylinder, kg, both
        'default_rate_per_cylinder',
        'default_rate_per_kg',
        'description',
        'is_active',
    ];

    protected $casts = [
        'default_rate_per_cylinder' => 'decimal:2',
        'default_rate_per_kg' => 'decimal:2',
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
