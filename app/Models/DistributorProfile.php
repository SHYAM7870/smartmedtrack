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
        'registration_number',
        'license_number',
        'tax_gst_number',
        'address',
        'warehouse_location',
        'city',
        'state',
        'pin_code',
        'contact_number',
        'official_email',
        'authorized_person',
        'certifications',
        'documents',
        'logo',
        'cold_storage_capacity',
        'gdp_license',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
