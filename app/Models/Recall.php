<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recall extends Model
{
    use HasFactory;

    protected $fillable = [
        'recall_number',
        'user_id',
        'product_id',
        'product_batch_id',
        'title',
        'recall_class',
        'recall_reason_category',
        'reason_description',
        'action_required',
        'affected_quantity',
        'returned_quantity',
        'quarantined_quantity',
        'destroyed_quantity',
        'status',
        'initiated_at',
        'completed_at',
    ];

    protected $casts = [
        'initiated_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function manufacturer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    public function returns()
    {
        return $this->hasMany(RecallReturn::class, 'recall_id');
    }

    public function getRecoveryPercentageAttribute(): float
    {
        if ($this->affected_quantity <= 0) {
            return 0.0;
        }
        return round(($this->returned_quantity / $this->affected_quantity) * 100, 1);
    }
}
