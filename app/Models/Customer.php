<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'dealer_id',
        'name',
        'contact_person',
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

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function returns()
    {
        return $this->hasMany(CustomerReturn::class);
    }

    public function customerLedgers()
    {
        return $this->hasMany(CustomerLedger::class);
    }

    public function cylinderBalances()
    {
        return $this->hasMany(CustomerCylinderBalance::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
