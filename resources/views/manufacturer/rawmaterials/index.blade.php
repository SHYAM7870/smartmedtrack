@extends('layouts.manufacturer')

@section('title', 'Raw Material Inventory | SmartMedTrack')
@section('page-title', 'Raw Material Inventory')
@section('page-subtitle', 'Track Supplier Lots, Quantities, Quality Status & Consumption')

@push('styles')
    <style>
    /* SmartMedTrack — Raw Material Inventory */
    /* SmartMedTrack — Raw Material Inventory */
    .raw-inventory {
        --ri-ink: var(--smt-text-dark, #F8FAFC);
        --ri-muted: var(--smt-text-muted, #94A3B8);
        --ri-teal: #0d9488;
        --ri-line: var(--smt-border, rgba(255, 255, 255, 0.09));
        --ri-surface: var(--smt-card-bg, #10213D);
        --ri-text: var(--smt-text-dark, #F8FAFC);
        color: var(--ri-text);
    }
    .raw-inventory .ri-hero {
        position: relative; overflow: hidden; isolation: isolate;
        padding: clamp(1.25rem, 3vw, 2rem);
        margin-bottom: 1.25rem; border-radius: 22px;
        background: linear-gradient(120deg, #102a43 0%, #164e63 58%, #0d9488 100%);
        color: #fff; box-shadow: 0 14px 36px rgba(15, 70, 82, .17);
    }
    .raw-inventory .ri-hero:before, .raw-inventory .ri-hero:after {
        content: ""; position: absolute; border-radius: 50%; z-index: -1; pointer-events: none;
    }
    .raw-inventory .ri-hero:before { width: 250px; height: 250px; right: -60px; top: -130px; border: 1px solid rgba(255,255,255,.2); box-shadow: 0 0 0 28px rgba(255,255,255,.035), 0 0 0 58px rgba(255,255,255,.025); }
    .raw-inventory .ri-hero:after { width: 140px; height: 140px; right: 19%; bottom: -105px; background: rgba(255,255,255,.07); }
    .raw-inventory .ri-eyebrow { display: inline-flex; align-items: center; gap: .45rem; font-size: .7rem; letter-spacing: .13em; text-transform: uppercase; font-weight: 800; color: #b8fff2; }
    .raw-inventory .ri-hero h2 { font-weight: 800; letter-spacing: -.035em; font-size: clamp(1.35rem, 2.5vw, 2rem); margin: .65rem 0 .45rem; color: #fff; }
    .raw-inventory .ri-hero p { color: rgba(255,255,255,.85); margin: 0; max-width: 640px; font-size: .9rem; line-height: 1.65; }
    .raw-inventory .ri-hero-icon { display: grid; place-items: center; width: 58px; height: 58px; border-radius: 18px; background: rgba(255,255,255,.13); border: 1px solid rgba(255,255,255,.18); font-size: 1.65rem; backdrop-filter: blur(8px); }
    .raw-inventory .ri-btn-primary { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; border: 0; background: #fff; color: #0f766e; padding: .72rem 1.15rem; border-radius: 12px; font-weight: 800; text-decoration: none; box-shadow: 0 5px 16px rgba(0,0,0,.15); transition: transform .2s, box-shadow .2s; white-space: nowrap; }
    .raw-inventory .ri-btn-primary:hover { color: #115e59; transform: translateY(-2px); box-shadow: 0 9px 20px rgba(0,0,0,.2); }
    .raw-inventory .ri-section-label { color: var(--ri-muted); font-size: .7rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
    .raw-inventory .ri-kpi {
        height: 100%; min-height: 128px; position: relative; overflow: hidden;
        border: 1px solid var(--ri-line); border-radius: 17px; padding: 1.1rem;
        background: var(--ri-surface); box-shadow: 0 5px 18px rgba(0,0,0,.12);
        transition: transform .2s, box-shadow .2s, border-color .2s;
    }
    .raw-inventory .ri-kpi:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(0,0,0,.2); border-color: rgba(13,148,136,.45); }
    .raw-inventory .ri-kpi-top { display: flex; align-items: center; justify-content: space-between; gap: .5rem; }
    .raw-inventory .ri-kpi-icon { display: grid; place-items: center; width: 40px; height: 40px; border-radius: 12px; font-size: 1.15rem; }
    .raw-inventory .ri-kpi-label { font-size: .78rem; font-weight: 700; color: var(--ri-muted); }
    .raw-inventory .ri-kpi-value { margin-top: .7rem; font-size: clamp(1.5rem, 2vw, 1.95rem); font-weight: 850; letter-spacing: -.04em; line-height: 1.1; color: var(--ri-text); }
    .raw-inventory .ri-kpi-foot { margin-top: .35rem; font-size: .72rem; color: var(--ri-muted); }
    .raw-inventory .ri-kpi-total .ri-kpi-icon { color:#2dd4bf; background:rgba(13,148,136,.2); }
    .raw-inventory .ri-kpi-available .ri-kpi-icon { color:#34d399; background:rgba(16,185,129,.2); }
    .raw-inventory .ri-kpi-qa .ri-kpi-icon { color:#fbbf24; background:rgba(245,158,11,.2); }
    .raw-inventory .ri-kpi-expiry .ri-kpi-icon { color:#fb923c; background:rgba(249,115,22,.2); }
    .raw-inventory .ri-kpi-expired .ri-kpi-icon { color:#f87171; background:rgba(239,68,68,.2); }
    .raw-inventory .ri-kpi-blocked .ri-kpi-icon { color:#c084fc; background:rgba(139,92,246,.2); }
    .raw-inventory .ri-panel { background: var(--ri-surface); border: 1px solid var(--ri-line); border-radius: 20px; overflow: hidden; box-shadow: 0 8px 26px rgba(0,0,0,.15); }
    .raw-inventory .ri-panel-head { display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; padding:1.25rem 1.45rem; border-bottom:1px solid var(--ri-line); }
    .raw-inventory .ri-panel-title { display:flex; align-items:center; gap:.85rem; }
    .raw-inventory .ri-panel-title-icon { display:grid; place-items:center; width:44px; height:44px; border-radius:13px; color:#2dd4bf; background:rgba(13,148,136,.18); font-size:1.25rem; flex-shrink:0; }
    .raw-inventory .ri-panel h3 { color:var(--ri-text); font-size:1.05rem; font-weight:800; margin:0 0 .2rem; letter-spacing:-.02em; }
    .raw-inventory .ri-panel-subtitle { color:var(--ri-muted); font-size:.8rem; margin:0; }
    .raw-inventory .ri-add-button { display:inline-flex; align-items:center; gap:.5rem; padding:.65rem 1rem; border-radius:11px; color:#fff; text-decoration:none; font-size:.84rem; font-weight:750; background:linear-gradient(135deg,#0d9488,#0f766e); box-shadow:0 5px 13px rgba(13,148,136,.3); transition:transform .2s, box-shadow .2s; }
    .raw-inventory .ri-add-button:hover { color:#fff; transform:translateY(-2px); box-shadow:0 8px 18px rgba(13,148,136,.4); }
    .raw-inventory .ri-table-wrap { overflow-x:auto; width:100%; }
    .raw-inventory .ri-table { width:100%; border-collapse:separate; border-spacing:0; margin:0; color:var(--ri-text); font-size:.82rem; }
    .raw-inventory .ri-table thead th { padding:.8rem .75rem; background:rgba(13,148,136,.08); color:var(--ri-muted); font-size:.68rem; letter-spacing:.06em; text-transform:uppercase; font-weight:850; white-space:nowrap; border-bottom:1px solid var(--ri-line); }
    .raw-inventory .ri-table tbody td { padding:.85rem .75rem; vertical-align:middle; border-bottom:1px solid var(--ri-line); color:var(--ri-text); }
    .raw-inventory .ri-table tbody tr:last-child td { border-bottom:0; }
    .raw-inventory .ri-table tbody tr { transition:background .15s; }
    .raw-inventory .ri-table tbody tr.ri-row-expired td { background: rgba(239, 68, 68, 0.08); }
    .raw-inventory .ri-table tbody tr.ri-row-nearexp td { background: rgba(245, 158, 11, 0.07); }
    .raw-inventory .ri-table tbody tr:hover td { background:rgba(13,148,136,.08) !important; }
    .raw-inventory .ri-table .ri-first-col { padding-left:1.45rem; }
    .raw-inventory .ri-table .ri-last-col { padding-right:1.45rem; }
    .raw-inventory .ri-material-name { font-weight:800; color:var(--ri-text); font-size:.88rem; }
    .raw-inventory .ri-lot-code { color:var(--ri-muted); font-size:.73rem; margin-top:.25rem; font-family:ui-monospace,SFMono-Regular,Menlo,monospace; }
    .raw-inventory .ri-category { display:inline-flex; align-items:center; padding:.35rem .6rem; border:1px solid var(--ri-line); background:rgba(255,255,255,.06); border-radius:8px; color:var(--ri-text); font-size:.73rem; font-weight:700; white-space:nowrap; }
    .raw-inventory .ri-supplier-name { font-weight:700; color:var(--ri-text); font-size:.84rem; }
    .raw-inventory .ri-status { display:inline-flex; align-items:center; gap:.4rem; border-radius:999px; padding:.4rem .75rem; font-size:.72rem; line-height:1; font-weight:800; white-space:nowrap; }
    .raw-inventory .ri-status:before { content:""; width:7px; height:7px; border-radius:50%; background:currentColor; opacity:1; }
    .raw-inventory .ri-status-success { color:#34d399; background:rgba(16,185,129,.18); border:1px solid rgba(16,185,129,.35); }
    .raw-inventory .ri-status-warning { color:#fbbf24; background:rgba(245,158,11,.2); border:1px solid rgba(245,158,11,.35); }
    .raw-inventory .ri-status-info { color:#38bdf8; background:rgba(14,165,233,.2); border:1px solid rgba(14,165,233,.35); }
    .raw-inventory .ri-status-danger { color:#f87171; background:rgba(239,68,68,.2); border:1px solid rgba(239,68,68,.35); }
    .raw-inventory .ri-status-secondary { color:#cbd5e1; background:rgba(148,163,184,.18); border:1px solid rgba(148,163,184,.3); }
    .raw-inventory .ri-status-primary { color:#818cf8; background:rgba(99,102,241,.2); border:1px solid rgba(99,102,241,.35); }
    .raw-inventory .ri-status-dark { color:#94a3b8; background:rgba(51,65,85,.3); border:1px solid rgba(100,116,139,.3); }
    .raw-inventory .ri-date-note { display:block; font-size:.71rem; margin-top:.25rem; }
    .raw-inventory .ri-qty-main { font-weight:850; font-size:.9rem; color:var(--ri-text); }
    .raw-inventory .ri-actions { display:inline-flex; align-items:center; justify-content:flex-end; gap:.35rem; }
    .raw-inventory .ri-action-btn { display:grid; place-items:center; width:34px; height:34px; border:1px solid var(--ri-line); border-radius:10px; background:rgba(255,255,255,.05); color:var(--ri-muted); text-decoration:none; transition:all .18s; }
    .raw-inventory .ri-action-btn:hover { color:#2dd4bf; border-color:rgba(13,148,136,.55); background:rgba(13,148,136,.16); transform:translateY(-1px); }
    .raw-inventory .ri-action-btn.ri-danger:hover { color:#f87171; border-color:rgba(239,68,68,.4); background:rgba(239,68,68,.14); }
    .raw-inventory .ri-action-btn.ri-success { color:#34d399; }
    .raw-inventory .ri-action-btn.ri-success:hover { color:#34d399; border-color:rgba(16,185,129,.45); background:rgba(16,185,129,.18); }
    .raw-inventory .ri-action-btn form { margin:0; }
    .raw-inventory .ri-table-footer { padding:1rem 1.35rem; border-top:1px solid var(--ri-line); }
    .raw-inventory .ri-empty { padding:3.5rem 1.5rem; text-align:center; }
    .raw-inventory .ri-empty-icon { display:grid; place-items:center; width:72px; height:72px; border-radius:22px; margin:0 auto 1.15rem; color:#0d9488; background:rgba(13,148,136,.1); font-size:1.8rem; }
    .raw-inventory .ri-empty h4 { color:var(--ri-text); font-weight:850; font-size:1.1rem; }
    .raw-inventory .ri-empty p { max-width:420px; margin:.5rem auto 1.25rem; color:var(--ri-muted); font-size:.85rem; line-height:1.65; }
    .raw-inventory .ri-alert { border:1px solid var(--ri-line); border-radius:12px; }
    .raw-inventory .ri-progress { width:68px; height:5px; margin-top:6px; border-radius:20px; background:rgba(148,163,184,.25); overflow:hidden; }
    .raw-inventory .ri-progress span { display:block; height:100%; border-radius:20px; background:#0d9488; }
    @media (max-width: 767.98px) {
        .raw-inventory .ri-hero { border-radius:17px; }
        .raw-inventory .ri-hero-icon { width:46px; height:46px; border-radius:14px; font-size:1.3rem; }
        .raw-inventory .ri-panel-head { padding:1rem; align-items:flex-start; }
        .raw-inventory .ri-table-footer { padding:.9rem 1rem; }
    }
    @media (prefers-reduced-motion: reduce) {
        .raw-inventory *, .raw-inventory *:before, .raw-inventory *:after { transition:none !important; animation:none !important; }
    }
    </style>
@endpush

@section('content')
    <div class="raw-inventory">
        @if (session('success_message'))
            <div class="alert alert-success ri-alert d-flex align-items-center gap-2 mb-3 py-2" role="status">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success_message') }}</span>
            </div>
        @endif
        @if (session('info_message'))
            <div class="alert alert-info ri-alert d-flex align-items-center gap-2 mb-3 py-2" role="status">
                <i class="bi bi-info-circle-fill"></i>
                <span>{{ session('info_message') }}</span>
            </div>
        @endif

        <section class="ri-hero">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-start gap-3">
                    <div class="ri-hero-icon"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <span class="ri-eyebrow"><i class="bi bi-shield-check"></i> Inventory control centre</span>
                        <h2>Raw materials, fully accounted for.</h2>
                        <p>Monitor supplier lots, quality approvals, expiry risk and consumption from one clear inventory workspace.</p>
                    </div>
                </div>
                <a href="{{ route('manufacturer.rawmaterials.create') }}" class="ri-btn-primary">
                    <i class="bi bi-plus-lg"></i> Add raw material
                </a>
            </div>
        </section>

        <div class="d-flex align-items-center justify-content-between mb-3">
            <span class="ri-section-label">Inventory overview</span>
            <span class="small text-muted"><i class="bi bi-arrow-repeat me-1"></i>Current records</span>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4 col-xl-2">
                <div class="ri-kpi ri-kpi-total">
                    <div class="ri-kpi-top"><span class="ri-kpi-label">Total lots</span><span class="ri-kpi-icon"><i class="bi bi-collection"></i></span></div>
                    <div class="ri-kpi-value">{{ $stats['total'] }}</div><div class="ri-kpi-foot">All inventory records</div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="ri-kpi ri-kpi-available">
                    <div class="ri-kpi-top"><span class="ri-kpi-label">Available</span><span class="ri-kpi-icon"><i class="bi bi-check2-circle"></i></span></div>
                    <div class="ri-kpi-value">{{ $stats['available'] }}</div><div class="ri-kpi-foot">Ready for use</div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="ri-kpi ri-kpi-qa">
                    <div class="ri-kpi-top"><span class="ri-kpi-label">Pending QA</span><span class="ri-kpi-icon"><i class="bi bi-clipboard2-pulse"></i></span></div>
                    <div class="ri-kpi-value">{{ $stats['pending_qa'] }}</div><div class="ri-kpi-foot">Awaiting quality review</div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="ri-kpi ri-kpi-expiry">
                    <div class="ri-kpi-top"><span class="ri-kpi-label">Near expiry</span><span class="ri-kpi-icon"><i class="bi bi-hourglass-split"></i></span></div>
                    <div class="ri-kpi-value">{{ $stats['near_expiry'] }}</div><div class="ri-kpi-foot">90 days or less</div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="ri-kpi ri-kpi-expired">
                    <div class="ri-kpi-top"><span class="ri-kpi-label">Expired</span><span class="ri-kpi-icon"><i class="bi bi-calendar-x"></i></span></div>
                    <div class="ri-kpi-value">{{ $stats['expired'] }}</div><div class="ri-kpi-foot">Do not use</div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="ri-kpi ri-kpi-blocked">
                    <div class="ri-kpi-top"><span class="ri-kpi-label">Blocked</span><span class="ri-kpi-icon"><i class="bi bi-slash-circle"></i></span></div>
                    <div class="ri-kpi-value">{{ $stats['blocked'] }}</div><div class="ri-kpi-foot">On quality hold</div>
                </div>
            </div>
        </div>

        <section class="ri-panel">
            <div class="ri-panel-head">
                <div class="ri-panel-title">
                    <div class="ri-panel-title-icon"><i class="bi bi-journal-text"></i></div>
                    <div>
                        <h3>Raw material inventory register</h3>
                        <p class="ri-panel-subtitle">Supplier lots, QA status, expiry and consumption details</p>
                    </div>
                </div>
                <a href="{{ route('manufacturer.rawmaterials.create') }}" class="ri-add-button"><i class="bi bi-plus-lg"></i> Add material</a>
            </div>

            @if ($materials->count() > 0)
                <div class="ri-table-wrap">
                    <table class="ri-table">
                        <thead>
                            <tr>
                                <th class="ri-first-col">Material / lot</th>
                                <th>Category</th>
                                <th>Supplier</th>
                                <th>Received</th>
                                <th>Expiry</th>
                                <th>Qty available</th>
                                <th>Consumed</th>
                                <th>QA status</th>
                                <th>Status</th>
                                <th class="ri-last-col text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($materials as $m)
                                @php
                                    $daysLeft = now()->startOfDay()->diffInDays($m->expiry_date, false);
                                    $expired = $daysLeft < 0;
                                    $nearExp = !$expired && $daysLeft <= 90;
                                    $qaBadges = [
                                        'approved' => ['success', 'Approved'],
                                        'pending_qa' => ['warning', 'Pending QA'],
                                        'under_test' => ['info', 'Under test'],
                                        'rejected' => ['danger', 'Rejected'],
                                        'quarantined' => ['secondary', 'Quarantined'],
                                    ];
                                    $qaBadge = $qaBadges[$m->quality_status] ?? ['secondary', ucfirst(str_replace('_', ' ', $m->quality_status))];
                                    $statusBadges = [
                                        'available' => ['success', 'Available'],
                                        'in_use' => ['primary', 'In use'],
                                        'depleted' => ['secondary', 'Depleted'],
                                        'blocked' => ['danger', 'Blocked'],
                                        'expired' => ['dark', 'Expired'],
                                    ];
                                    $stBadge = $statusBadges[$m->status] ?? ['secondary', ucfirst(str_replace('_', ' ', $m->status))];
                                    $consumedPercent = $m->quantity_received > 0 ? min(100, max(0, ($m->quantity_consumed / $m->quantity_received) * 100)) : 0;
                                @endphp
                                <tr class="{{ $expired ? 'ri-row-expired' : ($nearExp ? 'ri-row-nearexp' : '') }}">
                                    <td class="ri-first-col">
                                        <div class="ri-material-name">{{ $m->material_name }}</div>
                                        <div class="ri-lot-code">LOT {{ $m->lot_number }} @if ($m->material_code) <span class="mx-1">·</span>{{ $m->material_code }} @endif</div>
                                    </td>
                                    <td><span class="ri-category">{{ $m->category }}</span></td>
                                    <td>
                                        <div class="ri-supplier-name">{{ $m->supplier_name }}</div>
                                        @if ($m->country_of_origin)
                                            <small class="text-muted d-block mt-0.5" style="font-size: 0.72rem;">{{ $m->country_of_origin }}</small>
                                        @endif
                                    </td>
                                    <td class="text-nowrap" style="color: var(--ri-text); font-weight: 600;">{{ $m->received_date->format('d M Y') }}</td>
                                    <td class="text-nowrap">
                                        <span class="{{ $expired ? 'text-danger fw-bold' : ($nearExp ? 'text-warning fw-bold' : 'fw-bold') }}" style="{{ !$expired && !$nearExp ? 'color: var(--ri-text);' : '' }}">{{ $m->expiry_date->format('d M Y') }}</span>
                                        @if ($expired)
                                            <small class="ri-date-note text-danger fw-semibold"><i class="bi bi-exclamation-circle me-1"></i>Expired</small>
                                        @elseif ($nearExp)
                                            <small class="ri-date-note text-warning fw-semibold">{{ $daysLeft }} days left</small>
                                        @else
                                            <small class="ri-date-note text-muted">{{ $daysLeft }} days left</small>
                                        @endif
                                    </td>
                                    <td class="text-nowrap"><span class="ri-qty-main">{{ number_format($m->quantity_available, 2) }}</span><small class="text-muted ms-1 fw-bold">{{ $m->unit }}</small></td>
                                    <td class="text-nowrap">
                                        <div style="color: var(--ri-text); font-weight: 600;">{{ number_format($m->quantity_consumed, 2) }} <small class="text-muted">{{ $m->unit }}</small></div>
                                        @if ($m->quantity_received > 0)
                                            <small class="ri-date-note text-muted">{{ number_format($consumedPercent, 1) }}% used</small>
                                            <div class="ri-progress"><span style="width: {{ $consumedPercent }}%"></span></div>
                                        @endif
                                    </td>
                                    <td><span class="ri-status ri-status-{{ $qaBadge[0] }}">{{ $qaBadge[1] }}</span></td>
                                    <td><span class="ri-status ri-status-{{ $stBadge[0] }}">{{ $stBadge[1] }}</span></td>
                                    <td class="ri-last-col text-end">
                                        <div class="ri-actions">
                                            <a href="{{ route('manufacturer.rawmaterials.show', $m->id) }}" class="ri-action-btn" title="View material" aria-label="View material"><i class="bi bi-eye"></i></a>
                                            <a href="{{ route('manufacturer.rawmaterials.edit', $m->id) }}" class="ri-action-btn" title="Edit material" aria-label="Edit material"><i class="bi bi-pencil"></i></a>
                                            @if ($m->status === 'blocked')
                                                <form method="POST" action="{{ route('manufacturer.rawmaterials.unblock', $m->id) }}">
                                                    @csrf
                                                    <button type="submit" class="ri-action-btn ri-success" title="Unblock material" aria-label="Unblock material"><i class="bi bi-check-circle"></i></button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('manufacturer.rawmaterials.block', $m->id) }}" onsubmit="return confirm('Block this raw material lot? It will be marked as rejected.');">
                                                    @csrf
                                                    <button type="submit" class="ri-action-btn ri-danger" title="Block material" aria-label="Block material"><i class="bi bi-slash-circle"></i></button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('manufacturer.rawmaterials.destroy', $m->id) }}" onsubmit="return confirm('Remove this raw material record permanently?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="ri-action-btn ri-danger" title="Delete material" aria-label="Delete material"><i class="bi bi-trash3"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($materials->hasPages())
                    <div class="ri-table-footer">{{ $materials->links() }}</div>
                @endif
            @else
                <div class="ri-empty">
                    <div class="ri-empty-icon"><i class="bi bi-flask"></i></div>
                    <h4>No raw materials recorded yet</h4>
                    <p>Add your first supplier lot to begin tracking inventory quantities, expiry dates, quality approvals and material consumption.</p>
                    <a href="{{ route('manufacturer.rawmaterials.create') }}" class="ri-add-button"><i class="bi bi-plus-lg"></i> Add first raw material</a>
                </div>
            @endif
        </section>
    </div>
@endsection
