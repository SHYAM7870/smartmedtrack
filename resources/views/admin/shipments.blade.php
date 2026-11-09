@extends('layouts.admin')

@section('title', 'Shipments Surveillance | SmartMedTrack')
@section('page-title', 'Supply Chain Shipments & Logistics')
@section('page-subtitle', 'Real-time telemetry, chain of custody tracking, and cold-chain temperature monitoring')

@push('styles')
    <style>
        .shipment-page {
            --ship-bg: var(--smt-bg);
            --ship-card: var(--smt-card-bg);
            --ship-text: var(--smt-text-dark);
            --ship-muted: var(--smt-text-muted);
            --ship-border: var(--smt-card-border);
            --ship-soft: var(--smt-table-head);
            color: var(--ship-text);
        }

        .shipment-page .shipment-kpi,
        .shipment-page .shipment-panel {
            background: var(--ship-card);
            color: var(--ship-text);
            border: 1px solid var(--ship-border);
            border-radius: var(--smt-radius);
            box-shadow: var(--smt-shadow-sm);
            transition: transform var(--smt-transition-fast), box-shadow var(--smt-transition-fast), border-color var(--smt-transition-fast);
        }

        .shipment-page .shipment-kpi {
            height: 100%;
            padding: 22px;
        }

        .shipment-page .shipment-kpi:hover {
            transform: translateY(-2px);
            box-shadow: var(--smt-shadow-md);
            border-color: var(--smt-card-border-hover);
        }

        .shipment-page .kpi-head,
        .shipment-page .kpi-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .shipment-page .kpi-label {
            color: var(--ship-muted);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .07em;
            text-transform: uppercase;
        }

        .shipment-page .kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .shipment-page .icon-teal {
            background: var(--smt-teal-light);
            color: var(--smt-primary-teal);
        }

        .shipment-page .icon-blue {
            background: var(--smt-info-bg);
            color: var(--smt-info);
        }

        .shipment-page .icon-amber {
            background: var(--smt-warning-bg);
            color: var(--smt-warning);
        }

        .shipment-page .kpi-number {
            font-size: clamp(28px, 3vw, 36px);
            line-height: 1.1;
            font-weight: 850;
            letter-spacing: -1.2px;
            margin: 18px 0 16px;
            color: var(--ship-text);
        }

        .shipment-page .kpi-foot {
            justify-content: flex-start;
            flex-wrap: wrap;
            padding-top: 13px;
            border-top: 1px solid var(--smt-border-subtle);
        }

        .shipment-page .kpi-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border-radius: 9999px;
            padding: 5px 10px;
            font-size: 10px;
            font-weight: 800;
        }

        .shipment-page .kpi-pill:before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .shipment-page .pill-good {
            background: var(--smt-success-bg);
            color: var(--smt-success);
        }

        .shipment-page .pill-warn {
            background: var(--smt-warning-bg);
            color: var(--smt-warning);
        }

        .shipment-page .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 20px 24px;
            border-bottom: 1px solid var(--ship-border);
        }

        .shipment-page .panel-title {
            color: var(--ship-text);
            font-size: 15px;
            font-weight: 800;
            margin: 0;
        }

        .shipment-page .panel-subtitle {
            color: var(--ship-muted);
            font-size: 12px;
            margin-top: 5px;
        }

        .shipment-page .export-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid var(--ship-border);
            color: var(--ship-text);
            background: var(--ship-card);
            border-radius: var(--smt-radius-sm);
            padding: 8px 14px;
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
            transition: all var(--smt-transition-fast);
        }

        .shipment-page .export-btn:hover {
            border-color: var(--smt-primary-teal);
            color: var(--smt-primary-teal);
            background: var(--smt-teal-subtle);
        }

        .shipment-page .table-responsive {
            background: var(--ship-card);
        }

        .shipment-page .shipment-table {
            width: 100%;
            margin: 0;
            color: var(--ship-text);
            --bs-table-bg: transparent;
            --bs-table-color: var(--ship-text);
            --bs-table-hover-bg: var(--smt-table-hover);
            --bs-table-hover-color: var(--ship-text);
            --bs-table-border-color: var(--ship-border);
        }

        .shipment-page .shipment-table thead th {
            padding: 10px 10px;
            background: var(--ship-soft);
            color: var(--ship-muted);
            border-bottom: 1px solid var(--ship-border);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .05em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .shipment-page .shipment-table tbody td {
            padding: 11px 10px;
            border-color: var(--ship-border);
            vertical-align: middle;
            font-size: 12px;
        }

        .shipment-page .shipment-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .shipment-page .cell-title {
            color: var(--ship-text);
            font-weight: 750;
        }

        .shipment-page .cell-muted {
            color: var(--ship-muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .shipment-page code {
            color: var(--smt-primary-teal);
            font-size: 11px;
            font-weight: 750;
        }

        .shipment-page .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 9999px;
            padding: 5px 10px;
            font-size: 10px;
            font-weight: 800;
        }

        .shipment-page .status-pill i {
            font-size: 12px;
        }

        .shipment-page .status-transit {
            background: var(--smt-info-bg);
            color: var(--smt-info);
        }

        .shipment-page .status-delivered {
            background: var(--smt-success-bg);
            color: var(--smt-success);
        }

        .shipment-page .status-held {
            background: var(--smt-danger-bg);
            color: var(--smt-danger);
        }

        .shipment-page .status-other {
            background: var(--smt-warning-bg);
            color: var(--smt-warning);
        }

        .shipment-page .temp-normal {
            background: var(--smt-success-bg);
            color: var(--smt-success);
        }

        .shipment-page .temp-alert {
            background: var(--smt-danger-bg);
            color: var(--smt-danger);
        }

        .shipment-page .empty-state {
            text-align: center;
            padding: 52px 20px;
            color: var(--ship-muted);
        }

        .shipment-page .empty-icon {
            width: 56px;
            height: 56px;
            display: grid;
            place-items: center;
            margin: 0 auto 14px;
            border-radius: 16px;
            background: var(--ship-soft);
            color: var(--ship-muted);
            font-size: 24px;
        }

        /* Dark Theme Fidelity */
        body.dark-theme .shipment-page,
        html[data-theme="dark"] .shipment-page {
            --ship-card: var(--smt-card-bg);
            --ship-text: var(--smt-text-dark);
            --ship-muted: var(--smt-text-muted);
            --ship-border: var(--smt-card-border);
            --ship-soft: var(--smt-table-head);
        }

        body.dark-theme .shipment-page .icon-teal {
            background: rgba(13, 148, 136, 0.2);
            color: #2dd4bf;
        }

        body.dark-theme .shipment-page .icon-blue {
            background: rgba(49, 95, 196, 0.22);
            color: #60a5fa;
        }

        body.dark-theme .shipment-page .icon-amber {
            background: rgba(152, 100, 0, 0.25);
            color: #fbbf24;
        }

        body.dark-theme .shipment-page .status-transit {
            background: rgba(49, 95, 196, 0.22);
            color: #60a5fa;
        }

        body.dark-theme .shipment-page .status-delivered {
            background: rgba(22, 131, 75, 0.2);
            color: #4ade80;
        }

        body.dark-theme .shipment-page .status-held {
            background: rgba(197, 55, 55, 0.22);
            color: #f87171;
        }

        body.dark-theme .shipment-page .status-other {
            background: rgba(152, 100, 0, 0.25);
            color: #fbbf24;
        }

        @media (max-width: 767px) {
            .shipment-page .shipment-kpi {
                padding: 18px;
            }

            .shipment-page .panel-head {
                padding: 18px;
            }

            .shipment-page .shipment-table tbody td {
                padding: 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .shipment-page .shipment-kpi,
            .shipment-page .export-btn {
                transition: none;
            }

            .shipment-page .shipment-kpi:hover {
                transform: none;
            }
        }
    </style>
@endpush

@section('content')
    <div class="shipment-page">

        {{-- KPI summary --}}
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-4">
                <article class="shipment-kpi">
                    <div class="kpi-head">
                        <span class="kpi-label">In transit freight</span>
                        <span class="kpi-icon icon-teal"><i class="bi bi-truck-front-fill"></i></span>
                    </div>
                    <div class="kpi-number">{{ number_format($inTransitCount) }}</div>
                    <div class="kpi-foot">
                        <span class="kpi-pill pill-good">Live freight</span>
                        <span class="cell-muted mt-0">Active custody</span>
                    </div>
                </article>
            </div>

            <div class="col-sm-6 col-xl-4">
                <article class="shipment-kpi">
                    <div class="kpi-head">
                        <span class="kpi-label">Delivered & verified</span>
                        <span class="kpi-icon icon-blue"><i class="bi bi-patch-check-fill"></i></span>
                    </div>
                    <div class="kpi-number" style="color:#10b981">{{ number_format($deliveredCount) }}</div>
                    <div class="kpi-foot">
                        <span class="kpi-pill pill-good">Completed</span>
                        <span class="cell-muted mt-0">Receipt signed</span>
                    </div>
                </article>
            </div>

            <div class="col-sm-6 col-xl-4">
                <article class="shipment-kpi">
                    <div class="kpi-head">
                        <span class="kpi-label">Held / delayed</span>
                        <span class="kpi-icon icon-amber"><i class="bi bi-shield-exclamation"></i></span>
                    </div>
                    <div class="kpi-number" style="color:#d99516">{{ number_format($heldCount) }}</div>
                    <div class="kpi-foot">
                        <span class="kpi-pill pill-warn">Logistics hold</span>
                        <span class="cell-muted mt-0">Check telemetry</span>
                    </div>
                </article>
            </div>
        </div>

        {{-- Shipment registry --}}
        <section class="shipment-panel">
            <header class="panel-head">
                <div>
                    <h5 class="panel-title">Active logistics shipments</h5>
                    <p class="panel-subtitle mb-0">
                        {{ $shipments->count() }} shipment record(s) in this view
                    </p>
                </div>

                <a href="{{ route('admin.reports.export', ['type' => 'shipments']) }}" class="export-btn">
                    <i class="bi bi-download"></i> Export report
                </a>
            </header>

            <div class="table-responsive">
                <table class="table table-hover align-middle shipment-table">
                    <thead>
                        <tr>
                            <th class="ps-4">Tracking ID</th>
                            <th>Product & quantity</th>
                            <th>Sender & destination</th>
                            <th>Dispatch / ETA</th>
                            <th>Cold-chain status</th>
                            <th>Delivery status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shipments as $shipment)
                            @php
                                $deliveryStatus = strtolower($shipment->status ?? 'unknown');

                                $deliveryClass = match ($deliveryStatus) {
                                    'in_transit' => 'status-transit',
                                    'delivered' => 'status-delivered',
                                    'held_customs' => 'status-held',
                                    default => 'status-other',
                                };

                                $deliveryLabel = match ($deliveryStatus) {
                                    'in_transit' => 'In transit',
                                    'delivered' => 'Delivered',
                                    'held_customs' => 'Held in customs',
                                    default => ucfirst(str_replace('_', ' ', $deliveryStatus)),
                                };
                            @endphp

                            <tr>
                                <td class="ps-4">
                                    <code>{{ $shipment->tracking_number }}</code>
                                    @if($shipment->batch)
                                        <div class="cell-muted">Lot: {{ $shipment->batch->batch_number }}</div>
                                    @endif
                                </td>

                                <td>
                                    <div class="cell-title">{{ $shipment->product_name ?? 'Product not specified' }}</div>
                                    <div class="cell-muted">{{ number_format($shipment->quantity ?? 0) }} units</div>
                                </td>

                                <td>
                                    <div class="cell-title">
                                        {{ $shipment->sender->name ?? 'Sender' }}
                                        <span style="color:var(--ship-muted)">→</span>
                                        {{ $shipment->receiver_name ?? 'Receiver' }}
                                    </div>
                                    <div class="cell-muted">
                                        {{ $shipment->origin_address ?? 'Origin not provided' }}
                                        <span class="mx-1">→</span>
                                        {{ $shipment->destination_address ?? 'Destination not provided' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="cell-title">
                                        {{ $shipment->dispatched_at ? $shipment->dispatched_at->format('M d, H:i') : '—' }}
                                    </div>
                                    <div class="cell-muted">
                                        ETA:
                                        {{ $shipment->estimated_delivery ? $shipment->estimated_delivery->format('M d, Y') : 'Not available' }}
                                    </div>
                                </td>

                                <td>
                                    @if($shipment->temperature_alert)
                                        <span class="status-pill temp-alert">
                                            <i class="bi bi-thermometer-high"></i> Temperature alert
                                        </span>
                                    @else
                                        <span class="status-pill temp-normal">
                                            <i class="bi bi-thermometer-half"></i> Normal · 2–8°C
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="status-pill {{ $deliveryClass }}">
                                        {{ $deliveryLabel }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="bi bi-truck"></i></div>
                                        <h6 class="fw-bold" style="color:var(--ship-text)">No shipments found</h6>
                                        <p class="small mb-0">Shipment records will appear here when they are available.</p>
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