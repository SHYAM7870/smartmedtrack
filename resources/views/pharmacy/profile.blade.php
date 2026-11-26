@extends('layouts.pharmacy')

@section('title', 'Manage Pharmacy Profile — SmartMedTrack')
@section('page-title', 'Pharmacy & Dispensary Profile')
@section('page-subtitle', 'Facility Credentials, Licensure & Dispensing Operation Details')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-11">

            <!-- PROFILE SUMMARY HEADER -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 18px; overflow: hidden;">
                <div class="p-4 text-white" style="background: linear-gradient(135deg, #14243A 0%, #1A314E 50%, #0F766E 100%);">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width: 64px; height: 64px; background: rgba(255, 255, 255, 0.15); border: 2px solid rgba(255, 255, 255, 0.3); border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; color: #fff;">
                                <i class="bi bi-hospital"></i>
                            </div>
                            <div>
                                <h4 class="fw-800 mb-1 text-white">{{ $profile->company_name ?? $user->name }}</h4>
                                <div class="d-flex flex-wrap align-items-center gap-2 text-white-50" style="font-size: 0.85rem;">
                                    <span><i class="bi bi-patch-check-fill text-warning me-1"></i> License: <strong>{{ $profile->license_number ?? 'PENDING' }}</strong></span>
                                    <span>&bull;</span>
                                    <span><i class="bi bi-geo-alt me-1"></i> {{ $profile->city ?? 'City' }}, {{ $profile->state ?? 'Region' }}</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="badge px-3 py-2 rounded-pill bg-success-subtle text-success border border-success-subtle fw-bold" style="font-size: 0.8rem;">
                                <i class="bi bi-check-circle-fill me-1"></i> GPP Verified Node
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PROFILE EDIT FORM -->
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h5 class="fw-bold mb-0" style="font-size: 1.05rem;">
                        <i class="bi bi-sliders me-1.5" style="color: var(--smt-teal);"></i> Pharmacy Operating Credentials
                    </h5>
                    <small class="text-muted">Ensure all details conform with national drug authority licensing guidelines.</small>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('pharmacy.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3">
                            <!-- Company / Pharmacy Name -->
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Pharmacy / Dispensary Legal Name <span class="text-danger">*</span></label>
                                <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $profile->company_name ?? $user->name) }}" required>
                            </div>

                            <!-- License Number -->
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Drug Retail License # <span class="text-danger">*</span></label>
                                <input type="text" name="license_number" class="form-control" value="{{ old('license_number', $profile->license_number ?? '') }}" required placeholder="e.g. PHARM-2026-WB-8891">
                            </div>

                            <!-- Pharmacist-in-Charge -->
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Supervising / In-Charge Pharmacist</label>
                                <input type="text" name="pharmacist_in_charge" class="form-control" value="{{ old('pharmacist_in_charge', $profile->pharmacist_in_charge ?? $user->name) }}" placeholder="e.g. Dr. Jane Doe, PharmD">
                            </div>

                            <!-- Phone Number -->
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Direct Phone / Hot-line</label>
                                <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $profile->phone_number ?? '') }}" placeholder="+1 (555) 019-2834">
                            </div>

                            <!-- Operating Hours -->
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Dispensary Operating Hours</label>
                                <input type="text" name="operating_hours" class="form-control" value="{{ old('operating_hours', $profile->operating_hours ?? 'Mon-Sat: 08:00 AM - 10:00 PM') }}" placeholder="e.g. 24/7 or 8 AM - 10 PM">
                            </div>

                            <!-- Facility Logo -->
                            <div class="col-md-6">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Pharmacy Branding Logo / Seal</label>
                                <input type="file" name="logo" class="form-control" accept="image/*">
                                <small class="text-muted">Formats: PNG, JPG, WEBP (Max 2MB)</small>
                            </div>

                            <!-- Street Address -->
                            <div class="col-12">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Physical Facility Address</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address', $profile->address ?? '') }}" placeholder="124 Healthcare Boulevard, Suite 101">
                            </div>

                            <!-- City, State, Postal Code -->
                            <div class="col-md-4">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">City</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city', $profile->city ?? '') }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">State / Province</label>
                                <input type="text" name="state" class="form-control" value="{{ old('state', $profile->state ?? '') }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-600" style="font-size: 0.85rem;">Postal / ZIP Code</label>
                                <input type="text" name="postal_code" class="form-control" value="{{ old('postal_code', $profile->postal_code ?? '') }}">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('pharmacy.dashboard') }}" class="btn btn-outline-secondary px-3" style="border-radius: 10px;">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-teal px-4" style="border-radius: 10px;">
                                <i class="bi bi-check-lg me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
