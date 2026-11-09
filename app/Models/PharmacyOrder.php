<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PharmacyOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'distributor_id',
        'pharmacy_user_id',
        'pharmacy_name',
        'pharmacy_license',
        'contact_person',
        'contact_phone',
        'contact_email',
        'delivery_address',
        'order_date',
        'requested_delivery_date',
        'priority',
        'payment_status',
        'total_amount',
        'status',
        'approved_at',
        'approved_by',
        'approval_notes',
        'rejection_reason',
        'notes',
    ];

    protected $casts = [
        'order_date' => 'date',
        'requested_delivery_date' => 'date',
        'approved_at' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    public function distributor()
    {
        return $this->belongsTo(User::class, 'distributor_id');
    }

    public function pharmacyUser()
    {
        return $this->belongsTo(User::class, 'pharmacy_user_id');
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        return $this->hasMany(PharmacyOrderItem::class, 'pharmacy_order_id');
    }
}
