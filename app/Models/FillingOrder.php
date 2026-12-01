<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FillingOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'dealer_id',
        'ref_number',
        'order_date',
        'status', // sent, partially_received, completed
        'total_sent_empty',
        'total_received_filled',
        'filling_charge_total',
        'received_date',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'order_date' => 'date',
        'received_date' => 'date',
        'filling_charge_total' => 'decimal:2',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }

    public function items()
    {
        return $this->hasMany(FillingOrderItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
