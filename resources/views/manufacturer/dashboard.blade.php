@extends('layouts.manufacturer')

@section('title', 'Manufacturer Dashboard | SmartMedTrack')
@section('page-title', 'Manufacturer Workspace')
@section('page-subtitle', 'Batch Integrity, Quality Control & Supply Chain')

@php
    $profile = $user->manufacturerProfile;

    /*
    |--------------------------------------------------------------------------
    | Reusable dashboard metrics
    |--------------------------------------------------------------------------
    */
    $metricGroups = [
        [
            'title' => 'Production & Batch Integrity',
            'subtitle' => 'Manufacturing pipeline overview',
            'id' => 'batches-section',
            'badge' => 'Production',
            'cards' => [
                [
                    'label' => 'Total Medicines',
                    'value' => $metrics['total_medicines'] ?? 0,
                    'note' => 'Approved formulations',
                    'icon' => 'bi-capsule',
                    'color' => '#4776E6',
                    'href' => route('manufacturer.products.index'),
                ],
                [
                    'label' => 'Active Batches',
                    'value' => $metrics['active_batches'] ?? 0,
                    'note' => 'Currently in workflow',
                    'icon' => 'bi-boxes',
                    'color' => '#0D9488',
                    'href' => route('manufacturer.batches.index'),
                ],
                [
                    'label' => 'Batches in Production',
                    'value' => $metrics['batches_in_production'] ?? 0,
                    'note' => 'Active production plans',
                    'icon' => 'bi-gear-wide-connected',
                    'color' => '#D97706',
                    'href' => route('manufacturer.production-plans.index'),
                ],
                [
                    'label' => 'Completed Runs',
                    'value' => $metrics['completed_batches'] ?? 0,
                    'note' => 'Finished batch records',
                    'icon' => 'bi-check2-all',
                    'color' => '#059669',
                    'href' => route('manufacturer.production-records.index'),
                ],
            ],
        ],
        [
            'title' => 'Quality Control & Inventory',
            'subtitle' => 'Laboratory checks and stock health',
            'id' => 'inventory-section',
            'badge' => 'Quality & Stock',
            'cards' => [
                [
                    'label' => 'Pending QA Checks',
                    'value' => $metrics['pending_quality_checks'] ?? 0,
                    'note' => 'Awaiting quality review',
                    'icon' => 'bi-clipboard2-check',
                    'color' => '#EA580C',
                    'href' => route('manufacturer.quality.index'),
                ],
                [
                    'label' => 'Approved vs Rejected',
                    'values' => [
                        [
                            'value' => $metrics['approved_batches'] ?? 0,
                            'label' => 'Approved',
                            'tone' => 'success',
                        ],
                        [
                            'value' => $metrics['rejected_batches'] ?? 0,
                            'label' => 'Rejected',
                            'tone' => 'danger',
                        ],
                    ],
                    'note' => 'Batch quality outcomes',
                    'icon' => 'bi-patch-check',
                    'color' => '#059669',
                    'href' => route('manufacturer.quality.index'),
                ],
                [
                    'label' => 'Current Inventory',
                    'value' => $metrics['current_inventory'] ?? 0,
                    'note' => 'Warehouse stock',
                    'icon' => 'bi-box-seam',
                    'color' => '#6366F1',
                    'href' => route('manufacturer.inventory.index'),
                ],
                [
                    'label' => 'Low-Stock Products',
                    'value' => $metrics['low_stock_products'] ?? 0,
                    'note' => 'Below minimum threshold',
                    'icon' => 'bi-exclamation-triangle',
                    'color' => '#D97706',
                    'href' => route('manufacturer.inventory.index'),
                    'alert' => ($metrics['low_stock_products'] ?? 0) > 0,
                ],
            ],
        ],
        [
            'title' => 'Supply Chain & Risk Monitoring',
            'subtitle' => 'Orders, expiry monitoring and recalls',
            'id' => 'shipments-section',
            'badge' => 'Logistics',
            'cards' => [
                [
                    'label' => 'Near-Expiry vs Expired',
                    'values' => [
                        [
                            'value' => $metrics['near_expiry_batches'] ?? 0,
                            'label' => 'Near expiry',
                            'tone' => 'warning',
                        ],
                        [
                            'value' => $metrics['expired_batches'] ?? 0,
                            'label' => 'Expired',
                            'tone' => 'danger',
                        ],
                    ],
                    'note' => 'Expiry surveillance',
                    'icon' => 'bi-calendar-x',
                    'color' => '#DC5353',
                    'href' => route('manufacturer.alerts.expiry'),
                ],
                [
                    'label' => 'Pending Orders',
                    'value' => $metrics['pending_distributor_orders'] ?? 0,
                    'note' => 'Awaiting fulfillment',
                    'icon' => 'bi-cart-check',
                    'color' => '#0284C7',
                    'href' => route('manufacturer.orders.index'),
                ],
                [
                    'label' => 'Shipment Status',
                    'values' => [
                        [
                            'value' => $metrics['shipments_in_transit'] ?? 0,
                            'label' => 'In transit',
                            'tone' => 'primary',
                        ],
                        [
                            'value' => $metrics['delivered_shipments'] ?? 0,
                            'label' => 'Delivered',
                            'tone' => 'success',
                        ],
                    ],
                    'note' => 'Supply logistics',
                    'icon' => 'bi-truck',
                    'color' => '#0D9488',
                    'href' => route('manufacturer.shipments.index'),
                ],
                [
                    'label' => 'Active Recall Alerts',
                    'value' => $metrics['recall_alerts'] ?? 0,
                    'note' => 'Recall and recovery center',
                    'icon' => 'bi-arrow-return-left',
                    'color' => '#DC5353',
                    'href' => route('manufacturer.recalls.index'),
                    'alert' => ($metrics['recall_alerts'] ?? 0) > 0,
                ],
            ],
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | Account information
    |--------------------------------------------------------------------------
    */
    $accountDetails = [
        ['label' => 'First Name', 'value' => $user->first_name ?? 'N/A'],
        ['label' => 'Company Name', 'value' => $profile->company_name ?? 'N/A'],
        [
            'label' => 'License Number',
            'value' => $profile->license_number ?? 'N/A',
            'highlight' => true,
        ],
        ['label' => 'Registration Number', 'value' => $profile->registration_number ?? 'N/A'],
        ['label' => 'Email Address', 'value' => $user->email ?? 'N/A'],
        ['label' => 'Phone Number', 'value' => $user->phone ?? 'N/A'],
        [
            'label' => 'Location',
            'value' => trim(($profile->city ?? '') . ', ' . ($profile->state ?? ''), ', ') ?: 'N/A',
        ],
        [
            'label' => 'Account Status',
            'value' => 'Approved & Verified',
            'status' => true,
        ],
        [
            'label' => 'Registered Facility Address',
            'value' => ($profile->address ?? 'N/A') .
                '  |  PIN: ' . ($profile->pin_code ?? 'N/A'),
            'wide' => true,
        ],
    ];
@endphp

@push('styles')
    <style>
    /* =========================================================
       SMARTMEDTRACK - MANUFACTURER DASHBOARD
       ========================================================= */

    .manufacturer-dashboard {
        --md-navy: var(--smt-primary-navy, #10213d);
        --md-navy-light: #1e3a5f;
        --md-teal: var(--smt-primary-teal, #0d9488);
        --md-teal-light: #e6f7f5;
        --md-text: var(--smt-text-dark, #172b4d);
        --md-muted: var(--smt-text-muted, #718096);
        --md-border: var(--smt-border-color, #e4eaf2);
        --md-bg: var(--smt-soft-bg, #f4f7fb);
        --md-card: var(--smt-card-bg, #ffffff);
        color: var(--md-text);
    }

    .manufacturer-dashboard .md-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: clamp(22px, 3vw, 32px);
        border: 1px solid rgba(13, 148, 136, .25);
        border-radius: 16px;
        color: #fff;
        background:
            radial-gradient(circle at 90% 0%, rgba(13, 148, 136, .28), transparent 36%),
            linear-gradient(135deg, #091322 0%, #10213d 60%, #0d3b44 100%);
        box-shadow: 0 10px 30px rgba(16, 33, 61, 0.12);
    }

    .manufacturer-dashboard .md-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 260px;
        height: 260px;
        right: -100px;
        bottom: -170px;
        border: 1px solid rgba(255, 255, 255, .10);
        border-radius: 50%;
        box-shadow: 0 0 0 35px rgba(255, 255, 255, .02),
                    0 0 0 70px rgba(255, 255, 255, .015);
    }

    .manufacturer-dashboard .md-eyebrow {
        color: #2dd4bf;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .manufacturer-dashboard .md-hero h3 {
        font-size: clamp(22px, 2.5vw, 28px);
        letter-spacing: -.02em;
        overflow-wrap: anywhere;
        color: #ffffff;
    }

    .manufacturer-dashboard .md-hero-copy {
        max-width: 660px;
        color: rgba(255, 255, 255, 0.78);
        font-size: 13.5px;
        line-height: 1.6;
    }

    .manufacturer-dashboard .md-hero-panel {
        display: inline-flex;
        align-items: center;
        gap: 13px;
        padding: 13px 18px;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 14px;
        background: rgba(255,255,255,.07);
        box-shadow: 0 8px 20px rgba(0,0,0,.10);
        backdrop-filter: blur(8px);
    }

    .manufacturer-dashboard .md-shield {
        display: grid;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        place-items: center;
        border: 1px solid rgba(45, 212, 191, .35);
        border-radius: 11px;
        background: rgba(13,148,136,.2);
        color: #2dd4bf;
        font-size: 20px;
    }

    /* Section headings */
    .manufacturer-dashboard .md-section {
        margin-bottom: 26px;
        scroll-margin-top: 90px;
    }

    .manufacturer-dashboard .md-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 14px;
    }

    .manufacturer-dashboard .md-section-title {
        margin: 0 0 3px;
        color: var(--md-navy);
        font-size: 15px;
        font-weight: 700;
        letter-spacing: -.01em;
    }

    .manufacturer-dashboard .md-section-subtitle {
        color: var(--md-muted);
        font-size: 12.5px;
    }

    /* Metric cards */
    .manufacturer-dashboard .md-metric {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 150px;
        overflow: hidden;
        padding: 18px 20px;
        border: 1px solid var(--md-border);
        border-top: 3px solid var(--md-accent, var(--md-teal));
        border-radius: 14px;
        background: var(--md-card);
        box-shadow: 0 4px 16px rgba(16, 33, 61, 0.04);
        text-decoration: none;
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }

    .manufacturer-dashboard .md-metric:hover {
        transform: translateY(-2px);
        border-color: var(--md-accent, var(--md-teal));
        box-shadow: 0 10px 24px rgba(16, 33, 61, 0.08);
    }

    .manufacturer-dashboard .md-metric.is-alert {
        background: #fffbeb;
        border-color: rgba(217, 119, 6, 0.3);
    }

    .manufacturer-dashboard .md-metric-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .manufacturer-dashboard .md-metric-label {
        color: var(--md-muted);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        line-height: 1.5;
    }

    .manufacturer-dashboard .md-metric-icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 10px;
        background: color-mix(in srgb, var(--md-accent) 12%, transparent);
        color: var(--md-accent);
        font-size: 18px;
    }

    .manufacturer-dashboard .md-metric-value {
        color: var(--md-text);
        font-size: clamp(24px, 2vw, 28px);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.02em;
        overflow-wrap: anywhere;
    }

    .manufacturer-dashboard .md-metric-note {
        display: block;
        margin-top: auto;
        padding-top: 12px;
        color: var(--md-muted);
        font-size: 11.5px;
        line-height: 1.4;
    }

    .manufacturer-dashboard .md-pair {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 8px 18px;
    }

    .manufacturer-dashboard .md-pair-item {
        display: flex;
        align-items: baseline;
        gap: 6px;
    }

    .manufacturer-dashboard .md-pair-value {
        font-size: 22px;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -.02em;
    }

    .manufacturer-dashboard .md-pair-label {
        color: var(--md-muted);
        font-size: 11px;
        font-weight: 600;
    }

    /* Common panels and tables */
    .manufacturer-dashboard .md-panel {
        height: 100%;
        overflow: hidden;
        border: 1px solid var(--md-border);
        border-radius: 14px;
        background: var(--md-card);
        box-shadow: 0 4px 16px rgba(16, 33, 61, 0.04);
    }

    .manufacturer-dashboard .md-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--md-border);
    }

    .manufacturer-dashboard .md-panel-heading {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .manufacturer-dashboard .md-panel-icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 10px;
        background: var(--md-teal-light);
        color: var(--md-teal);
        font-size: 17px;
    }

    .manufacturer-dashboard .md-panel-title {
        margin: 0;
        color: var(--md-text);
        font-size: 14px;
        font-weight: 700;
    }

    .manufacturer-dashboard .md-panel-subtitle {
        margin-top: 3px;
        color: var(--md-muted);
        font-size: 12px;
    }

    .manufacturer-dashboard .md-table {
        margin: 0;
        width: 100%;
        color: var(--md-text);
        --bs-table-bg: transparent;
        --bs-table-color: var(--md-text);
    }

    .manufacturer-dashboard .md-table thead th {
        padding: 10px 10px;
        border-bottom: 1px solid var(--md-border);
        background: var(--md-bg);
        color: var(--md-muted);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .manufacturer-dashboard .md-table tbody td {
        padding: 10px 10px;
        border-bottom: 1px solid var(--md-border);
        color: var(--md-text);
        font-size: 12.5px;
        vertical-align: middle;
    }

    .manufacturer-dashboard .md-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .manufacturer-dashboard .md-table tbody tr:hover td {
        background: var(--md-bg);
    }

    .manufacturer-dashboard .md-table .md-table-main {
        color: var(--md-text);
        font-weight: 700;
    }

    .manufacturer-dashboard .md-pill {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .manufacturer-dashboard .md-empty {
        padding: 36px 16px !important;
        color: var(--md-muted) !important;
        text-align: center;
        white-space: normal;
        font-size: 13px;
    }

    /* Activity timeline */
    .manufacturer-dashboard .md-timeline {
        position: relative;
        padding: 6px 0 2px 32px;
    }

    .manufacturer-dashboard .md-timeline::before {
        position: absolute;
        top: 13px;
        bottom: 18px;
        left: 10px;
        width: 2px;
        background: var(--md-border);
        content: "";
    }

    .manufacturer-dashboard .md-activity {
        position: relative;
        padding-bottom: 22px;
    }

    .manufacturer-dashboard .md-activity:last-child {
        padding-bottom: 0;
    }

    .manufacturer-dashboard .md-activity-dot {
        position: absolute;
        top: 0;
        left: -32px;
        display: grid;
        width: 22px;
        height: 22px;
        place-items: center;
        border: 2px solid var(--md-teal);
        border-radius: 50%;
        background: var(--md-teal-light);
        color: var(--md-teal);
        font-size: 10px;
        box-shadow: 0 0 0 3px var(--md-card);
    }

    .manufacturer-dashboard .md-activity-title {
        margin: 0;
        color: var(--md-text);
        font-size: 13px;
        font-weight: 700;
    }

    .manufacturer-dashboard .md-activity-description {
        margin: 6px 0 0;
        color: var(--md-muted);
        font-size: 12.5px;
        line-height: 1.6;
    }

    /* Account details */
    .manufacturer-dashboard .md-detail {
        height: 100%;
        padding: 15px 18px;
        border: 1px solid var(--md-border);
        border-radius: 12px;
        background: var(--md-bg);
    }

    .manufacturer-dashboard .md-detail-label {
        display: block;
        margin-bottom: 6px;
        color: var(--md-muted);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .manufacturer-dashboard .md-detail-value {
        color: var(--md-text);
        font-size: 13px;
        font-weight: 650;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .manufacturer-dashboard .md-profile-button {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border: 1px solid rgba(13, 148, 136, 0.3);
        border-radius: 8px;
        background: var(--md-teal-light);
        color: var(--md-teal);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .manufacturer-dashboard .md-profile-button:hover {
        background: var(--md-teal);
        color: #ffffff;
    }

    /* Dark Mode Theme Rules */
    body.dark-theme .manufacturer-dashboard,
    html[data-theme="dark"] .manufacturer-dashboard,
    body[data-theme="dark"] .manufacturer-dashboard,
    body.dark-mode .manufacturer-dashboard,
    body.dark .manufacturer-dashboard,
    [data-bs-theme="dark"] .manufacturer-dashboard {
        --md-navy: var(--smt-text-dark, #f8fafc);
        --md-navy-light: #1e3a5f;
        --md-teal: var(--smt-primary-teal, #0d9488);
        --md-teal-light: rgba(13, 148, 136, 0.2);
        --md-text: var(--smt-text-dark, #f8fafc);
        --md-muted: var(--smt-text-muted, #94a3b8);
        --md-border: var(--smt-border-color, rgba(255, 255, 255, 0.09));
        --md-bg: var(--smt-soft-bg, #0a1220);
        --md-card: var(--smt-card-bg, #10213d);
    }

    body.dark-theme .manufacturer-dashboard .md-metric.is-alert {
        background: rgba(217, 119, 6, 0.12);
        border-color: rgba(217, 119, 6, 0.35);
    }

    body.dark-theme .manufacturer-dashboard .md-detail {
        background: rgba(255, 255, 255, 0.03);
    }

    body.dark-theme .manufacturer-dashboard .md-table tbody tr:hover td {
        background: rgba(255, 255, 255, 0.02);
    }

    body.dark-theme .manufacturer-dashboard .md-profile-button {
        background: rgba(13, 148, 136, 0.2);
        border-color: rgba(13, 148, 136, 0.4);
        color: #2dd4bf;
    }

    body.dark-theme .manufacturer-dashboard .md-profile-button:hover {
        background: #0d9488;
        color: #ffffff;
    }

    @media (max-width: 767.98px) {
        .manufacturer-dashboard .md-hero {
            border-radius: 14px;
            padding: 20px;
        }

        .manufacturer-dashboard .md-metric {
            min-height: 135px;
            padding: 14px;
        }

        .manufacturer-dashboard .md-metric-head {
            margin-bottom: 12px;
        }

        .manufacturer-dashboard .md-panel-header {
            padding: 14px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .manufacturer-dashboard .md-metric,
        .manufacturer-dashboard .md-profile-button {
            transition: none;
        }
    }
    </style>
@endpush

@section('content')
    <div class="manufacturer-dashboard">

        {{-- HERO / COMPANY OVERVIEW --}}
        <section class="md-hero mb-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-3">
                        <span class="md-pill" style="background:#D7F7EB;color:#087F5B;">
                            <i class="bi bi-patch-check-fill me-1"></i>
                            Verified Manufacturer
                        </span>

                        <span class="md-pill"
                              style="background:rgba(255,255,255,.10);color:#E4EDF5;">
                            <i class="bi bi-card-checklist me-1"></i>
                            License: {{ $profile->license_number ?? 'N/A' }}
                        </span>
                    </div>

                    <div class="md-eyebrow mb-2">Manufacturer Workspace</div>

                    <h3 class="fw-bold mb-2">
                        {{ $profile->company_name ?? $user->first_name ?? 'Manufacturer' }}
                    </h3>

                    <p class="md-hero-copy mb-0">
                        Manage pharmaceutical production, batch traceability, quality
                        control, warehouse inventory and distributor operations
                        from one central workspace.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <div class="md-hero-panel text-start">
                        <div class="md-shield">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <div>
                            <div class="fw-bold mb-1" style="font-size:11px;letter-spacing:1px;">
                                SMARTMEDTRACK
                            </div>
                            <div class="fw-semibold" style="font-size:13px;">
                                Traceability & Compliance
                            </div>
                            <small style="color:#B9D7D8;font-size:10px;">
                                Manufacturer control center
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- REUSABLE METRIC GROUPS --}}
        @foreach ($metricGroups as $group)
            <section class="md-section" id="{{ $group['id'] }}">
                <div class="md-section-heading">
                    <div>
                        <h6 class="md-section-title">{{ $group['title'] }}</h6>
                        <div class="md-section-subtitle">{{ $group['subtitle'] }}</div>
                    </div>

                    <span class="md-pill"
                          style="background:#E8F7F4;color:#0B8175;">
                        <i class="bi bi-grid-1x2-fill me-1"></i>
                        {{ $group['badge'] }}
                    </span>
                </div>

                <div class="row g-3">
                    @foreach ($group['cards'] as $card)
                        <div class="col-6 col-xl-3">
                            <a href="{{ $card['href'] }}"
                               class="md-metric {{ !empty($card['alert']) ? 'is-alert' : '' }}"
                               style="--md-accent:{{ $card['color'] }};">

                                <div class="md-metric-head">
                                    <span class="md-metric-label">
                                        {{ $card['label'] }}
                                    </span>

                                    <span class="md-metric-icon">
                                        <i class="bi {{ $card['icon'] }}"></i>
                                    </span>
                                </div>

                                @if (!empty($card['values']))
                                    <div class="md-pair">
                                        @foreach ($card['values'] as $item)
                                            <div class="md-pair-item">
                                                <span class="md-pair-value text-{{ $item['tone'] }}">
                                                    {{ is_numeric($item['value']) ? number_format((float) $item['value']) : $item['value'] }}
                                                </span>
                                                <span class="md-pair-label">
                                                    {{ $item['label'] }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="md-metric-value">
                                        {{ is_numeric($card['value']) ? number_format((float) $card['value']) : $card['value'] }}
                                    </div>
                                @endif

                                <span class="md-metric-note">
                                    <i class="bi bi-arrow-up-right me-1"></i>
                                    {{ $card['note'] }}
                                </span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        {{-- STOCK & EXPIRY TABLES --}}
        <section class="mb-4">
            <div class="row g-4">

                {{-- LOW STOCK --}}
                <div class="col-xl-6">
                    <div class="md-panel">
                        <div class="md-panel-header">
                            <div class="md-panel-heading">
                                <div class="md-panel-icon"
                                     style="background:#FFF4DF;color:#B77912;">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                </div>
                                <div>
                                    <h6 class="md-panel-title">Low-Stock Products</h6>
                                    <div class="md-panel-subtitle">
                                        Products below their minimum stock level
                                    </div>
                                </div>
                            </div>

                            <span class="md-pill"
                                  style="background:#FFF4DF;color:#A16207;">
                                {{ count($lowStockItems) }} Items
                            </span>
                        </div>

                        <div class="table-responsive">
                            <table class="table md-table align-middle">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Product</th>
                                        <th>SKU</th>
                                        <th>Stock</th>
                                        <th>Minimum</th>
                                        <th class="pe-4">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($lowStockItems as $item)
                                        <tr>
                                            <td class="ps-4 md-table-main">
                                                {{ $item['name'] }}
                                            </td>
                                            <td>
                                                <code>{{ $item['sku'] }}</code>
                                            </td>
                                            <td class="fw-bold text-danger">
                                                {{ is_numeric($item['current_stock']) ? number_format((float) $item['current_stock']) : $item['current_stock'] }}
                                            </td>
                                            <td>
                                                {{ is_numeric($item['min_threshold']) ? number_format((float) $item['min_threshold']) : $item['min_threshold'] }}
                                            </td>
                                            <td class="pe-4">
                                                <span class="md-pill"
                                                      style="background:#FDECEC;color:#C24141;">
                                                    {{ $item['status'] }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="md-empty">
                                                <i class="bi bi-check-circle fs-4 d-block mb-2 text-success"></i>
                                                All products are above their minimum stock levels.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- NEAR EXPIRY --}}
                <div class="col-xl-6">
                    <div class="md-panel">
                        <div class="md-panel-header">
                            <div class="md-panel-heading">
                                <div class="md-panel-icon"
                                     style="background:#FDECEC;color:#D94848;">
                                    <i class="bi bi-calendar-x"></i>
                                </div>
                                <div>
                                    <h6 class="md-panel-title">Near-Expiry Batches</h6>
                                    <div class="md-panel-subtitle">
                                        Batches approaching their expiry date
                                    </div>
                                </div>
                            </div>

                            <span class="md-pill"
                                  style="background:#FDECEC;color:#C24141;">
                                {{ count($nearExpiryBatches) }} Batches
                            </span>
                        </div>

                        <div class="table-responsive">
                            <table class="table md-table align-middle">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Batch Number</th>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Expiry Date</th>
                                        <th class="pe-4">Remaining</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($nearExpiryBatches as $batch)
                                                                    <tr>
                                                                        <td class="ps-4 md-table-main">
                                                                            <code>{{ $batch['batch_no'] }}</code>
                                                                        </td>
                                                                        <td>{{ $batch['product'] }}</td>
                                                                        <td>{{ is_numeric($batch['quantity']) ? number_format((float) $batch['quantity']) : $batch['quantity'] }}@if(!empty($batch['unit'])) <small class="text-muted">{{ $batch['unit'] }}</small>@endif</td>
                                                                        <td>
                                                                            {{ \Carbon\Carbon::parse($batch['expiry_date'])->format('d M Y') }}
                                                                        </td>
                                                                        <td class="pe-4">
                                                                            @php
                                                                                $daysLeft = (int) $batch['days_left'];
                                                                            @endphp

                                                                            <span class="md-pill"
                                                                                  style="{{ $daysLeft < 0
                                        ? 'background:#FDECEC;color:#C24141;'
                                        : 'background:#FFF4DF;color:#A16207;' }}">
                                                                                {{ $daysLeft < 0
                                        ? abs($daysLeft) . ' days overdue'
                                        : $daysLeft . ' days left' }}
                                                                            </span>
                                                                        </td>
                                                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="md-empty">
                                                <i class="bi bi-shield-check fs-4 d-block mb-2 text-success"></i>
                                                No near-expiry batches found in this list.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- RECENT OPERATIONAL ACTIVITIES --}}
        <section class="md-panel mb-4" id="activities-section">
            <div class="md-panel-header">
                <div class="md-panel-heading">
                    <div class="md-panel-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h6 class="md-panel-title">Recent Operations & Traceability</h6>
                        <div class="md-panel-subtitle">
                            Latest recorded manufacturing activities
                        </div>
                    </div>
                </div>

                <span class="md-pill"
                      style="background:#E8F7F4;color:#0B8175;">
                    <i class="bi bi-activity me-1"></i>
                    Activity Log
                </span>
            </div>

            <div class="p-4">
                @forelse ($recentActivities as $act)
                    @if ($loop->first)
                        <div class="md-timeline">
                    @endif

                    <div class="md-activity">
                        <div class="md-activity-dot">
                            <i class="bi {{ $act['icon'] }}"></i>
                        </div>

                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-2">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <h6 class="md-activity-title">
                                    {{ $act['title'] }}
                                </h6>

                                <span class="badge rounded-pill bg-{{ $act['badge_color'] }}-subtle text-{{ $act['badge_color'] }}"
                                      style="font-size:10px;">
                                    {{ $act['badge'] }}
                                </span>
                            </div>

                            <small class="text-muted" style="font-size:11px;">
                                {{ $act['time'] }}
                            </small>
                        </div>

                        <p class="md-activity-description">
                            {{ $act['description'] }}
                        </p>
                    </div>

                    @if ($loop->last)
                        </div>
                    @endif
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-clock fs-2 text-muted"></i>
                        <p class="text-muted small mb-0 mt-2">
                            No recent activities to display.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- MANUFACTURER ACCOUNT DETAILS --}}
        <section class="md-panel mb-4">
            <div class="md-panel-header">
                <div>
                    <h6 class="md-panel-title">Registered Manufacturer Details</h6>
                    <div class="md-panel-subtitle">
                        Organization information registered with SmartMedTrack
                    </div>
                </div>

                <a href="{{ route('profile') }}" class="md-profile-button">
                    <i class="bi bi-pencil-square"></i>
                    Edit Profile
                </a>
            </div>

            <div class="p-3 p-md-4">
                <div class="row g-3">
                    @foreach ($accountDetails as $detail)
                        <div class="{{ !empty($detail['wide']) ? 'col-12' : 'col-6 col-xl-3' }}">
                            <div class="md-detail">
                                <span class="md-detail-label">
                                    {{ $detail['label'] }}
                                </span>

                                @if (!empty($detail['status']))
                                    <span class="md-pill"
                                          style="background:#DDF7EA;color:#087F5B;">
                                        <i class="bi bi-patch-check-fill me-1"></i>
                                        {{ $detail['value'] }}
                                    </span>
                                @else
                                    <div class="md-detail-value"
                                         style="{{ !empty($detail['highlight']) ? 'color:#0D9488;' : '' }}">
                                        {{ $detail['value'] }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

    </div>
@endsection