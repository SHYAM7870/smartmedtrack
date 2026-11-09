@extends('layouts.manufacturer')

@section('title', 'Initiate Batch Recall | SmartMedTrack')
@section('page-title', 'Initiate Emergency Batch Recall')
@section('page-subtitle', 'Broadcast Mandatory Safety Recall Notices, Halt Circulation & Activate Reverse Supply Chain Recovery')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('manufacturer.recalls.index') }}" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 rounded-pill px-3">
            <i class="bi bi-arrow-left"></i> Back to Recalls Registry
        </a>
    </div>

    @if(session('error_message'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 border-0 shadow-sm rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
            <div>{{ session('error_message') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> Please correct the following errors:</div>
            <ul class="mb-0 ps-3 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('manufacturer.recalls.store') }}" method="POST" id="createRecallForm">
        @csrf

        <div class="row g-4">
            <!-- Left Column: Recall Parameters -->
            <div class="col-lg-8">
                <!-- Batch & Classification Card -->
                <div class="smt-card mb-4">
                    <div class="smt-card-header d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-danger" style="width: 28px; height: 28px; background: rgba(197, 55, 55, 0.1);">
                                <i class="bi bi-boxes"></i>
                            </span>
                            <span class="smt-card-title">1. Affected Batch Identification & Severity</span>
                        </div>
                        <span class="smt-badge smt-badge-danger">Mandatory Step</span>
                    </div>
                    <div class="smt-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-700 text-dark">Recall Incident Reference <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text font-monospace" style="background: var(--smt-page-bg, #F4F7FB); border-color: var(--smt-card-border); color: var(--smt-text-muted);"><i class="bi bi-hash"></i></span>
                                    <input type="text" name="recall_number" id="recall_number" class="form-control font-monospace fw-700" style="background: var(--smt-page-bg, #F4F7FB); border-color: var(--smt-card-border); color: var(--smt-text-dark);" value="{{ old('recall_number', $defaultRecallNumber) }}" required>
                                </div>
                                <div class="form-text small" style="color: var(--smt-text-muted);">Unique regulatory incident tracking code</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-700 text-dark">Target Batch to Recall <span class="text-danger">*</span></label>
                                <select name="product_batch_id" id="batch_select" class="form-select @error('product_batch_id') is-invalid @enderror" style="border-color: var(--smt-card-border); background-color: var(--smt-card-bg); color: var(--smt-text-dark);" required onchange="handleBatchSelection()">
                                    <option value="">-- Choose batch to recall --</option>
                                    @foreach($batches as $b)
                                        <option value="{{ $b->id }}"
                                            data-product="{{ $b->product->product_name ?? 'Medicine' }}"
                                            data-qty="{{ $b->quantity }}"
                                            data-expiry="{{ $b->expiry_date ? $b->expiry_date->format('d M, Y') : 'N/A' }}"
                                            data-status="{{ ucfirst($b->status) }}"
                                            {{ old('product_batch_id') == $b->id ? 'selected' : '' }}>
                                            {{ $b->batch_number }} - {{ $b->product->product_name ?? 'Product' }} (Produced: {{ number_format($b->quantity) }} units)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12" id="batch_summary_box" style="display: none;">
                                <div class="p-3 rounded-3 d-flex flex-wrap justify-content-between align-items-center gap-3" style="background: rgba(197, 55, 55, 0.08); border: 1px solid rgba(197, 55, 55, 0.25); color: #C53737;">
                                    <div>
                                        <div class="small fw-600 opacity-75">Target Medicine</div>
                                        <div class="fw-800 fs-6" id="summary_prod_name">-</div>
                                    </div>
                                    <div>
                                        <div class="small fw-600 opacity-75">Batch Expiry</div>
                                        <div class="fw-800 fs-6" id="summary_expiry">-</div>
                                    </div>
                                    <div>
                                        <div class="small fw-600 opacity-75">Total Manufactured Units</div>
                                        <div class="fw-800 fs-5" id="summary_total_qty">0</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-700 text-dark">Recall Classification (FDA / GMP) <span class="text-danger">*</span></label>
                                <select name="recall_class" class="form-select fw-700 @error('recall_class') is-invalid @enderror" style="border-color: var(--smt-card-border); background-color: var(--smt-card-bg); color: var(--smt-text-dark);" required>
                                    <option value="class_1" {{ old('recall_class') === 'class_1' ? 'selected' : '' }}>Class I - Critical (High probability of adverse health consequences)</option>
                                    <option value="class_2" {{ old('recall_class', 'class_2') === 'class_2' ? 'selected' : '' }}>Class II - Moderate (Temporary or reversible health consequences)</option>
                                    <option value="class_3" {{ old('recall_class') === 'class_3' ? 'selected' : '' }}>Class III - Minor (Not likely to cause adverse health consequences)</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-700 text-dark">Root Cause Category <span class="text-danger">*</span></label>
                                <select name="recall_reason_category" class="form-select @error('recall_reason_category') is-invalid @enderror" style="border-color: var(--smt-card-border); background-color: var(--smt-card-bg); color: var(--smt-text-dark);" required>
                                    <option value="quality_defect" {{ old('recall_reason_category') === 'quality_defect' ? 'selected' : '' }}>Quality / Dissolution Defect</option>
                                    <option value="contamination" {{ old('recall_reason_category') === 'contamination' ? 'selected' : '' }}>Contamination / Foreign Particulates</option>
                                    <option value="labeling_error" {{ old('recall_reason_category') === 'labeling_error' ? 'selected' : '' }}>Packaging / Labeling / Strength Misprint</option>
                                    <option value="cold_chain_failure" {{ old('recall_reason_category') === 'cold_chain_failure' ? 'selected' : '' }}>Cold-Chain Thermal Excursion Breach</option>
                                    <option value="counterfeit_suspected" {{ old('recall_reason_category') === 'counterfeit_suspected' ? 'selected' : '' }}>Suspected Counterfeit Infiltration</option>
                                    <option value="regulatory_mandate" {{ old('recall_reason_category') === 'regulatory_mandate' ? 'selected' : '' }}>Regulatory Authority Directive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recall Justification & Action Notice -->
                <div class="smt-card">
                    <div class="smt-card-header d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-danger" style="width: 28px; height: 28px; background: rgba(197, 55, 55, 0.1);">
                                <i class="bi bi-file-earmark-medical"></i>
                            </span>
                            <span class="smt-card-title">2. Recall Justification & Distributor Directives</span>
                        </div>
                    </div>
                    <div class="smt-card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-700 text-dark">Recall Incident Title / Subject <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control fw-600" style="border-color: var(--smt-card-border); background-color: var(--smt-card-bg); color: var(--smt-text-dark);" placeholder="e.g. Voluntary Recall of Amoxicillin 500mg (Batch BAT-2026-X81) Due to Dissolution Out-of-Spec" value="{{ old('title') }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-700 text-dark">Detailed Root Cause & Defect Description <span class="text-danger">*</span></label>
                                <textarea name="reason_description" rows="4" class="form-control" style="border-color: var(--smt-card-border); background-color: var(--smt-card-bg); color: var(--smt-text-dark);" placeholder="Describe the laboratory findings, deviation triggers, or adverse event reports that prompted this recall order..." required>{{ old('reason_description') }}</textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-700 text-dark">Mandatory Actions Required for Distributors & Pharmacies</label>
                                <textarea name="action_required" rows="3" class="form-control" style="border-color: var(--smt-card-border); background-color: var(--smt-card-bg); color: var(--smt-text-dark);" placeholder="Instructions on quarantining inventory, return logistics pickup schedule, customer notification protocols...">{{ old('action_required', '1. Immediately cease all distribution, sales, and dispensation of the affected batch. 2. Segregate and quarantine all existing stock in your secure holding area. 3. Log into the portal and initiate reverse shipment returns to the manufacturer.') }}</textarea>
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" role="switch" id="quarantine_batch" name="quarantine_batch" value="1" checked>
                                    <label class="form-check-label fw-700 text-danger ms-2" for="quarantine_batch">
                                        Automatically switch Batch Status to "Recalled" across the National Ledger
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Regulatory Notice & Submit -->
            <div class="col-lg-4">
                <div class="smt-card border-0 text-white p-4 mb-4" style="background: linear-gradient(135deg, #C53737 0%, #8A1F1F 100%);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle bg-white text-danger d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 44px; flex-shrink: 0;">
                            <i class="bi bi-shield-slash-fill fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-800 fs-5 mb-0 text-white">Regulatory Recall Protocol</div>
                            <small class="text-white-50">Pharmacovigilance & Safety</small>
                        </div>
                    </div>
                    <p class="small text-white-75 mb-3" style="line-height: 1.5;">
                        Initiating this recall will instantly broadcast safety alerts to all downstream distributors, pharmacies, and regulatory oversight authorities.
                    </p>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-2 text-white-75">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check2-circle text-white fs-6"></i> Halts point-of-sale verification scans
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check2-circle text-white fs-6"></i> Enables Reverse Stock Recovery manifest
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check2-circle text-white fs-6"></i> Full GMP audit trail timestamped
                        </li>
                    </ul>
                </div>

                <div class="smt-card">
                    <div class="smt-card-body p-4">
                        <button type="submit" class="btn btn-danger btn-lg w-100 fw-700 shadow-sm mb-2" onclick="return confirm('WARNING: Are you sure you want to officially issue this emergency product batch recall?');">
                            <i class="bi bi-broadcast me-1"></i> Issue Emergency Recall
                        </button>
                        <a href="{{ route('manufacturer.recalls.index') }}" class="btn btn-outline-secondary w-100">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function handleBatchSelection() {
    const select = document.getElementById('batch_select');
    const selectedOption = select.options[select.selectedIndex];
    const box = document.getElementById('batch_summary_box');

    if (select.value) {
        const prod = selectedOption.getAttribute('data-product');
        const qty = parseInt(selectedOption.getAttribute('data-qty')) || 0;
        const expiry = selectedOption.getAttribute('data-expiry');

        document.getElementById('summary_prod_name').innerText = prod;
        document.getElementById('summary_expiry').innerText = expiry;
        document.getElementById('summary_total_qty').innerText = qty.toLocaleString() + ' units';

        box.style.display = 'block';
    } else {
        box.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('batch_select').value) {
        handleBatchSelection();
    }
});
</script>
@endsection
