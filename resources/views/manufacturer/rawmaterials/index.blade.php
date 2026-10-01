@extends('layouts.dashboard')

@section('title', 'Raw Material Inventory | SmartMedTrack')
@section('page-title', 'Raw Material Inventory')
@section('page-subtitle', 'Track Supplier Lots, Quantities, Quality Status & Consumption')

@section('sidebar-menu')
    <a href="{{ route('manufacturer.dashboard') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('manufacturer.products.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.products.*') ? 'active' : '' }}">
        <i class="bi bi-capsule"></i>
        <span>Medicines & Products</span>
    </a>
    <a href="{{ route('manufacturer.rawmaterials.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.rawmaterials.*') ? 'active' : '' }}">
        <i class="bi bi-layers-half"></i>
        <span>Raw Materials</span>
    </a>
    <a href="{{ route('manufacturer.profile') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.profile') ? 'active' : '' }}">
        <i class="bi bi-building"></i>
        <span>Company Profile</span>
    </a>
@endsection

@section('content')

    {{-- FLASH MESSAGES --}}
    @if (session('success_message'))
        <div class="alert alert-success border-0 rounded-3 d-flex align-items-center gap-2 mb-3 py-2">
            <i class="bi bi-check-circle-fill text-success"></i> {{ session('success_message') }}
        </div>
    @endif
    @if (session('info_message'))
        <div class="alert alert-info border-0 rounded-3 d-flex align-items-center gap-2 mb-3 py-2">
            <i class="bi bi-info-circle-fill text-info"></i> {{ session('info_message') }}
        </div>
    @endif

    {{-- STAT CARDS --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="kpi-card kpi-teal text-center" style="min-height: 110px; padding: 1rem 0.8rem;">
                <span class="kpi-title" style="font-size: 0.78rem;">Total Lots</span>
                <div class="kpi-value text-dark my-1" style="font-size: 1.75rem; color: var(--smt-text-dark) !important;">{{ $stats['total'] }}</div>
                <small class="text-muted" style="font-size: 10px;">All Inventory</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="kpi-card kpi-teal text-center" style="min-height: 110px; padding: 1rem 0.8rem;">
                <span class="kpi-title" style="font-size: 0.78rem;">Available</span>
                <div class="kpi-value text-success my-1" style="font-size: 1.75rem; color: #10B981 !important;">{{ $stats['available'] }}</div>
                <small class="text-success" style="font-size: 10px;">Ready for Use</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="kpi-card kpi-amber text-center" style="min-height: 110px; padding: 1rem 0.8rem;">
                <span class="kpi-title" style="font-size: 0.78rem;">Pending QA</span>
                <div class="kpi-value text-warning my-1" style="font-size: 1.75rem;">{{ $stats['pending_qa'] }}</div>
                <small class="text-warning" style="font-size: 10px;">In Quarantine</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="kpi-card kpi-amber text-center" style="min-height: 110px; padding: 1rem 0.8rem;">
                <span class="kpi-title" style="font-size: 0.78rem;">Near Expiry</span>
                <div class="kpi-value text-warning my-1" style="font-size: 1.75rem; color: #F97316 !important;">{{ $stats['near_expiry'] }}</div>
                <small class="text-muted" style="font-size: 10px;">≤ 90 Days Left</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="kpi-card kpi-red text-center" style="min-height: 110px; padding: 1rem 0.8rem;">
                <span class="kpi-title" style="font-size: 0.78rem;">Expired</span>
                <div class="kpi-value text-danger my-1" style="font-size: 1.75rem;">{{ $stats['expired'] }}</div>
                <small class="text-danger" style="font-size: 10px;">Do Not Use</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="kpi-card kpi-purple text-center" style="min-height: 110px; padding: 1rem 0.8rem;">
                <span class="kpi-title" style="font-size: 0.78rem;">Blocked</span>
                <div class="kpi-value text-danger my-1" style="font-size: 1.75rem; color: #8B5CF6 !important;">{{ $stats['blocked'] }}</div>
                <small class="text-muted" style="font-size: 10px;">Quality Hold</small>
            </div>
        </div>
    </div>

    {{-- MAIN TABLE CARD --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
            <div>
                <h6 class="fw-bold mb-0 text-dark">Raw Material Inventory Register</h6>
                <small class="text-muted" style="font-size: 11px;">All supplier lots received, with QA and consumption tracking</small>
            </div>
            <a href="{{ route('manufacturer.rawmaterials.create') }}" class="btn btn-sm btn-primary px-3 rounded-2 fw-bold" style="background: var(--smt-navy); border: none;">
                <i class="bi bi-plus-lg me-1"></i> Add Raw Material
            </a>
        </div>

        @if ($materials->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-muted text-uppercase" style="font-size: 10px;">
                    <tr>
                        <th class="ps-4">Material / Lot</th>
                        <th>Category</th>
                        <th>Supplier</th>
                        <th>Received Date</th>
                        <th>Expiry Date</th>
                        <th>Qty Available</th>
                        <th>Consumed</th>
                        <th>QA Status</th>
                        <th>Status</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($materials as $m)
                    @php
                        $daysLeft  = now()->startOfDay()->diffInDays($m->expiry_date, false);
                        $expired   = $daysLeft < 0;
                        $nearExp   = !$expired && $daysLeft <= 90;
                    @endphp
                    <tr class="{{ $expired ? 'table-danger' : ($nearExp ? 'table-warning' : '') }}">
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $m->material_name }}</div>
                            <small class="text-muted font-monospace">Lot: {{ $m->lot_number }}
                                @if ($m->material_code)· {{ $m->material_code }}@endif
                            </small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border px-2 py-1">{{ $m->category }}</span>
                        </td>
                        <td>
                            <div class="fw-medium">{{ $m->supplier_name }}</div>
                            @if ($m->country_of_origin)
                                <small class="text-muted">{{ $m->country_of_origin }}</small>
                            @endif
                        </td>
                        <td class="text-muted">{{ $m->received_date->format('d M Y') }}</td>
                        <td>
                            @if ($expired)
                                <span class="text-danger fw-bold">{{ $m->expiry_date->format('d M Y') }}</span>
                                <small class="d-block text-danger">Expired</small>
                            @elseif ($nearExp)
                                <span class="text-warning-emphasis fw-bold">{{ $m->expiry_date->format('d M Y') }}</span>
                                <small class="d-block text-warning-emphasis">{{ $daysLeft }}d left</small>
                            @else
                                <span>{{ $m->expiry_date->format('d M Y') }}</span>
                                <small class="d-block text-muted">{{ $daysLeft }}d left</small>
                            @endif
                        </td>
                        <td>
                            <strong>{{ number_format($m->quantity_available, 2) }}</strong>
                            <small class="text-muted">{{ $m->unit }}</small>
                        </td>
                        <td class="text-muted">
                            {{ number_format($m->quantity_consumed, 2) }} {{ $m->unit }}
                            @if ($m->quantity_received > 0)
                                <small class="d-block text-muted">
                                    {{ number_format(($m->quantity_consumed / $m->quantity_received) * 100, 1) }}% used
                                </small>
                            @endif
                        </td>
                        <td>
                            @php
                                $qaBadge = [
                                    'approved'     => ['success', 'Approved'],
                                    'pending_qa'   => ['warning', 'Pending QA'],
                                    'under_test'   => ['info',    'Under Test'],
                                    'rejected'     => ['danger',  'Rejected'],
                                    'quarantined'  => ['secondary','Quarantined'],
                                ][$m->quality_status] ?? ['secondary', $m->quality_status];
                            @endphp
                            <span class="badge bg-{{ $qaBadge[0] }}-subtle text-{{ $qaBadge[0] }} rounded-pill px-2">{{ $qaBadge[1] }}</span>
                        </td>
                        <td>
                            @php
                                $stBadge = [
                                    'available' => ['success',   'Available'],
                                    'in_use'    => ['primary',   'In Use'],
                                    'depleted'  => ['secondary', 'Depleted'],
                                    'blocked'   => ['danger',    'Blocked'],
                                    'expired'   => ['dark',      'Expired'],
                                ][$m->status] ?? ['secondary', $m->status];
                            @endphp
                            <span class="badge bg-{{ $stBadge[0] }}-subtle text-{{ $stBadge[0] }} rounded-pill px-2">{{ $stBadge[1] }}</span>
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-inline-flex gap-1">
                                {{-- View --}}
                                <a href="{{ route('manufacturer.rawmaterials.show', $m->id) }}" class="btn btn-sm btn-light border px-2 py-1" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                {{-- Edit --}}
                                <a href="{{ route('manufacturer.rawmaterials.edit', $m->id) }}" class="btn btn-sm btn-light border px-2 py-1" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                {{-- Block / Unblock --}}
                                @if ($m->status === 'blocked')
                                    <form method="POST" action="{{ route('manufacturer.rawmaterials.unblock', $m->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success px-2 py-1" title="Unblock Material">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('manufacturer.rawmaterials.block', $m->id) }}"
                                          onsubmit="return confirm('Block this raw material lot? It will be marked as rejected.');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" title="Block Material">
                                            <i class="bi bi-slash-circle"></i>
                                        </button>
                                    </form>
                                @endif
                                {{-- Delete --}}
                                <form method="POST" action="{{ route('manufacturer.rawmaterials.destroy', $m->id) }}"
                                      onsubmit="return confirm('Remove this raw material record permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-secondary px-2 py-1" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($materials->hasPages())
            <div class="card-footer bg-white py-3 px-4">
                {{ $materials->links() }}
            </div>
        @endif

        @else
        <div class="card-body text-center py-5">
            <div style="width: 64px; height: 64px; background: rgba(99, 102, 241, 0.1); color: #6366F1; border-radius: 50%;
                        display: inline-flex; align-items: center; justify-content: center; font-size: 28px;" class="mb-3">
                <i class="bi bi-flask"></i>
            </div>
            <h5 class="fw-bold text-dark mb-1">No Raw Materials Recorded Yet</h5>
            <p class="text-muted small mb-4">Add supplier lots, track quantities, expiry dates and quality approvals.</p>
            <a href="{{ route('manufacturer.rawmaterials.create') }}" class="btn btn-primary px-4 fw-bold rounded-2" style="background: var(--smt-navy); border: none;">
                <i class="bi bi-plus-lg me-1"></i> Add First Raw Material
            </a>
        </div>
        @endif
    </div>
@endsection
