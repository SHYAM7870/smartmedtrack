<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_code',
        'product_id',
        'target_batch_number',
        'planned_quantity',
        'unit_of_measurement',
        'planned_start_date',
        'planned_end_date',
        'priority',
        'status',
        'assigned_line',
        'supervisor_name',
        'notes',
    ];

    protected $casts = [
        'planned_start_date' => 'date',
        'planned_end_date'   => 'date',
        'planned_quantity'   => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function items()
    {
        return $this->hasMany(ProductionPlanItem::class, 'production_plan_id');
    }

    public function records()
    {
        return $this->hasMany(ProductionRecord::class, 'production_plan_id');
    }

    public function getTotalProducedAttribute()
    {
        return $this->records()->sum('quantity_produced');
    }

    public function getProgressPercentageAttribute()
    {
        if ($this->planned_quantity <= 0) return 0;
        $pct = ($this->total_produced / $this->planned_quantity) * 100;
        return min(100, round($pct, 1));
    }
}
