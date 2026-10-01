@extends('layouts.dashboard')

@section('title', 'Edit Medicine | ' . $product->product_name)
@section('page-title', 'Edit Medicine Formulation')
@section('page-subtitle', 'Update Product Specs, Packaging, and Regulatory Approval Records')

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
                        <h5 class="fw-bold mb-0 text-dark">Edit Medicine Formulation</h5>
                        <small class="text-muted" style="font-size: 11px;">Update specifications for {{ $product->product_name }}</small>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('manufacturer.products.show', $product->id) }}" class="btn btn-sm btn-light border px-3 rounded-2 fw-semibold">
                            <i class="bi bi-eye me-1"></i> View
                        </a>
                        <a href="{{ route('manufacturer.products.index') }}" class="btn btn-sm btn-light border px-3 rounded-2 fw-semibold">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>

                <div class="card-body px-4 pt-2">
                    <form method="POST" action="{{ route('manufacturer.products.update', $product->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- SECTION 1: MEDICINE IDENTITY & CLASSIFICATION -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <i class="bi bi-capsule text-primary fs-5"></i>
                                <h6 class="fw-bold mb-0 text-dark">1. Medicine Identification & Categorization</h6>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" name="product_name" class="form-control @error('product_name') is-invalid @enderror" value="{{ old('product_name', $product->product_name) }}" required>
                                    @error('product_name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Generic Name <span class="text-danger">*</span></label>
                                    <input type="text" name="generic_name" class="form-control @error('generic_name') is-invalid @enderror" value="{{ old('generic_name', $product->generic_name) }}" required>
                                    @error('generic_name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Brand Name</label>
                                    <input type="text" name="brand_name" class="form-control" value="{{ old('brand_name', $product->brand_name) }}">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small text-dark">Medicine Category <span class="text-danger">*</span></label>
                                    <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                        @foreach (['Antibiotics', 'Analgesics & Antipyretics', 'Cardiovascular', 'Antidiabetic', 'Gastrointestinal', 'Respiratory', 'Antiviral', 'Dermatological', 'Vitamins & Minerals', 'Other'] as $cat)
                                            <option value="{{ $cat }}" {{ old('category', $product->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                    @error('category')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small text-dark">Dosage Form <span class="text-danger">*</span></label>
                                    <select name="dosage_form" class="form-select @error('dosage_form') is-invalid @enderror" required>
                                        @foreach (['Tablet', 'Capsule', 'Syrup / Liquid Suspension', 'Injection / Infusion', 'Ointment / Cream', 'Inhaler / Aerosol', 'Drops (Eye/Ear)'] as $form)
                                            <option value="{{ $form }}" {{ old('dosage_form', $product->dosage_form) == $form ? 'selected' : '' }}>{{ $form }}</option>
                                        @endforeach
                                    </select>
                                    @error('dosage_form')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small text-dark">Strength <span class="text-danger">*</span></label>
                                    <input type="text" name="strength" class="form-control @error('strength') is-invalid @enderror" value="{{ old('strength', $product->strength) }}" required>
                                    @error('strength')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small text-dark">Unit of Measurement <span class="text-danger">*</span></label>
                                    <select name="unit_of_measurement" class="form-select @error('unit_of_measurement') is-invalid @enderror" required>
                                        @foreach (['Strip (10 Tablets)', 'Strip (15 Tablets)', 'Box (100 Tablets)', 'Bottle (100ml)', 'Bottle (200ml)', 'Vial (10ml)', 'Ampoule', 'Tube (30g)'] as $uom)
                                            <option value="{{ $uom }}" {{ old('unit_of_measurement', $product->unit_of_measurement) == $uom ? 'selected' : '' }}>{{ $uom }}</option>
                                        @endforeach
                                    </select>
                                    @error('unit_of_measurement')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small text-dark">Composition / Active Ingredients</label>
                                    <textarea name="composition" class="form-control" rows="2">{{ old('composition', $product->composition) }}</textarea>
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
                                        <option value="Prescription (Rx)" {{ old('classification', $product->classification) == 'Prescription (Rx)' ? 'selected' : '' }}>Prescription (Rx)</option>
                                        <option value="Over The Counter (OTC)" {{ old('classification', $product->classification) == 'Over The Counter (OTC)' ? 'selected' : '' }}>Over The Counter (OTC)</option>
                                        <option value="Controlled Substance" {{ old('classification', $product->classification) == 'Controlled Substance' ? 'selected' : '' }}>Controlled Substance (Schedule X/H)</option>
                                    </select>
                                    @error('classification')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Regulatory Approval Number</label>
                                    <input type="text" name="regulatory_approval_number" class="form-control" value="{{ old('regulatory_approval_number', $product->regulatory_approval_number) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Product Registration Number</label>
                                    <input type="text" name="registration_number" class="form-control" value="{{ old('registration_number', $product->registration_number) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Manufacturer</label>
                                    <input type="text" name="manufacturer_name" class="form-control" value="{{ old('manufacturer_name', $product->manufacturer_name) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Storage Conditions</label>
                                    <input type="text" name="storage_conditions" class="form-control" value="{{ old('storage_conditions', $product->storage_conditions) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Shelf Life</label>
                                    <input type="text" name="shelf_life" class="form-control" value="{{ old('shelf_life', $product->shelf_life) }}">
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
                                    <input type="text" name="packaging_type" class="form-control" value="{{ old('packaging_type', $product->packaging_type) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Catalog Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active (In Production / Catalog)</option>
                                        <option value="under_review" {{ old('status', $product->status) == 'under_review' ? 'selected' : '' }}>Under Review / QA Validation</option>
                                        <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Inactive / Paused</option>
                                        <option value="discontinued" {{ old('status', $product->status) == 'discontinued' ? 'selected' : '' }}>Discontinued</option>
                                    </select>
                                    @error('status')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Product Image</label>
                                    <input type="file" name="product_image" class="form-control" accept="image/*">
                                    @if ($product->product_image)
                                        <div class="mt-2 d-flex align-items-center gap-2">
                                            <img src="{{ asset('storage/' . $product->product_image) }}" alt="Thumbnail" class="rounded object-fit-contain bg-light p-1" style="width: 44px; height: 44px; border: 1px solid #E2E8F0;">
                                            <small class="text-muted" style="font-size: 11px;">Current Image Saved</small>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small text-dark">Product Description & Clinical Indications</label>
                                    <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('manufacturer.products.index') }}" class="btn btn-light border px-4 fw-semibold rounded-3">
                                <i class="bi bi-x me-1"></i> Cancel
                            </a>
                            <button type="submit" class="btn text-white px-4 py-2.5 fw-bold rounded-3" style="background: #00BFA6; border: none; box-shadow: 0 4px 14px rgba(0, 191, 166, 0.35);">
                                <i class="bi bi-check-circle-fill me-1.5"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
