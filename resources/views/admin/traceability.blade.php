@extends('layouts.admin')

@section('title', 'Pharmaceutical Traceability | SmartMedTrack')
@section('page-title', 'Pharmaceutical Supply Chain Traceability')
@section('page-subtitle', 'Trace batch custody from raw materials and manufacturing to distribution and verification')

@push('styles')
    <style>
        .trace-page {
            --trace-ink: var(--smt-text-dark);
            --trace-muted: var(--smt-text-muted);
            --trace-line: var(--smt-border);
            color: var(--trace-ink);
        }

        .trace-page .trace-hero {
            position: relative;
            overflow: hidden;
            border: 0;
            border-radius: var(--smt-radius-lg);
            background: linear-gradient(135deg, #10213D 0%, #162E54 60%, #0D9488 100%) !important;
            color: #fff !important;
            box-shadow: 0 16px 36px rgba(16, 33, 61, .16);
        }

        .trace-page .trace-hero .card-body {
            background: transparent !important;
            color: #fff !important;
            min-height: 280px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
        }

        .trace-page .trace-hero h3 {
            color: #fff !important;
            font-size: clamp(1.55rem, 2.4vw, 2.1rem);
            letter-spacing: -.035em;
        }

        .trace-page .trace-hero p {
            color: rgba(255, 255, 255, .78) !important;
        }

        .trace-page .trace-hero:after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border: 1px solid rgba(255, 255, 255, .09);
            border-radius: 50%;
            right: -65px;
            top: -105px;
            box-shadow: 0 0 0 28px rgba(255, 255, 255, .025), 0 0 0 58px rgba(255, 255, 255, .02);
            pointer-events: none;
        }

        .trace-page .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            border: 1px solid rgba(13, 148, 136, .4);
            border-radius: 9999px;
            background: rgba(13, 148, 136, .18);
            color: #5eead4;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .trace-page .search-input {
            min-height: 52px;
            border: 0;
            border-radius: 12px 0 0 12px;
            padding-left: 44px;
            box-shadow: none;
            background: var(--smt-input-bg);
            color: var(--smt-text-dark);
        }

        .trace-page .search-button {
            min-height: 52px;
            border: 0;
            border-radius: 0 12px 12px 0;
            background: linear-gradient(135deg, #0D9488 0%, #0B7A70 100%);
            color: #ffffff;
            font-weight: 800;
            padding: 0 24px;
            box-shadow: 0 4px 14px rgba(13, 148, 136, 0.35);
        }

        .trace-page .search-button:hover {
            color: #ffffff;
            opacity: 0.92;
        }

        .trace-page .trace-card,
        .trace-page .registry-card {
            border: 1px solid var(--smt-card-border);
            border-radius: var(--smt-radius);
            background: var(--smt-card-bg);
            box-shadow: var(--smt-shadow-sm);
            overflow: hidden;
            transition: border-color var(--smt-transition-fast), box-shadow var(--smt-transition-fast);
        }

        .trace-page .trace-card:hover,
        .trace-page .registry-card:hover {
            border-color: var(--smt-card-border-hover);
        }

        .trace-page .card-heading {
            padding: 18px 22px;
            border-bottom: 1px solid var(--smt-border);
            background: var(--smt-card-bg);
        }

        .trace-page .section-label {
            font-size: 10px;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--smt-text-muted);
            font-weight: 800;
        }

        .trace-page .section-title {
            font-size: 15px;
            font-weight: 800;
            margin: 0;
            color: var(--smt-text-dark);
        }

        .trace-page .detail-box {
            padding: 16px;
            background: var(--smt-table-head);
            border: 1px solid var(--smt-border);
            border-radius: var(--smt-radius-sm);
        }

        .trace-page .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            padding: 8px 0;
            font-size: 12px;
        }

        .trace-page .detail-row+.detail-row {
            border-top: 1px dashed var(--smt-border);
        }

        .trace-page .detail-key {
            color: var(--smt-text-muted);
        }

        .trace-page .detail-value {
            text-align: right;
            color: var(--smt-text-dark);
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .trace-page .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 9999px;
            padding: 5px 10px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .trace-page .status-pill:before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .trace-page .status-active,
        .trace-page .status-genuine {
            background: var(--smt-success-bg);
            color: var(--smt-success);
        }

        .trace-page .status-recalled,
        .trace-page .status-danger {
            background: var(--smt-danger-bg);
            color: var(--smt-danger);
        }

        .trace-page .status-other {
            background: var(--smt-warning-bg);
            color: var(--smt-warning);
        }

        .trace-page .timeline {
            padding: 22px 24px;
        }

        .trace-page .timeline-step {
            display: grid;
            grid-template-columns: 42px minmax(0, 1fr);
            gap: 15px;
            position: relative;
            padding-bottom: 27px;
        }

        .trace-page .timeline-step:last-child {
            padding-bottom: 0;
        }

        .trace-page .timeline-rail {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .trace-page .timeline-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: #fff;
            font-size: 16px;
            z-index: 1;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .15);
        }

        .trace-page .timeline-step:not(:last-child) .timeline-rail:after {
            content: "";
            width: 2px;
            flex: 1;
            min-height: 25px;
            background: linear-gradient(var(--smt-primary-teal), var(--smt-border));
            margin-top: 6px;
        }

        .trace-page .timeline-title {
            font-size: 13px;
            font-weight: 800;
            margin: 2px 0 5px;
            color: var(--smt-text-dark);
        }

        .trace-page .timeline-desc {
            font-size: 11px;
            line-height: 1.6;
            color: var(--smt-text-muted);
            margin-bottom: 10px;
        }

        .trace-page .data-chip {
            display: inline-block;
            border: 1px solid var(--smt-border);
            background: var(--smt-badge-neutral-bg);
            color: var(--smt-text-dark);
            border-radius: 8px;
            padding: 6px 9px;
            font-size: 11px;
            margin: 0 5px 5px 0;
        }

        .trace-page .shipment-item,
        .trace-page .scan-item {
            border: 1px solid var(--smt-border);
            background: var(--smt-table-head);
            border-radius: var(--smt-radius-sm);
            padding: 12px;
            margin-top: 8px;
        }

        .trace-page .registry-table {
            margin: 0;
            white-space: nowrap;
            color: var(--smt-text-dark);
        }

        .trace-page .registry-table thead th {
            background: var(--smt-table-head);
            color: var(--smt-text-muted);
            text-transform: uppercase;
            letter-spacing: .06em;
            font-size: 10px;
            font-weight: 800;
            padding: 13px 15px;
            border-bottom: 1px solid var(--smt-border);
        }

        .trace-page .registry-table tbody td {
            font-size: 12px;
            padding: 15px;
            border-color: var(--smt-border);
            vertical-align: middle;
            color: var(--smt-text-dark);
        }

        .trace-page .registry-table tbody tr:hover td {
            background: var(--smt-table-hover);
        }

        .trace-page .batch-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-weight: 800;
            color: var(--smt-primary-teal);
        }

        .trace-page .empty-state {
            padding: 32px 20px;
            text-align: center;
            color: var(--smt-text-muted);
        }

        .trace-page .not-found {
            border: 1px dashed var(--smt-border);
            background: var(--smt-table-head);
            border-radius: var(--smt-radius);
            padding: 42px 20px;
            text-align: center;
        }

        body.dark-theme .trace-page .status-active,
        body.dark-theme .trace-page .status-genuine {
            background: rgba(22, 131, 75, 0.2);
            color: #4ade80;
        }

        body.dark-theme .trace-page .status-recalled,
        body.dark-theme .trace-page .status-danger {
            background: rgba(197, 55, 55, 0.22);
            color: #f87171;
        }

        body.dark-theme .trace-page .status-other {
            background: rgba(152, 100, 0, 0.25);
            color: #fbbf24;
        }

        @media(max-width:767px) {
            .trace-page .trace-hero .card-body {
                padding: 24px !important;
                min-height: 260px;
            }

            .trace-page .search-button {
                padding: 0 14px;
            }

            .trace-page .timeline {
                padding: 20px 16px;
            }

            .trace-page .card-heading {
                padding: 17px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="trace-page">

        {{-- Search hero --}}
        <section class="trace-hero card mb-4 text-white">
            <div class="card-body p-4 p-lg-5 position-relative" style="z-index:1">
                <div class="eyebrow mb-3">
                    <i class="bi bi-qr-code-scan"></i> GS1 GTIN / Batch Search
                </div>

                <h3 class="fw-bold text-white mb-2">Trace every medicine's journey</h3>
                <p class="text-white-50 small mb-4" style="max-width:650px">
                    Search by GTIN, batch number, or medicine name to review manufacturing details,
                    shipment history, and verification activity.
                </p>

                <form method="GET" action="{{ route('admin.traceability') }}" class="row g-0" style="max-width:780px">
                    <div class="col">
                        <div class="position-relative">
                            <i class="bi bi-search position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                            <input type="text" name="search" value="{{ $searchQuery }}"
                                class="form-control form-control-lg search-input"
                                placeholder="GTIN, batch number, or medicine name..." required>
                        </div>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn search-button h-100">
                            <i class="bi bi-diagram-3 me-2"></i>Trace lineage
                        </button>
                    </div>
                </form>
            </div>
        </section>

        {{-- Search results --}}
        @if($searchQuery)
            @if($foundBatch)
                @php
                    $traceStatus = strtolower($foundBatch->status ?? 'unknown');
                    $traceStatusClass = match ($traceStatus) {
                        'active' => 'status-active',
                        'recalled' => 'status-recalled',
                        default => 'status-other',
                    };
                @endphp

                <div class="row g-4 mb-4">
                    {{-- Batch dossier --}}
                    <div class="col-lg-4">
                        <section class="trace-card h-100">
                            <div class="card-heading d-flex justify-content-between align-items-center gap-2">
                                <h5 class="section-title"><i class="bi bi-box-seam me-2" style="color:#00a98f"></i>Batch dossier
                                </h5>
                                <span class="status-pill {{ $traceStatusClass }}">{{ strtoupper($traceStatus) }}</span>
                            </div>

                            <div class="p-4">
                                <div class="section-label mb-2">Product identity</div>
                                <h5 class="fw-bold mb-1">{{ $product->product_name ?? 'Pharmaceutical Product' }}</h5>
                                <p class="text-muted small mb-4">
                                    Generic: <strong>{{ $product->generic_name ?? 'N/A' }}</strong>
                                </p>

                                <div class="detail-box mb-4">
                                    <div class="detail-row">
                                        <span class="detail-key">Batch number</span>
                                        <span class="detail-value"><code>{{ $foundBatch->batch_number }}</code></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-key">GS1 GTIN</span>
                                        <span class="detail-value"><code>{{ $foundBatch->gtin ?? 'N/A' }}</code></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-key">Quantity produced</span>
                                        <span class="detail-value">{{ number_format($foundBatch->quantity ?? 0) }}
                                            {{ $foundBatch->unit_of_measurement }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-key">Manufactured</span>
                                        <span class="detail-value">{{ $foundBatch->manufacturing_date ?? 'N/A' }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-key">Expiry date</span>
                                        <span class="detail-value text-danger">{{ $foundBatch->expiry_date ?? 'N/A' }}</span>
                                    </div>
                                </div>

                                <div class="section-label mb-2"><i class="bi bi-building me-1"></i>Manufacturer information</div>
                                <div class="fw-bold small mb-1">
                                    {{ $foundBatch->manufacturer->organization_name ?? ($foundBatch->manufacturer->name ?? 'Verified Facility') }}
                                </div>
                                <div class="text-muted small mb-1">
                                    License: {{ $foundBatch->manufacturer->manufacturerProfile->license_number ?? 'Not provided' }}
                                </div>
                                <div class="text-muted small">
                                    Facility:
                                    {{ $foundBatch->manufacturer->manufacturerProfile->factory_location ?? 'Not provided' }}
                                </div>

                                @if($traceStatus === 'recalled')
                                    <div class="alert alert-danger small mt-3 mb-0">
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                        This batch is marked as recalled. Do not treat it as valid stock.
                                    </div>
                                @endif
                            </div>
                        </section>
                    </div>

                    {{-- Chain of custody timeline --}}
                    <div class="col-lg-8">
                        <section class="trace-card h-100">
                            <div class="card-heading">
                                <div class="section-label mb-1">Product lifecycle</div>
                                <h5 class="section-title"><i class="bi bi-diagram-3 me-2" style="color:#00a98f"></i>Chain of custody
                                </h5>
                            </div>

                            <div class="timeline">
                                {{-- Step 1 --}}
                                <div class="timeline-step">
                                    <div class="timeline-rail">
                                        <div class="timeline-icon" style="background:#4978d1"><i class="bi bi-droplet-half"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="timeline-title">01. Raw materials & formulation</h6>
                                        <p class="timeline-desc">APIs and excipients recorded for formulation sourcing.</p>
                                        @forelse($rawMaterials as $material)
                                            <span class="data-chip">
                                                <i class="bi bi-check-circle-fill text-success me-1"></i>
                                                {{ $material->material_name }}
                                                <span class="text-muted">({{ $material->batch_number ?? 'Batch N/A' }})</span>
                                            </span>
                                        @empty
                                            <span class="data-chip">No raw-material records available</span>
                                        @endforelse
                                    </div>
                                </div>

                                {{-- Step 2 --}}
                                <div class="timeline-step">
                                    <div class="timeline-rail">
                                        <div class="timeline-icon" style="background:#15966b"><i
                                                class="bi bi-gear-wide-connected"></i></div>
                                    </div>
                                    <div>
                                        <h6 class="timeline-title">02. Batch serialization & packaging</h6>
                                        <p class="timeline-desc">
                                            Batch <code>{{ $foundBatch->batch_number }}</code> associated with GTIN
                                            <code>{{ $foundBatch->gtin ?? 'N/A' }}</code>.
                                        </p>
                                        <span class="data-chip">
                                            <i class="bi bi-calendar-check text-success me-1"></i>
                                            Manufacturing date: {{ $foundBatch->manufacturing_date ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Step 3 --}}
                                <div class="timeline-step">
                                    <div class="timeline-rail">
                                        <div class="timeline-icon" style="background:#2788bd"><i class="bi bi-truck"></i></div>
                                    </div>
                                    <div>
                                        <h6 class="timeline-title">03. Distribution & logistics</h6>
                                        <p class="timeline-desc">Recorded consignments associated with the searched batch.</p>
                                        @forelse($shipments as $shipment)
                                            <div class="shipment-item">
                                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                                    <span class="fw-bold small">Waybill:
                                                        <code>{{ $shipment->tracking_number }}</code></span>
                                                    <span class="badge bg-info-subtle text-info-emphasis">
                                                        {{ strtoupper(str_replace('_', ' ', $shipment->status ?? 'unknown')) }}
                                                    </span>
                                                </div>
                                                <div class="text-muted small">
                                                    From: {{ $shipment->origin_address ?? 'N/A' }}
                                                    <i class="bi bi-arrow-right mx-1"></i>
                                                    To: {{ $shipment->receiver_name ?? 'N/A' }}
                                                    ({{ $shipment->destination_address ?? 'N/A' }})
                                                </div>
                                            </div>
                                        @empty
                                            <p class="text-muted small mb-0">No shipment records found for this batch.</p>
                                        @endforelse
                                    </div>
                                </div>

                                {{-- Step 4 --}}
                                <div class="timeline-step">
                                    <div class="timeline-rail">
                                        <div class="timeline-icon" style="background:#087f70"><i class="bi bi-qr-code-scan"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="timeline-title">04. Point-of-sale & verification scans</h6>
                                        <p class="timeline-desc">Pharmacy and consumer scan activity associated with the product.
                                        </p>
                                        @forelse($verificationLogs as $log)
                                            @php
                                                $scanResult = strtolower($log->result ?? 'genuine');
                                                $scanIsRisky = in_array($scanResult, ['counterfeit', 'suspicious'], true);
                                            @endphp
                                            <div class="scan-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                                                <span class="small">
                                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                                    {{ $log->location_city ?? 'Authorized scan' }}
                                                    <span class="text-muted">(by {{ $log->scanned_by_type ?? 'unknown' }})</span>
                                                </span>
                                                <span class="status-pill {{ $scanIsRisky ? 'status-danger' : 'status-genuine' }}">
                                                    {{ strtoupper($scanResult) }}
                                                </span>
                                            </div>
                                        @empty
                                            <p class="text-muted small mb-0">No verification scans are recorded for this result.</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            @else
                <div class="not-found mb-4">
                    <div class="mb-3"><i class="bi bi-search display-4 text-muted"></i></div>
                    <h5 class="fw-bold">No matching batch found</h5>
                    <p class="text-muted small mb-0">
                        We couldn't find a record for <strong>{{ $searchQuery }}</strong>.
                        Check the batch number or GTIN and try again.
                    </p>
                </div>
            @endif
        @endif

        {{-- Recent batches registry --}}
        <section class="registry-card">
            <div class="card-heading d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="section-label mb-1">Quick access</div>
                    <h5 class="section-title">Recent serialized batches</h5>
                </div>
                <span class="badge rounded-pill px-3 py-2" style="background:#e8f7f4;color:#087f70">
                    <i class="bi bi-shield-check me-1"></i>Audit registry
                </span>
            </div>

            <div class="table-responsive">
                <table class="table registry-table align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Batch number</th>
                            <th>Medicine / product</th>
                            <th>GS1 GTIN</th>
                            <th>Quantity</th>
                            <th>Expiry date</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allBatches as $batch)
                            @php
                                $listStatus = strtolower($batch->status ?? 'unknown');
                                $listStatusClass = match ($listStatus) {
                                    'active' => 'status-active',
                                    'recalled' => 'status-recalled',
                                    default => 'status-other',
                                };
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <span class="batch-code">{{ $batch->batch_number }}</span>
                                </td>
                                <td class="fw-semibold text-dark">
                                    {{ $batch->product->product_name ?? 'N/A' }}
                                </td>
                                <td><code>{{ $batch->gtin ?? 'N/A' }}</code></td>
                                <td>{{ number_format($batch->quantity ?? 0) }}</td>
                                <td class="text-muted">{{ $batch->expiry_date ?? 'N/A' }}</td>
                                <td>
                                    <span class="status-pill {{ $listStatusClass }}">
                                        {{ strtoupper($listStatus) }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.traceability', ['search' => $batch->batch_number]) }}"
                                        class="btn btn-sm btn-light border rounded-3 fw-bold">
                                        <i class="bi bi-diagram-3 me-1"></i>Audit lineage
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                        <div class="fw-bold text-dark">No serialized batches found</div>
                                        <div class="small">Batch records will appear here when available.</div>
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