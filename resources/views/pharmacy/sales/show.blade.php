@extends('layouts.pharmacy')

@section('title', 'Receipt ' . $sale->receipt_number . ' — SmartMedTrack')
@section('page-title', 'Patient Dispensing Receipt')
@section('page-subtitle', 'Receipt #' . $sale->receipt_number)

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">

            <!-- ACTIONS STRIP -->
            <div class="d-flex align-items-center justify-content-between mb-3 d-print-none">
                <a href="{{ route('pharmacy.sales.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to Sales Ledger
                </a>
                <div class="d-flex gap-2">
                    <a href="{{ route('pharmacy.sales.create') }}" class="btn btn-teal btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> New Sale / POS
                    </a>
                    <button onclick="window.print()" class="btn btn-outline-teal btn-sm">
                        <i class="bi bi-printer me-1"></i> Print Tax Receipt
                    </button>
                </div>
            </div>

            <!-- INVOICE RECEIPT CARD -->
            <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius: 16px; background: #ffffff;">
                <!-- RECEIPT HEADER -->
                <div class="row justify-content-between align-items-start pb-4 border-bottom gy-3">
                    <div class="col-sm-7">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div style="width: 38px; height: 38px; border-radius: 10px; background: #0F766E; display: flex; align-items: center; justify-content: center; color: #fff;">
                                <i class="bi bi-hospital fs-5"></i>
                            </div>
                            <h4 class="fw-800 text-dark mb-0">{{ Auth::user()->distributorProfile->company_name ?? Auth::user()->name }}</h4>
                        </div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem;">
                            {{ Auth::user()->distributorProfile->address ?? 'Licensed Dispensary Counter' }}<br>
                            {{ Auth::user()->distributorProfile->city ?? '' }}, {{ Auth::user()->distributorProfile->state ?? '' }} {{ Auth::user()->distributorProfile->postal_code ?? '' }}
                        </p>
                        <div class="text-muted" style="font-size: 0.8rem;">
                            <span>License #: <strong>{{ Auth::user()->distributorProfile->license_number ?? 'PHARM-LIC-VALID' }}</strong></span> &bull;
                            <span>Phone: {{ Auth::user()->distributorProfile->phone_number ?? Auth::user()->phone ?? 'N/A' }}</span>
                        </div>
                    </div>

                    <div class="col-sm-5 text-sm-end">
                        <span class="badge badge-soft-teal text-uppercase px-3 py-1.5 mb-2" style="font-size: 0.75rem;">Official Cash Receipt</span>
                        <h5 class="fw-800 text-dark mb-1">{{ $sale->receipt_number }}</h5>
                        <div class="text-muted" style="font-size: 0.85rem;">
                            Date: {{ $sale->sale_date ? $sale->sale_date->format('M d, Y &bull; h:i A') : $sale->created_at->format('M d, Y &bull; h:i A') }}
                        </div>
                        <div class="text-muted text-uppercase" style="font-size: 0.8rem;">
                            Payment: <strong>{{ $sale->payment_method }}</strong>
                        </div>
                    </div>
                </div>

                <!-- PATIENT & DOCTOR INFO -->
                <div class="row py-3 border-bottom gy-3">
                    <div class="col-sm-6">
                        <small class="text-muted d-block text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">Patient / Customer</small>
                        <span class="fw-bold text-dark fs-6">{{ $sale->customer_name ?? 'Walk-in Patient' }}</span>
                        @if ($sale->customer_phone)
                            <div class="text-muted" style="font-size: 0.85rem;"><i class="bi bi-telephone me-1"></i> {{ $sale->customer_phone }}</div>
                        @endif
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <small class="text-muted d-block text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">Prescription Reference</small>
                        @if ($sale->prescription_number)
                            <span class="fw-bold text-primary fs-6">{{ $sale->prescription_number }}</span>
                            <div class="text-muted" style="font-size: 0.85rem;">Prescriber: {{ $sale->doctor_name ?? 'Attending Doctor' }}</div>
                        @else
                            <span class="badge badge-soft-slate">Over-The-Counter (OTC)</span>
                        @endif
                    </div>
                </div>

                <!-- ITEMS TABLE -->
                <div class="table-responsive my-4">
                    <table class="table table-custom">
                        <thead>
                            <tr class="bg-light">
                                <th style="width: 5%;">#</th>
                                <th style="width: 45%;">Medicine / Item Description</th>
                                <th style="width: 20%;">Batch #</th>
                                <th style="width: 10%;" class="text-center">Qty</th>
                                <th style="width: 10%;" class="text-end">Price</th>
                                <th style="width: 10%;" class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sale->items as $idx => $item)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $item->item_name }}</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-soft-slate fw-mono">{{ $item->batch_number }}</span>
                                    </td>
                                    <td class="text-center fw-bold">{{ $item->quantity }}</td>
                                    <td class="text-end">${{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-end fw-bold">${{ number_format($item->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- FINANCIAL TOTALS -->
                <div class="row justify-content-end mb-4">
                    <div class="col-sm-6 col-md-5">
                        <div class="d-flex justify-content-between py-1" style="font-size: 0.9rem;">
                            <span class="text-muted">Subtotal:</span>
                            <span class="fw-bold">${{ number_format($sale->subtotal, 2) }}</span>
                        </div>
                        @if ($sale->discount_amount > 0)
                            <div class="d-flex justify-content-between py-1 text-danger" style="font-size: 0.9rem;">
                                <span>Discount:</span>
                                <span>-${{ number_format($sale->discount_amount, 2) }}</span>
                            </div>
                        @endif
                        @if ($sale->tax_amount > 0)
                            <div class="d-flex justify-content-between py-1" style="font-size: 0.9rem;">
                                <span class="text-muted">Tax:</span>
                                <span>+${{ number_format($sale->tax_amount, 2) }}</span>
                            </div>
                        @endif
                        <hr class="my-2">
                        <div class="d-flex justify-content-between py-1">
                            <span class="fw-800 text-dark fs-6">Grand Total:</span>
                            <span class="fw-800 text-success fs-5">${{ number_format($sale->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- NOTES & LEGAL SIGN-OFF -->
                @if ($sale->notes)
                    <div class="p-3 rounded-3 mb-4" style="background: var(--smt-border-subtle); font-size: 0.85rem;">
                        <strong>Dosage / Instructions:</strong> {{ $sale->notes }}
                    </div>
                @endif

                <div class="text-center pt-3 border-top text-muted" style="font-size: 0.75rem;">
                    Thank you for choosing {{ Auth::user()->distributorProfile->company_name ?? 'SmartMedTrack Dispensary' }}. Keep this receipt for warranty and prescription verification.<br>
                    Traceability & Serial Provenance recorded on SmartMedTrack National Ledger.
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
