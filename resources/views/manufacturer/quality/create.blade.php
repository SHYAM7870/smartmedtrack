@extends('layouts.manufacturer')

@section('title', 'Record Quality Test | SmartMedTrack')
@section('page-title', 'Record Laboratory Quality Test')
@section('page-subtitle', 'Document Analytical Assay, Dissolution, Sterility Testing & Certificate of Analysis (CoA)')

@section('content')

    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">

            @if(session('error_message'))
                <div class="alert alert-danger border-0 rounded-3 d-flex align-items-center gap-2 mb-3 py-2">
                    <i class="bi bi-exclamation-triangle-fill text-danger"></i> {{ session('error_message') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger border-0 rounded-3 mb-3 py-2">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('manufacturer.quality.store') }}" method="POST" enctype="multipart/form-data" id="qcForm">
                @csrf

                {{-- SECTION 1: TEST IDENTITY & TARGET BATCH --}}
                <div class="smt-card mb-4">
                    <div class="smt-card-header">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background: rgba(13, 148, 136, 0.12); color: var(--smt-primary-teal);">
                                <i class="bi bi-shield-check fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Quality Test Protocol & Target Batch</h6>
                                <small class="text-muted">Define testing parameters, sample specifications, and analytical laboratory</small>
                            </div>
                        </div>
                    </div>
                    <div class="smt-card-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Test Code <span class="text-danger">*</span></label>
                                <input type="text" name="test_code" class="form-control font-monospace" value="{{ old('test_code', $suggestedCode) }}" required>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Target Medicine Batch <span class="text-danger">*</span></label>
                                <select name="product_batch_id" id="product_batch_id" class="form-select" required>
                                    <option value="">-- Select Finished Goods Batch --</option>
                                    @foreach($batches as $b)
                                        <option value="{{ $b->id }}" {{ (old('product_batch_id', $selectedBatch->id ?? null) == $b->id) ? 'selected' : '' }}>
                                            {{ $b->batch_number }} — {{ $b->product->product_name ?? '' }} (Mfg: {{ $b->manufacturing_date->format('M Y') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Test Type / Protocol <span class="text-danger">*</span></label>
                                <select name="test_type" id="test_type" class="form-select" required>
                                    <option value="Comprehensive Finished Product QA Release" {{ old('test_type') == 'Comprehensive Finished Product QA Release' ? 'selected' : '' }}>Comprehensive Finished Product QA Release</option>
                                    <option value="Assay / Chemical Potency (HPLC)" {{ old('test_type') == 'Assay / Chemical Potency (HPLC)' ? 'selected' : '' }}>Assay / Chemical Potency (HPLC)</option>
                                    <option value="Dissolution & Disintegration" {{ old('test_type') == 'Dissolution & Disintegration' ? 'selected' : '' }}>Dissolution & Disintegration</option>
                                    <option value="Sterility & Bioburden Test" {{ old('test_type') == 'Sterility & Bioburden Test' ? 'selected' : '' }}>Sterility & Bioburden Test</option>
                                    <option value="pH & Osmolality Determination" {{ old('test_type') == 'pH & Osmolality Determination' ? 'selected' : '' }}>pH & Osmolality Determination</option>
                                    <option value="Moisture Content / Loss on Drying" {{ old('test_type') == 'Moisture Content / Loss on Drying' ? 'selected' : '' }}>Moisture Content / Loss on Drying</option>
                                    <option value="Hardness, Friability & Uniformity" {{ old('test_type') == 'Hardness, Friability & Uniformity' ? 'selected' : '' }}>Hardness, Friability & Uniformity</option>
                                    <option value="Heavy Metals & Impurity Profiling" {{ old('test_type') == 'Heavy Metals & Impurity Profiling' ? 'selected' : '' }}>Heavy Metals & Impurity Profiling</option>
                                    <option value="Visual Appearance & Packaging Integrity" {{ old('test_type') == 'Visual Appearance & Packaging Integrity' ? 'selected' : '' }}>Visual Appearance & Packaging Integrity</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Testing Date <span class="text-danger">*</span></label>
                                <input type="date" name="tested_at" class="form-control" value="{{ old('tested_at', date('Y-m-d')) }}" required>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Sample Size / Quantity</label>
                                <input type="text" name="sample_size" class="form-control" placeholder="e.g. 20 Tablets, 5 Vials" value="{{ old('sample_size', '20 Units') }}">
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Testing Laboratory</label>
                                <input type="text" name="testing_laboratory" class="form-control" placeholder="e.g. Central QC Lab" value="{{ old('testing_laboratory', 'In-House Quality Control Lab') }}">
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Analyst / Chemist <span class="text-danger">*</span></label>
                                <input type="text" name="analyst_name" class="form-control" placeholder="e.g. Sarah Jenkins (QC Analyst)" value="{{ old('analyst_name') }}" required>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">QA Reviewer / Approver</label>
                                <input type="text" name="reviewer_name" class="form-control" placeholder="e.g. Dr. Eleanor Vance (QC Head)" value="{{ old('reviewer_name') }}">
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Overall Test Result <span class="text-danger">*</span></label>
                                <select name="test_result" class="form-select" required>
                                    <option value="passed" {{ old('test_result', 'passed') == 'passed' ? 'selected' : '' }}>Passed (Conforms to Pharmacopeial Spec)</option>
                                    <option value="failed" {{ old('test_result') == 'failed' ? 'selected' : '' }}>Failed / Out of Specification (OOS)</option>
                                    <option value="pending_review" {{ old('test_result') == 'pending_review' ? 'selected' : '' }}>Pending Review</option>
                                    <option value="inconclusive" {{ old('test_result') == 'inconclusive' ? 'selected' : '' }}>Inconclusive (Re-test Required)</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Upload Certificate of Analysis (CoA)</label>
                                <input type="file" name="coa_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                <small class="text-muted" style="font-size: 11px;">PDF or Image document (Max 5MB)</small>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Analyst Observations & Conclusion</label>
                                <textarea name="remarks" class="form-control" rows="2" placeholder="Analytical summary, chromatography retention times, dissolution percentage observations...">{{ old('remarks') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: DYNAMIC TEST PARAMETER SPECIFICATION MATRIX --}}
                <div class="smt-card mb-4">
                    <div class="smt-card-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background: rgba(56, 189, 248, 0.12); color: #38BDF8;">
                                <i class="bi bi-list-check fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Analytical Parameters Specification Matrix</h6>
                                <small class="text-muted">Itemize individual chemical, physical, and microbial parameters tested</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-teal" id="addParamBtn">
                            <i class="bi bi-plus-circle me-1"></i> Add Parameter
                        </button>
                    </div>
                    <div class="smt-card-body p-0">
                        <div class="smt-table-responsive">
                            <table class="smt-table align-middle mb-0" id="paramsTable">
                                <thead>
                                    <tr>
                                        <th class="ps-4" style="width: 35%;">Parameter Name</th>
                                        <th style="width: 25%;">Pharmacopeial Standard / Spec</th>
                                        <th style="width: 25%;">Measured Result</th>
                                        <th style="width: 10%;" class="text-center">Status</th>
                                        <th style="width: 5%;" class="text-center pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="paramsContainer">
                                    {{-- Dynamically populated rows --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- FORM ACTIONS --}}
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <a href="{{ route('manufacturer.quality.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-left me-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-teal px-5 py-2 fw-semibold">
                        <i class="bi bi-shield-check me-1"></i> Save Quality Test Record
                    </button>
                </div>
            </form>

        </div>
    </div>

    {{-- DYNAMIC PARAMETER REPEATER SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('paramsContainer');
            const addBtn = document.getElementById('addParamBtn');
            let paramIndex = 0;

            const defaultParams = [
                { name: 'Active Ingredient (Assay HPLC)', spec: '95.0% – 105.0% of label claim', val: '99.8%', status: 'pass' },
                { name: 'Dissolution Rate (at 45 mins)', spec: 'Q ≥ 80%', val: '92.4%', status: 'pass' },
                { name: 'Uniformity of Dosage Units', spec: 'Conforms to USP <905>', val: 'AV = 3.2 (Conforms)', status: 'pass' },
                { name: 'Loss on Drying (Moisture Content)', spec: 'Not more than 3.0%', val: '1.2%', status: 'pass' },
                { name: 'Microbial Total Viable Count', spec: '< 1000 CFU/g', val: '< 10 CFU/g', status: 'pass' }
            ];

            function addRow(name = '', spec = '', val = '', status = 'pass') {
                const tr = document.createElement('tr');
                tr.setAttribute('id', `param-row-${paramIndex}`);

                tr.innerHTML = `
                    <td>
                        <input type="text" name="parameters[${paramIndex}][name]" class="form-control form-control-sm" placeholder="e.g. Assay HPLC / pH" value="${name}" required>
                    </td>
                    <td>
                        <input type="text" name="parameters[${paramIndex}][spec]" class="form-control form-control-sm" placeholder="e.g. 98.0 - 102.0%" value="${spec}">
                    </td>
                    <td>
                        <input type="text" name="parameters[${paramIndex}][val]" class="form-control form-control-sm" placeholder="e.g. 99.8%" value="${val}">
                    </td>
                    <td>
                        <select name="parameters[${paramIndex}][status]" class="form-select form-select-sm text-center">
                            <option value="pass" ${status === 'pass' ? 'selected' : ''}>Pass</option>
                            <option value="fail" ${status === 'fail' ? 'selected' : ''}>Fail (OOS)</option>
                            <option value="info" ${status === 'info' ? 'selected' : ''}>Info Only</option>
                        </select>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-param-btn" title="Remove">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                `;

                container.appendChild(tr);

                tr.querySelector('.remove-param-btn').addEventListener('click', function () {
                    tr.remove();
                });

                paramIndex++;
            }

            addBtn.addEventListener('click', function () {
                addRow();
            });

            // Initial defaults
            defaultParams.forEach(p => {
                addRow(p.name, p.spec, p.val, p.status);
            });
        });
    </script>

@endsection
