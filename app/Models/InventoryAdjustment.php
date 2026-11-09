<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_id',
        'user_id',
        'adjustment_type',
        'quantity_before',
        'quantity_change',
        'quantity_after',
        'reason',
    ];

    public function inventory()
    {
        return $this->belongsTo(DistributorInventory::class, 'inventory_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
