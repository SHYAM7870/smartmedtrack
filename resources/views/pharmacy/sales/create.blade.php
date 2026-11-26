@extends('layouts.pharmacy')

@section('title', 'Point of Sale (POS) — SmartMedTrack')
@section('page-title', 'Point of Sale (POS) & Dispensary Terminal')
@section('page-subtitle', 'Dispense verified medicines, calculate patient billing, and generate authentic receipts')

@section('content')
<div class="container-fluid px-0">

    <form id="posForm" action="{{ route('pharmacy.sales.store') }}" method="POST">
        @csrf

        <div class="row g-4">
            <!-- LEFT COLUMN: PATIENT INFO & DISPENSING CART -->
            <div class="col-lg-8">
                <!-- PATIENT & PRESCRIPTION CARD -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                    <div class="card-header bg-transparent border-bottom p-3 p-md-4">
                        <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-person-bounding-box text-teal"></i> Patient & Prescription Details
                        </h6>
                    </div>
                    <div class="card-body p-3 p-md-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Patient / Customer Name <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', 'Walk-in Patient') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Patient Contact Phone</label>
                                <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}" placeholder="+1 (555) 000-0000">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Prescription Reference # (If Rx)</label>
                                <input type="text" name="prescription_number" class="form-control" value="{{ old('prescription_number') }}" placeholder="e.g. RX-2026-9901">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Prescribing Physician / Doctor</label>
                                <input type="text" name="doctor_name" class="form-control" value="{{ old('doctor_name') }}" placeholder="e.g. Dr. Robert Vance, MD">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MEDICINE SELECTOR & CART -->
                <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-header bg-transparent border-bottom p-3 p-md-4">
                        <div class="d-flex flex-column flex-md-row md-align-items-center justify-content-between gap-3">
                            <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                                <i class="bi bi-cart3 text-teal"></i> Dispensing Items List
                            </h6>
                            <span class="badge badge-soft-teal" id="cartItemCountBadge">0 Items Selected</span>
                        </div>
                    </div>

                    <div class="card-body p-3 p-md-4">
                        <!-- SELECT MEDICINE ROW -->
                        <div class="row g-2 mb-3 p-3 rounded-3" style="background: var(--smt-border-subtle);">
                            <div class="col-md-7">
                                <label class="form-label fw-600 mb-1" style="font-size: 0.8rem;">Select Medicine from Verified In-Stock Inventory</label>
                                <select id="medicinePicker" class="form-select">
                                    <option value="">-- Choose in-stock medicine --</option>
                                    @foreach ($availableInventories as $inv)
                                        <option value="{{ $inv->id }}"
                                            data-name="{{ $inv->item_name }}"
                                            data-batch="{{ $inv->batch_number }}"
                                            data-stock="{{ $inv->current_stock }}"
                                            data-price="{{ $inv->unit_price }}">
                                            {{ $inv->item_name }} (Batch: {{ $inv->batch_number }} | Stock: {{ $inv->current_stock }} | ${{ number_format($inv->unit_price, 2) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-600 mb-1" style="font-size: 0.8rem;">Quantity</label>
                                <input type="number" id="pickerQuantity" class="form-control" value="1" min="1">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-teal w-100" onclick="addItemToCart()">
                                    <i class="bi bi-plus-lg me-1"></i> Add
                                </button>
                            </div>
                        </div>

                        <!-- ITEMS CART TABLE -->
                        <div class="table-responsive">
                            <table class="table table-custom table-hover align-middle mb-0" id="cartTable">
                                <thead>
                                    <tr>
                                        <th>Medicine Details</th>
                                        <th>Batch #</th>
                                        <th style="width: 130px;">Unit Price</th>
                                        <th style="width: 110px;">Qty</th>
                                        <th style="width: 130px;">Subtotal</th>
                                        <th class="text-end" style="width: 60px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="cartTableBody">
                                    <tr id="emptyCartRow">
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="bi bi-cart-x fs-2 d-block mb-1 opacity-50"></i>
                                            No medicines added to counter dispensing list yet. Select an item above.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: BILLING & PAYMENT SUMMARY -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 85px; border-radius: 16px;">
                    <div class="card-header bg-transparent border-bottom p-3 p-md-4">
                        <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-credit-card-2-front text-teal"></i> Payment & Billing
                        </h6>
                    </div>

                    <div class="card-body p-3 p-md-4">
                        <!-- FINANCIAL BREAKDOWN -->
                        <div class="d-flex justify-content-between mb-2" style="font-size: 0.9rem;">
                            <span class="text-muted">Subtotal:</span>
                            <span class="fw-bold text-dark" id="displaySubtotal">$0.00</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 0.9rem;">
                            <span class="text-muted">Discount ($):</span>
                            <div style="width: 110px;">
                                <input type="number" step="0.01" min="0" name="discount_amount" id="discountInput" class="form-control form-control-sm text-end" value="0.00" oninput="calculateTotals()">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3" style="font-size: 0.9rem;">
                            <span class="text-muted">Tax ($):</span>
                            <div style="width: 110px;">
                                <input type="number" step="0.01" min="0" name="tax_amount" id="taxInput" class="form-control form-control-sm text-end" value="0.00" oninput="calculateTotals()">
                            </div>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold text-dark fs-6">Net Payable:</span>
                            <span class="fw-800 text-success fs-4" id="displayTotal">$0.00</span>
                        </div>

                        <!-- PAYMENT METHOD -->
                        <div class="mb-3">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Payment Method <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select" required>
                                <option value="cash">Cash Tender</option>
                                <option value="card">Credit / Debit Card</option>
                                <option value="insurance">Health Insurance Claim</option>
                                <option value="upi">Online Payment / UPI</option>
                            </select>
                        </div>

                        <!-- NOTES -->
                        <div class="mb-4">
                            <label class="form-label fw-600" style="font-size: 0.85rem;">Dispensing Directions / Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Take 1 tablet twice daily after meals."></textarea>
                        </div>

                        <!-- COMPLETE SALE BUTTON -->
                        <button type="submit" id="submitSaleBtn" class="btn btn-teal w-100 py-3 fw-bold" disabled>
                            <i class="bi bi-check2-circle me-1.5"></i> Dispense & Print Receipt
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let cart = [];

    function addItemToCart() {
        const picker = document.getElementById('medicinePicker');
        if (!picker.value) {
            alert('Please select a medicine first.');
            return;
        }

        const selectedOption = picker.options[picker.selectedIndex];
        const id = selectedOption.value;
        const name = selectedOption.getAttribute('data-name');
        const batch = selectedOption.getAttribute('data-batch');
        const stock = parseInt(selectedOption.getAttribute('data-stock'), 10);
        const price = parseFloat(selectedOption.getAttribute('data-price'));

        const qtyInput = document.getElementById('pickerQuantity');
        const qty = parseInt(qtyInput.value, 10) || 1;

        if (qty <= 0) {
            alert('Quantity must be at least 1.');
            return;
        }

        const existing = cart.find(item => item.id === id);
        const currentInCart = existing ? existing.quantity : 0;

        if (currentInCart + qty > stock) {
            alert(`Cannot add ${qty} units. Only ${stock} units available in stock (${currentInCart} already in cart).`);
            return;
        }

        if (existing) {
            existing.quantity += qty;
        } else {
            cart.push({
                id: id,
                name: name,
                batch: batch,
                stock: stock,
                unit_price: price,
                quantity: qty
            });
        }

        renderCart();
        picker.value = '';
        qtyInput.value = '1';
    }

    function removeItemFromCart(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function updateItemQuantity(index, newQty) {
        newQty = parseInt(newQty, 10);
        if (isNaN(newQty) || newQty <= 0) {
            cart[index].quantity = 1;
        } else if (newQty > cart[index].stock) {
            alert(`Maximum available stock is ${cart[index].stock}.`);
            cart[index].quantity = cart[index].stock;
        } else {
            cart[index].quantity = newQty;
        }
        renderCart();
    }

    function renderCart() {
        const tbody = document.getElementById('cartTableBody');
        tbody.innerHTML = '';

        if (cart.length === 0) {
            tbody.innerHTML = `
                <tr id="emptyCartRow">
                    <td colspan="6" class="text-center py-4 text-muted">
                        <i class="bi bi-cart-x fs-2 d-block mb-1 opacity-50"></i>
                        No medicines added to counter dispensing list yet. Select an item above.
                    </td>
                </tr>
            `;
            document.getElementById('cartItemCountBadge').textContent = '0 Items Selected';
            document.getElementById('submitSaleBtn').disabled = true;
            calculateTotals();
            return;
        }

        document.getElementById('cartItemCountBadge').textContent = `${cart.length} Item(s) Selected`;
        document.getElementById('submitSaleBtn').disabled = false;

        cart.forEach((item, index) => {
            const lineSubtotal = (item.quantity * item.unit_price).toFixed(2);
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <div class="fw-bold text-dark">${item.name}</div>
                    <small class="text-muted">Available Stock: ${item.stock}</small>
                    <input type="hidden" name="items[${index}][pharmacy_inventory_id]" value="${item.id}">
                </td>
                <td>
                    <span class="badge badge-soft-slate fw-mono">${item.batch}</span>
                </td>
                <td>
                    <span class="fw-bold text-dark">$${item.unit_price.toFixed(2)}</span>
                    <input type="hidden" name="items[${index}][unit_price]" value="${item.unit_price}">
                </td>
                <td>
                    <input type="number" name="items[${index}][quantity]" class="form-control form-control-sm text-center" value="${item.quantity}" min="1" max="${item.stock}" onchange="updateItemQuantity(${index}, this.value)">
                </td>
                <td>
                    <span class="fw-800 text-dark">$${lineSubtotal}</span>
                </td>
                <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="removeItemFromCart(${index})" title="Remove item">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        });

        calculateTotals();
    }

    function calculateTotals() {
        let subtotal = 0;
        cart.forEach(item => {
            subtotal += item.quantity * item.unit_price;
        });

        const discount = parseFloat(document.getElementById('discountInput').value) || 0;
        const tax = parseFloat(document.getElementById('taxInput').value) || 0;

        let total = subtotal - discount + tax;
        if (total < 0) total = 0;

        document.getElementById('displaySubtotal').textContent = `$${subtotal.toFixed(2)}`;
        document.getElementById('displayTotal').textContent = `$${total.toFixed(2)}`;
    }
</script>
@endpush
@endsection
