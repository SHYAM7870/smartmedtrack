<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartMedTrack — Manufacturer Plant & GMP Console')</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/smartmedtrack-theme.css') }}">

    <style>
        :root {
            --smt-mfg-primary: #0D9488;
            --smt-mfg-primary-dark: #0B7A70;
            --smt-mfg-accent: #38bdf8;
            --smt-mfg-warning: #986400;
            --smt-radius: 14px;
            --smt-radius-sm: 8px;
            --smt-radius-lg: 20px;
            --smt-sidebar-width: 275px;
            --smt-font-sans: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --smt-transition-fast: 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            --smt-transition-normal: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            --smt-sidebar-bg: linear-gradient(180deg, #14243A 0%, #101E31 50%, #0A1422 100%);
            --smt-sidebar-border: rgba(255, 255, 255, 0.08);
            --smt-sidebar-text: #94A3B8;
            --smt-sidebar-text-hover: #FFFFFF;
            --smt-sidebar-text-muted: #64748B;
            --smt-sidebar-active-bg: linear-gradient(135deg, #0F9D92 0%, #0c8279 100%);
            --smt-sidebar-active-text: #FFFFFF;
        }

        /* ── DARK THEME (DEFAULT) ── */
        body.dark-theme {
            --smt-bg: #0A1220;
            --smt-card-bg: #10213D;
            --smt-card-border: rgba(255, 255, 255, 0.09);
            --smt-card-border-hover: rgba(13, 148, 136, 0.45);
            --smt-border: rgba(255, 255, 255, 0.09);
            --smt-text-dark: #F8FAFC;
            --smt-text-muted: #94A3B8;
            --smt-input-bg: #091527;
            --smt-input-border: rgba(255, 255, 255, 0.14);
            --smt-shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.25);
            --smt-shadow-md: 0 8px 24px -4px rgba(0, 0, 0, 0.45);
            --smt-shadow-lg: 0 18px 45px -8px rgba(0, 0, 0, 0.65);
            --smt-sidebar-bg: linear-gradient(180deg, #14243A 0%, #101E31 50%, #0A1422 100%);
            --smt-sidebar-border: rgba(255, 255, 255, 0.08);
            background-color: var(--smt-bg);
            color: var(--smt-text-dark);
        }

        /* ── LIGHT THEME ── */
        body.light-theme {
            --smt-bg: #F4F7FB;
            --smt-card-bg: #FFFFFF;
            --smt-card-border: #E4EAF2;
            --smt-card-border-hover: rgba(13, 148, 136, 0.45);
            --smt-border: #E4EAF2;
            --smt-text-dark: #172B4D;
            --smt-text-muted: #718096;
            --smt-input-bg: #FFFFFF;
            --smt-input-border: #D8E2EC;
            --smt-shadow-sm: 0 1px 3px rgba(16, 33, 61, 0.05), 0 1px 2px rgba(16, 33, 61, 0.03);
            --smt-shadow-md: 0 6px 18px -2px rgba(16, 33, 61, 0.06);
            --smt-shadow-lg: 0 14px 34px -4px rgba(16, 33, 61, 0.09);
            --smt-sidebar-bg: linear-gradient(180deg, #14243A 0%, #101E31 50%, #0A1422 100%);
            --smt-sidebar-border: rgba(255, 255, 255, 0.08);
            background-color: var(--smt-bg);
            color: var(--smt-text-dark);
        }

        body {
            font-family: var(--smt-font-sans);
            min-height: 100vh;
            overflow-x: hidden;
            letter-spacing: -0.012em;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.25); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(13, 148, 136, 0.6); }

        /* ── MANUFACTURER SIDEBAR (UNIFIED ENTERPRISE DESIGN) ── */
        .sidebar {
            width: var(--smt-sidebar-width);
            background: linear-gradient(180deg, #14243A 0%, #101E31 50%, #0A1422 100%);
            color: #94A3B8;
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 1040;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 4px 0 28px rgba(10, 20, 34, 0.25);
        }

        .sidebar-brand {
            padding: 1.25rem 1.35rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(15, 157, 146, 0.05);
            display: flex;
            align-items: center;
            gap: 12px;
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
            flex-shrink: 0;
        }

        .brand-logo-icon:hover {
            transform: rotate(6deg) scale(1.05);
        }

        .sidebar-menu {
            padding: 1.15rem 0.85rem;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-menu::-webkit-scrollbar { width: 5px; }
        .sidebar-menu::-webkit-scrollbar-track { background: transparent; }
        .sidebar-menu::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.2); border-radius: 4px; }
        .sidebar-menu::-webkit-scrollbar-thumb:hover { background: #0F9D92; }

        .menu-category {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.1px;
            color: #64748B;
            padding: 0.85rem 0.75rem 0.35rem;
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

        .nav-link-custom:hover i {
            opacity: 1;
            color: #0F9D92;
        }

        .nav-link-custom.active {
            color: #FFFFFF !important;
            background: linear-gradient(135deg, #0F9D92 0%, #0c8279 100%) !important;
            box-shadow: 0 4px 16px rgba(15, 157, 146, 0.35) !important;
            font-weight: 650;
            transform: none !important;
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
            width: 20px;
            text-align: center;
            transition: transform 0.2s ease;
        }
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
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 1030;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            transition: all var(--smt-transition-normal);
        }

        body.dark-theme .top-navbar {
            background: rgba(6, 13, 25, 0.88);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
        }

        body.light-theme .top-navbar {
            background: rgba(255, 255, 255, 0.9);
            border-bottom: 1px solid #E2E8F0;
            box-shadow: 0 4px 20px -5px rgba(15, 23, 42, 0.06);
        }

        .nav-icon-btn {
            width: 42px; height: 42px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            transition: all var(--smt-transition-fast);
            position: relative;
            border: none;
        }

        body.dark-theme .nav-icon-btn {
            background: rgba(255, 255, 255, 0.06);
            color: #CBD5E1;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        body.light-theme .nav-icon-btn {
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #E2E8F0;
        }

        .nav-icon-btn:hover {
            transform: translateY(-2px);
            color: var(--smt-mfg-primary) !important;
            box-shadow: 0 4px 14px rgba(0, 191, 166, 0.25);
        }

        .content-body {
            padding: 1rem 1.4rem 1.5rem;
            flex: 1;
        }

        /* ── CARDS & TABLES DYNAMIC ── */
        .card-premium, .card, .stat-card-custom, .stat-card, .metric-card {
            background: var(--smt-card-bg) !important;
            border: 1px solid var(--smt-card-border) !important;
            border-radius: var(--smt-radius) !important;
            color: var(--smt-text-dark) !important;
            transition: all var(--smt-transition-normal);
        }

        body.dark-theme .card-premium, 
        body.dark-theme .card, 
        body.dark-theme .stat-card-custom, 
        body.dark-theme .stat-card,
        body.dark-theme .metric-card {
            box-shadow: var(--smt-shadow-md) !important;
        }

        body.light-theme .card-premium, 
        body.light-theme .card, 
        body.light-theme .stat-card-custom, 
        body.light-theme .stat-card,
        body.light-theme .metric-card {
            box-shadow: var(--smt-shadow-sm) !important;
        }

        body.dark-theme .text-dark { color: #F8FAFC !important; }
        body.dark-theme .text-muted { color: #94A3B8 !important; }
        body.dark-theme .bg-light { background-color: #0B192C !important; }
        body.dark-theme .bg-white { background-color: #0D1C30 !important; color: #F8FAFC !important; }

        body.light-theme .text-dark { color: #0F172A !important; }
        body.light-theme .text-muted { color: #64748B !important; }
        body.light-theme .bg-light { background-color: #F8FAFC !important; }
        body.light-theme .bg-white { background-color: #FFFFFF !important; }

        body.dark-theme .table, body.dark-theme .table-custom { 
            color: #E2E8F0 !important; 
            --bs-table-bg: transparent;
        }
        body.dark-theme .table th, body.dark-theme .table-custom th {
            background: #09172A !important;
            color: #94A3B8 !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        }
        body.dark-theme .table td, body.dark-theme .table-custom td {
            border-bottom: 1px solid rgba(255, 255, 255, 0.06) !important;
            color: #CBD5E1 !important;
        }
        body.dark-theme .table-hover tbody tr:hover td {
            background-color: rgba(255, 255, 255, 0.03) !important;
        }

        body.light-theme .table, body.light-theme .table-custom { 
            color: #0F172A !important; 
            --bs-table-bg: transparent;
        }
        body.light-theme .table th, body.light-theme .table-custom th {
            background: #F8FAFC !important;
            color: #64748B !important;
            border-bottom: 1px solid #E2E8F0 !important;
        }
        body.light-theme .table td, body.light-theme .table-custom td {
            border-bottom: 1px solid #F1F5F9 !important;
            color: #334155 !important;
        }
        body.light-theme .table-hover tbody tr:hover td {
            background-color: rgba(241, 245, 249, 0.6) !important;
        }

        /* Inputs & Modals Dynamic */
        body.dark-theme .form-control, body.dark-theme .form-select {
            background-color: #081526 !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            color: #F8FAFC !important;
            border-radius: 10px;
        }
        body.dark-theme .form-control:focus, body.dark-theme .form-select:focus {
            border-color: #00BFA6 !important;
            box-shadow: 0 0 0 3px rgba(0, 191, 166, 0.22) !important;
        }

        body.light-theme .form-control, body.light-theme .form-select {
            background-color: #FFFFFF !important;
            border: 1px solid #CBD5E1 !important;
            color: #0F172A !important;
            border-radius: 10px;
        }
        body.light-theme .form-control:focus, body.light-theme .form-select:focus {
            border-color: #00BFA6 !important;
            box-shadow: 0 0 0 3px rgba(0, 191, 166, 0.18) !important;
        }

        body.dark-theme .modal-content, body.dark-theme .dropdown-menu {
            background-color: #0F2139 !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            color: #F8FAFC !important;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.6) !important;
        }
        body.light-theme .modal-content, body.light-theme .dropdown-menu {
            background-color: #FFFFFF !important;
            border: 1px solid #E2E8F0 !important;
            color: #0F172A !important;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.12) !important;
        }

        /* ── BUTTON STYLES & GLOWS ── */
        .btn-teal, .btn-primary-teal {
            background: linear-gradient(135deg, #00BFA6 0%, #009985 100%) !important;
            color: #050E1E !important;
            font-weight: 700 !important;
            border: 1px solid rgba(0, 191, 166, 0.4) !important;
            border-radius: 10px;
            padding: 8px 16px;
            box-shadow: 0 4px 14px rgba(0, 191, 166, 0.28);
            transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
        }
        .btn-teal:hover, .btn-primary-teal:hover {
            color: #050E1E !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(0, 191, 166, 0.45);
        }
        .btn-outline-teal {
            color: #00BFA6 !important;
            border: 1px solid rgba(0, 191, 166, 0.4) !important;
            background: rgba(0, 191, 166, 0.06);
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-outline-teal:hover {
            background: rgba(0, 191, 166, 0.18) !important;
            color: #00BFA6 !important;
            border-color: #00BFA6 !important;
            transform: translateY(-1px);
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(6px);
            z-index: 1039;
        }
        .sidebar-backdrop.show { display: block; }

        @media (max-width: 991.98px) {
            .sidebar { margin-left: calc(-1 * var(--smt-sidebar-width)); }
            .sidebar.show { margin-left: 0; }
            .main-wrapper { margin-left: 0; }
            .top-navbar { height: 60px; padding: 0 1rem; }
            .content-body { padding: 0.65rem 0.85rem 1rem; }
        }
    </style>
    @stack('styles')
</head>
<body class="dark-theme">

    <!-- MANUFACTURER DEDICATED SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <!-- BRAND HEADER -->
        <div class="sidebar-brand d-flex align-items-center gap-3">
            <div class="brand-logo-icon">
                <i class="bi bi-capsule fs-4"></i>
            </div>
            <div>
                <h5 class="fw-800 text-white mb-0" style="letter-spacing: -0.5px;">SmartMedTrack</h5>
                <div class="d-flex align-items-center gap-1 mt-0.5">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #0F9D92; display: inline-block;"></span>
                    <small class="text-uppercase fw-800" style="font-size: 9px; letter-spacing: 0.9px; color: #0F9D92;">GMP Manufacturing</small>
                </div>
            </div>
        </div>

        <!-- MANUFACTURER NAVIGATION MENU -->
        <div class="sidebar-menu">
            <div class="menu-category"><i class="bi bi-gear-wide-connected me-1"></i> Plant Console</div>
            
            <a href="{{ route('manufacturer.dashboard') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.dashboard') ? 'active' : '' }}" title="Dashboard">
                <i class="bi bi-speedometer2"></i>
                <span>Plant Dashboard</span>
            </a>
            <a href="{{ route('manufacturer.profile') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.profile') ? 'active' : '' }}" title="Company Profile">
                <i class="bi bi-building"></i>
                <span>Company Profile</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-box-seam me-1"></i> Catalog & Inventory</div>

            <a href="{{ route('manufacturer.products.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.products.*') ? 'active' : '' }}" title="Medicines & Products">
                <i class="bi bi-capsule"></i>
                <span>Medicines & Formulations</span>
            </a>
            <a href="{{ route('manufacturer.rawmaterials.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.rawmaterials.*') ? 'active' : '' }}" title="Raw Materials">
                <i class="bi bi-layers-half"></i>
                <span>Raw Materials</span>
            </a>
            <a href="{{ route('manufacturer.inventory.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.inventory.*') ? 'active' : '' }}" title="Inventory & Stock">
                <i class="bi bi-box-seam"></i>
                <span>Warehouse Inventory</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-clipboard2-pulse me-1"></i> Production & Quality</div>

            <a href="{{ route('manufacturer.production-plans.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.production-plans.*') ? 'active' : '' }}" title="Production Plans">
                <i class="bi bi-calendar2-range"></i>
                <span>Production Plans</span>
            </a>
            <a href="{{ route('manufacturer.production-records.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.production-records.*') ? 'active' : '' }}" title="Production Records">
                <i class="bi bi-clipboard2-pulse"></i>
                <span>Production Records</span>
            </a>
            <a href="{{ route('manufacturer.batches.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.batches.*') ? 'active' : '' }}" title="Batches & Expiry">
                <i class="bi bi-boxes"></i>
                <span>Batches & Expiry</span>
            </a>
            <a href="{{ route('manufacturer.quality.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.quality.*') ? 'active' : '' }}" title="Quality Control & QA">
                <i class="bi bi-shield-check"></i>
                <span>Quality Control (QA)</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-truck me-1"></i> Logistics & Distribution</div>

            <a href="{{ route('manufacturer.orders.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.orders.*') ? 'active' : '' }}" title="Distributor Orders">
                <i class="bi bi-bag-check"></i>
                <span>Distributor Orders</span>
            </a>
            <a href="{{ route('manufacturer.shipments.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.shipments.*') ? 'active' : '' }}" title="Shipments & Tracking">
                <i class="bi bi-truck-front-fill"></i>
                <span>Outbound Shipments</span>
            </a>
            <a href="{{ route('manufacturer.recalls.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.recalls.*') ? 'active' : '' }}" title="Recalls & Returns">
                <i class="bi bi-arrow-return-left text-danger"></i>
                <span>Recalls & Returns</span>
            </a>
            <a href="{{ route('manufacturer.alerts.expiry') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.alerts.expiry*') ? 'active' : '' }}" title="Expiry Alerts & Quarantine">
                <i class="bi bi-bell-fill text-warning"></i>
                <span>Expiry Alerts</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-file-earmark-bar-graph me-1"></i> GMP Reports</div>
            <a href="{{ route('manufacturer.reports.production') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.reports.production*') ? 'active' : '' }}" title="Production Reports">
                <i class="bi bi-clipboard2-data"></i>
                <span>Production Reports</span>
            </a>
            <a href="{{ route('manufacturer.reports.inventory') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.reports.inventory*') ? 'active' : '' }}" title="Inventory Reports">
                <i class="bi bi-file-earmark-spreadsheet"></i>
                <span>Inventory Reports</span>
            </a>

            <div class="menu-category mt-4"><i class="bi bi-person-badge me-1"></i> Session & Profile</div>

            <a href="{{ route('profile') }}" class="nav-link-custom {{ request()->routeIs('profile') ? 'active' : '' }}" title="Account Settings">
                <i class="bi bi-person-gear"></i>
                <span>Account Profile</span>
            </a>

            <a href="#" onclick="event.preventDefault(); document.getElementById('mfg-sidebar-logout-form').submit();" class="nav-link-custom text-danger opacity-75 hover-opacity-100 mt-2" title="Sign Out">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
            </a>
            <form id="mfg-sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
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
                        <h6 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">@yield('page-title', 'Manufacturer Console')</h6>
                        <span class="badge rounded-pill bg-teal-subtle text-teal border border-teal fw-bold" style="font-size: 10px; padding: 3px 8px; background: rgba(0, 191, 166, 0.12); color: #00BFA6;">
                            <i class="bi bi-check2-circle me-1"></i> GMP Certified Plant
                        </span>
                    </div>
                    <small class="text-muted" style="font-size: 11px;">@yield('page-subtitle', 'Batch Production, Quality Control & Serialization')</small>
                </div>
            </div>

            <!-- NAVBAR RIGHT ITEMS -->
            <div class="d-flex align-items-center gap-2.5">
                <a href="{{ route('manufacturer.batches.create') }}" class="btn btn-teal btn-sm d-none d-md-inline-flex">
                    <i class="bi bi-plus-circle me-1"></i> New Batch
                </a>

                <!-- THEME TOGGLE BUTTON -->
                <button class="nav-icon-btn" type="button" id="themeToggleBtn" title="Toggle Light/Dark Mode" onclick="toggleThemeMode()">
                    <i class="bi bi-sun-fill fs-6 text-warning" id="themeToggleIcon"></i>
                </button>

                <!-- EXPIRY ALERTS BELL -->
                <button class="nav-icon-btn position-relative" type="button" title="Expiry & Quality Alerts" onclick="window.location.href='{{ route('manufacturer.alerts.expiry') }}'">
                    <i class="bi bi-bell-fill fs-6 text-teal" style="color: #00BFA6;"></i>
                    <span class="position-absolute top-2 end-2 p-1 bg-warning rounded-circle"></span>
                </button>

                <div class="vr mx-1.5 d-none d-sm-block" style="height: 26px; opacity: 0.18;"></div>

                <!-- USER AVATAR & DROPDOWN -->
                <div class="dropdown">
                    <button class="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2.5 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @if (Auth::check() && Auth::user()->profile_image)
                            <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="Avatar" class="rounded-3 object-fit-cover" style="width: 42px; height: 42px; border: 2px solid #00BFA6; box-shadow: 0 0 12px rgba(0, 191, 166, 0.3);">
                        @else
                            <div style="width: 42px; height: 42px; background: linear-gradient(135deg, #00BFA6 0%, #008f7a 100%); color: #050E1E; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; box-shadow: 0 4px 14px rgba(0, 191, 166, 0.35);">
                                {{ Auth::check() ? strtoupper(substr(Auth::user()->first_name, 0, 1)) : 'M' }}
                            </div>
                        @endif
                        <div class="text-start d-none d-sm-block">
                            <div class="fw-bold text-dark small" style="line-height: 1.25;">{{ Auth::check() ? Auth::user()->organization_name : 'Manufacturer' }}</div>
                            <small class="text-muted fw-semibold" style="font-size: 10px;">GMP Facility Operator</small>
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
                            <a class="dropdown-item small py-2 rounded-2 fw-semibold" href="{{ route('manufacturer.profile') }}">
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
                            <a class="dropdown-item small py-2 rounded-2 fw-bold text-danger" href="#" onclick="event.preventDefault(); document.getElementById('mfg-navbar-logout-form').submit();">
                                <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                            </a>
                            <form id="mfg-navbar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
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
                <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 bg-success-subtle text-success fw-semibold mb-3 d-flex align-items-center gap-2 p-3" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success_message') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('info_message'))
                <div class="alert alert-info alert-dismissible fade show rounded-3 border-0 bg-info-subtle text-info fw-semibold mb-3 d-flex align-items-center gap-2 p-3" role="alert">
                    <i class="bi bi-info-circle-fill fs-5"></i>
                    <div>{{ session('info_message') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 bg-danger-subtle text-danger fw-semibold mb-3 d-flex align-items-center gap-2 p-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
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
            const savedTheme = localStorage.getItem('smt_theme') || 'dark';
            applyTheme(savedTheme);
        })();

        function applyTheme(theme) {
            const body = document.body;
            const icon = document.getElementById('themeToggleIcon');
            
            if (theme === 'light') {
                body.classList.remove('dark-theme');
                body.classList.add('light-theme');
                if (icon) {
                    icon.className = 'bi bi-moon-stars-fill fs-6 text-indigo';
                    icon.style.color = '#6366f1';
                }
            } else {
                body.classList.remove('light-theme');
                body.classList.add('dark-theme');
                if (icon) {
                    icon.className = 'bi bi-sun-fill fs-6 text-warning';
                    icon.style.color = '#f59e0b';
                }
            }
            localStorage.setItem('smt_theme', theme);
        }

        function toggleThemeMode() {
            const currentTheme = localStorage.getItem('smt_theme') || 'dark';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            applyTheme(newTheme);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('smt_theme') || 'dark';
            applyTheme(savedTheme);
        });
    </script>
    @stack('scripts')
</body>
</html>
