<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PharmacyOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'pharmacy_order_id',
        'inventory_id',
        'item_name',
        'dosage_form',
        'strength',
        'batch_number',
        'quantity_ordered',
        'quantity_fulfilled',
        'unit_price',
        'total_price',
        'unit_of_measurement',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(PharmacyOrder::class, 'pharmacy_order_id');
    }

    public function inventory()
    {
        return $this->belongsTo(DistributorInventory::class, 'inventory_id');
    }
}
