<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockReservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reservation_code',
        'inventory_type',
        'raw_material_id',
        'product_batch_id',
        'reserved_quantity',
        'unit',
        'purpose',
        'reference_id',
        'reserved_for',
        'status',
        'reserved_until',
        'reserved_by',
        'notes',
    ];

    protected $casts = [
        'reserved_quantity' => 'decimal:3',
        'reserved_until'    => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rawMaterial()
    {
        return $this->belongsTo(RawMaterial::class, 'raw_material_id');
    }

    public function productBatch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    public function getItemNameAttribute()
    {
        if ($this->inventory_type === 'raw_material' && $this->rawMaterial) {
            return $this->rawMaterial->material_name . ' (Lot #' . $this->rawMaterial->lot_number . ')';
        }

        if ($this->inventory_type === 'finished_batch' && $this->productBatch) {
            return ($this->productBatch->product->product_name ?? 'Batch') . ' (Batch #' . $this->productBatch->batch_number . ')';
        }

        return 'Item #' . ($this->raw_material_id ?? $this->product_batch_id);
    }
}
