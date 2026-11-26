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

    public function distributor()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'batch_id');
    }

    public function receivedByUser()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function getOriginAttribute(): ?string
    {
        return $this->origin_address;
    }

    public function setOriginAttribute($value): void
    {
        $this->attributes['origin_address'] = $value;
    }

    public function getDestinationAttribute(): ?string
    {
        return $this->destination_address;
    }

    public function setDestinationAttribute($value): void
    {
        $this->attributes['destination_address'] = $value;
    }

    public function getCarrierAttribute(): ?string
    {
        return $this->carrier_name;
    }

    public function setCarrierAttribute($value): void
    {
        $this->attributes['carrier_name'] = $value;
    }

    public function getDistributorIdAttribute(): ?int
    {
        return $this->sender_id;
    }

    public function setDistributorIdAttribute($value): void
    {
        $this->attributes['sender_id'] = $value;
    }

    public function getPharmacyIdAttribute(): ?int
    {
        return $this->receiver_id;
    }

    public function setPharmacyIdAttribute($value): void
    {
        $this->attributes['receiver_id'] = $value;
    }

    public function getProductBatchIdAttribute(): ?int
    {
        return $this->batch_id;
    }

    public function setProductBatchIdAttribute($value): void
    {
        $this->attributes['batch_id'] = $value;
    }

    public function getBatchNumberAttribute(): ?string
    {
        return $this->batch?->batch_number ?? $this->product_name ?? 'N/A';
    }
}
