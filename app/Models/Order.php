<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'manufacturer_id',
        'distributor_id',
        'distributor_name',
        'distributor_email',
        'distributor_phone',
        'shipping_address',
        'order_date',
        'requested_delivery_date',
        'expected_dispatch_date',
        'priority',
        'payment_terms',
        'total_amount',
        'currency',
        'status',
        'approved_at',
        'approved_by',
        'approval_notes',
        'rejection_reason',
        'notes',
    ];

    protected $casts = [
        'order_date'              => 'date',
        'requested_delivery_date' => 'date',
        'expected_dispatch_date'  => 'date',
        'approved_at'             => 'datetime',
        'total_amount'            => 'decimal:2',
    ];

    public function manufacturer()
    {
        return $this->belongsTo(User::class, 'manufacturer_id');
    }

    public function distributor()
    {
        return $this->belongsTo(User::class, 'distributor_id');
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reservations()
    {
        return $this->hasMany(StockReservation::class, 'reference_id', 'order_number');
    }
}
