@extends('layouts.pharmacy')

@section('title', 'Place Medicine Order — SmartMedTrack')
@section('page-title', 'Create Medicine Order')
@section('page-subtitle', 'Send procurement requisition to an authorized distributor')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-11">

            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-header bg-transparent border-bottom p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-1" style="font-size: 1.1rem;">
                                <i class="bi bi-cart-plus me-1.5" style="color: var(--smt-teal);"></i> New Medicine Procurement Order
                            </h5>
                            <p class="text-muted mb-0" style="font-size: 0.85rem;">Orders will be transmitted securely to the distributor fulfillment queue.</p>
                        </div>
                        <a href="{{ route('pharmacy.orders.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Back to Orders
                        </a>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('pharmacy.orders.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <!-- Distributor Selection -->
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Target Distributor <span class="text-danger">*</span></label>
                                <select name="distributor_id" class="form-select" required>
                                    <option value="">Select an Authorized Distributor</option>
                                    @foreach ($distributors as $dist)
                                        <option value="{{ $dist->id }}" {{ old('distributor_id') == $dist->id ? 'selected' : '' }}>
                                            {{ $dist->name }} ({{ $dist->distributorProfile->company_name ?? 'Distribution Hub' }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Only authorized distribution facilities in your region are displayed.</small>
                            </div>

                            <!-- Fast Catalog Selection -->
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Quick Select from Catalog (Optional)</label>
                                <select id="catalogSelector" class="form-select" onchange="autoFillMedicine(this)">
                                    <option value="">Choose registered medicine to autofill...</option>
                                    @foreach ($catalogMedicines as $med)
                                        <option value="{{ $med->product_name ?? $med->name }}" data-dosage="{{ $med->dosage_form ?? 'Tablet' }}">
                                            {{ $med->product_name ?? $med->name }} ({{ $med->dosage_form ?? 'Formulation' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Medicine Name -->
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Medicine / Formulation Name <span class="text-danger">*</span></label>
                                <input type="text" id="medicineNameInput" name="medicine_name" class="form-control" value="{{ old('medicine_name', request('medicine_name')) }}" placeholder="e.g. Amoxicillin 500mg Trihydrate" required>
                            </div>

                            <!-- Dosage Form -->
                            <div class="col-md-3">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Dosage Form</label>
                                <input type="text" id="dosageInput" name="dosage_form" class="form-control" value="{{ old('dosage_form', 'Tablet') }}" placeholder="e.g. Capsule, Syrup, Vial">
                            </div>

                            <!-- Quantity Requested -->
                            <div class="col-md-3">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Quantity (Units) <span class="text-danger">*</span></label>
                                <input type="number" name="quantity_requested" class="form-control" min="1" value="{{ old('quantity_requested', 100) }}" required>
                            </div>

                            <!-- Urgency -->
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Requisition Priority</label>
                                <select name="urgency" class="form-select">
                                    <option value="standard" {{ old('urgency') === 'standard' ? 'selected' : '' }}>Standard (Routine Restock: 2-3 Business Days)</option>
                                    <option value="high" {{ old('urgency') === 'high' ? 'selected' : '' }}>High Priority (Within 24 Hours)</option>
                                    <option value="urgent" {{ old('urgency') === 'urgent' ? 'selected' : '' }}>Urgent / Stat Delivery (Critical Patient Need)</option>
                                </select>
                            </div>

                            <!-- Notes -->
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Delivery Instructions / Notes</label>
                                <input type="text" name="notes" class="form-control" value="{{ old('notes') }}" placeholder="e.g. Cold-chain storage required, deliver before 12 PM">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('pharmacy.orders.index') }}" class="btn btn-outline-secondary px-3">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-teal px-4">
                                <i class="bi bi-send me-1"></i> Submit Purchase Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    function autoFillMedicine(select) {
        if (!select.value) return;
        document.getElementById('medicineNameInput').value = select.value;
        const selectedOption = select.options[select.selectedIndex];
        const dosage = selectedOption.getAttribute('data-dosage');
        if (dosage) {
            document.getElementById('dosageInput').value = dosage;
        }
    }
</script>
@endpush
@endsection
