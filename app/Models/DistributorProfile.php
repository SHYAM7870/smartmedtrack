<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistributorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'organization_name',
        'organization_type',
        'license_number',
        'address',
        'city',
        'state',
        'pin_code',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
