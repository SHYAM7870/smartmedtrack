@extends('layouts.dashboard')

@section('title', 'Add New Medicine / Product | SmartMedTrack')
@section('page-title', 'Add Medicine / Product')
@section('page-subtitle', 'Register New Pharmaceutical Formulation Under Manufacturer License')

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
                        <h5 class="fw-bold mb-0 text-dark">Add New Medicine / Product</h5>
                        <small class="text-muted" style="font-size: 11px;">Complete regulatory formulation details, dosage form, packaging, and shelf-life</small>
                    </div>
                    <a href="{{ route('manufacturer.products.index') }}" class="btn btn-sm btn-light border px-3 rounded-2 fw-semibold">
                        <i class="bi bi-arrow-left me-1"></i> Back to Catalog
                    </a>
                </div>

                <div class="card-body px-4 pt-2">
                    <form method="POST" action="{{ route('manufacturer.products.store') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- SECTION 1: MEDICINE IDENTITY & CLASSIFICATION -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <i class="bi bi-capsule text-primary fs-5"></i>
                                <h6 class="fw-bold mb-0 text-dark">1. Medicine Identification & Categorization</h6>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" name="product_name" class="form-control @error('product_name') is-invalid @enderror" placeholder="e.g. Amoxicillin 500mg Capsules" value="{{ old('product_name') }}" required>
                                    @error('product_name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Generic Name <span class="text-danger">*</span></label>
                                    <input type="text" name="generic_name" class="form-control @error('generic_name') is-invalid @enderror" placeholder="e.g. Amoxicillin Trihydrate" value="{{ old('generic_name') }}" required>
                                    @error('generic_name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Brand Name</label>
                                    <input type="text" name="brand_name" class="form-control" placeholder="e.g. Moxatid-500" value="{{ old('brand_name') }}">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small text-dark">Medicine Category <span class="text-danger">*</span></label>
                                    <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                        <option value="">Select Category...</option>
                                        <option value="Antibiotics" {{ old('category') == 'Antibiotics' ? 'selected' : '' }}>Antibiotics</option>
                                        <option value="Analgesics & Antipyretics" {{ old('category') == 'Analgesics & Antipyretics' ? 'selected' : '' }}>Analgesics & Antipyretics</option>
                                        <option value="Cardiovascular" {{ old('category') == 'Cardiovascular' ? 'selected' : '' }}>Cardiovascular</option>
                                        <option value="Antidiabetic" {{ old('category') == 'Antidiabetic' ? 'selected' : '' }}>Antidiabetic</option>
                                        <option value="Gastrointestinal" {{ old('category') == 'Gastrointestinal' ? 'selected' : '' }}>Gastrointestinal</option>
                                        <option value="Respiratory" {{ old('category') == 'Respiratory' ? 'selected' : '' }}>Respiratory</option>
                                        <option value="Antiviral" {{ old('category') == 'Antiviral' ? 'selected' : '' }}>Antiviral</option>
                                        <option value="Dermatological" {{ old('category') == 'Dermatological' ? 'selected' : '' }}>Dermatological</option>
                                        <option value="Vitamins & Minerals" {{ old('category') == 'Vitamins & Minerals' ? 'selected' : '' }}>Vitamins & Minerals</option>
                                        <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('category')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small text-dark">Dosage Form <span class="text-danger">*</span></label>
                                    <select name="dosage_form" class="form-select @error('dosage_form') is-invalid @enderror" required>
                                        <option value="">Select Form...</option>
                                        <option value="Tablet" {{ old('dosage_form') == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                                        <option value="Capsule" {{ old('dosage_form') == 'Capsule' ? 'selected' : '' }}>Capsule</option>
                                        <option value="Syrup / Liquid Suspension" {{ old('dosage_form') == 'Syrup / Liquid Suspension' ? 'selected' : '' }}>Syrup / Liquid Suspension</option>
                                        <option value="Injection / Infusion" {{ old('dosage_form') == 'Injection / Infusion' ? 'selected' : '' }}>Injection / Infusion</option>
                                        <option value="Ointment / Cream" {{ old('dosage_form') == 'Ointment / Cream' ? 'selected' : '' }}>Ointment / Cream</option>
                                        <option value="Inhaler / Aerosol" {{ old('dosage_form') == 'Inhaler / Aerosol' ? 'selected' : '' }}>Inhaler / Aerosol</option>
                                        <option value="Drops (Eye/Ear)" {{ old('dosage_form') == 'Drops (Eye/Ear)' ? 'selected' : '' }}>Drops (Eye/Ear)</option>
                                    </select>
                                    @error('dosage_form')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small text-dark">Strength <span class="text-danger">*</span></label>
                                    <input type="text" name="strength" class="form-control @error('strength') is-invalid @enderror" placeholder="e.g. 500mg, 10mg/5ml" value="{{ old('strength') }}" required>
                                    @error('strength')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small text-dark">Unit of Measurement <span class="text-danger">*</span></label>
                                    <select name="unit_of_measurement" class="form-select @error('unit_of_measurement') is-invalid @enderror" required>
                                        <option value="">Select Unit...</option>
                                        <option value="Strip (10 Tablets)" {{ old('unit_of_measurement') == 'Strip (10 Tablets)' ? 'selected' : '' }}>Strip (10 Tablets)</option>
                                        <option value="Strip (15 Tablets)" {{ old('unit_of_measurement') == 'Strip (15 Tablets)' ? 'selected' : '' }}>Strip (15 Tablets)</option>
                                        <option value="Box (100 Tablets)" {{ old('unit_of_measurement') == 'Box (100 Tablets)' ? 'selected' : '' }}>Box (100 Tablets)</option>
                                        <option value="Bottle (100ml)" {{ old('unit_of_measurement') == 'Bottle (100ml)' ? 'selected' : '' }}>Bottle (100ml)</option>
                                        <option value="Bottle (200ml)" {{ old('unit_of_measurement') == 'Bottle (200ml)' ? 'selected' : '' }}>Bottle (200ml)</option>
                                        <option value="Vial (10ml)" {{ old('unit_of_measurement') == 'Vial (10ml)' ? 'selected' : '' }}>Vial (10ml)</option>
                                        <option value="Ampoule" {{ old('unit_of_measurement') == 'Ampoule' ? 'selected' : '' }}>Ampoule</option>
                                        <option value="Tube (30g)" {{ old('unit_of_measurement') == 'Tube (30g)' ? 'selected' : '' }}>Tube (30g)</option>
                                    </select>
                                    @error('unit_of_measurement')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small text-dark">Composition / Active Ingredients</label>
                                    <textarea name="composition" class="form-control" rows="2" placeholder="e.g. Each hard gelatin capsule contains: Amoxicillin Trihydrate IP equivalent to Amoxicillin 500mg, Excipients q.s.">{{ old('composition') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 2: REGULATORY, CLASSIFICATION & SHELF LIFE -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <i class="bi bi-shield-check text-success fs-5"></i>
                                <h6 class="fw-bold mb-0 text-dark">2. Regulatory Approvals & Classifications</h6>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Prescription / OTC Classification <span class="text-danger">*</span></label>
                                    <select name="classification" class="form-select @error('classification') is-invalid @enderror" required>
                                        <option value="Prescription (Rx)" {{ old('classification') == 'Prescription (Rx)' ? 'selected' : '' }}>Prescription (Rx)</option>
                                        <option value="Over The Counter (OTC)" {{ old('classification') == 'Over The Counter (OTC)' ? 'selected' : '' }}>Over The Counter (OTC)</option>
                                        <option value="Controlled Substance" {{ old('classification') == 'Controlled Substance' ? 'selected' : '' }}>Controlled Substance (Schedule X/H)</option>
                                    </select>
                                    @error('classification')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Regulatory Approval Number</label>
                                    <input type="text" name="regulatory_approval_number" class="form-control" placeholder="e.g. FDA/CDSCO-APP-2026/894" value="{{ old('regulatory_approval_number') }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Product Registration Number</label>
                                    <input type="text" name="registration_number" class="form-control" placeholder="e.g. PR-MED-89104" value="{{ old('registration_number') }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Manufacturer</label>
                                    <input type="text" name="manufacturer_name" class="form-control" value="{{ old('manufacturer_name', $defaultManufacturer) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Storage Conditions</label>
                                    <input type="text" name="storage_conditions" class="form-control" placeholder="e.g. Store below 25°C in a dry place. Protect from light." value="{{ old('storage_conditions') }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Shelf Life</label>
                                    <input type="text" name="shelf_life" class="form-control" placeholder="e.g. 24 Months / 2 Years" value="{{ old('shelf_life') }}">
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 3: PACKAGING, STATUS & PRODUCT IMAGE -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <i class="bi bi-box-seam text-warning fs-5"></i>
                                <h6 class="fw-bold mb-0 text-dark">3. Packaging, Description & Visual Asset</h6>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Packaging Type</label>
                                    <input type="text" name="packaging_type" class="form-control" placeholder="e.g. Alu-Alu Blister Pack, Amber Glass Bottle" value="{{ old('packaging_type') }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Catalog Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active (In Production / Catalog)</option>
                                        <option value="under_review" {{ old('status') == 'under_review' ? 'selected' : '' }}>Under Review / QA Validation</option>
                                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive / Paused</option>
                                        <option value="discontinued" {{ old('status') == 'discontinued' ? 'selected' : '' }}>Discontinued</option>
                                    </select>
                                    @error('status')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Product Image</label>
                                    <input type="file" name="product_image" id="productImageInput" class="form-control @error('product_image') is-invalid @enderror" accept="image/*" onchange="previewProductImage(event)">
                                    <small class="text-muted d-block mt-1" style="font-size: 11px;">Upload bottle or packaging image (PNG, JPG, max 2MB).</small>
                                    @error('product_image')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12" id="imagePreviewContainer" style="display: none;">
                                    <div class="p-2 bg-light rounded-3 d-inline-flex align-items-center gap-3">
                                        <img src="#" id="productImagePreview" alt="Preview" class="rounded-2 object-fit-contain bg-white p-1" style="width: 70px; height: 70px; border: 1px solid #CBD5E1;">
                                        <div>
                                            <strong class="small d-block text-dark">Product Image Preview</strong>
                                            <small class="text-muted" style="font-size: 11px;">Image selected for catalog display</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small text-dark">Product Description & Clinical Indications</label>
                                    <textarea name="description" class="form-control" rows="3" placeholder="Clinical use, indication, therapeutic category summary, and warning labels...">{{ old('description') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('manufacturer.products.index') }}" class="btn btn-light border px-4 fw-semibold rounded-3">
                                <i class="bi bi-x me-1"></i> Cancel
                            </a>
                            <button type="submit" class="btn text-white px-4 py-2.5 fw-bold rounded-3" style="background: #00BFA6; border: none; box-shadow: 0 4px 14px rgba(0, 191, 166, 0.35);">
                                <i class="bi bi-check-circle-fill me-1.5"></i> Add Product to Catalog
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function previewProductImage(event) {
        const input = event.target;
        const preview = document.getElementById('productImagePreview');
        const container = document.getElementById('imagePreviewContainer');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
