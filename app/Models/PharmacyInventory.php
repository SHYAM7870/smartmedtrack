<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PharmacyInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'distributor_id',
        'product_id',
        'product_batch_id',
        'item_name',
        'generic_name',
        'category',
        'dosage_form',
        'strength',
        'batch_number',
        'current_stock',
        'reorder_level',
        'shelf_location',
        'expiry_date',
        'unit_price',
        'cost_price',
        'unit_of_measurement',
        'status',
        'supplier_name',
        'barcode_gtin',
        'notes',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'unit_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'current_stock' => 'integer',
        'reorder_level' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function distributor()
    {
        return $this->belongsTo(User::class, 'distributor_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    public function saleItems()
    {
        return $this->hasMany(PharmacySaleItem::class, 'pharmacy_inventory_id');
    }

    public function setStatusAttribute($value): void
    {
        if ($value === 'active') {
            $value = 'in_stock';
        }
        $this->attributes['status'] = $value;
    }

    public function getDaysToExpiryAttribute(): int
    {
        if (!$this->expiry_date) {
            return 999;
        }
        return (int) now()->startOfDay()->diffInDays($this->expiry_date, false);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function getIsNearExpiryAttribute(): bool
    {
        return $this->expiry_date && $this->days_to_expiry >= 0 && $this->days_to_expiry <= 90;
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->current_stock <= $this->reorder_level && $this->current_stock > 0;
    }

    public function getIsOutOfStockAttribute(): bool
    {
        return $this->current_stock <= 0;
    }
}
