@extends('layouts.admin')

@section('title', 'Regulatory Audit Trail | SmartMedTrack')
@section('page-title', 'Regulatory Audit Trail')
@section('page-subtitle', 'Immutable cryptographic log of all administrative, supply chain, and verification events')

@section('content')

    <style>
        .audit-page {
            --audit-bg: var(--smt-soft-bg, #f4f7fb);
            --audit-card: var(--smt-card-bg, #ffffff);
            --audit-border: var(--smt-border-color, #e4eaf2);
            --audit-text: var(--smt-text-dark, #172b4d);
            --audit-muted: var(--smt-text-muted, #718096);
            --audit-teal: var(--smt-primary-teal, #0d9488);
            --audit-teal-dark: #0b7a70;
            --audit-navy: var(--smt-primary-navy, #10213d);
            --audit-danger: #c53737;
            --audit-warning: #986400;
            --audit-blue: #2563eb;
            --audit-purple: #7c3aed;
            color: var(--audit-text);
        }

        /* SCROLLBARS */
        .audit-page ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .audit-page ::-webkit-scrollbar-track {
            background: var(--audit-bg);
            border-radius: 10px;
        }

        .audit-page ::-webkit-scrollbar-thumb {
            background: var(--audit-teal);
            border-radius: 10px;
        }

        .audit-page ::-webkit-scrollbar-thumb:hover {
            background: var(--audit-teal-dark);
        }

        .audit-page {
            scrollbar-width: thin;
            scrollbar-color: var(--audit-teal) var(--audit-bg);
        }

        /* MASTER CARD */
        .audit-shell {
            background: var(--audit-card);
            border: 1px solid var(--audit-border);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(16, 33, 61, 0.04);
        }

        /* HEADER */
        .audit-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--audit-border);
            background:
                radial-gradient(circle at 90% 0%, rgba(13, 148, 136, .08), transparent 30%),
                var(--audit-card);
        }

        .audit-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .audit-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .audit-icon {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: var(--audit-teal);
            background: rgba(13, 148, 136, 0.1);
            border: 1px solid rgba(13, 148, 136, 0.2);
            font-size: 20px;
        }

        .audit-heading {
            min-width: 0;
        }

        .audit-heading h5 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: -.01em;
            color: var(--audit-text);
        }

        .audit-heading p {
            margin: 4px 0 0;
            font-size: 12.5px;
            color: var(--audit-muted);
        }

        .event-count {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-left: 8px;
            padding: 4px 10px;
            border-radius: 30px;
            background: rgba(13, 148, 136, 0.1);
            border: 1px solid rgba(13, 148, 136, 0.2);
            color: var(--audit-teal);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* CONTROLS */
        .audit-controls {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 16px;
        }

        .audit-search {
            display: flex;
            align-items: center;
            height: 40px;
            min-width: 250px;
            border: 1px solid var(--audit-border);
            background: var(--audit-bg);
            border-radius: 8px;
            overflow: hidden;
            transition: all .15s ease;
        }

        .audit-search:focus-within {
            background: var(--audit-card);
            border-color: var(--audit-teal);
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.12);
        }

        .audit-search i {
            padding-left: 12px;
            color: var(--audit-muted);
            font-size: 13px;
        }

        .audit-search input {
            width: 100%;
            height: 100%;
            border: 0;
            outline: 0;
            padding: 0 10px;
            background: transparent;
            color: var(--audit-text);
            font-size: 13px;
        }

        .audit-search button,
        .audit-search a {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 12px;
            border: 0;
            border-left: 1px solid var(--audit-border);
            background: var(--audit-card);
            color: var(--audit-text);
            text-decoration: none;
            font-size: 12px;
            transition: all 0.15s ease;
        }

        .audit-search button {
            background: var(--audit-teal);
            color: #ffffff;
            font-weight: 700;
        }

        .audit-search button:hover {
            background: var(--audit-teal-dark);
        }

        .category-filter {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 4px;
            border: 1px solid var(--audit-border);
            border-radius: 8px;
            background: var(--audit-bg);
            overflow-x: auto;
            max-width: 100%;
        }

        .category-filter a {
            padding: 6px 12px;
            border-radius: 6px;
            color: var(--audit-muted);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: all .15s ease;
        }

        .category-filter a:hover {
            color: var(--audit-teal);
            background: var(--audit-card);
        }

        .category-filter a.active {
            color: #ffffff;
            background: var(--audit-teal);
            box-shadow: 0 2px 6px rgba(13, 148, 136, 0.2);
        }

        .export-btn {
            height: 38px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0 14px;
            border-radius: 8px;
            border: 1px solid var(--audit-border);
            background: var(--audit-card);
            color: var(--audit-text);
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            transition: all .15s ease;
        }

        .export-btn:hover {
            color: var(--audit-teal);
            border-color: var(--audit-teal);
            background: var(--audit-bg);
        }

        /* STATUS STRIP */
        .audit-status {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            background: var(--audit-bg);
            border-bottom: 1px solid var(--audit-border);
            color: var(--audit-muted);
            font-size: 12px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #16834b;
            box-shadow: 0 0 0 4px rgba(22, 131, 75, .15);
        }

        .status-text strong {
            color: var(--audit-text);
        }

        .status-separator {
            color: var(--audit-muted);
            opacity: 0.5;
        }

        /* TABLE SCROLLER */
        .audit-table-scroll {
            width: 100%;
            overflow-x: auto;
            overflow-y: auto;
            max-height: calc(100vh - 380px);
            min-height: 360px;
        }

        .audit-table {
            width: 100%;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
            color: var(--audit-text);
        }

        .audit-table thead th {
            position: sticky;
            top: 0;
            z-index: 5;
            padding: 10px 10px;
            background: var(--audit-bg);
            border-bottom: 1px solid var(--audit-border);
            color: var(--audit-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .audit-table thead th:first-child {
            padding-left: 16px;
        }

        .audit-table thead th:last-child {
            padding-right: 16px;
            text-align: right;
        }

        .audit-table tbody tr {
            transition: background .15s ease;
        }

        .audit-table tbody tr:hover {
            background: var(--audit-bg);
        }

        .audit-table tbody td {
            padding: 10px 10px;
            border-bottom: 1px solid var(--audit-border);
            vertical-align: middle;
            color: var(--audit-text);
            font-size: 12px;
        }

        .audit-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .audit-table tbody td:first-child {
            padding-left: 16px;
        }

        .audit-table tbody td:last-child {
            padding-right: 16px;
            text-align: right;
        }

        /* TIME */
        .time-main {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--audit-text);
            font-size: 12px;
            font-weight: 700;
            font-family: monospace;
            white-space: nowrap;
        }

        .time-main i {
            color: var(--audit-teal);
        }

        .time-relative {
            margin: 3px 0 0 19px;
            color: var(--audit-muted);
            font-size: 11px;
            white-space: nowrap;
        }

        /* BADGES */
        .audit-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            font-family: monospace;
            white-space: nowrap;
        }

        .audit-danger {
            color: #c53737;
            background: #fef2f2;
            border: 1px solid rgba(197, 55, 55, 0.2);
        }

        .audit-success {
            color: #16834b;
            background: #ecfdf5;
            border: 1px solid rgba(22, 131, 75, 0.2);
        }

        .audit-warning {
            color: #986400;
            background: #fffbeb;
            border: 1px solid rgba(152, 100, 0, 0.2);
        }

        .audit-primary {
            color: #2563eb;
            background: #eff6ff;
            border: 1px solid rgba(37, 99, 235, 0.2);
        }

        .audit-neutral {
            color: #526174;
            background: #f4f6f8;
            border: 1px solid rgba(82, 97, 116, 0.15);
        }

        /* CATEGORY */
        .category-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .cat-organization {
            color: #2563eb;
            background: #eff6ff;
            border: 1px solid rgba(37, 99, 235, 0.2);
        }

        .cat-batch {
            color: #986400;
            background: #fffbeb;
            border: 1px solid rgba(152, 100, 0, 0.2);
        }

        .cat-security {
            color: #c53737;
            background: #fef2f2;
            border: 1px solid rgba(197, 55, 55, 0.2);
        }

        .cat-compliance {
            color: #7c3aed;
            background: #f5f3ff;
            border: 1px solid rgba(124, 58, 237, 0.2);
        }

        .cat-general {
            color: #0d9488;
            background: #e6f7f5;
            border: 1px solid rgba(13, 148, 136, 0.2);
        }

        /* USER */
        .initiator {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 145px;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            flex: 0 0 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            color: #ffffff;
            background: linear-gradient(135deg, #10213d, #0d9488);
            font-size: 11.5px;
            font-weight: 800;
        }

        .user-name {
            max-width: 130px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: var(--audit-text);
            font-size: 12px;
            font-weight: 700;
        }

        .user-role {
            margin-top: 2px;
            color: var(--audit-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        /* DETAILS */
        .event-details {
            max-width: 500px;
            color: var(--audit-text);
            font-size: 12.5px;
            line-height: 1.5;
        }

        /* IP */
        .ip-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 6px;
            background: var(--audit-bg);
            border: 1px solid var(--audit-border);
            color: var(--audit-muted);
            font-size: 11.5px;
            font-family: monospace;
            white-space: nowrap;
        }

        .ip-badge i {
            color: var(--audit-teal);
        }

        /* EMPTY */
        .empty-state {
            padding: 60px 20px !important;
            text-align: center;
        }

        .empty-icon {
            width: 54px;
            height: 54px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            color: var(--audit-teal);
            background: var(--audit-bg);
            border: 1px solid var(--audit-border);
            font-size: 24px;
        }

        .empty-state h6 {
            margin-bottom: 5px;
            color: var(--audit-text);
            font-weight: 700;
            font-size: 15px;
        }

        .empty-state p {
            margin: 0;
            color: var(--audit-muted);
            font-size: 13px;
        }

        /* FOOTER */
        .audit-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            padding: 16px 24px;
            background: var(--audit-bg);
            border-top: 1px solid var(--audit-border);
        }

        .range-info {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            color: var(--audit-muted);
            font-size: 12px;
        }

        .range-info strong {
            color: var(--audit-text);
        }

        .rows-badge {
            padding: 3px 8px;
            border-radius: 6px;
            background: var(--audit-card);
            border: 1px solid var(--audit-border);
            color: var(--audit-muted);
            font-size: 11px;
            font-weight: 600;
        }

        .pagination-wrap .pagination {
            margin: 0;
            gap: 4px;
        }

        .pagination-wrap .page-link {
            min-width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 8px;
            border: 1px solid var(--audit-border);
            border-radius: 8px !important;
            color: var(--audit-text);
            background: var(--audit-card);
            font-size: 12px;
            font-weight: 600;
            transition: all 0.15s ease;
        }

        .pagination-wrap .page-item.active .page-link {
            color: #ffffff;
            background: var(--audit-teal);
            border-color: var(--audit-teal);
        }

        .pagination-wrap .page-item.disabled .page-link {
            color: var(--audit-muted);
            background: var(--audit-bg);
            opacity: 0.6;
        }

        /* Dark Mode Theme Rules */
        body.dark-theme .audit-page,
        html[data-theme="dark"] .audit-page,
        body[data-theme="dark"] .audit-page,
        body.dark-mode .audit-page,
        body.dark .audit-page,
        [data-bs-theme="dark"] .audit-page {
            --audit-bg: var(--smt-soft-bg, #0a1220);
            --audit-card: var(--smt-card-bg, #10213d);
            --audit-border: var(--smt-border-color, rgba(255, 255, 255, 0.09));
            --audit-text: var(--smt-text-dark, #f8fafc);
            --audit-muted: var(--smt-text-muted, #94a3b8);
            --audit-teal: var(--smt-primary-teal, #0d9488);
            --audit-teal-dark: #2dd4bf;
            --audit-navy: #10213d;
        }

        body.dark-theme .audit-header {
            background: var(--audit-card);
        }

        body.dark-theme .audit-icon {
            background: rgba(13, 148, 136, 0.2);
            border-color: rgba(13, 148, 136, 0.35);
            color: #2dd4bf;
        }

        body.dark-theme .event-count {
            background: rgba(13, 148, 136, 0.2);
            border-color: rgba(13, 148, 136, 0.35);
            color: #2dd4bf;
        }

        body.dark-theme .audit-search button,
        body.dark-theme .audit-search a {
            background: rgba(255, 255, 255, 0.05);
            border-left-color: var(--audit-border);
            color: var(--audit-muted);
        }

        body.dark-theme .audit-search button {
            background: var(--audit-teal);
            color: #ffffff;
        }

        body.dark-theme .category-filter a:hover {
            background: rgba(255, 255, 255, 0.08);
            color: var(--audit-text);
        }

        body.dark-theme .category-filter a.active {
            background: var(--audit-teal);
            color: #ffffff;
        }

        body.dark-theme .export-btn {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--audit-border);
            color: var(--audit-text);
        }

        body.dark-theme .export-btn:hover {
            background: rgba(13, 148, 136, 0.2);
            color: #2dd4bf;
            border-color: #2dd4bf;
        }

        body.dark-theme .audit-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        body.dark-theme .audit-danger {
            color: #fca5a5;
            background: rgba(197, 55, 55, 0.2);
            border-color: rgba(197, 55, 55, 0.35);
        }

        body.dark-theme .audit-success {
            color: #86efac;
            background: rgba(22, 131, 75, 0.2);
            border-color: rgba(22, 131, 75, 0.35);
        }

        body.dark-theme .audit-warning {
            color: #fde68a;
            background: rgba(152, 100, 0, 0.25);
            border-color: rgba(152, 100, 0, 0.4);
        }

        body.dark-theme .audit-primary {
            color: #93c5fd;
            background: rgba(37, 99, 235, 0.2);
            border-color: rgba(37, 99, 235, 0.35);
        }

        body.dark-theme .audit-neutral {
            color: #94a3b8;
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.1);
        }

        body.dark-theme .cat-organization {
            color: #93c5fd;
            background: rgba(37, 99, 235, 0.2);
            border-color: rgba(37, 99, 235, 0.35);
        }

        body.dark-theme .cat-batch {
            color: #fde68a;
            background: rgba(152, 100, 0, 0.25);
            border-color: rgba(152, 100, 0, 0.4);
        }

        body.dark-theme .cat-security {
            color: #fca5a5;
            background: rgba(197, 55, 55, 0.2);
            border-color: rgba(197, 55, 55, 0.35);
        }

        body.dark-theme .cat-compliance {
            color: #d8b4fe;
            background: rgba(124, 58, 237, 0.2);
            border-color: rgba(124, 58, 237, 0.35);
        }

        body.dark-theme .cat-general {
            color: #2dd4bf;
            background: rgba(13, 148, 136, 0.2);
            border-color: rgba(13, 148, 136, 0.35);
        }

        body.dark-theme .ip-badge {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.08);
            color: var(--audit-muted);
        }

        body.dark-theme .rows-badge {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--audit-border);
            color: var(--audit-muted);
        }

        body.dark-theme .pagination-wrap .page-link {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--audit-border);
            color: var(--audit-muted);
        }

        body.dark-theme .pagination-wrap .page-item.active .page-link {
            background: var(--audit-teal);
            border-color: var(--audit-teal);
            color: #ffffff;
        }

        /* RESPONSIVE */
        @media(max-width:992px) {
            .audit-title-row {
                align-items: flex-start;
                flex-direction: column;
            }

            .audit-controls {
                justify-content: flex-start;
            }

            .audit-table-scroll {
                max-height: none;
            }
        }

        @media(max-width:768px) {
            .audit-header {
                padding: 16px;
            }

            .audit-status {
                padding: 9px 16px;
                overflow-x: auto;
                white-space: nowrap;
            }

            .audit-controls {
                display: grid;
                grid-template-columns: 1fr;
                width: 100%;
            }

            .audit-search {
                width: 100%;
                min-width: 0;
            }

            .category-filter {
                width: 100%;
            }

            .export-btn {
                justify-content: center;
            }

            .audit-footer {
                padding: 14px 16px;
            }

            .pagination-wrap {
                width: 100%;
                overflow-x: auto;
                padding-bottom: 2px;
            }
        }

        @media(max-width:480px) {
            .audit-brand {
                align-items: flex-start;
            }

            .audit-icon {
                width: 40px;
                height: 40px;
                flex-basis: 40px;
            }

            .audit-heading h5 {
                font-size: 14px;
            }

            .event-count {
                display: table;
                margin: 4px 0 0;
            }
        }
    </style>

    <div class="audit-page">

        <div class="audit-shell">

            {{-- HEADER --}}
            <div class="audit-header">

                <div class="audit-title-row">

                    <div class="audit-brand">
                        <div class="audit-icon">
                            <i class="bi bi-shield-lock-fill fs-5"></i>
                        </div>

                        <div class="audit-heading">
                            <h5>
                                Cryptographic Audit Trail

                                <span class="event-count">
                                    <i class="bi bi-check-circle-fill"></i>
                                    {{ number_format($logs->total()) }} Events
                                </span>
                            </h5>

                            <p>
                                Immutable event ledger • SHA-256 verifiable history • Administrative & supply-chain
                                surveillance
                            </p>
                        </div>
                    </div>

                </div>

                {{-- CONTROLS --}}
                <div class="audit-controls">

                    <form action="{{ route('admin.audit-logs') }}" method="GET" class="audit-search">

                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif

                        <i class="bi bi-search"></i>

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search audit events...">

                        @if(request('search'))
                            <a href="{{ route('admin.audit-logs', request('category') ? ['category' => request('category')] : []) }}"
                                title="Clear search">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif

                        <button type="submit">
                            Filter
                        </button>

                    </form>

                    {{-- CATEGORY FILTER --}}
                    <div class="category-filter">

                        <a href="{{ route('admin.audit-logs', request('search') ? ['search' => request('search')] : []) }}"
                            class="{{ !request('category') ? 'active' : '' }}">
                            All
                        </a>

                        <a href="{{ route('admin.audit-logs', array_merge(['category' => 'organization'], request('search') ? ['search' => request('search')] : [])) }}"
                            class="{{ request('category') === 'organization' ? 'active' : '' }}">
                            Organizations
                        </a>

                        <a href="{{ route('admin.audit-logs', array_merge(['category' => 'batch'], request('search') ? ['search' => request('search')] : [])) }}"
                            class="{{ request('category') === 'batch' ? 'active' : '' }}">
                            Batches
                        </a>

                        <a href="{{ route('admin.audit-logs', array_merge(['category' => 'security'], request('search') ? ['search' => request('search')] : [])) }}"
                            class="{{ request('category') === 'security' ? 'active' : '' }}">
                            Security
                        </a>

                        <a href="{{ route('admin.audit-logs', array_merge(['category' => 'compliance'], request('search') ? ['search' => request('search')] : [])) }}"
                            class="{{ request('category') === 'compliance' ? 'active' : '' }}">
                            Compliance
                        </a>

                    </div>

                    <a href="{{ route('admin.reports.export', ['type' => 'audit_logs']) }}" class="export-btn"
                        title="Export complete audit log">
                        <i class="bi bi-download"></i>
                        Export
                    </a>

                </div>

            </div>

            {{-- STATUS --}}
            <div class="audit-status">
                <span class="status-dot"></span>
                <span class="status-text">
                    <strong>Ledger Online</strong>
                    <span class="status-separator">•</span>
                    Cryptographic event monitoring active
                </span>
                <span class="status-separator">•</span>
                <span>10 records / page</span>
            </div>

            {{-- TABLE SCROLLER --}}
            <div class="audit-table-scroll">

                <table class="audit-table">

                    <thead>
                        <tr>
                            <th style="width:170px;">Timestamp UTC</th>
                            <th style="width:220px;">Action Identifier</th>
                            <th style="width:145px;">Category</th>
                            <th style="width:190px;">Initiator</th>
                            <th>Event Details</th>
                            <th style="width:145px;">Origin IP</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($logs as $log)

                            @php
                                $action = strtoupper($log->action ?? '');

                                if (
                                    str_contains($action, 'RECALL') ||
                                    str_contains($action, 'REJECT') ||
                                    str_contains($action, 'SUSPEND') ||
                                    str_contains($action, 'DELETE')
                                ) {
                                    $actionClass = 'audit-danger';
                                    $actionIcon = 'bi-exclamation-triangle-fill';
                                } elseif (
                                    str_contains($action, 'APPROVED') ||
                                    str_contains($action, 'VERIFIED') ||
                                    str_contains($action, 'RESOLVED') ||
                                    str_contains($action, 'LIFTED')
                                ) {
                                    $actionClass = 'audit-success';
                                    $actionIcon = 'bi-check-circle-fill';
                                } elseif (
                                    str_contains($action, 'SECURITY') ||
                                    str_contains($action, 'AUTH') ||
                                    str_contains($action, 'ALERT') ||
                                    str_contains($action, 'WARN')
                                ) {
                                    $actionClass = 'audit-warning';
                                    $actionIcon = 'bi-shield-exclamation';
                                } elseif (
                                    str_contains($action, 'CREATE') ||
                                    str_contains($action, 'UPDATE') ||
                                    str_contains($action, 'REVIEW')
                                ) {
                                    $actionClass = 'audit-primary';
                                    $actionIcon = 'bi-pencil-square';
                                } else {
                                    $actionClass = 'audit-neutral';
                                    $actionIcon = 'bi-activity';
                                }

                                $category = strtolower($log->category ?? 'general');

                                $categoryClass = match ($category) {
                                    'organization' => 'cat-organization',
                                    'batch' => 'cat-batch',
                                    'security' => 'cat-security',
                                    'compliance' => 'cat-compliance',
                                    default => 'cat-general'
                                };

                                $categoryIcon = match ($category) {
                                    'organization' => 'bi-building',
                                    'batch' => 'bi-boxes',
                                    'security' => 'bi-shield-lock-fill',
                                    'compliance' => 'bi-patch-check-fill',
                                    default => 'bi-tag-fill'
                                };

                                $userName = $log->user->name ?? 'System Daemon';
                                $userRole = $log->user->role ?? 'AUTOMATED';
                            @endphp

                            <tr>

                                {{-- TIMESTAMP --}}
                                <td>

                                    <div class="time-main">
                                        <i class="bi bi-clock"></i>
                                        {{ $log->created_at->format('Y-m-d H:i:s') }}
                                    </div>

                                    <div class="time-relative">
                                        {{ $log->created_at->diffForHumans() }}
                                    </div>

                                </td>

                                {{-- ACTION --}}
                                <td>

                                    <span class="audit-badge {{ $actionClass }}">
                                        <i class="bi {{ $actionIcon }}"></i>
                                        {{ $log->action }}
                                    </span>

                                </td>

                                {{-- CATEGORY --}}
                                <td>

                                    <span class="category-badge {{ $categoryClass }}">
                                        <i class="bi {{ $categoryIcon }}"></i>
                                        {{ ucfirst($category) }}
                                    </span>

                                </td>

                                {{-- INITIATOR --}}
                                <td>

                                    <div class="initiator">

                                        <div class="user-avatar">
                                            {{ strtoupper(substr($userName, 0, 1)) }}
                                        </div>

                                        <div>
                                            <div class="user-name">
                                                {{ $userName }}
                                            </div>

                                            <div class="user-role">
                                                {{ $userRole }}
                                            </div>
                                        </div>

                                    </div>

                                </td>

                                {{-- DETAILS --}}
                                <td>

                                    <div class="event-details">
                                        {{ $log->formatted_details }}
                                    </div>

                                </td>

                                {{-- IP --}}
                                <td>

                                    <span class="ip-badge">
                                        <i class="bi bi-hdd-network"></i>
                                        {{ $log->ip_address ?? '127.0.0.1' }}
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty-state">

                                    <div class="empty-icon">
                                        <i class="bi bi-journal-x"></i>
                                    </div>

                                    <h6>No Audit Records Found</h6>

                                    <p>
                                        No cryptographic audit events matched your current filter criteria.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if($logs->hasPages() || $logs->total() > 0)

                <div class="audit-footer">

                    <div class="range-info">

                        <span>
                            Showing
                            <strong>{{ $logs->firstItem() ?? 0 }}</strong>
                            –
                            <strong>{{ $logs->lastItem() ?? 0 }}</strong>
                            of
                            <strong>{{ number_format($logs->total()) }}</strong>
                            events
                        </span>

                        <span class="rows-badge">
                            10 rows / page
                        </span>

                        @if($logs->lastPage() > 1)
                            <span>
                                Page
                                <strong>{{ $logs->currentPage() }}</strong>
                                /
                                <strong>{{ $logs->lastPage() }}</strong>
                            </span>
                        @endif

                    </div>

                    <div class="pagination-wrap">
                        {{ $logs->withQueryString()->links() }}
                    </div>

                </div>

            @endif

        </div>

    </div>

@endsection