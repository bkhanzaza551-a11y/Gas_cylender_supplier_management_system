<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dealer extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'shop_name',
        'code',
        'phone',
        'email',
        'address',
        'credit_limit',
        'opening_balance',
        'current_balance',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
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

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
