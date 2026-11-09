<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RawMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'material_name',
        'material_code',
        'category',
        'supplier_name',
        'supplier_contact',
        'supplier_email',
        'country_of_origin',
        'lot_number',
        'invoice_number',
        'received_date',
        'expiry_date',
        'manufacture_date',
        'quantity_received',
        'quantity_available',
        'quantity_consumed',
        'quantity_reserved',
        'unit',
        'storage_location',
        'storage_conditions',
        'quality_status',
        'status',
        'defect_remarks',
        'coa_document',
        'notes',
    ];

    protected $casts = [
        'received_date'    => 'date',
        'expiry_date'      => 'date',
        'manufacture_date' => 'date',
    ];

    public function manufacturer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Returns number of days until expiry. Negative = already expired.
     */
    public function getDaysToExpiryAttribute(): int
    {
        return now()->startOfDay()->diffInDays($this->expiry_date, false);
    }

    /**
     * True if within 90 days of expiry.
     */
    public function getIsNearExpiryAttribute(): bool
    {
        return $this->days_to_expiry >= 0 && $this->days_to_expiry <= 90;
    }

    /**
     * True if expiry date has passed.
     */
    public function getIsExpiredAttribute(): bool
    {
        return $this->days_to_expiry < 0;
    }

    public function planItems()
    {
        return $this->hasMany(ProductionPlanItem::class, 'raw_material_id');
    }

    public function recordItems()
    {
        return $this->hasMany(ProductionRecordItem::class, 'raw_material_id');
    }

    public function reservations()
    {
        return $this->hasMany(StockReservation::class, 'raw_material_id');
    }

    public function getFreeQuantityAttribute(): float
    {
        return (float) max(0, $this->quantity_available - $this->quantity_reserved);
    }
}
