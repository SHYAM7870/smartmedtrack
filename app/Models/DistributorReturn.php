<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistributorReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'return_number',
        'distributor_id',
        'pharmacy_order_id',
        'inventory_id',
        'source_type',
        'client_name',
        'item_name',
        'batch_number',
        'quantity_returned',
        'return_reason',
        'condition',
        'disposition',
        'refund_amount',
        'inspection_notes',
        'received_at',
        'processed_by',
    ];

    protected $casts = [
        'received_at' => 'datetime',
        'refund_amount' => 'decimal:2',
    ];

    public function distributor()
    {
        return $this->belongsTo(User::class, 'distributor_id');
    }

    public function inventory()
    {
        return $this->belongsTo(DistributorInventory::class, 'inventory_id');
    }

    public function pharmacyOrder()
    {
        return $this->belongsTo(PharmacyOrder::class, 'pharmacy_order_id');
    }

    public function processedByUser()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
