<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'production_plan_id',
        'product_id',
        'product_batch_id',
        'record_code',
        'batch_number',
        'manufacturing_date',
        'expiry_date',
        'quantity_produced',
        'quantity_rejected',
        'unit_of_measurement',
        'production_line',
        'operator_name',
        'supervisor_name',
        'started_at',
        'completed_at',
        'quality_status',
        'quality_notes',
        'status',
        'remarks',
    ];

    protected $casts = [
        'manufacturing_date' => 'date',
        'expiry_date'        => 'date',
        'started_at'         => 'datetime',
        'completed_at'       => 'datetime',
        'quantity_produced'  => 'decimal:2',
        'quantity_rejected'  => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(ProductionPlan::class, 'production_plan_id');
    }

    public function productionPlan()
    {
        return $this->belongsTo(ProductionPlan::class, 'production_plan_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productBatch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    public function items()
    {
        return $this->hasMany(ProductionRecordItem::class, 'production_record_id');
    }

    public function getYieldPercentageAttribute()
    {
        $total = $this->quantity_produced + $this->quantity_rejected;
        if ($total <= 0) return 0;
        return round(($this->quantity_produced / $total) * 100, 2);
    }
}
