@extends('layouts.distributor')

@section('title', 'Distributor / Pharmacy Company Profile | SmartMedTrack')
@section('page-title', 'Company Profile & Distribution Licenses')
@section('page-subtitle', 'Maintain Organization Credentials, GDP Licensing, Cold Storage Specs & Distribution Hubs')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="row justify-content-center">
        <div class="col-xl-11">
            <!-- Header card / Status banner -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
                <div class="p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3" style="background: linear-gradient(135deg, rgba(20, 36, 58, 0.03) 0%, rgba(15, 157, 146, 0.05) 100%); border-bottom: 1px solid var(--smt-border);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-tile-teal rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                            <i class="bi bi-building fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1 text-dark">Distributor Profile & Regulatory Licensing</h4>
                            <p class="text-muted small mb-0">Update organization details, distribution permits, GDP compliance and storage capabilities</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge badge-soft-teal px-3 py-2 rounded-pill fw-semibold fs-6">
                            <i class="bi bi-patch-check-fill me-1"></i> Verified Supply Partner
                        </span>
                    </div>
                </div>

                <div class="card-body p-4 pt-4">
                    <form method="POST" action="{{ route('distributor.profile.update') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- SECTION 1: LOGO & BASIC IDENTITY -->
                        <div class="p-4 rounded-4 mb-4 d-flex flex-column flex-sm-row align-items-sm-center gap-4 bg-light border">
                            <div class="position-relative flex-shrink-0">
                                @if ($profile->logo)
                                    <img src="{{ asset('storage/' . $profile->logo) }}" id="companyLogoPreview" alt="Organization Logo" class="rounded-3 object-fit-contain p-2 bg-white border border-2 shadow-sm" style="width: 100px; height: 100px; border-color: var(--smt-teal) !important;">
                                @else
                                    <div id="companyLogoFallback" class="rounded-3 shadow-sm d-flex align-items-center justify-content-center bg-white border border-2" style="width: 100px; height: 100px; border-color: var(--smt-teal) !important; color: var(--smt-teal); font-size: 40px;">
                                        <i class="bi bi-truck"></i>
                                    </div>
                                    <img src="#" id="companyLogoPreview" alt="Organization Logo" class="rounded-3 object-fit-contain p-2 bg-white border border-2 shadow-sm d-none" style="width: 100px; height: 100px; border-color: var(--smt-teal) !important;">
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <label for="logo" class="form-label fw-bold mb-1 text-dark">Organization Official Logo / Emblem</label>
                                <input type="file" name="logo" id="logo" class="form-control rounded-3 @error('logo') is-invalid @enderror" accept="image/*" onchange="previewDistributorLogo(event)">
                                <small class="text-muted d-block mt-1">Upload your company emblem or distribution branch insignia (PNG, JPG, WEBP, max 2MB).</small>
                                @error('logo')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- SECTION 2: COMPANY & LEGAL LICENSING INFO -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <div class="icon-tile-teal rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="bi bi-card-checklist text-teal"></i>
                                </div>
                                <h6 class="fw-bold mb-0 text-dark">1. Organization & Regulatory Licenses</h6>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold small text-dark">Organization Name <span class="text-danger">*</span></label>
                                    <input type="text" name="organization_name" class="form-control rounded-3 @error('organization_name') is-invalid @enderror" value="{{ old('organization_name', $profile->organization_name) }}" required>
                                    @error('organization_name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small text-dark">Organization Type <span class="text-danger">*</span></label>
                                    <select name="organization_type" class="form-select rounded-3 @error('organization_type') is-invalid @enderror" required>
                                        <option value="distributor" {{ old('organization_type', $profile->organization_type) === 'distributor' ? 'selected' : '' }}>Wholesale Distributor</option>
                                        <option value="pharmacy" {{ old('organization_type', $profile->organization_type) === 'pharmacy' ? 'selected' : '' }}>Retail Pharmacy / Hospital</option>
                                    </select>
                                    @error('organization_type')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Business Registration No.</label>
                                    <input type="text" name="registration_number" class="form-control rounded-3 font-monospace @error('registration_number') is-invalid @enderror" placeholder="e.g. REG-889201" value="{{ old('registration_number', $profile->registration_number) }}">
                                    @error('registration_number')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Drug Distribution License <span class="text-danger">*</span></label>
                                    <input type="text" name="license_number" class="form-control rounded-3 font-monospace @error('license_number') is-invalid @enderror" placeholder="e.g. DL-20B-9982" value="{{ old('license_number', $profile->license_number) }}" required>
                                    @error('license_number')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Good Distribution Practice (GDP) License</label>
                                    <input type="text" name="gdp_license" class="form-control rounded-3 font-monospace" placeholder="e.g. GDP-CERT-2026-X" value="{{ old('gdp_license', $profile->gdp_license) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Tax / GST Number</label>
                                    <input type="text" name="tax_gst_number" class="form-control rounded-3 font-monospace" placeholder="e.g. 29ABCDE1234F1Z5" value="{{ old('tax_gst_number', $profile->tax_gst_number) }}">
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 3: LOCATIONS & WAREHOUSING SPECS -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <div class="icon-tile-danger rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="bi bi-geo-alt text-danger"></i>
                                </div>
                                <h6 class="fw-bold mb-0 text-dark">2. Warehousing & Operating Facilities</h6>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">Registered Office Address <span class="text-danger">*</span></label>
                                    <textarea name="address" rows="2" class="form-control rounded-3 @error('address') is-invalid @enderror" required>{{ old('address', $profile->address) }}</textarea>
                                    @error('address')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">Main Logistics / Warehouse Facility Location</label>
                                    <textarea name="warehouse_location" rows="2" class="form-control rounded-3" placeholder="Hub Plot No., Logistics Park, Industrial Zone">{{ old('warehouse_location', $profile->warehouse_location) }}</textarea>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">City <span class="text-danger">*</span></label>
                                    <input type="text" name="city" class="form-control rounded-3 @error('city') is-invalid @enderror" value="{{ old('city', $profile->city) }}" required>
                                    @error('city')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">State / Province <span class="text-danger">*</span></label>
                                    <input type="text" name="state" class="form-control rounded-3 @error('state') is-invalid @enderror" value="{{ old('state', $profile->state) }}" required>
                                    @error('state')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Postal / PIN Code <span class="text-danger">*</span></label>
                                    <input type="text" name="pin_code" class="form-control rounded-3 font-monospace @error('pin_code') is-invalid @enderror" value="{{ old('pin_code', $profile->pin_code) }}" required>
                                    @error('pin_code')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 4: CONTACT, LOGISTICS & CERTIFICATIONS -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <div class="icon-tile-navy rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="bi bi-shield-check text-primary"></i>
                                </div>
                                <h6 class="fw-bold mb-0 text-dark">3. Cold-Chain Specifications & Contacts</h6>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Authorized Officer / Representative</label>
                                    <input type="text" name="authorized_person" class="form-control rounded-3" placeholder="Full name of regulatory contact" value="{{ old('authorized_person', $profile->authorized_person) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Official Contact Phone</label>
                                    <input type="text" name="contact_number" class="form-control rounded-3" placeholder="+1 (555) 000-0000" value="{{ old('contact_number', $profile->contact_number) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Official Inquiries Email</label>
                                    <input type="email" name="official_email" class="form-control rounded-3" placeholder="supply@distributor.com" value="{{ old('official_email', $profile->official_email) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">Cold Chain & Storage Capacity Specs</label>
                                    <input type="text" name="cold_storage_capacity" class="form-control rounded-3" placeholder="e.g. 5,000 cu.m (-20°C to +8°C certified)" value="{{ old('cold_storage_capacity', $profile->cold_storage_capacity) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">Accreditations & Certifications</label>
                                    <input type="text" name="certifications" class="form-control rounded-3" placeholder="e.g. WHO-GDP, ISO 9001:2015, FDA Registered" value="{{ old('certifications', $profile->certifications) }}">
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-semibold small text-dark">Upload Regulatory License / Audit Document</label>
                                    <input type="file" name="document_file" class="form-control rounded-3 @error('document_file') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted d-block mt-1">Upload verified PDF or scanned certificates (Max 5MB).</small>
                                    @if ($profile->documents)
                                        <div class="mt-2">
                                            <a href="{{ asset('storage/' . $profile->documents) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                                <i class="bi bi-file-earmark-pdf text-danger me-1"></i> View Current Attached Document
                                            </a>
                                        </div>
                                    @endif
                                    @error('document_file')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
                            <a href="{{ route('distributor.dashboard') }}" class="btn btn-outline-secondary px-4 rounded-pill fw-semibold">Cancel</a>
                            <button type="submit" class="btn btn-teal px-4 rounded-pill fw-semibold text-white shadow-sm">
                                <i class="bi bi-check2-circle me-1"></i> Save Company Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewDistributorLogo(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('companyLogoPreview');
                const fallback = document.getElementById('companyLogoFallback');
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                if (fallback) fallback.classList.add('d-none');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
