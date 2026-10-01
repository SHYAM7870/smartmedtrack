<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerificationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'serial_number',
        'product_name',
        'scanned_by_type',
        'location_city',
        'location_country',
        'ip_address',
        'result',
        'risk_score',
        'alert_message',
        'resolved',
        'resolved_by',
    ];

    protected $casts = [
        'resolved' => 'boolean',
    ];

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'batch_id');
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
