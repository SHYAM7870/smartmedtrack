<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartMedTrack — Supply Chain & Distribution Hub')</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS, Bootstrap Icons & FontAwesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/smartmedtrack-theme.css') }}">

    <style>
        :root {
            /* ── ENTERPRISE PALETTE (DEEP NAVY & SOPHISTICATED TEAL) ── */
            --smt-navy-primary: #14243A;
            --smt-navy-secondary: #1D3552;
            --smt-navy-dark: #0A1422;
            --smt-teal: #0F9D92;
            --smt-teal-hover: #0c8279;
            --smt-teal-light: #E6F8F6;
            --smt-teal-glow: rgba(15, 157, 146, 0.22);
            --smt-mint: #DDF5F0;
            
            --smt-radius-sm: 8px;
            --smt-radius: 14px;
            --smt-radius-lg: 20px;
            --smt-radius-pill: 9999px;
            --smt-sidebar-width: 275px;
            --smt-font-sans: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --smt-font-mono: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            --smt-transition-fast: 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            --smt-transition-normal: 0.25s cubic-bezier(0.4, 0, 0.2, 1);

            /* Semantic Accents */
            --smt-success: #15803D;
            --smt-success-bg: #EAF7F0;
            --smt-success-border: #B7E8CE;
            --smt-warning: #B7791F;
            --smt-warning-bg: #FEF7E6;
            --smt-warning-border: #FCDFA0;
            --smt-danger: #C2413B;
            --smt-danger-bg: #FDF2F2;
            --smt-danger-border: #F8BEBE;
            --smt-info: #2563EB;
            --smt-info-bg: #EEF3FC;
            --smt-info-border: #C6D6F8;
        }

        /* ── LIGHT THEME (DEFAULT ENTERPRISE WORKSPACE) ── */
        body.light-theme {
            --smt-bg: #F4F7FB;
            --smt-card-bg: #FFFFFF;
            --smt-card-border: #E3E9F0;
            --smt-card-border-hover: rgba(15, 157, 146, 0.45);
            --smt-border: #E3E9F0;
            --smt-border-subtle: #EEF2F6;
            --smt-text-dark: #17263C;
            --smt-text-muted: #66758A;
            --smt-input-bg: #FFFFFF;
            --smt-input-border: #D1DCE8;
            --smt-input-focus: #0F9D92;
            --smt-table-head: #F8FAFC;
            --smt-table-hover: #F8FBFE;
            --smt-table-border: #EBF0F6;
            --smt-shadow-xs: 0 1px 2px rgba(20, 36, 58, 0.04);
            --smt-shadow-sm: 0 2px 6px rgba(20, 36, 58, 0.05);
            --smt-shadow-md: 0 8px 24px -4px rgba(20, 36, 58, 0.08);
            --smt-shadow-lg: 0 16px 38px -4px rgba(20, 36, 58, 0.12);
            --smt-sidebar-bg: linear-gradient(180deg, #14243A 0%, #101E31 50%, #0A1422 100%);
            --smt-sidebar-border: rgba(255, 255, 255, 0.08);
            --smt-topbar-bg: rgba(255, 255, 255, 0.94);
            --smt-topbar-border: #E3E9F0;
            background-color: var(--smt-bg);
            color: var(--smt-text-dark);
        }

        /* ── DARK THEME (SOPHISTICATED DEEP NAVY) ── */
        body.dark-theme {
            --smt-bg: #09121E;
            --smt-card-bg: #112033;
            --smt-card-border: rgba(255, 255, 255, 0.08);
            --smt-card-border-hover: rgba(15, 157, 146, 0.5);
            --smt-border: rgba(255, 255, 255, 0.08);
            --smt-border-subtle: rgba(255, 255, 255, 0.05);
            --smt-text-dark: #F8FAFC;
            --smt-text-muted: #94A3B8;
            --smt-input-bg: #0B1726;
            --smt-input-border: rgba(255, 255, 255, 0.14);
            --smt-input-focus: #0F9D92;
            --smt-table-head: #0D1929;
            --smt-table-hover: rgba(255, 255, 255, 0.03);
            --smt-table-border: rgba(255, 255, 255, 0.07);
            --smt-shadow-xs: 0 1px 3px rgba(0, 0, 0, 0.25);
            --smt-shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.35);
            --smt-shadow-md: 0 8px 24px -4px rgba(0, 0, 0, 0.5);
            --smt-shadow-lg: 0 16px 40px -8px rgba(0, 0, 0, 0.65);
            --smt-sidebar-bg: linear-gradient(180deg, #0D1929 0%, #09121E 100%);
            --smt-sidebar-border: rgba(255, 255, 255, 0.08);
            --smt-topbar-bg: rgba(17, 32, 51, 0.94);
            --smt-topbar-border: rgba(255, 255, 255, 0.08);
            background-color: var(--smt-bg);
            color: var(--smt-text-dark);
        }

        body {
            font-family: var(--smt-font-sans);
            min-height: 100vh;
            overflow-x: hidden;
            letter-spacing: -0.011em;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(102, 117, 138, 0.3); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--smt-teal); }

        /* ── DISTRIBUTOR SIDEBAR ── */
        .sidebar {
            width: var(--smt-sidebar-width);
            background: var(--smt-sidebar-bg);
            color: #94A3B8;
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 1040;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--smt-sidebar-border);
            box-shadow: 4px 0 28px rgba(10, 20, 34, 0.25);
        }

        .sidebar-brand {
            padding: 1.25rem 1.35rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(15, 157, 146, 0.05);
        }

        .brand-logo-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, rgba(15, 157, 146, 0.3) 0%, rgba(12, 130, 121, 0.15) 100%);
            border: 1px solid rgba(15, 157, 146, 0.5);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: #0F9D92;
            box-shadow: 0 0 18px rgba(15, 157, 146, 0.28);
            transition: transform 0.25s ease;
        }

        .brand-logo-icon:hover {
            transform: rotate(6deg) scale(1.05);
        }

        .sidebar-menu {
            padding: 1.15rem 0.85rem;
            flex: 1;
            overflow-y: auto;
        }

        .menu-category {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.1px;
            color: #64748B;
            padding: 0.75rem 0.75rem 0.35rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 13px;
            color: #94A3B8;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 11px;
            text-decoration: none;
            transition: all var(--smt-transition-fast);
            margin-bottom: 3px;
            position: relative;
        }

        .nav-link-custom:hover {
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(3px);
        }

        .nav-link-custom.active {
            color: #FFFFFF;
            background: linear-gradient(135deg, #0F9D92 0%, #0c8279 100%);
            box-shadow: 0 4px 16px rgba(15, 157, 146, 0.35);
        }

        .nav-link-custom.active::before {
            content: '';
            position: absolute;
            left: -8px; top: 22%; bottom: 22%;
            width: 4px;
            background: #FFFFFF;
            border-radius: 4px;
        }

        .nav-link-custom i {
            font-size: 1.1rem;
            transition: transform 0.2s ease;
        }

        /* ── MAIN WRAPPER ── */
        .main-wrapper {
            margin-left: var(--smt-sidebar-width);
            transition: all 0.3s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── TOP NAVBAR ── */
        .top-navbar {
            height: 66px;
            position: sticky;
            top: 0;
            z-index: 1030;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--smt-topbar-bg);
            border-bottom: 1px solid var(--smt-topbar-border);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            transition: all var(--smt-transition-normal);
        }

        body.light-theme .top-navbar {
            box-shadow: 0 2px 10px rgba(20, 36, 58, 0.04);
        }

        body.dark-theme .top-navbar {
            box-shadow: 0 8px 24px -4px rgba(0, 0, 0, 0.4);
        }

        .nav-icon-btn {
            width: 40px; height: 40px;
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            transition: all var(--smt-transition-fast);
            position: relative;
            border: 1px solid var(--smt-border);
            background: var(--smt-card-bg);
            color: var(--smt-text-muted);
        }

        .nav-icon-btn:hover {
            transform: translateY(-2px);
            color: var(--smt-teal) !important;
            border-color: var(--smt-teal) !important;
            box-shadow: 0 4px 12px var(--smt-teal-glow);
        }

        .content-body {
            padding: 1.25rem 1.6rem 2rem;
            flex: 1;
        }

        /* ── CARDS & SURFACES ── */
        .card, .card-premium, .stat-card-custom, .stat-card, .metric-card {
            background: var(--smt-card-bg) !important;
            border: 1px solid var(--smt-card-border) !important;
            border-radius: var(--smt-radius) !important;
            color: var(--smt-text-dark) !important;
            transition: all var(--smt-transition-normal);
            box-shadow: var(--smt-shadow-sm) !important;
        }

        .card:hover, .stat-card-custom:hover {
            border-color: var(--smt-card-border-hover) !important;
        }

        /* ── KPI METRIC CARDS ── */
        .kpi-card {
            background: var(--smt-card-bg);
            border: 1px solid var(--smt-card-border);
            border-radius: var(--smt-radius);
            padding: 1.25rem 1.35rem;
            box-shadow: var(--smt-shadow-sm);
            transition: all var(--smt-transition-normal);
            position: relative;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--smt-shadow-md);
            border-color: var(--smt-card-border-hover);
        }

        .kpi-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.65rem;
        }

        .kpi-title {
            font-size: 0.785rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.75px;
            color: var(--smt-text-muted);
        }

        .kpi-icon-wrap {
            width: 42px; height: 42px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
        }

        .kpi-value {
            font-size: 1.65rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 0.45rem;
            color: var(--smt-text-dark);
            letter-spacing: -0.02em;
        }

        .kpi-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.75rem;
            color: var(--smt-text-muted);
        }

        /* Icon Tile Colors */
        .icon-tile-teal { background: rgba(15, 157, 146, 0.12); color: #0F9D92; }
        .icon-tile-navy { background: rgba(20, 36, 58, 0.12); color: #14243A; }
        .icon-tile-blue { background: rgba(37, 99, 235, 0.12); color: #2563EB; }
        .icon-tile-warning { background: rgba(183, 121, 31, 0.12); color: #B7791F; }
        .icon-tile-danger { background: rgba(194, 65, 59, 0.12); color: #C2413B; }
        .icon-tile-success { background: rgba(21, 128, 61, 0.12); color: #15803D; }

        /* ── TABLES ── */
        .table {
            color: var(--smt-text-dark) !important;
            --bs-table-bg: transparent;
            margin-bottom: 0;
        }
        .table th {
            background: var(--smt-table-head) !important;
            color: var(--smt-text-muted) !important;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.65px;
            border-bottom: 1px solid var(--smt-border) !important;
            padding: 0.85rem 1rem !important;
        }
        .table td {
            border-bottom: 1px solid var(--smt-border) !important;
            padding: 0.85rem 1rem !important;
            vertical-align: middle;
            font-size: 0.875rem;
        }
        .table-hover tbody tr:hover td {
            background-color: var(--smt-table-hover) !important;
        }

        /* ── BUTTONS ── */
        .btn-teal {
            background: linear-gradient(135deg, #0F9D92 0%, #0c8279 100%) !important;
            color: #FFFFFF !important;
            font-weight: 600 !important;
            border: 1px solid rgba(15, 157, 146, 0.3) !important;
            border-radius: 10px;
            padding: 7px 15px;
            box-shadow: 0 2px 8px rgba(15, 157, 146, 0.28);
            transition: all var(--smt-transition-fast);
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            text-decoration: none;
        }
        .btn-teal:hover {
            color: #FFFFFF !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(15, 157, 146, 0.4);
        }

        .btn-outline-teal {
            color: #0F9D92 !important;
            border: 1px solid rgba(15, 157, 146, 0.4) !important;
            background: rgba(15, 157, 146, 0.05);
            border-radius: 10px;
            font-weight: 600;
            transition: all var(--smt-transition-fast);
        }
        .btn-outline-teal:hover {
            background: rgba(15, 157, 146, 0.14) !important;
            color: #0c8279 !important;
            border-color: #0F9D92 !important;
            transform: translateY(-1px);
        }

        /* ── FORM CONTROLS ── */
        .form-control, .form-select {
            background-color: var(--smt-input-bg) !important;
            border: 1px solid var(--smt-input-border) !important;
            color: var(--smt-text-dark) !important;
            border-radius: 10px;
            font-size: 0.875rem;
            padding: 0.55rem 0.85rem;
            transition: all var(--smt-transition-fast);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--smt-teal) !important;
            box-shadow: 0 0 0 3px var(--smt-teal-glow) !important;
            outline: none;
        }

        /* ── BADGES & PILLS ── */
        .badge-soft-teal { background: #E6F8F6; color: #0F9D92; border: 1px solid rgba(15, 157, 146, 0.25); }
        .badge-soft-success { background: #EAF7F0; color: #15803D; border: 1px solid rgba(21, 128, 61, 0.25); }
        .badge-soft-warning { background: #FEF7E6; color: #B7791F; border: 1px solid rgba(183, 121, 31, 0.25); }
        .badge-soft-danger { background: #FDF2F2; color: #C2413B; border: 1px solid rgba(194, 65, 59, 0.25); }
        .badge-soft-blue { background: #EEF3FC; color: #2563EB; border: 1px solid rgba(37, 99, 235, 0.25); }
        .badge-soft-slate { background: #F1F5F9; color: #475569; border: 1px solid #E2E8F0; }

        body.dark-theme .badge-soft-teal { background: rgba(15, 157, 146, 0.18); color: #2dd4bf; }
        body.dark-theme .badge-soft-success { background: rgba(21, 128, 61, 0.2); color: #4ade80; }
        body.dark-theme .badge-soft-warning { background: rgba(183, 121, 31, 0.2); color: #fbbf24; }
        body.dark-theme .badge-soft-danger { background: rgba(194, 65, 59, 0.22); color: #f87171; }
        body.dark-theme .badge-soft-blue { background: rgba(37, 99, 235, 0.2); color: #60a5fa; }
        body.dark-theme .badge-soft-slate { background: rgba(255, 255, 255, 0.08); color: #CBD5E1; }

        /* ── MODALS & DROPDOWNS ── */
        .modal-content, .dropdown-menu {
            background-color: var(--smt-card-bg) !important;
            border: 1px solid var(--smt-card-border) !important;
            color: var(--smt-text-dark) !important;
            box-shadow: var(--smt-shadow-lg) !important;
            border-radius: var(--smt-radius) !important;
        }

        .dropdown-item {
            color: var(--smt-text-dark) !important;
        }
        .dropdown-item:hover {
            background-color: var(--smt-table-hover) !important;
            color: var(--smt-teal) !important;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(10, 20, 34, 0.65);
            backdrop-filter: blur(5px);
            z-index: 1039;
        }
        .sidebar-backdrop.show { display: block; }

        @media (max-width: 991.98px) {
            .sidebar { margin-left: calc(-1 * var(--smt-sidebar-width)); }
            .sidebar.show { margin-left: 0; }
            .main-wrapper { margin-left: 0; }
            .top-navbar { height: 60px; padding: 0 1rem; }
            .content-body { padding: 1rem; }
        }
    </style>
    @stack('styles')
</head>
<body class="light-theme">

    <!-- DISTRIBUTOR DEDICATED ENTERPRISE SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <!-- BRAND HEADER -->
        <div class="sidebar-brand d-flex align-items-center gap-3">
            <div class="brand-logo-icon">
                <i class="bi bi-truck-front-fill fs-4"></i>
            </div>
            <div>
                <h5 class="fw-800 text-white mb-0" style="letter-spacing: -0.4px;">SmartMedTrack</h5>
                <div class="d-flex align-items-center gap-1 mt-0.5">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #0F9D92; display: inline-block;"></span>
                    <small class="text-uppercase fw-800" style="font-size: 9px; letter-spacing: 0.9px; color: #0F9D92;">Distribution Hub</small>
                </div>
            </div>
        </div>

        <!-- DISTRIBUTOR NAVIGATION MENU -->
        <div class="sidebar-menu">
            <div class="menu-category"><i class="bi bi-speedometer2 me-1"></i> Operations Console</div>
            
            <a href="{{ route('distributor.dashboard') }}" class="nav-link-custom {{ request()->routeIs('distributor.dashboard') ? 'active' : '' }}" title="Dashboard">
                <i class="bi bi-speedometer2"></i>
                <span>Hub Dashboard</span>
            </a>
            <a href="{{ route('distributor.profile') }}" class="nav-link-custom {{ request()->routeIs('distributor.profile') ? 'active' : '' }}" title="Company Profile">
                <i class="bi bi-building"></i>
                <span>Company Profile</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-box-arrow-in-down me-1"></i> Inbound & Scanner</div>

            <a href="{{ route('distributor.receiving.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.receiving*') ? 'active' : '' }}" title="Inbound Receiving">
                <i class="bi bi-box-seam-fill"></i>
                <span>Inbound Receiving</span>
            </a>
            <a href="{{ route('distributor.verification.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.verification*') ? 'active' : '' }}" title="Verify Medicine Scanner">
                <i class="bi bi-qr-code-scan"></i>
                <span>Anti-Counterfeit Scanner</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-boxes me-1"></i> Warehouse & Stock</div>

            <a href="{{ route('distributor.inventory.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.inventory*') ? 'active' : '' }}" title="Warehouse Inventory">
                <i class="bi bi-boxes"></i>
                <span>Warehouse Stock</span>
            </a>
            <a href="{{ route('distributor.alerts.low-stock') }}" class="nav-link-custom {{ request()->routeIs('distributor.alerts.low-stock*') ? 'active' : '' }}" title="Low Stock Alerts">
                <i class="bi bi-layer-backward text-warning"></i>
                <span>Low Stock Alerts</span>
            </a>
            <a href="{{ route('distributor.alerts.expiry') }}" class="nav-link-custom {{ request()->routeIs('distributor.alerts.expiry*') ? 'active' : '' }}" title="Expiry Alerts">
                <i class="bi bi-hourglass-bottom text-danger"></i>
                <span>Expiry Alerts</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-truck me-1"></i> Orders & Outbound</div>

            <a href="{{ route('distributor.orders.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.orders*') ? 'active' : '' }}" title="Pharmacy Orders">
                <i class="bi bi-bag-check-fill"></i>
                <span>Pharmacy Orders</span>
            </a>
            <a href="{{ route('distributor.shipments.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.shipments*') ? 'active' : '' }}" title="Outbound Shipments">
                <i class="bi bi-truck-front-fill"></i>
                <span>Outbound Shipments</span>
            </a>
            <a href="{{ route('distributor.returns.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.returns*') ? 'active' : '' }}" title="Handle Returns">
                <i class="bi bi-arrow-return-left"></i>
                <span>Handle Returns</span>
            </a>
            <a href="{{ route('distributor.recalls.index') }}" class="nav-link-custom {{ request()->routeIs('distributor.recalls*') ? 'active' : '' }}" title="Recalls & Safety">
                <i class="bi bi-shield-exclamation text-danger"></i>
                <span>Recalls & Safety</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-file-earmark-bar-graph me-1"></i> Logistics Reports</div>
            
            <a href="{{ route('distributor.reports.stock') }}" class="nav-link-custom {{ request()->routeIs('distributor.reports.stock*') ? 'active' : '' }}" title="Stock Reports">
                <i class="bi bi-file-earmark-bar-graph text-primary"></i>
                <span>Stock Reports</span>
            </a>
            <a href="{{ route('distributor.reports.shipments') }}" class="nav-link-custom {{ request()->routeIs('distributor.reports.shipments*') ? 'active' : '' }}" title="Shipment Reports">
                <i class="bi bi-truck-flatbed text-success"></i>
                <span>Shipment Reports</span>
            </a>

            <div class="menu-category mt-4"><i class="bi bi-person-badge me-1"></i> Session & Profile</div>

            <a href="{{ route('profile') }}" class="nav-link-custom {{ request()->routeIs('profile') ? 'active' : '' }}" title="Account Settings">
                <i class="bi bi-person-gear"></i>
                <span>Account Profile</span>
            </a>

            <a href="#" onclick="event.preventDefault(); document.getElementById('dist-sidebar-logout-form').submit();" class="nav-link-custom text-danger opacity-75 hover-opacity-100 mt-2" title="Sign Out">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
            </a>
            <form id="dist-sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT WRAPPER -->
    <div class="main-wrapper">
        <!-- TOP NAVBAR -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="nav-icon-btn d-lg-none" type="button" onclick="document.getElementById('sidebar').classList.toggle('show'); document.getElementById('sidebarBackdrop').classList.toggle('show');" title="Toggle Sidebar Navigation">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="fw-bold mb-0" style="font-size: 1.05rem; color: var(--smt-text-dark);">@yield('page-title', 'Distribution Operations')</h6>
                        <span class="badge rounded-pill badge-soft-teal fw-bold" style="font-size: 10px; padding: 3px 8px;">
                            <i class="bi bi-truck me-1"></i> Active Hub Node
                        </span>
                    </div>
                    <small class="text-muted" style="font-size: 11px;">@yield('page-subtitle', 'Cold-Chain Warehouse & Pharmacy Supply Logistics')</small>
                </div>
            </div>

            <!-- NAVBAR RIGHT ITEMS -->
            <div class="d-flex align-items-center gap-2.5">
                <a href="{{ route('distributor.verification.index') }}" class="btn btn-teal btn-sm d-none d-md-inline-flex">
                    <i class="bi bi-qr-code-scan me-1"></i> Verify Drug
                </a>

                <!-- THEME TOGGLE BUTTON -->
                <button class="nav-icon-btn" type="button" id="themeToggleBtn" title="Toggle Light/Dark Mode" onclick="toggleThemeMode()">
                    <i class="bi bi-moon-stars-fill fs-6" id="themeToggleIcon" style="color: #6366f1;"></i>
                </button>

                <!-- LOW STOCK ALERTS BELL -->
                <button class="nav-icon-btn position-relative" type="button" title="Low Stock & Transit Alerts" onclick="window.location.href='{{ route('distributor.alerts.low-stock') }}'">
                    <i class="bi bi-bell-fill fs-6" style="color: var(--smt-teal);"></i>
                    <span class="position-absolute top-2 end-2 p-1 bg-warning rounded-circle"></span>
                </button>

                <div class="vr mx-1.5 d-none d-sm-block" style="height: 26px; opacity: 0.18;"></div>

                <!-- USER AVATAR & DROPDOWN -->
                <div class="dropdown">
                    <button class="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2.5 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @if (Auth::check() && Auth::user()->profile_image)
                            <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="Avatar" class="rounded-3 object-fit-cover" style="width: 40px; height: 40px; border: 2px solid var(--smt-teal); box-shadow: 0 0 10px var(--smt-teal-glow);">
                        @else
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #14243A 0%, #0F9D92 100%); color: #ffffff; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-weight: 800; box-shadow: 0 2px 8px rgba(15, 157, 146, 0.35);">
                                {{ Auth::check() ? strtoupper(substr(Auth::user()->first_name ?? Auth::user()->name, 0, 1)) : 'D' }}
                            </div>
                        @endif
                        <div class="text-start d-none d-sm-block">
                            <div class="fw-bold small" style="line-height: 1.25; color: var(--smt-text-dark);">{{ Auth::check() ? (Auth::user()->name) : 'Distributor' }}</div>
                            <small class="text-muted fw-semibold" style="font-size: 10px;">Distribution Hub Operator</small>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2 p-2" style="min-width: 220px;">
                        @if (Auth::check())
                        <li>
                            <div class="px-3 py-2.5 bg-light rounded-3 mb-1">
                                <span class="d-block fw-bold small text-dark">{{ Auth::user()->name }}</span>
                                <span class="d-block text-muted" style="font-size: 11px;">{{ Auth::user()->email }}</span>
                            </div>
                        </li>
                        <li>
                            <a class="dropdown-item small py-2 rounded-2 fw-semibold" href="{{ route('distributor.profile') }}">
                                <i class="bi bi-building me-2 text-primary"></i> Company Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item small py-2 rounded-2 fw-semibold" href="{{ route('profile') }}">
                                <i class="bi bi-person-gear me-2 text-info"></i> Account Settings
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item small py-2 rounded-2 fw-bold text-danger" href="#" onclick="event.preventDefault(); document.getElementById('dist-navbar-logout-form').submit();">
                                <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                            </a>
                            <form id="dist-navbar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </header>

        <!-- CONTENT BODY -->
        <main class="content-body">
            @if (session('success_message'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 bg-success-subtle text-success fw-semibold mb-3 d-flex align-items-center gap-2 p-3 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success_message') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('warning_message'))
                <div class="alert alert-warning alert-dismissible fade show rounded-3 border-0 bg-warning-subtle text-warning-emphasis fw-semibold mb-3 d-flex align-items-center gap-2 p-3 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('warning_message') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('info_message'))
                <div class="alert alert-info alert-dismissible fade show rounded-3 border-0 bg-info-subtle text-info fw-semibold mb-3 d-flex align-items-center gap-2 p-3 shadow-sm" role="alert">
                    <i class="bi bi-info-circle-fill fs-5"></i>
                    <div>{{ session('info_message') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error') || session('error_message'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 bg-danger-subtle text-danger fw-semibold mb-3 d-flex align-items-center gap-2 p-3 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                    <div>{{ session('error') ?? session('error_message') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- FOOTER -->
        @include('layouts.footer')
    </div>

    <!-- MOBILE BACKDROP -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="document.getElementById('sidebar').classList.remove('show'); this.classList.remove('show');"></div>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- THEME TOGGLE SCRIPT -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('smt_dist_theme') || 'light';
            applyTheme(savedTheme);
        })();

        function applyTheme(theme) {
            const body = document.body;
            const icon = document.getElementById('themeToggleIcon');
            
            if (theme === 'dark') {
                body.classList.remove('light-theme');
                body.classList.add('dark-theme');
                if (icon) {
                    icon.className = 'bi bi-sun-fill fs-6 text-warning';
                    icon.style.color = '#f59e0b';
                }
            } else {
                body.classList.remove('dark-theme');
                body.classList.add('light-theme');
                if (icon) {
                    icon.className = 'bi bi-moon-stars-fill fs-6 text-indigo';
                    icon.style.color = '#6366f1';
                }
            }
            localStorage.setItem('smt_dist_theme', theme);
        }

        function toggleThemeMode() {
            const currentTheme = localStorage.getItem('smt_dist_theme') || 'light';
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            applyTheme(newTheme);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('smt_dist_theme') || 'light';
            applyTheme(savedTheme);
        });
    </script>
    @stack('scripts')
</body>
</html>
