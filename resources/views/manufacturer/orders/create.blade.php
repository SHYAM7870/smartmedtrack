@extends('layouts.manufacturer')

@section('title', 'Log Inbound Distributor Order | SmartMedTrack')
@section('page-title', 'Receive / Log Distributor Purchase Order')
@section('page-subtitle', 'Capture Inbound PO, Configure Medicine Line Items & Check Available Batch Inventory')

@section('content')

    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">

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

            <form action="{{ route('manufacturer.orders.store') }}" method="POST" id="orderForm">
                @csrf

                {{-- SECTION 1: DISTRIBUTOR & ORDER HEADER --}}
                <div class="smt-card mb-4">
                    <div class="smt-card-header">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background: rgba(13, 148, 136, 0.1); color: var(--smt-primary-teal);">
                                <i class="bi bi-receipt fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Purchase Order Header & Buyer Entity</h6>
                                <small style="color: var(--smt-text-muted);">Distributor account, destination address, and delivery timeline</small>
                            </div>
                        </div>
                    </div>
                    <div class="smt-card-body p-4">
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Order / PO Number <span class="text-danger">*</span></label>
                                <input type="text" name="order_number" class="form-control font-monospace" value="{{ old('order_number', $suggestedOrderNumber) }}" required>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Select Registered Distributor</label>
                                <select name="distributor_id" id="distributor_select" class="form-select">
                                    <option value="">-- Custom / Walk-in Buyer --</option>
                                    @foreach($distributors as $dist)
                                        <option value="{{ $dist->id }}" 
                                                data-name="{{ $dist->distributorProfile->organization_name ?? $dist->name }}"
                                                data-email="{{ $dist->email }}"
                                                data-phone="{{ $dist->phone }}"
                                                data-address="{{ $dist->distributorProfile->address ?? '' }}"
                                                {{ old('distributor_id') == $dist->id ? 'selected' : '' }}>
                                            {{ $dist->distributorProfile->organization_name ?? $dist->name }} ({{ $dist->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Distributor / Buyer Name <span class="text-danger">*</span></label>
                                <input type="text" name="distributor_name" id="distributor_name" class="form-control" placeholder="e.g. Apex Pharma Logistics Ltd" value="{{ old('distributor_name') }}" required>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Buyer Email</label>
                                <input type="email" name="distributor_email" id="distributor_email" class="form-control" placeholder="procurement@apexpharma.com" value="{{ old('distributor_email') }}">
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Buyer Phone</label>
                                <input type="text" name="distributor_phone" id="distributor_phone" class="form-control" placeholder="+1 (555) 234-5678" value="{{ old('distributor_phone') }}">
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Order Priority <span class="text-danger">*</span></label>
                                <select name="priority" class="form-select" required>
                                    <option value="normal" {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>Normal Standard</option>
                                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High Priority</option>
                                    <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent / Rush Order</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Order Date <span class="text-danger">*</span></label>
                                <input type="date" name="order_date" class="form-control" value="{{ old('order_date', date('Y-m-d')) }}" required>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Requested Delivery Date</label>
                                <input type="date" name="requested_delivery_date" class="form-control" value="{{ old('requested_delivery_date', date('Y-m-d', strtotime('+7 days'))) }}">
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Payment Terms</label>
                                <select name="payment_terms" class="form-select">
                                    <option value="Net 30 Days" {{ old('payment_terms') == 'Net 30 Days' ? 'selected' : '' }}>Net 30 Days</option>
                                    <option value="Net 60 Days" {{ old('payment_terms') == 'Net 60 Days' ? 'selected' : '' }}>Net 60 Days</option>
                                    <option value="Advance Payment" {{ old('payment_terms') == 'Advance Payment' ? 'selected' : '' }}>Advance Payment (100%)</option>
                                    <option value="Letter of Credit (LC)" {{ old('payment_terms') == 'Letter of Credit (LC)' ? 'selected' : '' }}>Letter of Credit (LC)</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold" style="color: var(--smt-text-dark);">Shipping Destination Address <span class="text-danger">*</span></label>
                                <textarea name="shipping_address" id="shipping_address" class="form-control" rows="2" placeholder="Consignment warehouse address, dock door #..." required>{{ old('shipping_address') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: ORDERED LINE ITEMS REPEATER --}}
                <div class="smt-card mb-4">
                    <div class="smt-card-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background: rgba(56, 189, 248, 0.1); color: #38BDF8;">
                                <i class="bi bi-capsule fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--smt-text-dark);">Medicine Line Items & Batch Allocation</h6>
                                <small style="color: var(--smt-text-muted);">Select medicine, assign ready batch inventory, quantity, and unit price</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-teal" id="addItemBtn">
                            <i class="bi bi-plus-circle me-1"></i> Add Line Item
                        </button>
                    </div>
                    <div class="smt-card-body p-4">
                        <div class="smt-table-responsive">
                            <table class="smt-table align-middle" id="itemsTable">
                                <thead>
                                    <tr>
                                        <th style="width: 32%;">Medicine Formulation</th>
                                        <th style="width: 28%;">Target Batch (Free Stock)</th>
                                        <th style="width: 15%;">Quantity</th>
                                        <th style="width: 12%;">Unit Price ($)</th>
                                        <th style="width: 10%;">Line Total</th>
                                        <th style="width: 3%;" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="itemsContainer">
                                    {{-- Dynamically populated --}}
                                </tbody>
                            </table>
                        </div>

                        {{-- TOTAL SUMMARY FOOTER --}}
                        <div class="d-flex justify-content-end align-items-center gap-3 mt-3 pt-3 border-top" style="border-color: var(--smt-card-border) !important;">
                            <span class="fw-semibold" style="color: var(--smt-text-muted);">Estimated Grand Total:</span>
                            <span class="fs-4 fw-bold font-monospace" style="color: var(--smt-primary-teal);" id="grandTotalDisplay">$0.00</span>
                        </div>
                    </div>
                </div>

                {{-- FORM ACTIONS --}}
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <a href="{{ route('manufacturer.orders.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-left me-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-teal px-5 py-2 fw-semibold text-white">
                        <i class="bi bi-check2-circle me-1"></i> Save & Receive Purchase Order
                    </button>
                </div>
            </form>

        </div>
    </div>

    {{-- DYNAMIC JS FOR DISTRIBUTOR AUTOFILL & LINE ITEMS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const productsList = @json($products);
            const batchesList = @json($batches);
            const itemsContainer = document.getElementById('itemsContainer');
            const addItemBtn = document.getElementById('addItemBtn');
            const grandTotalDisplay = document.getElementById('grandTotalDisplay');
            const distSelect = document.getElementById('distributor_select');
            const distName = document.getElementById('distributor_name');
            const distEmail = document.getElementById('distributor_email');
            const distPhone = document.getElementById('distributor_phone');
            const distAddress = document.getElementById('shipping_address');

            let itemIndex = 0;

            // Auto-fill distributor info
            if (distSelect) {
                distSelect.addEventListener('change', function () {
                    const opt = this.options[this.selectedIndex];
                    if (opt.value) {
                        distName.value = opt.getAttribute('data-name') || '';
                        distEmail.value = opt.getAttribute('data-email') || '';
                        distPhone.value = opt.getAttribute('data-phone') || '';
                        distAddress.value = opt.getAttribute('data-address') || '';
                    }
                });
            }

            function calculateTotals() {
                let grand = 0;
                document.querySelectorAll('#itemsContainer tr').forEach(row => {
                    const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                    const price = parseFloat(row.querySelector('.price-input').value) || 0;
                    const total = qty * price;
                    row.querySelector('.line-total').textContent = '$' + total.toFixed(2);
                    grand += total;
                });
                grandTotalDisplay.textContent = '$' + grand.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            function addRow(selectedProdId = '', selectedBatchId = '', qty = 100, price = 15.00, unit = 'Boxes') {
                const tr = document.createElement('tr');
                tr.setAttribute('id', `item-row-${itemIndex}`);

                let prodOptions = '<option value="">-- Select Medicine --</option>';
                productsList.forEach(p => {
                    const isSel = selectedProdId == p.id ? 'selected' : '';
                    prodOptions += `<option value="${p.id}" data-unit="${p.unit_of_measurement}" ${isSel}>
                        ${p.product_name} (${p.dosage_form} - ${p.strength})
                    </option>`;
                });

                tr.innerHTML = `
                    <td>
                        <select name="items[${itemIndex}][product_id]" class="form-select form-select-sm prod-select" required>
                            ${prodOptions}
                        </select>
                        <input type="hidden" name="items[${itemIndex}][unit]" class="unit-input" value="${unit}">
                    </td>
                    <td>
                        <select name="items[${itemIndex}][batch_id]" class="form-select form-select-sm batch-select">
                            <option value="">-- Choose Batch / Auto-allocate --</option>
                        </select>
                        <div class="batch-stock-info mt-1" style="font-size: 11px;"></div>
                    </td>
                    <td>
                        <input type="number" step="1" min="1" name="items[${itemIndex}][quantity]" class="form-control form-control-sm qty-input" value="${qty}" required>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="items[${itemIndex}][unit_price]" class="form-control form-control-sm price-input" value="${price}">
                    </td>
                    <td>
                        <span class="line-total fw-bold text-teal font-monospace">$0.00</span>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-item-btn" title="Remove Item">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                `;

                itemsContainer.appendChild(tr);

                const prodSelectEl = tr.querySelector('.prod-select');
                const batchSelectEl = tr.querySelector('.batch-select');
                const unitInputEl = tr.querySelector('.unit-input');
                const stockInfo = tr.querySelector('.batch-stock-info');
                const qtyInputEl = tr.querySelector('.qty-input');
                const priceInputEl = tr.querySelector('.price-input');
                const removeBtn = tr.querySelector('.remove-item-btn');

                function updateBatchesForProduct(prodId, defaultBatchId = '') {
                    batchSelectEl.innerHTML = '<option value="">-- Choose Batch / Auto-allocate --</option>';
                    const filteredBatches = batchesList.filter(b => b.product_id == prodId);
                    filteredBatches.forEach(b => {
                        const isBSelected = defaultBatchId == b.id ? 'selected' : '';
                        const freeQty = (b.quantity - (b.quantity_reserved || 0));
                        batchSelectEl.innerHTML += `<option value="${b.id}" data-free="${freeQty}" ${isBSelected}>
                            ${b.batch_number} (Free: ${freeQty} ${b.unit_of_measurement}) — Exp: ${b.expiry_date}
                        </option>`;
                    });
                }

                prodSelectEl.addEventListener('change', function () {
                    const opt = this.options[this.selectedIndex];
                    const u = opt.getAttribute('data-unit');
                    if (u) unitInputEl.value = u;
                    updateBatchesForProduct(this.value);
                });

                batchSelectEl.addEventListener('change', function () {
                    const opt = this.options[this.selectedIndex];
                    const free = opt.getAttribute('data-free');
                    if (free) {
                        stockInfo.innerHTML = `<span class="text-success"><i class="bi bi-check2"></i> Available in batch: <strong>${free}</strong></span>`;
                    } else {
                        stockInfo.innerHTML = '';
                    }
                });

                qtyInputEl.addEventListener('input', calculateTotals);
                priceInputEl.addEventListener('input', calculateTotals);

                removeBtn.addEventListener('click', function () {
                    tr.remove();
                    calculateTotals();
                });

                if (selectedProdId) {
                    updateBatchesForProduct(selectedProdId, selectedBatchId);
                }

                itemIndex++;
                calculateTotals();
            }

            addItemBtn.addEventListener('click', function () {
                addRow();
            });

            // Add first initial row
            if (productsList.length > 0) {
                addRow(productsList[0].id);
            } else {
                addRow();
            }
        });
    </script>

@endsection
