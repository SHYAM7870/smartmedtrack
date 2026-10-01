@extends('layouts.dashboard')

@section('sidebar-menu')
<a href="{{ route('admin.dashboard') }}" class="nav-link-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Dashboard Overview">
    <i class="bi bi-speedometer2"></i>
    <span>Dashboard</span>
</a>
<a href="{{ route('admin.organizations') }}" class="nav-link-custom {{ request()->routeIs('admin.organizations*') || request()->routeIs('admin.manufacturers') || request()->routeIs('admin.distributors') || request()->routeIs('admin.pharmacies') ? 'active' : '' }}" title="Organizations Registry">
    <i class="bi bi-building-gear"></i>
    <span>Organizations Registry</span>
</a>
<a href="{{ route('admin.users') }}" class="nav-link-custom {{ request()->routeIs('admin.users*') ? 'active' : '' }}" title="User Accounts">
    <i class="bi bi-people-fill"></i>
    <span>User Accounts</span>
</a>
<a href="{{ route('admin.medicines') }}" class="nav-link-custom {{ request()->routeIs('admin.medicines*') || request()->routeIs('admin.products*') ? 'active' : '' }}" title="Medicines Catalog">
    <i class="bi bi-capsule"></i>
    <span>Medicines Catalog</span>
</a>
<a href="{{ route('admin.batches') }}" class="nav-link-custom {{ request()->routeIs('admin.batches*') ? 'active' : '' }}" title="Batches & Recalls">
    <i class="bi bi-boxes"></i>
    <span>Batches & Recalls</span>
</a>
<a href="{{ route('admin.shipments') }}" class="nav-link-custom {{ request()->routeIs('admin.shipments*') ? 'active' : '' }}" title="Shipments Surveillance">
    <i class="bi bi-truck-front-fill"></i>
    <span>Shipments Tracking</span>
</a>
<a href="{{ route('admin.verifications') }}" class="nav-link-custom {{ request()->routeIs('admin.verifications*') ? 'active' : '' }}" title="Counterfeit Scans">
    <i class="bi bi-qr-code-scan"></i>
    <span>Counterfeit & Scans</span>
</a>
<a href="{{ route('admin.investigations') }}" class="nav-link-custom {{ request()->routeIs('admin.investigations*') ? 'active' : '' }}" title="Regulatory Investigations">
    <i class="bi bi-search"></i>
    <span>Investigations</span>
</a>
<a href="{{ route('admin.audit-logs') }}" class="nav-link-custom {{ request()->routeIs('admin.audit-logs*') ? 'active' : '' }}" title="System Audit Logs">
    <i class="bi bi-journal-text"></i>
    <span>Audit Logs</span>
</a>
@endsection     