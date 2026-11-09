@extends('layouts.manufacturer')

@section('title', 'Medicine & Product Catalog | SmartMedTrack')
@section('page-title', 'Medicine / Product Catalog')
@section('page-subtitle', 'Manage pharmaceutical formulations, packaging and regulatory approvals')

@push('styles')
    <style>
        .product-catalog {
            --pc-card: var(--smt-card-bg, #fff);
            --pc-text: var(--smt-text-dark, #172b4d);
            --pc-muted: var(--smt-text-muted, #718096);
            --pc-border: var(--smt-card-border, #e4eaf2);
            --pc-soft: var(--smt-soft-bg, #f7fafc);
            --pc-teal: var(--smt-teal, #0d9488);
            color: var(--pc-text);
        }

        .product-catalog .catalog-hero {
            position: relative;
            overflow: hidden;
            padding: 26px;
            margin-bottom: 22px;
            border-radius: 20px;
            background: linear-gradient(120deg, #10213d 0%, #16445a 58%, #087f70 100%);
            box-shadow: 0 12px 28px rgba(16, 33, 61, .12);
        }

        .product-catalog .catalog-hero:after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            right: -65px;
            top: -110px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            box-shadow: 0 0 0 26px rgba(255,255,255,.025), 0 0 0 54px rgba(255,255,255,.02);
            pointer-events: none;
        }

        .product-catalog .hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        .product-catalog .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 10px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 999px;
            background: rgba(255,255,255,.1);
            color: #d4fff5;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .07em;
            text-transform: uppercase;
        }

        .product-catalog .hero-title {
            color: #fff;
            font-size: clamp(22px, 3vw, 29px);
            font-weight: 850;
            letter-spacing: -.7px;
            margin: 12px 0 7px;
        }

        .product-catalog .hero-description {
            max-width: 660px;
            color: rgba(255,255,255,.78);
            font-size: 13px;
            line-height: 1.65;
            margin: 0;
        }

        .product-catalog .hero-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 16px;
            border-radius: 11px;
            border: 1px solid #6ce8d7;
            background: #68e2d1;
            color: #073b3a;
            font-size: 12px;
            font-weight: 850;
            text-decoration: none;
            white-space: nowrap;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .product-catalog .hero-action:hover {
            color: #073b3a;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,.15);
        }

        .product-catalog .catalog-kpi {
            height: 100%;
            padding: 20px;
            border: 1px solid var(--pc-border);
            border-radius: 17px;
            background: var(--pc-card);
            box-shadow: 0 5px 22px rgba(20,40,75,.04);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .product-catalog .catalog-kpi:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 26px rgba(20,40,75,.08);
        }

        .product-catalog .kpi-head,
        .product-catalog .kpi-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .product-catalog .kpi-label {
            color: var(--pc-muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .065em;
            text-transform: uppercase;
        }

        .product-catalog .kpi-icon {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            border-radius: 13px;
            font-size: 18px;
        }

        .product-catalog .icon-teal { background: #dcf8f2; color: #087f70; }
        .product-catalog .icon-blue { background: #e6efff; color: #315fc4; }
        .product-catalog .icon-amber { background: #fff1d6; color: #a96b00; }
        .product-catalog .icon-green { background: #e5f8ee; color: #16834b; }

        .product-catalog .kpi-value {
            color: var(--pc-text);
            font-size: 32px;
            line-height: 1.1;
            font-weight: 850;
            letter-spacing: -1px;
            margin: 17px 0 15px;
        }

        .product-catalog .kpi-foot {
            justify-content: flex-start;
            flex-wrap: wrap;
            padding-top: 12px;
            border-top: 1px solid var(--pc-border);
        }

        .product-catalog .kpi-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 800;
        }

        .product-catalog .kpi-pill:before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .product-catalog .pill-teal { background: #e0f7f2; color: #087f70; }
        .product-catalog .pill-blue { background: #e8efff; color: #315fc4; }
        .product-catalog .pill-amber { background: #fff3d9; color: #986400; }
        .product-catalog .kpi-caption { color: var(--pc-muted); font-size: 10px; }

        .product-catalog .catalog-panel {
            border: 1px solid var(--pc-border);
            border-radius: 18px;
            overflow: hidden;
            background: var(--pc-card);
            box-shadow: 0 6px 24px rgba(20,40,75,.045);
        }

        .product-catalog .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            padding: 21px 24px;
            border-bottom: 1px solid var(--pc-border);
        }

        .product-catalog .panel-title {
            margin: 0;
            color: var(--pc-text);
            font-size: 15px;
            font-weight: 850;
        }

        .product-catalog .panel-subtitle {
            margin: 5px 0 0;
            color: var(--pc-muted);
            font-size: 11px;
            line-height: 1.5;
        }

        .product-catalog .catalog-count {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 10px;
            border: 1px solid var(--pc-border);
            border-radius: 9px;
            color: var(--pc-muted);
            background: var(--pc-soft);
            font-size: 11px;
            font-weight: 750;
        }

        .product-catalog .table-responsive {
            background: var(--pc-card);
            width: 100%;
            overflow-x: auto;
        }

        .product-catalog .catalog-table {
            width: 100%;
            margin: 0;
            color: var(--pc-text);
            --bs-table-bg: transparent;
            --bs-table-color: var(--pc-text);
            --bs-table-hover-bg: var(--pc-soft);
            --bs-table-hover-color: var(--pc-text);
            --bs-table-border-color: var(--pc-border);
        }

        .product-catalog .catalog-table thead th {
            padding: 8px 8px;
            background: var(--pc-soft);
            color: var(--pc-muted);
            border-bottom: 1px solid var(--pc-border);
            font-size: 8.5px;
            font-weight: 850;
            letter-spacing: .05em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .product-catalog .catalog-table tbody td {
            padding: 8px 8px;
            border-color: var(--pc-border);
            vertical-align: middle;
            font-size: 11px;
        }

        .product-catalog .catalog-table tbody tr:last-child td { border-bottom: 0; }

        .product-catalog .product-identity {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .product-catalog .product-image,
        .product-catalog .product-image-fallback {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            border: 1px solid var(--pc-border);
            border-radius: 9px;
            background: var(--pc-soft);
            object-fit: contain;
            padding: 2px;
        }

        .product-catalog .product-image-fallback {
            display: grid;
            place-items: center;
            color: var(--pc-teal);
            background: rgba(13,148,136,.09);
            font-size: 19px;
        }

        .product-catalog .product-name {
            color: var(--pc-text);
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
        }

        .product-catalog .product-name:hover { color: var(--pc-teal); }
        .product-catalog .brand-name,
        .product-catalog .cell-muted { color: var(--pc-muted); font-size: 10px; margin-top: 4px; }
        .product-catalog .generic-name { color: var(--pc-text); font-weight: 650; }
        .product-catalog .table-tag {
            display: inline-flex;
            align-items: center;
            padding: 3px 7px;
            border: 1px solid var(--pc-border);
            border-radius: 999px;
            background: var(--pc-soft);
            color: var(--pc-text);
            font-size: 10px;
            font-weight: 750;
            white-space: nowrap;
        }

        .product-catalog .status-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border-radius: 999px;
            padding: 4px 8px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .product-catalog .status-tag:before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        .product-catalog .status-active,
        .product-catalog .class-otc { background: #e5f8ee; color: #16834b; }
        .product-catalog .status-review { background: #fff3d9; color: #986400; }
        .product-catalog .status-inactive { background: var(--pc-soft); color: var(--pc-muted); }
        .product-catalog .status-discontinued,
        .product-catalog .class-controlled { background: #ffebeb; color: #c53737; }
        .product-catalog .class-rx { background: #e8efff; color: #315fc4; }

        .product-catalog .action-group {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 4px;
            flex-wrap: nowrap;
        }

        .product-catalog .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            min-height: 28px;
            padding: 4px 7px;
            border: 1px solid var(--pc-border);
            border-radius: 7px;
            background: var(--pc-card);
            color: var(--pc-text);
            font-size: 10px;
            font-weight: 800;
            text-decoration: none;
            transition: .15s ease;
            white-space: nowrap;
        }

        .product-catalog .action-btn:hover { background: var(--pc-soft); color: var(--pc-text); border-color: #a7b6c8; }
        .product-catalog .action-view { color: var(--pc-teal); }
        .product-catalog .action-delete { color: #c53737; }
        .product-catalog .action-delete:hover { background: #ffebeb; border-color: #ffd0d0; color: #c53737; }

        .product-catalog .pagination-wrap {
            padding: 15px 22px;
            border-top: 1px solid var(--pc-border);
            background: var(--pc-card);
        }

        .product-catalog .pagination-wrap nav { display: flex; justify-content: flex-end; }
        .product-catalog .pagination { margin-bottom: 0; }

        .product-catalog .empty-state {
            padding: 52px 22px;
            text-align: center;
            color: var(--pc-muted);
        }

        .product-catalog .empty-icon {
            width: 64px;
            height: 64px;
            display: grid;
            place-items: center;
            margin: 0 auto 16px;
            border-radius: 20px;
            background: rgba(13,148,136,.1);
            color: var(--pc-teal);
            font-size: 27px;
        }

        .product-catalog .empty-title { color: var(--pc-text); font-size: 16px; font-weight: 850; }

        html[data-theme="dark"] .product-catalog,
        body[data-theme="dark"] .product-catalog,
        body.dark-theme .product-catalog,
        body.dark-mode .product-catalog,
        body.dark .product-catalog,
        [data-bs-theme="dark"] .product-catalog {
            --pc-card: var(--smt-card-bg, #10213D);
            --pc-text: var(--smt-text-dark, #F8FAFC);
            --pc-muted: var(--smt-text-muted, #94A3B8);
            --pc-border: var(--smt-card-border, rgba(255, 255, 255, 0.09));
            --pc-soft: rgba(255, 255, 255, 0.05);
            --pc-teal: var(--smt-teal, #2dd4bf);
        }

        body.dark-theme .product-catalog .table-tag {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.12);
            color: #F8FAFC;
        }

        body.dark-theme .product-catalog .action-btn {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.12);
            color: #E2E8F0;
        }

        body.dark-theme .product-catalog .action-btn:hover {
            background: rgba(13, 148, 136, 0.2);
            border-color: rgba(13, 148, 136, 0.4);
            color: #2dd4bf;
        }

        body.dark-theme .product-catalog .status-active,
        body.dark-theme .product-catalog .class-otc { background: rgba(22, 131, 75, 0.22); color: #34d399; }
        body.dark-theme .product-catalog .status-review { background: rgba(152, 100, 0, 0.22); color: #fbbf24; }
        body.dark-theme .product-catalog .status-inactive { background: rgba(255, 255, 255, 0.08); color: #94A3B8; }
        body.dark-theme .product-catalog .status-discontinued,
        body.dark-theme .product-catalog .class-controlled { background: rgba(197, 55, 55, 0.22); color: #f87171; }
        body.dark-theme .product-catalog .class-rx { background: rgba(49, 95, 196, 0.22); color: #60a5fa; }

        html[data-theme="dark"] .product-catalog .icon-teal,
        body[data-theme="dark"] .product-catalog .icon-teal,
        body.dark-theme .product-catalog .icon-teal,
        body.dark-mode .product-catalog .icon-teal,
        body.dark .product-catalog .icon-teal,
        [data-bs-theme="dark"] .product-catalog .icon-teal { background: #123d3a; color: #72e6d3; }

        html[data-theme="dark"] .product-catalog .icon-blue,
        body[data-theme="dark"] .product-catalog .icon-blue,
        body.dark-theme .product-catalog .icon-blue,
        body.dark-mode .product-catalog .icon-blue,
        body.dark .product-catalog .icon-blue,
        [data-bs-theme="dark"] .product-catalog .icon-blue { background: #1b3154; color: #a8c3ff; }

        html[data-theme="dark"] .product-catalog .icon-amber,
        body[data-theme="dark"] .product-catalog .icon-amber,
        body.dark-theme .product-catalog .icon-amber,
        body.dark-mode .product-catalog .icon-amber,
        body.dark .product-catalog .icon-amber,
        [data-bs-theme="dark"] .product-catalog .icon-amber { background: #45351b; color: #ffd48a; }

        @media (max-width: 767px) {
            .product-catalog .catalog-hero { padding: 21px; }
            .product-catalog .catalog-kpi { padding: 17px; }
            .product-catalog .panel-head { padding: 18px; }
            .product-catalog .hero-action { width: 100%; }
            .product-catalog .action-group { min-width: 145px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .product-catalog .catalog-kpi,
            .product-catalog .hero-action,
            .product-catalog .action-btn { transition: none; }
            .product-catalog .catalog-kpi:hover,
            .product-catalog .hero-action:hover { transform: none; }
        }
    </style>
@endpush

@section('content')
    <div class="product-catalog">

        {{-- Page introduction --}}
        <section class="catalog-hero">
            <div class="hero-content">
                <div>
                    <span class="hero-eyebrow"><i class="bi bi-capsule"></i> Product intelligence</span>
                    <h2 class="hero-title">Medicine & formulation catalog</h2>
                    <p class="hero-description">
                        Manage product identities, dosage forms, strengths, packaging details and regulatory classifications from one organized workspace.
                    </p>
                </div>
                <a href="{{ route('manufacturer.products.create') }}" class="hero-action">
                    <i class="bi bi-plus-circle"></i> Add new product
                </a>
            </div>
        </section>

        {{-- Summary cards --}}
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <article class="catalog-kpi">
                    <div class="kpi-head">
                        <span class="kpi-label">Total formulations</span>
                        <span class="kpi-icon icon-teal"><i class="bi bi-capsule"></i></span>
                    </div>
                    <div class="kpi-value">{{ number_format($totalProducts) }}</div>
                    <div class="kpi-foot">
                        <span class="kpi-pill pill-teal">Catalog</span>
                        <span class="kpi-caption">Registered formulas</span>
                    </div>
                </article>
            </div>

            <div class="col-sm-6 col-xl-3">
                <article class="catalog-kpi">
                    <div class="kpi-head">
                        <span class="kpi-label">Active in production</span>
                        <span class="kpi-icon icon-green"><i class="bi bi-check-circle"></i></span>
                    </div>
                    <div class="kpi-value" style="color:#10b981">{{ number_format($activeProducts) }}</div>
                    <div class="kpi-foot">
                        <span class="kpi-pill pill-teal">Active</span>
                        <span class="kpi-caption">Certified batches</span>
                    </div>
                </article>
            </div>

            <div class="col-sm-6 col-xl-3">
                <article class="catalog-kpi">
                    <div class="kpi-head">
                        <span class="kpi-label">Prescription (Rx)</span>
                        <span class="kpi-icon icon-blue"><i class="bi bi-prescription2"></i></span>
                    </div>
                    <div class="kpi-value" style="color:#4778db">{{ number_format($prescriptionProducts) }}</div>
                    <div class="kpi-foot">
                        <span class="kpi-pill pill-blue">Controlled</span>
                        <span class="kpi-caption">Rx formulations</span>
                    </div>
                </article>
            </div>

            <div class="col-sm-6 col-xl-3">
                <article class="catalog-kpi">
                    <div class="kpi-head">
                        <span class="kpi-label">OTC medicines</span>
                        <span class="kpi-icon icon-amber"><i class="bi bi-shield-plus"></i></span>
                    </div>
                    <div class="kpi-value" style="color:#d99516">{{ number_format($otcProducts) }}</div>
                    <div class="kpi-foot">
                        <span class="kpi-pill pill-amber">General sale</span>
                        <span class="kpi-caption">Over the counter</span>
                    </div>
                </article>
            </div>
        </div>

        {{-- Product catalog --}}
        <section class="catalog-panel">
            <header class="panel-head">
                <div>
                    <h5 class="panel-title">Manufactured products</h5>
                    <p class="panel-subtitle">Formulations, dosage lines and regulatory profiles registered under your license.</p>
                </div>
                <span class="catalog-count">
                    <i class="bi bi-collection"></i> {{ $products->total() }} product(s)
                </span>
            </header>

            @if($products->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle catalog-table">
                        <thead>
                            <tr>
                                <th class="ps-4">Product / formulation</th>
                                <th>Generic name</th>
                                <th>Category</th>
                                <th>Dosage & strength</th>
                                <th>Classification</th>
                                <th>Packaging / UOM</th>
                                <th>Status</th>
                                <th class="pe-4 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($products as $product)
                            @php
                                $productStatus = strtolower($product->status ?? 'unknown');
                                $statusClass = match ($productStatus) {
                                    'active' => 'status-active',
                                    'under_review' => 'status-review',
                                    'inactive' => 'status-inactive',
                                    default => 'status-discontinued',
                                };

                                $classification = $product->classification ?? '';
                                $classificationClass = match ($classification) {
                                    'Prescription (Rx)' => 'class-rx',
                                    'Over The Counter (OTC)' => 'class-otc',
                                    default => 'class-controlled',
                                };

                                $classificationLabel = match ($classification) {
                                    'Prescription (Rx)' => 'Rx only',
                                    'Over The Counter (OTC)' => 'OTC',
                                    default => $classification ?: 'Controlled',
                                };
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="product-identity">
                                        @if($product->product_image)
                                            <img
                                                src="{{ asset('storage/' . $product->product_image) }}"
                                                alt="{{ $product->product_name }}"
                                                class="product-image">
                                        @else
                                            <span class="product-image-fallback">
                                                <i class="bi bi-capsule"></i>
                                            </span>
                                        @endif

                                        <div>
                                            <a href="{{ route('manufacturer.products.show', $product->id) }}"
                                               class="product-name">
                                                {{ $product->product_name }}
                                            </a>
                                            @if($product->brand_name)
                                                <div class="brand-name">Brand: {{ $product->brand_name }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td><span class="generic-name">{{ $product->generic_name ?: '—' }}</span></td>

                                <td>
                                    <span class="table-tag">{{ $product->category ?: 'Uncategorized' }}</span>
                                </td>

                                <td>
                                    <div class="generic-name">{{ $product->dosage_form ?: '—' }}</div>
                                    <div class="cell-muted">{{ $product->strength ?: 'Strength not specified' }}</div>
                                </td>

                                <td>
                                    <span class="status-tag {{ $classificationClass }}">
                                        {{ $classificationLabel }}
                                    </span>
                                </td>

                                <td>
                                    <div class="generic-name">{{ $product->unit_of_measurement ?: '—' }}</div>
                                    @if($product->packaging_type)
                                        <div class="cell-muted">{{ $product->packaging_type }}</div>
                                    @endif
                                </td>

                                <td>
                                    <span class="status-tag {{ $statusClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $productStatus)) }}
                                    </span>
                                </td>

                                <td class="pe-4 text-end">
                                    <div class="action-group">
                                        <a href="{{ route('manufacturer.products.show', $product->id) }}"
                                           class="action-btn action-view" title="View medicine details">
                                            <i class="bi bi-eye"></i><span>View</span>
                                        </a>
                                        <a href="{{ route('manufacturer.products.edit', $product->id) }}"
                                           class="action-btn" title="Edit medicine details">
                                            <i class="bi bi-pencil-square"></i><span>Edit</span>
                                        </a>
                                        <form method="POST"
                                              action="{{ route('manufacturer.products.destroy', $product->id) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this medicine product?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn action-delete" title="Delete medicine">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                @if($products->hasPages())
                    <footer class="pagination-wrap">
                        {{ $products->links() }}
                    </footer>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-icon"><i class="bi bi-capsule"></i></div>
                    <h5 class="empty-title">No medicines registered yet</h5>
                    <p class="small mb-4">
                        Start creating your manufactured medicine lines, strengths, dosage forms and regulatory details.
                    </p>
                    <a href="{{ route('manufacturer.products.create') }}" class="hero-action">
                        <i class="bi bi-plus-circle"></i> Add your first medicine
                    </a>
                </div>
            @endif
        </section>
    </div>
@endsection
