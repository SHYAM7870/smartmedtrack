@extends('layouts.manufacturer')

@section('title', 'Shipments & Telemetry Tracking | SmartMedTrack')
@section('page-title', 'Shipments & Logistics Surveillance')
@section('page-subtitle', 'Outbound Consignment Dispatch, Cold-Chain IoT Telemetry & Delivery Milestones')

@section('content')
    <!-- KPI Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Total Consignments</span>
                    <span class="smt-kpi-icon teal"><i class="bi bi-box-seam"></i></span>
                </div>
                <div class="smt-kpi-value">{{ number_format($stats['total']) }}</div>
                <div class="smt-kpi-foot">Active Manifests Dispatched</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">In Transit</span>
                    <span class="smt-kpi-icon info"><i class="bi bi-truck"></i></span>
                </div>
                <div class="smt-kpi-value text-info">{{ number_format($stats['in_transit']) }}</div>
                <div class="smt-kpi-foot">Active Carrier Routes</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Delivered</span>
                    <span class="smt-kpi-icon success"><i class="bi bi-patch-check-fill"></i></span>
                </div>
                <div class="smt-kpi-value text-success">{{ number_format($stats['delivered']) }}</div>
                <div class="smt-kpi-foot">Proof of Delivery Confirmed</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Cold-Chain Alerts</span>
                    <span class="smt-kpi-icon {{ $stats['temperature_alert'] > 0 ? 'danger' : 'success' }}"><i class="bi bi-thermometer-high"></i></span>
                </div>
                <div class="smt-kpi-value {{ $stats['temperature_alert'] > 0 ? 'text-danger' : 'text-success' }}">
                    {{ number_format($stats['temperature_alert']) }}
                </div>
                <div class="smt-kpi-foot">
                    {{ $stats['temperature_alert'] > 0 ? 'Excursion Detected' : 'All Sensors Nominal' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="smt-card mb-4">
        <div class="smt-card-body p-3">
            <form method="GET" action="{{ route('manufacturer.shipments.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control form-control-sm border-start-0" placeholder="Search tracking #, medicine, receiver..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Shipment Statuses</option>
                        <option value="in_transit" {{ request('status') === 'in_transit' ? 'selected' : '' }}>In Transit</option>
                        <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="delayed" {{ request('status') === 'delayed' ? 'selected' : '' }}>Delayed</option>
                        <option value="held_customs" {{ request('status') === 'held_customs' ? 'selected' : '' }}>Held at Hub / Customs</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select name="temp_alert" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Cold-Chain Statuses</option>
                        <option value="alert" {{ request('temp_alert') === 'alert' ? 'selected' : '' }}>Temperature Alert Triggered</option>
                        <option value="normal" {{ request('temp_alert') === 'normal' ? 'selected' : '' }}>Normal / Safe Range</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2 justify-content-end">
                    @if(request()->hasAny(['search', 'status', 'temp_alert']))
                        <a href="{{ route('manufacturer.shipments.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear Filters">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                    <a href="{{ route('manufacturer.shipments.create') }}" class="btn btn-sm btn-teal d-flex align-items-center gap-1 text-white">
                        <i class="bi bi-plus-lg"></i> <span>New Shipment</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Shipments Table Card -->
    <div class="smt-card">
        <div class="smt-card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-truck fs-5" style="color: var(--smt-primary-teal);"></i>
                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Outbound Consignments Ledger</h6>
            </div>
            <span class="smt-badge smt-badge-teal">{{ $shipments->total() }} Records</span>
        </div>
        <div class="smt-card-body p-0">
            <div class="smt-table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3">Tracking Code</th>
                            <th class="py-3">Product & Batch</th>
                            <th class="py-3">Quantity</th>
                            <th class="py-3">Destination / Receiver</th>
                            <th class="py-3">Dispatch Date</th>
                            <th class="py-3">Est. Delivery</th>
                            <th class="py-3">Cold-Chain</th>
                            <th class="py-3">Status</th>
                            <th class="text-end pe-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shipments as $shipment)
                            <tr>
                                <td class="ps-4 py-3">
                                    <a href="{{ route('manufacturer.shipments.show', $shipment->id) }}" class="fw-bold text-decoration-none d-flex align-items-center gap-1 font-monospace" style="color: var(--smt-primary-teal);">
                                        <i class="bi bi-upc-scan"></i> {{ $shipment->tracking_number }}
                                    </a>
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold" style="color: var(--smt-text-dark);">{{ $shipment->product_name }}</div>
                                    @if($shipment->batch)
                                        <span class="smt-badge smt-badge-neutral font-monospace" style="font-size: 10px;">
                                            Batch: {{ $shipment->batch->batch_number }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <span class="fw-bold" style="color: var(--smt-text-dark);">{{ number_format($shipment->quantity) }}</span> <small style="color: var(--smt-text-muted);">units</small>
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold" style="color: var(--smt-text-dark);">{{ $shipment->receiver_name }}</div>
                                    <div class="text-truncate" style="max-width: 180px; font-size: 11px; color: var(--smt-text-muted);" title="{{ $shipment->destination_address }}">
                                        <i class="bi bi-geo-alt"></i> {{ $shipment->destination_address }}
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div style="color: var(--smt-text-dark);">{{ $shipment->dispatched_at ? $shipment->dispatched_at->format('d M, Y') : 'N/A' }}</div>
                                    <small style="color: var(--smt-text-muted);">{{ $shipment->dispatched_at ? $shipment->dispatched_at->format('h:i A') : '' }}</small>
                                </td>
                                <td class="py-3">
                                    <div style="color: var(--smt-text-dark);">{{ $shipment->estimated_delivery ? $shipment->estimated_delivery->format('d M, Y') : 'N/A' }}</div>
                                    @if($shipment->delivered_at)
                                        <span class="smt-badge smt-badge-success" style="font-size: 10px;">
                                            Delivered: {{ $shipment->delivered_at->format('d M') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    @if($shipment->temperature_alert)
                                        <span class="smt-badge smt-badge-danger d-inline-flex align-items-center gap-1">
                                            <i class="bi bi-exclamation-triangle-fill"></i> Temp Alert!
                                        </span>
                                    @else
                                        <span class="smt-badge smt-badge-teal d-inline-flex align-items-center gap-1">
                                            <i class="bi bi-thermometer-snow"></i> 2°C – 8°C Monitored
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    @if($shipment->status === 'in_transit')
                                        <span class="smt-badge smt-badge-info">
                                            <i class="bi bi-truck me-1"></i> In Transit
                                        </span>
                                    @elseif($shipment->status === 'delivered')
                                        <span class="smt-badge smt-badge-success">
                                            <i class="bi bi-check2-circle me-1"></i> Delivered
                                        </span>
                                    @elseif($shipment->status === 'delayed')
                                        <span class="smt-badge smt-badge-warning">
                                            <i class="bi bi-clock-history me-1"></i> Delayed
                                        </span>
                                    @elseif($shipment->status === 'held_customs')
                                        <span class="smt-badge smt-badge-neutral">
                                            <i class="bi bi-shield-lock me-1"></i> Held at Hub
                                        </span>
                                    @elseif($shipment->status === 'cancelled')
                                        <span class="smt-badge smt-badge-danger">
                                            <i class="bi bi-x-circle me-1"></i> Cancelled
                                        </span>
                                    @else
                                        <span class="smt-badge smt-badge-neutral">{{ ucfirst($shipment->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4 py-3">
                                    <a href="{{ route('manufacturer.shipments.show', $shipment->id) }}" class="btn btn-sm btn-outline-teal d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-geo-alt-fill"></i> Track Live
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5" style="color: var(--smt-text-muted);">
                                    <i class="bi bi-truck fs-1 opacity-50 d-block mb-2"></i>
                                    <h6 style="color: var(--smt-text-dark);">No shipments found matching your criteria.</h6>
                                    <p class="small mb-3">Create your first outbound shipment or dispatch approved distributor orders.</p>
                                    <a href="{{ route('manufacturer.shipments.create') }}" class="btn btn-sm btn-teal text-white">
                                        <i class="bi bi-plus-circle me-1"></i> Create Shipment
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($shipments->hasPages())
                <div class="p-3 border-top" style="border-color: var(--smt-card-border) !important;">
                    {{ $shipments->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
