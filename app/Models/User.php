<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'profile_image',
        'phone',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function manufacturerProfile()
    {
        return $this->hasOne(ManufacturerProfile::class);
    }

    public function distributorProfile()
    {
        return $this->hasOne(DistributorProfile::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'user_id');
    }

    public function getOrganizationNameAttribute(): string
    {
        if ($this->manufacturerProfile && $this->manufacturerProfile->company_name) {
            return $this->manufacturerProfile->company_name;
        }

        if ($this->distributorProfile && $this->distributorProfile->organization_name) {
            return $this->distributorProfile->organization_name;
        }

        if ($this->role === 'admin' || $this->role === 'authority') {
            return 'SmartMedTrack Authority';
        }

        return $this->name ?? 'SmartMedTrack Entity';
    }

    public function getRoleDisplayNameAttribute(): string
    {
        if ($this->role === 'manufacturer' || $this->manufacturerProfile) {
            return 'Manufacturer';
        }

        if ($this->role === 'pharmacy' || ($this->distributorProfile && $this->distributorProfile->organization_type === 'pharmacy')) {
            return 'Pharmacy';
        }

        if ($this->role === 'distributor' || $this->role === 'distributor_pharmacy') {
            return 'Distributor';
        }

        if ($this->role === 'admin' || $this->role === 'authority') {
            return 'Admin / Authority';
        }

        return ucfirst(str_replace('_', ' ', $this->role ?? 'User'));
    }

    public function isManufacturer(): bool
    {
        return $this->role === 'manufacturer' || $this->manufacturerProfile !== null;
    }

    public function isPharmacy(): bool
    {
        return $this->role === 'pharmacy' || ($this->distributorProfile && $this->distributorProfile->organization_type === 'pharmacy');
    }

    public function isDistributor(): bool
    {
        return $this->role === 'distributor' || ($this->role === 'distributor_pharmacy' && (!$this->distributorProfile || $this->distributorProfile->organization_type !== 'pharmacy'));
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'authority']);
    }
}