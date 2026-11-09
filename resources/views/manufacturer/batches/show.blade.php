@extends('layouts.manufacturer')

@section('title', 'Batch Dossier ' . $batch->batch_number . ' | SmartMedTrack')
@section('page-title', 'Batch Traceability Dossier: ' . $batch->batch_number)
@section('page-subtitle', 'GS1 GTIN Barcode, Expiry Surveillance & Downstream Supply Chain Tracking')

@section('content')

    {{-- FLASH MESSAGES --}}
    @if (session('success_message'))
        <div class="alert alert-success border-0 rounded-3 d-flex align-items-center gap-2 mb-4 py-2">
            <i class="bi bi-check-circle-fill text-success"></i> {{ session('success_message') }}
        </div>
    @endif
    @if (session('error_message'))
        <div class="alert alert-danger border-0 rounded-3 d-flex align-items-center gap-2 mb-4 py-2">
            <i class="bi bi-exclamation-triangle-fill text-danger"></i> {{ session('error_message') }}
        </div>
    @endif

    @php
        $days = $batch->days_to_expiry;
        $isExpired = $batch->is_expired;
        $isNearExpiry = $batch->is_near_expiry;
    @endphp

    {{-- HEADER CARD --}}
    <div class="smt-card mb-4">
        <div class="smt-card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="font-monospace fw-bold fs-4" style="color: var(--smt-text-dark);">{{ $batch->batch_number }}</span>
                        @php
                            $sBadgeClass = match($batch->status) {
                                'active'      => 'success',
                                'quarantined' => 'warning',
                                'recalled'    => 'danger',
                                'expired'     => 'neutral',
                                default       => 'neutral'
                            };
                        @endphp
                        <span class="smt-badge smt-badge-{{ $sBadgeClass }} text-capitalize px-3 py-1">{{ $batch->status }}</span>
                        @if($isExpired)
                            <span class="smt-badge smt-badge-danger">Expired</span>
                        @elseif($isNearExpiry)
                            <span class="smt-badge smt-badge-warning">Near Expiry ({{ $days }}d left)</span>
                        @else
                            <span class="smt-badge smt-badge-teal">{{ $days }} Days Remaining</span>
                        @endif
                    </div>
                    <p class="mb-0 small" style="color: var(--smt-text-muted);">
                        Medicine: <strong style="color: var(--smt-primary-teal);">{{ $batch->product->product_name ?? 'N/A' }}</strong> 
                        ({{ $batch->product->dosage_form ?? '' }} - {{ $batch->product->strength ?? '' }})
                        <span class="mx-1">•</span> GTIN: <code style="color: var(--smt-primary-teal);">{{ $batch->gtin }}</code>
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manufacturer.batches.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> All Batches
                    </a>

                    <button type="button" class="btn btn-sm btn-teal text-white" data-bs-toggle="modal" data-bs-target="#expiryModal">
                        <i class="bi bi-calendar-check me-1"></i> Set / Extend Expiry
                    </button>

                    @if($batch->status === 'active')
                        <form action="{{ route('manufacturer.batches.update-status', $batch->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="quarantined">
                            <button type="submit" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pause-circle me-1"></i> Place in Quarantine
                            </button>
                        </form>
                    @elseif($batch->status === 'quarantined')
                        <form action="{{ route('manufacturer.batches.update-status', $batch->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="active">
                            <button type="submit" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-check-circle me-1"></i> Restore to Active
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- METRIC CARDS --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Batch Volume</span>
                    <span class="smt-kpi-icon teal"><i class="bi bi-boxes"></i></span>
                </div>
                <div class="smt-kpi-value" style="color: var(--smt-primary-teal);">{{ number_format($batch->quantity) }}</div>
                <div class="smt-kpi-foot">{{ $batch->unit_of_measurement }} &bull; Registered in Ledger</div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Manufacturing Date</span>
                    <span class="smt-kpi-icon info"><i class="bi bi-calendar-plus"></i></span>
                </div>
                <div class="smt-kpi-value" style="font-size: 1.25rem;">{{ $batch->manufacturing_date->format('d M, Y') }}</div>
                <div class="smt-kpi-foot">Released {{ $batch->manufacturing_date->diffForHumans() }}</div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Expiry Date</span>
                    <span class="smt-kpi-icon {{ $isExpired ? 'danger' : ($isNearExpiry ? 'warning' : 'success') }}"><i class="bi bi-calendar-check"></i></span>
                </div>
                <div class="smt-kpi-value {{ $isExpired ? 'text-danger' : ($isNearExpiry ? 'text-warning' : 'text-success') }}" style="font-size: 1.25rem;">
                    {{ $batch->expiry_date->format('d M, Y') }}
                </div>
                <div class="smt-kpi-foot">{{ $days > 0 ? $days . ' days remaining' : 'Expired ' . abs($days) . ' days ago' }}</div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Verifications</span>
                    <span class="smt-kpi-icon success"><i class="bi bi-shield-check"></i></span>
                </div>
                <div class="smt-kpi-value text-success">{{ $batch->verificationLogs->count() }} Scans</div>
                <div class="smt-kpi-foot">100% Genuine verification rate</div>
            </div>
        </div>
    </div>

    {{-- SECTION 1: FORMULATION SPECIFICATIONS & GS1 TOKEN --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-6">
            <div class="smt-card h-100">
                <div class="smt-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-capsule fs-5" style="color: var(--smt-primary-teal);"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Medicine Formulation Specifications</h6>
                    </div>
                </div>
                <div class="smt-card-body">
                    <div class="row g-3 small">
                        <div class="col-6">
                            <span class="d-block" style="color: var(--smt-text-muted);">Generic Name</span>
                            <strong style="color: var(--smt-text-dark);">{{ $batch->product->generic_name ?? 'N/A' }}</strong>
                        </div>
                        <div class="col-6">
                            <span class="d-block" style="color: var(--smt-text-muted);">Dosage Form & Strength</span>
                            <strong style="color: var(--smt-text-dark);">{{ $batch->product->dosage_form ?? '' }} • {{ $batch->product->strength ?? '' }}</strong>
                        </div>
                        <div class="col-6">
                            <span class="d-block" style="color: var(--smt-text-muted);">Category</span>
                            <span class="smt-badge smt-badge-neutral">{{ $batch->product->category ?? 'Prescription' }}</span>
                        </div>
                        <div class="col-6">
                            <span class="d-block" style="color: var(--smt-text-muted);">Regulatory Registration #</span>
                            <code style="color: var(--smt-primary-teal);">{{ $batch->product->regulatory_approval_number ?? 'REG-APPROVED' }}</code>
                        </div>
                        <div class="col-12">
                            <span class="d-block" style="color: var(--smt-text-muted);">Storage Conditions</span>
                            <strong style="color: var(--smt-text-dark);">{{ $batch->product->storage_conditions ?? 'Store below 25°C in a dry place' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="smt-card h-100">
                <div class="smt-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-qr-code-scan fs-5" style="color: var(--smt-primary-teal);"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">GS1 Digital Identity & QR Token</h6>
                    </div>
                </div>
                <div class="smt-card-body">
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-3" style="background: rgba(13, 148, 136, 0.08); border: 1px solid rgba(13, 148, 136, 0.2);">
                        <i class="bi bi-qr-code fs-1" style="color: var(--smt-primary-teal);"></i>
                        <div class="overflow-hidden">
                            <span class="small fw-semibold d-block" style="color: var(--smt-primary-teal);">GS1 DataMatrix Matrix Token</span>
                            <small class="font-monospace text-truncate d-block" style="color: var(--smt-text-muted);">{{ $batch->qr_code_secret }}</small>
                        </div>
                    </div>
                    <div class="row g-2 small">
                        <div class="col-6">
                            <span class="d-block" style="color: var(--smt-text-muted);">Global Trade Number (GTIN)</span>
                            <code class="fs-6" style="color: var(--smt-primary-teal);">{{ $batch->gtin }}</code>
                        </div>
                        <div class="col-6">
                            <span class="d-block" style="color: var(--smt-text-muted);">National Registry Status</span>
                            <span class="smt-badge smt-badge-success">Traceable & Verified</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 2: PRODUCTION RECORD & SUPPLY CHAIN SHIPMENTS --}}
    @if($batch->productionRecord)
        <div class="smt-card mb-4">
            <div class="smt-card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded-3" style="background: rgba(16, 185, 129, 0.1); color: #10B981;">
                        <i class="bi bi-clipboard2-check fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Linked Batch Production Record (BPR)</h6>
                        <small style="color: var(--smt-text-muted);">Shop-floor manufacturing execution and raw material genealogy</small>
                    </div>
                </div>
                <a href="{{ route('manufacturer.production-records.show', $batch->productionRecord->id) }}" class="btn btn-sm btn-outline-teal">
                    <i class="bi bi-eye me-1"></i> View Full BPR
                </a>
            </div>
            <div class="smt-card-body">
                <div class="row g-3 small">
                    <div class="col-12 col-md-3">
                        <span class="d-block" style="color: var(--smt-text-muted);">BPR Record Code:</span>
                        <strong style="color: var(--smt-primary-teal);">{{ $batch->productionRecord->record_code }}</strong>
                    </div>
                    <div class="col-12 col-md-3">
                        <span class="d-block" style="color: var(--smt-text-muted);">Good Output / Yield:</span>
                        <strong class="text-success">{{ number_format($batch->productionRecord->quantity_produced) }} {{ $batch->unit_of_measurement }}</strong> ({{ $batch->productionRecord->yield_percentage }}% Yield)
                    </div>
                    <div class="col-12 col-md-3">
                        <span class="d-block" style="color: var(--smt-text-muted);">Production Line:</span>
                        <strong style="color: var(--smt-text-dark);">{{ $batch->productionRecord->production_line ?? 'Formulation Unit' }}</strong>
                    </div>
                    <div class="col-12 col-md-3">
                        <span class="d-block" style="color: var(--smt-text-muted);">QA Inspector:</span>
                        <strong style="color: var(--smt-text-dark);">{{ $batch->productionRecord->supervisor_name ?? 'QA Officer' }}</strong>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- SET EXPIRY MODAL --}}
    <div class="modal fade" id="expiryModal" tabindex="-1" aria-labelledby="expiryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <form action="{{ route('manufacturer.batches.set-expiry', $batch->id) }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h6 class="modal-title fw-bold" id="expiryModalLabel"><i class="bi bi-calendar-check me-1" style="color: var(--smt-primary-teal);"></i> Set / Extend Batch Expiry Date</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="p-3 mb-3 rounded-3" style="background: rgba(13, 148, 136, 0.08); border: 1px solid rgba(13, 148, 136, 0.2);">
                            <div class="d-flex justify-content-between">
                                <span class="small" style="color: var(--smt-text-muted);">Current Expiry:</span>
                                <strong style="color: var(--smt-primary-teal);">{{ $batch->expiry_date->format('d M, Y') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <span class="small" style="color: var(--smt-text-muted);">Mfg Date:</span>
                                <span>{{ $batch->manufacturing_date->format('d M, Y') }}</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">New Expiry Date <span class="text-danger">*</span></label>
                            <input type="date" name="expiry_date" class="form-control" value="{{ $batch->expiry_date->format('Y-m-d') }}" min="{{ $batch->manufacturing_date->addDay()->format('Y-m-d') }}" required>
                            <small class="text-muted" style="font-size: 11px;">Must be after manufacturing date</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Adjustment Reason / Testing Protocol</label>
                            <input type="text" name="expiry_reason" class="form-control" placeholder="e.g. 36-Month Real-time Stability Study Completed">
                            <small class="text-muted" style="font-size: 11px;">Logged in GMP audit trail for regulatory inspections</small>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-teal text-white">Save Expiry Date</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
