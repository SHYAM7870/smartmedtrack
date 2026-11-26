<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PharmacyOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'distributor_id',
        'pharmacy_user_id',
        'pharmacy_name',
        'pharmacy_license',
        'contact_person',
        'contact_phone',
        'contact_email',
        'delivery_address',
        'order_date',
        'requested_delivery_date',
        'priority',
        'payment_status',
        'total_amount',
        'status',
        'approved_at',
        'approved_by',
        'approval_notes',
        'rejection_reason',
        'notes',
    ];

    protected $casts = [
        'order_date' => 'date',
        'requested_delivery_date' => 'date',
        'approved_at' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    public function distributor()
    {
        return $this->belongsTo(User::class, 'distributor_id');
    }

    public function pharmacyUser()
    {
        return $this->belongsTo(User::class, 'pharmacy_user_id');
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        return $this->hasMany(PharmacyOrderItem::class, 'pharmacy_order_id');
    }

    public function getMedicineNameAttribute(): string
    {
        return $this->items->first()?->item_name ?? 'Pharmaceutical Formulation';
    }

    public function getQuantityRequestedAttribute(): int
    {
        return (int) ($this->items->sum('quantity_ordered') ?: 0);
    }

    public function getDosageFormAttribute(): string
    {
        return $this->items->first()?->dosage_form ?? 'Standard';
    }

    public function getUrgencyAttribute(): string
    {
        return $this->priority ?? 'normal';
    }

    public function getPharmacyIdAttribute(): ?int
    {
        return $this->pharmacy_user_id;
    }

    public function setPharmacyIdAttribute($value): void
    {
        $this->attributes['pharmacy_user_id'] = $value;
    }
}
