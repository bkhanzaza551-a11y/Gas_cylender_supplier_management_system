<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerCylinderBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'dealer_id',
        'customer_id',
        'gas_type_id',
        'cylinder_size_id',
        'total_issued_qty',
        'total_returned_qty',
        'holding_balance_qty',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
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
