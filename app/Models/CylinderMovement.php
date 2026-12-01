<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CylinderMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'cylinder_id',
        'from_holder_type',
        'from_holder_id',
        'to_holder_type',
        'to_holder_id',
        'status_before',
        'status_after',
        'reference_type',
        'reference_id',
        'movement_date',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'movement_date' => 'date',
    ];

    public function cylinder()
    {
        return $this->belongsTo(Cylinder::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
