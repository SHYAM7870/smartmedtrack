@extends('layouts.distributor')

@section('title', 'Shipment & Logistics Analytics Report - Distributor Portal')

@section('content')
<div class="container-fluid py-4 px-4">
    <!-- Header with Actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1 text-dark fw-bold">
                <i class="fas fa-truck-moving text-primary me-2"></i> Shipment & Logistics Analytics Report
            </h1>
            <p class="text-muted small mb-0">Track inbound receiving from manufacturers, outbound pharmacy deliveries, carrier metrics, and temperature compliance.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('distributor.reports.shipments.export', request()->all()) }}" class="btn btn-teal text-white rounded-pill px-4 fw-semibold shadow-sm">
                <i class="fas fa-file-csv me-1"></i> Export Shipment CSV
            </a>
            <a href="{{ route('distributor.reports.stock') }}" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold">
                <i class="fas fa-file-invoice-dollar me-1"></i> View Stock Reports
            </a>
        </div>
    </div>

    <!-- KPI Summary Row -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-blue">
                <div class="kpi-header">
                    <span class="kpi-title">Total Shipments Handled</span>
                    <div class="kpi-icon-wrap icon-tile-blue"><i class="fas fa-dolly"></i></div>
                </div>
                <div class="kpi-value">{{ $stats['total_shipments'] ?? 0 }} Shipments</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-box-seam me-1"></i> {{ number_format($stats['total_units_moved'] ?? 0) }} Units Moved</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-teal">
                <div class="kpi-header">
                    <span class="kpi-title">Delivery Success Rate</span>
                    <div class="kpi-icon-wrap icon-tile-teal"><i class="fas fa-clipboard-check"></i></div>
                </div>
                <div class="kpi-value text-teal">{{ $stats['delivery_rate'] ?? 100 }}%</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-check2-circle me-1"></i> {{ $stats['delivered_count'] ?? 0 }} Delivered</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-purple">
                <div class="kpi-header">
                    <span class="kpi-title">Outbound vs Inbound</span>
                    <div class="kpi-icon-wrap icon-tile-purple"><i class="fas fa-arrows-split-up-and-left"></i></div>
                </div>
                <div class="kpi-value" style="color: #8b5cf6;">{{ $stats['outbound_count'] ?? 0 }} Out / {{ $stats['inbound_count'] ?? 0 }} In</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-review"><i class="bi bi-clock-history me-1"></i> {{ $stats['in_transit_count'] ?? 0 }} Active In-Transit</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-red">
                <div class="kpi-header">
                    <span class="kpi-title">Cold Chain Alarms</span>
                    <div class="kpi-icon-wrap icon-tile-danger"><i class="fas fa-temperature-arrow-up"></i></div>
                </div>
                <div class="kpi-value text-danger">{{ $stats['temperature_alarms'] ?? 0 }} Excursions</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-suspended"><i class="bi bi-exclamation-triangle me-1"></i> Sensor Excursions</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Form Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('distributor.reports.shipments') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-dark">Search</label>
                    <input type="text" name="search" class="form-control rounded-3" placeholder="Tracking #, Drug, Carrier..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-dark">Direction</label>
                    <select name="direction" class="form-select rounded-3">
                        <option value="all">All Movements</option>
                        <option value="outbound" {{ request('direction') == 'outbound' ? 'selected' : '' }}>Outbound (To Pharmacy)</option>
                        <option value="inbound" {{ request('direction') == 'inbound' ? 'selected' : '' }}>Inbound (From Mfr)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-dark">Status</label>
                    <select name="status" class="form-select rounded-3">
                        <option value="">All Statuses</option>
                        <option value="in_transit" {{ request('status') == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-dark">Start Date</label>
                    <input type="date" name="start_date" class="form-control rounded-3" value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-dark">End Date</label>
                    <input type="date" name="end_date" class="form-control rounded-3" value="{{ $endDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-teal text-white rounded-3 w-100 shadow-sm" title="Apply Filters"><i class="fas fa-filter"></i></button>
                    <a href="{{ route('distributor.reports.shipments') }}" class="btn btn-outline-secondary rounded-3" title="Reset Filters"><i class="fas fa-undo"></i></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Shipments Table Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-header py-3 px-4 border-bottom bg-white d-flex align-items-center gap-2">
            <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="fas fa-list text-primary"></i>
            </div>
            <h6 class="m-0 fw-bold text-dark">Logistics Surveillance &amp; Manifest Log</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Tracking #</th>
                            <th>Direction</th>
                            <th>Medicine & Batch</th>
                            <th>Qty</th>
                            <th>Carrier</th>
                            <th>Route (Origin &rarr; Dest)</th>
                            <th>Cold Chain</th>
                            <th>Status</th>
                            <th class="pe-4">Dispatched / Delivered</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shipments as $s)
                            @php
                                $isOutbound = $s->sender_id == auth()->id();
                            @endphp
                            <tr>
                                <td class="ps-4 fw-bold font-monospace text-teal">
                                    {{ $s->tracking_number }}
                                </td>
                                <td>
                                    @if($isOutbound)
                                        <span class="badge badge-soft-blue px-2.5 py-1 rounded-pill fw-semibold"><i class="fas fa-arrow-up me-1"></i> Outbound</span>
                                    @else
                                        <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-semibold"><i class="fas fa-arrow-down me-1"></i> Inbound</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $s->product_name }}</div>
                                    <small class="badge bg-secondary-subtle text-muted font-monospace">{{ $s->batch->batch_number ?? 'Batch N/A' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1 fs-6">{{ number_format($s->quantity) }}</span>
                                </td>
                                <td>
                                    <span class="text-dark small fw-semibold">{{ $s->carrier_name ?: 'ColdFleet Logistics' }}</span>
                                </td>
                                <td>
                                    <div class="small text-truncate" style="max-width: 220px;" title="{{ $s->origin_address }} &rarr; {{ $s->destination_address }}">
                                        <i class="fas fa-map-pin text-danger me-1"></i>{{ $s->origin_address }} &rarr; {{ $s->destination_address }}
                                    </div>
                                </td>
                                <td>
                                    @if($s->temperature_alert)
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Alarm</span>
                                    @else
                                        <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-bold"><i class="fas fa-check-circle me-1"></i> Normal</span>
                                    @endif
                                </td>
                                <td>
                                    @if($s->status === 'delivered')
                                        <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-bold"><i class="fas fa-check-circle me-1"></i> Delivered</span>
                                    @elseif($s->status === 'in_transit')
                                        <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-bold"><i class="fas fa-truck me-1"></i> In Transit</span>
                                    @else
                                        <span class="badge bg-light text-dark px-2.5 py-1 rounded-pill">{{ ucwords(str_replace('_', ' ', $s->status)) }}</span>
                                    @endif
                                </td>
                                <td class="pe-4">
                                    <small class="text-muted d-block">
                                        {{ $s->dispatched_at ? $s->dispatched_at->format('M d, Y H:i') : $s->created_at->format('M d, Y') }}
                                    </small>
                                    @if($s->delivered_at)
                                        <small class="text-success fw-semibold"><i class="fas fa-flag-checkered me-1"></i> {{ $s->delivered_at->format('M d, Y H:i') }}</small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fas fa-truck-moving fa-3x mb-3 text-secondary opacity-50"></i>
                                    <p class="mb-0 fw-medium text-dark">No shipments found matching current criteria in this date range.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($shipments->hasPages())
            <div class="card-footer bg-light border-top p-3 d-flex justify-content-end">
                {{ $shipments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
