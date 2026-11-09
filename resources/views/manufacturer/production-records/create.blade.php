@extends('layouts.manufacturer')

@section('title', 'Record Batch Production Output | SmartMedTrack')
@section('page-title', 'Record Batch Production Output (BPR)')
@section('page-subtitle', 'Log actual output, deduct raw material lots from inventory, and register batch in National Ledger')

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

            <form action="{{ route('manufacturer.production-records.store') }}" method="POST" id="recordForm">
                @csrf

                {{-- SECTION 1: PRODUCTION BATCH DETAILS --}}
                <div class="smt-card mb-4">
                    <div class="smt-card-header">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background: rgba(16, 185, 129, 0.12); color: #10B981;">
                                <i class="bi bi-clipboard2-pulse fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Batch Output & Traceability Identity</h6>
                                <small class="text-muted">Link to production plan or execute direct batch manufacturing</small>
                            </div>
                        </div>
                    </div>
                    <div class="smt-card-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Record Code <span class="text-danger">*</span></label>
                                <input type="text" name="record_code" class="form-control font-monospace" value="{{ old('record_code', $suggestedRecordCode) }}" required>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Linked Production Plan</label>
                                <select name="production_plan_id" id="production_plan_id" class="form-select">
                                    <option value="">-- Direct Run (No Plan Linked) --</option>
                                    @foreach($plans as $p)
                                        <option value="{{ $p->id }}" 
                                                data-product="{{ $p->product_id }}"
                                                data-batch="{{ $p->target_batch_number }}"
                                                data-qty="{{ $p->planned_quantity }}"
                                                data-unit="{{ $p->unit_of_measurement }}"
                                                data-line="{{ $p->assigned_line }}"
                                                data-supervisor="{{ $p->supervisor_name }}"
                                                {{ (old('production_plan_id', $prefilledPlan->id ?? null) == $p->id) ? 'selected' : '' }}>
                                            {{ $p->plan_code }} — {{ $p->product->product_name ?? '' }} (Target: {{ number_format($p->planned_quantity) }} {{ $p->unit_of_measurement }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Manufactured Product / Medicine <span class="text-danger">*</span></label>
                                <select name="product_id" id="product_id" class="form-select" required>
                                    <option value="">-- Select Finished Good --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" 
                                                data-unit="{{ $product->unit_of_measurement }}"
                                                {{ (old('product_id', $prefilledPlan->product_id ?? null) == $product->id) ? 'selected' : '' }}>
                                            {{ $product->product_name }} ({{ $product->dosage_form }} - {{ $product->strength }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">National Batch / Lot Number <span class="text-danger">*</span></label>
                                <input type="text" name="batch_number" id="batch_number" class="form-control font-monospace" value="{{ old('batch_number', $suggestedBatchNumber) }}" placeholder="e.g. BAT-2026-001" required>
                                <small class="text-muted" style="font-size: 11px;">Assigned to physical packaging & QR code</small>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Good Units Produced <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="quantity_produced" id="quantity_produced" class="form-control" placeholder="e.g. 5000" value="{{ old('quantity_produced', $prefilledPlan->planned_quantity ?? '') }}" required>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Rejected / Scrap Quantity</label>
                                <input type="number" step="0.01" name="quantity_rejected" id="quantity_rejected" class="form-control" placeholder="0" value="{{ old('quantity_rejected', 0) }}">
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Unit of Measurement <span class="text-danger">*</span></label>
                                <input type="text" name="unit_of_measurement" id="unit_of_measurement" class="form-control" value="{{ old('unit_of_measurement', $prefilledPlan->unit_of_measurement ?? 'Boxes') }}" required>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Manufacturing Date <span class="text-danger">*</span></label>
                                <input type="date" name="manufacturing_date" class="form-control" value="{{ old('manufacturing_date', date('Y-m-d')) }}" required>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Expiry Date <span class="text-danger">*</span></label>
                                <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date', date('Y-m-d', strtotime('+2 years'))) }}" required>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Production Line / Facility</label>
                                <input type="text" name="production_line" id="production_line" class="form-control" placeholder="e.g. Line 3, Cleanroom A" value="{{ old('production_line', $prefilledPlan->assigned_line ?? '') }}">
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Operator / Line Lead</label>
                                <input type="text" name="operator_name" class="form-control" placeholder="e.g. Alex Smith" value="{{ old('operator_name') }}">
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Quality Inspection Status <span class="text-danger">*</span></label>
                                <select name="quality_status" class="form-select" required>
                                    <option value="passed" {{ old('quality_status') == 'passed' ? 'selected' : '' }}>Passed (Approved for Ledger & Distribution)</option>
                                    <option value="pending_qa" {{ old('quality_status', 'pending_qa') == 'pending_qa' ? 'selected' : '' }}>Pending QA Testing</option>
                                    <option value="quarantine" {{ old('quality_status') == 'quarantine' ? 'selected' : '' }}>Quarantine (Held for Investigation)</option>
                                    <option value="failed" {{ old('quality_status') == 'failed' ? 'selected' : '' }}>Failed / Rejected</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Supervisor / QA Officer</label>
                                <input type="text" name="supervisor_name" id="supervisor_name" class="form-control" placeholder="e.g. Dr. Eleanor Vance" value="{{ old('supervisor_name', $prefilledPlan->supervisor_name ?? '') }}">
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="p-3 rounded-3 h-100 d-flex flex-column justify-content-center" style="background: rgba(13, 148, 136, 0.08); border: 1px dashed var(--smt-primary-teal);">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="small fw-semibold" style="color: var(--smt-text-dark);">Estimated Batch Yield:</span>
                                        <span class="fs-5 fw-bold" id="yieldDisplay" style="color: var(--smt-primary-teal);">100.0%</span>
                                    </div>
                                    <small class="text-muted" style="font-size: 10px;">Good Units / (Good + Scrap)</small>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Quality Notes & Batch Remarks</label>
                                <textarea name="quality_notes" class="form-control" rows="2" placeholder="Inspection observations, dissolution test results, moisture check notes...">{{ old('quality_notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: RAW MATERIALS CONSUMPTION --}}
                <div class="smt-card mb-4">
                    <div class="smt-card-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background: rgba(56, 189, 248, 0.12); color: #38BDF8;">
                                <i class="bi bi-layers-half fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Actual Raw Materials Consumed</h6>
                                <small class="text-muted">These quantities will be automatically deducted from your live inventory</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-teal" id="addMaterialBtn">
                            <i class="bi bi-plus-circle me-1"></i> Add Material
                        </button>
                    </div>
                    <div class="smt-card-body p-0">
                        <div class="smt-table-responsive">
                            <table class="smt-table align-middle mb-0" id="consumptionTable">
                                <thead>
                                    <tr>
                                        <th class="ps-4" style="width: 45%;">Raw Material Lot</th>
                                        <th style="width: 30%;">Consumed Quantity</th>
                                        <th style="width: 15%;">Unit</th>
                                        <th style="width: 10%;" class="text-center pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="consumptionContainer">
                                    {{-- Dynamically populated --}}
                                </tbody>
                            </table>
                        </div>

                        <div id="noMaterialsAlert" class="text-center py-4 text-muted" style="display: none;">
                            <i class="bi bi-box-seam fs-2 d-block mb-1 text-muted" style="opacity: 0.5;"></i>
                            <p class="small mb-2">No materials specified. Click <strong>Add Material</strong> to log raw material consumption.</p>
                        </div>
                    </div>
                </div>

                {{-- FORM ACTIONS --}}
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <a href="{{ route('manufacturer.production-records.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-left me-1"></i> Back to Records
                    </a>
                    <button type="submit" class="btn btn-teal px-5 py-2 fw-semibold">
                        <i class="bi bi-check2-all me-1"></i> Complete & Record Batch
                    </button>
                </div>
            </form>

        </div>
    </div>

    {{-- DYNAMIC JS FOR CONSUMPTION & PREFILL --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const rawMaterialsList = @json($rawMaterials);
            const prefilledPlanItems = @json($prefilledPlan ? $prefilledPlan->items : []);
            const consumptionContainer = document.getElementById('consumptionContainer');
            const addMaterialBtn = document.getElementById('addMaterialBtn');
            const noMaterialsAlert = document.getElementById('noMaterialsAlert');
            const planSelect = document.getElementById('production_plan_id');
            const productSelect = document.getElementById('product_id');
            const batchInput = document.getElementById('batch_number');
            const qtyProducedInput = document.getElementById('quantity_produced');
            const qtyRejectedInput = document.getElementById('quantity_rejected');
            const yieldDisplay = document.getElementById('yieldDisplay');
            const unitInput = document.getElementById('unit_of_measurement');
            const lineInput = document.getElementById('production_line');
            const supervisorInput = document.getElementById('supervisor_name');

            let rowIndex = 0;

            function calculateYield() {
                const good = parseFloat(qtyProducedInput.value) || 0;
                const scrap = parseFloat(qtyRejectedInput.value) || 0;
                const total = good + scrap;
                if (total <= 0) {
                    yieldDisplay.textContent = '100.0%';
                    return;
                }
                const pct = (good / total) * 100;
                yieldDisplay.textContent = pct.toFixed(1) + '%';
            }

            qtyProducedInput.addEventListener('input', calculateYield);
            qtyRejectedInput.addEventListener('input', calculateYield);
            calculateYield();

            function updateVisibility() {
                if (consumptionContainer.children.length === 0) {
                    noMaterialsAlert.style.display = 'block';
                } else {
                    noMaterialsAlert.style.display = 'none';
                }
            }

            function addRow(selectedId = '', qty = '', unit = 'kg') {
                const tr = document.createElement('tr');
                tr.setAttribute('id', `row-${rowIndex}`);

                let optionsHtml = '<option value="">-- Select Material Lot --</option>';
                rawMaterialsList.forEach(item => {
                    const isSelected = selectedId == item.id ? 'selected' : '';
                    optionsHtml += `<option value="${item.id}" data-unit="${item.unit}" data-avail="${item.quantity_available}" data-lot="${item.lot_number}" ${isSelected}>
                        ${item.material_name} (Lot #${item.lot_number}) — Stock: ${item.quantity_available} ${item.unit}
                    </option>`;
                });

                tr.innerHTML = `
                    <td>
                        <select name="raw_materials[${rowIndex}][id]" class="form-select form-select-sm material-select" required>
                            ${optionsHtml}
                        </select>
                        <input type="hidden" name="raw_materials[${rowIndex}][lot]" class="lot-input" value="">
                        <div class="stock-info mt-1" style="font-size: 11px;"></div>
                    </td>
                    <td>
                        <input type="number" step="0.001" min="0.001" name="raw_materials[${rowIndex}][qty]" class="form-control form-control-sm qty-input" placeholder="0.00" value="${qty}" required>
                    </td>
                    <td>
                        <input type="text" name="raw_materials[${rowIndex}][unit]" class="form-control form-control-sm unit-input" value="${unit}" readonly>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-row-btn" title="Remove">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                `;

                consumptionContainer.appendChild(tr);

                const selectEl = tr.querySelector('.material-select');
                const unitEl = tr.querySelector('.unit-input');
                const lotEl = tr.querySelector('.lot-input');
                const stockInfo = tr.querySelector('.stock-info');
                const removeBtn = tr.querySelector('.remove-row-btn');

                selectEl.addEventListener('change', function () {
                    const opt = this.options[this.selectedIndex];
                    const itemUnit = opt.getAttribute('data-unit');
                    const itemAvail = opt.getAttribute('data-avail');
                    const itemLot = opt.getAttribute('data-lot');
                    if (itemUnit) unitEl.value = itemUnit;
                    if (itemLot) lotEl.value = itemLot;
                    if (itemAvail) {
                        stockInfo.innerHTML = `<span class="text-success"><i class="bi bi-check2"></i> Available in inventory: <strong>${itemAvail} ${itemUnit || ''}</strong></span>`;
                    } else {
                        stockInfo.innerHTML = '';
                    }
                });

                if (selectedId) {
                    const opt = selectEl.options[selectEl.selectedIndex];
                    if (opt) {
                        const itemAvail = opt.getAttribute('data-avail');
                        const itemLot = opt.getAttribute('data-lot');
                        if (itemLot) lotEl.value = itemLot;
                        if (itemAvail) {
                            stockInfo.innerHTML = `<span class="text-success"><i class="bi bi-check2"></i> Available: <strong>${itemAvail}</strong></span>`;
                        }
                    }
                }

                removeBtn.addEventListener('click', function () {
                    tr.remove();
                    updateVisibility();
                });

                rowIndex++;
                updateVisibility();
            }

            addMaterialBtn.addEventListener('click', function () {
                addRow();
            });

            // Populate initial materials from plan or empty row
            if (prefilledPlanItems && prefilledPlanItems.length > 0) {
                prefilledPlanItems.forEach(item => {
                    addRow(item.raw_material_id, item.planned_quantity, item.unit);
                });
            } else if (rawMaterialsList.length > 0) {
                addRow();
            } else {
                updateVisibility();
            }

            // Plan change event
            planSelect.addEventListener('change', function () {
                const opt = this.options[this.selectedIndex];
                if (opt.value) {
                    const prodId = opt.getAttribute('data-product');
                    const batch = opt.getAttribute('data-batch');
                    const qty = opt.getAttribute('data-qty');
                    const unit = opt.getAttribute('data-unit');
                    const line = opt.getAttribute('data-line');
                    const sup = opt.getAttribute('data-supervisor');

                    if (prodId) productSelect.value = prodId;
                    if (batch) batchInput.value = batch;
                    if (qty && !qtyProducedInput.value) qtyProducedInput.value = qty;
                    if (unit) unitInput.value = unit;
                    if (line) lineInput.value = line;
                    if (sup) supervisorInput.value = sup;
                    calculateYield();
                }
            });
        });
    </script>

@endsection
