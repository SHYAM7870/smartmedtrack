@extends('layouts.pharmacy')

@section('title', 'Medicine Verification & Anti-Counterfeit — SmartMedTrack')
@section('page-title', 'Medicine Verification & Anti-Counterfeit Scanner')
@section('page-subtitle', 'Authenticate GS1 DataMatrix barcodes, check recall statuses, and verify genuine pharmaceutical provenance')

@section('content')
<div class="container-fluid px-0">

    <!-- KPI STATS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total Verifications</span>
                    <div class="kpi-icon-box" style="background: rgba(37, 99, 235, 0.1); color: #2563EB;">
                        <i class="bi bi-qr-code-scan"></i>
                    </div>
                </div>
                <h3 class="kpi-value">{{ number_format($metrics['total_scans'] ?? 0) }}</h3>
                <small class="text-muted">Dispensary Scans</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Genuine Verified</span>
                    <div class="kpi-icon-box" style="background: rgba(22, 163, 74, 0.1); color: #16A34A;">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-success">{{ number_format($metrics['genuine_scans'] ?? 0) }}</h3>
                <small class="text-muted">100% Provenance Match</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Flagged / Recalled</span>
                    <div class="kpi-icon-box" style="background: rgba(220, 38, 38, 0.1); color: #DC2626;">
                        <i class="bi bi-shield-x"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-danger">{{ number_format($metrics['flagged_scans'] ?? 0) }}</h3>
                <small class="text-muted">Blocked from Dispensing</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Average Risk Score</span>
                    <div class="kpi-icon-box" style="background: rgba(15, 118, 110, 0.1); color: #0F766E;">
                        <i class="bi bi-activity"></i>
                    </div>
                </div>
                <h3 class="kpi-value text-info">{{ number_format($metrics['avg_risk_score'] ?? 0, 1) }}%</h3>
                <small class="text-muted">Safety Ledger Index</small>
            </div>
        </div>
    </div>

    <!-- VERIFICATION RESULT BANNER (IF JUST VERIFIED) -->
    @if (session('verification_result'))
        @php
            $res = session('verification_result');
            $status = $res['result'] ?? 'genuine';
        @endphp
        <div class="card border-0 shadow-md mb-4 overflow-hidden" style="border-radius: 16px; border-left: 6px solid {{ $status === 'genuine' ? '#16A34A' : ($status === 'expired' ? '#F59E0B' : '#DC2626') }} !important;">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem;
                            background: {{ $status === 'genuine' ? '#DCFCE7; color: #16A34A;' : ($status === 'expired' ? '#FEF3C7; color: #D97706;' : '#FEE2E2; color: #DC2626;') }}">
                            @if ($status === 'genuine')
                                <i class="bi bi-shield-check"></i>
                            @elseif ($status === 'expired')
                                <i class="bi bi-hourglass-bottom"></i>
                            @else
                                <i class="bi bi-shield-slash-fill"></i>
                            @endif
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h5 class="fw-800 mb-0">
                                    @if ($status === 'genuine')
                                        GENUINE PHARMACEUTICAL &mdash; SAFE TO DISPENSE
                                    @elseif ($status === 'recalled')
                                        CRITICAL RECALL NOTICE &mdash; DO NOT DISPENSE
                                    @elseif ($status === 'expired')
                                        EXPIRED MEDICINE &mdash; QUARANTINE REQUIRED
                                    @else
                                        SUSPECTED COUNTERFEIT / UNREGISTERED BARCODE
                                    @endif
                                </h5>
                                <span class="badge {{ $status === 'genuine' ? 'badge-soft-success' : 'badge-soft-danger' }} text-uppercase">
                                    {{ $status }}
                                </span>
                            </div>
                            <small class="text-muted">National Traceability Ledger Log ID #{{ $res['id'] ?? 'VER-LOG' }}</small>
                        </div>
                    </div>
                    <div>
                        <span class="badge px-3 py-2 rounded-pill {{ $status === 'genuine' ? 'bg-success text-white' : 'bg-danger text-white' }} fw-bold">
                            Risk Score: {{ $res['risk_score'] ?? 0 }}%
                        </span>
                    </div>
                </div>

                <div class="alert {{ $status === 'genuine' ? 'alert-success-subtle border-success-subtle text-success' : 'alert-danger-subtle border-danger-subtle text-danger' }} mb-3">
                    <i class="bi bi-info-circle-fill me-1"></i> {{ $res['alert_message'] }}
                </div>

                <div class="row g-3">
                    <div class="col-md-3 col-6">
                        <small class="text-muted d-block" style="font-size: 0.75rem;">PRODUCT NAME</small>
                        <span class="fw-bold text-dark">{{ $res['product_name'] ?? 'N/A' }}</span>
                    </div>
                    <div class="col-md-3 col-6">
                        <small class="text-muted d-block" style="font-size: 0.75rem;">BATCH NUMBER</small>
                        <span class="fw-bold fw-mono text-dark">{{ $res['batch_number'] ?? 'N/A' }}</span>
                    </div>
                    <div class="col-md-3 col-6">
                        <small class="text-muted d-block" style="font-size: 0.75rem;">EXPIRY DATE</small>
                        <span class="fw-bold text-dark">{{ $res['expiry_date'] ?? 'N/A' }}</span>
                    </div>
                    <div class="col-md-3 col-6">
                        <small class="text-muted d-block" style="font-size: 0.75rem;">MANUFACTURER</small>
                        <span class="fw-bold text-dark">{{ $res['manufacturer_name'] ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- VERIFICATION SCANNER & MANUAL LOOKUP -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-header bg-transparent border-bottom p-4">
                    <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">
                        <i class="bi bi-upc-scan me-1.5" style="color: var(--smt-teal);"></i> Barcode / QR Payload Scanner
                    </h5>
                    <small class="text-muted">Scan 2D DataMatrix code or enter batch serial string</small>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('pharmacy.verification.verify') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">QR Code Payload / Serial Number / Batch # <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-qr-code"></i></span>
                                <input type="text" id="qrPayloadInput" name="qr_payload" class="form-control border-start-0" placeholder="e.g. BATCH-2026-001 or 01003664720000001726053110BAT908" required autofocus>
                            </div>
                            <small class="text-muted">Works with handheld laser barcode scanners, 2D camera imagers, or direct keyboard input.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Inspection Location / Counter</label>
                            <input type="text" name="location_city" class="form-control" value="Main Dispensary Counter Bay" placeholder="e.g. Front Counter, Ward 3">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-teal px-4 py-2 flex-grow-1">
                                <i class="bi bi-shield-check me-1"></i> Authenticate & Verify
                            </button>
                            <button type="button" class="btn btn-outline-secondary px-3" onclick="document.getElementById('qrPayloadInput').value = '';">
                                Clear
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- VERIFICATION SECURITY HIGHLIGHTS -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-header bg-transparent border-bottom p-4">
                    <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">
                        <i class="bi bi-lock-fill me-1.5 text-success"></i> Regulatory Traceability Ledger
                    </h5>
                    <small class="text-muted">How SmartMedTrack authenticates pharmaceutical supply chain integrity</small>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="kpi-icon-box flex-shrink-0" style="background: rgba(22, 163, 74, 0.1); color: #16A34A; width: 36px; height: 36px;">
                            <i class="bi bi-link-45deg fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">Cryptographic Origin Binding</h6>
                            <p class="text-muted mb-0" style="font-size: 0.825rem;">Each batch is hashed at the manufacturing facility upon production and recorded in the immutable regulator ledger.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="kpi-icon-box flex-shrink-0" style="background: rgba(220, 38, 38, 0.1); color: #DC2626; width: 36px; height: 36px;">
                            <i class="bi bi-shield-slash fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">Real-time National Recall Alerts</h6>
                            <p class="text-muted mb-0" style="font-size: 0.825rem;">If a manufacturer or regulatory body initiates a Class I, II, or III recall, scanned items immediately trigger high-priority alerts.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="kpi-icon-box flex-shrink-0" style="background: rgba(37, 99, 235, 0.1); color: #2563EB; width: 36px; height: 36px;">
                            <i class="bi bi-clock-history fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">Expiry & Shelf-Life Enforcement</h6>
                            <p class="text-muted mb-0" style="font-size: 0.825rem;">Any expired pharmaceutical barcode is instantly blocked from patient sale to safeguard clinical health standards.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- RECENT VERIFICATION LOGS TABLE -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-transparent border-bottom p-4">
            <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">Recent Verification Logs</h5>
            <small class="text-muted">Audit trail of all drug authenticity checks executed at this pharmacy</small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Scan Timestamp</th>
                            <th>Medicine / Formulation</th>
                            <th>Serial / Batch Payload</th>
                            <th>Location</th>
                            <th>Verification Result</th>
                            <th>Risk Score</th>
                            <th>Status Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentVerifications as $log)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $log->created_at->format('M d, Y') }}</div>
                                    <small class="text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                                </td>
                                <td>
                                    <div class="fw-600 text-dark">{{ $log->product_name }}</div>
                                </td>
                                <td>
                                    <span class="badge badge-soft-slate fw-mono">{{ $log->serial_number }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $log->location_city ?? 'Dispensary' }}</small>
                                </td>
                                <td>
                                    @if ($log->result === 'genuine')
                                        <span class="badge badge-soft-success"><i class="bi bi-check-circle-fill me-1"></i> Genuine</span>
                                    @elseif ($log->result === 'recalled')
                                        <span class="badge badge-soft-danger"><i class="bi bi-exclamation-octagon-fill me-1"></i> Recalled</span>
                                    @elseif ($log->result === 'expired')
                                        <span class="badge badge-soft-warning"><i class="bi bi-hourglass-bottom me-1"></i> Expired</span>
                                    @else
                                        <span class="badge badge-soft-danger"><i class="bi bi-x-circle-fill me-1"></i> Counterfeit</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-bold {{ $log->risk_score > 50 ? 'text-danger' : 'text-success' }}">
                                        {{ $log->risk_score }}%
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 250px;">
                                        {{ $log->alert_message }}
                                    </small>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-qr-code fs-1 d-block mb-2 opacity-50"></i>
                                    No verifications recorded yet. Scan a medicine barcode above to verify authenticity.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($recentVerifications->hasPages())
                <div class="p-3 border-top d-flex justify-content-center">
                    {{ $recentVerifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
