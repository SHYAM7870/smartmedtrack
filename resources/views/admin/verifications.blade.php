@extends('layouts.admin')

@section('title', 'Counterfeit & Scans | SmartMedTrack')
@section('page-title', 'QR Verification Surveillance & Counterfeit Detection')
@section('page-subtitle', 'Security analytics for consumer and pharmacy barcode authentications')

@push('styles')
    <style>
        .verification-page {
            --verify-card: var(--smt-card-bg, #ffffff);
            --verify-text: var(--smt-text-dark, #172b4d);
            --verify-muted: var(--smt-text-muted, #718096);
            --verify-border: var(--smt-border-color, #e4eaf2);
            --verify-soft: var(--smt-soft-bg, #f4f7fb);
            color: var(--verify-text);
        }

        .verification-page .verify-kpi,
        .verification-page .verify-panel {
            background: var(--verify-card);
            color: var(--verify-text);
            border: 1px solid var(--verify-border);
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(16, 33, 61, 0.04);
        }

        .verification-page .verify-kpi {
            height: 100%;
            padding: 20px 22px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .verification-page .verify-kpi:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(16, 33, 61, 0.08);
        }

        .verification-page .kpi-head,
        .verification-page .kpi-foot,
        .verification-page .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .verification-page .kpi-label {
            color: var(--verify-muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .verification-page .kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .verification-page .icon-red {
            background: #fef2f2;
            color: #c53737;
        }

        .verification-page .icon-amber {
            background: #fffbeb;
            color: #986400;
        }

        .verification-page .icon-teal {
            background: #e6f7f5;
            color: #0d9488;
        }

        .verification-page .kpi-value {
            margin: 14px 0 12px;
            font-size: clamp(28px, 3vw, 36px);
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--verify-text);
        }

        .verification-page .kpi-foot {
            justify-content: flex-start;
            flex-wrap: wrap;
            padding-top: 12px;
            border-top: 1px solid var(--verify-border);
        }

        .verification-page .kpi-pill,
        .verification-page .result-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            padding: 5px 10px;
            white-space: nowrap;
        }

        .verification-page .kpi-pill:before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .verification-page .pill-danger,
        .verification-page .result-counterfeit {
            background: #fef2f2;
            color: #c53737;
            border: 1px solid rgba(197, 55, 55, 0.2);
        }

        .verification-page .pill-warning,
        .verification-page .result-suspicious {
            background: #fffbeb;
            color: #986400;
            border: 1px solid rgba(152, 100, 0, 0.2);
        }

        .verification-page .pill-success,
        .verification-page .result-genuine {
            background: #ecfdf5;
            color: #16834b;
            border: 1px solid rgba(22, 131, 75, 0.2);
        }

        .verification-page .result-recalled {
            background: #fdf4ff;
            color: #9333ea;
            border: 1px solid rgba(147, 51, 234, 0.2);
        }

        .verification-page .panel-head {
            padding: 18px 22px;
            border-bottom: 1px solid var(--verify-border);
            flex-wrap: wrap;
        }

        .verification-page .panel-title {
            color: var(--verify-text);
            font-size: 15px;
            font-weight: 700;
            margin: 0;
        }

        .verification-page .panel-subtitle {
            color: var(--verify-muted);
            font-size: 12px;
            margin-top: 4px;
        }

        .verification-page .filter-row {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .verification-page .filter-link,
        .verification-page .export-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid var(--verify-border);
            border-radius: 8px;
            background: var(--verify-card);
            color: var(--verify-muted);
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .verification-page .filter-link:hover,
        .verification-page .export-link:hover {
            background: var(--verify-soft);
            color: var(--smt-primary-teal, #0d9488);
            border-color: var(--smt-primary-teal, #0d9488);
        }

        .verification-page .filter-link.active {
            background: var(--smt-primary-teal, #0d9488);
            color: #ffffff;
            border-color: var(--smt-primary-teal, #0d9488);
        }

        .verification-page .table-responsive {
            background: var(--verify-card);
            border-radius: 0 0 14px 14px;
        }

        .verification-page .verification-table {
            width: 100%;
            margin: 0;
            color: var(--verify-text);
            --bs-table-bg: transparent;
            --bs-table-color: var(--verify-text);
            --bs-table-hover-bg: var(--verify-soft);
            --bs-table-hover-color: var(--verify-text);
            --bs-table-border-color: var(--verify-border);
        }

        .verification-page .verification-table thead th {
            padding: 10px 10px;
            background: var(--verify-soft);
            color: var(--verify-muted);
            border-bottom: 1px solid var(--verify-border);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .verification-page .verification-table tbody td {
            padding: 11px 10px;
            border-color: var(--verify-border);
            vertical-align: middle;
            font-size: 12px;
        }

        .verification-page .cell-title {
            color: var(--verify-text);
            font-weight: 650;
        }

        .verification-page .cell-muted {
            color: var(--verify-muted);
            font-size: 11px;
            margin-top: 4px;
        }

        .verification-page .serial-code {
            color: var(--smt-primary-teal, #0d9488);
            font-weight: 700;
            font-size: 12px;
            background: var(--verify-soft);
            padding: 2px 6px;
            border-radius: 4px;
        }

        .verification-page .scanner-tag {
            display: inline-block;
            border: 1px solid var(--verify-border);
            background: var(--verify-soft);
            color: var(--verify-text);
            border-radius: 6px;
            padding: 4px 8px;
            font-size: 11px;
            font-weight: 600;
        }

        .verification-page .alert-copy {
            color: var(--verify-text);
            white-space: normal;
            min-width: 190px;
            max-width: 320px;
            line-height: 1.45;
            font-size: 12px;
        }

        .verification-page .risk-line {
            font-size: 11px;
            color: var(--verify-muted);
            font-weight: 600;
            margin-top: 5px;
        }

        .verification-page .resolve-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border: 1px solid rgba(22, 131, 75, 0.3);
            border-radius: 8px;
            padding: 6px 12px;
            background: #ecfdf5;
            color: #16834b;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .verification-page .resolve-btn:hover {
            background: #16834b;
            color: #ffffff;
        }

        .verification-page .resolved-pill {
            background: var(--verify-soft);
            border: 1px solid var(--verify-border);
            color: #16834b;
        }

        .verification-page .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: var(--verify-muted);
        }

        .verification-page .empty-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            margin: 0 auto 12px;
            border-radius: 14px;
            background: var(--verify-soft);
            font-size: 22px;
            color: var(--smt-primary-teal, #0d9488);
        }

        /* Dark Mode Theme Rules */
        body.dark-theme .verification-page,
        html[data-theme="dark"] .verification-page,
        body[data-theme="dark"] .verification-page,
        body.dark-mode .verification-page,
        body.dark .verification-page,
        [data-bs-theme="dark"] .verification-page {
            --verify-card: var(--smt-card-bg, #10213d);
            --verify-text: var(--smt-text-dark, #f8fafc);
            --verify-muted: var(--smt-text-muted, #94a3b8);
            --verify-border: var(--smt-border-color, rgba(255, 255, 255, 0.09));
            --verify-soft: var(--smt-soft-bg, #0a1220);
        }

        body.dark-theme .verification-page .icon-red {
            background: rgba(197, 55, 55, 0.2);
            color: #f87171;
        }

        body.dark-theme .verification-page .icon-amber {
            background: rgba(152, 100, 0, 0.25);
            color: #fbbf24;
        }

        body.dark-theme .verification-page .icon-teal {
            background: rgba(13, 148, 136, 0.25);
            color: #2dd4bf;
        }

        body.dark-theme .verification-page .pill-danger,
        body.dark-theme .verification-page .result-counterfeit {
            background: rgba(197, 55, 55, 0.2);
            color: #fca5a5;
            border-color: rgba(197, 55, 55, 0.35);
        }

        body.dark-theme .verification-page .pill-warning,
        body.dark-theme .verification-page .result-suspicious {
            background: rgba(152, 100, 0, 0.25);
            color: #fde68a;
            border-color: rgba(152, 100, 0, 0.4);
        }

        body.dark-theme .verification-page .pill-success,
        body.dark-theme .verification-page .result-genuine {
            background: rgba(22, 131, 75, 0.2);
            color: #86efac;
            border-color: rgba(22, 131, 75, 0.35);
        }

        body.dark-theme .verification-page .result-recalled {
            background: rgba(147, 51, 234, 0.2);
            color: #f0abfc;
            border-color: rgba(147, 51, 234, 0.35);
        }

        body.dark-theme .verification-page .serial-code {
            background: rgba(13, 148, 136, 0.15);
            color: #2dd4bf;
        }

        body.dark-theme .verification-page .resolve-btn {
            background: rgba(22, 131, 75, 0.2);
            border-color: rgba(22, 131, 75, 0.4);
            color: #86efac;
        }

        body.dark-theme .verification-page .resolve-btn:hover {
            background: #16834b;
            color: #ffffff;
        }

        body.dark-theme .verification-page .resolved-pill {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
            color: #86efac;
        }

        @media (max-width: 767px) {
            .verification-page .verify-kpi,
            .verification-page .panel-head {
                padding: 16px;
            }

            .verification-page .verification-table tbody td {
                padding: 12px;
            }

            .verification-page .filter-row {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .verification-page .verify-kpi {
                transition: none;
            }

            .verification-page .verify-kpi:hover {
                transform: none;
            }
        }
    </style>
@endpush

@section('content')
    <div class="verification-page">

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-4">
                <article class="verify-kpi">
                    <div class="kpi-head">
                        <span class="kpi-label">Counterfeit scans detected</span>
                        <span class="kpi-icon icon-red"><i class="bi bi-shield-x"></i></span>
                    </div>
                    <div class="kpi-value" style="color:#dc4545">
                        {{ number_format($counterfeitCount) }}
                    </div>
                    <div class="kpi-foot">
                        <span class="kpi-pill pill-danger">Fake alert</span>
                        <span class="cell-muted mt-0">Enforcement action</span>
                    </div>
                </article>
            </div>

            <div class="col-sm-6 col-xl-4">
                <article class="verify-kpi">
                    <div class="kpi-head">
                        <span class="kpi-label">Suspicious / anomaly scans</span>
                        <span class="kpi-icon icon-amber"><i class="bi bi-exclamation-triangle"></i></span>
                    </div>
                    <div class="kpi-value" style="color:#d99516">
                        {{ number_format($suspiciousCount) }}
                    </div>
                    <div class="kpi-foot">
                        <span class="kpi-pill pill-warning">Anomalies</span>
                        <span class="cell-muted mt-0">Flagged verification</span>
                    </div>
                </article>
            </div>

            <div class="col-sm-6 col-xl-4">
                <article class="verify-kpi">
                    <div class="kpi-head">
                        <span class="kpi-label">Verified genuine scans</span>
                        <span class="kpi-icon icon-teal"><i class="bi bi-shield-check"></i></span>
                    </div>
                    <div class="kpi-value" style="color:#10b981">
                        {{ number_format($genuineCount) }}
                    </div>
                    <div class="kpi-foot">
                        <span class="kpi-pill pill-success">Authentic</span>
                        <span class="cell-muted mt-0">Ledger confirmed</span>
                    </div>
                </article>
            </div>
        </div>

        <section class="verify-panel">
            <header class="panel-head">
                <div>
                    <h5 class="panel-title">Security verification log stream</h5>
                    <p class="panel-subtitle mb-0">
                        {{ $logs->count() }} scan record(s) in this view
                    </p>
                </div>

                <div class="filter-row">
                    <a href="{{ route('admin.verifications') }}"
                        class="filter-link {{ !request('result') ? 'active' : '' }}">All</a>

                    <a href="{{ route('admin.verifications', ['result' => 'counterfeit']) }}"
                        class="filter-link {{ request('result') === 'counterfeit' ? 'active' : '' }}">Counterfeit</a>

                    <a href="{{ route('admin.verifications', ['result' => 'suspicious']) }}"
                        class="filter-link {{ request('result') === 'suspicious' ? 'active' : '' }}">Suspicious</a>

                    <a href="{{ route('admin.verifications', ['result' => 'recalled']) }}"
                        class="filter-link {{ request('result') === 'recalled' ? 'active' : '' }}">Recalled</a>

                    <a href="{{ route('admin.reports.export', ['type' => 'verifications']) }}" class="export-link">
                        <i class="bi bi-download"></i> Export
                    </a>
                </div>
            </header>

            <div class="table-responsive">
                <table class="table table-hover align-middle verification-table">
                    <thead>
                        <tr>
                            <th class="ps-4">Serial / QR code</th>
                            <th>Product & lot</th>
                            <th>Scanner & location</th>
                            <th>Result & risk</th>
                            <th>Security alert details</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            @php
                                $scanResult = strtolower($log->result ?? 'genuine');

                                $resultClass = match ($scanResult) {
                                    'counterfeit' => 'result-counterfeit',
                                    'suspicious' => 'result-suspicious',
                                    'recalled' => 'result-recalled',
                                    default => 'result-genuine',
                                };

                                $resultLabel = match ($scanResult) {
                                    'counterfeit' => 'Counterfeit',
                                    'suspicious' => 'Suspicious',
                                    'recalled' => 'Recalled lot',
                                    default => ucfirst($scanResult),
                                };
                            @endphp

                            <tr>
                                <td class="ps-4">
                                    <code class="serial-code">{{ $log->serial_number ?? 'N/A' }}</code>
                                    <div class="cell-muted">IP: {{ $log->ip_address ?? 'Not recorded' }}</div>
                                </td>

                                <td>
                                    <div class="cell-title">{{ $log->product_name ?? 'Pharma Item' }}</div>
                                    @if($log->batch)
                                        <div class="cell-muted">Batch: {{ $log->batch->batch_number }}</div>
                                    @endif
                                </td>

                                <td>
                                    <span class="scanner-tag">
                                        {{ ucfirst(str_replace('_', ' ', $log->scanned_by_type ?? 'unknown')) }}
                                    </span>
                                    <div class="cell-muted">
                                        {{ $log->location_city ?? 'Unknown' }}{{ $log->location_country ? ', ' . $log->location_country : '' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="result-pill {{ $resultClass }}">{{ $resultLabel }}</span>
                                    <div class="risk-line">Risk score: {{ $log->risk_score ?? 0 }}%</div>
                                </td>

                                <td>
                                    <div class="alert-copy">
                                        {{ $log->alert_message ?? 'Standard genuine cryptographic scan verification.' }}
                                    </div>
                                    <div class="cell-muted">
                                        {{ $log->created_at ? $log->created_at->format('M d, Y H:i:s') : 'Time not recorded' }}
                                    </div>
                                </td>

                                <td class="text-end pe-4">
                                    @if(!$log->resolved)
                                        <form method="POST" action="{{ route('admin.verifications.resolve', $log->id) }}"
                                            onsubmit="return confirm('Mark this verification alert as resolved?')">
                                            @csrf
                                            <button type="submit" class="resolve-btn">
                                                <i class="bi bi-check-lg"></i> Resolve
                                            </button>
                                        </form>
                                    @else
                                        <span class="result-pill resolved-pill">
                                            <i class="bi bi-check-all"></i> Resolved
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="bi bi-shield-check"></i></div>
                                        <h6 class="fw-bold" style="color:var(--verify-text)">No verification logs found</h6>
                                        <p class="small mb-0">
                                            Security scan records matching this filter will appear here.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection