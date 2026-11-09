<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QualityTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_batch_id',
        'test_code',
        'test_type',
        'sample_size',
        'tested_at',
        'testing_laboratory',
        'analyst_name',
        'reviewer_name',
        'parameters',
        'test_result',
        'coa_file',
        'remarks',
    ];

    protected $casts = [
        'tested_at'  => 'date',
        'parameters' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    public function productBatch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }
}
