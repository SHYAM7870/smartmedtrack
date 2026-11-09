@extends('layouts.manufacturer')

@section('title', 'CoA Report ' . $test->test_code . ' | SmartMedTrack')
@section('page-title', 'Certificate of Analysis (CoA): ' . $test->test_code)
@section('page-subtitle', 'Laboratory Quality Control Dossier & Pharmacopeial Release Evaluation')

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
                        <h4 class="fw-bold mb-0 font-monospace" style="color: var(--smt-text-dark);">{{ $test->test_code }}</h4>
                        @php
                            $rBadge = match($test->test_result) {
                                'passed'         => 'success',
                                'failed'         => 'danger',
                                'inconclusive'   => 'warning',
                                'pending_review' => 'info',
                                default          => 'neutral'
                            };
                        @endphp
                        <span class="smt-badge {{ $rBadge }} text-capitalize px-3 py-1">{{ str_replace('_', ' ', $test->test_result) }}</span>
                        <span class="smt-badge neutral font-monospace px-2.5 py-1">{{ $test->test_type }}</span>
                    </div>
                    <p class="text-muted mb-0 small">
                        Batch: <a href="{{ route('manufacturer.batches.show', $test->batch->id) }}" class="fw-bold text-decoration-none font-monospace" style="color: var(--smt-primary-teal);">{{ $test->batch->batch_number }}</a> 
                        • Medicine: <strong style="color: var(--smt-text-dark);">{{ $test->batch->product->product_name ?? 'N/A' }}</strong> ({{ $test->batch->product->dosage_form ?? '' }} - {{ $test->batch->product->strength ?? '' }})
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manufacturer.quality.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> All QC Tests
                    </a>

                    @if($test->batch->status !== 'quarantined')
                        <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#holdModal">
                            <i class="bi bi-pause-circle me-1"></i> Place Batch on Hold
                        </button>
                    @else
                        <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#liftHoldModal">
                            <i class="bi bi-check-circle me-1"></i> Lift Quality Hold
                        </button>
                    @endif

                    @if(!$test->batch->released_at)
                        <button type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#releaseModal">
                            <i class="bi bi-shield-check me-1"></i> Authorize Batch Release
                        </button>
                    @else
                        <span class="smt-badge success py-2 px-3"><i class="bi bi-check2-all me-1"></i> Batch Released</span>
                    @endif

                    <button type="button" class="btn btn-sm btn-outline-info" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Print CoA
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 1: LAB & SAMPLE METRICS --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-6">
            <div class="smt-card h-100">
                <div class="smt-card-header">
                    <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);"><i class="bi bi-building-check me-1" style="color: var(--smt-primary-teal);"></i> Laboratory & Protocol Details</h6>
                </div>
                <div class="smt-card-body p-4">
                    <div class="row g-3 small">
                        <div class="col-6">
                            <span class="text-muted d-block">Testing Laboratory</span>
                            <strong>{{ $test->testing_laboratory ?? 'In-House QC Lab' }}</strong>
                        </div>
                        <div class="col-6">
                            <span class="text-muted d-block">Tested Date</span>
                            <strong>{{ $test->tested_at->format('d M, Y') }}</strong>
                        </div>
                        <div class="col-6">
                            <span class="text-muted d-block">Analyst / Chemist</span>
                            <strong>{{ $test->analyst_name }}</strong>
                        </div>
                        <div class="col-6">
                            <span class="text-muted d-block">QA Reviewer / QP</span>
                            <strong>{{ $test->reviewer_name ?? 'Senior QA Specialist' }}</strong>
                        </div>
                        <div class="col-6">
                            <span class="text-muted d-block">Sample Quantity</span>
                            <strong>{{ $test->sample_size ?? '20 Units' }}</strong>
                        </div>
                        <div class="col-6">
                            <span class="text-muted d-block">Certificate File (CoA)</span>
                            @if($test->coa_file)
                                <a href="{{ asset('storage/' . $test->coa_file) }}" target="_blank" class="fw-bold text-decoration-none" style="color: var(--smt-primary-teal);">
                                    <i class="bi bi-download me-1"></i> Download Attachment
                                </a>
                            @else
                                <span class="text-muted">Digital Record Only</span>
                            @endif
                        </div>
                        @if($test->remarks)
                            <div class="col-12 mt-2">
                                <span class="text-muted d-block mb-1">Observations:</span>
                                <div class="p-2.5 rounded-2" style="background: var(--smt-table-head); border: 1px solid var(--smt-border);">
                                    {{ $test->remarks }}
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
                    <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);"><i class="bi bi-shield-check me-1" style="color: var(--smt-primary-teal);"></i> National Batch Status & Regulatory Release</h6>
                </div>
                <div class="smt-card-body p-4">
                    <div class="p-3 rounded-3 mb-3" style="background: rgba(13, 148, 136, 0.08); border: 1px solid rgba(13, 148, 136, 0.2);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small text-muted">Current Ledger State:</span>
                            <span class="smt-badge {{ $test->batch->status === 'active' ? 'success' : 'warning' }} text-capitalize">
                                {{ $test->batch->status }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2.5">
                            <span class="small text-muted">Market Release:</span>
                            @if($test->batch->released_at)
                                <strong class="text-success"><i class="bi bi-check-circle-fill me-1"></i> Released on {{ $test->batch->released_at->format('d M, Y H:i') }}</strong>
                            @else
                                <span class="text-warning fw-semibold"><i class="bi bi-hourglass-split me-1"></i> Pending Final QA Sign-off</span>
                            @endif
                        </div>
                    </div>

                    @if($test->batch->hold_reason)
                        <div class="alert alert-warning small mb-0">
                            <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Quality Hold Active:</strong>
                            <p class="mb-0 mt-1">{{ $test->batch->hold_reason }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 2: PARAMETER SPECIFICATION MATRIX --}}
    <div class="smt-card mb-5">
        <div class="smt-card-header">
            <div class="d-flex align-items-center gap-2">
                <div class="p-2 rounded-3" style="background: rgba(56, 189, 248, 0.12); color: #38BDF8;">
                    <i class="bi bi-list-check fs-5"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Tested Analytical Parameters & Pharmacopeial Limits</h6>
                    <small class="text-muted">Itemized chemical and physical assay measurements vs release specifications</small>
                </div>
            </div>
        </div>
        <div class="smt-card-body p-0">
            <div class="smt-table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Parameter Tested</th>
                            <th>Standard / Specification</th>
                            <th>Measured Lab Result</th>
                            <th class="text-end pe-4">Evaluation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($test->parameters) && is_array($test->parameters))
                            @foreach($test->parameters as $param)
                                <tr>
                                    <td class="ps-4 py-3 fw-semibold">
                                        {{ $param['name'] ?? 'N/A' }}
                                    </td>
                                    <td class="py-3 text-muted">
                                        {{ $param['spec'] ?? '-' }}
                                    </td>
                                    <td class="py-3">
                                        <strong class="font-monospace" style="color: var(--smt-primary-teal);">{{ $param['val'] ?? '-' }}</strong>
                                    </td>
                                    <td class="text-end pe-4 py-3">
                                        @if(($param['status'] ?? '') === 'pass')
                                            <span class="smt-badge success"><i class="bi bi-check2 me-1"></i> Conforms</span>
                                        @elseif(($param['status'] ?? '') === 'fail')
                                            <span class="smt-badge danger"><i class="bi bi-x-circle me-1"></i> Out of Spec</span>
                                        @else
                                            <span class="smt-badge neutral">Information</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Overall test result: <strong style="color: var(--smt-primary-teal);">{{ ucfirst($test->test_result) }}</strong>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- QUALITY RELEASE MODAL --}}
    <div class="modal fade" id="releaseModal" tabindex="-1" aria-labelledby="releaseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <form action="{{ route('manufacturer.quality.release', $test->batch->id) }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h6 class="modal-title fw-bold text-success" id="releaseModalLabel"><i class="bi bi-check-circle-fill me-1"></i> Authorize Batch Release</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="p-2.5 mb-3 rounded-3" style="background: rgba(13, 148, 136, 0.08); border: 1px solid rgba(13, 148, 136, 0.2);">
                            <small class="text-muted d-block">Batch to Release:</small>
                            <strong class="font-monospace" style="color: var(--smt-primary-teal);">{{ $test->batch->batch_number }}</strong> ({{ $test->batch->product->product_name ?? '' }})
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Qualified Person / QA Lead <span class="text-danger">*</span></label>
                            <input type="text" name="qa_officer" class="form-control" placeholder="e.g. Dr. Eleanor Vance" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Release Certificate Remarks</label>
                            <textarea name="release_notes" class="form-control" rows="3" placeholder="CoA reviewed and signed. All specifications satisfied. Released for commercial distribution."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-success">Authorize Quality Release</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- QUALITY HOLD MODAL --}}
    <div class="modal fade" id="holdModal" tabindex="-1" aria-labelledby="holdModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <form action="{{ route('manufacturer.quality.hold', $test->batch->id) }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h6 class="modal-title fw-bold text-warning" id="holdModalLabel"><i class="bi bi-pause-circle-fill me-1"></i> Place Batch on Quality Hold</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Authorized QA Officer <span class="text-danger">*</span></label>
                            <input type="text" name="qa_officer" class="form-control" placeholder="e.g. Dr. Eleanor Vance" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Quarantine Justification Reason <span class="text-danger">*</span></label>
                            <textarea name="hold_reason" class="form-control" rows="3" placeholder="e.g. Out of Specification (OOS) parameter observed in QC test #{{ $test->test_code }}." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-warning">Issue Quality Hold</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- LIFT HOLD MODAL --}}
    <div class="modal fade" id="liftHoldModal" tabindex="-1" aria-labelledby="liftHoldModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <form action="{{ route('manufacturer.quality.lift-hold', $test->batch->id) }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h6 class="modal-title fw-bold text-success" id="liftHoldModalLabel"><i class="bi bi-check-circle-fill me-1"></i> Lift Quality Quarantine Hold</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Clearing QA Officer <span class="text-danger">*</span></label>
                            <input type="text" name="qa_officer" class="form-control" placeholder="e.g. Dr. Eleanor Vance" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Clearance Justification / Re-test Notes <span class="text-danger">*</span></label>
                            <textarea name="clearance_notes" class="form-control" rows="3" placeholder="Re-test confirmed compliant parameters. Root cause analysis closed." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-success">Clear & Lift Hold</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
