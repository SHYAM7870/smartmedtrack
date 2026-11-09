<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistributorInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'product_batch_id',
        'manufacturer_source_type',
        'manufacturer_id',
        'custom_manufacturer_name',
        'custom_manufacturer_details',
        'invoice_file',
        'item_name',
        'generic_name',
        'category',
        'dosage_form',
        'strength',
        'batch_number',
        'current_stock',
        'reorder_level',
        'storage_location',
        'expiry_date',
        'unit_price',
        'unit_of_measurement',
        'status',
        'notes',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'unit_price' => 'decimal:2',
    ];

    protected $appends = [
        'source_display_name',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    public function manufacturer()
    {
        return $this->belongsTo(User::class, 'manufacturer_id');
    }

    public function adjustments()
    {
        return $this->hasMany(InventoryAdjustment::class, 'inventory_id')->orderBy('created_at', 'desc');
    }

    /**
     * Get display name of manufacturer / source
     */
    public function getSourceDisplayNameAttribute(): string
    {
        if ($this->manufacturer_source_type === 'other') {
            return $this->custom_manufacturer_name ?: 'External Supplier / Other';
        }

        if ($this->relationLoaded('manufacturer') && $this->manufacturer) {
            return $this->manufacturer->manufacturerProfile?->company_name 
                ?? $this->manufacturer->organization_name 
                ?? $this->manufacturer->name;
        }

        if ($this->manufacturer_id) {
            $mfg = $this->manufacturer;
            if ($mfg) {
                return $mfg->manufacturerProfile?->company_name ?? $mfg->organization_name ?? $mfg->name;
            }
        }

        $originUser = $this->product?->manufacturer ?? $this->product?->user;
        if ($originUser) {
            return $originUser->manufacturerProfile?->company_name 
                ?? $originUser->organization_name 
                ?? $originUser->name;
        }

        return 'Registered Origin';
    }
}
