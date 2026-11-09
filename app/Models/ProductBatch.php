<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'batch_number',
        'gtin',
        'manufacturing_date',
        'expiry_date',
        'quantity',
        'quantity_reserved',
        'unit_of_measurement',
        'status',
        'recall_reason',
        'recalled_at',
        'released_at',
        'released_by',
        'release_notes',
        'held_at',
        'hold_reason',
        'qr_code_secret',
    ];

    protected $casts = [
        'manufacturing_date' => 'date',
        'expiry_date'        => 'date',
        'recalled_at'        => 'datetime',
        'released_at'        => 'datetime',
        'held_at'            => 'datetime',
    ];

    public function qualityTests()
    {
        return $this->hasMany(QualityTest::class, 'product_batch_id');
    }

    public function releasedByUser()
    {
        return $this->belongsTo(User::class, 'released_by');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function manufacturer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class, 'batch_id');
    }

    public function verificationLogs()
    {
        return $this->hasMany(VerificationLog::class, 'batch_id');
    }

    public function productionRecord()
    {
        return $this->hasOne(ProductionRecord::class, 'product_batch_id');
    }

    public function getDaysToExpiryAttribute(): int
    {
        if (!$this->expiry_date) return 0;
        return now()->startOfDay()->diffInDays($this->expiry_date, false);
    }

    public function getIsNearExpiryAttribute(): bool
    {
        return $this->days_to_expiry >= 0 && $this->days_to_expiry <= 90;
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->days_to_expiry < 0;
    }

    public function reservations()
    {
        return $this->hasMany(StockReservation::class, 'product_batch_id');
    }

    public function getFreeQuantityAttribute(): int
    {
        return (int) max(0, $this->quantity - $this->quantity_reserved);
    }

    public function recalls()
    {
        return $this->hasMany(Recall::class, 'product_batch_id');
    }
}
