@extends('layouts.pharmacy')

@section('title', 'Pharmacy & Dispensary Dashboard — SmartMedTrack')
@section('page-title', 'Dispensary Command Center')
@section('page-subtitle', 'Real-time Medicine Inventory, Dispensing & Traceability')

@section('content')
<div class="container-fluid px-0">

    <!-- WELCOME HERO BANNER -->
    <div class="card border-0 mb-4 overflow-hidden position-relative" style="background: linear-gradient(135deg, #14243A 0%, #1A314E 55%, #0F766E 100%); border-radius: 18px; box-shadow: 0 10px 30px rgba(20, 36, 58, 0.12);">
        <div class="card-body p-4 p-md-5 text-white position-relative" style="z-index: 2;">
            <div class="row align-items-center gy-4">
                <div class="col-lg-8">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.15);">
                        <i class="bi bi-shield-check text-warning"></i>
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;">Licensed Pharmacy & Clinical Dispensary</span>
                    </div>
                    <h2 class="fw-800 mb-2" style="letter-spacing: -0.03em;">Welcome back, {{ $user->name }}</h2>
                    <p class="text-white-50 mb-0" style="font-size: 0.95rem; max-width: 600px;">
                        {{ $profile->company_name ?? 'Community Health Dispensary' }} &bull; License: <span class="text-white fw-bold">{{ $profile->license_number ?? 'PHARM-LIC-VALID' }}</span> &bull; Status: <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 rounded-pill">Good Dispensing Practice (GDP) Certified</span>
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <a href="{{ route('pharmacy.sales.create') }}" class="btn btn-teal btn-lg px-4" style="border-radius: 12px;">
                            <i class="bi bi-receipt me-1"></i> POS Counter
                        </a>
                        <a href="{{ route('pharmacy.verification.index') }}" class="btn btn-outline-light btn-lg px-3" style="border-radius: 12px; backdrop-filter: blur(8px); background: rgba(255, 255, 255, 0.08); border-color: rgba(255, 255, 255, 0.25);">
                            <i class="bi bi-qr-code-scan me-1"></i> Scan QR
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 6 KPI CARDS -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Medicines -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Total SKUs</span>
                    <div class="kpi-icon-box" style="background: rgba(37, 99, 235, 0.1); color: #2563EB;">
                        <i class="bi bi-capsule"></i>
                    </div>
                </div>
                <div>
                    <h3 class="kpi-value">{{ number_format($totalMedicinesCount) }}</h3>
                    <div class="kpi-footer">
                        <i class="bi bi-check-circle-fill text-primary"></i>
                        <span>Cataloged Items</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Available Stock -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">In Stock Units</span>
                    <div class="kpi-icon-box" style="background: rgba(15, 118, 110, 0.1); color: #0F766E;">
                        <i class="bi bi-boxes"></i>
                    </div>
                </div>
                <div>
                    <h3 class="kpi-value">{{ number_format($availableStockUnits) }}</h3>
                    <div class="kpi-footer">
                        <i class="bi bi-arrow-up-right text-success"></i>
                        <span>On-Shelf Units</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Low Stock Items -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Low Stock</span>
                    <div class="kpi-icon-box" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
                <div>
                    <h3 class="kpi-value text-warning">{{ number_format($lowStockCount) }}</h3>
                    <div class="kpi-footer">
                        <a href="{{ route('pharmacy.alerts.low-stock') }}" class="text-decoration-none text-warning fw-bold">
                            View Alerts <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Expiring Soon -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Expiring Soon</span>
                    <div class="kpi-icon-box" style="background: rgba(220, 38, 38, 0.1); color: #DC2626;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
                <div>
                    <h3 class="kpi-value text-danger">{{ number_format($expiringSoonCount) }}</h3>
                    <div class="kpi-footer">
                        <a href="{{ route('pharmacy.alerts.expiry') }}" class="text-decoration-none text-danger fw-bold">
                            &le; 90 Days Watch <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. Pending Orders -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Active Orders</span>
                    <div class="kpi-icon-box" style="background: rgba(14, 165, 233, 0.1); color: #0EA5E9;">
                        <i class="bi bi-truck"></i>
                    </div>
                </div>
                <div>
                    <h3 class="kpi-value">{{ number_format($pendingOrdersCount) }}</h3>
                    <div class="kpi-footer">
                        <a href="{{ route('pharmacy.orders.index') }}" class="text-decoration-none text-info fw-bold">
                            Distributor Orders <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. Today's Sales -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-title">Today's Sales</span>
                    <div class="kpi-icon-box" style="background: rgba(22, 163, 74, 0.1); color: #16A34A;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
                <div>
                    <h3 class="kpi-value text-success">${{ number_format($todaySalesTotal, 2) }}</h3>
                    <div class="kpi-footer">
                        <span class="text-muted">Total POS Revenue</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- QUICK OPERATIONS SHORTCUT PIPELINE -->
    <div class="card border-0 mb-4 shadow-sm" style="border-radius: 16px;">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold mb-0 d-flex align-items-center gap-2" style="font-size: 0.95rem;">
                    <i class="bi bi-lightning-charge-fill text-warning"></i> Quick Operations Pipeline
                </h6>
                <span class="badge badge-soft-teal">One-Click Actions</span>
            </div>
            <div class="row g-2 g-md-3">
                <div class="col-6 col-md-3 col-lg-2">
                    <a href="{{ route('pharmacy.orders.create') }}" class="card text-decoration-none h-100 p-3 text-center border transition-all hover-shadow">
                        <div class="mb-2 text-info fs-3"><i class="bi bi-cart-plus"></i></div>
                        <span class="fw-bold" style="font-size: 0.85rem; color: var(--smt-text-dark);">Place Order</span>
                        <small class="text-muted" style="font-size: 0.72rem;">From Distributor</small>
                    </a>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <a href="{{ route('pharmacy.receiving.index') }}" class="card text-decoration-none h-100 p-3 text-center border transition-all hover-shadow">
                        <div class="mb-2 text-warning fs-3"><i class="bi bi-box-seam"></i></div>
                        <span class="fw-bold" style="font-size: 0.85rem; color: var(--smt-text-dark);">Inbound Dock</span>
                        <small class="text-muted" style="font-size: 0.72rem;">Receive Shipments</small>
                    </a>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <a href="{{ route('pharmacy.verification.index') }}" class="card text-decoration-none h-100 p-3 text-center border transition-all hover-shadow">
                        <div class="mb-2 fs-3" style="color: #0F766E;"><i class="bi bi-qr-code-scan"></i></div>
                        <span class="fw-bold" style="font-size: 0.85rem; color: var(--smt-text-dark);">Scan & Verify</span>
                        <small class="text-muted" style="font-size: 0.72rem;">Anti-Counterfeit</small>
                    </a>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <a href="{{ route('pharmacy.sales.create') }}" class="card text-decoration-none h-100 p-3 text-center border transition-all hover-shadow">
                        <div class="mb-2 text-primary fs-3"><i class="bi bi-receipt-cutoff"></i></div>
                        <span class="fw-bold" style="font-size: 0.85rem; color: var(--smt-text-dark);">POS Dispense</span>
                        <small class="text-muted" style="font-size: 0.72rem;">Record Sale</small>
                    </a>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <a href="{{ route('pharmacy.returns.index') }}" class="card text-decoration-none h-100 p-3 text-center border transition-all hover-shadow">
                        <div class="mb-2 text-secondary fs-3"><i class="bi bi-arrow-return-left"></i></div>
                        <span class="fw-bold" style="font-size: 0.85rem; color: var(--smt-text-dark);">Return Stock</span>
                        <small class="text-muted" style="font-size: 0.72rem;">To Distributor</small>
                    </a>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <a href="{{ route('pharmacy.reports.sales') }}" class="card text-decoration-none h-100 p-3 text-center border transition-all hover-shadow">
                        <div class="mb-2 text-success fs-3"><i class="bi bi-file-earmark-bar-graph"></i></div>
                        <span class="fw-bold" style="font-size: 0.85rem; color: var(--smt-text-dark);">Reports & CSV</span>
                        <small class="text-muted" style="font-size: 0.72rem;">Sales & Audit</small>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN DASHBOARD CONTENT GRIDS -->
    <div class="row g-4 mb-4">
        <!-- INCOMING SHIPMENTS AWAITING RECEIPT -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-box-arrow-in-down text-warning"></i> Inbound Shipments Awaiting Receipt
                        </h6>
                        <small class="text-muted">Consignments dispatched to your pharmacy</small>
                    </div>
                    <a href="{{ route('pharmacy.receiving.index') }}" class="btn btn-outline-teal btn-sm">
                        View Inbound Dock &rarr;
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Shipment / Tracking</th>
                                    <th>Distributor</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($incomingShipments as $shipment)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $shipment->tracking_number }}</div>
                                            <small class="text-muted">{{ $shipment->batch_number }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-600 text-dark">{{ $shipment->distributor->name ?? 'Distributor' }}</div>
                                            <small class="text-muted">{{ $shipment->origin ?? 'Distribution Center' }}</small>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ number_format($shipment->quantity) }}</span> <small class="text-muted">units</small>
                                        </td>
                                        <td>
                                            @if ($shipment->status === 'delivered')
                                                <span class="badge badge-soft-warning">Ready to Inspect</span>
                                            @elseif ($shipment->status === 'in_transit')
                                                <span class="badge badge-soft-blue">In Transit</span>
                                            @else
                                                <span class="badge badge-soft-slate">{{ ucfirst($shipment->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('pharmacy.receiving.show', $shipment->id) }}" class="btn btn-teal btn-sm py-1 px-2.5">
                                                Inspect & Accept
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox fs-3 d-block mb-1 text-muted opacity-50"></i>
                                            No incoming shipments currently awaiting receipt.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- RECENT PHARMACY ORDERS -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-cart3 text-info"></i> Recent Medicine Orders
                        </h6>
                        <small class="text-muted">Procurement requests placed with distributors</small>
                    </div>
                    <a href="{{ route('pharmacy.orders.index') }}" class="btn btn-outline-teal btn-sm">
                        All Orders &rarr;
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Medicine</th>
                                    <th>Qty</th>
                                    <th>Status</th>
                                    <th class="text-end">View</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentOrders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('pharmacy.orders.show', $order->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-teal);">
                                                {{ $order->order_number }}
                                            </a>
                                            <div class="text-muted" style="font-size: 11px;">{{ $order->created_at->format('M d, Y') }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-600 text-dark">{{ $order->medicine_name }}</div>
                                            <small class="text-muted">{{ $order->distributor->name ?? 'Distributor' }}</small>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ number_format($order->quantity_requested) }}</span>
                                        </td>
                                        <td>
                                            @if ($order->status === 'approved')
                                                <span class="badge badge-soft-success">Approved</span>
                                            @elseif ($order->status === 'pending')
                                                <span class="badge badge-soft-warning">Pending Review</span>
                                            @elseif ($order->status === 'shipped')
                                                <span class="badge badge-soft-blue">Shipped</span>
                                            @elseif ($order->status === 'fulfilled')
                                                <span class="badge badge-soft-teal">Fulfilled</span>
                                            @else
                                                <span class="badge badge-soft-slate">{{ ucfirst($order->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('pharmacy.orders.show', $order->id) }}" class="btn btn-sm btn-outline-secondary py-1 px-2">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="bi bi-bag-x fs-3 d-block mb-1 text-muted opacity-50"></i>
                                            No recent orders found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- LOWER ROW: EXPIRY SURVEILLANCE & RECENT POS SALES -->
    <div class="row g-4">
        <!-- EXPIRY WATCHLIST -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-hourglass-split text-danger"></i> Expiry Surveillance Watchlist
                        </h6>
                        <small class="text-muted">Stock approaching end-of-shelf-life (&le; 90 Days)</small>
                    </div>
                    <a href="{{ route('pharmacy.alerts.expiry') }}" class="btn btn-outline-teal btn-sm">
                        View All Alerts &rarr;
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Medicine / Batch</th>
                                    <th>Stock</th>
                                    <th>Expiry Date</th>
                                    <th>Remaining</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($expiringItems as $item)
                                    @php
                                        $days = $item->days_to_expiry;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $item->item_name }}</div>
                                            <small class="text-muted">Batch: {{ $item->batch_number }}</small>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ number_format($item->current_stock) }}</span>
                                        </td>
                                        <td>
                                            <div class="fw-600 text-dark">{{ \Carbon\Carbon::parse($item->expiry_date)->format('M d, Y') }}</div>
                                        </td>
                                        <td>
                                            @if ($days !== null && $days < 0)
                                                <span class="badge badge-soft-danger">Expired ({{ abs($days) }}d ago)</span>
                                            @elseif ($days !== null && $days <= 30)
                                                <span class="badge badge-soft-danger">{{ $days }} Days</span>
                                            @elseif ($days !== null && $days <= 60)
                                                <span class="badge badge-soft-warning">{{ $days }} Days</span>
                                            @else
                                                <span class="badge badge-soft-slate">{{ $days }} Days</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('pharmacy.returns.index') }}" class="btn btn-outline-warning btn-sm py-1 px-2" title="Return to distributor">
                                                Return
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="bi bi-shield-check fs-3 d-block mb-1 text-success opacity-75"></i>
                                            All inventory shelf-life is within safe compliance windows.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- RECENT COUNTER DISPENSING & POS -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-receipt text-primary"></i> Recent Counter Dispensing & POS
                        </h6>
                        <small class="text-muted">Live patient transactions & receipts</small>
                    </div>
                    <a href="{{ route('pharmacy.sales.index') }}" class="btn btn-outline-teal btn-sm">
                        All Sales &rarr;
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Receipt #</th>
                                    <th>Customer / Rx</th>
                                    <th>Items</th>
                                    <th>Amount</th>
                                    <th class="text-end">Receipt</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentSales as $sale)
                                    <tr>
                                        <td>
                                            <a href="{{ route('pharmacy.sales.show', $sale->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-teal);">
                                                {{ $sale->receipt_number }}
                                            </a>
                                            <div class="text-muted" style="font-size: 11px;">{{ $sale->sale_date->format('M d, H:i') }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-600 text-dark">{{ $sale->customer_name ?? 'Walk-in Patient' }}</div>
                                            @if ($sale->prescription_number)
                                                <small class="text-muted"><i class="bi bi-file-medical"></i> {{ $sale->prescription_number }}</small>
                                            @else
                                                <small class="text-muted">OTC Dispensing</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-soft-slate">{{ $sale->items->count() }} items</span>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success">${{ number_format($sale->total_amount, 2) }}</span>
                                            <small class="text-muted d-block text-uppercase" style="font-size: 10px;">{{ $sale->payment_method }}</small>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('pharmacy.sales.show', $sale->id) }}" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Print Invoice">
                                                <i class="bi bi-printer"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="bi bi-receipt-cutoff fs-3 d-block mb-1 text-muted opacity-50"></i>
                                            No sales recorded yet today. Click "POS Counter" to dispense.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
