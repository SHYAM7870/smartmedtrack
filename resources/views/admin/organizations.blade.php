@extends('layouts.admin')

@section('title', 'Registered Organizations | SmartMedTrack')
@section('page-title', 'Pharmaceutical Organizations Registry')
@section('page-subtitle', 'Manage manufacturers, distributors, and pharmacies across the supply chain')

@push('styles')
    <style>
        .org-page {
            --org-ink: var(--smt-text-dark, #172b4d);
            --org-muted: var(--smt-text-muted, #718096);
            --org-line: var(--smt-border-color, #e4eaf2);
            --org-teal: var(--smt-primary-teal, #0d9488);
            --org-surface: var(--smt-card-bg, #ffffff);
            --org-soft: var(--smt-soft-bg, #f4f7fb);
            color: var(--org-ink);
        }

        .org-card {
            background: var(--org-surface);
            border: 1px solid var(--org-line);
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(16, 33, 61, 0.04);
        }

        .org-kpi {
            display: block;
            height: 100%;
            padding: 20px 22px;
            color: inherit;
            text-decoration: none;
            border: 1px solid var(--org-line);
            border-radius: 14px;
            background: var(--org-surface);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .org-kpi:hover {
            color: inherit;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(16, 33, 61, 0.08);
            border-color: var(--org-teal);
        }

        .org-kpi-top,
        .org-kpi-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .org-kpi-label {
            color: var(--org-muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .org-kpi-value {
            margin: 14px 0 12px;
            font-size: clamp(28px, 3vw, 36px);
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--org-ink);
        }

        .org-kpi-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 20px;
            flex-shrink: 0;
        }

        .org-kpi-foot {
            font-size: 12px;
            color: var(--org-muted);
        }

        .org-kpi-link {
            color: var(--kpi-color);
            font-size: 12px;
            font-weight: 700;
        }

        .org-toolbar { padding: 18px 22px; }

        .org-control {
            min-height: 42px;
            background-color: var(--org-surface);
            border: 1px solid var(--org-line);
            border-radius: 9px;
            color: var(--org-ink);
            font-size: 13px;
        }

        .org-control:focus {
            background-color: var(--org-surface);
            color: var(--org-ink);
            border-color: var(--org-teal);
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
        }

        .org-input-group-text {
            background: var(--org-soft);
            border: 1px solid var(--org-line);
            border-radius: 9px 0 0 9px;
            color: var(--org-muted);
        }

        .org-btn {
            min-height: 40px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
        }

        .org-btn-primary {
            color: #ffffff;
            border: 0;
            background: var(--org-teal);
        }

        .org-btn-primary:hover {
            color: #ffffff;
            background: #0b7a70;
        }

        .org-btn-reset {
            background: var(--org-soft);
            border: 1px solid var(--org-line);
            color: var(--org-muted);
        }

        .org-btn-reset:hover {
            background: var(--org-line);
            color: var(--org-ink);
        }

        .org-heading {
            font-size: 16px;
            font-weight: 700;
            color: var(--org-ink);
            letter-spacing: -0.01em;
        }

        .org-subheading {
            color: var(--org-muted);
            font-size: 13px;
        }

        .org-table {
            width: 100%;
            margin: 0;
            color: var(--org-ink);
            --bs-table-bg: transparent;
            --bs-table-color: var(--org-ink);
        }

        .org-table thead th {
            padding: 10px 10px;
            background: var(--org-soft);
            color: var(--org-muted);
            border-bottom: 1px solid var(--org-line);
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: .03em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .org-table tbody td {
            padding: 10px 10px;
            border-color: var(--org-line);
            font-size: 12.5px;
            vertical-align: middle;
            color: var(--org-ink);
        }

        .org-table tbody tr {
            transition: background .15s ease;
        }

        .org-table tbody tr:hover {
            background: var(--org-soft);
        }

        .org-avatar {
            flex: 0 0 34px;
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            color: #fff;
            background: linear-gradient(135deg, #10213d, #0d9488);
            font-weight: 800;
            font-size: 14px;
        }

        .org-name {
            color: var(--org-ink);
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            transition: color 0.15s ease;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .org-name:hover { color: var(--org-teal); }

        .org-meta {
            color: var(--org-muted);
            font-size: 11px;
            margin-top: 2px;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .org-type,
        .org-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border-radius: 999px;
            padding: 4px 8px;
            font-size: 10.5px;
            font-weight: 700;
            white-space: nowrap;
        }

        .type-manufacturer {
            color: #2563eb;
            background: #eff6ff;
            border: 1px solid rgba(37, 99, 235, 0.2);
        }

        .type-distributor {
            color: #0d9488;
            background: #e6f7f5;
            border: 1px solid rgba(13, 148, 136, 0.2);
        }

        .type-pharmacy {
            color: #7c3aed;
            background: #f4efff;
            border: 1px solid rgba(124, 58, 237, 0.2);
        }

        .status-verified {
            color: #16834b;
            background: #ecfdf5;
            border: 1px solid rgba(22, 131, 75, 0.2);
        }

        .status-under_review {
            color: #0284c7;
            background: #f0f9ff;
            border: 1px solid rgba(2, 132, 199, 0.2);
        }

        .status-pending {
            color: #986400;
            background: #fffbeb;
            border: 1px solid rgba(152, 100, 0, 0.2);
        }

        .status-rejected,
        .status-suspended {
            color: #c53737;
            background: #fef2f2;
            border: 1px solid rgba(197, 55, 55, 0.2);
        }

        .status-expired {
            color: #718096;
            background: #f1f5f9;
            border: 1px solid rgba(113, 128, 150, 0.2);
        }

        .org-action {
            border: 1px solid var(--org-line);
            border-radius: 8px;
            background: var(--org-surface);
            color: var(--org-ink);
            font-size: 12px;
            font-weight: 700;
            transition: all 0.15s ease;
        }

        .org-action:hover {
            border-color: var(--org-teal);
            color: var(--org-teal);
            background: var(--org-soft);
        }

        .org-menu {
            min-width: 190px;
            background: var(--org-surface);
            border: 1px solid var(--org-line);
            border-radius: 12px;
            padding: 6px;
            box-shadow: 0 10px 28px rgba(16, 33, 61, 0.12);
        }

        .org-menu .dropdown-header {
            color: var(--org-muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 6px 10px;
        }

        .org-menu .dropdown-item {
            border-radius: 7px;
            padding: 7px 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--org-ink);
            transition: all 0.15s ease;
        }

        .org-menu .dropdown-item:hover {
            background: var(--org-soft);
            color: var(--org-teal);
        }

        .org-count {
            color: var(--org-muted);
            font-size: 13px;
        }

        .org-summary {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .org-summary a { text-decoration: none; }

        /* Dark Mode Theme Rules */
        body.dark-theme .org-page,
        html[data-theme="dark"] .org-page,
        body[data-theme="dark"] .org-page,
        body.dark-mode .org-page,
        body.dark .org-page,
        [data-bs-theme="dark"] .org-page {
            --org-ink: var(--smt-text-dark, #f8fafc);
            --org-muted: var(--smt-text-muted, #94a3b8);
            --org-line: var(--smt-border-color, rgba(255, 255, 255, 0.09));
            --org-surface: var(--smt-card-bg, #10213d);
            --org-soft: var(--smt-soft-bg, #0a1220);
        }

        body.dark-theme .type-manufacturer {
            color: #93c5fd;
            background: rgba(37, 99, 235, 0.2);
            border-color: rgba(37, 99, 235, 0.35);
        }

        body.dark-theme .type-distributor {
            color: #5eead4;
            background: rgba(13, 148, 136, 0.2);
            border-color: rgba(13, 148, 136, 0.35);
        }

        body.dark-theme .type-pharmacy {
            color: #d8b4fe;
            background: rgba(124, 58, 237, 0.2);
            border-color: rgba(124, 58, 237, 0.35);
        }

        body.dark-theme .status-verified {
            color: #86efac;
            background: rgba(22, 131, 75, 0.2);
            border-color: rgba(22, 131, 75, 0.35);
        }

        body.dark-theme .status-under_review {
            color: #7dd3fc;
            background: rgba(2, 132, 199, 0.2);
            border-color: rgba(2, 132, 199, 0.35);
        }

        body.dark-theme .status-pending {
            color: #fde68a;
            background: rgba(152, 100, 0, 0.25);
            border-color: rgba(152, 100, 0, 0.4);
        }

        body.dark-theme .status-rejected,
        body.dark-theme .status-suspended {
            color: #fca5a5;
            background: rgba(197, 55, 55, 0.2);
            border-color: rgba(197, 55, 55, 0.35);
        }

        body.dark-theme .status-expired {
            color: #94a3b8;
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.1);
        }

        body.dark-theme .org-btn-reset {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--org-line);
            color: var(--org-muted);
        }

        body.dark-theme .org-btn-reset:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--org-ink);
        }

        body.dark-theme .org-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        @media (max-width: 767.98px) {
            .org-toolbar { padding: 14px; }
            .org-kpi { padding: 16px; }

            .org-kpi-icon {
                width: 40px;
                height: 40px;
            }

            .org-table tbody td {
                padding: 12px 10px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .org-kpi,
            .org-table tbody tr {
                transition: none;
            }
        }
    </style>
@endpush

@section('content')

    @php
        $organizationTypes = [
            [
                'label' => 'Manufacturers',
                'count' => $mfgCount,
                'route' => 'admin.manufacturers',
                'caption' => 'Production hubs',
                'icon' => 'bi-building',
                'color' => '#3978ed',
                'tint' => '#edf4ff',
            ],
            [
                'label' => 'Distributors',
                'count' => $distCount,
                'route' => 'admin.distributors',
                'caption' => 'Supply logistics',
                'icon' => 'bi-truck',
                'color' => '#0f9f91',
                'tint' => '#e8fbf7',
            ],
            [
                'label' => 'Pharmacies',
                'count' => $pharmCount,
                'route' => 'admin.pharmacies',
                'caption' => 'Dispensing outlets',
                'icon' => 'bi-bag-plus',
                'color' => '#8257d8',
                'tint' => '#f3edff',
            ],
        ];

        $statuses = [
            'pending' => [
                'label' => 'Pending',
                'icon' => 'bi-hourglass-split',
            ],
            'under_review' => [
                'label' => 'Under review',
                'icon' => 'bi-search',
            ],
            'verified' => [
                'label' => 'Verified',
                'icon' => 'bi-patch-check',
            ],
            'rejected' => [
                'label' => 'Rejected',
                'icon' => 'bi-x-circle',
            ],
            'suspended' => [
                'label' => 'Suspended',
                'icon' => 'bi-slash-circle',
            ],
            'expired' => [
                'label' => 'Expired',
                'icon' => 'bi-calendar-x',
            ],
        ];

        $statusCounts = [
            'pending' => $pendingOrgCount,
            'under_review' => $underReviewOrgCount ?? 0,
            'verified' => $verifiedOrgCount,
            'rejected' => $rejectedOrgCount ?? 0,
            'suspended' => $suspendedOrgCount,
            'expired' => $expiredOrgCount ?? 0,
        ];

        $organizationTypesForFilter = [
            'manufacturer' => 'Manufacturers',
            'distributor' => 'Distributors',
            'pharmacy' => 'Pharmacies',
        ];
    @endphp

    <div class="org-page">

        {{-- Organization KPI cards --}}
        <div class="row g-3 mb-4">
            @foreach ($organizationTypes as $item)
                <div class="col-sm-6 col-xl-4">
                    <a href="{{ route($item['route']) }}"
                       class="org-kpi"
                       style="--kpi-color: {{ $item['color'] }}">

                        <div class="org-kpi-top">
                            <span class="org-kpi-label">
                                {{ $item['label'] }}
                            </span>

                            <span class="org-kpi-icon"
                                  style="color:{{ $item['color'] }};background:{{ $item['tint'] }}">
                                <i class="bi {{ $item['icon'] }}"></i>
                            </span>
                        </div>

                        <div class="org-kpi-value">
                            {{ $item['count'] }}
                        </div>

                        <div class="org-kpi-bottom">
                            <span class="org-kpi-foot">
                                <i class="bi bi-dot me-1"></i>
                                {{ $item['caption'] }}
                            </span>

                            <span class="org-kpi-link">
                                View all
                                <i class="bi bi-arrow-up-right ms-1"></i>
                            </span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        {{-- Search and filters --}}
        <section class="org-card org-toolbar mb-4">
            <form method="GET"
                  action="{{ route('admin.organizations') }}"
                  class="row g-2 align-items-center">

                <div class="col-12 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text org-input-group-text border-end-0">
                            <i class="bi bi-search"></i>
                        </span>

                        <input
                            class="form-control org-control border-start-0"
                            style="border-radius:0 9px 9px 0"
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search name, license, email or address..."
                            aria-label="Search organizations">
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <select name="type"
                            class="form-select org-control"
                            aria-label="Organization type">

                        <option value="">All organization types</option>

                        @foreach ($organizationTypesForFilter as $value => $label)
                            <option value="{{ $value }}"
                                @selected(request('type') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-lg-2">
                    <select name="status"
                            class="form-select org-control"
                            aria-label="Verification status">

                        <option value="">All statuses</option>

                        @foreach ($statuses as $value => $status)
                            <option value="{{ $value }}"
                                @selected(
                                    in_array(
                                        request('status'),
                                        $value === 'verified'
                                        ? ['verified', 'approved']
                                        : [$value],
                                        true
                                    )
                                )>
                                {{ $status['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-lg-2 d-flex gap-2">
                    <button class="btn org-btn org-btn-primary flex-grow-1"
                            type="submit">
                        <i class="bi bi-sliders me-1"></i>
                        Filter
                    </button>

                    <a href="{{ route('admin.organizations') }}"
                       class="btn org-btn org-btn-reset px-3"
                       title="Reset filters"
                       aria-label="Reset filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </section>

        {{-- Organizations directory --}}
        <section class="org-card overflow-hidden">

            <div class="p-3 p-lg-4 border-bottom d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">

                <div>
                    <div class="org-heading">
                        Organizations directory
                        <span class="org-count">
                            ({{ $organizations->count() }})
                        </span>
                    </div>

                    <div class="org-subheading mt-1">
                        Review organization details, licenses, locations and compliance status.
                    </div>
                </div>

                <div class="d-flex flex-column flex-md-row gap-2 align-items-md-center">

                    <div class="org-summary">
                        @foreach ($statuses as $value => $status)
                                                <a href="{{ route(
                                'admin.organizations',
                                array_merge(request()->query(), ['status' => $value])
                            ) }}"
                                                   class="org-status status-{{ $value }}">

                                                    <i class="bi {{ $status['icon'] }}"></i>

                                                    {{ $statusCounts[$value] }}
                                                    {{ $status['label'] }}
                                                </a>
                        @endforeach
                    </div>

                    <a href="{{ route('admin.reports.export', ['type' => 'organizations']) }}"
                       class="btn org-btn org-btn-primary px-3">

                        <i class="bi bi-download me-1"></i>
                        Export report
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table org-table align-middle">

                    <thead>
                        <tr>
                            <th class="ps-3" style="width: 26%;">Organization</th>
                            <th style="width: 12%;">Type</th>
                            <th style="width: 17%;">License / Reg</th>
                            <th style="width: 19%;">Facility Location</th>
                            <th style="width: 11%;">Status</th>
                            <th style="width: 8%;">Registered</th>
                            <th class="text-end pe-3" style="width: 7%;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($organizations as $org)

                        @php
                            $isManufacturer =
                                $org->role === 'manufacturer'
                                || $org->manufacturerProfile;

                            $isPharmacy = !$isManufacturer && (
                                $org->role === 'pharmacy'
                                || (
                                    $org->distributorProfile
                                    && $org->distributorProfile->organization_type === 'pharmacy'
                                )
                            );

                            $type = $isManufacturer
                                ? 'manufacturer'
                                : ($isPharmacy ? 'pharmacy' : 'distributor');

                            $profile = $org->manufacturerProfile
                                ?: $org->distributorProfile;

                            $statusKey = $org->status === 'approved'
                                ? 'verified'
                                : $org->status;

                            $statusInfo = $statuses[$statusKey] ?? [
                                'label' => str_replace(
                                    '_',
                                    ' ',
                                    ucfirst($org->status)
                                ),
                                'icon' => 'bi-info-circle',
                            ];

                            $typeIcons = [
                                'manufacturer' => 'bi-building',
                                'distributor' => 'bi-truck',
                                'pharmacy' => 'bi-bag-plus',
                            ];
                        @endphp

                        <tr>
                            {{-- Organization information --}}
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-3">

                                    <div class="org-avatar">
                                        {{ strtoupper(substr($org->organization_name, 0, 1)) }}
                                    </div>

                                    <div class="min-w-0">
                                        <a href="{{ route('admin.organizations.show', $org->id) }}"
                                           class="org-name">
                                            {{ $org->organization_name }}
                                        </a>

                                        <div class="org-meta">
                                            {{ $org->name }} · {{ $org->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Organization type --}}
                            <td>
                                <span class="org-type type-{{ $type }}">
                                    <i class="bi {{ $typeIcons[$type] }}"></i>
                                    {{ ucfirst($type) }}
                                </span>
                            </td>

                            {{-- License and registration --}}
                            <td>
                                @if ($profile)
                                                        <div class="fw-semibold">
                                                            {{ $profile->license_number ?: '—' }}
                                                        </div>

                                                        <div class="org-meta">
                                                            {{ $isManufacturer
                                    ? 'Reg: ' . ($profile->registration_number ?: '—')
                                    : 'Authorized entity' }}
                                                        </div>
                                @else
                                    <span class="text-muted">Not provided</span>
                                @endif
                            </td>

                            {{-- Facility location --}}
                            <td style="max-width:180px" class="text-truncate">
                                @if ($profile)
                                                            <span>
                                                                {{ collect([
                                        $profile->address,
                                        $profile->city,
                                        $profile->state
                                    ])->filter()->implode(', ') ?: 'Address not provided' }}
                                                            </span>
                                @else
                                    <span class="text-muted">
                                        Address not provided
                                    </span>
                                @endif
                            </td>

                            {{-- Verification status --}}
                            <td>
                                <span class="org-status status-{{ $statusKey }}">
                                    <i class="bi {{ $statusInfo['icon'] }}"></i>
                                    {{ $statusInfo['label'] }}
                                </span>
                            </td>

                            {{-- Registration date --}}
                            <td class="text-nowrap text-secondary">
                                {{ optional($org->created_at)->format('M d, Y') ?? '—' }}
                            </td>

                            {{-- Organization actions --}}
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1 align-items-center">

                                    <a href="{{ route('admin.organizations.show', $org->id) }}"
                                       class="btn org-action py-2 px-2"
                                       title="Inspect organization">

                                        <i class="bi bi-folder2-open me-1"></i>
                                        Dossier
                                    </a>

                                    <div class="dropdown">

                                        <button class="btn org-action py-2 px-2 dropdown-toggle"
                                                data-bs-toggle="dropdown"
                                                type="button"
                                                aria-expanded="false">
                                            Status
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end org-menu">

                                            <li class="dropdown-header">
                                                Update organization status
                                            </li>

                                            @foreach ($statuses as $value => $status)
                                                <li>
                                                    <form method="POST"
                                                          action="{{ route('admin.organizations.update-status', $org->id) }}">

                                                        @csrf

                                                        <input type="hidden"
                                                               name="status"
                                                               value="{{ $value }}">

                                                        <button
                                                            class="dropdown-item {{ in_array($value, ['rejected', 'suspended'], true) ? 'text-danger' : '' }}"
                                                            type="submit"

                                                            @if (in_array($value, ['rejected', 'suspended', 'expired'], true))
                                                                onclick="return confirm('Set status to {{ strtoupper($status['label']) }} for {{ addslashes($org->organization_name) }}?')"
                                                            @endif
                                                        >
                                                            <i class="bi {{ $status['icon'] }} me-2"></i>
                                                            {{ $status['label'] }}
                                                        </button>

                                                    </form>
                                                </li>
                                            @endforeach

                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="mb-2 text-secondary">
                                    <i class="bi bi-inbox fs-2"></i>
                                </div>

                                <div class="fw-bold">
                                    No organizations found
                                </div>

                                <div class="org-subheading mt-1">
                                    Try changing your search or filter criteria.
                                </div>
                            </td>
                        </tr>

                    @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination, when the controller returns a paginator --}}
            @if (method_exists($organizations, 'links'))
                <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <span class="org-count">
                        Showing {{ $organizations->count() }} organization(s)
                    </span>

                    {{ $organizations->withQueryString()->links() }}
                </div>
            @endif

        </section>
    </div>

@endsection