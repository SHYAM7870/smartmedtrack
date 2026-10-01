@extends('layouts.admin')

@section('title', 'Shipments Surveillance | SmartMedTrack')
@section('page-title', 'Supply Chain Shipments & Logistics')
@section('page-subtitle', 'Real-time telemetry, chain of custody tracking, and cold-chain temperature monitoring')

@section('content')
<!-- KPI STATS -->
<div class="row g-3 mb-4">
    <!-- Card 1: In Transit Freight -->
    <div class="col-sm-6 col-lg-4">
        <div class="kpi-card kpi-teal">
            <div class="kpi-header">
                <span class="kpi-title">In Transit Freight</span>
                <div class="kpi-icon-wrap icon-tile-teal">
                    <i class="bi bi-truck-front-fill"></i>
                </div>
            </div>
            <div class="kpi-value text-dark" style="color: var(--smt-text-dark) !important;">{{ $inTransitCount }}</div>
            <div class="kpi-footer">
                <span class="badge badge-verified kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Live Freight
                </span>
                <small class="text-muted" style="font-size: 11px;">Active Custody</small>
            </div>
        </div>
    </div>

    <!-- Card 2: Delivered & Verified -->
    <div class="col-sm-6 col-lg-4">
        <div class="kpi-card kpi-blue">
            <div class="kpi-header">
                <span class="kpi-title">Delivered & Verified</span>
                <div class="kpi-icon-wrap icon-tile-blue">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
            </div>
            <div class="kpi-value text-success" style="color: #10B981 !important;">{{ $deliveredCount }}</div>
            <div class="kpi-footer">
                <span class="badge badge-verified kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Completed
                </span>
                <small class="text-muted" style="font-size: 11px;">Receipt Signed</small>
            </div>
        </div>
    </div>

    <!-- Card 3: Held / Delayed -->
    <div class="col-sm-12 col-lg-4">
        <div class="kpi-card kpi-amber">
            <div class="kpi-header">
                <span class="kpi-title">Held / Delayed</span>
                <div class="kpi-icon-wrap icon-tile-warning">
                    <i class="bi bi-shield-exclamation"></i>
                </div>
            </div>
            <div class="kpi-value text-warning">{{ $heldCount }}</div>
            <div class="kpi-footer">
                <span class="badge badge-pending kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Logistics Hold
                </span>
                <small class="text-muted" style="font-size: 11px;">Check Telemetry</small>
            </div>
        </div>
    </div>
</div>

<!-- SHIPMENTS TABLE -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
        <h6 class="fw-bold mb-0 text-dark">Active Logistics Shipments ({{ $shipments->count() }})</h6>
        <a href="{{ route('admin.reports.export', ['type' => 'shipments']) }}" class="btn btn-sm btn-outline-secondary rounded-3 fw-bold">
            <i class="bi bi-download me-1"></i> Export Report
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted text-uppercase" style="font-size: 10px;">
                <tr>
                    <th class="ps-4">Tracking ID</th>
                    <th>Product & Quantity</th>
                    <th>Sender & Destination</th>
                    <th>Dispatched / ETA</th>
                    <th>Cold Chain Status</th>
                    <th>Delivery Status</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($shipments as $s)
                <tr>
                    <td class="ps-4">
                        <code>{{ $s->tracking_number }}</code>
                        @if ($s->batch)
                            <div class="text-muted" style="font-size: 10px;">Lot: {{ $s->batch->batch_number }}</div>
                        @endif
                    </td>
                    <td>
                        <div class="fw-bold text-dark">{{ $s->product_name }}</div>
                        <small class="text-muted">{{ number_format($s->quantity) }} units</small>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $s->sender->name ?? 'Sender' }} &rarr; {{ $s->receiver_name }}</div>
                        <div class="text-muted" style="font-size: 10px;">{{ $s->origin_address }} to {{ $s->destination_address }}</div>
                    </td>
                    <td>
                        <div>Dispatched: {{ $s->dispatched_at ? $s->dispatched_at->format('M d, H:i') : '-' }}</div>
                        <small class="text-muted">ETA: {{ $s->estimated_delivery ? $s->estimated_delivery->format('M d, Y') : 'Delivered' }}</small>
                    </td>
                    <td>
                        @if ($s->temperature_alert)
                            <span class="badge bg-danger text-white px-2.5 py-1 rounded-pill">
                                <i class="bi bi-thermometer-high me-1"></i> Temp Alert (Excursion)
                            </span>
                        @else
                            <span class="badge bg-success-subtle text-success px-2.5 py-1 rounded-pill">
                                <i class="bi bi-thermometer-half me-1"></i> Normal (2°C - 8°C)
                            </span>
                        @endif
                    </td>
                    <td>
                        @if ($s->status === 'in_transit')
                            <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill fw-semibold">In Transit</span>
                        @elseif ($s->status === 'delivered')
                            <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill fw-semibold">Delivered</span>
                        @elseif ($s->status === 'held_customs')
                            <span class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill fw-semibold">Held in Customs</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning px-3 py-1 rounded-pill fw-semibold">{{ ucfirst($s->status) }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No shipments logged in the network.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
