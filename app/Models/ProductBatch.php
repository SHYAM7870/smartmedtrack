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
        'unit_of_measurement',
        'status',
        'recall_reason',
        'recalled_at',
        'qr_code_secret',
    ];

    protected $casts = [
        'manufacturing_date' => 'date',
        'expiry_date' => 'date',
        'recalled_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function manufacturer()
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
}
