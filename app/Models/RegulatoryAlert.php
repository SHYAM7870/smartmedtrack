<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegulatoryAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'alert_code',
        'title',
        'message',
        'target_role',
        'severity',
        'active',
        'published_at',
        'created_by',
    ];

    protected $casts = [
        'active' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
