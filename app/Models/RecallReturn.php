<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecallReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'recall_id',
        'user_id',
        'return_reference',
        'return_source_type',
        'returned_by_user_id',
        'source_name',
        'source_location',
        'quantity_returned',
        'disposition_status',
        'lot_condition',
        'inspection_notes',
        'received_at',
        'received_by_officer',
    ];

    protected $casts = [
        'received_at' => 'datetime',
    ];

    public function recall()
    {
        return $this->belongsTo(Recall::class, 'recall_id');
    }

    public function manufacturer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function returnedByUser()
    {
        return $this->belongsTo(User::class, 'returned_by_user_id');
    }
}
