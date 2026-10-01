@extends('layouts.admin')

@section('title', 'Authority Command Center | SmartMedTrack')
@section('page-title', 'Authority Command Center')
@section('page-subtitle', 'Real-Time National Pharmaceutical Supply Chain & Regulatory Surveillance')

@push('styles')
<style>
/* Stat Cards Enhancement */
.stat-card-custom {
    border-radius: 16px;
    padding: 1.3rem 1.4rem;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.stat-card-custom:hover {
    transform: translateY(-3px);
}
.stat-icon-wrap {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    flex-shrink: 0;
    transition: transform 0.2s ease;
}
.stat-card-custom:hover .stat-icon-wrap {
    transform: scale(1.08);
}

.table-custom th {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    color: #64748b;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 12px 16px;
}
.table-custom td {
    padding: 14px 16px;
    vertical-align: middle;
    font-size: 0.85rem;
}

/* Pulse dot for live node */
.live-pulse {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    animation: livePulse 1.8s infinite;
    display: inline-block;
}
@keyframes livePulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}
</style>
@endpush

@section('content')

<!-- 1. GREETING & REGULATORY STATUS BANNER -->
<div class="mb-4 p-4 rounded-4 text-white position-relative overflow-hidden" 
     style="background: linear-gradient(135deg, #061528 0%, #0a2547 50%, #004d43 100%); box-shadow: 0 12px 35px rgba(6, 21, 40, 0.22); border: 1px solid rgba(0, 191, 166, 0.25);">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                <span class="badge px-3 py-1.5 rounded-pill fw-bold" style="background: rgba(0, 191, 166, 0.2); color: #00f0d4; border: 1px solid rgba(0, 191, 166, 0.4);">
                    <i class="bi bi-shield-check me-1"></i> Authority Central Command
                </span>
                <span class="text-light small opacity-75 d-flex align-items-center gap-1">
                    <span class="live-pulse me-1"></span> Blockchain Ledger: <strong>Sync Active (#849,201)</strong>
                </span>
            </div>
            <h3 class="fw-800 mb-1" style="letter-spacing: -0.5px;">Welcome back, {{ Auth::user()->name }}</h3>
            <p class="text-light opacity-75 mb-0 small" style="max-width: 680px;">
                Real-time national pharmaceutical surveillance. Monitor manufacturing output, verify licensed distributors, inspect suspicious QR scans, and issue regulatory recalls.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            <div class="d-inline-flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm btn-outline-light rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#quickRecallModal">
                    <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Issue Emergency Recall
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     2. EXECUTIVE METRICS GRID — COMPLETE SYSTEM OVERVIEW
     ========================================================================== -->
<div class="row g-3 mb-4">

    <!-- Row 1: Organizations Metrics -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-custom" style="border-left: 4px solid #3b82f6;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-muted small fw-semibold">Manufacturers</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ $totalManufacturers }}</h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(59, 130, 246, 0.12); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.25);">
                    <i class="bi bi-building"></i>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <small class="text-muted" style="font-size: 11px;">Pharma Production Hubs</small>
                <a href="{{ route('admin.manufacturers') }}" class="text-decoration-none small fw-bold" style="color: #3b82f6; font-size: 11px;" title="View Manufacturers"><i class="bi bi-arrow-right-circle-fill fs-6"></i></a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-custom" style="border-left: 4px solid #00BFA6;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-muted small fw-semibold">Distributors</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ $totalDistributors }}</h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(0, 191, 166, 0.12); color: #00BFA6; border: 1px solid rgba(0, 191, 166, 0.25);">
                    <i class="bi bi-truck-front-fill"></i>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <small class="text-muted" style="font-size: 11px;">Wholesale & Cold-Chain</small>
                <a href="{{ route('admin.distributors') }}" class="text-decoration-none small fw-bold" style="color: #00BFA6; font-size: 11px;" title="View Distributors"><i class="bi bi-arrow-right-circle-fill fs-6"></i></a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-custom" style="border-left: 4px solid #8b5cf6;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-muted small fw-semibold">Pharmacies</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ $totalPharmacies }}</h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(139, 92, 246, 0.12); color: #8b5cf6; border: 1px solid rgba(139, 92, 246, 0.25);">
                    <i class="bi bi-bag-plus-fill"></i>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <small class="text-muted" style="font-size: 11px;">Community & Clinical</small>
                <a href="{{ route('admin.pharmacies') }}" class="text-decoration-none small fw-bold" style="color: #8b5cf6; font-size: 11px;" title="View Pharmacies"><i class="bi bi-arrow-right-circle-fill fs-6"></i></a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-custom" style="border-left: 4px solid #f59e0b;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-muted small fw-semibold">Pending Registrations</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ $pendingRegistrations }}</h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.25);">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <small class="text-warning fw-semibold" style="font-size: 11px;">Requires Regulatory Review</small>
                <a href="{{ route('admin.users', ['status' => 'pending']) }}" class="text-decoration-none small fw-bold text-warning" style="font-size: 11px;" title="Review Registrations"><i class="bi bi-arrow-right-circle-fill fs-6"></i></a>
            </div>
        </div>
    </div>

    <!-- Row 2: Status & Product Metrics -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-custom">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-muted small fw-semibold">Verified Entities</span>
                    <h3 class="fw-bold text-success mt-1 mb-0">{{ $verifiedOrganizations }}</h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(16, 185, 129, 0.12); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.25);">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
            </div>
            <div class="pt-2 border-top">
                <small class="text-muted" style="font-size: 11px;">Active WHO-GMP Certified Entities</small>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-custom">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-muted small fw-semibold">Suspended Entities</span>
                    <h3 class="fw-bold text-danger mt-1 mb-0">{{ $suspendedOrganizations }}</h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(239, 68, 68, 0.12); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.25);">
                    <i class="bi bi-slash-circle-fill"></i>
                </div>
            </div>
            <div class="pt-2 border-top">
                <small class="text-muted" style="font-size: 11px;">License Revoked / On Hold</small>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-custom">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-muted small fw-semibold">Registered Products</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ $totalProducts }}</h3>
                </div>
                <div class="stat-icon-wrap icon-tile-dark">
                    <i class="bi bi-capsule-pill"></i>
                </div>
            </div>
            <div class="pt-2 border-top">
                <small class="text-muted" style="font-size: 11px;">Approved Formulations</small>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-custom">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-muted small fw-semibold">Total Batches</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ $totalBatches }}</h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(0, 191, 166, 0.12); color: #00BFA6; border: 1px solid rgba(0, 191, 166, 0.25);">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <small class="text-muted" style="font-size: 11px;">Serialized Production Lots</small>
                <a href="{{ route('admin.batches') }}" class="text-decoration-none small fw-bold" style="color: #00BFA6; font-size: 11px;" title="View Batches"><i class="bi bi-arrow-right-circle-fill fs-6"></i></a>
            </div>
        </div>
    </div>

    <!-- Row 3: Surveillance, Recalls & Counterfeits -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-custom" style="border-left: 4px solid #00BFA6;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-muted small fw-semibold">Active Shipments</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">{{ $activeShipments }}</h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(0, 191, 166, 0.12); color: #00BFA6; border: 1px solid rgba(0, 191, 166, 0.25);">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <small class="text-muted" style="font-size: 11px;">In-Transit Live Telemetry</small>
                <a href="{{ route('admin.shipments') }}" class="text-decoration-none small fw-bold" style="color: #00BFA6; font-size: 11px;" title="Track Freight"><i class="bi bi-arrow-right-circle-fill fs-6"></i></a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-custom" style="border-left: 4px solid #ef4444;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-muted small fw-semibold">Recalled Batches</span>
                    <h3 class="fw-bold text-danger mt-1 mb-0">{{ $recalledBatches }}</h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(239, 68, 68, 0.12); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.25);">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <small class="text-danger fw-semibold" style="font-size: 11px;">Active Regulatory Recalls</small>
                <a href="{{ route('admin.batches', ['status' => 'recalled']) }}" class="text-decoration-none small fw-bold text-danger" style="font-size: 11px;" title="Recall Details"><i class="bi bi-arrow-right-circle-fill fs-6"></i></a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-custom" style="border-left: 4px solid #f59e0b;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-muted small fw-semibold">Expired Batches</span>
                    <h3 class="fw-bold text-warning mt-1 mb-0">{{ $expiredBatches }}</h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.25);">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
            <div class="pt-2 border-top">
                <small class="text-muted" style="font-size: 11px;">Past Shelf-Life Limits</small>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-custom" style="border-left: 4px solid #ef4444;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-muted small fw-semibold">Fake / Counterfeits</span>
                    <h3 class="fw-bold text-danger mt-1 mb-0">{{ $suspiciousVerifications }}</h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(239, 68, 68, 0.12); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.25);">
                    <i class="bi bi-shield-x"></i>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <small class="text-danger fw-semibold" style="font-size: 11px;">Counterfeit Alerts</small>
                <a href="{{ route('admin.verifications') }}" class="text-decoration-none small fw-bold text-danger" style="font-size: 11px;" title="Inspect Alerts"><i class="bi bi-arrow-right-circle-fill fs-6"></i></a>
            </div>
        </div>
    </div>

