@php
    $role = Auth::check() ? Auth::user()->role : 'admin';
    $roleLayout = match($role) {
        'admin', 'authority' => 'layouts.admin',
        'manufacturer' => 'layouts.manufacturer',
        'distributor', 'distributor_pharmacy', 'pharmacy' => 'layouts.distributor',
        default => 'layouts.admin',
    };
@endphp
@extends($roleLayout)
