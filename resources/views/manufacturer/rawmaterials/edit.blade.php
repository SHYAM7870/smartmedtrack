@extends('layouts.dashboard')

@section('title', 'Edit Raw Material | SmartMedTrack')
@section('page-title', 'Edit Raw Material')
@section('page-subtitle', 'Update Lot Information, Quantities & Quality Status')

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
            <h5 class="fw-bold mb-0 text-dark">Edit: {{ $material->material_name }}</h5>
            <small class="text-muted font-monospace" style="font-size:11px;">Lot: {{ $material->lot_number }}</small>
        </div>
        <a href="{{ route('manufacturer.rawmaterials.show', $material->id) }}" class="btn btn-sm btn-light border px-3 rounded-2 fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Back to Detail
        </a>
    </div>

    <div class="card-body px-4 pt-2">
        <form method="POST" action="{{ route('manufacturer.rawmaterials.update', $material->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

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
                               value="{{ old('material_name', $material->material_name) }}" required>
                        @error('material_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Material / Item Code</label>
                        <input type="text" name="material_code" class="form-control" value="{{ old('material_code', $material->material_code) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                        <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                            @foreach (['Active Pharmaceutical Ingredient (API)', 'Excipient', 'Solvent / Reagent', 'Packaging Material', 'Lubricant / Binder', 'Preservative', 'Colorant / Flavor', 'Cleaning Agent', 'Other'] as $cat)
                                <option value="{{ $cat }}" {{ old('category', $material->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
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
                               value="{{ old('supplier_name', $material->supplier_name) }}" required>
                        @error('supplier_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Supplier Contact</label>
                        <input type="text" name="supplier_contact" class="form-control" value="{{ old('supplier_contact', $material->supplier_contact) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Supplier Email</label>
                        <input type="email" name="supplier_email" class="form-control" value="{{ old('supplier_email', $material->supplier_email) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Country of Origin</label>
                        <input type="text" name="country_of_origin" class="form-control" value="{{ old('country_of_origin', $material->country_of_origin) }}">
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
                               value="{{ old('lot_number', $material->lot_number) }}" required>
                        @error('lot_number')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Invoice / PO Number</label>
                        <input type="text" name="invoice_number" class="form-control" value="{{ old('invoice_number', $material->invoice_number) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Manufacture Date</label>
                        <input type="date" name="manufacture_date" class="form-control"
                               value="{{ old('manufacture_date', $material->manufacture_date?->toDateString()) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Received Date <span class="text-danger">*</span></label>
                        <input type="date" name="received_date" class="form-control @error('received_date') is-invalid @enderror"
                               value="{{ old('received_date', $material->received_date->toDateString()) }}" required>
                        @error('received_date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Expiry Date <span class="text-danger">*</span></label>
                        <input type="date" name="expiry_date" class="form-control @error('expiry_date') is-invalid @enderror"
                               value="{{ old('expiry_date', $material->expiry_date->toDateString()) }}" required>
                        @error('expiry_date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- SECTION 4: Quantity --}}
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                    <i class="bi bi-box-seam fs-5" style="color:var(--smt-teal);"></i>
                    <h6 class="fw-bold mb-0 text-dark">4. Quantity & Storage</h6>
                </div>
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Qty Received <span class="text-danger">*</span></label>
                        <input type="number" name="quantity_received" step="0.001" min="0"
                               class="form-control @error('quantity_received') is-invalid @enderror"
                               value="{{ old('quantity_received', $material->quantity_received) }}" required>
                        @error('quantity_received')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Qty Available <span class="text-danger">*</span></label>
                        <input type="number" name="quantity_available" step="0.001" min="0"
                               class="form-control @error('quantity_available') is-invalid @enderror"
                               value="{{ old('quantity_available', $material->quantity_available) }}" required>
                        @error('quantity_available')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Qty Consumed <span class="text-danger">*</span></label>
                        <input type="number" name="quantity_consumed" step="0.001" min="0"
                               class="form-control @error('quantity_consumed') is-invalid @enderror"
                               value="{{ old('quantity_consumed', $material->quantity_consumed) }}" required>
                        @error('quantity_consumed')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Unit <span class="text-danger">*</span></label>
                        <select name="unit" class="form-select @error('unit') is-invalid @enderror" required>
                            @foreach (['kg', 'g', 'mg', 'L', 'mL', 'units', 'pcs', 'bags', 'drums'] as $u)
                                <option value="{{ $u }}" {{ old('unit', $material->unit) == $u ? 'selected' : '' }}>{{ $u }}</option>
                            @endforeach
                        </select>
                        @error('unit')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Storage Location</label>
                        <input type="text" name="storage_location" class="form-control" value="{{ old('storage_location', $material->storage_location) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Storage Conditions</label>
                        <input type="text" name="storage_conditions" class="form-control" value="{{ old('storage_conditions', $material->storage_conditions) }}">
                    </div>
                </div>
            </div>

            {{-- SECTION 5: QA --}}
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                    <i class="bi bi-patch-check text-success fs-5"></i>
                    <h6 class="fw-bold mb-0 text-dark">5. Quality Control & Documents</h6>
                </div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">QA Status <span class="text-danger">*</span></label>
                        <select name="quality_status" class="form-select @error('quality_status') is-invalid @enderror" required>
                            <option value="pending_qa"  {{ old('quality_status', $material->quality_status) == 'pending_qa'  ? 'selected':'' }}>Pending QA</option>
                            <option value="under_test"  {{ old('quality_status', $material->quality_status) == 'under_test'  ? 'selected':'' }}>Under Testing</option>
                            <option value="approved"    {{ old('quality_status', $material->quality_status) == 'approved'    ? 'selected':'' }}>Approved / Released</option>
                            <option value="rejected"    {{ old('quality_status', $material->quality_status) == 'rejected'    ? 'selected':'' }}>Rejected</option>
                            <option value="quarantined" {{ old('quality_status', $material->quality_status) == 'quarantined' ? 'selected':'' }}>Quarantined</option>
                        </select>
                        @error('quality_status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Stock Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="available" {{ old('status', $material->status) == 'available' ? 'selected':'' }}>Available</option>
                            <option value="in_use"    {{ old('status', $material->status) == 'in_use'    ? 'selected':'' }}>In Use</option>
                            <option value="depleted"  {{ old('status', $material->status) == 'depleted'  ? 'selected':'' }}>Depleted</option>
                            <option value="blocked"   {{ old('status', $material->status) == 'blocked'   ? 'selected':'' }}>Blocked (Defective)</option>
                            <option value="expired"   {{ old('status', $material->status) == 'expired'   ? 'selected':'' }}>Expired</option>
                        </select>
                        @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Upload New CoA Document (PDF, leave blank to keep existing)</label>
                        <input type="file" name="coa_document" class="form-control @error('coa_document') is-invalid @enderror" accept=".pdf,image/*">
                        @if ($material->coa_document)
                            <small class="text-muted">Current: <a href="{{ asset('storage/' . $material->coa_document) }}" target="_blank">View existing CoA</a></small>
                        @endif
                        @error('coa_document')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Defect Remarks</label>
                        <input type="text" name="defect_remarks" class="form-control" value="{{ old('defect_remarks', $material->defect_remarks) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Notes</label>
                        <input type="text" name="notes" class="form-control" value="{{ old('notes', $material->notes) }}">
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-between">
                <a href="{{ route('manufacturer.rawmaterials.show', $material->id) }}" class="btn btn-light border px-4 fw-semibold rounded-2">
                    <i class="bi bi-x me-1"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary px-4 py-2 fw-bold rounded-2" style="background: var(--smt-navy); border: none;">
                    <i class="bi bi-check-circle me-1"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
