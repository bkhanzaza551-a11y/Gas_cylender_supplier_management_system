<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'business_type',
        'email',
        'phone',
        'address',
        'ntn_tax_no',
        'logo_path',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function dealers()
    {
        return $this->hasMany(Dealer::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function gasTypes()
    {
        return $this->hasMany(GasType::class);
    }

    public function cylinderSizes()
    {
        return $this->hasMany(CylinderSize::class);
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    public function supplies()
    {
        return $this->hasMany(Supply::class);
    }

    public function fillingOrders()
    {
        return $this->hasMany(FillingOrder::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function companyLedgers()
    {
        return $this->hasMany(CompanyLedger::class);
    }

    public function customerLedgers()
    {
        return $this->hasMany(CustomerLedger::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function cylinders()
    {
        return $this->hasMany(Cylinder::class);
    }
}
