@extends('layouts.distributor')

@section('title', 'Distribution Hub Command Center | SmartMedTrack')
@section('page-title', 'Supply Chain & Distribution Hub')
@section('page-subtitle', 'Real-time Warehouse Logistics, Cold-Chain Custody & Inbound/Outbound Telemetry')

@section('content')
    <!-- EXECUTIVE WELCOME BANNER -->
    <div class="mb-4 p-4 rounded-4 position-relative overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #14243A 0%, #1D3552 65%, #0F9D92 100%); color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.08);">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 col-md-7">
                <div class="d-inline-flex align-items-center gap-1.5 px-3 py-1 rounded-pill mb-2.5" style="background: rgba(15, 157, 146, 0.22); border: 1px solid rgba(15, 157, 146, 0.4); color: #DDF5F0; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.5px;">
                    <i class="bi bi-shield-check"></i> Authorized {{ ucfirst($user->distributorProfile->organization_type ?? 'Distributor') }} Facility
                </div>
                <h3 class="fw-800 mb-1.5" style="letter-spacing: -0.02em;">Welcome back, {{ $user->name }}</h3>
                <p class="text-white-50 mb-0 small" style="font-size: 0.825rem;">
                    {{ $user->distributorProfile->organization_name ?? 'Apex National Distribution Hub' }} &bull; License: <span class="font-monospace text-warning fw-bold">{{ $user->distributorProfile->license_number ?? 'ACTIVE-REG' }}</span> &bull; GDP Cold-Chain Certified
                </p>
            </div>
            <div class="col-lg-4 col-md-5 text-md-end mt-3 mt-md-0 d-flex flex-wrap justify-content-md-end gap-2">
                <a href="{{ route('distributor.verification.index') }}" class="btn btn-teal text-white fw-bold shadow-sm" style="font-size: 0.85rem; padding: 9px 18px;">
                    <i class="bi bi-qr-code-scan me-1.5"></i> Anti-Counterfeit Scan
                </a>
                <a href="{{ route('distributor.profile') }}" class="btn btn-outline-light fw-semibold" style="font-size: 0.85rem; border-color: rgba(255, 255, 255, 0.35); padding: 9px 16px;">
                    <i class="bi bi-building me-1.5"></i> Facility Specs
                </a>
            </div>
        </div>
        <!-- Subtle decorative ring background -->
        <div class="position-absolute end-0 top-0 h-100 w-50 pointer-events-none d-none d-md-block opacity-10" style="background: radial-gradient(circle at right, #0F9D92 0%, transparent 70%);"></div>
    </div>

    <!-- OPERATIONAL KPI METRICS -->
    <div class="row g-3 mb-4">
        <!-- Inbound Receiving -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Inbound Receiving</span>
                    <div class="kpi-icon-wrap icon-tile-blue"><i class="bi bi-box-arrow-in-down"></i></div>
                </div>
                <div class="kpi-value">{{ $metrics['incoming_shipments'] ?? 0 }} <span class="fs-6 fw-bold text-muted">Pending</span></div>
                <div class="kpi-footer">
                    <a href="{{ route('distributor.receiving.index') }}" class="text-decoration-none fw-bold" style="color: var(--smt-info);">View Inbound Dock &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Warehouse Stock -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Warehouse Stock</span>
                    <div class="kpi-icon-wrap icon-tile-teal"><i class="bi bi-boxes"></i></div>
                </div>
                <div class="kpi-value" style="color: var(--smt-teal);">{{ number_format($metrics['warehouse_stock_units'] ?? 0) }}</div>
                <div class="kpi-footer">
                    <span class="badge badge-soft-teal">{{ $metrics['total_skus'] ?? 0 }} Active SKUs</span>
                </div>
            </div>
        </div>

        <!-- Pharmacy Orders -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Pharmacy Orders</span>
                    <div class="kpi-icon-wrap icon-tile-navy"><i class="bi bi-bag-check-fill"></i></div>
                </div>
                <div class="kpi-value">{{ $metrics['pending_orders'] ?? 0 }} <span class="fs-6 fw-bold text-muted">Pending</span></div>
                <div class="kpi-footer">
                    <a href="{{ route('distributor.orders.index') }}" class="text-decoration-none fw-bold" style="color: var(--smt-teal);">Review Orders &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Outbound Transit -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Outbound Transit</span>
                    <div class="kpi-icon-wrap icon-tile-blue"><i class="bi bi-truck-front-fill"></i></div>
                </div>
                <div class="kpi-value">{{ $metrics['outbound_in_transit'] ?? 0 }} <span class="fs-6 fw-bold text-muted">En-Route</span></div>
                <div class="kpi-footer">
                    <a href="{{ route('distributor.shipments.index') }}" class="text-decoration-none fw-bold text-muted">Track Telemetry &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Low Stock Alerts -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Low Stock Alerts</span>
                    <div class="kpi-icon-wrap icon-tile-warning"><i class="bi bi-exclamation-triangle-fill"></i></div>
                </div>
                <div class="kpi-value" style="color: var(--smt-warning);">{{ $metrics['low_stock_count'] ?? 0 }} <span class="fs-6 fw-bold text-muted">SKUs</span></div>
                <div class="kpi-footer">
                    <a href="{{ route('distributor.alerts.low-stock') }}" class="text-decoration-none fw-bold" style="color: var(--smt-warning);">Reorder Points &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Active Recalls -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Active Recalls</span>
                    <div class="kpi-icon-wrap icon-tile-danger"><i class="bi bi-shield-x"></i></div>
                </div>
                <div class="kpi-value text-danger">{{ $metrics['active_recalls'] ?? 0 }} <span class="fs-6 fw-bold text-muted">Alerts</span></div>
                <div class="kpi-footer">
                    <a href="{{ route('distributor.recalls.index') }}" class="text-decoration-none fw-bold text-danger">Safety Vault &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- OPERATIONAL QUICK ACTIONS PIPELINE -->
    <div class="card border-0 mb-4">
        <div class="card-header bg-transparent py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-tile-teal rounded-3 p-1.5 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                    <i class="bi bi-lightning-charge-fill" style="font-size: 0.95rem;"></i>
                </div>
                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Supply Chain Operations Pipeline</h6>
            </div>
            <span class="badge badge-soft-slate small">Direct Hub Shortcuts</span>
        </div>
        <div class="card-body p-3.5">
            <div class="row g-2.5">
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="{{ route('distributor.receiving.index') }}" class="btn w-100 p-3 text-center d-flex flex-column align-items-center gap-1.5 border rounded-3 text-decoration-none" style="background: var(--smt-card-bg); border-color: var(--smt-border) !important; transition: all 0.2s ease;">
                        <div class="icon-tile-blue rounded-3 p-2 mb-1"><i class="bi bi-box-seam-fill fs-5"></i></div>
                        <span class="small fw-bold" style="color: var(--smt-text-dark);">Inbound Dock</span>
                        <small class="text-muted" style="font-size: 10px;">Receive &amp; Verify</small>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="{{ route('distributor.inventory.index') }}" class="btn w-100 p-3 text-center d-flex flex-column align-items-center gap-1.5 border rounded-3 text-decoration-none" style="background: var(--smt-card-bg); border-color: var(--smt-border) !important; transition: all 0.2s ease;">
                        <div class="icon-tile-teal rounded-3 p-2 mb-1"><i class="bi bi-boxes fs-5"></i></div>
                        <span class="small fw-bold" style="color: var(--smt-text-dark);">Warehouse Stock</span>
                        <small class="text-muted" style="font-size: 10px;">Stock Levels &amp; Bays</small>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="{{ route('distributor.orders.index') }}" class="btn w-100 p-3 text-center d-flex flex-column align-items-center gap-1.5 border rounded-3 text-decoration-none" style="background: var(--smt-card-bg); border-color: var(--smt-border) !important; transition: all 0.2s ease;">
                        <div class="icon-tile-navy rounded-3 p-2 mb-1"><i class="bi bi-bag-check-fill fs-5" style="color: var(--smt-navy-primary);"></i></div>
                        <span class="small fw-bold" style="color: var(--smt-text-dark);">Pharmacy Orders</span>
                        <small class="text-muted" style="font-size: 10px;">Approve &amp; Allocate</small>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="{{ route('distributor.shipments.index') }}" class="btn w-100 p-3 text-center d-flex flex-column align-items-center gap-1.5 border rounded-3 text-decoration-none" style="background: var(--smt-card-bg); border-color: var(--smt-border) !important; transition: all 0.2s ease;">
                        <div class="icon-tile-blue rounded-3 p-2 mb-1"><i class="bi bi-truck-front-fill fs-5"></i></div>
                        <span class="small fw-bold" style="color: var(--smt-text-dark);">Outbound Fleet</span>
                        <small class="text-muted" style="font-size: 10px;">Cold-Chain Dispatch</small>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="{{ route('distributor.returns.index') }}" class="btn w-100 p-3 text-center d-flex flex-column align-items-center gap-1.5 border rounded-3 text-decoration-none" style="background: var(--smt-card-bg); border-color: var(--smt-border) !important; transition: all 0.2s ease;">
                        <div class="icon-tile-warning rounded-3 p-2 mb-1"><i class="bi bi-arrow-return-left fs-5"></i></div>
                        <span class="small fw-bold" style="color: var(--smt-text-dark);">Handle Returns</span>
                        <small class="text-muted" style="font-size: 10px;">RMA &amp; QA Intake</small>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="{{ route('distributor.reports.stock') }}" class="btn w-100 p-3 text-center d-flex flex-column align-items-center gap-1.5 border rounded-3 text-decoration-none" style="background: var(--smt-card-bg); border-color: var(--smt-border) !important; transition: all 0.2s ease;">
                        <div class="icon-tile-success rounded-3 p-2 mb-1"><i class="bi bi-file-earmark-bar-graph fs-5"></i></div>
                        <span class="small fw-bold" style="color: var(--smt-text-dark);">Reports &amp; CSV</span>
                        <small class="text-muted" style="font-size: 10px;">Valuation &amp; Audit</small>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN TWO COLUMN DATA SECTION -->
    <div class="row g-4 mb-4">
        <!-- Recent Pharmacy Purchase Orders -->
        <div class="col-lg-6">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-receipt text-teal fs-5"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Recent Pharmacy Purchase Orders</h6>
                    </div>
                    <a href="{{ route('distributor.orders.index') }}" class="btn btn-sm btn-outline-teal rounded-3" style="font-size: 0.8rem;">
                        View All Orders <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Order #</th>
                                    <th>Client Pharmacy</th>
                                    <th>Total Requisition</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                    <tr>
                                        <td class="ps-4">
                                            <a href="{{ route('distributor.orders.show', $order->id) }}" class="fw-bold font-monospace text-decoration-none" style="color: var(--smt-teal);">
                                                {{ $order->order_number }}
                                            </a>
                                            <small class="text-muted d-block" style="font-size: 10px;">{{ $order->order_date ? $order->order_date->format('M d, Y') : $order->created_at->format('M d, Y') }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-semibold" style="color: var(--smt-text-dark); font-size: 0.875rem;">{{ $order->pharmacy_name }}</div>
                                            <small class="text-muted text-truncate d-inline-block" style="max-width: 160px; font-size: 11px;">
                                                <i class="bi bi-geo-alt me-0.5"></i> {{ $order->delivery_address }}
                                            </small>
                                        </td>
                                        <td>
                                            <span class="fw-800" style="color: var(--smt-text-dark);">${{ number_format($order->total_amount, 2) }}</span>
                                            <small class="text-muted d-block" style="font-size: 11px;">{{ $order->items_count ?? $order->items->count() }} line items</small>
                                        </td>
                                        <td>
                                            @if($order->status === 'approved')
                                                <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-bold">
                                                    <i class="bi bi-check-circle-fill me-1"></i> Approved
                                                </span>
                                            @elseif($order->status === 'dispatched')
                                                <span class="badge badge-soft-blue px-2.5 py-1 rounded-pill fw-bold">
                                                    <i class="bi bi-truck me-1"></i> Dispatched
                                                </span>
                                            @elseif($order->status === 'rejected')
                                                <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold">Rejected</span>
                                            @else
                                                <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold">
                                                    <i class="bi bi-hourglass me-1"></i> Pending
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-2 text-secondary d-block mb-1 opacity-50"></i>
                                            <span class="small fw-semibold">No recent pharmacy purchase orders found.</span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Inbound Shipments -->
        <div class="col-lg-6">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-truck-front text-teal fs-5"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Inbound Manufacturer Consignments</h6>
                    </div>
                    <a href="{{ route('distributor.receiving.index') }}" class="btn btn-sm btn-outline-teal rounded-3" style="font-size: 0.8rem;">
                        View Dock <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Tracking Code</th>
                                    <th>Medicine Cargo</th>
                                    <th>Quantity</th>
                                    <th>Intake Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentIncoming as $shipment)
                                    <tr>
                                        <td class="ps-4">
                                            <a href="{{ route('distributor.receiving.show', $shipment->id) }}" class="fw-bold font-monospace text-decoration-none" style="color: var(--smt-teal);">
                                                {{ $shipment->tracking_number }}
                                            </a>
                                            <small class="text-muted d-block" style="font-size: 10px;">{{ $shipment->dispatched_at ? $shipment->dispatched_at->format('M d, Y') : 'In Transit' }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-truncate d-inline-block" style="max-width: 170px; color: var(--smt-text-dark); font-size: 0.875rem;">
                                                {{ $shipment->product_name }}
                                            </div>
                                            <small class="badge bg-secondary-subtle text-muted font-monospace d-block text-truncate" style="max-width: 110px; font-size: 10px;">
                                                {{ $shipment->batch->batch_number ?? 'BATCH-REF' }}
                                            </small>
                                        </td>
                                        <td>
                                            <span class="fw-bold" style="color: var(--smt-text-dark);">{{ number_format($shipment->quantity) }}</span>
                                            <small class="text-muted">units</small>
                                        </td>
                                        <td>
                                            @if($shipment->receiving_status === 'accepted')
                                                <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-bold">
                                                    <i class="bi bi-check-circle-fill me-1"></i> Accepted
                                                </span>
                                            @elseif($shipment->receiving_status === 'issue_reported')
                                                <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold">
                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Discrepancy
                                                </span>
                                            @else
                                                <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold">
                                                    <i class="bi bi-clock me-1"></i> Pending Dock
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="bi bi-box-seam fs-2 text-secondary d-block mb-1 opacity-50"></i>
                                            <span class="small fw-semibold">No inbound consignments currently arriving at dock.</span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AUDIT TRAIL STREAM & COMPANY PROFILE SUMMARY -->
    <div class="row g-4">
        <!-- Live Audit Activity -->
        <div class="col-lg-7">
            <div class="card border-0">
                <div class="card-header bg-transparent py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-fingerprint text-teal fs-5"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Live Security &amp; Operations Activity Stream</h6>
                    </div>
                    <span class="badge badge-soft-slate small">Real-time Cryptographic Audit</span>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($recentAuditLogs as $log)
                            <li class="list-group-item py-3 px-4 d-flex justify-content-between align-items-center" style="background: transparent; border-color: var(--smt-border);">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: rgba(15, 157, 146, 0.1); color: var(--smt-teal);">
                                        <i class="bi bi-activity"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold" style="color: var(--smt-text-dark); font-size: 0.88rem;">{{ $log->action }}</div>
                                        <small class="text-muted" style="font-size: 11px;">
                                            <span class="text-uppercase fw-semibold">{{ $log->category }}</span> &bull; IP: {{ $log->ip_address ?? '127.0.0.1' }}
                                        </small>
                                    </div>
                                </div>
                                <span class="badge badge-soft-slate font-monospace small px-2.5 py-1 rounded-pill">
                                    {{ $log->created_at->diffForHumans() }}
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item text-center py-4 text-muted" style="background: transparent;">
                                <span class="small fw-semibold">No activity logs recorded yet.</span>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <!-- Organization Snapshot -->
        <div class="col-lg-5">
            <div class="card border-0">
                <div class="card-header bg-transparent py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-building-check text-teal fs-5"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Facility Organization Profile</h6>
                    </div>
                    <a href="{{ route('distributor.profile') }}" class="btn btn-sm btn-outline-teal rounded-3" style="font-size: 0.8rem;">
                        Manage Specs <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1" style="color: var(--smt-text-dark);">{{ $user->distributorProfile->organization_name ?? $user->name }}</h5>
                    <p class="text-muted small mb-3" style="font-size: 0.825rem;">
                        <i class="bi bi-geo-alt text-danger me-1"></i> {{ $user->distributorProfile->city ?? 'Metropolis' }}, {{ $user->distributorProfile->state ?? 'Region' }}
                    </p>
                    <hr style="border-color: var(--smt-border); margin: 1rem 0;">
                    <div class="small">
                        <div class="d-flex justify-content-between align-items-center py-1.5 border-bottom" style="border-color: var(--smt-border) !important;">
                            <span class="text-muted">License Number:</span>
                            <span class="fw-bold font-monospace" style="color: var(--smt-text-dark);">{{ $user->distributorProfile->license_number ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-1.5 border-bottom" style="border-color: var(--smt-border) !important;">
                            <span class="text-muted">GDP License:</span>
                            <span class="fw-semibold text-teal">{{ $user->distributorProfile->gdp_license ?? 'GDP-COMPLIANT-2026' }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-1.5 border-bottom" style="border-color: var(--smt-border) !important;">
                            <span class="text-muted">Cold Chain Capacity:</span>
                            <span class="fw-semibold text-success">{{ $user->distributorProfile->cold_storage_capacity ?? '15,000 m³ (-20°C to +8°C)' }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-1.5">
                            <span class="text-muted">Official Dispatch Email:</span>
                            <span class="fw-semibold" style="color: var(--smt-info);">{{ $user->distributorProfile->official_email ?? $user->email }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
