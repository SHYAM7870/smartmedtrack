<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_batch_id',
        'quantity_ordered',
        'quantity_fulfilled',
        'unit_price',
        'total_price',
        'unit_of_measurement',
        'notes',
    ];

    protected $casts = [
        'quantity_ordered'   => 'decimal:2',
        'quantity_fulfilled' => 'decimal:2',
        'unit_price'         => 'decimal:2',
        'total_price'        => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }
}
