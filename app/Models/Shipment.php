<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_number',
        'sender_id',
        'receiver_id',
        'receiver_name',
        'batch_id',
        'product_name',
        'quantity',
        'carrier_name',
        'received_quantity',
        'origin_address',

        'destination_address',
        'status',
        'receiving_status',
        'issue_type',
        'issue_description',
        'dispatched_at',
        'estimated_delivery',
        'delivered_at',
        'received_at',
        'received_by',
        'temperature_alert',
    ];

    protected $casts = [
        'dispatched_at' => 'datetime',
        'estimated_delivery' => 'datetime',
        'delivered_at' => 'datetime',
        'received_at' => 'datetime',
        'temperature_alert' => 'boolean',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'batch_id');
    }

    public function receivedByUser()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
