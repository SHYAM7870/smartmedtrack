<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'name',
        'email',
        'profile_image',
        'phone',
        'password',
        'role',
        'status',
    ];

    protected static function booted(): void
    {
        static::saving(function ($user) {
            if (!empty($user->first_name) || !empty($user->last_name)) {
                $user->name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
            }
        });
    }

    public function getFirstNameAttribute($value): string
    {
        if (!empty($value)) {
            return $value;
        }

        if (!empty($this->attributes['name'])) {
            $parts = preg_split('/\s+/', trim($this->attributes['name']));
            return $parts[0] ?? '';
        }

        return '';
    }

    public function getLastNameAttribute($value): ?string
    {
        if (!empty($value)) {
            return $value;
        }

        if (!empty($this->attributes['name'])) {
            $parts = explode(' ', trim($this->attributes['name']), 2);
            return $parts[1] ?? '';
        }

        return '';
    }

    public function getNameAttribute($value): string
    {
        if (!empty($this->attributes['first_name']) || !empty($this->attributes['last_name'])) {
            return trim(($this->attributes['first_name'] ?? '') . ' ' . ($this->attributes['last_name'] ?? ''));
        }

        return $value ?? '';
    }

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

    public function rawMaterials()
    {
        return $this->hasMany(RawMaterial::class, 'user_id');
    }

    public function productionPlans()
    {
        return $this->hasMany(ProductionPlan::class, 'user_id');
    }

    public function productionRecords()
    {
        return $this->hasMany(ProductionRecord::class, 'user_id');
    }

    public function pharmacyOrders()
    {
        return $this->hasMany(PharmacyOrder::class, 'pharmacy_user_id');
    }

    public function pharmacyInventories()
    {
        return $this->hasMany(PharmacyInventory::class, 'user_id');
    }

    public function pharmacySales()
    {
        return $this->hasMany(PharmacySale::class, 'user_id');
    }

    public function pharmacyReturns()
    {
        return $this->hasMany(PharmacyReturn::class, 'user_id');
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