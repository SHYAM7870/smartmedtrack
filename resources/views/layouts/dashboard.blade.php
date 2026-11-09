<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartMedTrack — National Regulatory & Supply Chain Command Center')</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons 1.11 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --smt-navy: #0F172A;
            --smt-teal: #00BFA6;
            --smt-primary: #00BFA6;
            --smt-primary-dark: #00a08b;
            --smt-primary-light: #5eead4;
            --smt-primary-glow: rgba(0, 191, 166, 0.25);
            --smt-accent: #38bdf8;
            --smt-radius: 16px;
            --smt-radius-sm: 10px;
            --smt-radius-lg: 22px;
            --smt-sidebar-width: 275px;
            --smt-font-sans: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --smt-transition-fast: 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            --smt-transition-normal: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ── DARK THEME (DEFAULT) ── */
        body.dark-theme {
            --smt-navy-dark: #050E1E;
            --smt-navy-sidebar: #040A14;
            --smt-navy-card: #0D1C30;
            --smt-navy-card-hover: #12253F;
            --smt-bg: #060D19;
            --smt-card-bg: #0D1C30;
            --smt-card-border: rgba(255, 255, 255, 0.08);
            --smt-card-border-hover: rgba(0, 191, 166, 0.35);
            --smt-border: #1E293B;
            --smt-text-dark: #F8FAFC;
            --smt-text-muted: #94A3B8;
            --smt-input-bg: #081526;
            --smt-input-border: rgba(255, 255, 255, 0.12);
            --smt-shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.25);
            --smt-shadow-md: 0 8px 24px -4px rgba(0, 0, 0, 0.35);
            --smt-shadow-lg: 0 16px 40px -8px rgba(0, 0, 0, 0.5);
            background-color: var(--smt-bg);
            color: var(--smt-text-dark);
        }

        /* ── LIGHT THEME ── */
        body.light-theme {
            --smt-navy-dark: #0F172A;
            --smt-navy-sidebar: #061528;
            --smt-navy-card: #FFFFFF;
            --smt-navy-card-hover: #F8FAFC;
            --smt-bg: #F1F5F9;
            --smt-card-bg: #FFFFFF;
            --smt-card-border: #E2E8F0;
            --smt-card-border-hover: rgba(0, 191, 166, 0.5);
            --smt-border: #E2E8F0;
            --smt-text-dark: #0F172A;
            --smt-text-muted: #64748B;
            --smt-input-bg: #FFFFFF;
            --smt-input-border: #CBD5E1;
            --smt-shadow-sm: 0 2px 6px rgba(15, 23, 42, 0.04);
            --smt-shadow-md: 0 6px 20px -2px rgba(15, 23, 42, 0.07);
            --smt-shadow-lg: 0 14px 32px -4px rgba(15, 23, 42, 0.1);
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

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.25); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(0, 191, 166, 0.5); }

        /* ── SIDEBAR DESIGN (UNIFIED ENTERPRISE DESIGN) ── */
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

        .nav-link-custom i {
            font-size: 1.15rem;
            transition: transform 0.2s ease;
        }

        .nav-link-custom:hover i {
            transform: scale(1.1);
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
            background: rgba(6, 13, 25, 0.85);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
        }

        body.light-theme .top-navbar {
            background: rgba(255, 255, 255, 0.88);
            border-bottom: 1px solid #E2E8F0;
            box-shadow: 0 4px 20px -5px rgba(15, 23, 42, 0.06);
        }

        /* Glassmorphic Search Bar */
        .navbar-search-bar {
            width: 290px;
            border-radius: 100px;
            padding: 8px 16px;
            display: flex;
            align-items: center;
            transition: all 0.25s ease;
        }

        body.dark-theme .navbar-search-bar {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        body.light-theme .navbar-search-bar {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
        }

        .navbar-search-bar:focus-within {
            width: 340px;
            border-color: var(--smt-primary) !important;
            box-shadow: 0 0 18px rgba(0, 191, 166, 0.28);
        }

        /* Navbar Icon Buttons */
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
            color: var(--smt-primary) !important;
            box-shadow: 0 4px 14px rgba(0, 191, 166, 0.25);
        }

        .content-body {
            padding: 0.75rem 1.25rem 1.25rem;
            flex: 1;
        }

        /* ── CARDS & CONTAINERS SWITCHING ── */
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

        /* Dynamic Text Colors */
        body.dark-theme .text-dark { color: #F8FAFC !important; }
        body.dark-theme .text-muted { color: #94A3B8 !important; }
        body.dark-theme .bg-light { background-color: #0B192C !important; }
        body.dark-theme .bg-white { background-color: #0D1C30 !important; color: #F8FAFC !important; }

        body.light-theme .text-dark { color: #0F172A !important; }
        body.light-theme .text-muted { color: #64748B !important; }
        body.light-theme .bg-light { background-color: #F8FAFC !important; }
        body.light-theme .bg-white { background-color: #FFFFFF !important; }

        /* Tables Dynamic Styling */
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

        /* ── ICON TILE CONTAINER ── */
        .icon-tile, .stat-icon-wrap, .metric-icon-wrap {
            width: 48px; height: 48px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
            transition: transform 0.22s ease;
        }
        .icon-tile:hover, .stat-icon-wrap:hover, .metric-icon-wrap:hover {
            transform: scale(1.08);
        }

        body.dark-theme .icon-tile-teal, body.dark-theme .stat-icon-wrap.icon-tile-teal { background: rgba(0, 191, 166, 0.18); color: #00BFA6; border: 1px solid rgba(0, 191, 166, 0.35); }
        body.dark-theme .icon-tile-blue, body.dark-theme .stat-icon-wrap.icon-tile-blue { background: rgba(59, 130, 246, 0.18); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.35); }
        body.dark-theme .icon-tile-purple, body.dark-theme .stat-icon-wrap.icon-tile-purple { background: rgba(139, 92, 246, 0.18); color: #a78bfa; border: 1px solid rgba(139, 92, 246, 0.35); }
        body.dark-theme .icon-tile-warning, body.dark-theme .stat-icon-wrap.icon-tile-warning { background: rgba(245, 158, 11, 0.18); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.35); }
        body.dark-theme .icon-tile-danger, body.dark-theme .stat-icon-wrap.icon-tile-danger { background: rgba(239, 68, 68, 0.18); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.35); }
        body.dark-theme .icon-tile-dark, body.dark-theme .stat-icon-wrap.icon-tile-dark { background: rgba(255, 255, 255, 0.08); color: #F8FAFC; border: 1px solid rgba(255, 255, 255, 0.15); }

        body.light-theme .icon-tile-teal, body.light-theme .stat-icon-wrap.icon-tile-teal { background: rgba(0, 191, 166, 0.12); color: #008f7a; border: 1px solid rgba(0, 191, 166, 0.3); }
        body.light-theme .icon-tile-blue, body.light-theme .stat-icon-wrap.icon-tile-blue { background: rgba(59, 130, 246, 0.12); color: #2563eb; border: 1px solid rgba(59, 130, 246, 0.3); }
        body.light-theme .icon-tile-purple, body.light-theme .stat-icon-wrap.icon-tile-purple { background: rgba(139, 92, 246, 0.12); color: #7c3aed; border: 1px solid rgba(139, 92, 246, 0.3); }
        body.light-theme .icon-tile-warning, body.light-theme .stat-icon-wrap.icon-tile-warning { background: rgba(245, 158, 11, 0.12); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.3); }
        body.light-theme .icon-tile-danger, body.light-theme .stat-icon-wrap.icon-tile-danger { background: rgba(239, 68, 68, 0.12); color: #dc2626; border: 1px solid rgba(239, 68, 68, 0.3); }
        body.light-theme .icon-tile-dark, body.light-theme .stat-icon-wrap.icon-tile-dark { background: #F1F5F9; color: #0F172A; border: 1px solid #CBD5E1; }

        /* ── BADGES & STATUS PILLS ── */
        .status-badge-glow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 100px;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        /* ── ENTERPRISE KPI / STAT CARDS ── */
        .kpi-card {
            background: var(--smt-card-bg) !important;
            border: 1px solid var(--smt-card-border) !important;
            border-radius: var(--smt-radius) !important;
            padding: 1.35rem 1.4rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            min-height: 136px;
            position: relative;
            overflow: hidden;
            transition: transform 0.22s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.22s cubic-bezier(0.4, 0, 0.2, 1), border-color 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: transparent;
            transition: background 0.22s ease;
        }

        .kpi-card.kpi-amber::before { background: #f59e0b; }
        .kpi-card.kpi-red::before { background: #ef4444; }
        .kpi-card.kpi-blue::before { background: #3b82f6; }
        .kpi-card.kpi-teal::before { background: #00BFA6; }
        .kpi-card.kpi-purple::before { background: #8b5cf6; }

        .kpi-card:hover {
            transform: translateY(-3px);
        }
        body.dark-theme .kpi-card:hover {
            box-shadow: 0 12px 30px -4px rgba(0, 0, 0, 0.5), 0 0 0 1px var(--smt-card-border-hover);
        }
        body.light-theme .kpi-card:hover {
            box-shadow: 0 10px 25px -3px rgba(15, 23, 42, 0.08);
        }

        .kpi-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 0.65rem;
        }

        .kpi-title {
            font-size: 0.88rem;
            font-weight: 600;
            line-height: 1.35;
            letter-spacing: -0.01em;
            margin-bottom: 0;
        }
        body.dark-theme .kpi-title { color: #94A3B8; }
        body.light-theme .kpi-title { color: #64748B; }

        .kpi-icon-wrap {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }
        .kpi-card:hover .kpi-icon-wrap {
            transform: scale(1.08);
        }

        .kpi-value {
            font-size: clamp(2rem, 3.2vw, 2.45rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.03em;
            margin-bottom: 0.35rem;
        }

        .kpi-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: auto;
            padding-top: 0.35rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }
        body.light-theme .kpi-footer {
            border-top-color: #F1F5F9;
        }

        .kpi-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            padding: 2px 8px;
            border-radius: 6px;
        }
        .badge-verified   { background: rgba(0, 191, 166, 0.15); color: #00BFA6; border: 1px solid rgba(0, 191, 166, 0.35); }
        .badge-pending    { background: rgba(245, 158, 11, 0.15); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.35); }
        .badge-review     { background: rgba(59, 130, 246, 0.15); color: #60A5FA; border: 1px solid rgba(59, 130, 246, 0.35); }
        .badge-suspended  { background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.35); }
        .badge-rejected   { background: #EF4444; color: #FFFFFF; }
        .badge-expired    { background: #475569; color: #FFFFFF; }

        /* ── LIGHT THEME BADGE OVERRIDES ── */
        body.light-theme .badge-verified   { background: rgba(0, 191, 166, 0.1); color: #047857; border: 1px solid rgba(0, 191, 166, 0.3); }
        body.light-theme .badge-pending    { background: rgba(217, 119, 6, 0.1); color: #b45309; border: 1px solid rgba(217, 119, 6, 0.3); }
        body.light-theme .badge-review     { background: rgba(37, 99, 235, 0.1); color: #1d4ed8; border: 1px solid rgba(37, 99, 235, 0.3); }
        body.light-theme .badge-suspended  { background: rgba(220, 38, 38, 0.1); color: #b91c1c; border: 1px solid rgba(220, 38, 38, 0.3); }
        body.light-theme .badge-rejected   { background: #DC2626; color: #FFFFFF; border: none; }
        body.light-theme .badge-expired    { background: #64748B; color: #FFFFFF; border: none; }

        /* ── STAT CARD HOVER ── */
        a:hover .stat-card-custom, a:hover .metric-card {
            transform: translateY(-4px);
            border-color: rgba(0, 191, 166, 0.4) !important;
        }
        body.dark-theme a:hover .stat-card-custom, body.dark-theme a:hover .metric-card {
            box-shadow: 0 12px 32px -6px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(0, 191, 166, 0.2) !important;
        }
        body.light-theme a:hover .stat-card-custom, body.light-theme a:hover .metric-card {
            box-shadow: 0 12px 30px -6px rgba(15, 23, 42, 0.12) !important;
        }

        /* ── SIDEBAR BACKDROP ── */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(6px);
            z-index: 1039;
        }
        .sidebar-backdrop.show { display: block; }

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
        .btn-soft-teal {
            background: rgba(0, 191, 166, 0.12) !important;
            color: #00BFA6 !important;
            border: 1px solid rgba(0, 191, 166, 0.25) !important;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-soft-teal:hover {
            background: rgba(0, 191, 166, 0.22) !important;
            color: #00BFA6 !important;
        }
        .text-teal { color: #00BFA6 !important; }
        .text-teal-custom { color: #00BFA6 !important; }
        .bg-teal-subtle { background-color: rgba(0, 191, 166, 0.12) !important; }
        .border-teal { border-color: rgba(0, 191, 166, 0.35) !important; }

        .btn-gradient-primary {
            background: linear-gradient(135deg, #00BFA6 0%, #009985 100%);
            color: #050E1E !important;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            padding: 9px 18px;
            box-shadow: 0 4px 14px rgba(0, 191, 166, 0.3);
            transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-gradient-primary:hover {
            color: #050E1E !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(0, 191, 166, 0.45);
        }

        /* ── ADAPTIVE CARDS, HEADERS & FOOTERS ── */
        .card-header {
            background-color: transparent !important;
            border-bottom: 1px solid var(--smt-card-border) !important;
        }
        .card-footer {
            background-color: transparent !important;
            border-top: 1px solid var(--smt-card-border) !important;
        }
        body.dark-theme .bg-white {
            background-color: var(--smt-card-bg) !important;
            color: var(--smt-text-dark) !important;
        }
        body.dark-theme .table-light {
            background-color: #081526 !important;
            color: #94A3B8 !important;
            border-color: rgba(255, 255, 255, 0.06) !important;
        }
        body.dark-theme .table-light th {
            background-color: #081526 !important;
            color: #94A3B8 !important;
        }
        body.dark-theme .input-group-text {
            background-color: #061120 !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
            color: #94A3B8 !important;
        }
        body.light-theme .input-group-text {
            background-color: #F8FAFC !important;
            border-color: #CBD5E1 !important;
            color: #64748B !important;
        }

        /* ── MODALS THEME ── */
        body.dark-theme .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        body.light-theme .btn-close {
            filter: none;
        }

        /* ── SOFT BADGES ── */
        .badge-soft-teal { background: rgba(0, 191, 166, 0.15); color: #00BFA6; border: 1px solid rgba(0, 191, 166, 0.3); }
        .badge-soft-blue { background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); }
        .badge-soft-warning { background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); }
        .badge-soft-danger { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }
        .badge-soft-purple { background: rgba(139, 92, 246, 0.15); color: #c084fc; border: 1px solid rgba(139, 92, 246, 0.3); }

        body.light-theme .badge-soft-teal { background: rgba(0, 191, 166, 0.12); color: #008f7a; border: 1px solid rgba(0, 191, 166, 0.3); }
        body.light-theme .badge-soft-blue { background: rgba(59, 130, 246, 0.12); color: #2563eb; border: 1px solid rgba(59, 130, 246, 0.3); }
        body.light-theme .badge-soft-warning { background: rgba(245, 158, 11, 0.12); color: #b45309; border: 1px solid rgba(245, 158, 11, 0.3); }
        body.light-theme .badge-soft-danger { background: rgba(239, 68, 68, 0.12); color: #dc2626; border: 1px solid rgba(239, 68, 68, 0.3); }
        body.light-theme .badge-soft-purple { background: rgba(139, 92, 246, 0.12); color: #7c3aed; border: 1px solid rgba(139, 92, 246, 0.3); }

        /* ── NAV PILLS & TABS STYLING ── */
        .nav-pills .nav-link {
            color: #94A3B8;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--smt-card-border);
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }
        .nav-pills .nav-link:hover {
            color: var(--smt-text-dark);
            background: rgba(0, 191, 166, 0.08);
            border-color: rgba(0, 191, 166, 0.25);
        }
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, #00BFA6 0%, #009985 100%) !important;
            color: #050E1E !important;
            font-weight: 700;
            border-color: #00BFA6 !important;
            box-shadow: 0 4px 14px rgba(0, 191, 166, 0.32);
        }

        body.light-theme .nav-pills .nav-link {
            color: #64748B;
            background: #FFFFFF;
            border-color: #E2E8F0;
        }
        body.light-theme .nav-pills .nav-link:hover {
            color: #0F172A;
            background: #F8FAFC;
        }
        body.light-theme .nav-pills .nav-link.active {
            color: #FFFFFF !important;
        }

        /* ── PAGINATION CONTROLS ── */
        .pagination {
            margin-bottom: 0;
            gap: 4px;
            flex-wrap: wrap;
        }
        .page-link {
            border-radius: 8px !important;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 6px 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            transition: all 0.2s ease;
        }
        body.dark-theme .page-link {
            background-color: #081526;
            border-color: rgba(255, 255, 255, 0.08);
            color: #94A3B8;
        }
        body.dark-theme .page-link:hover {
            background-color: rgba(0, 191, 166, 0.15);
            border-color: rgba(0, 191, 166, 0.3);
            color: #00BFA6;
        }
        body.dark-theme .page-item.active .page-link {
            background: linear-gradient(135deg, #00BFA6 0%, #009985 100%);
            border-color: #00BFA6;
            color: #050E1E;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 191, 166, 0.35);
        }
        body.dark-theme .page-item.disabled .page-link {
            background-color: rgba(255, 255, 255, 0.02);
            border-color: rgba(255, 255, 255, 0.04);
            color: #475569;
        }

        body.light-theme .page-link {
            background-color: #FFFFFF;
            border-color: #E2E8F0;
            color: #64748B;
        }
        body.light-theme .page-link:hover {
            background-color: #F8FAFC;
            border-color: #00BFA6;
            color: #008f7a;
        }
        body.light-theme .page-item.active .page-link {
            background: linear-gradient(135deg, #00BFA6 0%, #009985 100%);
            border-color: #00BFA6;
            color: #FFFFFF;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 191, 166, 0.25);
        }
        body.light-theme .page-item.disabled .page-link {
            background-color: #F8FAFC;
            border-color: #E2E8F0;
            color: #94A3B8;
        }

        /* Responsive Mobile & Tablet */
        @media (max-width: 991.98px) {
            .sidebar { margin-left: calc(-1 * var(--smt-sidebar-width)); }
            .sidebar.show { margin-left: 0; }
            .main-wrapper { margin-left: 0; }
            .top-navbar { height: 60px; padding: 0 1rem; }
            .content-body { padding: 0.65rem 0.85rem 1rem; }
        }
        @media (max-width: 575.98px) {
            .top-navbar { height: 58px; }
            .content-body { padding: 0.5rem 0.65rem 0.85rem; }
        }
    </style>
    @stack('styles')
</head>
<body class="dark-theme">

    <!-- SIDEBAR COMPONENT -->
    @include('layouts.sidebar')

    <!-- MAIN CONTENT WRAPPER -->
    <div class="main-wrapper">
        <!-- TOP NAVBAR COMPONENT -->
        @include('layouts.navbar')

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

            @yield('content')
        </main>

        <!-- FOOTER COMPONENT -->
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

            // Ctrl + K Global Search Shortcut Focus
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    const searchInput = document.getElementById('globalNavSearchInput');
                    if (searchInput) {
                        searchInput.focus();
                        searchInput.select();
                    }
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
