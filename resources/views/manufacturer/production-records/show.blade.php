@extends('layouts.manufacturer')

@section('title', 'BPR ' . $record->record_code . ' | SmartMedTrack')
@section('page-title', 'Batch Production Record: ' . $record->record_code)
@section('page-subtitle', 'GMP Batch Manufacturing Execution, Raw Material Genealogy & QA Sign-off')

@section('content')

    {{-- FLASH MESSAGES --}}
    @if (session('success_message'))
        <div class="alert alert-success border-0 rounded-3 d-flex align-items-center gap-2 mb-3 py-2">
            <i class="bi bi-check-circle-fill text-success"></i> {{ session('success_message') }}
        </div>
    @endif
    @if (session('error_message'))
        <div class="alert alert-danger border-0 rounded-3 d-flex align-items-center gap-2 mb-3 py-2">
            <i class="bi bi-exclamation-triangle-fill text-danger"></i> {{ session('error_message') }}
        </div>
    @endif

    {{-- HEADER CARD --}}
    <div class="smt-card mb-4">
        <div class="smt-card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                        <h4 class="fw-bold mb-0 font-monospace" style="color: var(--smt-text-dark);">{{ $record->record_code }}</h4>
                        @php
                            $qaBadge = match($record->quality_status) {
                                'passed'     => 'success',
                                'pending_qa' => 'warning',
                                'failed'     => 'danger',
                                'quarantine' => 'neutral',
                                default      => 'neutral'
                            };
                        @endphp
                        <span class="smt-badge {{ $qaBadge }} text-capitalize px-3 py-1">{{ str_replace('_', ' ', $record->quality_status) }}</span>
                        <span class="smt-badge neutral font-monospace px-2.5 py-1">
                            <i class="bi bi-boxes me-1"></i>Batch #{{ $record->batch_number }}
                        </span>
                    </div>
                    <p class="text-muted mb-0 small">
                        Medicine: <strong style="color: var(--smt-primary-teal);">{{ $record->product->product_name ?? 'N/A' }}</strong> 
                        ({{ $record->product->dosage_form ?? '' }} - {{ $record->product->strength ?? '' }})
                        @if($record->plan)
                            • From Plan: <a href="{{ route('manufacturer.production-plans.show', $record->plan->id) }}" class="text-decoration-none fw-semibold" style="color: var(--smt-primary-teal);">{{ $record->plan->plan_code }}</a>
                        @endif
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manufacturer.production-records.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> All Records
                    </a>

                    {{-- QA Status Change Modal Trigger --}}
                    <button type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#qaModal">
                        <i class="bi bi-shield-check me-1"></i> QA Inspection Sign-off
                    </button>

                    <button type="button" class="btn btn-sm btn-outline-info" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Print BPR
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- METRIC HIGHLIGHTS --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-3">
            <div class="smt-card h-100 p-3">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.04em;">Good Output Quantity</small>
                <div class="fs-4 fw-bold text-success mt-1">{{ number_format($record->quantity_produced) }} {{ $record->unit_of_measurement }}</div>
                <small class="text-success fw-medium">Ready for distribution</small>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="smt-card h-100 p-3">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.04em;">Scrap / Wastage</small>
                <div class="fs-4 fw-bold text-danger mt-1">{{ number_format($record->quantity_rejected) }} {{ $record->unit_of_measurement }}</div>
                <small class="text-danger fw-medium">Defective units discarded</small>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="smt-card h-100 p-3">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.04em;">Manufacturing Yield</small>
                <div class="fs-4 fw-bold mt-1" style="color: var(--smt-primary-teal);">{{ $record->yield_percentage }}%</div>
                <small class="text-muted">Efficiency ratio</small>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="smt-card h-100 p-3">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.04em;">Shelf Life / Expiry</small>
                <div class="fw-semibold mt-1" style="font-size: 0.95rem; color: var(--smt-text-dark);">
                    Exp: {{ $record->expiry_date->format('d M, Y') }}
                </div>
                <small class="text-muted">Mfg: {{ $record->manufacturing_date->format('d M, Y') }}</small>
            </div>
        </div>
    </div>

    {{-- SECTION 1: EXECUTION & OPERATIONAL AUDIT --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-6">
            <div class="smt-card h-100">
                <div class="smt-card-header">
                    <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);"><i class="bi bi-info-circle me-1" style="color: var(--smt-primary-teal);"></i> Manufacturing Execution Details</h6>
                </div>
                <div class="smt-card-body p-4">
                    <div class="row g-3 small">
                        <div class="col-6">
                            <span class="text-muted d-block">Production Line / Facility</span>
                            <strong>{{ $record->production_line ?? 'Standard Formulation Facility' }}</strong>
                        </div>
                        <div class="col-6">
                            <span class="text-muted d-block">Operator / Lead</span>
                            <strong>{{ $record->operator_name ?? 'Shop Floor Staff' }}</strong>
                        </div>
                        <div class="col-6">
                            <span class="text-muted d-block">Supervisor / QA Lead</span>
                            <strong>{{ $record->supervisor_name ?? 'Quality Control Officer' }}</strong>
                        </div>
                        <div class="col-6">
                            <span class="text-muted d-block">Record Date & Time</span>
                            <strong>{{ $record->created_at->format('d M Y, H:i') }}</strong>
                        </div>
                        @if($record->quality_notes)
                            <div class="col-12 mt-2">
                                <span class="text-muted d-block mb-1">QA Notes & Test Results:</span>
                                <div class="p-2.5 rounded-2" style="background: var(--smt-table-head); border: 1px solid var(--smt-border);">
                                    {{ $record->quality_notes }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="smt-card h-100">
                <div class="smt-card-header">
                    <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);"><i class="bi bi-shield-check me-1" style="color: var(--smt-primary-teal);"></i> National Traceability & Ledger Sync</h6>
                </div>
                <div class="smt-card-body p-4">
                    @if($record->productBatch)
                        <div class="d-flex align-items-center gap-3 mb-3 p-3 rounded-3" style="background: rgba(13, 148, 136, 0.08); border: 1px solid rgba(13, 148, 136, 0.2);">
                            <i class="bi bi-qr-code fs-1" style="color: var(--smt-primary-teal);"></i>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--smt-primary-teal);">Synchronized on National Ledger</h6>
                                <small class="text-muted">Batch is registered and traceable by downstream distributors and pharmacies.</small>
                            </div>
                        </div>
                        <div class="row g-2 small">
                            <div class="col-6">
                                <span class="text-muted d-block">GTIN Number</span>
                                <code style="color: var(--smt-primary-teal);">{{ $record->productBatch->gtin }}</code>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Ledger Status</span>
                                <span class="smt-badge success text-capitalize">{{ $record->productBatch->status }}</span>
                            </div>
                            <div class="col-12 mt-2">
                                <span class="text-muted d-block">QR Code Security Token</span>
                                <small class="text-muted font-monospace text-truncate d-block p-1.5 rounded-2" style="background: var(--smt-table-head); border: 1px solid var(--smt-border);">{{ $record->productBatch->qr_code_secret }}</small>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning mb-0 small">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> No National Ledger Batch is directly linked.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 2: RAW MATERIALS CONSUMPTION GENEALOGY --}}
    <div class="smt-card mb-5">
        <div class="smt-card-header">
            <div class="d-flex align-items-center gap-2">
                <div class="p-2 rounded-3" style="background: rgba(56, 189, 248, 0.12); color: #38BDF8;">
                    <i class="bi bi-layers-half fs-5"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Consumed Raw Materials & Lot Traceability (Genealogy)</h6>
                    <small class="text-muted">Direct material lots deducted from inventory and incorporated into this batch</small>
                </div>
            </div>
        </div>
        <div class="smt-card-body p-0">
            <div class="smt-table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Raw Material</th>
                            <th>Supplier & Origin</th>
                            <th>Consumed Lot #</th>
                            <th>Quantity Deducted</th>
                            <th>Category</th>
                            <th class="text-end pe-4">Lot Verification</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($record->items as $item)
                            @php $mat = $item->rawMaterial; @endphp
                            <tr>
                                <td class="ps-4 py-3">
                                    @if($mat)
                                        <a href="{{ route('manufacturer.rawmaterials.show', $mat->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-primary-teal);">
                                            {{ $mat->material_name }}
                                        </a>
                                        <small class="d-block text-muted font-monospace">{{ $mat->material_code ?? '' }}</small>
                                    @else
                                        <span class="text-muted">Material #{{ $item->raw_material_id }}</span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <div>{{ $mat->supplier_name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $mat->country_of_origin ?? '' }}</small>
                                </td>
                                <td class="py-3">
                                    <span class="smt-badge neutral font-monospace">{{ $item->lot_number ?? ($mat->lot_number ?? 'N/A') }}</span>
                                </td>
                                <td class="py-3">
                                    <span class="fw-bold text-success">{{ number_format($item->quantity_consumed, 3) }}</span> {{ $item->unit }}
                                </td>
                                <td class="py-3">
                                    <span class="smt-badge neutral">{{ $mat->category ?? 'Excipient/API' }}</span>
                                </td>
                                <td class="text-end pe-4 py-3">
                                    @if($mat)
                                        <a href="{{ route('manufacturer.rawmaterials.show', $mat->id) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-box-arrow-up-right me-1"></i> Inspect Lot
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No raw material consumption recorded for this run.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- QA STATUS MODAL --}}
    <div class="modal fade" id="qaModal" tabindex="-1" aria-labelledby="qaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <form action="{{ route('manufacturer.production-records.update-quality', $record->id) }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h6 class="modal-title fw-bold" id="qaModalLabel" style="color: var(--smt-text-dark);"><i class="bi bi-shield-check text-teal me-1"></i> QA Inspection Sign-Off</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Quality Inspection Status <span class="text-danger">*</span></label>
                            <select name="quality_status" class="form-select" required>
                                <option value="passed" {{ $record->quality_status == 'passed' ? 'selected' : '' }}>Passed (Approved & Active for Distribution)</option>
                                <option value="pending_qa" {{ $record->quality_status == 'pending_qa' ? 'selected' : '' }}>Pending QA Testing</option>
                                <option value="quarantine" {{ $record->quality_status == 'quarantine' ? 'selected' : '' }}>Quarantine (Hold Stock)</option>
                                <option value="failed" {{ $record->quality_status == 'failed' ? 'selected' : '' }}>Failed / Rejected (Mark for Recall)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">QA Inspector Observations & Notes</label>
                            <textarea name="quality_notes" class="form-control" rows="3" placeholder="Certificate of Analysis (CoA) verification, assay results, moisture testing sign-off...">{{ $record->quality_notes }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-teal">Save QA Sign-Off</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
