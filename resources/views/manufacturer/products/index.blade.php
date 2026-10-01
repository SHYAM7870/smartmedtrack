@extends('layouts.dashboard')

@section('title', 'Medicine & Product Catalog | SmartMedTrack')
@section('page-title', 'Medicine / Product Catalog')
@section('page-subtitle', 'Manage Pharmaceutical Formulations, Packaging & Regulatory Approvals')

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
    @if (session('success_message'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm" role="alert" style="background: rgba(16, 185, 129, 0.12); color: #065F46; border-left: 4px solid #10B981 !important;">
            <i class="bi bi-check-circle-fill me-2"></i> <strong>Success!</strong> {{ session('success_message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('info_message'))
        <div class="alert alert-info alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i> {{ session('info_message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- SUMMARY CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-teal">
                <div class="kpi-header">
                    <span class="kpi-title">Total Formulations</span>
                    <div class="kpi-icon-wrap icon-tile-teal">
                        <i class="bi bi-capsule"></i>
                    </div>
                </div>
                <div class="kpi-value text-dark" style="color: var(--smt-text-dark) !important;">{{ $totalProducts }}</div>
                <div class="kpi-footer">
                    <span class="badge badge-verified kpi-pill">
                        <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                        Catalog
                    </span>
                    <small class="text-muted" style="font-size: 11px;">Registered Formulas</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-teal">
                <div class="kpi-header">
                    <span class="kpi-title">Active in Production</span>
                    <div class="kpi-icon-wrap icon-tile-teal">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
                <div class="kpi-value text-success" style="color: #10B981 !important;">{{ $activeProducts }}</div>
                <div class="kpi-footer">
                    <span class="badge badge-verified kpi-pill">
                        <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                        Active
                    </span>
                    <small class="text-muted" style="font-size: 11px;">Certified Batches</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-blue">
                <div class="kpi-header">
                    <span class="kpi-title">Prescription (Rx)</span>
                    <div class="kpi-icon-wrap icon-tile-blue">
                        <i class="bi bi-prescription2"></i>
                    </div>
                </div>
                <div class="kpi-value text-primary">{{ $prescriptionProducts }}</div>
                <div class="kpi-footer">
                    <span class="badge badge-review kpi-pill">
                        <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                        Controlled
                    </span>
                    <small class="text-muted" style="font-size: 11px;">Rx Formulations</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card kpi-amber">
                <div class="kpi-header">
                    <span class="kpi-title">OTC Medicines</span>
                    <div class="kpi-icon-wrap icon-tile-warning">
                        <i class="bi bi-shield-plus"></i>
                    </div>
                </div>
                <div class="kpi-value text-warning">{{ $otcProducts }}</div>
                <div class="kpi-footer">
                    <span class="badge badge-pending kpi-pill">
                        <span style="width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: inline-block;"></span>
                        General Sale
                    </span>
                    <small class="text-muted" style="font-size: 11px;">Over-The-Counter</small>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN PRODUCT CATALOG CARD -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
            <div>
                <h6 class="fw-bold mb-0 text-dark">Manufactured Products Catalog</h6>
                <small class="text-muted" style="font-size: 11px;">Medicines produced and serialized under your manufacturer license</small>
            </div>
            <a href="{{ route('manufacturer.products.create') }}" class="btn text-white px-3.5 py-2 rounded-3 fw-bold" style="background: #00BFA6; border: none; box-shadow: 0 4px 12px rgba(0, 191, 166, 0.25);">
                <i class="bi bi-plus-circle me-1.5"></i> Add New Product
            </a>
        </div>

        @if ($products->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-muted small text-uppercase" style="font-size: 10px;">
                        <tr>
                            <th class="ps-4">Product / Formulation</th>
                            <th>Generic Name</th>
                            <th>Category</th>
                            <th>Dosage & Strength</th>
                            <th>Classification</th>
                            <th>Packaging / UOM</th>
                            <th>Status</th>
                            <th class="pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach ($products as $p)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        @if ($p->product_image)
                                            <img src="{{ asset('storage/' . $p->product_image) }}" alt="{{ $p->product_name }}" class="rounded-2 object-fit-contain bg-light p-1" style="width: 38px; height: 38px; border: 1px solid #E2E8F0;">
                                        @else
                                            <div class="rounded-2 bg-light text-secondary d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; border: 1px solid #E2E8F0;">
                                                <i class="bi bi-capsule"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <a href="{{ route('manufacturer.products.show', $p->id) }}" class="fw-bold text-dark text-decoration-none">
                                                {{ $p->product_name }}
                                            </a>
                                            @if ($p->brand_name)
                                                <small class="d-block text-muted" style="font-size: 10px;">Brand: {{ $p->brand_name }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-secondary">{{ $p->generic_name }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">{{ $p->category }}</span>
                                </td>
                                <td>
                                    <strong class="text-dark">{{ $p->dosage_form }}</strong>
                                    <small class="d-block text-muted">{{ $p->strength }}</small>
                                </td>
                                <td>
                                    @if ($p->classification === 'Prescription (Rx)')
                                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1">Rx Only</span>
                                    @elseif ($p->classification === 'Over The Counter (OTC)')
                                        <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1">OTC</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1">Controlled</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted">{{ $p->unit_of_measurement }}</span>
                                    @if ($p->packaging_type)
                                        <small class="d-block text-muted" style="font-size: 10px;">{{ $p->packaging_type }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if ($p->status === 'active')
                                        <span class="badge bg-success-subtle text-success rounded-pill px-2 py-0.5">Active</span>
                                    @elseif ($p->status === 'under_review')
                                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-0.5">Under Review</span>
                                    @elseif ($p->status === 'inactive')
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-0.5">Inactive</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-0.5">Discontinued</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('manufacturer.products.show', $p->id) }}" class="btn btn-sm btn-light border px-2.5 py-1 text-primary" title="View Medicine Details">
                                            <i class="bi bi-eye-fill"></i> View
                                        </a>
                                        <a href="{{ route('manufacturer.products.edit', $p->id) }}" class="btn btn-sm btn-light border px-2.5 py-1 text-dark" title="Edit Medicine Details">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form method="POST" action="{{ route('manufacturer.products.destroy', $p->id) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this medicine product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" title="Delete Medicine">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="card-footer bg-white py-3 px-4 border-top-0">
                    {{ $products->links() }}
                </div>
            @endif
        @else
            <div class="card-body text-center py-5">
                <div style="width: 64px; height: 64px; background: rgba(0, 191, 166, 0.12); color: #00BFA6; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 28px;" class="mb-3">
                    <i class="bi bi-capsule"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">No Medicines Registered Yet</h5>
                <p class="text-muted small mb-4">Start creating your manufactured medicine lines, strengths, dosage forms, and regulatory details.</p>
                <a href="{{ route('manufacturer.products.create') }}" class="btn text-white px-4 py-2.5 fw-bold rounded-3" style="background: #00BFA6; border: none; box-shadow: 0 4px 14px rgba(0, 191, 166, 0.3);">
                    <i class="bi bi-plus-circle me-1.5"></i> Add Your First Medicine
                </a>
            </div>
        @endif
    </div>
@endsection
