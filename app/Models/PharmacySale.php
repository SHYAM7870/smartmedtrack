<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PharmacySale extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'invoice_number',
        'customer_name',
        'customer_phone',
        'doctor_name',
        'prescription_number',
        'prescription_file',
        'payment_method',
        'payment_status',
        'subtotal',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'notes',
        'dispensed_at',
    ];

    protected $casts = [
        'dispensed_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(PharmacySaleItem::class, 'pharmacy_sale_id');
    }

    public function setPaymentMethodAttribute($value): void
    {
        if ($value === 'online') {
            $value = 'upi';
        }
        $this->attributes['payment_method'] = $value;
    }

    public function getReceiptNumberAttribute(): ?string
    {
        return $this->invoice_number;
    }

    public function setReceiptNumberAttribute($value): void
    {
        $this->attributes['invoice_number'] = $value;
    }

    public function getSaleDateAttribute()
    {
        return $this->dispensed_at;
    }

    public function setSaleDateAttribute($value): void
    {
        $this->attributes['dispensed_at'] = $value;
    }
}
