@extends('layouts.dashboard')

@section('title', 'Medicine Details | ' . $product->product_name)
@section('page-title', 'Medicine Specifications')
@section('page-subtitle', 'Formulation Dossier, Regulatory Approvals & Serialization Specs')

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
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-teal-subtle text-teal-custom px-3 py-1.5 rounded-pill fw-semibold" style="color: var(--smt-teal);">
                            {{ $product->category }}
                        </span>
                        <h5 class="fw-bold mb-0 text-dark">{{ $product->product_name }}</h5>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('manufacturer.products.edit', $product->id) }}" class="btn btn-sm btn-primary px-3 rounded-2 fw-semibold" style="background: var(--smt-navy); border: none;">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <a href="{{ route('manufacturer.products.index') }}" class="btn btn-sm btn-light border px-3 rounded-2 fw-semibold">
                            <i class="bi bi-arrow-left me-1"></i> Back to Catalog
                        </a>
                    </div>
                </div>

                <div class="card-body px-4 pt-2">
                    <div class="row g-4 mb-4">
                        <!-- PRODUCT IMAGE & BASIC SUMMARY -->
                        <div class="col-md-4 text-center">
                            <div class="p-3 bg-light rounded-4 mb-3 border">
                                @if ($product->product_image)
                                    <img src="{{ asset('storage/' . $product->product_image) }}" alt="{{ $product->product_name }}" class="img-fluid rounded-3 object-fit-contain" style="max-height: 220px;">
                                @else
                                    <div class="py-5 text-secondary">
                                        <i class="bi bi-capsule" style="font-size: 80px; opacity: 0.3;"></i>
                                        <div class="small mt-2">No product image uploaded</div>
                                    </div>
                                @endif
                            </div>

                            <div class="p-3 bg-light rounded-3 text-start">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Classification</small>
                                <strong class="fs-6 text-dark">{{ $product->classification }}</strong>
                                <hr class="my-2">
                                <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Status</small>
                                <span class="badge bg-success-subtle text-success px-2.5 py-1 rounded-pill text-capitalize">{{ str_replace('_', ' ', $product->status) }}</span>
                            </div>
                        </div>

                        <!-- SPECIFICATIONS GRID -->
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="p-3 bg-light rounded-3">
                                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Generic Name</small>
                                        <span class="fw-bold text-dark fs-6">{{ $product->generic_name }}</span>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="p-3 bg-light rounded-3">
                                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Brand Name</small>
                                        <span class="fw-bold text-dark fs-6">{{ $product->brand_name ?? 'N/A' }}</span>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="p-3 bg-light rounded-3">
                                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Dosage Form</small>
                                        <span class="fw-bold text-dark fs-6">{{ $product->dosage_form }}</span>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="p-3 bg-light rounded-3">
                                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Strength</small>
                                        <span class="fw-bold text-teal-custom fs-6" style="color: var(--smt-teal);">{{ $product->strength }}</span>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="p-3 bg-light rounded-3">
                                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Unit of Measurement</small>
                                        <span class="fw-bold text-dark fs-6">{{ $product->unit_of_measurement }}</span>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="p-3 bg-light rounded-3">
                                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Regulatory Approval Number</small>
                                        <span class="fw-medium text-dark">{{ $product->regulatory_approval_number ?? 'Pending Approval' }}</span>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="p-3 bg-light rounded-3">
                                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Product Registration Number</small>
                                        <span class="fw-medium text-dark">{{ $product->registration_number ?? 'N/A' }}</span>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="p-3 bg-light rounded-3">
                                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Packaging Type</small>
                                        <span class="fw-medium text-dark">{{ $product->packaging_type ?? 'Standard' }}</span>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="p-3 bg-light rounded-3">
                                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Shelf Life</small>
                                        <span class="fw-medium text-dark">{{ $product->shelf_life ?? '24 Months' }}</span>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="p-3 bg-light rounded-3">
                                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Storage Conditions</small>
                                        <span class="fw-medium text-dark">{{ $product->storage_conditions ?? 'Store in a cool, dry place.' }}</span>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="p-3 bg-light rounded-3">
                                        <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Active Ingredients / Formulation Composition</small>
                                        <p class="mb-0 text-dark small">{{ $product->composition ?? 'Standard therapeutic composition specified in registration filing.' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($product->description)
                        <div class="p-3 bg-light rounded-4 border">
                            <h6 class="fw-bold mb-2 text-dark small text-uppercase">Clinical Indications & Product Overview</h6>
                            <p class="mb-0 small text-muted">{{ $product->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
