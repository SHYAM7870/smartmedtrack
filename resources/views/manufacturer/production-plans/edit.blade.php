@extends('layouts.manufacturer')

@section('title', 'Edit Production Plan ' . $plan->plan_code . ' | SmartMedTrack')
@section('page-title', 'Edit Production Plan: ' . $plan->plan_code)
@section('page-subtitle', 'Modify target schedule, volume, and allocated Bill of Materials (BOM)')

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

            <form action="{{ route('manufacturer.production-plans.update', $plan->id) }}" method="POST" id="planForm">
                @csrf
                @method('PUT')

                {{-- SECTION 1: GENERAL PLAN INFORMATION --}}
                <div class="smt-card mb-4">
                    <div class="smt-card-header">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background: rgba(13, 148, 136, 0.12); color: var(--smt-primary-teal);">
                                <i class="bi bi-calendar2-range fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Plan & Product Target</h6>
                                <small class="text-muted">Define medicine, target production volume, and schedule</small>
                            </div>
                        </div>
                    </div>
                    <div class="smt-card-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Plan Code <span class="text-danger">*</span></label>
                                <input type="text" name="plan_code" class="form-control font-monospace" value="{{ old('plan_code', $plan->plan_code) }}" required>
                            </div>

                            <div class="col-12 col-md-5">
                                <label class="form-label small fw-semibold">Select Medicine / Product <span class="text-danger">*</span></label>
                                <select name="product_id" id="product_id" class="form-select" required>
                                    <option value="">-- Choose Finished Good --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" 
                                                data-unit="{{ $product->unit_of_measurement }}"
                                                {{ old('product_id', $plan->product_id) == $product->id ? 'selected' : '' }}>
                                            {{ $product->product_name }} ({{ $product->dosage_form }} - {{ $product->strength }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Target Batch Number</label>
                                <input type="text" name="target_batch_number" class="form-control font-monospace" placeholder="e.g. BAT-2026-088" value="{{ old('target_batch_number', $plan->target_batch_number) }}">
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Planned Quantity <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="planned_quantity" id="planned_quantity" class="form-control" value="{{ old('planned_quantity', $plan->planned_quantity) }}" required>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Unit of Measurement <span class="text-danger">*</span></label>
                                <input type="text" name="unit_of_measurement" id="unit_of_measurement" class="form-control" value="{{ old('unit_of_measurement', $plan->unit_of_measurement) }}" required>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Planned Start Date <span class="text-danger">*</span></label>
                                <input type="date" name="planned_start_date" class="form-control" value="{{ old('planned_start_date', $plan->planned_start_date ? $plan->planned_start_date->format('Y-m-d') : '') }}" required>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Planned Target Date <span class="text-danger">*</span></label>
                                <input type="date" name="planned_end_date" class="form-control" value="{{ old('planned_end_date', $plan->planned_end_date ? $plan->planned_end_date->format('Y-m-d') : '') }}" required>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Priority Level <span class="text-danger">*</span></label>
                                <select name="priority" class="form-select" required>
                                    <option value="low" {{ old('priority', $plan->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority', $plan->priority) == 'medium' ? 'selected' : '' }}>Medium (Standard)</option>
                                    <option value="high" {{ old('priority', $plan->priority) == 'high' ? 'selected' : '' }}>High Priority</option>
                                    <option value="urgent" {{ old('priority', $plan->priority) == 'urgent' ? 'selected' : '' }}>Urgent / Rush</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Plan Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                    <option value="draft" {{ old('status', $plan->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="scheduled" {{ old('status', $plan->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                    <option value="in_progress" {{ old('status', $plan->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ old('status', $plan->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ old('status', $plan->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Assigned Production Line</label>
                                <input type="text" name="assigned_line" class="form-control" placeholder="e.g. Line 2 (Solid Oral)" value="{{ old('assigned_line', $plan->assigned_line) }}">
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold">Supervisor / Lead</label>
                                <input type="text" name="supervisor_name" class="form-control" placeholder="e.g. John Doe, QA Lead" value="{{ old('supervisor_name', $plan->supervisor_name) }}">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Planning Notes & Instructions</label>
                                <textarea name="notes" class="form-control" rows="2">{{ old('notes', $plan->notes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: BILL OF MATERIALS (BOM) --}}
                <div class="smt-card mb-4">
                    <div class="smt-card-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background: rgba(56, 189, 248, 0.12); color: #38BDF8;">
                                <i class="bi bi-layers-half fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Bill of Materials (BOM) Allocation</h6>
                                <small class="text-muted">Allocate raw material lots and required quantities</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-teal" id="addMaterialBtn">
                            <i class="bi bi-plus-circle me-1"></i> Add Material
                        </button>
                    </div>
                    <div class="smt-card-body p-0">
                        <div class="smt-table-responsive">
                            <table class="smt-table align-middle mb-0" id="bomTable">
                                <thead>
                                    <tr>
                                        <th class="ps-4" style="width: 40%;">Raw Material Lot</th>
                                        <th style="width: 25%;">Required Quantity</th>
                                        <th style="width: 25%;">Notes / Stage</th>
                                        <th style="width: 10%;" class="text-center pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="bomContainer">
                                    {{-- Populated via JS / existing items --}}
                                </tbody>
                            </table>
                        </div>

                        <div id="noMaterialsAlert" class="text-center py-4 text-muted" style="display: none;">
                            <i class="bi bi-box-seam fs-2 d-block mb-1 text-muted" style="opacity: 0.5;"></i>
                            <p class="small mb-2">No raw materials added yet. Click <strong>Add Material</strong> to assign API/Excipients.</p>
                        </div>
                    </div>
                </div>

                {{-- FORM ACTIONS --}}
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <a href="{{ route('manufacturer.production-plans.show', $plan->id) }}" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-left me-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-teal px-5 py-2 fw-semibold">
                        <i class="bi bi-check-circle me-1"></i> Update Production Plan
                    </button>
                </div>
            </form>

        </div>
    </div>

    {{-- RAW MATERIAL TEMPLATE JAVASCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const rawMaterialsList = @json($rawMaterials);
            const existingItems = @json($plan->items);
            const bomContainer = document.getElementById('bomContainer');
            const addMaterialBtn = document.getElementById('addMaterialBtn');
            const noMaterialsAlert = document.getElementById('noMaterialsAlert');

            let rowIndex = 0;

            function updateVisibility() {
                if (bomContainer.children.length === 0) {
                    noMaterialsAlert.style.display = 'block';
                } else {
                    noMaterialsAlert.style.display = 'none';
                }
            }

            function addRow(selectedId = '', qty = '', unit = 'kg', note = '') {
                const tr = document.createElement('tr');
                tr.setAttribute('id', `row-${rowIndex}`);

                let optionsHtml = '<option value="">-- Select Material Lot --</option>';
                rawMaterialsList.forEach(item => {
                    const isSelected = selectedId == item.id ? 'selected' : '';
                    optionsHtml += `<option value="${item.id}" data-unit="${item.unit}" data-avail="${item.quantity_available}" ${isSelected}>
                        ${item.material_name} (Lot #${item.lot_number}) — Avail: ${item.quantity_available} ${item.unit} [${item.category}]
                    </option>`;
                });

                tr.innerHTML = `
                    <td>
                        <select name="raw_materials[${rowIndex}][id]" class="form-select form-select-sm material-select" required>
                            ${optionsHtml}
                        </select>
                        <div class="stock-info mt-1" style="font-size: 11px;"></div>
                    </td>
                    <td>
                        <div class="input-group input-group-sm">
                            <input type="number" step="0.001" min="0.001" name="raw_materials[${rowIndex}][qty]" class="form-control form-control-sm qty-input" placeholder="0.00" value="${qty}" required>
                            <input type="text" name="raw_materials[${rowIndex}][unit]" class="form-control form-control-sm unit-input" style="max-width: 75px;" value="${unit}" placeholder="Unit">
                        </div>
                    </td>
                    <td>
                        <input type="text" name="raw_materials[${rowIndex}][note]" class="form-control form-control-sm" placeholder="e.g. Active API / Binder / Coating" value="${note}">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-row-btn" title="Remove Ingredient">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                `;

                bomContainer.appendChild(tr);

                const selectEl = tr.querySelector('.material-select');
                const unitEl = tr.querySelector('.unit-input');
                const stockInfo = tr.querySelector('.stock-info');
                const removeBtn = tr.querySelector('.remove-row-btn');

                selectEl.addEventListener('change', function () {
                    const opt = this.options[this.selectedIndex];
                    const itemUnit = opt.getAttribute('data-unit');
                    const itemAvail = opt.getAttribute('data-avail');
                    if (itemUnit) unitEl.value = itemUnit;
                    if (itemAvail) {
                        stockInfo.innerHTML = `<span class="text-success"><i class="bi bi-check2"></i> Available in stock: <strong>${itemAvail} ${itemUnit || ''}</strong></span>`;
                    } else {
                        stockInfo.innerHTML = '';
                    }
                });

                if (selectedId) {
                    const opt = selectEl.options[selectEl.selectedIndex];
                    if (opt) {
                        const itemAvail = opt.getAttribute('data-avail');
                        if (itemAvail) {
                            stockInfo.innerHTML = `<span class="text-success"><i class="bi bi-check2"></i> Available in stock: <strong>${itemAvail}</strong></span>`;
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

            // Populate existing BOM items if present
            if (existingItems && existingItems.length > 0) {
                existingItems.forEach(item => {
                    addRow(item.raw_material_id, item.planned_quantity, item.unit, item.notes || '');
                });
            } else if (rawMaterialsList.length > 0) {
                addRow();
            } else {
                updateVisibility();
            }
        });
    </script>

@endsection
