@extends('layouts.admin')

@section('title', 'User & Organization Management | SmartMedTrack')
@section('page-title', 'User & Organization Management')
@section('page-subtitle', 'Manage authenticated manufacturers, distributors, pharmacies, and regulatory authorities')

@push('styles')
<style>
.user-table {
    width: 100%;
    margin: 0;
}
.user-table thead th {
    padding: 10px 10px;
    font-size: 10.5px;
    letter-spacing: 0.03em;
    white-space: nowrap;
}
.user-table tbody td {
    padding: 10px 10px;
    font-size: 12.5px;
    vertical-align: middle;
}
.user-avatar-badge {
    width: 34px;
    height: 34px;
    background: #071A33;
    color: #ffffff;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.85rem;
    flex-shrink: 0;
    border: 2px solid rgba(0, 191, 166, 0.35);
}
.stat-pill {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s;
}
.stat-pill:hover {
    transform: translateY(-1px);
}
.pill-all { background: #f1f5f9; color: #334155; }
.pill-active { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
.pill-pending { background: #fefce8; color: #ca8a04; border: 1px solid #fef08a; }
.pill-suspended { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
.pill-deactivated { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }
</style>
@endpush

@section('content')

<!-- 1. TOP METRIC BADGES BAR -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('admin.users') }}" class="stat-pill pill-all">
        <i class="bi bi-people-fill"></i> Total Users: <strong>{{ $totalUsersCount }}</strong>
    </a>
    <a href="{{ route('admin.users', ['status' => 'approved']) }}" class="stat-pill pill-active">
        <i class="bi bi-check-circle-fill"></i> Active & Verified: <strong>{{ $approvedCount }}</strong>
    </a>
    <a href="{{ route('admin.users', ['status' => 'pending']) }}" class="stat-pill pill-pending">
        <i class="bi bi-hourglass-split"></i> Pending Approvals: <strong>{{ $pendingCount }}</strong>
    </a>
    <a href="{{ route('admin.users', ['status' => 'suspended']) }}" class="stat-pill pill-suspended">
        <i class="bi bi-slash-circle-fill"></i> Suspended: <strong>{{ $suspendedCount }}</strong>
    </a>
    <a href="{{ route('admin.users', ['status' => 'deactivated']) }}" class="stat-pill pill-deactivated">
        <i class="bi bi-x-circle-fill"></i> Deactivated: <strong>{{ $deactivatedCount }}</strong>
    </a>
</div>

<!-- 2. SEARCH & ADVANCED FILTER BAR -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.users') }}" class="row g-2 align-items-center">
            <!-- Search Keyword -->
            <div class="col-lg-4 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 py-2" placeholder="Search by name, organization, email, license..." value="{{ request('search') }}">
                </div>
            </div>

            <!-- Role Filter -->
            <div class="col-lg-3 col-md-3">
                <select name="role" class="form-select form-select-sm py-2" onchange="this.form.submit()">
                    <option value="">All Roles (Manufacturers, Distributors, Pharmacies)</option>
                    <option value="manufacturer" {{ request('role') === 'manufacturer' ? 'selected' : '' }}>Manufacturers</option>
                    <option value="distributor" {{ request('role') === 'distributor' ? 'selected' : '' }}>Distributors</option>
                    <option value="pharmacy" {{ request('role') === 'pharmacy' ? 'selected' : '' }}>Pharmacies</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin / Authorities</option>
                </select>
            </div>

            <!-- Status Filter -->
            <div class="col-lg-3 col-md-2">
                <select name="status" class="form-select form-select-sm py-2" onchange="this.form.submit()">
                    <option value="">All Account Statuses</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved / Active</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Review</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    <option value="deactivated" {{ request('status') === 'deactivated' ? 'selected' : '' }}>Deactivated</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="col-lg-2 col-md-2 text-end d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-dark w-100 fw-bold py-2">Filter</button>
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-light border py-2" title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- 3. USERS & ORGANIZATIONS DATA TABLE -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
        <div>
            <h6 class="fw-bold mb-0 text-dark">{{ $pageTitle }} ({{ $users->count() }})</h6>
            <small class="text-muted" style="font-size: 11px;">Select a user to view full profile, verify credentials, reset access, adjust status, or permanently delete.</small>
        </div>
        <a href="{{ route('admin.reports.export', ['type' => 'users']) }}" class="btn btn-sm btn-outline-secondary rounded-3 fw-bold">
            <i class="bi bi-download me-1"></i> Export Report
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 user-table">
            <thead class="table-light text-muted text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">
                <tr>
                    <th class="ps-3" style="width: 26%;">Entity & User</th>
                    <th style="width: 12%;">Role</th>
                    <th style="width: 16%;">License / Reg</th>
                    <th style="width: 18%;">Contact & Location</th>
                    <th style="width: 12%;">Account Status</th>
                    <th style="width: 8%;">Registered</th>
                    <th class="text-end pe-3" style="width: 8%;">Actions</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($users as $user)
                <tr>
                    <!-- Entity & User -->
                    <td class="ps-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="user-avatar-badge">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="fw-bold text-dark text-decoration-none hover-teal text-truncate d-block" style="font-size: 0.88rem; max-width: 200px;">
                                    {{ $user->name }}
                                </a>
                                <div class="text-muted small fw-semibold text-truncate" style="max-width: 200px;">{{ $user->organization_name }}</div>
                                <div class="text-muted text-truncate" style="font-size: 10px; max-width: 200px;">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>

                    <!-- Role -->
                    <td>
                        @if ($user->role === 'manufacturer' || $user->manufacturerProfile)
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 rounded-2 fw-semibold">
                                <i class="bi bi-building me-1"></i> Manufacturer
                            </span>
                        @elseif ($user->role === 'pharmacy' || ($user->distributorProfile && $user->distributorProfile->organization_type === 'pharmacy'))
                            <span class="badge px-2.5 py-1 rounded-2 fw-semibold" style="background: #f5f3ff; color: #7c3aed; border: 1px solid #ddd6fe;">
                                <i class="bi bi-bag-plus me-1"></i> Pharmacy
                            </span>
                        @elseif ($user->role === 'distributor' || $user->role === 'distributor_pharmacy')
                            <span class="badge bg-info-subtle text-info border border-info-subtle px-2.5 py-1 rounded-2 fw-semibold">
                                <i class="bi bi-truck me-1"></i> Distributor
                            </span>
                        @else
                            <span class="badge bg-dark text-white px-2.5 py-1 rounded-2 fw-bold">
                                <i class="bi bi-shield-lock me-1"></i> Admin / Authority
                            </span>
                        @endif
                    </td>

                    <!-- License -->
                    <td>
                        @if ($user->manufacturerProfile)
                            <div><code>{{ $user->manufacturerProfile->license_number }}</code></div>
                            <small class="text-muted" style="font-size: 10px;">Reg: {{ $user->manufacturerProfile->registration_number }}</small>
                        @elseif ($user->distributorProfile)
                            <div><code>{{ $user->distributorProfile->license_number }}</code></div>
                            <small class="text-muted" style="font-size: 10px;">State Authorized</small>
                        @else
                            <span class="text-muted font-monospace" style="font-size: 11px;">SYSTEM_ROOT</span>
                        @endif
                    </td>

                    <!-- Contact & Location -->
                    <td style="max-width: 170px;">
                        <div><i class="bi bi-telephone text-muted me-1" style="font-size: 10px;"></i> {{ $user->phone ?? 'N/A' }}</div>
                        <div class="text-muted text-truncate" style="font-size: 11px;">
                            <i class="bi bi-geo-alt text-muted" style="font-size: 10px;"></i>
                            @if ($user->manufacturerProfile)
                                {{ $user->manufacturerProfile->city }}, {{ $user->manufacturerProfile->state }}
                            @elseif ($user->distributorProfile)
                                {{ $user->distributorProfile->city }}, {{ $user->distributorProfile->state }}
                            @else
                                National HQ
                            @endif
                        </div>
                    </td>

                    <!-- Status -->
                    <td>
                        @if ($user->status === 'approved' || $user->status === 'verified')
                            <span class="badge bg-success-subtle text-success px-2.5 py-1 rounded-pill fw-semibold">
                                <i class="bi bi-check-circle-fill me-1"></i> Active / Approved
                            </span>
                        @elseif ($user->status === 'under_review')
                            <span class="badge bg-info-subtle text-info px-2.5 py-1 rounded-pill fw-semibold">
                                <i class="bi bi-search me-1"></i> Under Review
                            </span>
                        @elseif ($user->status === 'pending')
                            <span class="badge bg-warning-subtle text-warning px-2.5 py-1 rounded-pill fw-semibold">
                                <i class="bi bi-hourglass-split me-1"></i> Pending Review
                            </span>
                        @elseif ($user->status === 'suspended' || $user->status === 'blocked')
                            <span class="badge bg-danger-subtle text-danger px-2.5 py-1 rounded-pill fw-semibold">
                                <i class="bi bi-slash-circle me-1"></i> Blocked / Suspended
                            </span>
                        @elseif ($user->status === 'deactivated')
                            <span class="badge bg-secondary-subtle text-secondary px-2.5 py-1 rounded-pill fw-semibold">
                                <i class="bi bi-power me-1"></i> Deactivated
                            </span>
                        @elseif ($user->status === 'expired')
                            <span class="badge bg-secondary text-white px-2.5 py-1 rounded-pill fw-semibold">
                                <i class="bi bi-clock-history me-1"></i> Expired
                            </span>
                        @else
                            <span class="badge bg-danger text-white px-2.5 py-1 rounded-pill fw-semibold">Rejected</span>
                        @endif
                    </td>

                    <!-- Registered Date -->
                    <td class="text-muted text-nowrap">{{ $user->created_at->format('M d, Y') }}</td>

                    <!-- Actions -->
                    <td class="text-end pe-3">
                        <div class="d-inline-flex gap-1 align-items-center">
                            <!-- View Details Button -->
                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-light border rounded-2 px-2 py-1" title="View Full Profile & Activity Logs">
                                <i class="bi bi-eye text-primary"></i>
                            </a>

                            <!-- Management Dropdown -->
                            @if ($user->role !== 'admin')
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border rounded-2 dropdown-toggle px-2 py-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-gear"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 small">
                                    <li>
                                        <a class="dropdown-item py-1.5" href="{{ route('admin.users.show', $user->id) }}">
                                            <i class="bi bi-person-lines-fill me-2 text-primary"></i> View User Details & Audit
                                        </a>
                                    </li>

                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li class="dropdown-header text-uppercase font-monospace text-muted" style="font-size: 10px;">Change Account Status</li>

                                    <!-- Activate / Approve -->
                                    @if (!in_array($user->status, ['approved', 'verified']))
                                    <li>
                                        <form method="POST" action="{{ route('admin.users.update-status', $user->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="dropdown-item py-1.5 text-success fw-semibold">
                                                <i class="bi bi-check-circle me-2"></i> Approve / Activate
                                            </button>
                                        </form>
                                    </li>
                                    @endif

                                    <!-- Block / Suspend -->
                                    @if ($user->status !== 'suspended')
                                    <li>
                                        <form method="POST" action="{{ route('admin.users.update-status', $user->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="suspended">
                                            <button type="submit" class="dropdown-item py-1.5 text-danger fw-semibold" onclick="return confirm('Block / Suspend account for {{ $user->name }}?');">
                                                <i class="bi bi-slash-circle me-2"></i> Block / Suspend
                                            </button>
                                        </form>
                                    </li>
                                    @endif

                                    <!-- Under Review -->
                                    @if ($user->status !== 'under_review')
                                    <li>
                                        <form method="POST" action="{{ route('admin.users.update-status', $user->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="under_review">
                                            <button type="submit" class="dropdown-item py-1.5 text-info fw-semibold">
                                                <i class="bi bi-search me-2"></i> Mark Under Review
                                            </button>
                                        </form>
                                    </li>
                                    @endif

                                    <!-- Deactivate -->
                                    @if ($user->status !== 'deactivated')
                                    <li>
                                        <form method="POST" action="{{ route('admin.users.update-status', $user->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="deactivated">
                                            <button type="submit" class="dropdown-item py-1.5 text-secondary fw-semibold" onclick="return confirm('Deactivate account for {{ $user->name }}?');">
                                                <i class="bi bi-power me-2"></i> Deactivate
                                            </button>
                                        </form>
                                    </li>
                                    @endif

                                    <!-- Reject -->
                                    @if ($user->status !== 'rejected')
                                    <li>
                                        <form method="POST" action="{{ route('admin.users.update-status', $user->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="dropdown-item py-1.5 text-danger fw-semibold" onclick="return confirm('Reject account for {{ $user->name }}?');">
                                                <i class="bi bi-x-circle me-2"></i> Reject Account
                                            </button>
                                        </form>
                                    </li>
                                    @endif

                                    <!-- Reset Account Access -->
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <form method="POST" action="{{ route('admin.users.reset-access', $user->id) }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item py-1.5 text-primary fw-semibold" onclick="return confirm('Reset account access and generate temporary security password for {{ $user->name }}?');">
                                                <i class="bi bi-key me-2"></i> Reset Account Access
                                            </button>
                                        </form>
                                    </li>

                                    <!-- Delete User Account -->
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <form method="POST" action="{{ route('admin.users.delete', $user->id) }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item py-1.5 text-danger fw-bold" onclick="return confirm('⚠️ PERMANENT DELETION WARNING:\n\nAre you sure you want to permanently delete the account for {{ $user->name }} ({{ $user->email }})?\n\nThis will remove all associated profiles and cannot be undone.');">
                                                <i class="bi bi-trash3-fill me-2"></i> Delete Account
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-search fs-3 d-block mb-2 text-muted"></i>
                        No users or organizations match your search or filter criteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
