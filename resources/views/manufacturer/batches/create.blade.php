@extends('layouts.manufacturer')

@section('title', 'Register Medicine Batch | SmartMedTrack')
@section('page-title', 'Create Finished Medicine Batch')
@section('page-subtitle', 'Register Finished Goods Batch, Configure Shelf-Life & Generate National Ledger GS1 GTIN')

@section('content')

    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">

            @if(session('error_message'))
                <div class="alert alert-danger border-0 rounded-3 d-flex align-items-center gap-2 mb-4 py-2">
                    <i class="bi bi-exclamation-triangle-fill text-danger"></i> {{ session('error_message') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger border-0 rounded-3 mb-4 py-2">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('manufacturer.batches.store') }}" method="POST" id="batchForm">
                @csrf

                <div class="smt-card mb-4">
                    <div class="smt-card-header">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background: rgba(13, 148, 136, 0.1); color: var(--smt-primary-teal);">
                                <i class="bi bi-boxes fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Batch Identity & Medicine Formulation</h6>
                                <small style="color: var(--smt-text-muted);">Link finished formulation, GTIN barcode, and packaging volume</small>
                            </div>
                        </div>
                    </div>
                    <div class="smt-card-body p-4">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Select Medicine / Formulation <span class="text-danger">*</span></label>
                                <select name="product_id" id="product_id" class="form-select" required>
                                    <option value="">-- Choose Product --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" 
                                                data-unit="{{ $product->unit_of_measurement }}"
                                                data-shelflife="{{ $product->shelf_life }}"
                                                data-category="{{ $product->category }}"
                                                {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->product_name }} ({{ $product->dosage_form }} - {{ $product->strength }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Batch / Lot Number <span class="text-danger">*</span></label>
                                <input type="text" name="batch_number" class="form-control font-monospace" value="{{ old('batch_number', $suggestedBatchNumber) }}" placeholder="e.g. BAT-2026-089A" required>
                                <small class="text-muted" style="font-size: 11px;">Stamped on primary and secondary cartons</small>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">GS1 Global Trade Item Number (GTIN-14)</label>
                                <input type="text" name="gtin" class="form-control font-monospace" value="{{ old('gtin', $suggestedGtin) }}" placeholder="01089201928192">
                                <small class="text-muted" style="font-size: 11px;">International barcode tracking identifier</small>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Manufactured Quantity <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" class="form-control" placeholder="e.g. 5000" value="{{ old('quantity') }}" required>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Unit of Measurement <span class="text-danger">*</span></label>
                                <input type="text" name="unit_of_measurement" id="unit_of_measurement" class="form-control" value="{{ old('unit_of_measurement', 'Boxes') }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: DYNAMIC EXPIRY & SHELF LIFE ENGINE --}}
                <div class="smt-card mb-4">
                    <div class="smt-card-header">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background: rgba(56, 189, 248, 0.1); color: #38BDF8;">
                                <i class="bi bi-calendar2-check fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Set Expiry Date & Shelf-Life Calculation</h6>
                                <small style="color: var(--smt-text-muted);">Dynamic shelf-life automation based on formulation regulatory profile</small>
                            </div>
                        </div>
                    </div>
                    <div class="smt-card-body p-4">
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Manufacturing Date <span class="text-danger">*</span></label>
                                <input type="date" name="manufacturing_date" id="mfg_date" class="form-control" value="{{ old('manufacturing_date', date('Y-m-d')) }}" required>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Expiry Date <span class="text-danger">*</span></label>
                                <input type="date" name="expiry_date" id="expiry_date" class="form-control fw-semibold" style="color: var(--smt-primary-teal);" value="{{ old('expiry_date', date('Y-m-d', strtotime('+24 months'))) }}" required>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Batch Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                    <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active (Approved for Distribution)</option>
                                    <option value="quarantined" {{ old('status') == 'quarantined' ? 'selected' : '' }}>Quarantined (Pending Quality Release)</option>
                                </select>
                            </div>

                            {{-- DYNAMIC SHELF LIFE PRESETS --}}
                            <div class="col-12 mt-3">
                                <label class="form-label small fw-semibold d-block" style="color: var(--smt-text-muted);">Quick Shelf-Life Duration Presets:</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-secondary shelf-preset-btn" data-months="6">6 Months</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary shelf-preset-btn" data-months="12">12 Months (1 Yr)</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary shelf-preset-btn" data-months="18">18 Months</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary shelf-preset-btn active" data-months="24">24 Months (2 Yrs)</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary shelf-preset-btn" data-months="36">36 Months (3 Yrs)</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary shelf-preset-btn" data-months="48">48 Months (4 Yrs)</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary shelf-preset-btn" data-months="60">60 Months (5 Yrs)</button>
                                </div>
                            </div>

                            {{-- REAL-TIME SHELF LIFE SUMMARY BANNER --}}
                            <div class="col-12 mt-3">
                                <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background: rgba(13, 148, 136, 0.08); border: 1px dashed var(--smt-primary-teal);">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-hourglass-split fs-4" style="color: var(--smt-primary-teal);"></i>
                                        <div>
                                            <span class="small fw-semibold d-block" style="color: var(--smt-text-dark);">Effective Batch Shelf Life:</span>
                                            <span class="small" style="color: var(--smt-text-muted);" id="shelfLifeNote">Calculated from manufacturing date</span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="fs-5 fw-bold" style="color: var(--smt-primary-teal);" id="totalDaysDisplay">730 Days</span>
                                        <small class="d-block" style="color: var(--smt-text-muted);" id="totalMonthsDisplay">(approx 24.0 months)</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FORM ACTIONS --}}
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <a href="{{ route('manufacturer.batches.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-left me-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-teal px-5 py-2 fw-semibold text-white">
                        <i class="bi bi-shield-check me-1"></i> Register Batch in Ledger
                    </button>
                </div>
            </form>

        </div>
    </div>

    {{-- DYNAMIC SHELF LIFE CALCULATOR SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mfgInput = document.getElementById('mfg_date');
            const expInput = document.getElementById('expiry_date');
            const productSelect = document.getElementById('product_id');
            const unitInput = document.getElementById('unit_of_measurement');
            const totalDaysDisplay = document.getElementById('totalDaysDisplay');
            const totalMonthsDisplay = document.getElementById('totalMonthsDisplay');
            const shelfLifeNote = document.getElementById('shelfLifeNote');
            const presetButtons = document.querySelectorAll('.shelf-preset-btn');

            function calculateDays() {
                if (!mfgInput.value || !expInput.value) return;
                const mfg = new Date(mfgInput.value);
                const exp = new Date(expInput.value);
                const diffTime = exp - mfg;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                if (diffDays <= 0) {
                    totalDaysDisplay.textContent = 'Invalid Expiry';
                    totalMonthsDisplay.textContent = 'Must be after manufacturing date';
                    totalDaysDisplay.className = 'fs-5 fw-bold text-danger';
                } else {
                    const months = (diffDays / 30.4375).toFixed(1);
                    totalDaysDisplay.textContent = `${diffDays} Days`;
                    totalMonthsDisplay.textContent = `(approx ${months} months)`;
                    totalDaysDisplay.className = 'fs-5 fw-bold text-teal';
                }
            }

            function setMonths(months) {
                if (!mfgInput.value) return;
                const mfg = new Date(mfgInput.value);
                mfg.setMonth(mfg.getMonth() + parseInt(months));
                expInput.value = mfg.toISOString().split('T')[0];
                calculateDays();

                presetButtons.forEach(btn => {
                    if (btn.getAttribute('data-months') == months) {
                        btn.classList.add('btn-teal', 'text-white');
                        btn.classList.remove('btn-outline-secondary');
                    } else {
                        btn.classList.remove('btn-teal', 'text-white');
                        btn.classList.add('btn-outline-secondary');
                    }
                });
            }

            presetButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    const m = this.getAttribute('data-months');
                    setMonths(m);
                });
            });

            mfgInput.addEventListener('change', function () {
                calculateDays();
            });

            expInput.addEventListener('change', function () {
                calculateDays();
                presetButtons.forEach(b => {
                    b.classList.remove('btn-teal', 'text-white');
                    b.classList.add('btn-outline-secondary');
                });
            });

            if (productSelect) {
                productSelect.addEventListener('change', function () {
                    const selected = this.options[this.selectedIndex];
                    const unit = selected.getAttribute('data-unit');
                    const shelfLife = selected.getAttribute('data-shelflife');

                    if (unit && unitInput) {
                        unitInput.value = unit;
                    }

                    if (shelfLife) {
                        shelfLifeNote.textContent = `Product standard shelf life: ${shelfLife}`;
                        // Extract number of months if present e.g. "24 Months"
                        const match = shelfLife.match(/(\d+)/);
                        if (match && match[1]) {
                            setMonths(parseInt(match[1]));
                        }
                    }
                });
            }

            calculateDays();
        });
    </script>

@endsection
