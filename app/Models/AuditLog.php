<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'category',
        'entity_type',
        'entity_id',
        'details',
        'ip_address',
        'created_at',
    ];

    protected $casts = [
        'details' => 'array',
        'created_at' => 'datetime',
    ];

    public function getFormattedDetailsAttribute(): string
    {
        $details = $this->details;
        if (is_array($details)) {
            $parts = [];
            foreach ($details as $key => $val) {
                if (is_scalar($val)) {
                    $parts[] = is_numeric($key) ? $val : ucfirst(str_replace('_', ' ', (string) $key)) . ': ' . $val;
                } elseif (is_array($val)) {
                    $parts[] = ucfirst(str_replace('_', ' ', (string) $key)) . ': ' . json_encode($val);
                }
            }
            return !empty($parts) ? implode(' | ', $parts) : json_encode($details);
        }

        if (is_string($details)) {
            $decoded = json_decode($details, true);
            if (is_array($decoded)) {
                $parts = [];
                foreach ($decoded as $key => $val) {
                    if (is_scalar($val)) {
                        $parts[] = is_numeric($key) ? $val : ucfirst(str_replace('_', ' ', (string) $key)) . ': ' . $val;
                    } elseif (is_array($val)) {
                        $parts[] = ucfirst(str_replace('_', ' ', (string) $key)) . ': ' . json_encode($val);
                    }
                }
                return !empty($parts) ? implode(' | ', $parts) : $details;
            }
            return $details;
        }

        return '';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
