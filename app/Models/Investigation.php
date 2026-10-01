<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investigation extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_number',
        'title',
        'description',
        'incident_type',
        'priority',
        'status',
        'assigned_investigator',
        'target_batch_id',
        'target_user_id',
        'findings',
        'created_by',
    ];

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'target_batch_id');
    }

    public function targetUser()
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
