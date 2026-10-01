@extends('layouts.dashboard')

@section('title', 'Distributor / Pharmacy Workspace | SmartMedTrack')
@section('page-title', 'Distributor / Pharmacy Dashboard')
@section('page-subtitle', 'Supply Chain Operations & Verification Center')

@section('sidebar-menu')
    <a href="{{ route('distributor.dashboard') }}" class="nav-link-custom {{ request()->routeIs('distributor.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="#" onclick="alert('My Organization detailed view active in Account Information.'); return false;" class="nav-link-custom opacity-75">
        <i class="bi bi-shop"></i>
        <span>My Organization</span>
    </a>
    <a href="#" onclick="alert('Notification panel active.'); return false;" class="nav-link-custom opacity-50">
        <i class="bi bi-bell"></i>
        <span>Notifications</span>
    </a>
    <a href="#" onclick="alert('System settings panel locked for current phase.'); return false;" class="nav-link-custom opacity-50">
        <i class="bi bi-gear"></i>
        <span>Settings</span>
    </a>
@endsection

@section('content')
    <!-- WELCOME BANNER -->
    <div class="mb-4 p-4 rounded-4 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #0A192F 0%, #0F2942 60%, #10B981 100%);">
        <div class="row align-items-center">
            <div class="col-md-9">
                <span class="badge bg-teal-subtle text-teal-custom px-3 py-2 rounded-pill fw-semibold mb-2" style="background: rgba(16, 185, 129, 0.2); color: #34D399;">
                    <i class="bi bi-patch-check-fill me-1"></i> Verified {{ ucfirst($user->distributorProfile->organization_type ?? 'Distributor / Pharmacy') }} Partner
                </span>
                <h3 class="fw-bold mb-1">Welcome, {{ $user->name }}</h3>
                <p class="text-light opacity-75 mb-0 small">Your SmartMedTrack {{ $user->distributorProfile->organization_type ?? 'distributor' }} workspace is ready under active authorization.</p>
            </div>
        </div>
    </div>

    <!-- ACCOUNT CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card" style="border-left: 4px solid #10B981;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-semibold">Account Status</span>
                    <div style="width: 40px; height: 40px; background: rgba(16, 185, 129, 0.1); color: #10B981; border-radius: 10px; display: flex; align-items: center; justify-content: center;" class="fs-5">
                        <i class="bi bi-shield-check"></i>
                    </div>
                </div>
                <h4 class="fw-bold text-success mb-0 text-capitalize">{{ $user->status }}</h4>
                <small class="text-muted" style="font-size: 11px;">Verified authority access</small>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-semibold">Organization Name</span>
                    <div style="width: 40px; height: 40px; background: rgba(59, 130, 246, 0.1); color: #3B82F6; border-radius: 10px; display: flex; align-items: center; justify-content: center;" class="fs-5">
                        <i class="bi bi-shop"></i>
                    </div>
                </div>
                <h5 class="fw-bold text-dark mb-0 text-truncate">{{ $user->distributorProfile->organization_name ?? 'N/A' }}</h5>
                <small class="text-muted" style="font-size: 11px;">Registered Supply Partner</small>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-semibold">Organization Type</span>
                    <div style="width: 40px; height: 40px; background: rgba(13, 148, 136, 0.1); color: var(--smt-teal); border-radius: 10px; display: flex; align-items: center; justify-content: center;" class="fs-5">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                </div>
                <h5 class="fw-bold text-teal-custom mb-0 text-capitalize" style="color: var(--smt-teal);">{{ $user->distributorProfile->organization_type ?? 'N/A' }}</h5>
                <small class="text-muted" style="font-size: 11px;">Verified Entity Designation</small>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-semibold">License Status</span>
                    <div style="width: 40px; height: 40px; background: rgba(100, 116, 139, 0.1); color: #64748B; border-radius: 10px; display: flex; align-items: center; justify-content: center;" class="fs-5">
                        <i class="bi bi-card-heading"></i>
                    </div>
                </div>
                <h5 class="fw-bold text-dark mb-0">Active</h5>
                <small class="text-muted text-truncate d-block" style="font-size: 11px;">Lic: {{ $user->distributorProfile->license_number ?? 'N/A' }}</small>
            </div>
        </div>
    </div>

    <!-- ACCOUNT INFORMATION SECTION -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
            <div>
                <h6 class="fw-bold mb-0 text-dark">Distributor / Pharmacy Account Information</h6>
                <small class="text-muted" style="font-size: 11px;">Official partner record registered in SmartMedTrack</small>
            </div>
            <a href="{{ route('profile') }}" class="btn btn-sm btn-outline-teal fw-semibold rounded-2" style="border-color: var(--smt-teal); color: var(--smt-teal);">
                <i class="bi bi-pencil me-1"></i> Edit Profile
            </a>
        </div>
        <div class="card-body px-4 pt-0">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Full Name</small>
                        <span class="fw-bold text-dark fs-6">{{ $user->name }}</span>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Organization Name</small>
                        <span class="fw-bold text-dark fs-6">{{ $user->distributorProfile->organization_name ?? 'N/A' }}</span>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Organization Type</small>
                        <span class="fw-bold text-teal-custom fs-6 text-capitalize" style="color: var(--smt-teal);">{{ $user->distributorProfile->organization_type ?? 'N/A' }}</span>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">License Number</small>
                        <span class="fw-bold text-dark fs-6">{{ $user->distributorProfile->license_number ?? 'N/A' }}</span>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Email Address</small>
                        <span class="fw-bold text-dark fs-6">{{ $user->email }}</span>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Phone Number</small>
                        <span class="fw-bold text-dark fs-6">{{ $user->phone }}</span>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">City & State</small>
                        <span class="fw-bold text-dark fs-6">{{ $user->distributorProfile->city ?? '' }}, {{ $user->distributorProfile->state ?? '' }}</span>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Account Status</small>
                        <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill mt-1">Approved & Verified</span>
                    </div>
                </div>

                <div class="col-12">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Address</small>
                        <span class="fw-medium text-dark fs-6">{{ $user->distributorProfile->address ?? 'N/A' }} — PIN: {{ $user->distributorProfile->pin_code ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STATUS WORKSPACE NOTICE -->
    <div class="alert alert-success border-0 rounded-4 p-4 d-flex align-items-center gap-3 bg-success-subtle text-success-emphasis">
        <i class="bi bi-check-circle-fill fs-2 text-success"></i>
        <div>
            <h6 class="fw-bold mb-1">Your SmartMedTrack workspace is ready.</h6>
            <p class="mb-0 small opacity-85">Authentication, role middleware, and pharmacy license authorizations are active. Inventory and shipment tracking modules will be implemented in future updates.</p>
        </div>
    </div>
@endsection
