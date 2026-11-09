@extends('layouts.admin')

@section('title', 'Authority Command Center | SmartMedTrack')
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

        .hero {
            position: relative;
            overflow: hidden;
            padding: 28px 32px;
            border-radius: 16px;
            margin-bottom: 24px;
            color: #ffffff;
            background: radial-gradient(circle at 90% 10%, rgba(13, 148, 136, 0.22), transparent 35%), linear-gradient(135deg, #091322 0%, #10213d 60%, #0d3b44 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 30px rgba(16, 33, 61, 0.15);
        }

        .hero h1 {
            font-size: clamp(22px, 2.5vw, 30px);
            font-weight: 800;
            letter-spacing: -0.02em;
            margin: 12px 0 8px;
            color: #ffffff;
        }

        .hero p {
            max-width: 720px;
            color: rgba(255, 255, 255, 0.78);
            font-size: 13.5px;
            line-height: 1.55;
            margin: 0;
        }

        .eyebrow,
        .hero-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .eyebrow {
            background: rgba(13, 148, 136, 0.18);
            border: 1px solid rgba(13, 148, 136, 0.35);
            color: #2dd4bf;
        }

        .hero-status {
            margin-top: 18px;
            margin-right: 8px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.85);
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
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .hero-btn:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .section {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0 14px;
        }

        .section h6 {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .section span {
            height: 1px;
            flex: 1;
            background: var(--border);
        }

        .kpis {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }

        .kpi {
            padding: 18px 20px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--card-bg);
            box-shadow: 0 4px 16px rgba(16, 33, 61, 0.04);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .kpi:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(16, 33, 61, 0.08);
        }

        .kpi-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .kpi label {
            display: block;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .kpi h3 {
            margin: 0;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text);
        }

        .icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 19px;
            flex-shrink: 0;
        }

        .kpi-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--border);
            margin-top: 14px;
            padding-top: 10px;
        }

        .kpi-foot small {
            color: var(--muted);
            font-size: 11.5px;
            font-weight: 500;
        }

        .kpi-foot a {
            width: 26px;
            height: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background: var(--bg);
            color: var(--teal);
            font-size: 12px;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .kpi-foot a:hover {
            background: var(--teal);
            color: #ffffff;
        }

        .risks {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .risk {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--card-bg);
            box-shadow: 0 2px 10px rgba(16, 33, 61, 0.03);
        }

        .risk .icon {
            width: 38px;
            height: 38px;
            font-size: 16px;
        }

        .risk strong {
            display: block;
            font-size: 16px;
            font-weight: 800;
            color: var(--text);
        }

        .risk small {
            display: block;
            color: var(--muted);
            font-size: 11.5px;
            margin-top: 2px;
        }

        .panel {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--card-bg);
            box-shadow: 0 4px 16px rgba(16, 33, 61, 0.04);
        }

        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .panel-title .icon {
            width: 38px;
            height: 38px;
        }

        .panel-title h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
        }

        .panel-title small {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-top: 3px;
        }

        .panel-btn {
            color: var(--text);
            background: var(--bg);
            border: 1px solid var(--border);
        }

        .panel-btn:hover {
            color: var(--teal);
            border-color: var(--teal);
        }

        .table-wrap {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            margin: 0;
            color: var(--text);
            --bs-table-bg: transparent;
            --bs-table-color: var(--text);
        }

        .table th {
            padding: 10px 12px;
            background: var(--bg);
            color: var(--muted);
            border-bottom: 1px solid var(--border);
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            white-space: nowrap;
        }

        .table td {
            padding: 11px 12px;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
            vertical-align: middle;
            color: var(--text);
        }

        .table tr:last-child td {
            border-bottom: 0;
        }

        .table tbody tr:hover {
            background: var(--bg);
        }

        .entity {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: linear-gradient(135deg, #10213d, #0d9488);
            color: #ffffff;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
        }

        .entity strong {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
        }

        .entity small {
            color: var(--muted);
            font-size: 11.5px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge.blue {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid rgba(37, 99, 235, 0.2);
        }

        .badge.teal {
            background: #e6f7f5;
            color: #0d9488;
            border: 1px solid rgba(13, 148, 136, 0.2);
        }

        .badge.purple {
            background: #f5f3ff;
            color: #7c3aed;
            border: 1px solid rgba(124, 58, 237, 0.2);
        }

        .badge.warning {
            background: #fffbeb;
            color: #986400;
            border: 1px solid rgba(152, 100, 0, 0.2);
        }

        .badge.danger {
            background: #fef2f2;
            color: #c53737;
            border: 1px solid rgba(197, 55, 55, 0.2);
        }

        .badge.success {
            background: #ecfdf5;
            color: #16834b;
            border: 1px solid rgba(22, 131, 75, 0.2);
        }

        .code {
            padding: 3px 7px;
            border-radius: 5px;
            background: var(--bg);
            border: 1px solid var(--border);
            font-size: 11.5px;
            font-family: monospace;
            color: var(--teal);
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 6px;
        }

        .action {
            border: 0;
            border-radius: 7px;
            padding: 6px 11px;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .approve {
            background: #16834b;
            color: #ffffff;
        }

        .approve:hover {
            background: #126639;
        }

        .reject {
            background: var(--card-bg);
            color: #c53737;
            border: 1px solid rgba(197, 55, 55, 0.3);
        }

        .reject:hover {
            background: #c53737;
            color: #ffffff;
        }

        .feed-item,
        .audit-item {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 15px 20px;
            border-bottom: 1px solid var(--border);
        }

        .feed-item:last-child,
        .audit-item:last-child {
            border-bottom: 0;
        }

        .feed-main {
            display: flex;
            gap: 12px;
            min-width: 0;
        }

        .feed-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 38px;
            border-radius: 10px;
            font-size: 16px;
        }

        .feed-icon.danger {
            background: #fef2f2;
            color: #c53737;
        }

        .feed-icon.teal {
            background: #e6f7f5;
            color: #0d9488;
        }

        .feed-title,
        .audit-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
        }

        .feed-meta,
        .audit-details {
            color: var(--muted);
            font-size: 11.5px;
            line-height: 1.5;
            margin-top: 3px;
        }

        .feed-alert {
            color: #c53737;
            font-size: 11.5px;
            font-weight: 600;
            margin-top: 4px;
        }

        .feed-side,
        .audit-side {
            text-align: right;
            flex: 0 0 auto;
        }

        .audit-item {
            align-items: flex-start;
        }

        .audit-title i {
            color: var(--teal);
        }

        .audit-side small {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
        }

        .empty {
            text-align: center;
            padding: 36px 20px;
            color: var(--muted);
            font-size: 12.5px;
        }

        .empty i {
            display: block;
            font-size: 26px;
            margin-bottom: 8px;
            color: var(--green);
        }

        .modal-content {
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            background: var(--card-bg);
            color: var(--text);
        }

        .modal-header {
            border: 0;
            background: linear-gradient(135deg, #991b1b, #c53737);
            color: #ffffff;
            padding: 16px 20px;
        }

        .modal-title {
            font-weight: 700;
            font-size: 15px;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            border-top: 1px solid var(--border);
            padding: 14px 20px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 5px;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            font-size: 13px;
            background-color: var(--card-bg);
            border: 1px solid var(--border);
            color: var(--text);
            box-shadow: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
            background-color: var(--card-bg);
            color: var(--text);
        }

        /* Dark Mode Theme Support */
        body.dark-theme .authority-dashboard,
        html[data-theme="dark"] .authority-dashboard,
        body[data-theme="dark"] .authority-dashboard,
        body.dark-mode .authority-dashboard,
        body.dark .authority-dashboard,
        [data-bs-theme="dark"] .authority-dashboard {
            --text: var(--smt-text-dark, #f8fafc);
            --muted: var(--smt-text-muted, #94a3b8);
            --border: var(--smt-border-color, rgba(255, 255, 255, 0.09));
            --bg: var(--smt-soft-bg, #0a1220);
            --card-bg: var(--smt-card-bg, #10213d);
        }

        body.dark-theme .icon[style*="background:#f5f8fc"] {
            background: rgba(255, 255, 255, 0.06) !important;
        }

        body.dark-theme .badge.blue {
            background: rgba(37, 99, 235, 0.2);
            color: #93c5fd;
            border-color: rgba(37, 99, 235, 0.35);
        }

        body.dark-theme .badge.teal {
            background: rgba(13, 148, 136, 0.2);
            color: #5eead4;
            border-color: rgba(13, 148, 136, 0.35);
        }

        body.dark-theme .badge.purple {
            background: rgba(124, 58, 237, 0.2);
            color: #d8b4fe;
            border-color: rgba(124, 58, 237, 0.35);
        }

        body.dark-theme .badge.warning {
            background: rgba(152, 100, 0, 0.25);
            color: #fde68a;
            border-color: rgba(152, 100, 0, 0.4);
        }

        body.dark-theme .badge.danger {
            background: rgba(197, 55, 55, 0.2);
            color: #fca5a5;
            border-color: rgba(197, 55, 55, 0.35);
        }

        body.dark-theme .badge.success {
            background: rgba(22, 131, 75, 0.2);
            color: #86efac;
            border-color: rgba(22, 131, 75, 0.35);
        }

        body.dark-theme .feed-icon.danger {
            background: rgba(197, 55, 55, 0.2);
            color: #f87171;
        }

        body.dark-theme .feed-icon.teal {
            background: rgba(13, 148, 136, 0.2);
            color: #2dd4bf;
        }

        body.dark-theme .code {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
            color: #2dd4bf;
        }

        body.dark-theme .reject {
            background: rgba(197, 55, 55, 0.15);
            color: #fca5a5;
            border-color: rgba(197, 55, 55, 0.35);
        }

        body.dark-theme .reject:hover {
            background: #c53737;
            color: #ffffff;
        }

        @media(max-width:1199px) {
            .kpis {
                grid-template-columns: repeat(3, 1fr);
            }

            .risks {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:991px) {
            .kpis {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero-actions {
                justify-content: flex-start;
                margin-top: 18px;
            }
        }

        @media(max-width:600px) {
            .hero {
                padding: 20px;
                border-radius: 14px;
            }

            .hero h1 {
                font-size: 22px;
            }

            .hero p {
                font-size: 12px;
            }

            .hero-status {
                width: 100%;
                margin-top: 8px;
            }

            .hero-actions {
                display: grid;
                grid-template-columns: 1fr;
            }

            .kpis {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .risks {
                grid-template-columns: 1fr;
            }

            .feed-item {
                flex-direction: column;
            }

            .feed-side {
                text-align: left;
                padding-left: 50px;
            }

            .audit-item {
                flex-direction: column;
            }

            .audit-side {
                text-align: left;
            }
        }
    </style>
@endpush

@section('content')
    <div class="authority-dashboard">

        {{-- HERO --}}
        <div class="hero">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="eyebrow"><i class="bi bi-shield-check"></i> Authority Central Command</span>
                    <h1>Welcome back, {{ Auth::user()->first_name }}</h1>
                    <p>Real-time national pharmaceutical surveillance. Monitor manufacturing output, verify licensed
                        distributors, inspect suspicious QR scans, track supply-chain custody and issue regulatory recalls.
                    </p>
                    <div>
                        <span class="hero-status"><i class="dot"></i> Blockchain <strong>Sync Active
                                #849,201</strong></span>
                        <span class="hero-status"><i class="bi bi-shield-check text-success"></i> Network
                            <strong>Operational</strong></span>
                        <span class="hero-status"><i class="bi bi-clock"></i> Surveillance <strong>24/7</strong></span>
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
                    </div>
                </div>
            </div>
        </div>

        {{-- KPI --}}
        <div class="section">
            <h6>National Network Overview</h6><span></span>
        </div>

        @php
            $cards = [
                ['Manufacturers', $totalManufacturers, 'bi-building', 'Pharma Production Hubs', 'admin.manufacturers', 'blue'],
                ['Distributors', $totalDistributors, 'bi-truck-front-fill', 'Wholesale & Cold-Chain', 'admin.distributors', 'teal'],
                ['Pharmacies', $totalPharmacies, 'bi-bag-plus-fill', 'Community & Clinical', 'admin.pharmacies', 'purple'],
                ['Pending Registrations', $pendingRegistrations, 'bi-hourglass-split', 'Requires Regulatory Review', 'admin.users', 'warning'],
                ['Verified Entities', $verifiedOrganizations, 'bi-patch-check-fill', 'WHO-GMP Certified Entities', null, 'success'],
                ['Suspended Entities', $suspendedOrganizations, 'bi-slash-circle-fill', 'License Revoked / On Hold', null, 'danger'],
                ['Registered Products', $totalProducts, 'bi-capsule-pill', 'Approved Formulations', null, 'blue'],
                ['Total Batches', $totalBatches, 'bi-boxes', 'Serialized Production Lots', 'admin.batches', 'teal'],
                ['Active Shipments', $activeShipments, 'bi-geo-alt-fill', 'Live Freight Telemetry', 'admin.shipments', 'teal'],
                ['Recalled Batches', $recalledBatches, 'bi-exclamation-triangle-fill', 'Active Regulatory Recalls', 'admin.batches', 'danger'],
                ['Expired Batches', $expiredBatches, 'bi-clock-history', 'Past Shelf-Life Limits', null, 'warning'],
                ['Fake / Counterfeits', $suspiciousVerifications, 'bi-shield-x', 'Counterfeit Scan Alerts', 'admin.verifications', 'danger']
            ];
        @endphp

        <div class="kpis">
            @foreach($cards as $c)
                <div class="kpi">
                    <div class="kpi-top">
                        <div><label>{{ $c[0] }}</label>
                            <h3>{{ $c[1] }}</h3>
                        </div>
                        <div class="icon {{ $c[5] }}"
                            style="color:var(--{{ $c[5] === 'teal' ? 'teal' : ($c[5] === 'purple' ? 'purple' : ($c[5] === 'danger' ? 'red' : ($c[5] === 'warning' ? 'yellow' : ($c[5] === 'success' ? 'green' : 'blue')))) }});background:#f5f8fc">
                            <i class="bi {{ $c[2] }}"></i>
                        </div>
                    </div>
                    <div class="kpi-foot">
                        <small>{{ $c[3] }}</small>
                        @if($c[4])
                            <a
                                href="{{ route($c[4], $c[4] == 'admin.users' ? ['status' => 'pending'] : ($c[0] == 'Recalled Batches' ? ['status' => 'recalled'] : [])) }}"><i
                                    class="bi bi-arrow-up-right"></i></a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- RISK --}}
        <div class="section">
            <h6>Regulatory Risk Overview</h6><span></span>
        </div>

        <div class="risks mb-4">
            <div class="risk">
                <div class="icon danger"><i class="bi bi-shield-exclamation"></i></div>
                <div><strong>{{ $suspiciousVerifications }}</strong><small>Counterfeit verification alerts</small></div>
            </div>
            <div class="risk">
                <div class="icon warning"><i class="bi bi-hourglass-split"></i></div>
                <div><strong>{{ $pendingRegistrations }}</strong><small>Applications pending review</small></div>
            </div>
            <div class="risk">
                <div class="icon danger"><i class="bi bi-megaphone-fill"></i></div>
                <div><strong>{{ $recalledBatches }}</strong><small>Production lots under recall</small></div>
            </div>
            <div class="risk">
                <div class="icon warning"><i class="bi bi-clock-history"></i></div>
                <div><strong>{{ $expiredBatches }}</strong><small>Batches beyond shelf-life</small></div>
            </div>
        </div>

        {{-- APPROVALS --}}
        <div class="panel mb-4">
            <div class="panel-head">
                <div class="panel-title">
                    <div class="icon warning"><i class="bi bi-person-check-fill"></i></div>
                    <div>
                        <h6>Pending Organization Applications</h6><small>Verify licenses and issue authorization
                            credentials.</small>
                    </div>
                </div>
                <span class="badge warning">{{ $pendingUsers->count() }} Waiting</span>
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
                                        <div><strong>{{ $user->name }}</strong><small>{{ $user->organization_name }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($user->role === 'manufacturer' || $user->manufacturerProfile)
                                        <span class="badge blue">Manufacturer</span>
                                    @elseif($user->role === 'pharmacy' || ($user->distributorProfile && $user->distributorProfile->organization_type === 'pharmacy'))
                                        <span class="badge purple">Pharmacy</span>
                                    @elseif($user->role === 'distributor' || $user->role === 'distributor_pharmacy')
                                        <span class="badge teal">Distributor</span>
                                    @else
                                        <span class="badge blue">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="code">
                                        {{ $user->manufacturerProfile->license_number ?? $user->distributorProfile->license_number ?? 'Standard' }}
                                    </span>
                                </td>
                                <td>{{ $user->email }}<br><small class="text-muted">{{ $user->phone ?? 'N/A' }}</small></td>
                                <td><span class="badge warning"><i class="bi bi-clock"></i> Pending</span></td>
                                <td>{{ $user->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <div class="actions">
                                        <form method="POST" action="{{ route('admin.users.approve', $user->id) }}">
                                            @csrf
                                            <button class="action approve"><i class="bi bi-check-lg"></i> Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.reject', $user->id) }}">
                                            @csrf
                                            <button class="action reject"
                                                onclick="return confirm('Are you sure you want to reject this application?')"><i
                                                    class="bi bi-x-lg"></i> Reject</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty"><i class="bi bi-check-circle-fill"></i>No pending applications. All
                                        registrations are verified.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- LIVE FEEDS --}}
        <div class="section">
            <h6>Live Surveillance Network</h6><span></span>
        </div>

        <div class="row g-3 mb-4">

            <div class="col-lg-6">
                <div class="panel">
                    <div class="panel-head">
                        <div class="panel-title">
                            <div class="icon danger"><i class="bi bi-qr-code-scan"></i></div>
                            <div>
                                <h6>Counterfeit QR Scan Alerts</h6><small>High-risk field verification alerts.</small>
                            </div>
                        </div>
                        <a href="{{ route('admin.verifications') }}" class="panel-btn">View All</a>
                    </div>

                    @forelse($suspiciousLogs as $log)
                        <div class="feed-item">
                            <div class="feed-main">
                                <div class="feed-icon danger"><i class="bi bi-qr-code-scan"></i></div>
                                <div>
                                    <div class="feed-title">{{ $log->product_name ?? 'Pharmaceutical Item' }}</div>
                                    <div class="feed-meta">Serial: <code>{{ $log->serial_number }}</code> ·
                                        {{ $log->location_city ?? 'Unknown' }}</div>
                                    <div class="feed-alert"><i class="bi bi-exclamation-circle-fill"></i>
                                        {{ $log->alert_message }}</div>
                                </div>
                            </div>
                            <div class="feed-side">
                                <span class="badge danger">Risk {{ $log->risk_score }}%</span>
                                <form method="POST" action="{{ route('admin.verifications.resolve', $log->id) }}" class="mt-2">
                                    @csrf<button class="action reject">Resolve</button></form>
                            </div>
                        </div>
                    @empty
                        <div class="empty"><i class="bi bi-shield-check"></i>No active counterfeit threats detected.</div>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-6">
                <div class="panel">
                    <div class="panel-head">
                        <div class="panel-title">
                            <div class="icon teal"><i class="bi bi-truck"></i></div>
                            <div>
                                <h6>Live Supply Chain Shipments</h6><small>Real-time freight custody transfers.</small>
                            </div>
                        </div>
                        <a href="{{ route('admin.shipments') }}" class="panel-btn">View All</a>
                    </div>

                    @forelse($activeShipmentsList as $shipment)
                        <div class="feed-item">
                            <div class="feed-main">
                                <div class="feed-icon teal"><i class="bi bi-box-arrow-up-right"></i></div>
                                <div>
                                    <div class="feed-title">{{ $shipment->product_name }}
                                        ({{ number_format($shipment->quantity) }} units)</div>
                                    <div class="feed-meta">Tracking: <code>{{ $shipment->tracking_number }}</code> · To:
                                        {{ $shipment->receiver_name }}</div>
                                    <div class="feed-meta">{{ $shipment->origin_address }} →
                                        {{ $shipment->destination_address }}</div>
                                </div>
                            </div>
                            <div class="feed-side">
                                <span class="badge {{ $shipment->temperature_alert ? 'danger' : 'blue' }}">
                                    {{ $shipment->temperature_alert ? 'Temp Alert' : 'In Transit' }}
                                </span>
                                <small>ETA:
                                    {{ $shipment->estimated_delivery ? $shipment->estimated_delivery->format('M d') : 'Pending' }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="empty"><i class="bi bi-truck"></i>No active shipments in transit.</div>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- AUDIT --}}
        <div class="section">
            <h6>Regulatory Audit Intelligence</h6><span></span>
        </div>

        <div class="panel mb-4">
            <div class="panel-head">
                <div class="panel-title">
                    <div class="icon teal"><i class="bi bi-journal-check"></i></div>
                    <div>
                        <h6>Regulatory Audit Trail</h6><small>Latest 10 administrative and supply-chain events.</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.audit-logs') }}" class="panel-btn">Full Audit Log</a>
                </div>
            </div>

            @forelse($recentActivities->take(10) as $activity)
                <div class="audit-item">
                    <div>
                        <div class="audit-title"><i class="bi bi-dot"></i>{{ str_replace('_', ' ', $activity->action) }}</div>
                        <div class="audit-details">{{ Str::limit($activity->formatted_details, 120) }}</div>
                    </div>
                    <div class="audit-side">
                        <span class="badge blue">{{ $activity->category }}</span>
                        <small>{{ $activity->created_at->diffForHumans() }}</small>
                    </div>
                </div>
            @empty
                <div class="empty"><i class="bi bi-journal-x"></i>No audit logs recorded yet.</div>
            @endforelse
        </div>

        {{-- RECALL MODAL --}}
        <div class="modal fade" id="quickRecallModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill me-1"></i> Issue Regulatory
                            Product Recall</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <form method="POST" action="{{ route('admin.batches.recall', 1) }}" id="modalRecallForm">
                        @csrf
                        <div class="modal-body">
                            <p class="text-muted small">Issuing a recall marks the lot as <strong>RECALLED</strong>, locks
                                downstream dispensing and alerts registered pharmacies.</p>

                            <label class="form-label">Target Batch</label>
                            <select class="form-select mb-3"
                                onchange="document.getElementById('modalRecallForm').action='/admin/batches/'+this.value+'/recall'">
                                @foreach($recentBatches as $batch)
                                    <option value="{{ $batch->id }}">{{ $batch->batch_number }} —
                                        {{ $batch->product->product_name ?? 'Medicine' }}
                                        ({{ $batch->manufacturer->name ?? 'Mfg' }})</option>
                                @endforeach
                            </select>

                            <label class="form-label">Reason for Regulatory Recall *</label>
                            <textarea name="recall_reason" class="form-control" rows="4" required
                                placeholder="Specify failure reason..."></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger btn-sm fw-bold"><i
                                    class="bi bi-megaphone-fill me-1"></i> Broadcast Recall</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection