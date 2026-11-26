<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PharmacySaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'pharmacy_sale_id',
        'pharmacy_inventory_id',
        'item_name',
        'dosage_form',
        'strength',
        'batch_number',
        'quantity',
        'unit_price',
        'total_price',
        'dosage_instructions',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function sale()
    {
        return $this->belongsTo(PharmacySale::class, 'pharmacy_sale_id');
    }

    public function inventory()
    {
        return $this->belongsTo(PharmacyInventory::class, 'pharmacy_inventory_id');
    }

    public function getSubtotalAttribute()
    {
        return $this->total_price;
    }

    public function setSubtotalAttribute($value): void
    {
        $this->attributes['total_price'] = $value;
    }
}
