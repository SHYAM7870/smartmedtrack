@extends('layouts.admin')

@section('title', 'Counterfeit & Scans | SmartMedTrack')
@section('page-title', 'QR Verification Surveillance & Counterfeit Detection')
@section('page-subtitle', 'Real-time security analytics on consumer and pharmacy barcode authentications')

@section('content')
<!-- KPI STATS -->
<div class="row g-3 mb-4">
    <!-- Card 1: Counterfeit Scans Detected -->
    <div class="col-sm-6 col-lg-4">
        <div class="kpi-card kpi-red">
            <div class="kpi-header">
                <span class="kpi-title">Counterfeit Scans Detected</span>
                <div class="kpi-icon-wrap icon-tile-danger">
                    <i class="bi bi-shield-x"></i>
                </div>
            </div>
            <div class="kpi-value text-danger">{{ $counterfeitCount }}</div>
            <div class="kpi-footer">
                <span class="badge badge-rejected kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Fake Alert
                </span>
                <small class="text-muted" style="font-size: 11px;">Enforcement Action</small>
            </div>
        </div>
    </div>

    <!-- Card 2: Suspicious / Anomaly Scans -->
    <div class="col-sm-6 col-lg-4">
        <div class="kpi-card kpi-amber">
            <div class="kpi-header">
                <span class="kpi-title">Suspicious / Anomaly Scans</span>
                <div class="kpi-icon-wrap icon-tile-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
            <div class="kpi-value text-warning">{{ $suspiciousCount }}</div>
            <div class="kpi-footer">
                <span class="badge badge-pending kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Anomalies
                </span>
                <small class="text-muted" style="font-size: 11px;">Flagged Verification</small>
            </div>
        </div>
    </div>

    <!-- Card 3: Verified Genuine Scans -->
    <div class="col-sm-12 col-lg-4">
        <div class="kpi-card kpi-teal">
            <div class="kpi-header">
                <span class="kpi-title">Verified Genuine Scans</span>
                <div class="kpi-icon-wrap icon-tile-teal">
                    <i class="bi bi-shield-check"></i>
                </div>
            </div>
            <div class="kpi-value text-success" style="color: #10B981 !important;">{{ $genuineCount }}</div>
            <div class="kpi-footer">
                <span class="badge badge-verified kpi-pill">
                    <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                    Authentic
                </span>
                <small class="text-muted" style="font-size: 11px;">Ledger Confirmed</small>
            </div>
        </div>
    </div>
</div>

<!-- VERIFICATION LOGS TABLE -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
        <h6 class="fw-bold mb-0 text-dark">Security Verification Log Stream ({{ $logs->count() }})</h6>
        <div class="d-flex align-items-center gap-2">
            <div class="d-flex gap-2">
                <a href="{{ route('admin.verifications') }}" class="btn btn-sm btn-light {{ !request('result') ? 'active fw-bold' : '' }}">All</a>
                <a href="{{ route('admin.verifications', ['result' => 'counterfeit']) }}" class="btn btn-sm btn-light {{ request('result') === 'counterfeit' ? 'active fw-bold text-danger' : '' }}">Counterfeit</a>
                <a href="{{ route('admin.verifications', ['result' => 'suspicious']) }}" class="btn btn-sm btn-light {{ request('result') === 'suspicious' ? 'active fw-bold text-warning' : '' }}">Suspicious</a>
                <a href="{{ route('admin.verifications', ['result' => 'recalled']) }}" class="btn btn-sm btn-light {{ request('result') === 'recalled' ? 'active fw-bold text-danger' : '' }}">Recalled</a>
            </div>
            <a href="{{ route('admin.reports.export', ['type' => 'verifications']) }}" class="btn btn-sm btn-outline-secondary rounded-3 fw-bold ms-2">
                <i class="bi bi-download me-1"></i> Export Report
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted text-uppercase" style="font-size: 10px;">
                <tr>
                    <th class="ps-4">Serial / QR Code</th>
                    <th>Product & Lot</th>
                    <th>Scanner & Location</th>
                    <th>Result & Risk Score</th>
                    <th>Security Alert Details</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($logs as $log)
                <tr>
                    <td class="ps-4">
                        <code>{{ $log->serial_number }}</code>
                        <div class="text-muted" style="font-size: 10px;">IP: {{ $log->ip_address ?? '127.0.0.1' }}</div>
                    </td>
                    <td>
                        <div class="fw-bold text-dark">{{ $log->product_name ?? 'Pharma Item' }}</div>
                        @if ($log->batch)
                            <small class="text-muted">Batch: {{ $log->batch->batch_number }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border px-2 py-0.5 text-capitalize">{{ $log->scanned_by_type }}</span>
                        <div class="text-muted" style="font-size: 11px;">{{ $log->location_city ?? 'Unknown' }}, {{ $log->location_country }}</div>
                    </td>
                    <td>
                        @if ($log->result === 'counterfeit')
                            <span class="badge bg-danger text-white px-2.5 py-1 rounded-pill fw-bold">COUNTERFEIT</span>
                        @elseif ($log->result === 'suspicious')
                            <span class="badge bg-warning text-dark px-2.5 py-1 rounded-pill fw-bold">SUSPICIOUS</span>
                        @elseif ($log->result === 'recalled')
                            <span class="badge bg-danger-subtle text-danger px-2.5 py-1 rounded-pill fw-bold">RECALLED LOT</span>
                        @else
                            <span class="badge bg-success-subtle text-success px-2.5 py-1 rounded-pill fw-bold">GENUINE</span>
                        @endif
                        <div class="small fw-bold mt-1 text-muted" style="font-size: 10px;">Risk Score: {{ $log->risk_score }}%</div>
                    </td>
                    <td>
                        <div class="text-dark small" style="max-width: 320px;">{{ $log->alert_message ?? 'Standard genuine cryptographic scan verification.' }}</div>
                        <small class="text-muted">{{ $log->created_at->format('M d, Y H:i:s') }}</small>
                    </td>
                    <td class="text-end pe-4">
                        @if (!$log->resolved)
                            <form method="POST" action="{{ route('admin.verifications.resolve', $log->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success fw-semibold px-3 rounded-2">
                                    <i class="bi bi-check-lg me-1"></i> Resolve
                                </button>
                            </form>
                        @else
                            <span class="badge bg-light text-success border px-2.5 py-1">
                                <i class="bi bi-check-all"></i> Resolved
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No security scan alerts logged.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
