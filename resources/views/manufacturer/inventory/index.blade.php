@extends('layouts.manufacturer')

@section('title', 'Inventory Stock & Reservations | SmartMedTrack')
@section('page-title', 'Inventory & Stock Surveillance')
@section('page-subtitle', 'Real-time stock balances, warehouse locations, free vs reserved allocations, and material reservations')

@push('styles')
    <style>
    /* SmartMedTrack Inventory — styles are scoped to avoid changing the shared layout. */
    .inventory-page {
        --inv-accent: #0d9488;
        --inv-accent-dark: #0f766e;
        --inv-ink: #102a43;
        --inv-muted: #64748b;
        --inv-border: var(--smt-card-border, #e2e8f0);
        --inv-surface: var(--smt-card-bg, #ffffff);
        --inv-soft: rgba(13, 148, 136, .08);
        color: var(--smt-text-dark, #102a43);
    }
    .inventory-page .inv-hero {
        position: relative; overflow: hidden; border-radius: 24px;
        padding: clamp(1.25rem, 3vw, 2rem);
        color: #fff;
        background: radial-gradient(circle at 88% 15%, rgba(45,212,191,.28), transparent 28%),
                    linear-gradient(125deg, #0b1f33 0%, #103b4a 55%, #0d766e 100%);
        box-shadow: 0 16px 38px rgba(15, 42, 67, .16);
    }
    .inventory-page .inv-hero::after {
        content: ""; position: absolute; width: 220px; height: 220px; right: -65px; bottom: -130px;
        border: 1px solid rgba(255,255,255,.18); border-radius: 50%;
        box-shadow: 0 0 0 24px rgba(255,255,255,.035), 0 0 0 50px rgba(255,255,255,.025);
        pointer-events: none;
    }
    .inventory-page .inv-eyebrow {
        display: inline-flex; align-items: center; gap: .45rem; padding: .4rem .7rem;
        border: 1px solid rgba(255,255,255,.2); border-radius: 999px;
        background: rgba(255,255,255,.08); color: #ccfbf1;
        font-size: .72rem; font-weight: 800; letter-spacing: .09em; text-transform: uppercase;
    }
    .inventory-page .inv-hero h2 { color: #fff; font-weight: 800; letter-spacing: -.035em; }
    .inventory-page .inv-hero p { color: rgba(255,255,255,.72); max-width: 690px; }
    .inventory-page .inv-hero-icon {
        display: grid; place-items: center; width: 62px; height: 62px; flex: 0 0 62px;
        border: 1px solid rgba(255,255,255,.2); border-radius: 19px;
        background: rgba(255,255,255,.1); color: #99f6e4; font-size: 1.7rem;
    }
    .inventory-page .inv-btn-primary {
        display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
        padding: .72rem 1rem; border: 1px solid transparent; border-radius: 12px;
        background: #5eead4; color: #073b3a; font-weight: 800; text-decoration: none;
        transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
    }
    .inventory-page .inv-btn-primary:hover { background: #99f6e4; color: #073b3a; transform: translateY(-1px); box-shadow: 0 8px 18px rgba(0,0,0,.12); }
    .inventory-page .inv-btn-ghost {
        display: inline-flex; align-items: center; justify-content: center; gap: .45rem;
        padding: .68rem .9rem; border: 1px solid rgba(255,255,255,.25); border-radius: 12px;
        background: rgba(255,255,255,.07); color: #fff; font-weight: 700; text-decoration: none;
    }
    .inventory-page .inv-btn-ghost:hover { background: rgba(255,255,255,.14); color: #fff; }
    .inventory-page .inv-metric {
        height: 100%; min-height: 142px; padding: 1rem 1.05rem; border-radius: 18px;
        border: 1px solid var(--inv-border); background: var(--inv-surface);
        box-shadow: 0 5px 18px rgba(15, 23, 42, .035); transition: transform .2s ease, box-shadow .2s ease;
    }
    .inventory-page .inv-metric:hover { transform: translateY(-3px); box-shadow: 0 12px 26px rgba(15,23,42,.08); }
    .inventory-page .inv-metric-top { display:flex; align-items:center; justify-content:space-between; gap:.5rem; }
    .inventory-page .inv-metric-label { color: var(--inv-muted); font-size: .76rem; font-weight: 800; letter-spacing: .035em; }
    .inventory-page .inv-metric-icon { display:grid; place-items:center; width:38px; height:38px; border-radius:12px; font-size:1.1rem; }
    .inventory-page .inv-metric-value { margin:.65rem 0 .1rem; color: var(--smt-text-dark, #102a43); font-size: clamp(1.45rem, 2vw, 1.9rem); font-weight: 850; letter-spacing:-.04em; line-height:1.1; overflow-wrap:anywhere; }
    .inventory-page .inv-metric-note { color:var(--inv-muted); font-size:.72rem; }
    .inventory-page .tone-teal .inv-metric-icon { background:rgba(13,148,136,.12); color:#0d9488; }
    .inventory-page .tone-green .inv-metric-icon { background:rgba(16,185,129,.12); color:#059669; }
    .inventory-page .tone-amber .inv-metric-icon { background:rgba(245,158,11,.14); color:#d97706; }
    .inventory-page .tone-purple .inv-metric-icon { background:rgba(139,92,246,.13); color:#8b5cf6; }
    .inventory-page .tone-red .inv-metric-icon { background:rgba(239,68,68,.12); color:#dc2626; }
    .inventory-page .tone-slate .inv-metric-icon { background:rgba(100,116,139,.13); color:#64748b; }
    .inventory-page .inv-panel {
        overflow: hidden; border: 1px solid var(--inv-border); border-radius: 20px;
        background: var(--inv-surface); box-shadow: 0 8px 24px rgba(15,23,42,.045);
    }
    .inventory-page .inv-panel-head { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem; padding:1.2rem 1.35rem; border-bottom:1px solid var(--inv-border); }
    .inventory-page .inv-panel-title { margin:0; color:var(--smt-text-dark, #102a43); font-size:1rem; font-weight:850; }
    .inventory-page .inv-panel-subtitle { margin:.25rem 0 0; color:var(--inv-muted); font-size:.78rem; }
    .inventory-page .inv-search { position:relative; min-width:min(100%, 260px); }
    .inventory-page .inv-search i { position:absolute; left:.8rem; top:50%; transform:translateY(-50%); color:var(--inv-muted); }
    .inventory-page .inv-search input { min-height:42px; padding-left:2.35rem; border-radius:11px; border:1px solid var(--inv-border); background:var(--inv-surface); color:var(--smt-text-dark, #102a43); }
    .inventory-page .inv-search input:focus { border-color:#14b8a6; box-shadow:0 0 0 .2rem rgba(20,184,166,.13); }
    .inventory-page .inv-tabs { display:flex; flex-wrap:wrap; gap:.55rem; padding:.4rem; border:1px solid var(--inv-border); border-radius:15px; background:var(--inv-surface); }
    .inventory-page .inv-tabs .nav-link { display:flex; align-items:center; gap:.5rem; padding:.72rem .95rem; border-radius:11px; color:var(--inv-muted); font-size:.83rem; font-weight:800; }
    .inventory-page .inv-tabs .nav-link:hover { background:var(--inv-soft); color:var(--inv-accent-dark); }
    .inventory-page .inv-tabs .nav-link.active { background:linear-gradient(135deg,#0f766e,#0d9488); color:#fff; box-shadow:0 5px 14px rgba(13,148,136,.2); }
    .inventory-page .inv-count { display:inline-grid; place-items:center; min-width:23px; height:23px; padding:0 .35rem; border-radius:7px; background:rgba(100,116,139,.12); font-size:.7rem; }
    .inventory-page .nav-link.active .inv-count { background:rgba(255,255,255,.18); }
    .inventory-page .inv-table-wrap { overflow-x:auto; width:100%; }
    .inventory-page .inv-table { width:100%; margin:0; color:var(--smt-text-dark, #102a43); border-collapse:separate; border-spacing:0; }
    .inventory-page .inv-table thead th { padding:.75rem .65rem; background:rgba(13,148,136,.055); color:var(--inv-muted); border-bottom:1px solid var(--inv-border); font-size:.66rem; font-weight:850; letter-spacing:.05em; text-transform:uppercase; white-space:nowrap; }
    .inventory-page .inv-table tbody td { padding:.75rem .65rem; border-bottom:1px solid var(--inv-border); vertical-align:middle; font-size:.8rem; }
    .inventory-page .inv-table tbody tr:last-child td { border-bottom:0; }
    .inventory-page .inv-table tbody tr { transition:background .15s ease; }
    .inventory-page .inv-table tbody tr:hover { background:rgba(13,148,136,.035); }
    .inventory-page .inv-table .first-col { padding-left:1.35rem; }
    .inventory-page .inv-table .last-col { padding-right:1.35rem; }
    .inventory-page .inv-primary-text { color:var(--smt-text-dark, #102a43); font-weight:800; text-decoration:none; }
    .inventory-page .inv-primary-text:hover { color:var(--inv-accent); }
    .inventory-page .inv-secondary-text { display:block; margin-top:.25rem; color:var(--inv-muted); font-size:.72rem; }
    .inventory-page .inv-code { display:inline-flex; max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; padding:.28rem .45rem; border:1px solid var(--inv-border); border-radius:7px; background:rgba(100,116,139,.07); color:var(--smt-text-dark, #102a43); font-family:ui-monospace,SFMono-Regular,Menlo,monospace; font-size:.72rem; }
    .inventory-page .inv-pill { display:inline-flex; align-items:center; gap:.35rem; padding:.35rem .58rem; border-radius:999px; font-size:.69rem; font-weight:800; white-space:nowrap; }
    .inventory-page .pill-green { color:#047857; background:rgba(16,185,129,.13); }
    .inventory-page .pill-amber { color:#92400e; background:rgba(245,158,11,.17); }
    .inventory-page .pill-red { color:#b91c1c; background:rgba(239,68,68,.12); }
    .inventory-page .pill-blue { color:#1d4ed8; background:rgba(59,130,246,.12); }
    .inventory-page .pill-purple { color:#6d28d9; background:rgba(139,92,246,.13); }
    .inventory-page .pill-slate { color:#475569; background:rgba(100,116,139,.13); }
    .inventory-page .inv-qty { color:var(--smt-text-dark, #102a43); font-weight:850; font-variant-numeric:tabular-nums; }
    .inventory-page .inv-qty-free { color:#059669; font-weight:850; font-variant-numeric:tabular-nums; }
    .inventory-page .inv-progress { width:86px; height:5px; overflow:hidden; margin-top:.35rem; border-radius:999px; background:rgba(100,116,139,.16); }
    .inventory-page .inv-progress span { display:block; height:100%; border-radius:999px; background:#14b8a6; }
    .inventory-page .inv-action-btn { display:inline-flex; align-items:center; justify-content:center; gap:.3rem; padding:.42rem .62rem; border:1px solid var(--inv-border); border-radius:9px; background:var(--inv-surface); color:var(--smt-text-dark, #102a43); font-size:.73rem; font-weight:800; }
    .inventory-page .inv-action-btn:hover { border-color:#14b8a6; background:var(--inv-soft); color:var(--inv-accent-dark); }
    .inventory-page .inv-empty { padding:3.5rem 1.25rem; text-align:center; }
    .inventory-page .inv-empty-icon { display:grid; place-items:center; width:66px; height:66px; margin:0 auto 1rem; border-radius:20px; background:var(--inv-soft); color:var(--inv-accent); font-size:1.7rem; }
    .inventory-page .inv-empty h5 { color:var(--smt-text-dark, #102a43); font-weight:850; }
    .inventory-page .inv-empty p { max-width:420px; margin:.4rem auto 1.2rem; color:var(--inv-muted); font-size:.84rem; }
    .inventory-page .inv-modal .modal-content { overflow:hidden; border:1px solid var(--inv-border); border-radius:20px; background:var(--smt-card-bg, #fff); color:var(--smt-text-dark, #102a43); box-shadow:0 24px 70px rgba(15,23,42,.2); }
    .inventory-page .inv-modal .modal-header { padding:1.25rem 1.35rem; border-bottom:1px solid var(--inv-border); }
    .inventory-page .inv-modal .modal-body { padding:1.3rem 1.35rem; }
    .inventory-page .inv-modal .modal-footer { padding:1rem 1.35rem 1.25rem; border-top:1px solid var(--inv-border); }
    .inventory-page .inv-modal .form-label { color:var(--smt-text-dark, #102a43); font-size:.78rem; font-weight:800; }
    .inventory-page .inv-modal .form-control, .inventory-page .inv-modal .form-select { min-height:43px; border-color:var(--inv-border); border-radius:10px; background-color:var(--inv-surface); color:var(--smt-text-dark, #102a43); }
    .inventory-page .inv-modal textarea.form-control { min-height:auto; }
    .inventory-page .inv-modal .form-control:focus, .inventory-page .inv-modal .form-select:focus { border-color:#14b8a6; box-shadow:0 0 0 .2rem rgba(20,184,166,.14); }
    .inventory-page .inv-alert { border:1px solid transparent; border-radius:12px; padding:.8rem 1rem; font-size:.84rem; }
    .inventory-page .inv-alert-success { border-color:rgba(16,185,129,.2); background:rgba(16,185,129,.09); color:#047857; }
    .inventory-page .inv-alert-danger { border-color:rgba(239,68,68,.2); background:rgba(239,68,68,.08); color:#b91c1c; }
    .inventory-page .inv-stock-note { padding:.75rem .85rem; border-radius:10px; background:var(--inv-soft); color:var(--inv-accent-dark); font-size:.78rem; }
    @media (max-width: 767.98px) {
        .inventory-page .inv-hero { border-radius:18px; }
        .inventory-page .inv-hero-actions { width:100%; }
        .inventory-page .inv-hero-actions > * { flex:1 1 auto; }
        .inventory-page .inv-panel-head { padding:1rem; }
        .inventory-page .inv-tabs { display:grid; grid-template-columns:1fr; }
        .inventory-page .inv-tabs .nav-link { justify-content:space-between; }
        .inventory-page .inv-search { width:100%; }
        .inventory-page .inv-search input { width:100%; }
    }
    @media (prefers-reduced-motion: reduce) {
        .inventory-page *, .inventory-page *::before, .inventory-page *::after { transition:none !important; animation:none !important; scroll-behavior:auto !important; }
    }
    </style>
@endpush

@section('content')
    <div class="inventory-page">

        {{-- Flash messages --}}
        @if (session('success_message'))
            <div class="inv-alert inv-alert-success mb-3 d-flex align-items-center gap-2" role="status">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success_message') }}</span>
            </div>
        @endif
        @if (session('error_message'))
            <div class="inv-alert inv-alert-danger mb-3 d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ session('error_message') }}</span>
            </div>
        @endif

        {{-- Hero --}}
        <section class="inv-hero mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4 position-relative" style="z-index:1;">
                <div class="d-flex align-items-start gap-3">
                    <div class="inv-hero-icon"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <span class="inv-eyebrow"><i class="bi bi-shield-check"></i> Warehouse command centre</span>
                        <h2 class="h3 mt-3 mb-2">Inventory &amp; Stock Surveillance</h2>
                        <p class="mb-0">A unified view of raw material lots, finished medicine batches, available quantities, and active reservations.</p>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 inv-hero-actions">
                    <button type="button" class="inv-btn-primary" data-bs-toggle="modal" data-bs-target="#reserveStockModal">
                        <i class="bi bi-bookmark-plus-fill"></i> Reserve stock
                    </button>
                    <a href="{{ route('manufacturer.rawmaterials.create') }}" class="inv-btn-ghost">
                        <i class="bi bi-plus-lg"></i> Add raw lot
                    </a>
                </div>
            </div>
        </section>

        {{-- KPI metrics --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4 col-xl-2"><div class="inv-metric tone-teal">
                <div class="inv-metric-top"><span class="inv-metric-label">Raw material lots</span><span class="inv-metric-icon"><i class="bi bi-layers"></i></span></div>
                <div class="inv-metric-value">{{ $stats['total_raw_lots'] }}</div>
                <div class="inv-metric-note">{{ number_format($stats['raw_available_qty'], 1) }} quantity in stock</div>
            </div></div>
            <div class="col-6 col-md-4 col-xl-2"><div class="inv-metric tone-green">
                <div class="inv-metric-top"><span class="inv-metric-label">Finished batches</span><span class="inv-metric-icon"><i class="bi bi-capsule"></i></span></div>
                <div class="inv-metric-value">{{ $stats['total_batches'] }}</div>
                <div class="inv-metric-note">{{ number_format($stats['finished_total_qty']) }} units produced</div>
            </div></div>
            <div class="col-6 col-md-4 col-xl-2"><div class="inv-metric tone-amber">
                <div class="inv-metric-top"><span class="inv-metric-label">Reservations</span><span class="inv-metric-icon"><i class="bi bi-bookmark-check"></i></span></div>
                <div class="inv-metric-value">{{ $stats['active_reservations'] }}</div>
                <div class="inv-metric-note">Active allocations</div>
            </div></div>
            <div class="col-6 col-md-4 col-xl-2"><div class="inv-metric tone-purple">
                <div class="inv-metric-top"><span class="inv-metric-label">Reserved finished</span><span class="inv-metric-icon"><i class="bi bi-box2-heart"></i></span></div>
                <div class="inv-metric-value">{{ number_format($stats['finished_reserved_qty']) }}</div>
                <div class="inv-metric-note">Units held for orders</div>
            </div></div>
            <div class="col-6 col-md-4 col-xl-2"><div class="inv-metric tone-red">
                <div class="inv-metric-top"><span class="inv-metric-label">Near expiry</span><span class="inv-metric-icon"><i class="bi bi-hourglass-split"></i></span></div>
                <div class="inv-metric-value">{{ $stats['near_expiry_raw'] + $stats['near_expiry_batches'] }}</div>
                <div class="inv-metric-note">Within 90 days</div>
            </div></div>
            <div class="col-6 col-md-4 col-xl-2"><div class="inv-metric tone-slate">
                <div class="inv-metric-top"><span class="inv-metric-label">Quarantined</span><span class="inv-metric-icon"><i class="bi bi-shield-exclamation"></i></span></div>
                <div class="inv-metric-value">{{ $stats['quarantined_items'] }}</div>
                <div class="inv-metric-note">Quality holds</div>
            </div></div>
        </div>

        {{-- Tabs --}}
        <ul class="nav inv-tabs mb-4" id="inventoryTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'overview' || $activeTab === 'raw' ? 'active' : '' }}" id="raw-tab" data-bs-toggle="tab" data-bs-target="#raw-content" type="button" role="tab" aria-controls="raw-content" aria-selected="{{ $activeTab === 'overview' || $activeTab === 'raw' ? 'true' : 'false' }}">
                    <i class="bi bi-layers-half"></i> Raw materials <span class="inv-count">{{ $rawMaterials->count() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'finished' ? 'active' : '' }}" id="finished-tab" data-bs-toggle="tab" data-bs-target="#finished-content" type="button" role="tab" aria-controls="finished-content" aria-selected="{{ $activeTab === 'finished' ? 'true' : 'false' }}">
                    <i class="bi bi-capsule"></i> Finished batches <span class="inv-count">{{ $finishedBatches->count() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'reservations' ? 'active' : '' }}" id="res-tab" data-bs-toggle="tab" data-bs-target="#res-content" type="button" role="tab" aria-controls="res-content" aria-selected="{{ $activeTab === 'reservations' ? 'true' : 'false' }}">
                    <i class="bi bi-bookmark-check"></i> Reservations <span class="inv-count">{{ $reservations->count() }}</span>
                </button>
            </li>
        </ul>

        <div class="tab-content" id="inventoryTabContent">

            {{-- Raw materials --}}
            <div class="tab-pane fade {{ $activeTab === 'overview' || $activeTab === 'raw' ? 'show active' : '' }}" id="raw-content" role="tabpanel" aria-labelledby="raw-tab" tabindex="0">
                <section class="inv-panel mb-4">
                    <div class="inv-panel-head">
                        <div>
                            <h3 class="inv-panel-title"><i class="bi bi-layers-half me-2" style="color:#0d9488;"></i>Raw material stock ledger</h3>
                            <p class="inv-panel-subtitle">Review supplier lots, quality status, expiry dates and unallocated quantities.</p>
                        </div>
                        <label class="inv-search">
                            <i class="bi bi-search"></i>
                            <input type="search" id="rawFilterInput" class="form-control" placeholder="Search material, lot or supplier..." aria-label="Search raw materials">
                        </label>
                    </div>
                    <div class="inv-table-wrap">
                        <table class="inv-table" id="rawTable">
                            <thead><tr>
                                <th class="first-col">Material &amp; category</th><th>Lot &amp; supplier</th><th>On-hand</th><th>Reserved</th><th>Free stock</th><th>Expiry</th><th>Location</th><th>QA status</th><th class="text-end last-col">Action</th>
                            </tr></thead>
                            <tbody>
                            @forelse ($rawMaterials as $mat)
                                @php
                                    $free = $mat->free_quantity;
                                    $isNear = $mat->is_near_expiry;
                                    $isExp = $mat->is_expired;
                                    $qaClass = match ($mat->quality_status) {
                                        'approved' => 'pill-green',
                                        'pending_qa', 'under_test' => 'pill-amber',
                                        'quarantined' => 'pill-purple',
                                        'rejected' => 'pill-red',
                                        default => 'pill-slate',
                                    };
                                @endphp
                                <tr>
                                    <td class="first-col">
                                        <a href="{{ route('manufacturer.rawmaterials.show', $mat->id) }}" class="inv-primary-text">{{ $mat->material_name }}</a>
                                        <span class="inv-secondary-text">{{ $mat->category }}</span>
                                    </td>
                                    <td><span class="inv-code">{{ $mat->lot_number }}</span><span class="inv-secondary-text">{{ $mat->supplier_name }}</span></td>
                                    <td><span class="inv-qty">{{ number_format($mat->quantity_available, 2) }}</span><span class="inv-secondary-text">{{ $mat->unit }}</span></td>
                                    <td>
                                        @if ($mat->quantity_reserved > 0)
                                            <span class="inv-pill pill-amber">{{ number_format($mat->quantity_reserved, 2) }} {{ $mat->unit }}</span>
                                        @else
                                            <span class="text-muted">0.00</span>
                                        @endif
                                    </td>
                                    <td><span class="inv-qty-free">{{ number_format($free, 2) }}</span><span class="inv-secondary-text">{{ $mat->unit }}</span></td>
                                    <td>
                                        <span class="{{ $isExp ? 'text-danger fw-bold' : ($isNear ? 'text-warning fw-bold' : '') }}">{{ $mat->expiry_date->format('d M Y') }}</span>
                                        @if ($isExp)<span class="inv-secondary-text text-danger">Expired</span>
                                        @elseif ($isNear)<span class="inv-secondary-text text-warning">Near expiry</span>
                                        @endif
                                    </td>
                                    <td>{{ $mat->storage_location ?? 'Warehouse A' }}</td>
                                    <td><span class="inv-pill {{ $qaClass }}">{{ str_replace('_', ' ', $mat->quality_status) }}</span></td>
                                    <td class="text-end last-col">
                                        @if ($free > 0 && $mat->status !== 'blocked')
                                            <button type="button" class="inv-action-btn reserve-btn" data-type="raw_material" data-id="{{ $mat->id }}" data-name="{{ $mat->material_name }} (Lot #{{ $mat->lot_number }})" data-free="{{ $free }}" data-unit="{{ $mat->unit }}">
                                                <i class="bi bi-bookmark-plus"></i> Reserve
                                            </button>
                                        @else
                                            <span class="text-muted small">No free stock</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9"><div class="inv-empty"><div class="inv-empty-icon"><i class="bi bi-box-seam"></i></div><h5>No raw materials found</h5><p>Add raw material lots to track quantities, expiry dates and quality approvals.</p><a href="{{ route('manufacturer.rawmaterials.create') }}" class="inv-btn-primary"><i class="bi bi-plus-lg"></i> Add raw material</a></div></td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            {{-- Finished batches --}}
            <div class="tab-pane fade {{ $activeTab === 'finished' ? 'show active' : '' }}" id="finished-content" role="tabpanel" aria-labelledby="finished-tab" tabindex="0">
                <section class="inv-panel mb-4">
                    <div class="inv-panel-head">
                        <div>
                            <h3 class="inv-panel-title"><i class="bi bi-capsule me-2" style="color:#0d9488;"></i>Finished goods batch inventory</h3>
                            <p class="inv-panel-subtitle">Check produced, reserved and free units for every medicine batch.</p>
                        </div>
                        <label class="inv-search">
                            <i class="bi bi-search"></i>
                            <input type="search" id="batchFilterInput" class="form-control" placeholder="Search medicine, batch or GTIN..." aria-label="Search finished batches">
                        </label>
                    </div>
                    <div class="inv-table-wrap">
                        <table class="inv-table" id="batchTable">
                            <thead><tr>
                                <th class="first-col">Medicine &amp; strength</th><th>Batch &amp; GTIN</th><th>Produced</th><th>Reserved</th><th>Free stock</th><th>Expiry</th><th>Status</th><th class="text-end last-col">Action</th>
                            </tr></thead>
                            <tbody>
                            @forelse ($finishedBatches as $batch)
                                @php $free = $batch->free_quantity;
                                    $isNear = $batch->is_near_expiry;
                                $isExp = $batch->is_expired; @endphp
                                <tr>
                                    <td class="first-col">
                                        <a href="{{ route('manufacturer.batches.show', $batch->id) }}" class="inv-primary-text">{{ $batch->product->product_name ?? 'N/A' }}</a>
                                        <span class="inv-secondary-text">{{ $batch->product->dosage_form ?? '' }}{{ $batch->product->strength ? ' • ' . $batch->product->strength : '' }}</span>
                                    </td>
                                    <td><span class="inv-code">{{ $batch->batch_number }}</span><span class="inv-secondary-text">GTIN: {{ $batch->gtin }}</span></td>
                                    <td><span class="inv-qty">{{ number_format($batch->quantity) }}</span><span class="inv-secondary-text">{{ $batch->unit_of_measurement }}</span></td>
                                    <td>
                                        @if ($batch->quantity_reserved > 0)<span class="inv-pill pill-amber">{{ number_format($batch->quantity_reserved) }} {{ $batch->unit_of_measurement }}</span>
                                        @else <span class="text-muted">0</span>@endif
                                    </td>
                                    <td><span class="inv-qty-free">{{ number_format($free) }}</span><span class="inv-secondary-text">{{ $batch->unit_of_measurement }}</span></td>
                                    <td>
                                        <span class="{{ $isExp ? 'text-danger fw-bold' : ($isNear ? 'text-warning fw-bold' : '') }}">{{ $batch->expiry_date->format('d M Y') }}</span>
                                        <span class="inv-secondary-text">{{ $batch->days_to_expiry }} days left</span>
                                    </td>
                                    <td><span class="inv-pill {{ $batch->status === 'active' ? 'pill-green' : 'pill-amber' }}">{{ str_replace('_', ' ', $batch->status) }}</span></td>
                                    <td class="text-end last-col">
                                        @if ($free > 0 && $batch->status === 'active')
                                            <button type="button" class="inv-action-btn reserve-btn" data-type="finished_batch" data-id="{{ $batch->id }}" data-name="{{ $batch->product->product_name ?? 'Medicine' }} (Batch #{{ $batch->batch_number }})" data-free="{{ $free }}" data-unit="{{ $batch->unit_of_measurement }}">
                                                <i class="bi bi-bookmark-plus"></i> Reserve
                                            </button>
                                        @else <span class="text-muted small">Unavailable</span>@endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8"><div class="inv-empty"><div class="inv-empty-icon"><i class="bi bi-capsule"></i></div><h5>No finished batches found</h5><p>Finished medicine batches will appear here when they are available in inventory.</p></div></td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            {{-- Reservations --}}
            <div class="tab-pane fade {{ $activeTab === 'reservations' ? 'show active' : '' }}" id="res-content" role="tabpanel" aria-labelledby="res-tab" tabindex="0">
                <section class="inv-panel mb-4">
                    <div class="inv-panel-head">
                        <div>
                            <h3 class="inv-panel-title"><i class="bi bi-bookmark-check me-2" style="color:#0d9488;"></i>Stock reservations ledger</h3>
                            <p class="inv-panel-subtitle">Track inventory allocations and release active reservations when appropriate.</p>
                        </div>
                        <span class="inv-pill pill-blue"><i class="bi bi-activity"></i> {{ $stats['active_reservations'] }} active reservations</span>
                    </div>
                    <div class="inv-table-wrap">
                        <table class="inv-table">
                            <thead><tr>
                                <th class="first-col">Reservation</th><th>Inventory item</th><th>Type</th><th>Reserved qty</th><th>Purpose</th><th>Reserved for</th><th>Planner / officer</th><th>Valid until</th><th class="text-end last-col">Action</th>
                            </tr></thead>
                            <tbody>
                            @forelse ($reservations as $res)
                                <tr>
                                    <td class="first-col"><span class="inv-primary-text font-monospace">{{ $res->reservation_code }}</span><span class="inv-secondary-text">{{ $res->created_at->format('d M, H:i') }}</span></td>
                                    <td class="fw-semibold">{{ $res->item_name }}</td>
                                    <td><span class="inv-pill {{ $res->inventory_type === 'raw_material' ? 'pill-slate' : 'pill-blue' }}">{{ str_replace('_', ' ', $res->inventory_type) }}</span></td>
                                    <td><span class="inv-qty">{{ number_format($res->reserved_quantity, 2) }}</span> {{ $res->unit }}</td>
                                    <td><span class="inv-pill pill-slate">{{ str_replace('_', ' ', $res->purpose) }}</span></td>
                                    <td>{{ $res->reserved_for }}@if ($res->reference_id)<span class="inv-secondary-text">Ref: {{ $res->reference_id }}</span>@endif</td>
                                    <td>{{ $res->reserved_by ?? 'System' }}</td>
                                    <td>{{ $res->reserved_until ? $res->reserved_until->format('d M Y') : 'Indefinite' }}</td>
                                    <td class="text-end last-col">
                                        @if ($res->status === 'active')
                                            <form action="{{ route('manufacturer.inventory.reservations.release', $res->id) }}" method="POST" onsubmit="return confirm('Release this reservation and return stock to the free available pool?');">
                                                @csrf
                                                <button type="submit" class="inv-action-btn" style="color:#b91c1c;"><i class="bi bi-arrow-counterclockwise"></i> Release</button>
                                            </form>
                                        @else
                                            <span class="inv-pill pill-slate">{{ $res->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9"><div class="inv-empty"><div class="inv-empty-icon"><i class="bi bi-bookmark-check"></i></div><h5>No stock reservations found</h5><p>When stock is reserved for production, testing or orders, its allocation will appear here.</p><button type="button" class="inv-btn-primary" data-bs-toggle="modal" data-bs-target="#reserveStockModal"><i class="bi bi-bookmark-plus"></i> Reserve stock</button></div></td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>

        {{-- Reserve inventory modal --}}
        <div class="modal fade inv-modal" id="reserveStockModal" tabindex="-1" aria-labelledby="reserveStockModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <form action="{{ route('manufacturer.inventory.reserve') }}" method="POST" id="reserveStockForm">
                        @csrf
                        <div class="modal-header">
                            <div>
                                <span class="inv-eyebrow" style="background:var(--inv-soft);border-color:var(--inv-border);color:var(--inv-accent-dark);"><i class="bi bi-shield-check"></i> Allocation workflow</span>
                                <h5 class="modal-title fw-bold mt-2" id="reserveStockModalLabel">Reserve inventory stock</h5>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="inv-stock-note mb-3"><i class="bi bi-info-circle me-1"></i> Choose a stock item and reserve only the quantity required. Free stock is displayed before submission.</div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="modalInvType" class="form-label">Inventory classification <span class="text-danger">*</span></label>
                                    <select name="inventory_type" id="modalInvType" class="form-select" required>
                                        <option value="raw_material">Raw material lot</option>
                                        <option value="finished_batch">Finished medicine batch</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="modalReservedQty" class="form-label">Quantity to reserve <span class="text-danger">*</span></label>
                                    <input type="number" step="0.001" min="0.001" name="reserved_quantity" id="modalReservedQty" class="form-control" placeholder="0.00" required>
                                </div>
                                <div class="col-12" id="rawSelectGroup">
                                    <label for="modalRawSelect" class="form-label">Select raw material lot <span class="text-danger">*</span></label>
                                    <select name="raw_material_id" id="modalRawSelect" class="form-select">
                                        <option value="">Choose a raw material lot</option>
                                        @foreach ($rawMaterials as $mat)
                                            @if ($mat->free_quantity > 0)
                                                <option value="{{ $mat->id }}" data-free="{{ $mat->free_quantity }}" data-unit="{{ $mat->unit }}">
                                                    {{ $mat->material_name }} (Lot #{{ $mat->lot_number }}) — Free: {{ number_format($mat->free_quantity, 2) }} {{ $mat->unit }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12" id="batchSelectGroup" style="display:none;">
                                    <label for="modalBatchSelect" class="form-label">Select finished medicine batch <span class="text-danger">*</span></label>
                                    <select name="product_batch_id" id="modalBatchSelect" class="form-select">
                                        <option value="">Choose a finished batch</option>
                                        @foreach ($finishedBatches as $batch)
                                            @if ($batch->free_quantity > 0)
                                                <option value="{{ $batch->id }}" data-free="{{ $batch->free_quantity }}" data-unit="{{ $batch->unit_of_measurement }}">
                                                    {{ $batch->product->product_name ?? 'Medicine' }} (Batch #{{ $batch->batch_number }}) — Free: {{ number_format($batch->free_quantity) }} {{ $batch->unit_of_measurement }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="modalUnitDisplay" class="form-label">Unit</label>
                                    <input type="text" id="modalUnitDisplay" class="form-control" value="units" readonly>
                                </div>
                                <div class="col-md-8 d-flex align-items-end">
                                    <div id="freeStockDisplay" class="inv-stock-note w-100" aria-live="polite">Select an inventory item to see free stock.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="reservePurpose">Reservation purpose <span class="text-danger">*</span></label>
                                    <select name="purpose" id="reservePurpose" class="form-select" required>
                                        <option value="production_plan">Production plan allocation (work order)</option>
                                        <option value="distributor_order">Distributor order hold (consignment)</option>
                                        <option value="qc_quarantine">Quality quarantine sample reserve</option>
                                        <option value="internal_testing">Laboratory / stability study hold</option>
                                        <option value="manual">Manual safety stock allocation</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="reservedFor" class="form-label">Reserved for / target destination <span class="text-danger">*</span></label>
                                    <input type="text" name="reserved_for" id="reservedFor" class="form-control" placeholder="e.g. Production Plan #PP-2026-0001" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="referenceId" class="form-label">Reference number (optional)</label>
                                    <input type="text" name="reference_id" id="referenceId" class="form-control" placeholder="e.g. PP-2026-0001">
                                </div>
                                <div class="col-md-6">
                                    <label for="reservedUntil" class="form-label">Reserved until</label>
                                    <input type="date" name="reserved_until" id="reservedUntil" class="form-control" min="{{ date('Y-m-d') }}">
                                </div>
                                <div class="col-12">
                                    <label for="reservedBy" class="form-label">Authorized planner / operator <span class="text-danger">*</span></label>
                                    <input type="text" name="reserved_by" id="reservedBy" class="form-control" placeholder="Planner or operator name" required>
                                </div>
                                <div class="col-12">
                                    <label for="reservationNotes" class="form-label">Notes</label>
                                    <textarea name="notes" id="reservationNotes" class="form-control" rows="3" placeholder="Allocation comments or additional context..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="inv-btn-primary"><i class="bi bi-check2-circle"></i> Confirm reservation</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const byId = (id) => document.getElementById(id);
        const invType = byId('modalInvType');
        const rawGroup = byId('rawSelectGroup');
        const batchGroup = byId('batchSelectGroup');
        const rawSelect = byId('modalRawSelect');
        const batchSelect = byId('modalBatchSelect');
        const unitDisplay = byId('modalUnitDisplay');
        const freeStockDisplay = byId('freeStockDisplay');
        const reservedQty = byId('modalReservedQty');
        const modalElement = byId('reserveStockModal');
        const modal = modalElement && window.bootstrap ? new bootstrap.Modal(modalElement) : null;

        function selectedOption(select) {
            return select && select.selectedIndex >= 0 ? select.options[select.selectedIndex] : null;
        }

        function updateStockInfo(select) {
            const option = selectedOption(select);
            if (!option || !option.value) {
                unitDisplay.value = 'units';
                reservedQty.removeAttribute('max');
                freeStockDisplay.textContent = 'Select an inventory item to see free stock.';
                return;
            }

            const free = Number(option.dataset.free || 0);
            const unit = option.dataset.unit || 'units';
            unitDisplay.value = unit;
            reservedQty.max = String(free);
            reservedQty.setAttribute('max', String(free));
            if (Number(reservedQty.value) > free) reservedQty.value = '';
            freeStockDisplay.textContent = 'Maximum free to reserve: ' + free.toLocaleString(undefined, { maximumFractionDigits: 3 }) + ' ' + unit;
        }

        function updateTypeView() {
            const isRaw = invType.value === 'raw_material';
            rawGroup.style.display = isRaw ? '' : 'none';
            batchGroup.style.display = isRaw ? 'none' : '';
            rawSelect.required = isRaw;
            batchSelect.required = !isRaw;
            rawSelect.disabled = !isRaw;
            batchSelect.disabled = isRaw;
            updateStockInfo(isRaw ? rawSelect : batchSelect);
        }

        invType.addEventListener('change', updateTypeView);
        rawSelect.addEventListener('change', () => updateStockInfo(rawSelect));
        batchSelect.addEventListener('change', () => updateStockInfo(batchSelect));

        document.querySelectorAll('.reserve-btn').forEach((button) => {
            button.addEventListener('click', function () {
                const type = this.dataset.type;
                const id = this.dataset.id;
                invType.value = type;
                updateTypeView();

                if (type === 'raw_material') {
                    rawSelect.value = id;
                    updateStockInfo(rawSelect);
                } else {
                    batchSelect.value = id;
                    updateStockInfo(batchSelect);
                }

                reservedQty.value = '';
                if (modal) modal.show();
            });
        });

        function attachTableFilter(inputId, tableId) {
            const input = byId(inputId);
            const table = byId(tableId);
            if (!input || !table) return;
            input.addEventListener('input', function () {
                const query = this.value.trim().toLocaleLowerCase();
                table.querySelectorAll('tbody tr').forEach((row) => {
                    row.style.display = row.innerText.toLocaleLowerCase().includes(query) ? '' : 'none';
                });
            });
        }

        attachTableFilter('rawFilterInput', 'rawTable');
        attachTableFilter('batchFilterInput', 'batchTable');

        // Ensure the initial required select matches the chosen inventory classification.
        updateTypeView();
    });
    </script>
@endpush
