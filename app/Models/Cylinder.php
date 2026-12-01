<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cylinder extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'serial_number',
        'barcode',
        'qr_code',
        'gas_type_id',
        'cylinder_size_id',
        'owner_type',
        'owner_id',
        'current_holder_type',
        'current_holder_id',
        'status',
        'manufacturing_date',
        'last_inspection_date',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'manufacturing_date' => 'date',
        'last_inspection_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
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
        return $this->hasMany(CylinderMovement::class);
    }
}
