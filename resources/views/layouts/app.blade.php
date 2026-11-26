@php
    $role = Auth::check() ? Auth::user()->role : 'admin';
    if (Auth::check() && Auth::user()->isPharmacy()) {
        $roleLayout = 'layouts.pharmacy';
    } else {
        $roleLayout = match($role) {
            'admin', 'authority' => 'layouts.admin',
            'manufacturer' => 'layouts.manufacturer',
            'distributor', 'distributor_pharmacy' => 'layouts.distributor',
            'pharmacy' => 'layouts.pharmacy',
            default => 'layouts.admin',
        };
    }
@endphp
@extends($roleLayout)
