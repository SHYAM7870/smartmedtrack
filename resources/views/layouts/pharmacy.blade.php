<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartMedTrack — Pharmacy & Dispensary Management')</title>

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
            /* ── ENTERPRISE PALETTE (DEEP TEAL & NAVY) ── */
            --smt-navy-primary: #14243A;
            --smt-navy-secondary: #1D3552;
            --smt-navy-dark: #0A1422;
            --smt-teal: #0F766E;
            --smt-teal-hover: #115E59;
            --smt-teal-light: #F0FDFA;
            --smt-teal-glow: rgba(15, 118, 110, 0.22);
            --smt-mint: #CCFBF1;
            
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
            --smt-success: #16A34A;
            --smt-success-bg: #F0FDF4;
            --smt-success-border: #BBF7D0;
            --smt-warning: #F59E0B;
            --smt-warning-bg: #FFFBEB;
            --smt-warning-border: #FDE68A;
            --smt-danger: #DC2626;
            --smt-danger-bg: #FEF2F2;
            --smt-danger-border: #FECACA;
            --smt-info: #2563EB;
            --smt-info-bg: #EFF6FF;
            --smt-info-border: #BFDBFE;
        }

        /* ── LIGHT THEME (DEFAULT HEALTHCARE SAAS WORKSPACE) ── */
        body.light-theme {
            --smt-bg: #F7F9FC;
            --smt-card-bg: #FFFFFF;
            --smt-card-border: #E5EAF0;
            --smt-card-border-hover: rgba(15, 118, 110, 0.45);
            --smt-border: #E5EAF0;
            --smt-border-subtle: #F1F5F9;
            --smt-text-dark: #172033;
            --smt-text-muted: #64748B;
            --smt-input-bg: #FFFFFF;
            --smt-input-border: #D8E0E9;
            --smt-input-focus: #0F766E;
            --smt-table-head: #F8FAFC;
            --smt-table-hover: #F8FBFE;
            --smt-table-border: #EDF2F7;
            --smt-shadow-xs: 0 1px 2px rgba(20, 36, 58, 0.04);
            --smt-shadow-sm: 0 2px 6px rgba(20, 36, 58, 0.05);
            --smt-shadow-md: 0 8px 24px -4px rgba(20, 36, 58, 0.08);
            --smt-shadow-lg: 0 16px 38px -4px rgba(20, 36, 58, 0.12);
            --smt-sidebar-bg: linear-gradient(180deg, #14243A 0%, #101E31 50%, #0A1422 100%);
            --smt-sidebar-border: rgba(255, 255, 255, 0.08);
            --smt-topbar-bg: rgba(255, 255, 255, 0.95);
            --smt-topbar-border: #E5EAF0;
            background-color: var(--smt-bg);
            color: var(--smt-text-dark);
        }

        /* ── DARK THEME ── */
        body.dark-theme {
            --smt-bg: #09121E;
            --smt-card-bg: #112033;
            --smt-card-border: rgba(255, 255, 255, 0.08);
            --smt-card-border-hover: rgba(15, 118, 110, 0.5);
            --smt-border: rgba(255, 255, 255, 0.08);
            --smt-border-subtle: rgba(255, 255, 255, 0.05);
            --smt-text-dark: #F8FAFC;
            --smt-text-muted: #94A3B8;
            --smt-input-bg: #0B1726;
            --smt-input-border: rgba(255, 255, 255, 0.14);
            --smt-input-focus: #0F766E;
            --smt-table-head: #0D1929;
            --smt-table-hover: rgba(255, 255, 255, 0.03);
            --smt-table-border: rgba(255, 255, 255, 0.07);
            --smt-shadow-xs: 0 1px 3px rgba(0, 0, 0, 0.25);
            --smt-shadow-sm: 0 3px 8px rgba(0, 0, 0, 0.35);
            --smt-shadow-md: 0 10px 25px -4px rgba(0, 0, 0, 0.5);
            --smt-shadow-lg: 0 20px 40px -4px rgba(0, 0, 0, 0.65);
            --smt-sidebar-bg: #0B1522;
            --smt-sidebar-border: rgba(255, 255, 255, 0.06);
            --smt-topbar-bg: rgba(17, 32, 51, 0.95);
            --smt-topbar-border: rgba(255, 255, 255, 0.08);
            background-color: var(--smt-bg);
            color: var(--smt-text-dark);
        }

        body {
            font-family: var(--smt-font-sans);
            margin: 0;
            overflow-x: hidden;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        /* ── SIDEBAR STYLING ── */
        .sidebar {
            width: var(--smt-sidebar-width);
            background: var(--smt-sidebar-bg);
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 1040;
            border-right: 1px solid var(--smt-sidebar-border);
            display: flex;
            flex-direction: column;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.12) transparent;
        }

        .sidebar::-webkit-scrollbar { width: 5px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.12); border-radius: 4px; }

        .sidebar-brand {
            padding: 1.35rem 1.4rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            flex-shrink: 0;
        }

        .brand-logo-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, #0F766E 0%, #115E59 100%);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: #FFFFFF;
            box-shadow: 0 4px 14px rgba(15, 118, 110, 0.35);
        }

        .sidebar-menu {
            padding: 1rem 0.85rem;
            flex-grow: 1;
        }

        .menu-category {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94A3B8;
            padding: 0.85rem 0.75rem 0.4rem;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.85rem;
            border-radius: 10px;
            color: #CBD5E1;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.18s ease;
            margin-bottom: 3px;
            position: relative;
        }

        .nav-link-custom:hover {
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.06);
            transform: translateX(3px);
        }

        .nav-link-custom.active {
            color: #FFFFFF;
            background: linear-gradient(135deg, #0F766E 0%, #115E59 100%);
            box-shadow: 0 4px 16px rgba(15, 118, 110, 0.35);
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
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--smt-text-muted);
            margin: 0;
        }

        .kpi-icon-box {
            width: 40px; height: 40px;
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.15rem;
        }

        .kpi-value {
            font-size: 1.85rem;
            font-weight: 800;
            color: var(--smt-text-dark);
            line-height: 1.15;
            letter-spacing: -0.03em;
            margin: 0;
        }

        .kpi-footer {
            margin-top: 0.65rem;
            font-size: 0.775rem;
            color: var(--smt-text-muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* ── DATA TABLES ── */
        .table-responsive {
            border-radius: var(--smt-radius);
            background: var(--smt-card-bg);
        }

        .table-custom {
            margin-bottom: 0;
            color: var(--smt-text-dark);
            vertical-align: middle;
            border-color: var(--smt-table-border);
        }

        .table-custom thead th {
            background-color: var(--smt-table-head);
            color: var(--smt-text-muted);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--smt-table-border);
            white-space: nowrap;
        }

        .table-custom tbody td {
            padding: 0.9rem 1rem;
            border-bottom: 1px solid var(--smt-table-border);
            font-size: 0.875rem;
        }

        .table-hover tbody tr:hover td {
            background-color: var(--smt-table-hover) !important;
        }

        /* ── BUTTONS ── */
        .btn-teal {
            background: linear-gradient(135deg, #0F766E 0%, #115E59 100%) !important;
            color: #FFFFFF !important;
            font-weight: 600 !important;
            border: 1px solid rgba(15, 118, 110, 0.3) !important;
            border-radius: 10px;
            padding: 7px 15px;
            box-shadow: 0 2px 8px rgba(15, 118, 110, 0.28);
            transition: all var(--smt-transition-fast);
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            text-decoration: none;
        }
        .btn-teal:hover {
            color: #FFFFFF !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(15, 118, 110, 0.4);
        }

        .btn-outline-teal {
            color: #0F766E !important;
            border: 1px solid rgba(15, 118, 110, 0.4) !important;
            background: rgba(15, 118, 110, 0.05);
            border-radius: 10px;
            font-weight: 600;
            transition: all var(--smt-transition-fast);
        }
        .btn-outline-teal:hover {
            background: rgba(15, 118, 110, 0.14) !important;
            color: #115E59 !important;
            border-color: #0F766E !important;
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
        .badge-soft-teal { background: #F0FDFA; color: #0F766E; border: 1px solid rgba(15, 118, 110, 0.25); }
        .badge-soft-success { background: #F0FDF4; color: #16A34A; border: 1px solid rgba(22, 163, 74, 0.25); }
        .badge-soft-warning { background: #FFFBEB; color: #F59E0B; border: 1px solid rgba(245, 158, 11, 0.25); }
        .badge-soft-danger { background: #FEF2F2; color: #DC2626; border: 1px solid rgba(220, 38, 38, 0.25); }
        .badge-soft-blue { background: #EFF6FF; color: #2563EB; border: 1px solid rgba(37, 99, 235, 0.25); }
        .badge-soft-slate { background: #F8FAFC; color: #475569; border: 1px solid #E2E8F0; }

        body.dark-theme .badge-soft-teal { background: rgba(15, 118, 110, 0.18); color: #2dd4bf; }
        body.dark-theme .badge-soft-success { background: rgba(22, 163, 74, 0.2); color: #4ade80; }
        body.dark-theme .badge-soft-warning { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }
        body.dark-theme .badge-soft-danger { background: rgba(220, 38, 38, 0.22); color: #f87171; }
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

    <!-- PHARMACY DEDICATED ENTERPRISE SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <!-- BRAND HEADER -->
        <div class="sidebar-brand d-flex align-items-center gap-3">
            <div class="brand-logo-icon">
                <i class="bi bi-hospital-fill fs-4"></i>
            </div>
            <div>
                <h5 class="fw-800 text-white mb-0" style="letter-spacing: -0.4px;">SmartMedTrack</h5>
                <div class="d-flex align-items-center gap-1 mt-0.5">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #0F766E; display: inline-block;"></span>
                    <span style="font-size: 10px; font-weight: 700; color: #94A3B8; letter-spacing: 0.08em; text-transform: uppercase;">
                        PHARMACY & DISPENSARY
                    </span>
                </div>
            </div>
        </div>

        <!-- NAVIGATION MENU -->
        <div class="sidebar-menu">
            <div class="menu-category"><i class="bi bi-grid-fill me-1"></i> Main Overview</div>
            
            <a href="{{ route('pharmacy.dashboard') }}" class="nav-link-custom {{ request()->routeIs('pharmacy.dashboard') ? 'active' : '' }}" title="Pharmacy Dashboard">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-capsule me-1"></i> Supply & Orders</div>

            <a href="{{ route('pharmacy.orders.index') }}" class="nav-link-custom {{ request()->routeIs('pharmacy.orders*') ? 'active' : '' }}" title="Medicine Orders">
                <i class="bi bi-bag-check text-info"></i>
                <span>Medicine Orders</span>
            </a>

            <a href="{{ route('pharmacy.receiving.index') }}" class="nav-link-custom {{ request()->routeIs('pharmacy.receiving*') ? 'active' : '' }}" title="Inbound Receiving">
                <i class="bi bi-box-seam text-warning"></i>
                <span>Inbound Receiving</span>
            </a>

            <a href="{{ route('pharmacy.verification.index') }}" class="nav-link-custom {{ request()->routeIs('pharmacy.verification*') ? 'active' : '' }}" title="Medicine Verification">
                <i class="bi bi-shield-check" style="color: #0F766E;"></i>
                <span>Verify Medicine</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-shop me-1"></i> Dispensary & POS</div>

            <a href="{{ route('pharmacy.inventory.index') }}" class="nav-link-custom {{ request()->routeIs('pharmacy.inventory*') ? 'active' : '' }}" title="Pharmacy Inventory">
                <i class="bi bi-boxes text-success"></i>
                <span>Stock Inventory</span>
            </a>

            <a href="{{ route('pharmacy.sales.index') }}" class="nav-link-custom {{ request()->routeIs('pharmacy.sales*') ? 'active' : '' }}" title="Sales & Dispensing">
                <i class="bi bi-receipt text-primary"></i>
                <span>Sales & Dispensing</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-arrow-repeat me-1"></i> Returns & Safety</div>

            <a href="{{ route('pharmacy.returns.index') }}" class="nav-link-custom {{ request()->routeIs('pharmacy.returns*') ? 'active' : '' }}" title="Medicine Returns">
                <i class="bi bi-arrow-return-left text-warning"></i>
                <span>Medicine Returns</span>
            </a>

            <a href="{{ route('pharmacy.recalls.index') }}" class="nav-link-custom {{ request()->routeIs('pharmacy.recalls*') ? 'active' : '' }}" title="Recalls & Blocked Stock">
                <i class="bi bi-shield-slash text-danger"></i>
                <span>Recalls & Blocked</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-bell me-1"></i> Surveillance & Alerts</div>

            <a href="{{ route('pharmacy.alerts.low-stock') }}" class="nav-link-custom {{ request()->routeIs('pharmacy.alerts.low-stock*') ? 'active' : '' }}" title="Low Stock Alerts">
                <i class="bi bi-exclamation-triangle text-warning"></i>
                <span>Low Stock Alerts</span>
            </a>

            <a href="{{ route('pharmacy.alerts.expiry') }}" class="nav-link-custom {{ request()->routeIs('pharmacy.alerts.expiry*') ? 'active' : '' }}" title="Expiry Tracking Alerts">
                <i class="bi bi-hourglass-split text-danger"></i>
                <span>Expiry Alerts</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-file-earmark-bar-graph me-1"></i> Analytics & Reports</div>

            <a href="{{ route('pharmacy.reports.inventory') }}" class="nav-link-custom {{ request()->routeIs('pharmacy.reports.inventory*') ? 'active' : '' }}" title="Inventory Report">
                <i class="bi bi-clipboard-data text-info"></i>
                <span>Inventory Report</span>
            </a>

            <a href="{{ route('pharmacy.reports.sales') }}" class="nav-link-custom {{ request()->routeIs('pharmacy.reports.sales*') ? 'active' : '' }}" title="Sales Report">
                <i class="bi bi-graph-up-arrow text-success"></i>
                <span>Sales Report</span>
            </a>

            <div class="menu-category mt-4"><i class="bi bi-person-badge me-1"></i> Profile & Settings</div>

            <a href="{{ route('pharmacy.profile') }}" class="nav-link-custom {{ request()->routeIs('pharmacy.profile*') ? 'active' : '' }}" title="Pharmacy Profile">
                <i class="bi bi-building-gear text-light"></i>
                <span>Pharmacy Profile</span>
            </a>

            <a href="#" onclick="event.preventDefault(); document.getElementById('pharm-sidebar-logout-form').submit();" class="nav-link-custom text-danger opacity-75 hover-opacity-100 mt-2" title="Sign Out">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
            </a>
            <form id="pharm-sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT WRAPPER -->
    <div class="main-wrapper">
        <!-- TOP NAVBAR -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="nav-icon-btn d-lg-none" type="button" onclick="document.getElementById('sidebar').classList.toggle('show'); document.getElementById('sidebarBackdrop').classList.toggle('show');" title="Toggle Navigation">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="fw-bold mb-0" style="font-size: 1.05rem; color: var(--smt-text-dark);">@yield('page-title', 'Pharmacy Management')</h6>
                        <span class="badge rounded-pill badge-soft-teal fw-bold" style="font-size: 10px; padding: 3px 8px;">
                            <i class="bi bi-prescription2 me-1"></i> Authorized Dispensary
                        </span>
                    </div>
                    <small class="text-muted" style="font-size: 11px;">@yield('page-subtitle', 'Medicine Verification, Inventory Control & Patient Dispensing')</small>
                </div>
            </div>

            <!-- NAVBAR RIGHT ITEMS -->
            <div class="d-flex align-items-center gap-2.5">
                <!-- POS QUICK ACTION -->
                <a href="{{ route('pharmacy.sales.create') }}" class="btn btn-teal btn-sm d-none d-sm-inline-flex">
                    <i class="bi bi-receipt me-1"></i> Record Sale / POS
                </a>

                <!-- QR SCAN SHORTCUT -->
                <a href="{{ route('pharmacy.verification.index') }}" class="btn btn-outline-teal btn-sm d-none d-md-inline-flex">
                    <i class="bi bi-qr-code-scan me-1"></i> Verify QR
                </a>

                <!-- THEME TOGGLE BUTTON -->
                <button class="nav-icon-btn" type="button" id="themeToggleBtn" title="Toggle Light/Dark Mode" onclick="toggleThemeMode()">
                    <i class="bi bi-moon-stars-fill fs-6" id="themeToggleIcon" style="color: #6366f1;"></i>
                </button>

                <!-- LOW STOCK / EXPIRY ALERTS BELL -->
                <button class="nav-icon-btn position-relative" type="button" title="Dispensary Safety Alerts" onclick="window.location.href='{{ route('pharmacy.alerts.low-stock') }}'">
                    <i class="bi bi-bell-fill fs-6" style="color: var(--smt-teal);"></i>
                    <span class="position-absolute top-2 end-2 p-1 bg-danger rounded-circle"></span>
                </button>

                <div class="vr mx-1.5 d-none d-sm-block" style="height: 26px; opacity: 0.18;"></div>

                <!-- USER AVATAR & DROPDOWN -->
                <div class="dropdown">
                    <button class="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2.5 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @if (Auth::check() && Auth::user()->profile_image)
                            <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="Avatar" class="rounded-3 object-fit-cover" style="width: 40px; height: 40px; border: 2px solid var(--smt-teal); box-shadow: 0 0 10px var(--smt-teal-glow);">
                        @else
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #14243A 0%, #0F766E 100%); color: #ffffff; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-weight: 800; box-shadow: 0 2px 8px rgba(15, 118, 110, 0.35);">
                                {{ Auth::check() ? strtoupper(substr(Auth::user()->first_name ?? Auth::user()->name, 0, 1)) : 'P' }}
                            </div>
                        @endif
                        <div class="text-start d-none d-sm-block">
                            <span class="d-block fw-bold text-truncate" style="max-width: 130px; font-size: 0.825rem; color: var(--smt-text-dark); line-height: 1.2;">
                                {{ Auth::user()->name ?? 'Pharmacy Manager' }}
                            </span>
                            <span class="d-block text-muted text-truncate" style="max-width: 130px; font-size: 0.72rem;">
                                {{ Auth::user()->distributorProfile?->company_name ?? 'Licensed Pharmacy' }}
                            </span>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 py-2 mt-2" style="min-width: 220px;">
                        <li class="px-3 py-2 border-bottom mb-1">
                            <div class="fw-bold" style="font-size: 0.85rem; color: var(--smt-text-dark);">{{ Auth::user()->name ?? 'User' }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ Auth::user()->email ?? '' }}</div>
                        </li>
                        <li>
                            <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('pharmacy.profile') }}">
                                <i class="bi bi-hospital text-teal"></i>
                                <span>Pharmacy Profile</span>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item py-2 d-flex align-items-center gap-2 text-danger" href="#" onclick="event.preventDefault(); document.getElementById('pharm-header-logout-form').submit();">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Sign Out</span>
                            </a>
                            <form id="pharm-header-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT BODY -->
        <main class="content-body">
            <!-- FLASH MESSAGES -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm mb-4" role="alert" style="border-radius: 12px; background: var(--smt-success-bg); border-color: var(--smt-success-border); color: var(--smt-success);">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm mb-4" role="alert" style="border-radius: 12px; background: var(--smt-danger-bg); border-color: var(--smt-danger-border); color: var(--smt-danger);">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm mb-4" role="alert" style="border-radius: 12px; background: var(--smt-warning-bg); border-color: var(--smt-warning-border); color: var(--smt-warning);">
                    <i class="bi bi-exclamation-circle-fill fs-5"></i>
                    <div>{{ session('warning') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert" style="border-radius: 12px; background: var(--smt-danger-bg); border-color: var(--smt-danger-border); color: var(--smt-danger);">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-diamond-fill me-1"></i> Please resolve the following errors:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- BACKDROP FOR MOBILE SIDEBAR -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="document.getElementById('sidebar').classList.remove('show'); this.classList.remove('show');"></div>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Theme Switcher Logic
        function toggleThemeMode() {
            const body = document.body;
            const icon = document.getElementById('themeToggleIcon');
            if (body.classList.contains('light-theme')) {
                body.classList.remove('light-theme');
                body.classList.add('dark-theme');
                localStorage.setItem('smt_theme', 'dark');
                if (icon) {
                    icon.classList.remove('bi-moon-stars-fill');
                    icon.classList.add('bi-sun-fill');
                    icon.style.color = '#f59e0b';
                }
            } else {
                body.classList.remove('dark-theme');
                body.classList.add('light-theme');
                localStorage.setItem('smt_theme', 'light');
                if (icon) {
                    icon.classList.remove('bi-sun-fill');
                    icon.classList.add('bi-moon-stars-fill');
                    icon.style.color = '#6366f1';
                }
            }
        }

        // Apply saved theme on load
        (function() {
            const savedTheme = localStorage.getItem('smt_theme');
            if (savedTheme === 'dark') {
                document.body.classList.remove('light-theme');
                document.body.classList.add('dark-theme');
                const icon = document.getElementById('themeToggleIcon');
                if (icon) {
                    icon.classList.remove('bi-moon-stars-fill');
                    icon.classList.add('bi-sun-fill');
                    icon.style.color = '#f59e0b';
                }
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
