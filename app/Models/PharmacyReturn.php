<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PharmacyReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'return_number',
        'user_id',
        'distributor_id',
        'pharmacy_inventory_id',
        'item_name',
        'batch_number',
        'quantity_returned',
        'return_reason',
        'status',
        'refund_amount',
        'notes',
    ];

    protected $casts = [
        'quantity_returned' => 'integer',
        'refund_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function distributor()
    {
        return $this->belongsTo(User::class, 'distributor_id');
    }

    public function inventory()
    {
        return $this->belongsTo(PharmacyInventory::class, 'pharmacy_inventory_id');
    }
}
