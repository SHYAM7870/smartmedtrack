@extends('layouts.distributor')

@section('title', 'Verify Medicine & Barcode Scanner | SmartMedTrack')
@section('page-title', 'Medicine Verification & Anti-Counterfeit Scanner')
@section('page-subtitle', 'Authenticate GS1 DataMatrix Codes, Barcodes, GTINs & Verify Batch Lineage in Real-Time')

@section('content')
<div class="container-fluid py-4 px-4">
    <!-- KPI SUMMARY -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-blue">
                <div class="kpi-header">
                    <span class="kpi-title">Total Verifications</span>
                    <div class="kpi-icon-wrap icon-tile-blue"><i class="bi bi-qr-code-scan"></i></div>
                </div>
                <div class="kpi-value">{{ number_format($metrics['total_scanned']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-shield-check me-1"></i> Scan Ledger</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-teal">
                <div class="kpi-header">
                    <span class="kpi-title">Genuine Authenticated</span>
                    <div class="kpi-icon-wrap icon-tile-teal"><i class="bi bi-patch-check-fill"></i></div>
                </div>
                <div class="kpi-value text-teal">{{ number_format($metrics['genuine_verified']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-verified"><i class="bi bi-check-all me-1"></i> Safe for Dispense</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-red">
                <div class="kpi-header">
                    <span class="kpi-title">Counterfeit / Alerts</span>
                    <div class="kpi-icon-wrap icon-tile-danger"><i class="bi bi-exclamation-octagon-fill"></i></div>
                </div>
                <div class="kpi-value text-danger">{{ number_format($metrics['suspicious_alerts']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-suspended"><i class="bi bi-shield-x me-1"></i> High Risk Flag</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-amber">
                <div class="kpi-header">
                    <span class="kpi-title">Expired / Recalled</span>
                    <div class="kpi-icon-wrap icon-tile-warning"><i class="bi bi-calendar-x"></i></div>
                </div>
                <div class="kpi-value text-warning">{{ number_format($metrics['expired_or_recalled']) }}</div>
                <div class="kpi-footer">
                    <span class="kpi-pill badge-pending"><i class="bi bi-ban me-1"></i> Quarantine Stock</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- SCANNER INPUT & FORM -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="icon-tile-teal rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-upc-scan fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">Barcode / GS1 Payload Verification</h6>
                        <small class="text-muted">Input raw QR payload, batch number, or serial code</small>
                    </div>
                </div>

                <form method="POST" action="{{ route('distributor.verification.verify') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">QR / Barcode Payload / Batch Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="bi bi-qr-code text-teal"></i></span>
                            <input type="text" name="qr_payload" class="form-control rounded-end-3 @error('qr_payload') is-invalid @enderror" placeholder="e.g. AMX-2026-B900 or GS1 DataMatrix string" value="{{ old('qr_payload') }}" required autofocus>
                        </div>
                        <small class="text-muted d-block mt-1">Scan with handheld 2D scanner or enter manufacturer batch identifier.</small>
                        @error('qr_payload')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small text-dark">Verification Location / Hub</label>
                        <input type="text" name="location_city" class="form-control rounded-3" value="{{ old('location_city', Auth::user()->distributorProfile->city ?? 'Metropolis Main Vault') }}">
                    </div>

                    <button type="submit" class="btn btn-teal w-100 py-2.5 rounded-pill fw-bold text-white shadow-sm">
                        <i class="bi bi-shield-check me-1"></i> Verify Medicine Authenticity
                    </button>
                </form>

                <!-- DEMO QUICK TEST BUTTONS -->
                <div class="mt-4 pt-3 border-top">
                    <small class="text-muted fw-semibold d-block mb-2 text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">Quick Sample Test Payloads:</small>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 py-1 small" onclick="document.querySelector('input[name=qr_payload]').value='AMX-2026-B900'">
                            <i class="bi bi-check-circle text-teal me-1"></i> Sample Active Batch
                        </button>
                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 py-1 small text-danger" onclick="document.querySelector('input[name=qr_payload]').value='FAKE-EXPIRED-DRUG-999'">
                            <i class="bi bi-exclamation-triangle text-danger me-1"></i> Sample Fake Code
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- SCAN RESULT DISPLAY -->
        <div class="col-lg-7">
            @if (session('verification_result'))
                @php $res = session('verification_result'); @endphp
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white" style="border-left: 5px solid {{ $res['result'] === 'genuine' ? '#0F9D92' : ($res['result'] === 'counterfeit' ? '#C2413B' : '#B7791F') }} !important;">
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background: {{ $res['result'] === 'genuine' ? 'rgba(15, 157, 146, 0.15)' : ($res['result'] === 'counterfeit' ? 'rgba(194, 65, 59, 0.15)' : 'rgba(183, 121, 31, 0.15)') }};">
                                @if ($res['result'] === 'genuine')
                                    <i class="bi bi-patch-check-fill text-teal fs-2"></i>
                                @elseif ($res['result'] === 'counterfeit')
                                    <i class="bi bi-shield-x text-danger fs-2"></i>
                                @else
                                    <i class="bi bi-exclamation-triangle-fill text-warning fs-2"></i>
                                @endif
                            </div>
                            <div>
                                <span class="badge {{ $res['result'] === 'genuine' ? 'badge-soft-teal' : ($res['result'] === 'counterfeit' ? 'badge-soft-danger' : 'badge-soft-warning') }} px-3 py-1 rounded-pill fw-bold text-uppercase">
                                    Result: {{ strtoupper($res['result']) }}
                                </span>
                                <h5 class="fw-bold text-dark mb-0 mt-1">{{ $res['product_name'] }}</h5>
                            </div>
                        </div>

                        <div class="text-end">
                            <small class="text-muted d-block" style="font-size: 10px;">Risk Score</small>
                            <span class="fs-4 fw-bold {{ $res['risk_score'] > 50 ? 'text-danger' : 'text-teal' }}">{{ $res['risk_score'] }}/100</span>
                        </div>
                    </div>

                    <div class="alert {{ $res['result'] === 'genuine' ? 'alert-success' : ($res['result'] === 'counterfeit' ? 'alert-danger' : 'alert-warning') }} rounded-3 mb-3 border-0 shadow-none">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        {{ $res['alert_message'] }}
                    </div>

                    @if ($res['batch'])
                        <div class="row g-3 p-3 bg-light rounded-3 border">
                            <div class="col-sm-6">
                                <label class="small text-muted d-block">Batch Number</label>
                                <span class="fw-bold font-monospace text-primary">{{ $res['batch']->batch_number }}</span>
                            </div>

                            <div class="col-sm-6">
                                <label class="small text-muted d-block">GTIN / Product Code</label>
                                <span class="fw-bold font-monospace text-dark">{{ $res['batch']->gtin ?? '08901234567890' }}</span>
                            </div>

                            <div class="col-sm-6">
                                <label class="small text-muted d-block">Manufacturing Date</label>
                                <span class="fw-bold text-dark">{{ $res['batch']->manufacturing_date ? $res['batch']->manufacturing_date->format('M d, Y') : 'N/A' }}</span>
                            </div>

                            <div class="col-sm-6">
                                <label class="small text-muted d-block">Expiry Date</label>
                                <span class="fw-bold {{ $res['batch']->expiry_date && $res['batch']->expiry_date->isPast() ? 'text-danger' : 'text-dark' }}">
                                    {{ $res['batch']->expiry_date ? $res['batch']->expiry_date->format('M d, Y') : 'N/A' }}
                                </span>
                            </div>

                            <div class="col-sm-12">
                                <label class="small text-muted d-block">Manufacturer Organization</label>
                                <span class="fw-bold text-dark">{{ $res['batch']->user->name ?? 'Verified Partner' }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <!-- DEFAULT STANDBY STATE -->
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center h-100 d-flex flex-column justify-content-center align-items-center bg-white" style="border: 2px dashed var(--smt-border) !important;">
                    <div class="rounded-circle p-4 mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: rgba(15, 157, 146, 0.08); color: var(--smt-teal); font-size: 36px;">
                        <i class="bi bi-qr-code-scan"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Scanner Ready for Input</h5>
                    <p class="text-muted small mb-0" style="max-width: 400px;">
                        Scan any 2D GS1 DataMatrix or type a batch number on the left to verify cryptographic signatures, expiry dates, and regulatory recall alerts in real-time.
                    </p>
                </div>
            @endif
        </div>
    </div>

    <!-- RECENT VERIFICATIONS TABLE -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center border-bottom bg-white">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-clock-history text-primary"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Recent Verification Activity History</h5>
                    <small class="text-muted">Audit log of authentications conducted at this distributor facility</small>
                </div>
            </div>
            <span class="badge badge-soft-blue px-3 py-1.5 rounded-pill fw-semibold">
                <i class="bi bi-shield-lock me-1"></i> Cryptographically Logged
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Scan Timestamp</th>
                            <th>Product Name</th>
                            <th>Batch Reference</th>
                            <th>Location / City</th>
                            <th>Verification Result</th>
                            <th class="text-end pe-4">Risk Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentVerifications as $log)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $log->created_at ? $log->created_at->format('M d, Y H:i:s') : 'Just now' }}</div>
                                    <small class="text-muted font-monospace" style="font-size: 10px;">{{ $log->serial_number }}</small>
                                </td>

                                <td>
                                    <div class="fw-bold text-dark">{{ $log->product_name ?? 'Pharmaceutical Drug' }}</div>
                                </td>

                                <td>
                                    @if ($log->batch)
                                        <span class="badge bg-secondary-subtle text-muted font-monospace">{{ $log->batch->batch_number }}</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger font-monospace">UNREGISTERED</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="small text-muted">{{ $log->location_city ?? 'Central Hub' }}</div>
                                </td>

                                <td>
                                    @if ($log->result === 'genuine')
                                        <span class="badge badge-soft-teal px-2.5 py-1 rounded-pill fw-semibold">
                                            <i class="bi bi-check-circle-fill me-1"></i> Genuine
                                        </span>
                                    @elseif ($log->result === 'counterfeit')
                                        <span class="badge badge-soft-danger px-2.5 py-1 rounded-pill fw-semibold">
                                            <i class="bi bi-shield-x me-1"></i> Counterfeit
                                        </span>
                                    @elseif ($log->result === 'recalled')
                                        <span class="badge bg-danger text-white px-2.5 py-1 rounded-pill fw-semibold">
                                            <i class="bi bi-ban me-1"></i> Recalled
                                        </span>
                                    @elseif ($log->result === 'expired')
                                        <span class="badge badge-soft-warning px-2.5 py-1 rounded-pill fw-semibold">
                                            <i class="bi bi-calendar-x me-1"></i> Expired
                                        </span>
                                    @else
                                        <span class="badge badge-soft-blue px-2.5 py-1 rounded-pill fw-semibold">
                                            {{ ucfirst($log->result) }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end pe-4">
                                    <span class="fw-bold {{ $log->risk_score > 50 ? 'text-danger' : 'text-success' }}">
                                        {{ $log->risk_score }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-qr-code fs-1 d-block mb-3 text-secondary opacity-50"></i>
                                    <div class="fw-semibold text-dark">No Verification Logs Recorded Yet</div>
                                    <small class="text-muted">Scan or test a batch barcode above to see verification records here.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
