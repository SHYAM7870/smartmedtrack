<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'license_number',
        'pharma_license',
        'registration_number',
        'tax_gst_number',
        'address',
        'factory_location',
        'city',
        'state',
        'pin_code',
        'contact_number',
        'official_email',
        'authorized_person',
        'certifications',
        'documents',
        'logo',
        'bank_name',
        'bank_account_number',
        'bank_ifsc_swift',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
