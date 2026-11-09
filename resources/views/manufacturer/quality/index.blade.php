@extends('layouts.manufacturer')

@section('title', 'Quality Control & Batch Release | SmartMedTrack')
@section('page-title', 'Quality Control (QC/QA) & Batch Release')
@section('page-subtitle', 'Laboratory Test Records, Certificate of Analysis (CoA), Formal Batch Release & Quality Quarantine Holds')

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

    {{-- KPI STAT CARDS --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Total QC Tests</span>
                    <span class="smt-kpi-icon teal"><i class="bi bi-shield-check"></i></span>
                </div>
                <div class="smt-kpi-value">{{ $stats['total_tests'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-eyedropper me-1"></i> Lab Executions
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Passed Tests</span>
                    <span class="smt-kpi-icon success"><i class="bi bi-check-circle"></i></span>
                </div>
                <div class="smt-kpi-value text-success">{{ $stats['passed_tests'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-patch-check me-1"></i> Met Spec
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Failed / OOS</span>
                    <span class="smt-kpi-icon danger"><i class="bi bi-exclamation-triangle"></i></span>
                </div>
                <div class="smt-kpi-value text-danger">{{ $stats['failed_tests'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-x-octagon me-1"></i> Out of Spec
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Released</span>
                    <span class="smt-kpi-icon success"><i class="bi bi-box-seam"></i></span>
                </div>
                <div class="smt-kpi-value text-success">{{ $stats['batches_released'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-truck me-1"></i> Authorized Market
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Pending Review</span>
                    <span class="smt-kpi-icon warning"><i class="bi bi-hourglass-split"></i></span>
                </div>
                <div class="smt-kpi-value text-warning">{{ $stats['batches_pending'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-clock me-1"></i> Awaiting QP Review
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Quality Hold</span>
                    <span class="smt-kpi-icon info"><i class="bi bi-shield-slash"></i></span>
                </div>
                <div class="smt-kpi-value" style="color: #8B5CF6;">{{ $stats['batches_on_hold'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-pause-circle me-1"></i> Quarantined
                </div>
            </div>
        </div>
    </div>

    {{-- QUICK ACTION COMMAND BAR --}}
    <div class="smt-card mb-4">
        <div class="smt-card-body p-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="smt-badge neutral p-2"><i class="bi bi-shield-shaded me-1" style="color: var(--smt-primary-teal);"></i> QA Command Center:</span>
                    <small class="text-muted">Execute analytical testing, approve formal release, or issue immediate quality quarantine holds.</small>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#quickReleaseModal">
                        <i class="bi bi-check-circle me-1"></i> Quality Release Batch
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#quickHoldModal">
                        <i class="bi bi-pause-circle me-1"></i> Place Batch on Hold
                    </button>
                    <a href="{{ route('manufacturer.quality.create') }}" class="btn btn-sm btn-teal">
                        <i class="bi bi-plus-lg me-1"></i> Record Quality Test
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER BAR --}}
    <div class="smt-card mb-4">
        <div class="smt-card-body p-3">
            <form method="GET" action="{{ route('manufacturer.quality.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control form-control-sm border-start-0" placeholder="Search Test #, Batch #, Lab, Analyst..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <select name="test_result" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Test Results</option>
                        <option value="passed" {{ request('test_result') == 'passed' ? 'selected' : '' }}>Passed (Conforms to Spec)</option>
                        <option value="failed" {{ request('test_result') == 'failed' ? 'selected' : '' }}>Failed / OOS (Out of Spec)</option>
                        <option value="pending_review" {{ request('test_result') == 'pending_review' ? 'selected' : '' }}>Pending Review</option>
                        <option value="inconclusive" {{ request('test_result') == 'inconclusive' ? 'selected' : '' }}>Inconclusive</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select name="batch_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Batches</option>
                        @foreach($batches as $b)
                            <option value="{{ $b->id }}" {{ request('batch_id') == $b->id ? 'selected' : '' }}>{{ $b->batch_number }} — {{ $b->product->product_name ?? '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2 justify-content-end">
                    @if(request()->anyFilled(['search', 'test_result', 'batch_id']))
                        <a href="{{ route('manufacturer.quality.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear Filters"><i class="bi bi-x-circle"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- QUALITY TESTS TABLE --}}
    <div class="smt-card">
        <div class="smt-card-body p-0">
            <div class="smt-table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Test Code</th>
                            <th>Target Batch</th>
                            <th>Test Type</th>
                            <th>Laboratory & Analyst</th>
                            <th>Tested Date</th>
                            <th>Result</th>
                            <th>CoA Document</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tests as $test)
                            <tr>
                                <td class="ps-4 py-3">
                                    <a href="{{ route('manufacturer.quality.show', $test->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-primary-teal);">
                                        {{ $test->test_code }}
                                    </a>
                                </td>
                                <td class="py-3">
                                    <span class="smt-badge neutral font-monospace">{{ $test->batch->batch_number ?? 'N/A' }}</span>
                                    <div class="text-muted small mt-0.5">{{ $test->batch->product->product_name ?? '' }}</div>
                                </td>
                                <td class="py-3">
                                    <span class="fw-semibold">{{ $test->test_type }}</span>
                                    @if($test->sample_size)
                                        <div class="text-muted" style="font-size: 11px;">Sample: {{ $test->sample_size }}</div>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <div>{{ $test->testing_laboratory ?? 'QC Laboratory' }}</div>
                                    <small class="text-muted">Analyst: {{ $test->analyst_name }}</small>
                                </td>
                                <td class="py-3">
                                    <div class="fw-medium">{{ $test->tested_at->format('d M, Y') }}</div>
                                    <small class="text-muted">{{ $test->tested_at->diffForHumans() }}</small>
                                </td>
                                <td class="py-3">
                                    @php
                                        $rBadge = match($test->test_result) {
                                            'passed'         => 'success',
                                            'failed'         => 'danger',
                                            'inconclusive'   => 'warning',
                                            'pending_review' => 'info',
                                            default          => 'neutral'
                                        };
                                    @endphp
                                    <span class="smt-badge {{ $rBadge }} text-capitalize px-2 py-1">
                                        {{ str_replace('_', ' ', $test->test_result) }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    @if($test->coa_file)
                                        <a href="{{ asset('storage/' . $test->coa_file) }}" target="_blank" class="btn btn-xs btn-outline-info p-1 px-2" style="font-size: 11px;">
                                            <i class="bi bi-file-earmark-pdf me-1"></i> View CoA
                                        </a>
                                    @else
                                        <span class="text-muted small">No File</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4 py-3">
                                    <a href="{{ route('manufacturer.quality.show', $test->id) }}" class="btn btn-sm btn-outline-teal">
                                        <i class="bi bi-eye me-1"></i> Dossier
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-shield-x fs-1 d-block mb-2 text-muted" style="opacity: 0.5;"></i>
                                    <h6 class="fw-bold mb-1">No Quality Test Records Found</h6>
                                    <p class="small mb-3">Record analytical chemistry, assay, dissolution, or sterility QC test results.</p>
                                    <a href="{{ route('manufacturer.quality.create') }}" class="btn btn-sm btn-teal">
                                        <i class="bi bi-plus-lg me-1"></i> Record Quality Test
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($tests->hasPages())
                <div class="p-3 border-top" style="border-color: var(--smt-border) !important;">
                    {{ $tests->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- QUICK QUALITY RELEASE MODAL --}}
    <div class="modal fade" id="quickReleaseModal" tabindex="-1" aria-labelledby="quickReleaseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <form id="releaseForm" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h6 class="modal-title fw-bold text-success" id="quickReleaseModalLabel"><i class="bi bi-check-circle-fill me-1"></i> Quality Release Authorization</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Select Target Batch to Release <span class="text-danger">*</span></label>
                            <select id="releaseBatchSelect" class="form-select" required>
                                <option value="">-- Choose Batch --</option>
                                @foreach($batches as $b)
                                    <option value="{{ $b->id }}" data-status="{{ $b->status }}">
                                        {{ $b->batch_number }} — {{ $b->product->product_name ?? '' }} (Current: {{ ucfirst($b->status) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Authorized QA Officer / QP Name <span class="text-danger">*</span></label>
                            <input type="text" name="qa_officer" class="form-control" placeholder="e.g. Dr. Eleanor Vance (Qualified Person)" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Release Certificate Notes & Sign-off Justification</label>
                            <textarea name="release_notes" class="form-control" rows="3" placeholder="Batch manufacturing records reviewed, analytical tests passed, conforms to pharmacopeia specifications."></textarea>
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

    {{-- QUICK QUALITY HOLD MODAL --}}
    <div class="modal fade" id="quickHoldModal" tabindex="-1" aria-labelledby="quickHoldModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--smt-card-bg); border: 1px solid var(--smt-card-border); color: var(--smt-text-dark);">
                <form id="holdForm" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h6 class="modal-title fw-bold text-warning" id="quickHoldModalLabel"><i class="bi bi-pause-circle-fill me-1"></i> Place Batch on Quality Hold</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Select Batch to Quarantine <span class="text-danger">*</span></label>
                            <select id="holdBatchSelect" class="form-select" required>
                                <option value="">-- Choose Batch --</option>
                                @foreach($batches as $b)
                                    @if($b->status !== 'quarantined')
                                        <option value="{{ $b->id }}">
                                            {{ $b->batch_number }} — {{ $b->product->product_name ?? '' }} ({{ number_format($b->quantity) }} {{ $b->unit_of_measurement }})
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Authorized QA Officer <span class="text-danger">*</span></label>
                            <input type="text" name="qa_officer" class="form-control" placeholder="e.g. Dr. Eleanor Vance" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Hold Justification / Deviation Reason <span class="text-danger">*</span></label>
                            <textarea name="hold_reason" class="form-control" rows="3" placeholder="e.g. Out of Specification (OOS) dissolution result observed during stability testing." required></textarea>
                            <small class="text-muted" style="font-size: 11px;">Blocks batch from downstream distributor shipments until cleared.</small>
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

    {{-- MODAL HANDLERS SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const releaseSelect = document.getElementById('releaseBatchSelect');
            const releaseForm = document.getElementById('releaseForm');
            if (releaseSelect && releaseForm) {
                releaseSelect.addEventListener('change', function () {
                    if (this.value) {
                        releaseForm.action = `/manufacturer/quality/batches/${this.value}/release`;
                    }
                });
            }

            const holdSelect = document.getElementById('holdBatchSelect');
            const holdForm = document.getElementById('holdForm');
            if (holdSelect && holdForm) {
                holdSelect.addEventListener('change', function () {
                    if (this.value) {
                        holdForm.action = `/manufacturer/quality/batches/${this.value}/hold`;
                    }
                });
            }
        });
    </script>

@endsection