</div>

<!-- ==========================================================================
     3. PENDING REGISTRATION APPROVALS TABLE
     ========================================================================== -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
        <div>
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-hourglass-split text-warning me-1"></i> Pending Organization Applications
            </h6>
            <small class="text-muted" style="font-size: 11px;">Verify pharmaceutical licenses and issue verified authorization credentials.</small>
        </div>
        <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill fw-bold">
            {{ $pendingUsers->count() }} Waiting
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Applicant & Entity</th>
                    <th>Role Type</th>
                    <th>License / Reg No.</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pendingUsers as $pUser)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-2.5">
                            <div style="width: 38px; height: 38px; background: #050E1E; color: #ffffff; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; border: 2px solid #00BFA6;">
                                {{ strtoupper(substr($pUser->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-bold text-dark">{{ $pUser->name }}</div>
                                <div class="text-muted small">{{ $pUser->organization_name }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if ($pUser->role === 'manufacturer' || $pUser->manufacturerProfile)
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 rounded-2">Manufacturer</span>
                        @elseif ($pUser->role === 'pharmacy' || ($pUser->distributorProfile && $pUser->distributorProfile->organization_type === 'pharmacy'))
                            <span class="badge px-2.5 py-1 rounded-2" style="background: #f5f3ff; color: #7c3aed; border: 1px solid #ddd6fe;">Pharmacy</span>
                        @elseif ($pUser->role === 'distributor' || $pUser->role === 'distributor_pharmacy')
                            <span class="badge bg-info-subtle text-info border border-info-subtle px-2.5 py-1 rounded-2">Distributor</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary px-2.5 py-1 rounded-2">{{ ucfirst(str_replace('_', ' ', $pUser->role)) }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($pUser->manufacturerProfile)
                            <code>{{ $pUser->manufacturerProfile->license_number }}</code>
                        @elseif ($pUser->distributorProfile)
                            <code>{{ $pUser->distributorProfile->license_number }}</code>
                        @else
                            <span class="text-muted">Standard</span>
                        @endif
                    </td>
                    <td>
                        <div>{{ $pUser->email }}</div>
                        <div class="text-muted" style="font-size: 11px;">{{ $pUser->phone ?? 'N/A' }}</div>
                    </td>
                    <td>
                        <span class="status-badge-glow badge-pending">
                            <i class="bi bi-hourglass-split me-1"></i> Pending
                        </span>
                    </td>
                    <td class="text-muted" style="font-size: 11px;">{{ $pUser->created_at->format('M d, Y H:i') }}</td>
                    <td class="text-end pe-4">
                        <div class="d-inline-flex gap-2">
                            <form method="POST" action="{{ route('admin.users.approve', $pUser->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success px-3 rounded-2 fw-semibold" title="Approve and activate organization">
                                    <i class="bi bi-check-lg me-1"></i> Approve
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.reject', $pUser->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-2 fw-semibold" title="Reject registration" onclick="return confirm('Are you sure you want to reject this application?');">
                                    <i class="bi bi-x-lg me-1"></i> Reject
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="bi bi-check-circle-fill text-success fs-3 d-block mb-1"></i>
                        No pending applications. All partner registrations are verified and up to date!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ==========================================================================
     4. TWO-COLUMN SURVEILLANCE FEED: COUNTERFEITS & SHIPMENTS
     ========================================================================== -->
<div class="row g-3 mb-4">
    <!-- Counterfeit & Suspicious Scan Alerts -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-shield-exclamation text-danger me-1"></i> Counterfeit QR Scan Alerts
                    </h6>
                    <small class="text-muted" style="font-size: 11px;">High-risk QR scan alerts detected in the field</small>
                </div>
                <a href="{{ route('admin.verifications') }}" class="btn btn-sm btn-light rounded-3 fw-bold text-dark">View All</a>
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse ($suspiciousLogs as $log)
                    <div class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-tile icon-tile-danger">
                                <i class="bi bi-qr-code-scan"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark small">{{ $log->product_name ?? 'Pharmaceutical Item' }}</div>
                                <div class="text-muted" style="font-size: 11px;">
                                    Serial: <code>{{ $log->serial_number }}</code> &bull; Location: {{ $log->location_city ?? 'Unknown' }}
                                </div>
                                <div class="text-danger small mt-1" style="font-size: 11px;">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $log->alert_message }}
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-danger-subtle text-danger px-2.5 py-1 rounded-pill fw-bold mb-1 d-block">Risk {{ $log->risk_score }}%</span>
                            <form method="POST" action="{{ route('admin.verifications.resolve', $log->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 10px;">Resolve</button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-shield-check text-success fs-4 d-block mb-1"></i>
                        No active counterfeit scan threats detected.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Active Shipments Tracker -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-truck text-teal me-1" style="color: #00BFA6;"></i> Live Supply Chain Shipments
                    </h6>
                    <small class="text-muted" style="font-size: 11px;">Real-time freight custody transfers</small>
                </div>
                <a href="{{ route('admin.shipments') }}" class="btn btn-sm btn-light rounded-3 fw-bold text-dark">View All</a>
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse ($activeShipmentsList as $shipment)
                    <div class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-tile icon-tile-teal">
                                <i class="bi bi-box-arrow-up-right"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark small">{{ $shipment->product_name }} ({{ number_format($shipment->quantity) }} units)</div>
                                <div class="text-muted" style="font-size: 11px;">
                                    Tracking: <code>{{ $shipment->tracking_number }}</code> &bull; To: {{ $shipment->receiver_name }}
                                </div>
                                <div class="text-muted" style="font-size: 10px;">
                                    From: {{ $shipment->origin_address }} &rarr; {{ $shipment->destination_address }}
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            @if ($shipment->temperature_alert)
                                <span class="badge bg-danger-subtle text-danger px-2.5 py-1 rounded-pill fw-bold d-block mb-1">
                                    <i class="bi bi-thermometer-high"></i> Temp Alert
                                </span>
                            @else
                                <span class="badge bg-primary-subtle text-primary px-2.5 py-1 rounded-pill fw-bold d-block mb-1">
                                    In Transit
                                </span>
                            @endif
                            <small class="text-muted" style="font-size: 10px;">ETA: {{ $shipment->estimated_delivery ? $shipment->estimated_delivery->format('M d') : 'Pending' }}</small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check-circle text-muted fs-4 d-block mb-1"></i>
                        No active shipments in transit.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     5. RECENT AUDIT ACTIVITIES SECTION
     ========================================================================== -->
<div class="row g-3">
    <!-- Recent Audit Activity Log -->
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-journal-text text-teal me-1" style="color: #00BFA6;"></i> Regulatory Audit Trail
                    </h6>
                    <small class="text-muted" style="font-size: 11px;">Cryptographically logged administrative & supply events</small>
                </div>
                <a href="{{ route('admin.audit-logs') }}" class="btn btn-sm btn-light rounded-3 fw-bold text-dark">Full Audit</a>
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse ($recentActivities as $activity)
                    <div class="list-group-item px-4 py-2.5 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold text-dark small" style="font-size: 12px;">
                                <i class="bi bi-dot fs-5 align-middle" style="color: #00BFA6;"></i>
                                {{ str_replace('_', ' ', $activity->action) }}
                            </div>
                            <div class="text-muted ps-3" style="font-size: 11px;">{{ Str::limit($activity->details, 80) }}</div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-light text-secondary border px-2 py-0.5 rounded-pill" style="font-size: 10px;">{{ $activity->category }}</span>
                            <div class="text-muted mt-1" style="font-size: 10px;">{{ $activity->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">No audit logs recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     MODAL: QUICK EMERGENCY REGULATORY RECALL
     ========================================================================== -->
<div class="modal fade" id="quickRecallModal" tabindex="-1" aria-labelledby="quickRecallLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 bg-danger text-white rounded-top-4">
                <h5 class="modal-title fw-bold" id="quickRecallLabel">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Issue Regulatory Product Recall
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.batches.recall', 1) }}" id="modalRecallForm">
                @csrf
                <div class="modal-body p-4">
                    <p class="text-muted small">
                        Issuing a recall immediately marks the lot as <strong>RECALLED</strong> in the national QR verification ledger, locks downstream distributor dispensing, and alerts all registered pharmacies.
                    </p>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-dark">Target Batch</label>
                        <select class="form-select rounded-3 small" onchange="document.getElementById('modalRecallForm').action = '/admin/batches/' + this.value + '/recall'">
                            @foreach ($recentBatches as $rb)
                                <option value="{{ $rb->id }}">{{ $rb->batch_number }} — {{ $rb->product->product_name ?? 'Medicine' }} ({{ $rb->manufacturer->name ?? 'Mfg' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-dark">Reason for Regulatory Recall *</label>
                        <textarea name="recall_reason" class="form-control rounded-3 small" rows="3" placeholder="Specify failure reason (e.g. Temperature breach, particulate contamination, packaging defect)" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-3 px-4 fw-bold">
                        <i class="bi bi-megaphone-fill me-1"></i> Broadcast Recall Notice
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
