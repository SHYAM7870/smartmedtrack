<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartMedTrack — National Regulatory & Governance Authority')</title>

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
            --smt-admin-primary: #0D9488;
            --smt-admin-primary-dark: #0F766E;
            --smt-admin-accent: #38bdf8;
            --smt-admin-gold: #D97706;
            --smt-admin-danger: #EF4444;
            --smt-radius: 12px;
            --smt-radius-sm: 8px;
            --smt-radius-lg: 16px;
            --smt-sidebar-width: 275px;
            --smt-font-sans: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --smt-transition-fast: 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            --smt-transition-normal: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ── LIGHT THEME (PRIMARY SAAS EXPERIENCE) ── */
        body.light-theme {
            --smt-bg: #F8FAFC;
            --smt-card-bg: #FFFFFF;
            --smt-card-border: #E2E8F0;
            --smt-card-border-hover: #CBD5E1;
            --smt-border: #E2E8F0;
            --smt-border-subtle: #F1F5F9;
            --smt-text-dark: #0F172A;
            --smt-text-muted: #64748B;
            --smt-input-bg: #FFFFFF;
            --smt-input-border: #CBD5E1;
            --smt-input-focus: #0D9488;
            --smt-table-head: #F8FAFC;
            --smt-table-hover: #F8FAFC;
            --smt-table-border: #F1F5F9;
            --smt-sidebar-bg: linear-gradient(180deg, #14243A 0%, #101E31 50%, #0A1422 100%);
            --smt-sidebar-border: rgba(255, 255, 255, 0.08);
            --smt-sidebar-text: #94A3B8;
            --smt-sidebar-text-hover: #FFFFFF;
            --smt-sidebar-text-muted: #64748B;
            --smt-sidebar-active-bg: linear-gradient(135deg, #0F9D92 0%, #0c8279 100%);
            --smt-sidebar-active-text: #FFFFFF;
            --smt-sidebar-active-border: #0D9488;
            --smt-topbar-bg: rgba(255, 255, 255, 0.88);
            --smt-topbar-border: #E2E8F0;
            --smt-shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.04);
            --smt-shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
            --smt-shadow-md: 0 4px 14px -2px rgba(15, 23, 42, 0.06), 0 2px 6px -1px rgba(15, 23, 42, 0.03);
            --smt-shadow-lg: 0 12px 28px -4px rgba(15, 23, 42, 0.08);
            background-color: var(--smt-bg);
            color: var(--smt-text-dark);
        }

        /* ── DARK THEME ── */
        body.dark-theme {
            --smt-bg: #0B111E;
            --smt-card-bg: #111A2E;
            --smt-card-border: rgba(255, 255, 255, 0.08);
            --smt-card-border-hover: rgba(13, 148, 136, 0.5);
            --smt-border: rgba(255, 255, 255, 0.08);
            --smt-border-subtle: rgba(255, 255, 255, 0.04);
            --smt-text-dark: #F8FAFC;
            --smt-text-muted: #94A3B8;
            --smt-input-bg: #0E1626;
            --smt-input-border: rgba(255, 255, 255, 0.12);
            --smt-input-focus: #0D9488;
            --smt-table-head: #0E1626;
            --smt-table-hover: rgba(255, 255, 255, 0.03);
            --smt-table-border: rgba(255, 255, 255, 0.07);
            --smt-sidebar-bg: linear-gradient(180deg, #14243A 0%, #101E31 50%, #0A1422 100%);
            --smt-sidebar-border: rgba(255, 255, 255, 0.08);
            --smt-sidebar-text: #94A3B8;
            --smt-sidebar-text-hover: #FFFFFF;
            --smt-sidebar-text-muted: #64748B;
            --smt-sidebar-active-bg: linear-gradient(135deg, #0F9D92 0%, #0c8279 100%);
            --smt-sidebar-active-text: #FFFFFF;
            --smt-sidebar-active-border: #0D9488;
            --smt-topbar-bg: rgba(13, 21, 39, 0.88);
            --smt-topbar-border: rgba(255, 255, 255, 0.08);
            --smt-shadow-xs: 0 1px 3px rgba(0, 0, 0, 0.25);
            --smt-shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.35);
            --smt-shadow-md: 0 8px 24px -4px rgba(0, 0, 0, 0.45);
            --smt-shadow-lg: 0 18px 45px -8px rgba(0, 0, 0, 0.65);
            background-color: var(--smt-bg);
            color: var(--smt-text-dark);
        }

        body {
            font-family: var(--smt-font-sans);
            min-height: 100vh;
            overflow-x: hidden;
            letter-spacing: -0.011em;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        /* ── SIDEBAR ARCHITECTURE (UNIFIED ENTERPRISE DESIGN) ── */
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
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, rgba(15, 157, 146, 0.3) 0%, rgba(12, 130, 121, 0.15) 100%);
            border: 1px solid rgba(15, 157, 146, 0.5);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0F9D92;
            box-shadow: 0 0 18px rgba(15, 157, 146, 0.28);
            flex-shrink: 0;
            transition: transform 0.25s ease;
        }

        .brand-logo-icon:hover {
            transform: rotate(6deg) scale(1.05);
        }

        .brand-text-title {
            font-weight: 800;
            font-size: 1.1rem;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.2;
            letter-spacing: -0.4px;
        }

        .brand-text-badge {
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            color: #0F9D92;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            line-height: 1;
            margin-top: 2px;
        }

        .brand-text-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #0F9D92;
            display: inline-block;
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
            transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 3px;
            position: relative;
            border-left: none;
        }

        .nav-link-custom i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
            color: inherit;
            opacity: 0.85;
            transition: transform 0.2s ease, opacity 0.2s ease;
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
            left: -8px;
            top: 22%;
            bottom: 22%;
            width: 4px;
            background: #FFFFFF;
            border-radius: 4px;
        }

        .nav-link-custom.active i {
            opacity: 1;
            color: #FFFFFF !important;
        }

        /* ── MAIN CONTENT WRAPPER ── */
        .main-wrapper {
            margin-left: var(--smt-sidebar-width);
            transition: margin-left 0.25s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: var(--smt-bg);
        }

        /* ── TOP NAVBAR ── */
        .top-navbar {
            height: 60px;
            position: sticky;
            top: 0;
            z-index: 1030;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--smt-topbar-bg);
            border-bottom: 1px solid var(--smt-topbar-border);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            transition: all var(--smt-transition-normal);
        }

        .navbar-breadcrumbs {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.84rem;
        }

        .navbar-breadcrumb-link {
            color: var(--smt-text-muted);
            text-decoration: none;
            transition: color var(--smt-transition-fast);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .navbar-breadcrumb-link:hover {
            color: var(--smt-text-dark);
        }

        .navbar-breadcrumb-sep {
            color: var(--smt-text-muted);
            opacity: 0.4;
            font-size: 0.75rem;
        }

        .navbar-breadcrumb-current {
            font-weight: 650;
            color: var(--smt-text-dark);
        }

        /* Command Search Bar */
        .navbar-search-bar {
            width: 260px;
            border-radius: 8px;
            padding: 6px 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--smt-input-bg);
            border: 1px solid var(--smt-input-border);
            transition: all 0.2s ease;
        }

        .navbar-search-bar:focus-within {
            width: 310px;
            border-color: var(--smt-admin-primary) !important;
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
        }

        .kbd-chip {
            font-size: 10px;
            font-family: monospace;
            padding: 1.5px 5px;
            border-radius: 4px;
            background: rgba(148, 163, 184, 0.15);
            color: var(--smt-text-muted);
            border: 1px solid rgba(148, 163, 184, 0.25);
            line-height: 1.2;
        }

        /* Action Buttons */
        .nav-icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            color: var(--smt-text-muted);
            border: 1px solid var(--smt-border);
            transition: all var(--smt-transition-fast);
            position: relative;
            text-decoration: none;
        }

        .nav-icon-btn:hover {
            color: var(--smt-text-dark);
            background: rgba(148, 163, 184, 0.08);
            border-color: var(--smt-card-border-hover);
        }

        body.light-theme .nav-icon-btn:hover {
            background: #F1F5F9;
        }

        .ping-dot {
            position: absolute;
            top: 7px;
            right: 7px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #EF4444;
            border: 1.5px solid var(--smt-card-bg);
        }

        /* User Profile Pill */
        .user-dropdown-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 10px 4px 4px;
            border-radius: 10px;
            border: 1px solid transparent;
            background: transparent;
            text-decoration: none;
            transition: all var(--smt-transition-fast);
        }

        .user-dropdown-btn:hover {
            background: rgba(148, 163, 184, 0.08);
            border-color: var(--smt-border);
        }

        .avatar-initials {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #0D9488 0%, #0F766E 100%);
            color: #FFFFFF;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.82rem;
            flex-shrink: 0;
        }

        /* ── CONTENT BODY ── */
        .content-body {
            padding: 1.5rem 1.75rem 2.5rem;
            flex: 1;
        }

        /* ── CARDS & TABLES POLISH ── */
        .card, .smt-card {
            background-color: var(--smt-card-bg) !important;
            border: 1px solid var(--smt-card-border) !important;
            border-radius: var(--smt-radius) !important;
            box-shadow: var(--smt-shadow-sm) !important;
            color: var(--smt-text-dark) !important;
            transition: border-color var(--smt-transition-fast), box-shadow var(--smt-transition-fast);
        }

        /* Live Authority Status Badge */
        .status-badge-live {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 9px;
            font-size: 11px;
            font-weight: 650;
            border-radius: 9999px;
            background-color: rgba(16, 185, 129, 0.1);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.25);
            letter-spacing: 0.01em;
        }

        body.dark-theme .status-badge-live {
            background-color: rgba(16, 185, 129, 0.18);
            color: #34D399;
            border-color: rgba(52, 211, 153, 0.3);
        }

        .pulse-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #10B981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse-green 2s infinite;
        }

        @keyframes pulse-green {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 5px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        /* ── BUTTON UTILITIES ── */
        .btn-teal {
            background: linear-gradient(135deg, #0D9488 0%, #0F766E 100%) !important;
            color: #FFFFFF !important;
            border: 1px solid rgba(13, 148, 136, 0.3) !important;
            border-radius: 8px;
            padding: 7px 16px;
            font-weight: 650;
            font-size: 0.84rem;
            box-shadow: 0 2px 8px rgba(13, 148, 136, 0.22);
            transition: all var(--smt-transition-fast);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-teal:hover {
            color: #FFFFFF !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(13, 148, 136, 0.35);
            background: linear-gradient(135deg, #0F766E 0%, #115E59 100%) !important;
        }

        .btn-outline-teal {
            background: rgba(13, 148, 136, 0.06) !important;
            color: #0D9488 !important;
            border: 1px solid rgba(13, 148, 136, 0.3) !important;
            border-radius: 8px;
            padding: 7px 14px;
            font-weight: 600;
            font-size: 0.84rem;
            transition: all var(--smt-transition-fast);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-outline-teal:hover {
            background: rgba(13, 148, 136, 0.14) !important;
            color: #0F766E !important;
            border-color: #0D9488 !important;
        }

        body.dark-theme .btn-outline-teal {
            background: rgba(13, 148, 136, 0.15) !important;
            color: #2DD4BF !important;
            border-color: rgba(45, 212, 191, 0.35) !important;
        }

        /* Sidebar Backdrop for Mobile */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(4px);
            z-index: 1039;
        }
        .sidebar-backdrop.show { display: block; }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .top-navbar { height: 56px; padding: 0 1rem; }
            .content-body { padding: 1rem 0.85rem 1.5rem; }
            .navbar-search-bar { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body class="light-theme">

    <!-- ADMIN DEDICATED SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <!-- BRAND HEADER -->
        <div class="sidebar-brand d-flex align-items-center gap-3">
            <div class="brand-logo-icon">
                <i class="bi bi-shield-check fs-4"></i>
            </div>
            <div>
                <h5 class="fw-800 text-white mb-0" style="letter-spacing: -0.4px;">SmartMedTrack</h5>
                <div class="d-flex align-items-center gap-1 mt-0.5">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #0F9D92; display: inline-block;"></span>
                    <small class="text-uppercase fw-800" style="font-size: 9px; letter-spacing: 0.9px; color: #0F9D92;">National Regulator</small>
                </div>
            </div>
        </div>

        <!-- ADMIN NAVIGATION MENU -->
        <div class="sidebar-menu">
            <div class="menu-category"><i class="bi bi-shield-shaded me-1"></i> Governance Command</div>
            
            <a href="{{ route('admin.dashboard') }}" class="nav-link-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Dashboard Overview">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard Overview</span>
            </a>
            <a href="{{ route('admin.organizations') }}" class="nav-link-custom {{ request()->routeIs('admin.organizations*') || request()->routeIs('admin.manufacturers') || request()->routeIs('admin.distributors') || request()->routeIs('admin.pharmacies') ? 'active' : '' }}" title="Organizations Registry">
                <i class="bi bi-building-gear"></i>
                <span>Organizations Registry</span>
            </a>
            <a href="{{ route('admin.users') }}" class="nav-link-custom {{ request()->routeIs('admin.users*') ? 'active' : '' }}" title="User Accounts">
                <i class="bi bi-people-fill"></i>
                <span>User Accounts</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-capsule me-1"></i> Drug Surveillance</div>

            <a href="{{ route('admin.medicines') }}" class="nav-link-custom {{ request()->routeIs('admin.medicines*') || request()->routeIs('admin.products*') ? 'active' : '' }}" title="Medicines Catalog">
                <i class="bi bi-capsule"></i>
                <span>Medicines Catalog</span>
            </a>
            <a href="{{ route('admin.batches') }}" class="nav-link-custom {{ request()->routeIs('admin.batches*') ? 'active' : '' }}" title="Batches & Recalls">
                <i class="bi bi-boxes"></i>
                <span>Batches & Recalls</span>
            </a>
            <a href="{{ route('admin.traceability') }}" class="nav-link-custom {{ request()->routeIs('admin.traceability*') ? 'active' : '' }}" title="Traceability Hub">
                <i class="bi bi-diagram-3"></i>
                <span>Traceability Hub</span>
            </a>
            <a href="{{ route('admin.shipments') }}" class="nav-link-custom {{ request()->routeIs('admin.shipments*') ? 'active' : '' }}" title="Shipments Tracking">
                <i class="bi bi-truck-front-fill"></i>
                <span>Shipments Tracking</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-shield-lock me-1"></i> Security & Integrity</div>

            <a href="{{ route('admin.verifications') }}" class="nav-link-custom {{ request()->routeIs('admin.verifications*') ? 'active' : '' }}" title="Counterfeit & Scans">
                <i class="bi bi-qr-code-scan"></i>
                <span>Counterfeit & Scans</span>
            </a>
            <a href="{{ route('admin.investigations') }}" class="nav-link-custom {{ request()->routeIs('admin.investigations*') ? 'active' : '' }}" title="Regulatory Investigations">
                <i class="bi bi-search text-warning"></i>
                <span>Investigations</span>
            </a>
            <a href="{{ route('admin.audit-logs') }}" class="nav-link-custom {{ request()->routeIs('admin.audit-logs*') ? 'active' : '' }}" title="System Audit Logs">
                <i class="bi bi-journal-text"></i>
                <span>Audit Trail Logs</span>
            </a>

            <div class="menu-category mt-3"><i class="bi bi-file-earmark-bar-graph me-1"></i> Compliance Reports</div>
            
            <a href="{{ route('admin.reports.export', ['type' => 'regulatory_summary']) }}" class="nav-link-custom" title="Export Regulatory Report">
                <i class="bi bi-file-earmark-arrow-down"></i>
                <span>Export Reports</span>
            </a>

            <div class="menu-category mt-4"><i class="bi bi-person-badge me-1"></i> Authority Session</div>

            <a href="{{ route('profile') }}" class="nav-link-custom {{ request()->routeIs('profile') ? 'active' : '' }}" title="Account Settings">
                <i class="bi bi-person-gear"></i>
                <span>Authority Profile</span>
            </a>

            <a href="#" onclick="event.preventDefault(); document.getElementById('admin-sidebar-logout-form').submit();" class="nav-link-custom text-danger opacity-75 hover-opacity-100 mt-2" title="Sign Out">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
            </a>
            <form id="admin-sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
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
                    <i class="bi bi-list fs-5"></i>
                </button>
                
                <!-- BREADCRUMBS IN TOPBAR -->
                <div class="navbar-breadcrumbs d-none d-sm-flex align-items-center">
                    <a href="{{ route('admin.dashboard') }}" class="navbar-breadcrumb-link">
                        <i class="bi bi-house-door"></i>
                        <span>Dashboard</span>
                    </a>
                    <span class="navbar-breadcrumb-sep">/</span>
                    <span class="navbar-breadcrumb-current">@yield('page-title', 'Authority Center')</span>
                </div>

                <div class="status-badge-live ms-2">
                    <span class="pulse-dot"></span>
                    <span>Live Authority Ledger</span>
                </div>
            </div>

            <!-- NAVBAR RIGHT ITEMS -->
            <div class="d-flex align-items-center gap-2">
                <!-- QUICK SEARCH FORM -->
                <form action="{{ route('admin.organizations') }}" method="GET" class="d-none d-md-flex navbar-search-bar" id="adminGlobalSearchForm">
                    <i class="bi bi-search text-muted" style="font-size: 0.82rem; flex-shrink: 0;"></i>
                    <input type="text" name="search" id="adminNavSearchInput" class="border-0 bg-transparent p-0 small text-dark w-100" placeholder="Search orgs, licenses, users..." value="{{ request('search') }}" style="font-size: 0.82rem; outline: none;">
                    <span class="kbd-chip">Ctrl+K</span>
                </form>

                <!-- THEME TOGGLE BUTTON -->
                <button class="nav-icon-btn" type="button" id="themeToggleBtn" title="Toggle Light/Dark Theme" onclick="toggleThemeMode()">
                    <i class="bi bi-moon-stars-fill" id="themeToggleIcon" style="font-size: 0.9rem;"></i>
                </button>

                <!-- NOTIFICATIONS BELL -->
                <button class="nav-icon-btn position-relative" type="button" title="Counterfeit Alerts & Verifications" onclick="window.location.href='{{ route('admin.verifications') }}'">
                    <i class="bi bi-bell-fill" style="font-size: 0.9rem;"></i>
                    <span class="ping-dot"></span>
                </button>

                <div class="vr mx-1.5 d-none d-sm-block" style="height: 22px; opacity: 0.15;"></div>

                <!-- USER AVATAR & DROPDOWN -->
                <div class="dropdown">
                    <button class="user-dropdown-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @if (Auth::check() && Auth::user()->profile_image)
                            <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="Avatar" class="rounded-2 object-fit-cover" style="width: 32px; height: 32px; border: 1.5px solid var(--smt-border);">
                        @else
                            <div class="avatar-initials">
                                {{ Auth::check() ? strtoupper(substr(Auth::user()->first_name ?? Auth::user()->name ?? 'A', 0, 1)) : 'A' }}
                            </div>
                        @endif
                        <div class="text-start d-none d-sm-block">
                            <div class="fw-bold text-dark small" style="line-height: 1.2; font-size: 0.82rem;">{{ Auth::check() ? (Auth::user()->first_name ?? Auth::user()->name) : 'Admin' }}</div>
                            <small class="text-muted" style="font-size: 10px; line-height: 1; display: block;">Authority Administrator</small>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2 p-2" style="min-width: 220px;">
                        @if (Auth::check())
                        <li>
                            <div class="px-3 py-2 bg-light rounded-2 mb-1">
                                <span class="d-block fw-bold small text-dark">{{ Auth::user()->name }}</span>
                                <span class="d-block text-muted" style="font-size: 11px;">{{ Auth::user()->email }}</span>
                            </div>
                        </li>
                        <li>
                            <a class="dropdown-item small py-2 rounded-2 fw-semibold" href="{{ route('profile') }}">
                                <i class="bi bi-person-gear me-2 text-primary"></i> Account Settings
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item small py-2 rounded-2 fw-semibold" href="{{ route('admin.audit-logs') }}">
                                <i class="bi bi-journal-text me-2 text-info"></i> Security Audit Trail
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item small py-2 rounded-2 fw-bold text-danger" href="#" onclick="event.preventDefault(); document.getElementById('admin-navbar-logout-form').submit();">
                                <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                            </a>
                            <form id="admin-navbar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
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
            const savedTheme = localStorage.getItem('smt_theme') || 'light';
            applyTheme(savedTheme);
        })();

        function applyTheme(theme) {
            const body = document.body;
            const icon = document.getElementById('themeToggleIcon');
            
            if (theme === 'dark') {
                body.classList.remove('light-theme');
                body.classList.add('dark-theme');
                if (icon) {
                    icon.className = 'bi bi-sun-fill text-warning';
                }
            } else {
                body.classList.remove('dark-theme');
                body.classList.add('light-theme');
                if (icon) {
                    icon.className = 'bi bi-moon-stars-fill text-indigo';
                    icon.style.color = '#6366f1';
                }
            }
            localStorage.setItem('smt_theme', theme);
        }

        function toggleThemeMode() {
            const currentTheme = localStorage.getItem('smt_theme') || 'light';
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            applyTheme(newTheme);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('smt_theme') || 'light';
            applyTheme(savedTheme);
        });

        // Keyboard Shortcut: Ctrl+K or Cmd+K to focus search
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                const searchInput = document.getElementById('adminNavSearchInput');
                if (searchInput) {
                    searchInput.focus();
                }
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
