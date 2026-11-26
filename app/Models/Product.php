<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_name',
        'generic_name',
        'brand_name',
        'category',
        'dosage_form',
        'strength',
        'composition',
        'unit_of_measurement',
        'classification',
        'storage_conditions',
        'shelf_life',
        'manufacturer_name',
        'regulatory_approval_number',
        'registration_number',
        'description',
        'packaging_type',
        'product_image',
        'status',
    ];

    public function getNameAttribute(): ?string
    {
        return $this->product_name;
    }

    public function manufacturer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function batches()
    {
        return $this->hasMany(ProductBatch::class, 'product_id');
    }

    public function productionPlans()
    {
        return $this->hasMany(ProductionPlan::class, 'product_id');
    }

    public function productionRecords()
    {
        return $this->hasMany(ProductionRecord::class, 'product_id');
    }
}
