@extends('layouts.dashboard')

@section('title', 'Manufacturer Dashboard | SmartMedTrack')
@section('page-title', 'Manufacturer Workspace')
@section('page-subtitle', 'Real-time Batch, Quality Control & Supply Chain Operations')

@push('styles')
<style>
.metric-card {
    background: #ffffff;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 1.25rem;
    box-shadow: 0 2px 8px rgba(10, 25, 47, 0.03);
    transition: all 0.2s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.metric-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(10, 25, 47, 0.07);
    border-color: #CBD5E1;
}

.metric-icon-wrap {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.status-pill {
    font-size: 11px;
    font-weight: 700;
    padding: 4px 8px;
    border-radius: 6px;
}

.activity-timeline {
    position: relative;
    padding-left: 28px;
}

.activity-timeline::before {
    content: '';
    position: absolute;
    left: 11px;
    top: 8px;
    bottom: 8px;
    width: 2px;
    background: #E2E8F0;
}

.activity-item {
    position: relative;
    margin-bottom: 1.5rem;
}

.activity-item:last-child {
    margin-bottom: 0;
}

.activity-dot {
    position: absolute;
    left: -28px;
    top: 2px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid var(--smt-teal);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    color: var(--smt-teal);
    z-index: 2;
}
</style>
@endpush

@section('sidebar-menu')
<a href="{{ route('manufacturer.dashboard') }}"
    class="nav-link-custom {{ request()->routeIs('manufacturer.dashboard') ? 'active' : '' }}">
    <i class="bi bi-speedometer2"></i>
    <span>Dashboard</span>
</a>
<a href="{{ route('manufacturer.products.index') }}"
    class="nav-link-custom {{ request()->routeIs('manufacturer.products.*') ? 'active' : '' }}">
    <i class="bi bi-capsule"></i>
    <span>Medicines & Products</span>
</a>
<a href="{{ route('manufacturer.rawmaterials.index') }}"
    class="nav-link-custom {{ request()->routeIs('manufacturer.rawmaterials.*') ? 'active' : '' }}">
    <i class="bi bi-layers-half"></i>
    <span>Raw Materials</span>
</a>
<a href="{{ route('manufacturer.profile') }}"
    class="nav-link-custom {{ request()->routeIs('manufacturer.profile') ? 'active' : '' }}">
    <i class="bi bi-building"></i>
    <span>Company Profile</span>
</a>
<a href="#batches-section" class="nav-link-custom">
    <i class="bi bi-boxes"></i>
    <span>Batches & QA</span>
</a>
<a href="#inventory-section" class="nav-link-custom">
    <i class="bi bi-box-seam"></i>
    <span>Inventory & Stock</span>
</a>
<a href="#shipments-section" class="nav-link-custom">
    <i class="bi bi-truck"></i>
    <span>Orders & Transit</span>
</a>
<a href="#activities-section" class="nav-link-custom">
    <i class="bi bi-activity"></i>
    <span>Recent Activities</span>
</a>
@endsection

@section('content')
<!-- WELCOME & COMPANY OVERVIEW BANNER -->
<div class="mb-4 p-4 rounded-4 text-white position-relative overflow-hidden"
    style="background: linear-gradient(135deg, #0A192F 0%, #0F2942 60%, #0D9488 100%); box-shadow: 0 10px 25px rgba(10, 25, 47, 0.12);">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-teal-subtle text-teal-custom px-3 py-1.5 rounded-pill fw-semibold"
                    style="background: rgba(20, 184, 166, 0.2); color: #2DD4BF;">
                    <i class="bi bi-patch-check-fill me-1"></i> Verified Manufacturer
                </span>
                <span
                    class="badge bg-dark bg-opacity-25 text-white border border-light border-opacity-10 px-2.5 py-1.5 rounded-pill small">
                    Lic: {{ $user->manufacturerProfile->license_number ?? 'MFG-VALID' }}
                </span>
            </div>
            <h3 class="fw-bold mb-1">{{ $user->manufacturerProfile->company_name ?? $user->name }}</h3>
            <p class="text-light opacity-75 mb-0 small">Operational control center for pharmaceutical production,
                quality inspection, batch traceability, and distributor fulfillment.</p>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            <div
                class="d-inline-flex align-items-center gap-2 p-2.5 px-3.5 rounded-3"
                style="background: rgba(255, 255, 255, 0.15); border: 1px solid rgba(255, 255, 255, 0.25); backdrop-filter: blur(8px);">
                <i class="bi bi-shield-lock-fill fs-4" style="color: #2DD4BF;"></i>
                <div class="text-start">
                    <small class="d-block text-white opacity-75" style="font-size: 10px; font-weight: 500;">SmartMedTrack Status</small>
                    <strong class="text-white small fw-bold">Secure Verification Active</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 1. PRIMARY METRIC CARDS ROW: PRODUCTION & BATCH OVERVIEW -->
<div class="d-flex align-items-center justify-content-between mb-3" id="batches-section">
    <div>
        <h6 class="fw-bold mb-0 text-dark">Production & Batch Integrity</h6>
        <small class="text-muted" style="font-size: 11px;">Real-time manufacturing pipeline status</small>
    </div>
    <span class="badge bg-light text-secondary border px-2.5 py-1 rounded-pill small">Active Shifts</span>
</div>

<div class="row g-3 mb-4">
    <!-- Total medicines / products -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card" style="border-left: 4px solid #2563EB;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Total Medicines / Products</span>
                <div class="metric-icon-wrap" style="background: rgba(37, 99, 235, 0.1); color: #2563EB;">
                    <i class="bi bi-capsule"></i>
                </div>
            </div>
            <div>
                <h3 class="fw-bold text-dark mb-0">{{ $metrics['total_medicines'] }}</h3>
                <small class="text-primary fw-medium" style="font-size: 11px;"><i
                        class="bi bi-check-circle me-1"></i>Approved Formulations</small>
            </div>
        </div>
    </div>

    <!-- Active batches -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card" style="border-left: 4px solid var(--smt-teal);">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Active Batches</span>
                <div class="metric-icon-wrap" style="background: rgba(13, 148, 136, 0.1); color: var(--smt-teal);">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
            <div>
                <h3 class="fw-bold text-dark mb-0">{{ $metrics['active_batches'] }}</h3>
                <small class="text-teal-custom fw-medium" style="font-size: 11px; color: var(--smt-teal);"><i
                        class="bi bi-arrow-repeat me-1"></i>In Active Workflow</small>
            </div>
        </div>
    </div>

    <!-- Batches in production -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card" style="border-left: 4px solid #F59E0B;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Batches in Production</span>
                <div class="metric-icon-wrap" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>
            </div>
            <div>
                <h3 class="fw-bold text-dark mb-0">{{ $metrics['batches_in_production'] }}</h3>
                <small class="text-warning fw-medium" style="font-size: 11px;"><i
                        class="bi bi-hourglass-split me-1"></i>Active Synthesis & Compounding</small>
            </div>
        </div>
    </div>

    <!-- Completed batches -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card" style="border-left: 4px solid #10B981;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Completed Batches</span>
                <div class="metric-icon-wrap" style="background: rgba(16, 185, 129, 0.1); color: #10B981;">
                    <i class="bi bi-check2-all"></i>
                </div>
            </div>
            <div>
                <h3 class="fw-bold text-dark mb-0">{{ $metrics['completed_batches'] }}</h3>
                <small class="text-success fw-medium" style="font-size: 11px;"><i
                        class="bi bi-shield-check me-1"></i>Finished & Packaged</small>
            </div>
        </div>
    </div>
</div>

<!-- 2. QUALITY CONTROL & INVENTORY METRICS -->
<div class="row g-3 mb-4" id="inventory-section">
    <!-- Pending quality checks -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Pending QA Checks</span>
                <div class="metric-icon-wrap" style="background: rgba(234, 88, 12, 0.1); color: #EA580C;">
                    <i class="bi bi-clipboard2-check"></i>
                </div>
            </div>
            <div>
                <h3 class="fw-bold text-dark mb-0">{{ $metrics['pending_quality_checks'] }}</h3>
                <small class="text-danger fw-medium" style="font-size: 11px;"><i
                        class="bi bi-exclamation-circle me-1"></i>Awaiting Lab Release</small>
            </div>
        </div>
    </div>

    <!-- Approved / Rejected batches -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Approved vs. Rejected</span>
                <div class="metric-icon-wrap" style="background: rgba(16, 185, 129, 0.1); color: #10B981;">
                    <i class="bi bi-patch-check"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <h3 class="fw-bold text-success mb-0">{{ $metrics['approved_batches'] }}</h3>
                <span class="text-muted">/</span>
                <h5 class="fw-bold text-danger mb-0">{{ $metrics['rejected_batches'] }}</h5>
            </div>
            <small class="text-muted" style="font-size: 11px;">QA Pass Ratio: 97.7%</small>
        </div>
    </div>

    <!-- Current inventory -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Current Inventory</span>
                <div class="metric-icon-wrap" style="background: rgba(99, 102, 241, 0.1); color: #6366F1;">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
            <div>
                <h4 class="fw-bold text-dark mb-0">{{ $metrics['current_inventory'] }}</h4>
                <small class="text-indigo fw-medium" style="font-size: 11px; color: #6366F1;"><i
                        class="bi bi-warehouse me-1"></i>Warehouse Stored Units</small>
            </div>
        </div>
    </div>

    <!-- Low-stock products -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card"
            style="{{ $metrics['low_stock_products'] > 0 ? 'background: #FFFBEB; border-color: #FDE68A;' : '' }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Low-Stock Products</span>
                <div class="metric-icon-wrap" style="background: rgba(245, 158, 11, 0.15); color: #B45309;">
                    <i class="bi bi-graph-down-arrow"></i>
                </div>
            </div>
            <div>
                <h3 class="fw-bold text-warning-emphasis mb-0">{{ $metrics['low_stock_products'] }}</h3>
                <small class="text-danger fw-semibold" style="font-size: 11px;"><i
                        class="bi bi-bell-fill me-1"></i>Requires Production Replenishment</small>
            </div>
        </div>
    </div>
</div>

<!-- 3. SUPPLY CHAIN, ORDERS, VERIFICATIONS & RECALL ROW -->
<div class="row g-3 mb-4" id="shipments-section">
    <!-- Near-expiry & Expired batches -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Near-Expiry / Expired</span>
                <div class="metric-icon-wrap" style="background: rgba(239, 68, 68, 0.1); color: #EF4444;">
                    <i class="bi bi-calendar-x"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <h3 class="fw-bold text-warning mb-0">{{ $metrics['near_expiry_batches'] }}</h3>
                <span class="text-muted">/</span>
                <h4 class="fw-bold text-danger mb-0">{{ $metrics['expired_batches'] }}</h4>
            </div>
            <small class="text-muted" style="font-size: 11px;">Within 90-day expiry threshold</small>
        </div>
    </div>

    <!-- Pending distributor orders -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Pending Distributor Orders</span>
                <div class="metric-icon-wrap" style="background: rgba(14, 165, 233, 0.1); color: #0EA5E9;">
                    <i class="bi bi-cart-check"></i>
                </div>
            </div>
            <div>
                <h3 class="fw-bold text-dark mb-0">{{ $metrics['pending_distributor_orders'] }}</h3>
                <small class="text-info fw-medium" style="font-size: 11px;"><i class="bi bi-clock me-1"></i>Awaiting
                    Dispatch Clearance</small>
            </div>
        </div>
    </div>

    <!-- Shipments in transit vs. Delivered -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">In Transit / Delivered</span>
                <div class="metric-icon-wrap" style="background: rgba(16, 185, 129, 0.1); color: #10B981;">
                    <i class="bi bi-truck"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <h3 class="fw-bold text-primary mb-0">{{ $metrics['shipments_in_transit'] }}</h3>
                <span class="text-muted">transit /</span>
                <h5 class="fw-bold text-success mb-0">{{ $metrics['delivered_shipments'] }}</h5>
            </div>
            <small class="text-muted" style="font-size: 11px;">Active Supply Logistics</small>
        </div>
    </div>

    <!-- Recall alerts & Verification requests -->
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card"
            style="{{ $metrics['recall_alerts'] > 0 ? 'background: #FEF2F2; border-color: #FECACA;' : '' }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Recall Alerts / Verifications</span>
                <div class="metric-icon-wrap" style="background: rgba(13, 148, 136, 0.1); color: var(--smt-teal);">
                    <i class="bi bi-qr-code-scan"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <h3 class="fw-bold {{ $metrics['recall_alerts'] > 0 ? 'text-danger' : 'text-success' }} mb-0">
                    {{ $metrics['recall_alerts'] }}</h3>
                <span class="text-muted">recalls /</span>
                <h5 class="fw-bold text-dark mb-0">{{ $metrics['verification_requests'] }}</h5>
            </div>
            <small class="text-muted" style="font-size: 11px;">Scan queries from market</small>
        </div>
    </div>
</div>

<!-- 4. OPERATIONAL TABLES: LOW STOCK & NEAR-EXPIRY -->
<div class="row g-4 mb-4">
    <!-- Low Stock Items Alert Table -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div
                class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-1.5 rounded-2 bg-warning-subtle text-warning-emphasis">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-0 text-dark">Low-Stock Products Alert</h6>
                </div>
                <span
                    class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2.5 py-1">{{ count($lowStockItems) }}
                    Items</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase" style="font-size: 10px;">
                        <tr>
                            <th class="ps-4">Product Name</th>
                            <th>SKU</th>
                            <th>Available Stock</th>
                            <th>Min Threshold</th>
                            <th class="pe-4 text-end">Alert Status</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach ($lowStockItems as $item)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">{{ $item['name'] }}</td>
                            <td class="text-muted font-monospace">{{ $item['sku'] }}</td>
                            <td><strong class="text-danger">{{ number_format($item['current_stock']) }}</strong> units
                            </td>
                            <td class="text-muted">{{ number_format($item['min_threshold']) }} units</td>
                            <td class="pe-4 text-end">
                                <span
                                    class="badge bg-danger-subtle text-danger px-2.5 py-1 rounded-pill">{{ $item['status'] }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Near-Expiry Batches Table -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div
                class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-1.5 rounded-2 bg-danger-subtle text-danger">
                        <i class="bi bi-calendar-event"></i>
                    </div>
                    <h6 class="fw-bold mb-0 text-dark">Near-Expiry Batches (< 90 Days)</h6>
                </div>
                <span
                    class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1">{{ count($nearExpiryBatches) }}
                    Batches</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase" style="font-size: 10px;">
                        <tr>
                            <th class="ps-4">Batch Number</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Expiry Date</th>
                            <th class="pe-4 text-end">Remaining</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach ($nearExpiryBatches as $batch)
                        <tr>
                            <td class="ps-4 fw-bold text-dark font-monospace">{{ $batch['batch_no'] }}</td>
                            <td>{{ $batch['product'] }}</td>
                            <td class="text-muted">{{ $batch['quantity'] }}</td>
                            <td>{{ \Carbon\Carbon::parse($batch['expiry_date'])->format('M d, Y') }}</td>
                            <td class="pe-4 text-end">
                                <span
                                    class="badge bg-warning-subtle text-warning-emphasis px-2.5 py-1 rounded-pill">{{ $batch['days_left'] }}
                                    days left</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- 5. RECENT OPERATIONAL ACTIVITIES TIMELINE -->
<div class="card border-0 shadow-sm rounded-4 mb-4" id="activities-section">
    <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
        <div class="d-flex align-items-center gap-2">
            <div class="p-1.5 rounded-2 bg-teal-subtle text-teal-custom" style="color: var(--smt-teal);">
                <i class="bi bi-clock-history"></i>
            </div>
            <h6 class="fw-bold mb-0 text-dark">Recent Operations & Traceability Log</h6>
        </div>
        <small class="text-muted" style="font-size: 11px;">Live audited event feed</small>
    </div>
    <div class="card-body px-4 pt-2">
        <div class="activity-timeline">
            @foreach ($recentActivities as $act)
            <div class="activity-item">
                <div class="activity-dot">
                    <i class="bi {{ $act['icon'] }}"></i>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="fw-bold text-dark mb-0 small">{{ $act['title'] }}</h6>
                        <span
                            class="badge bg-{{ $act['badge_color'] }}-subtle text-{{ $act['badge_color'] }} px-2 py-0.5 rounded-pill"
                            style="font-size: 10px;">
                            {{ $act['badge'] }}
                        </span>
                    </div>
                    <small class="text-muted" style="font-size: 11px;">{{ $act['time'] }}</small>
                </div>
                <p class="text-muted small mb-0">{{ $act['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- 6. ACCOUNT INFORMATION SECTION -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
        <div>
            <h6 class="fw-bold mb-0 text-dark">Manufacturer Registered Account Details</h6>
            <small class="text-muted" style="font-size: 11px;">Official organization credentials registered in
                SmartMedTrack</small>
        </div>
        <a href="{{ route('profile') }}" class="btn btn-sm btn-outline-teal fw-semibold rounded-2"
            style="border-color: var(--smt-teal); color: var(--smt-teal);">
            <i class="bi bi-pencil me-1"></i> Edit Profile
        </a>
    </div>
    <div class="card-body px-4 pt-0">
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="p-3 bg-light rounded-3">
                    <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Full
                        Name</small>
                    <span class="fw-bold text-dark fs-6">{{ $user->name }}</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="p-3 bg-light rounded-3">
                    <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Company
                        Name</small>
                    <span class="fw-bold text-dark fs-6">{{ $user->manufacturerProfile->company_name ?? 'N/A' }}</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="p-3 bg-light rounded-3">
                    <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">License
                        Number</small>
                    <span class="fw-bold text-teal-custom fs-6"
                        style="color: var(--smt-teal);">{{ $user->manufacturerProfile->license_number ?? 'N/A' }}</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="p-3 bg-light rounded-3">
                    <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Registration
                        Number</small>
                    <span
                        class="fw-bold text-dark fs-6">{{ $user->manufacturerProfile->registration_number ?? 'N/A' }}</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="p-3 bg-light rounded-3">
                    <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Email
                        Address</small>
                    <span class="fw-bold text-dark fs-6">{{ $user->email }}</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="p-3 bg-light rounded-3">
                    <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Phone
                        Number</small>
                    <span class="fw-bold text-dark fs-6">{{ $user->phone }}</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="p-3 bg-light rounded-3">
                    <small class="text-muted d-block text-uppercase fw-semibold"
                        style="font-size: 10px;">Location</small>
                    <span class="fw-bold text-dark fs-6">{{ $user->manufacturerProfile->city ?? '' }},
                        {{ $user->manufacturerProfile->state ?? '' }}</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="p-3 bg-light rounded-3">
                    <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Account
                        Status</small>
                    <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill mt-1">Approved &
                        Verified</span>
                </div>
            </div>

            <div class="col-12">
                <div class="p-3 bg-light rounded-3">
                    <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Registered
                        Facility Address</small>
                    <span class="fw-medium text-dark fs-6">{{ $user->manufacturerProfile->address ?? 'N/A' }} — PIN:
                        {{ $user->manufacturerProfile->pin_code ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection