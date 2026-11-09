<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionRecordItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'production_record_id',
        'raw_material_id',
        'lot_number',
        'quantity_consumed',
        'unit',
    ];

    public function record()
    {
        return $this->belongsTo(ProductionRecord::class, 'production_record_id');
    }

    public function rawMaterial()
    {
        return $this->belongsTo(RawMaterial::class, 'raw_material_id');
    }
}
