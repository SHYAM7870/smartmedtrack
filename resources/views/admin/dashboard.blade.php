@extends('layouts.admin')

@section('title', 'Authority Command Center & Analytics | SmartMedTrack')
@section('page-title', 'Authority Command Center')
@section('page-subtitle', 'Real-Time National Pharmaceutical Supply Chain & Regulatory Surveillance')

@push('styles')
    <style>
        .authority-dashboard {
            --navy: #10213d;
            --blue: #2563eb;
            --teal: #0d9488;
            --text: var(--smt-text-dark, #172b4d);
            --muted: var(--smt-text-muted, #718096);
            --border: var(--smt-border-color, #e4eaf2);
            --bg: var(--smt-soft-bg, #f4f7fb);
            --card-bg: var(--smt-card-bg, #ffffff);
            --red: #c53737;
            --green: #16834b;
            --yellow: #986400;
            --purple: #7c3aed;
            color: var(--text);
        }

        .authority-dashboard * {
            box-sizing: border-box;
        }

        /* ── HERO BANNER ── */
        .hero {
            position: relative;
            overflow: hidden;
            padding: 26px 30px;
            border-radius: 16px;
            margin-bottom: 22px;
            color: #ffffff;
            background: radial-gradient(circle at 92% 15%, rgba(13, 148, 136, 0.28), transparent 38%),
                        linear-gradient(135deg, #091322 0%, #10213d 55%, #0d3b44 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(16, 33, 61, 0.18);
        }

        .hero h1 {
            font-size: clamp(22px, 2.3vw, 28px);
            font-weight: 800;
            letter-spacing: -0.02em;
            margin: 10px 0 6px;
            color: #ffffff;
        }

        .hero p {
            max-width: 740px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 13.5px;
            line-height: 1.55;
            margin: 0;
        }

        .eyebrow,
        .hero-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .eyebrow {
            background: rgba(13, 148, 136, 0.22);
            border: 1px solid rgba(13, 148, 136, 0.4);
            color: #2dd4bf;
        }

        .hero-status {
            margin-top: 14px;
            margin-right: 8px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: rgba(255, 255, 255, 0.9);
        }

        .hero-status strong {
            color: #ffffff;
        }

        .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.25);
        }

        .hero-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .hero-btn,
        .panel-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .hero-btn {
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .hero-btn:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.24);
            border-color: rgba(255, 255, 255, 0.35);
        }

        /* ── FILTER TOOLBAR ── */
        .filter-toolbar {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px 18px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: 0 2px 10px rgba(16, 33, 61, 0.03);
        }

        .filter-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-label {
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .period-pills {
            display: inline-flex;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 3px;
            gap: 3px;
        }

        .period-pill {
            border: none;
            background: transparent;
            padding: 6px 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            color: var(--muted);
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
        }

        .period-pill:hover {
            color: var(--text);
        }

        .period-pill.active {
            background: var(--teal);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(13, 148, 136, 0.3);
        }

        .custom-date-box {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .custom-date-box input[type="date"] {
            font-size: 12px;
            padding: 5px 10px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--card-bg);
            color: var(--text);
        }

        .filter-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-refresh {
            border: 1px solid var(--border);
            background: var(--card-bg);
            color: var(--text);
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .btn-refresh:hover {
            border-color: var(--teal);
            color: var(--teal);
        }

        .btn-refresh.spinning i {
            animation: smt-spin 0.8s linear infinite;
        }

        @keyframes smt-spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .active-filter-badge {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--teal);
            background: rgba(13, 148, 136, 0.1);
            border: 1px solid rgba(13, 148, 136, 0.25);
            padding: 5px 10px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* ── SECTIONS ── */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 24px 0 14px;
            gap: 12px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-grow: 1;
        }

        .section-title h6 {
            margin: 0;
            color: var(--muted);
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
            white-space: nowrap;
        }

        .section-title span.line {
            height: 1px;
            flex: 1;
            background: var(--border);
        }

        /* ── 16 KPI CARDS GRID ── */
        .kpis-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }

        .kpi-card {
            padding: 16px 18px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--card-bg);
            box-shadow: 0 4px 14px rgba(16, 33, 61, 0.03);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(16, 33, 61, 0.08);
            border-color: rgba(13, 148, 136, 0.4);
        }

        .kpi-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .kpi-card label {
            display: block;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .kpi-card h3 {
            margin: 0;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text);
        }

        .kpi-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 18px;
            flex-shrink: 0;
            background: var(--bg);
        }

        .kpi-icon.blue { color: #2563eb; background: rgba(37, 99, 235, 0.1); }
        .kpi-icon.teal { color: #0d9488; background: rgba(13, 148, 136, 0.1); }
        .kpi-icon.purple { color: #7c3aed; background: rgba(124, 58, 237, 0.1); }
        .kpi-icon.warning { color: #d97706; background: rgba(217, 119, 6, 0.1); }
        .kpi-icon.danger { color: #dc2626; background: rgba(220, 38, 38, 0.1); }
        .kpi-icon.success { color: #16a34a; background: rgba(22, 163, 74, 0.1); }

        .kpi-card-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--border);
            margin-top: 12px;
            padding-top: 8px;
        }

        .kpi-card-foot small {
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .kpi-card-foot a {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background: var(--bg);
            color: var(--teal);
            font-size: 11.5px;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .kpi-card-foot a:hover {
            background: var(--teal);
            color: #ffffff;
        }

        /* ── CHART PANELS ── */
        .chart-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 16px rgba(16, 33, 61, 0.03);
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 340px;
        }

        .chart-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
            gap: 12px;
            flex-wrap: wrap;
        }

        .chart-card-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-card-title h6 {
            margin: 0;
            font-size: 13.5px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.01em;
        }

        .chart-card-title small {
            display: block;
            font-size: 11.5px;
            color: var(--muted);
            font-weight: 500;
        }

        .chart-icon {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 15px;
        }

        .chart-wrapper {
            position: relative;
            flex: 1;
            width: 100%;
            min-height: 250px;
        }

        .chart-overlay-spinner {
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.7);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 10;
            border-radius: 10px;
            backdrop-filter: blur(1px);
        }

        body.dark-theme .chart-overlay-spinner {
            background: rgba(17, 26, 46, 0.75);
        }

        /* ── TABLES & PANELS ── */
        .panel {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 4px 16px rgba(16, 33, 61, 0.03);
        }

        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
            gap: 12px;
        }

        .panel-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .panel-title h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 800;
            color: var(--text);
        }

        .panel-title small {
            display: block;
            color: var(--muted);
            font-size: 11.5px;
        }

        .panel-btn {
            background: var(--bg);
            color: var(--teal);
            border: 1px solid var(--border);
        }

        .panel-btn:hover {
            background: var(--teal);
            color: #ffffff;
        }

        .table-wrap {
            overflow-x: auto;
        }

        .table {
            color: var(--text);
            margin: 0;
        }

        .table thead th {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 800;
            color: var(--muted);
            letter-spacing: .05em;
            background: var(--bg);
            border-bottom: 1px solid var(--border);
            padding: 10px 14px;
        }

        .table tbody td {
            font-size: 12.5px;
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
        }

        .entity {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(13, 148, 136, 0.15);
            color: var(--teal);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 12px;
        }

        .entity strong {
            display: block;
            font-size: 13px;
        }

        .entity small {
            color: var(--muted);
            font-size: 11.5px;
        }

        .badge-smt {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        .badge-smt.blue { background: rgba(37, 99, 235, 0.12); color: #2563eb; }
        .badge-smt.teal { background: rgba(13, 148, 136, 0.12); color: #0d9488; }
        .badge-smt.purple { background: rgba(124, 58, 237, 0.12); color: #7c3aed; }
        .badge-smt.warning { background: rgba(217, 119, 6, 0.12); color: #d97706; }
        .badge-smt.danger { background: rgba(220, 38, 38, 0.12); color: #dc2626; }
        .badge-smt.success { background: rgba(22, 163, 74, 0.12); color: #16a34a; }

        .actions {
            display: flex;
            gap: 6px;
        }

        .action {
            border: none;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.15s ease;
        }

        .action.approve { background: #16834b; color: #ffffff; }
        .action.approve:hover { background: #126338; }
        .action.reject { background: rgba(197, 55, 55, 0.12); color: #c53737; border: 1px solid rgba(197, 55, 55, 0.25); }
        .action.reject:hover { background: #c53737; color: #ffffff; }

        /* ── FEEDS ── */
        .feed-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
            gap: 12px;
        }

        .feed-item:last-child {
            border-bottom: none;
        }

        .feed-main {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .feed-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
            background: var(--bg);
        }

        .feed-icon.danger { background: rgba(220, 38, 38, 0.1); color: #dc2626; }
        .feed-icon.teal { background: rgba(13, 148, 136, 0.1); color: #0d9488; }

        .feed-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
        }

        .feed-meta {
            font-size: 11.5px;
            color: var(--muted);
            margin: 2px 0;
        }

        .feed-alert {
            font-size: 11.5px;
            font-weight: 600;
            color: #dc2626;
            margin-top: 4px;
        }

        .feed-side {
            text-align: right;
            flex-shrink: 0;
        }

        .audit-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 11px 14px;
            border-bottom: 1px solid var(--border);
            gap: 12px;
        }

        .audit-item:last-child {
            border-bottom: none;
        }

        .audit-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            text-transform: capitalize;
        }

        .audit-details {
            font-size: 11.5px;
            color: var(--muted);
            margin-top: 2px;
        }

        .empty-state {
            padding: 28px 16px;
            text-align: center;
            color: var(--muted);
            font-size: 12.5px;
        }

        .empty-state i {
            font-size: 26px;
            display: block;
            margin-bottom: 6px;
            color: var(--teal);
        }

        /* ── RESPONSIVE ── */
        @media(max-width: 1299px) {
            .kpis-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media(max-width: 991px) {
            .kpis-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .hero-actions {
                justify-content: flex-start;
                margin-top: 14px;
            }
        }

        @media(max-width: 576px) {
            .kpis-grid {
                grid-template-columns: 1fr;
            }
            .filter-toolbar {
                flex-direction: column;
                align-items: flex-start;
            }
            .filter-left, .filter-right {
                width: 100%;
            }
            .period-pills {
                width: 100%;
                overflow-x: auto;
            }
        }
    </style>
@endpush

@section('content')
    <div class="authority-dashboard" id="authorityDashboardContainer">

        {{-- HERO CENTRAL COMMAND BANNER --}}
        <div class="hero">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="eyebrow"><i class="bi bi-shield-check"></i> Authority Central Command</span>
                    <h1>Welcome back, {{ Auth::user()->first_name ?? Auth::user()->name }}</h1>
                    <p>Real-time national pharmaceutical surveillance and analytics. Monitor manufacturing output, verify licensed
                        distributors, inspect suspicious QR scans, track supply-chain custody and issue regulatory recalls.
                    </p>
                    <div>
                        <span class="hero-status"><i class="dot"></i> Blockchain <strong>Sync Active #849,201</strong></span>
                        <span class="hero-status"><i class="bi bi-shield-check text-success"></i> Regulatory Network <strong>Operational</strong></span>
                        <span class="hero-status"><i class="bi bi-clock"></i> Surveillance <strong>24/7 Real-Time</strong></span>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="hero-actions">
                        <button class="hero-btn" data-bs-toggle="modal" data-bs-target="#quickRecallModal">
                            <i class="bi bi-exclamation-triangle-fill text-warning"></i> Emergency Recall
                        </button>
                        <a href="{{ route('admin.audit-logs') }}" class="hero-btn">
                            <i class="bi bi-journal-check"></i> Audit Log
                        </a>
                        <a href="{{ route('admin.reports.export') }}" class="hero-btn">
                            <i class="bi bi-download"></i> Export Data
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- DASHBOARD-WIDE DATE RANGE FILTER TOOLBAR --}}
        <div class="filter-toolbar">
            <div class="filter-left">
                <span class="filter-label"><i class="bi bi-funnel-fill text-teal"></i> Surveillance Window:</span>
                <div class="period-pills" id="periodPills">
                    <button type="button" class="period-pill {{ ($filterRange['period'] ?? '30d') === '7d' ? 'active' : '' }}" data-period="7d">7 Days</button>
                    <button type="button" class="period-pill {{ ($filterRange['period'] ?? '30d') === '30d' ? 'active' : '' }}" data-period="30d">30 Days</button>
                    <button type="button" class="period-pill {{ ($filterRange['period'] ?? '30d') === '90d' ? 'active' : '' }}" data-period="90d">90 Days</button>
                    <button type="button" class="period-pill {{ ($filterRange['period'] ?? '30d') === 'year' ? 'active' : '' }}" data-period="year">This Year</button>
                    <button type="button" class="period-pill {{ ($filterRange['period'] ?? '30d') === 'custom' ? 'active' : '' }}" data-period="custom" id="customPillBtn">Custom</button>
                </div>

                {{-- Custom Date Range Inputs --}}
                <div class="custom-date-box {{ ($filterRange['period'] ?? '30d') === 'custom' ? '' : 'd-none' }}" id="customDateRangeBox">
                    <input type="date" id="filterStartDate" value="{{ $filterRange['start_date'] ?? '' }}" max="{{ date('Y-m-d') }}">
                    <span class="text-muted small">to</span>
                    <input type="date" id="filterEndDate" value="{{ $filterRange['end_date'] ?? '' }}" max="{{ date('Y-m-d') }}">
                    <button type="button" class="btn btn-sm btn-primary" id="btnApplyCustomDate" style="padding: 4px 10px; font-size: 11.5px; border-radius: 6px;">
                        Apply
                    </button>
                </div>
            </div>

            <div class="filter-right">
                <span class="active-filter-badge" id="activeFilterBadge">
                    <i class="bi bi-calendar-event"></i>
                    <span id="activeFilterLabel">{{ $filterRange['label'] ?? 'Last 30 Days' }}</span>
                </span>
                <button type="button" class="btn-refresh" id="btnRefreshDashboard" title="Refresh Live Surveillance Data">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>Refresh</span>
                </button>
            </div>
        </div>

        {{-- SECTION: 16 REAL-TIME DATABASE KPI CARDS --}}
        <div class="section-header">
            <div class="section-title">
                <h6><i class="bi bi-speedometer2 text-teal me-1"></i> National Pharmaceutical Regulatory Indicators (16 KPIs)</h6>
                <span class="line"></span>
            </div>
        </div>

        <div class="kpis-grid" id="kpisContainer">
            @foreach($kpiCards as $kpi)
                <div class="kpi-card" data-kpi-id="{{ $kpi['id'] }}">
                    <div class="kpi-card-top">
                        <div>
                            <label>{{ $kpi['title'] }}</label>
                            <h3 class="kpi-val">{{ number_format($kpi['value']) }}</h3>
                        </div>
                        <div class="kpi-icon {{ $kpi['color'] }}">
                            <i class="bi {{ $kpi['icon'] }}"></i>
                        </div>
                    </div>
                    <div class="kpi-card-foot">
                        <small class="kpi-period-text">
                            @if(str_contains($kpi['period_text'], '+'))
                                <span class="text-success fw-bold"><i class="bi bi-graph-up-arrow"></i> {{ $kpi['period_text'] }}</span>
                            @else
                                {{ $kpi['period_text'] }}
                            @endif
                        </small>
                        @if(!empty($kpi['url']))
                            <a href="{{ $kpi['url'] }}" title="Open Module"><i class="bi bi-arrow-up-right"></i></a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- SECTION: INTERACTIVE ANALYTICS & SURVEILLANCE GRAPHS --}}
        <div class="section-header">
            <div class="section-title">
                <h6><i class="bi bi-graph-up text-primary me-1"></i> Interactive Supply Chain & Regulatory Analytics (8 Graphs)</h6>
                <span class="line"></span>
            </div>
        </div>

        {{-- TIER 1: SUPPLY CHAIN ACTIVITY (LINE) & BATCH STATUS (DOUGHNUT) --}}
        <div class="row g-3 mb-3">
            <div class="col-lg-8">
                <div class="chart-card">
                    <div class="chart-overlay-spinner" id="spinnerSupplyChain">
                        <div class="spinner-border text-teal" role="status"></div>
                    </div>
                    <div class="chart-card-head">
                        <div class="chart-card-title">
                            <div class="chart-icon" style="background: rgba(37,99,235,0.1); color: #2563eb;"><i class="bi bi-activity"></i></div>
                            <div>
                                <h6>Graph 1: Supply Chain Activity & Custody Flow</h6>
                                <small>Orders created/approved vs Shipments created/delivered over surveillance window</small>
                            </div>
                        </div>
                        <span class="badge-smt blue"><i class="bi bi-broadcast me-1"></i> Line Telemetry</span>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="chartSupplyChain"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="chart-card">
                    <div class="chart-overlay-spinner" id="spinnerBatchStatus">
                        <div class="spinner-border text-teal" role="status"></div>
                    </div>
                    <div class="chart-card-head">
                        <div class="chart-card-title">
                            <div class="chart-icon" style="background: rgba(13,148,136,0.1); color: #0d9488;"><i class="bi bi-pie-chart-fill"></i></div>
                            <div>
                                <h6>Graph 2: Batch Status Distribution</h6>
                                <small>Released, QC quarantine, on hold, recalled and expired lots</small>
                            </div>
                        </div>
                        <span class="badge-smt teal"><i class="bi bi-disc me-1"></i> Doughnut</span>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="chartBatchStatus"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- TIER 2: ORGANIZATION VERIFICATION (DOUGHNUT) & PRODUCTION ANALYTICS (BAR) --}}
        <div class="row g-3 mb-3">
            <div class="col-lg-4">
                <div class="chart-card">
                    <div class="chart-overlay-spinner" id="spinnerOrgStatus">
                        <div class="spinner-border text-teal" role="status"></div>
                    </div>
                    <div class="chart-card-head">
                        <div class="chart-card-title">
                            <div class="chart-icon" style="background: rgba(124,58,237,0.1); color: #7c3aed;"><i class="bi bi-building-check"></i></div>
                            <div>
                                <h6>Graph 3: Organization Verification</h6>
                                <small>Approved GMP/GSP, pending review, suspended & rejected entities</small>
                            </div>
                        </div>
                        <span class="badge-smt purple"><i class="bi bi-shield-check me-1"></i> Audit</span>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="chartOrgStatus"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="chart-card">
                    <div class="chart-overlay-spinner" id="spinnerProduction">
                        <div class="spinner-border text-teal" role="status"></div>
                    </div>
                    <div class="chart-card-head">
                        <div class="chart-card-title">
                            <div class="chart-icon" style="background: rgba(16,185,129,0.1); color: #10b981;"><i class="bi bi-capsule"></i></div>
                            <div>
                                <h6>Graph 4: Production Volume & QC Testing Outcomes</h6>
                                <small>Manufacturing output (units produced) vs Quality Control lab pass/fail tests</small>
                            </div>
                        </div>
                        <span class="badge-smt success"><i class="bi bi-bar-chart-fill me-1"></i> Volume & QA</span>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="chartProduction"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- TIER 3: RECALL ANALYTICS, SHELF-LIFE EXPIRY, & SHIPMENT PERFORMANCE --}}
        <div class="row g-3 mb-3">
            <div class="col-lg-4">
                <div class="chart-card">
                    <div class="chart-overlay-spinner" id="spinnerRecalls">
                        <div class="spinner-border text-teal" role="status"></div>
                    </div>
                    <div class="chart-card-head">
                        <div class="chart-card-title">
                            <div class="chart-icon" style="background: rgba(220,38,38,0.1); color: #dc2626;"><i class="bi bi-megaphone-fill"></i></div>
                            <div>
                                <h6>Graph 5: Recall Analytics & Quarantine</h6>
                                <small>Total cases, active recalls, affected batches & returned stock</small>
                            </div>
                        </div>
                        <span class="badge-smt danger"><i class="bi bi-exclamation-octagon me-1"></i> Recalls</span>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="chartRecalls"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="chart-card">
                    <div class="chart-overlay-spinner" id="spinnerExpiry">
                        <div class="spinner-border text-teal" role="status"></div>
                    </div>
                    <div class="chart-card-head">
                        <div class="chart-card-title">
                            <div class="chart-icon" style="background: rgba(217,119,6,0.1); color: #d97706;"><i class="bi bi-clock-history"></i></div>
                            <div>
                                <h6>Graph 6: Expiry Horizon Monitoring</h6>
                                <small>Mutually exclusive batches: Expired, <30d, 31-60d, 61-90d, Safe</small>
                            </div>
                        </div>
                        <span class="badge-smt warning"><i class="bi bi-hourglass-bottom me-1"></i> Shelf-Life</span>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="chartExpiry"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="chart-card">
                    <div class="chart-overlay-spinner" id="spinnerShipments">
                        <div class="spinner-border text-teal" role="status"></div>
                    </div>
                    <div class="chart-card-head">
                        <div class="chart-card-title">
                            <div class="chart-icon" style="background: rgba(13,148,136,0.1); color: #0d9488;"><i class="bi bi-truck-front-fill"></i></div>
                            <div>
                                <h6>Graph 8: Shipment Logistics Performance</h6>
                                <small>Pending, in-transit, delivered, delayed/temperature alerts & cancelled</small>
                            </div>
                        </div>
                        <span class="badge-smt teal"><i class="bi bi-box-seam me-1"></i> Logistics</span>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="chartShipments"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- TIER 4: USER REGISTRATION TRENDS (AREA) --}}
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="chart-card">
                    <div class="chart-overlay-spinner" id="spinnerUserTrends">
                        <div class="spinner-border text-teal" role="status"></div>
                    </div>
                    <div class="chart-card-head">
                        <div class="chart-card-title">
                            <div class="chart-icon" style="background: rgba(37,99,235,0.1); color: #2563eb;"><i class="bi bi-person-lines-fill"></i></div>
                            <div>
                                <h6>Graph 7: Organization & User Registration Growth Trends</h6>
                                <small>New manufacturers, licensed wholesale distributors, and dispensing pharmacies onboarding over time</small>
                            </div>
                        </div>
                        <span class="badge-smt blue"><i class="bi bi-graph-up me-1"></i> Area Trends</span>
                    </div>
                    <div class="chart-wrapper" style="min-height: 280px;">
                        <canvas id="chartUserTrends"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION: REGULATORY ACTIONS & PENDING VERIFICATIONS --}}
        <div class="section-header">
            <div class="section-title">
                <h6><i class="bi bi-shield-lock text-warning me-1"></i> Regulatory Review & Entity Applications</h6>
                <span class="line"></span>
            </div>
        </div>

        <div class="panel mb-4">
            <div class="panel-head">
                <div class="panel-title">
                    <div class="kpi-icon warning" style="width: 34px; height: 34px; font-size: 16px;"><i class="bi bi-person-check-fill"></i></div>
                    <div>
                        <h6>Pending Organization Applications</h6>
                        <small>Verify licenses, WHO-GMP certifications, and issue national access credentials.</small>
                    </div>
                </div>
                <span class="badge-smt warning">{{ $pendingUsers->count() }} Waiting</span>
            </div>

            <div class="table-wrap">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>Role</th>
                            <th>License</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingUsers as $user)
                            <tr>
                                <td>
                                    <div class="entity">
                                        <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                        <div><strong>{{ $user->name }}</strong><small>{{ $user->organization_name }}</small></div>
                                    </div>
                                </td>
                                <td>
                                    @if($user->role === 'manufacturer' || $user->manufacturerProfile)
                                        <span class="badge-smt blue">Manufacturer</span>
                                    @elseif($user->role === 'pharmacy' || ($user->distributorProfile && $user->distributorProfile->organization_type === 'pharmacy'))
                                        <span class="badge-smt purple">Pharmacy</span>
                                    @elseif($user->role === 'distributor' || $user->role === 'distributor_pharmacy')
                                        <span class="badge-smt teal">Distributor</span>
                                    @else
                                        <span class="badge-smt blue">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <code class="text-teal">
                                        {{ $user->manufacturerProfile->license_number ?? $user->distributorProfile->license_number ?? 'Standard' }}
                                    </code>
                                </td>
                                <td>{{ $user->email }}<br><small class="text-muted">{{ $user->phone ?? 'N/A' }}</small></td>
                                <td><span class="badge-smt warning"><i class="bi bi-clock"></i> Pending</span></td>
                                <td>{{ $user->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <div class="actions">
                                        <form method="POST" action="{{ route('admin.users.approve', $user->id) }}">
                                            @csrf
                                            <button type="submit" class="action approve"><i class="bi bi-check-lg"></i> Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.reject', $user->id) }}">
                                            @csrf
                                            <button type="submit" class="action reject" onclick="return confirm('Are you sure you want to reject this application?')">
                                                <i class="bi bi-x-lg"></i> Reject
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="bi bi-check-circle-fill"></i>
                                        No pending applications. All entity registrations are currently verified.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- SECTION: LIVE SURVEILLANCE & THREAT INTELLIGENCE --}}
        <div class="section-header">
            <div class="section-title">
                <h6><i class="bi bi-broadcast text-danger me-1"></i> Live Field Telemetry & Security Surveillance</h6>
                <span class="line"></span>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-lg-6">
                <div class="panel h-100">
                    <div class="panel-head">
                        <div class="panel-title">
                            <div class="kpi-icon danger" style="width: 34px; height: 34px; font-size: 16px;"><i class="bi bi-qr-code-scan"></i></div>
                            <div>
                                <h6>Suspicious & Counterfeit QR Scan Alerts</h6>
                                <small>Field verification alerts requiring regulatory inspection.</small>
                            </div>
                        </div>
                        <a href="{{ route('admin.verifications') }}" class="panel-btn">View All Alerts</a>
                    </div>

                    @forelse($suspiciousLogs as $log)
                        <div class="feed-item">
                            <div class="feed-main">
                                <div class="feed-icon danger"><i class="bi bi-shield-x"></i></div>
                                <div>
                                    <div class="feed-title">{{ $log->product_name ?? 'Pharmaceutical Item' }}</div>
                                    <div class="feed-meta">Serial: <code>{{ $log->serial_number }}</code> · {{ $log->location_city ?? 'Unknown' }}</div>
                                    <div class="feed-alert"><i class="bi bi-exclamation-circle-fill"></i> {{ $log->alert_message }}</div>
                                </div>
                            </div>
                            <div class="feed-side">
                                <span class="badge-smt danger">Risk {{ $log->risk_score }}%</span>
                                <form method="POST" action="{{ route('admin.verifications.resolve', $log->id) }}" class="mt-2">
                                    @csrf
                                    <button type="submit" class="action reject">Resolve</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="bi bi-shield-check"></i>
                            No active counterfeit threats detected in the surveillance window.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-6">
                <div class="panel h-100">
                    <div class="panel-head">
                        <div class="panel-title">
                            <div class="kpi-icon teal" style="width: 34px; height: 34px; font-size: 16px;"><i class="bi bi-truck"></i></div>
                            <div>
                                <h6>Live Supply Chain Shipments</h6>
                                <small>Real-time freight custody transfers and cold-chain status.</small>
                            </div>
                        </div>
                        <a href="{{ route('admin.shipments') }}" class="panel-btn">View All Freight</a>
                    </div>

                    @forelse($activeShipmentsList as $shipment)
                        <div class="feed-item">
                            <div class="feed-main">
                                <div class="feed-icon teal"><i class="bi bi-box-arrow-up-right"></i></div>
                                <div>
                                    <div class="feed-title">{{ $shipment->product_name }} ({{ number_format($shipment->quantity) }} units)</div>
                                    <div class="feed-meta">Tracking: <code>{{ $shipment->tracking_number }}</code> · To: {{ $shipment->receiver_name }}</div>
                                    <div class="feed-meta">{{ $shipment->origin_address }} → {{ $shipment->destination_address }}</div>
                                </div>
                            </div>
                            <div class="feed-side">
                                <span class="badge-smt {{ $shipment->temperature_alert ? 'danger' : 'blue' }}">
                                    {{ $shipment->temperature_alert ? 'Temp Alert' : 'In Transit' }}
                                </span>
                                <small class="d-block text-muted mt-1">
                                    ETA: {{ $shipment->estimated_delivery ? $shipment->estimated_delivery->format('M d') : 'Pending' }}
                                </small>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="bi bi-truck"></i>
                            No active shipments currently in transit.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- SECTION: AUDIT LOG TRAIL --}}
        <div class="section-header">
            <div class="section-title">
                <h6><i class="bi bi-journal-check text-teal me-1"></i> Regulatory Audit Trail Intelligence</h6>
                <span class="line"></span>
            </div>
        </div>

        <div class="panel mb-4">
            <div class="panel-head">
                <div class="panel-title">
                    <div class="kpi-icon teal" style="width: 34px; height: 34px; font-size: 16px;"><i class="bi bi-journal-check"></i></div>
                    <div>
                        <h6>System & Supply Chain Audit Trail</h6>
                        <small>Latest administrative, batch release, and custody transfer events.</small>
                    </div>
                </div>
                <a href="{{ route('admin.audit-logs') }}" class="panel-btn">Full Audit Log</a>
            </div>

            @forelse($recentActivities->take(10) as $activity)
                <div class="audit-item">
                    <div>
                        <div class="audit-title"><i class="bi bi-dot text-teal"></i>{{ str_replace('_', ' ', $activity->action) }}</div>
                        <div class="audit-details">{{ Str::limit($activity->formatted_details, 120) }}</div>
                    </div>
                    <div class="feed-side">
                        <span class="badge-smt blue">{{ $activity->category }}</span>
                        <small class="d-block text-muted mt-1">{{ $activity->created_at->diffForHumans() }}</small>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="bi bi-journal-x"></i>
                    No audit logs recorded yet.
                </div>
            @endforelse
        </div>

        {{-- EMERGENCY RECALL MODAL --}}
        <div class="modal fade" id="quickRecallModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill me-1"></i> Issue Regulatory Product Recall</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <form method="POST" action="{{ route('admin.batches.recall', 1) }}" id="modalRecallForm">
                        @csrf
                        <div class="modal-body">
                            <p class="text-muted small">
                                Issuing a recall marks the targeted lot as <strong>RECALLED</strong>, locks downstream dispensing, freezes distributor shipments, and sends instant emergency alerts across the network.
                            </p>

                            <label class="form-label fw-bold">Target Batch *</label>
                            <select class="form-select mb-3" onchange="document.getElementById('modalRecallForm').action='/admin/batches/'+this.value+'/recall'" required>
                                @foreach($recentBatches as $batch)
                                    <option value="{{ $batch->id }}">
                                        {{ $batch->batch_number }} — {{ $batch->product->product_name ?? 'Medicine' }} ({{ $batch->manufacturer->name ?? 'Mfg' }})
                                    </option>
                                @endforeach
                            </select>

                            <label class="form-label fw-bold">Regulatory Recall Reason *</label>
                            <textarea name="recall_reason" class="form-control" rows="4" required placeholder="Specify failure reason, contamination risk, or QC failure..."></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger btn-sm fw-bold">
                                <i class="bi bi-megaphone-fill me-1"></i> Broadcast Regulatory Recall
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    {{-- Chart.js 4.4.2 CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

    <script>
        (function() {
            'use strict';

            // Initial server-rendered payload
            let analyticsData = @json($analytics ?? []);
            let currentPeriod = "{{ $filterRange['period'] ?? '30d' }}";
            let startDate = "{{ $filterRange['start_date'] ?? '' }}";
            let endDate = "{{ $filterRange['end_date'] ?? '' }}";

            // Chart instances dictionary
            const charts = {};

            // Theme colors provider
            function getThemeConfig() {
                const isDark = document.body.classList.contains('dark-theme');
                return {
                    textColor: isDark ? '#94A3B8' : '#475569',
                    gridColor: isDark ? 'rgba(255, 255, 255, 0.07)' : 'rgba(0, 0, 0, 0.06)',
                    tooltipBg: isDark ? '#1E293B' : '#0F172A',
                    fontFamily: "'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif"
                };
            }

            // Universal Chart.js defaults
            Chart.defaults.font.family = getThemeConfig().fontFamily;
            Chart.defaults.color = getThemeConfig().textColor;

            // 1. Initialize Graph 1: Supply Chain Activity (Line)
            function initSupplyChainChart(data) {
                const ctx = document.getElementById('chartSupplyChain');
                if (!ctx) return;
                const cfg = getThemeConfig();

                if (charts.supplyChain) {
                    charts.supplyChain.destroy();
                }

                charts.supplyChain = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels || [],
                        datasets: data.datasets || []
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { color: cfg.textColor, boxWidth: 12, usePointStyle: true, font: { size: 11.5, weight: '600' } }
                            },
                            tooltip: {
                                backgroundColor: cfg.tooltipBg,
                                padding: 10,
                                cornerRadius: 8
                            }
                        },
                        scales: {
                            x: {
                                grid: { color: cfg.gridColor },
                                ticks: { color: cfg.textColor, font: { size: 11 } }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: cfg.gridColor },
                                ticks: { color: cfg.textColor, precision: 0, font: { size: 11 } }
                            }
                        }
                    }
                });
            }

            // 2. Initialize Graph 2: Batch Status Distribution (Doughnut)
            function initBatchStatusChart(data) {
                const ctx = document.getElementById('chartBatchStatus');
                if (!ctx) return;
                const cfg = getThemeConfig();

                if (charts.batchStatus) {
                    charts.batchStatus.destroy();
                }

                charts.batchStatus = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: data.labels || [],
                        datasets: data.datasets || []
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { color: cfg.textColor, boxWidth: 12, font: { size: 11 } }
                            },
                            tooltip: {
                                backgroundColor: cfg.tooltipBg,
                                padding: 10,
                                cornerRadius: 8
                            }
                        }
                    }
                });
            }

            // 3. Initialize Graph 3: Organization Verification (Doughnut)
            function initOrgStatusChart(data) {
                const ctx = document.getElementById('chartOrgStatus');
                if (!ctx) return;
                const cfg = getThemeConfig();

                if (charts.orgStatus) {
                    charts.orgStatus.destroy();
                }

                charts.orgStatus = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: data.labels || [],
                        datasets: data.datasets || []
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { color: cfg.textColor, boxWidth: 12, font: { size: 11 } }
                            },
                            tooltip: {
                                backgroundColor: cfg.tooltipBg,
                                padding: 10,
                                cornerRadius: 8
                            }
                        }
                    }
                });
            }

            // 4. Initialize Graph 4: Production Analytics (Bar)
            function initProductionChart(data) {
                const ctx = document.getElementById('chartProduction');
                if (!ctx) return;
                const cfg = getThemeConfig();

                if (charts.production) {
                    charts.production.destroy();
                }

                charts.production = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels || [],
                        datasets: data.datasets || []
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { color: cfg.textColor, boxWidth: 12, usePointStyle: true, font: { size: 11.5, weight: '600' } }
                            },
                            tooltip: {
                                backgroundColor: cfg.tooltipBg,
                                padding: 10,
                                cornerRadius: 8
                            }
                        },
                        scales: {
                            x: {
                                grid: { color: cfg.gridColor },
                                ticks: { color: cfg.textColor, font: { size: 11 } }
                            },
                            y: {
                                type: 'linear',
                                display: true,
                                position: 'left',
                                beginAtZero: true,
                                grid: { color: cfg.gridColor },
                                ticks: { color: cfg.textColor, font: { size: 11 } },
                                title: { display: true, text: 'Units Produced', color: cfg.textColor, font: { size: 10 } }
                            },
                            y1: {
                                type: 'linear',
                                display: true,
                                position: 'right',
                                beginAtZero: true,
                                grid: { drawOnChartArea: false },
                                ticks: { color: cfg.textColor, precision: 0, font: { size: 11 } },
                                title: { display: true, text: 'QC Tests', color: cfg.textColor, font: { size: 10 } }
                            }
                        }
                    }
                });
            }

            // 5. Initialize Graph 5: Recall Analytics (Bar)
            function initRecallsChart(data) {
                const ctx = document.getElementById('chartRecalls');
                if (!ctx) return;
                const cfg = getThemeConfig();

                if (charts.recalls) {
                    charts.recalls.destroy();
                }

                charts.recalls = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels || [],
                        datasets: data.datasets || []
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { backgroundColor: cfg.tooltipBg, padding: 10, cornerRadius: 8 }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: cfg.textColor, font: { size: 10.5 } }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: cfg.gridColor },
                                ticks: { color: cfg.textColor, precision: 0, font: { size: 11 } }
                            }
                        }
                    }
                });
            }

            // 6. Initialize Graph 6: Expiry Monitoring (Bar)
            function initExpiryChart(data) {
                const ctx = document.getElementById('chartExpiry');
                if (!ctx) return;
                const cfg = getThemeConfig();

                if (charts.expiry) {
                    charts.expiry.destroy();
                }

                charts.expiry = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels || [],
                        datasets: data.datasets || []
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { backgroundColor: cfg.tooltipBg, padding: 10, cornerRadius: 8 }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: cfg.textColor, font: { size: 10.5 } }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: cfg.gridColor },
                                ticks: { color: cfg.textColor, precision: 0, font: { size: 11 } }
                            }
                        }
                    }
                });
            }

            // 7. Initialize Graph 7: User Registration Trends (Area)
            function initUserTrendsChart(data) {
                const ctx = document.getElementById('chartUserTrends');
                if (!ctx) return;
                const cfg = getThemeConfig();

                if (charts.userTrends) {
                    charts.userTrends.destroy();
                }

                charts.userTrends = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels || [],
                        datasets: data.datasets || []
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { color: cfg.textColor, boxWidth: 12, usePointStyle: true, font: { size: 11.5, weight: '600' } }
                            },
                            tooltip: { backgroundColor: cfg.tooltipBg, padding: 10, cornerRadius: 8 }
                        },
                        scales: {
                            x: {
                                grid: { color: cfg.gridColor },
                                ticks: { color: cfg.textColor, font: { size: 11 } }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: cfg.gridColor },
                                ticks: { color: cfg.textColor, precision: 0, font: { size: 11 } }
                            }
                        }
                    }
                });
            }

            // 8. Initialize Graph 8: Shipment Performance (Bar)
            function initShipmentsChart(data) {
                const ctx = document.getElementById('chartShipments');
                if (!ctx) return;
                const cfg = getThemeConfig();

                if (charts.shipments) {
                    charts.shipments.destroy();
                }

                charts.shipments = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels || [],
                        datasets: data.datasets || []
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { backgroundColor: cfg.tooltipBg, padding: 10, cornerRadius: 8 }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: cfg.textColor, font: { size: 10.5 } }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: cfg.gridColor },
                                ticks: { color: cfg.textColor, precision: 0, font: { size: 11 } }
                            }
                        }
                    }
                });
            }

            // Render all 8 charts from dataset
            function renderAllCharts(graphs) {
                if (!graphs) return;
                if (graphs.supply_chain_activity) initSupplyChainChart(graphs.supply_chain_activity);
                if (graphs.batch_status) initBatchStatusChart(graphs.batch_status);
                if (graphs.organization_status) initOrgStatusChart(graphs.organization_status);
                if (graphs.production_analytics) initProductionChart(graphs.production_analytics);
                if (graphs.recall_analytics) initRecallsChart(graphs.recall_analytics);
                if (graphs.expiry_monitoring) initExpiryChart(graphs.expiry_monitoring);
                if (graphs.user_registration_trends) initUserTrendsChart(graphs.user_registration_trends);
                if (graphs.shipment_performance) initShipmentsChart(graphs.shipment_performance);
            }

            // Update KPI cards dynamically
            function updateKpiCards(kpis) {
                if (!Array.isArray(kpis)) return;
                kpis.forEach(kpi => {
                    const card = document.querySelector(`.kpi-card[data-kpi-id="${kpi.id}"]`);
                    if (card) {
                        const valEl = card.querySelector('.kpi-val');
                        const periodEl = card.querySelector('.kpi-period-text');
                        if (valEl) valEl.textContent = Number(kpi.value).toLocaleString();
                        if (periodEl) {
                            if (kpi.period_text.includes('+')) {
                                periodEl.innerHTML = `<span class="text-success fw-bold"><i class="bi bi-graph-up-arrow"></i> ${kpi.period_text}</span>`;
                            } else {
                                periodEl.textContent = kpi.period_text;
                            }
                        }
                    }
                });
            }

            // Show or hide loading overlays on charts
            function toggleChartSpinners(show) {
                const spinners = document.querySelectorAll('.chart-overlay-spinner');
                spinners.forEach(s => s.style.display = show ? 'flex' : 'none');
                const btn = document.getElementById('btnRefreshDashboard');
                if (btn) {
                    if (show) btn.classList.add('spinning');
                    else btn.classList.remove('spinning');
                }
            }

            // AJAX data fetcher for dynamic filter updates
            async function fetchAnalytics(period, start = '', end = '') {
                toggleChartSpinners(true);
                try {
                    const params = new URLSearchParams();
                    params.append('period', period);
                    if (start) params.append('start_date', start);
                    if (end) params.append('end_date', end);

                    const response = await fetch(`{{ route('admin.analytics.data') }}?${params.toString()}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }

                    const json = await response.json();
                    analyticsData = json;

                    // Update UI components
                    if (json.range) {
                        const lbl = document.getElementById('activeFilterLabel');
                        if (lbl) lbl.textContent = json.range.label;
                    }
                    if (json.kpis) {
                        updateKpiCards(json.kpis);
                    }
                    if (json.graphs) {
                        renderAllCharts(json.graphs);
                    }

                    // Update active pill state
                    document.querySelectorAll('.period-pill').forEach(btn => {
                        btn.classList.toggle('active', btn.getAttribute('data-period') === period);
                    });

                } catch (err) {
                    console.error('Failed to fetch analytics:', err);
                } finally {
                    toggleChartSpinners(false);
                }
            }

            // Event Listeners for Filters
            document.addEventListener('DOMContentLoaded', function() {
                // Initial render of charts from server data
                if (analyticsData && analyticsData.graphs) {
                    renderAllCharts(analyticsData.graphs);
                }

                // Filter Pill Clicks
                document.querySelectorAll('.period-pill').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const p = this.getAttribute('data-period');
                        const customBox = document.getElementById('customDateRangeBox');
                        
                        if (p === 'custom') {
                            if (customBox) customBox.classList.remove('d-none');
                            document.querySelectorAll('.period-pill').forEach(b => b.classList.remove('active'));
                            this.classList.add('active');
                        } else {
                            if (customBox) customBox.classList.add('d-none');
                            currentPeriod = p;
                            fetchAnalytics(p);
                        }
                    });
                });

                // Apply Custom Date Range
                const btnApplyCustom = document.getElementById('btnApplyCustomDate');
                if (btnApplyCustom) {
                    btnApplyCustom.addEventListener('click', function() {
                        const s = document.getElementById('filterStartDate').value;
                        const e = document.getElementById('filterEndDate').value;
                        if (!s || !e) {
                            alert('Please select both start and end dates.');
                            return;
                        }
                        if (s > e) {
                            alert('Start date must be before or equal to end date.');
                            return;
                        }
                        currentPeriod = 'custom';
                        startDate = s;
                        endDate = e;
                        fetchAnalytics('custom', s, e);
                    });
                }

                // Refresh Button
                const btnRefresh = document.getElementById('btnRefreshDashboard');
                if (btnRefresh) {
                    btnRefresh.addEventListener('click', function() {
                        if (currentPeriod === 'custom') {
                            fetchAnalytics('custom', startDate, endDate);
                        } else {
                            fetchAnalytics(currentPeriod);
                        }
                    });
                }

                // Theme Toggle Observer: re-style charts when theme changes
                const observer = new MutationObserver(function(mutations) {
                    mutations.forEach(function(mutation) {
                        if (mutation.attributeName === 'class') {
                            const cfg = getThemeConfig();
                            Chart.defaults.color = cfg.textColor;
                            Object.values(charts).forEach(c => {
                                if (c && c.options) {
                                    if (c.options.scales) {
                                        Object.values(c.options.scales).forEach(scale => {
                                            if (scale.ticks) scale.ticks.color = cfg.textColor;
                                            if (scale.grid) scale.grid.color = cfg.gridColor;
                                        });
                                    }
                                    if (c.options.plugins && c.options.plugins.legend) {
                                        c.options.plugins.legend.labels.color = cfg.textColor;
                                    }
                                    c.update('none');
                                }
                            });
                        }
                    });
                });

                observer.observe(document.body, { attributes: true });
            });

        })();
    </script>
@endpush
