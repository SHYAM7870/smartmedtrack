@extends('layouts.dashboard')

@section('title', 'Add Raw Material | SmartMedTrack')
@section('page-title', 'Add Raw Material')
@section('page-subtitle', 'Record Supplier Lot, Quantity, Storage & Quality Details')

@section('sidebar-menu')
    <a href="{{ route('manufacturer.dashboard') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('manufacturer.products.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.products.*') ? 'active' : '' }}">
        <i class="bi bi-capsule"></i>
        <span>Medicines & Products</span>
    </a>
    <a href="{{ route('manufacturer.rawmaterials.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.rawmaterials.*') ? 'active' : '' }}">
        <i class="bi bi-layers-half"></i>
        <span>Raw Materials</span>
    </a>
    <a href="{{ route('manufacturer.profile') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.profile') ? 'active' : '' }}">
        <i class="bi bi-building"></i>
        <span>Company Profile</span>
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-xl-11">
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
        <div>
            <h5 class="fw-bold mb-0 text-dark">Add New Raw Material Lot</h5>
            <small class="text-muted" style="font-size:11px;">Record supplier lot, quantity on receipt, expiry, storage, and QA status</small>
        </div>
        <a href="{{ route('manufacturer.rawmaterials.index') }}" class="btn btn-sm btn-light border px-3 rounded-2 fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card-body px-4 pt-2">
        <form method="POST" action="{{ route('manufacturer.rawmaterials.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- SECTION 1: Material Identity --}}
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                    <i class="bi bi-flask text-primary fs-5"></i>
                    <h6 class="fw-bold mb-0 text-dark">1. Material Identity</h6>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Material Name <span class="text-danger">*</span></label>
                        <input type="text" name="material_name" class="form-control @error('material_name') is-invalid @enderror"
                               placeholder="e.g. Amoxicillin Trihydrate BP" value="{{ old('material_name') }}" required>
                        @error('material_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Material / Item Code</label>
                        <input type="text" name="material_code" class="form-control" placeholder="e.g. API-AMX-001" value="{{ old('material_code') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                        <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                            <option value="">Select...</option>
                            @foreach (['Active Pharmaceutical Ingredient (API)', 'Excipient', 'Solvent / Reagent', 'Packaging Material', 'Lubricant / Binder', 'Preservative', 'Colorant / Flavor', 'Cleaning Agent', 'Other'] as $cat)
                                <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('category')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- SECTION 2: Supplier Details --}}
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                    <i class="bi bi-building text-success fs-5"></i>
                    <h6 class="fw-bold mb-0 text-dark">2. Supplier Information</h6>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Supplier Name <span class="text-danger">*</span></label>
                        <input type="text" name="supplier_name" class="form-control @error('supplier_name') is-invalid @enderror"
                               placeholder="e.g. BASF Pharma Solutions" value="{{ old('supplier_name') }}" required>
                        @error('supplier_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Supplier Contact</label>
                        <input type="text" name="supplier_contact" class="form-control" placeholder="+49 621 60-0" value="{{ old('supplier_contact') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Supplier Email</label>
                        <input type="email" name="supplier_email" class="form-control" placeholder="pharma@basf.com" value="{{ old('supplier_email') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Country of Origin</label>
                        <input type="text" name="country_of_origin" class="form-control" placeholder="Germany" value="{{ old('country_of_origin') }}">
                    </div>
                </div>
            </div>

            {{-- SECTION 3: Lot & Batch Tracking --}}
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                    <i class="bi bi-upc-scan text-warning fs-5"></i>
                    <h6 class="fw-bold mb-0 text-dark">3. Lot / Batch Tracking</h6>
                </div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Lot Number <span class="text-danger">*</span></label>
                        <input type="text" name="lot_number" class="form-control @error('lot_number') is-invalid @enderror"
                               placeholder="e.g. BASF-LOT-2025-A19" value="{{ old('lot_number') }}" required>
                        @error('lot_number')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Invoice / PO Number</label>
                        <input type="text" name="invoice_number" class="form-control" placeholder="e.g. INV-2025-8813" value="{{ old('invoice_number') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Manufacture Date</label>
                        <input type="date" name="manufacture_date" class="form-control" value="{{ old('manufacture_date') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Received Date <span class="text-danger">*</span></label>
                        <input type="date" name="received_date" class="form-control @error('received_date') is-invalid @enderror"
                               value="{{ old('received_date', now()->toDateString()) }}" required>
                        @error('received_date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Expiry Date <span class="text-danger">*</span></label>
                        <input type="date" name="expiry_date" class="form-control @error('expiry_date') is-invalid @enderror"
                               value="{{ old('expiry_date') }}" required>
                        @error('expiry_date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- SECTION 4: Quantity & Storage --}}
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                    <i class="bi bi-box-seam text-teal-custom fs-5" style="color:var(--smt-teal);"></i>
                    <h6 class="fw-bold mb-0 text-dark">4. Quantity & Storage</h6>
                </div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Quantity Received <span class="text-danger">*</span></label>
                        <input type="number" name="quantity_received" step="0.001" min="0.001"
                               class="form-control @error('quantity_received') is-invalid @enderror"
                               placeholder="e.g. 50.000" value="{{ old('quantity_received') }}" required>
                        @error('quantity_received')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Unit <span class="text-danger">*</span></label>
                        <select name="unit" class="form-select @error('unit') is-invalid @enderror" required>
                            <option value="">Select...</option>
                            @foreach (['kg', 'g', 'mg', 'L', 'mL', 'units', 'pcs', 'bags', 'drums'] as $u)
                                <option value="{{ $u }}" {{ old('unit') == $u ? 'selected' : '' }}>{{ $u }}</option>
                            @endforeach
                        </select>
                        @error('unit')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Storage Location</label>
                        <input type="text" name="storage_location" class="form-control"
                               placeholder="e.g. Cold Room A / Rack 4B" value="{{ old('storage_location') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Storage Conditions</label>
                        <input type="text" name="storage_conditions" class="form-control"
                               placeholder="e.g. Store at 2–8°C, protect from light" value="{{ old('storage_conditions') }}">
                    </div>
                </div>
            </div>

            {{-- SECTION 5: Quality Status & CoA --}}
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                    <i class="bi bi-patch-check text-success fs-5"></i>
                    <h6 class="fw-bold mb-0 text-dark">5. Quality Control & Documents</h6>
                </div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">QA / Quality Status <span class="text-danger">*</span></label>
                        <select name="quality_status" class="form-select @error('quality_status') is-invalid @enderror" required>
                            <option value="pending_qa"  {{ old('quality_status','pending_qa') == 'pending_qa'  ? 'selected':'' }}>Pending QA</option>
                            <option value="under_test"  {{ old('quality_status') == 'under_test'  ? 'selected':'' }}>Under Testing</option>
                            <option value="approved"    {{ old('quality_status') == 'approved'    ? 'selected':'' }}>Approved / Released</option>
                            <option value="rejected"    {{ old('quality_status') == 'rejected'    ? 'selected':'' }}>Rejected</option>
                            <option value="quarantined" {{ old('quality_status') == 'quarantined' ? 'selected':'' }}>Quarantined</option>
                        </select>
                        @error('quality_status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Stock Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="available" {{ old('status','available') == 'available' ? 'selected':'' }}>Available</option>
                            <option value="in_use"    {{ old('status') == 'in_use'    ? 'selected':'' }}>In Use</option>
                            <option value="depleted"  {{ old('status') == 'depleted'  ? 'selected':'' }}>Depleted</option>
                            <option value="blocked"   {{ old('status') == 'blocked'   ? 'selected':'' }}>Blocked (Defective)</option>
                            <option value="expired"   {{ old('status') == 'expired'   ? 'selected':'' }}>Expired</option>
                        </select>
                        @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Certificate of Analysis (CoA) Document (PDF)</label>
                        <input type="file" name="coa_document" class="form-control @error('coa_document') is-invalid @enderror"
                               accept=".pdf,image/*">
                        @error('coa_document')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Defect Remarks (if any)</label>
                        <input type="text" name="defect_remarks" class="form-control"
                               placeholder="e.g. Discolouration observed in sample #3" value="{{ old('defect_remarks') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Additional Notes</label>
                        <input type="text" name="notes" class="form-control"
                               placeholder="Optional internal remarks..." value="{{ old('notes') }}">
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-between">
                <a href="{{ route('manufacturer.rawmaterials.index') }}" class="btn btn-light border px-4 fw-semibold rounded-2">
                    <i class="bi bi-x me-1"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary px-4 py-2 fw-bold rounded-2" style="background: var(--smt-navy); border: none;">
                    <i class="bi bi-check-circle me-1"></i> Add Raw Material
                </button>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
