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

    public function getCompanyNameAttribute(): ?string
    {
        return $this->organization_name;
    }

    public function setCompanyNameAttribute($value): void
    {
        $this->attributes['organization_name'] = $value;
    }

    public function getPhoneNumberAttribute(): ?string
    {
        return $this->contact_number;
    }

    public function setPhoneNumberAttribute($value): void
    {
        $this->attributes['contact_number'] = $value;
    }

    public function getPostalCodeAttribute(): ?string
    {
        return $this->pin_code;
    }

    public function setPostalCodeAttribute($value): void
    {
        $this->attributes['pin_code'] = $value;
    }

    public function getPharmacistInChargeAttribute(): ?string
    {
        return $this->authorized_person;
    }

    public function setPharmacistInChargeAttribute($value): void
    {
        $this->attributes['authorized_person'] = $value;
    }
}
