@extends('layouts.admin')

@section('title', 'User Details — ' . $user->name . ' | SmartMedTrack')
@section('page-title', 'User & Organization Details')
@section('page-subtitle', 'Detailed credentials, regulatory licenses, and security activity history')

@section('content')

<!-- BREADCRUMB -->
<div class="mb-3">
    <a href="{{ route('admin.users') }}" class="text-decoration-none small text-muted">
        <i class="bi bi-arrow-left me-1"></i> Back to Organizations Registry
    </a>
</div>

<!-- USER PROFILE HERO CARD -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width: 64px; height: 64px; background: #071A33; color: #ffffff; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: 800; border: 3px solid var(--smt-teal);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h4 class="fw-bold text-dark mb-0">{{ $user->name }}</h4>
                        @if ($user->status === 'approved')
                            <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill fw-bold">Active & Verified</span>
                        @elseif ($user->status === 'pending')
                            <span class="badge bg-warning-subtle text-warning px-3 py-1 rounded-pill fw-bold">Pending Approval</span>
                        @elseif ($user->status === 'suspended')
                            <span class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill fw-bold">Suspended</span>
                        @elseif ($user->status === 'deactivated')
                            <span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill fw-bold">Deactivated</span>
                        @else
                            <span class="badge bg-danger text-white px-3 py-1 rounded-pill fw-bold">Rejected</span>
                        @endif
                    </div>
                    <div class="text-muted small">
                        <strong>{{ $user->organization_name }}</strong> &bull; Registered Role: <span class="text-capitalize fw-bold text-dark">{{ str_replace('_', ' ', $user->role) }}</span>
                    </div>
                    <div class="text-muted" style="font-size: 11px;">
                        Member since {{ $user->created_at->format('F d, Y H:i') }} ({{ $user->created_at->diffForHumans() }})
                    </div>
                </div>
            </div>

            <!-- ACTION CONTROLS BUTTONS -->
            <div class="d-flex flex-wrap gap-2">
                @if ($user->status !== 'approved')
                    <form method="POST" action="{{ route('admin.users.activate', $user->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success px-3 rounded-3 fw-bold">
                            <i class="bi bi-check-circle-fill me-1"></i> Activate User
                        </button>
                    </form>
                @endif

                @if ($user->status === 'approved')
                    <form method="POST" action="{{ route('admin.users.suspend', $user->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-warning px-3 rounded-3 fw-semibold" onclick="return confirm('Suspend user access?');">
                            <i class="bi bi-slash-circle me-1"></i> Suspend
                        </button>
                    </form>
                @endif

                @if ($user->status !== 'deactivated')
                    <form method="POST" action="{{ route('admin.users.deactivate', $user->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary px-3 rounded-3 fw-semibold" onclick="return confirm('Deactivate user account?');">
                            <i class="bi bi-power me-1"></i> Deactivate
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.users.reactivate', $user->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-success px-3 rounded-3 fw-semibold">
                            <i class="bi bi-arrow-repeat me-1"></i> Reactivate
                        </button>
                    </form>
                @endif

                <form method="POST" action="{{ route('admin.users.reset-access', $user->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-primary px-3 rounded-3 fw-bold" onclick="return confirm('Generate secure temporary password for {{ $user->name }}?');">
                        <i class="bi bi-key-fill me-1"></i> Reset Access
                    </button>
                </form>

                @if ($user->id !== Auth::id())
                <form method="POST" action="{{ route('admin.users.delete', $user->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger px-3 rounded-3 fw-bold" onclick="return confirm('⚠️ PERMANENT DELETION WARNING:\n\nAre you sure you want to permanently delete the account for {{ $user->name }} ({{ $user->email }})?\n\nThis action cannot be undone.');">
                        <i class="bi bi-trash3-fill me-1"></i> Delete Account
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- DETAILS GRID: 2 COLUMNS -->
<div class="row g-4 mb-4">
    <!-- Column 1: Organization & Licensing Credentials -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3 px-4 border-bottom-0">
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-patch-check-fill text-teal me-1" style="color: var(--smt-teal);"></i> Regulatory & Organization Credentials
                </h6>
            </div>
            <div class="card-body p-4 pt-0">
                <div class="list-group list-group-flush small">
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Account Email</span>
                        <strong class="text-dark">{{ $user->email }}</strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Telephone / Mobile</span>
                        <strong class="text-dark">{{ $user->phone ?? 'Not provided' }}</strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Organization Name</span>
                        <strong class="text-dark">{{ $user->organization_name }}</strong>
                    </div>

                    @if ($user->manufacturerProfile)
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Manufacturing License</span>
                        <code>{{ $user->manufacturerProfile->license_number }}</code>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Company Registration No.</span>
                        <strong class="text-dark">{{ $user->manufacturerProfile->registration_number }}</strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Physical Facility Location</span>
                        <strong class="text-dark text-end" style="max-width: 250px;">{{ $user->manufacturerProfile->address }}, {{ $user->manufacturerProfile->city }}, {{ $user->manufacturerProfile->state }} {{ $user->manufacturerProfile->pin_code }}</strong>
                    </div>
                    @elseif ($user->distributorProfile)
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Operating License</span>
                        <code>{{ $user->distributorProfile->license_number }}</code>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Entity Type</span>
                        <span class="badge bg-light text-dark border text-capitalize">{{ $user->distributorProfile->organization_type }}</span>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Address</span>
                        <strong class="text-dark text-end" style="max-width: 250px;">{{ $user->distributorProfile->address }}, {{ $user->distributorProfile->city }}, {{ $user->distributorProfile->state }} {{ $user->distributorProfile->pin_code }}</strong>
                    </div>
                    @else
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between">
                        <span class="text-muted">Authority Role</span>
                        <strong class="text-dark">Regulatory Administrator</strong>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Column 2: Supply Chain Network Footprint -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3 px-4 border-bottom-0">
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-diagram-3-fill text-primary me-1"></i> Supply Chain Footprint & Volume
                </h6>
            </div>
            <div class="card-body p-4 pt-0">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <span class="text-muted small fw-semibold d-block mb-1">Catalog Products</span>
                            <h3 class="fw-bold text-dark mb-0">{{ $user->products->count() }}</h3>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <span class="text-muted small fw-semibold d-block mb-1">Registered Batches</span>
                            <h3 class="fw-bold text-dark mb-0">{{ $batchesCount }}</h3>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 bg-light rounded-3 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted small fw-semibold d-block">Logistics Transfers</span>
                                <strong class="text-dark">{{ $shipmentsCount }} Shipments Dispatched / Received</strong>
                            </div>
                            <i class="bi bi-truck fs-3 text-teal" style="color: var(--smt-teal);"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ACTIVITY & LOGIN AUDIT HISTORY -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4 border-bottom-0">
        <h6 class="fw-bold mb-0 text-dark">
            <i class="bi bi-clock-history text-teal me-1" style="color: var(--smt-teal);"></i> Login & Activity Audit Trail
        </h6>
        <small class="text-muted" style="font-size: 11px;">Chronological security events associated with this account</small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted text-uppercase" style="font-size: 10px;">
                <tr>
                    <th class="ps-4">Timestamp (UTC)</th>
                    <th>Action Event</th>
                    <th>Category</th>
                    <th>Details & Diagnostics</th>
                    <th class="pe-4">Source IP</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($activityHistory as $act)
                <tr>
                    <td class="ps-4 font-monospace text-muted">{{ $act->created_at->format('Y-m-d H:i:s') }}</td>
                    <td>
                        <span class="badge bg-light text-dark border font-monospace">{{ $act->action }}</span>
                    </td>
                    <td>
                        <span class="badge bg-primary-subtle text-primary">{{ $act->category }}</span>
                    </td>
                    <td>
                        <div class="text-dark">{{ $act->formatted_details }}</div>
                    </td>
                    <td class="pe-4 font-monospace text-muted">{{ $act->ip_address ?? '127.0.0.1' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                        No historical security activity logged for this account.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
