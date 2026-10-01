@extends('layouts.dashboard')

@section('title', 'Manufacturer Company Profile | SmartMedTrack')
@section('page-title', 'Manufacturer Company Profile')
@section('page-subtitle', 'Maintain Organization Specs, Licenses, Certifications & Regulatory Records')

@section('sidebar-menu')
    <a href="{{ route('manufacturer.dashboard') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('manufacturer.products.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.products.*') ? 'active' : '' }}">
        <i class="bi bi-capsule"></i>
        <span>Medicines & Products</span>
    </a>
    <a href="{{ route('manufacturer.rawmaterials.index') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.rawmaterials.*') ? 'active' : '' }}">
        <i class="bi bi-layers-half"></i>
        <span>Raw Materials</span>
    </a>
    <a href="{{ route('manufacturer.profile') }}" class="nav-link-custom {{ request()->routeIs('manufacturer.profile') ? 'active' : '' }}">
        <i class="bi bi-building"></i>
        <span>Company Profile</span>
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-11">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom-0">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Organization Profile & Regulatory Information</h5>
                        <small class="text-muted" style="font-size: 11px;">Update company licensing, factory locations, certifications and authorized credentials</small>
                    </div>
                    <span class="badge bg-teal-subtle text-teal-custom px-3 py-2 rounded-pill fw-semibold" style="background: rgba(13,148,136,0.1); color: var(--smt-teal);">
                        <i class="bi bi-patch-check-fill me-1"></i> Verified Manufacturing Partner
                    </span>
                </div>

                <div class="card-body px-4 pt-2">
                    <form method="POST" action="{{ route('manufacturer.profile.update') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- SECTION 1: LOGO & BASIC IDENTITY -->
                        <div class="p-3 bg-light rounded-4 mb-4 d-flex align-items-center gap-4">
                            <div class="position-relative">
                                @if ($profile->logo)
                                    <img src="{{ asset('storage/' . $profile->logo) }}" id="companyLogoPreview" alt="Company Logo" class="rounded-3 object-fit-contain bg-white shadow-sm p-2" style="width: 90px; height: 90px; border: 2px solid var(--smt-teal);">
                                @else
                                    <div id="companyLogoFallback" class="rounded-3 shadow-sm" style="width: 90px; height: 90px; background: var(--smt-navy); color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 36px; font-weight: 800; border: 2px solid var(--smt-teal);">
                                        <i class="bi bi-building"></i>
                                    </div>
                                    <img src="#" id="companyLogoPreview" alt="Company Logo" class="rounded-3 object-fit-contain bg-white shadow-sm p-2 d-none" style="width: 90px; height: 90px; border: 2px solid var(--smt-teal);">
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <label for="logo" class="form-label fw-bold text-dark mb-1">Company Official Logo</label>
                                <input type="file" name="logo" id="logo" class="form-control form-control-sm @error('logo') is-invalid @enderror" accept="image/*" onchange="previewCompanyLogo(event)">
                                <small class="text-muted d-block mt-1" style="font-size: 11px;">Upload your company emblem or pharmaceutical brand logo (PNG, JPG, WEBP, max 2MB).</small>
                                @error('logo')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- SECTION 2: COMPANY & LEGAL LICENSING INFO -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <i class="bi bi-card-checklist text-primary fs-5"></i>
                                <h6 class="fw-bold mb-0 text-dark">1. Legal & Regulatory Licenses</h6>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $profile->company_name) }}" required>
                                    @error('company_name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">Registration Number <span class="text-danger">*</span></label>
                                    <input type="text" name="registration_number" class="form-control @error('registration_number') is-invalid @enderror" value="{{ old('registration_number', $profile->registration_number) }}" required>
                                    @error('registration_number')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Manufacturer License <span class="text-danger">*</span></label>
                                    <input type="text" name="license_number" class="form-control @error('license_number') is-invalid @enderror" value="{{ old('license_number', $profile->license_number) }}" required>
                                    @error('license_number')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Pharmaceutical License</label>
                                    <input type="text" name="pharma_license" class="form-control" placeholder="e.g. PHARM-LIC-9908" value="{{ old('pharma_license', $profile->pharma_license) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Tax / GST Information</label>
                                    <input type="text" name="tax_gst_number" class="form-control" placeholder="e.g. 27AABCU9603R1ZM" value="{{ old('tax_gst_number', $profile->tax_gst_number) }}">
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 3: LOCATIONS & CONTACT DETAILS -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <i class="bi bi-geo-alt text-danger fs-5"></i>
                                <h6 class="fw-bold mb-0 text-dark">2. Addresses & Factory Locations</h6>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">Registered Headquarters Address <span class="text-danger">*</span></label>
                                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2" required>{{ old('address', $profile->address) }}</textarea>
                                    @error('address')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-dark">Factory / Plant Location</label>
                                    <textarea name="factory_location" class="form-control" rows="2" placeholder="Facility Plot 41-45, Biotech Pharma SEZ Industrial Corridor">{{ old('factory_location', $profile->factory_location) }}</textarea>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">City</label>
                                    <input type="text" name="city" class="form-control" value="{{ old('city', $profile->city) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">State</label>
                                    <input type="text" name="state" class="form-control" value="{{ old('state', $profile->state) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">PIN / Postal Code</label>
                                    <input type="text" name="pin_code" class="form-control" value="{{ old('pin_code', $profile->pin_code) }}">
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 4: AUTHORIZED PERSON & COMMUNICATIONS -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <i class="bi bi-person-badge text-teal-custom fs-5" style="color: var(--smt-teal);"></i>
                                <h6 class="fw-bold mb-0 text-dark">3. Authorized Person & Contact Channels</h6>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Authorized Person / Officer</label>
                                    <input type="text" name="authorized_person" class="form-control" placeholder="e.g. Dr. Rajesh Verma (VP Regulatory Affairs)" value="{{ old('authorized_person', $profile->authorized_person) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Contact Number</label>
                                    <input type="text" name="contact_number" class="form-control" placeholder="+91 22 4589 1200" value="{{ old('contact_number', $profile->contact_number) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Official Company Email</label>
                                    <input type="email" name="official_email" class="form-control" placeholder="regulatory@pharma.com" value="{{ old('official_email', $profile->official_email) }}">
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 5: CERTIFICATIONS & DOCUMENTS -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <i class="bi bi-file-earmark-check text-warning fs-5"></i>
                                <h6 class="fw-bold mb-0 text-dark">4. Certifications & Regulatory Documents</h6>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label class="form-label fw-semibold small text-dark">Certifications (WHO-GMP, US FDA, ISO, etc.)</label>
                                    <input type="text" name="certifications" class="form-control" placeholder="e.g. WHO-GMP Certified, ISO 9001:2015, US-FDA Audited" value="{{ old('certifications', $profile->certifications) }}">
                                    <small class="text-muted" style="font-size: 11px;">Separate multiple standards with commas.</small>
                                </div>

                                <div class="col-md-5">
                                    <label class="form-label fw-semibold small text-dark">Compliance Documents (PDF / Image)</label>
                                    <input type="file" name="document_file" class="form-control form-control-sm @error('document_file') is-invalid @enderror" accept=".pdf,image/*">
                                    @if ($profile->documents)
                                        <div class="mt-1">
                                            <a href="{{ asset('storage/' . $profile->documents) }}" target="_blank" class="badge bg-primary-subtle text-primary text-decoration-none">
                                                <i class="bi bi-file-earmark-pdf me-1"></i> View Uploaded Regulatory Document
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 6: BANK & PAYMENT INFORMATION -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <i class="bi bi-bank text-success fs-5"></i>
                                <h6 class="fw-bold mb-0 text-dark">5. Bank & Settlement Information (Optional)</h6>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Bank Name</label>
                                    <input type="text" name="bank_name" class="form-control" placeholder="e.g. Standard Chartered Bank" value="{{ old('bank_name', $profile->bank_name) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">Account Number</label>
                                    <input type="text" name="bank_account_number" class="form-control" placeholder="e.g. 9812003847291" value="{{ old('bank_account_number', $profile->bank_account_number) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">IFSC / SWIFT Code</label>
                                    <input type="text" name="bank_ifsc_swift" class="form-control" placeholder="e.g. SCBL0036001" value="{{ old('bank_ifsc_swift', $profile->bank_ifsc_swift) }}">
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('manufacturer.dashboard') }}" class="btn btn-light border px-4 fw-semibold rounded-2">
                                <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
                            </a>
                            <button type="submit" class="btn text-white px-4 py-2.5 fw-bold rounded-3" style="background: #00BFA6; border: none; box-shadow: 0 4px 14px rgba(0, 191, 166, 0.35);">
                                <i class="bi bi-check-circle-fill me-1.5"></i> Save Company Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function previewCompanyLogo(event) {
        const input = event.target;
        const preview = document.getElementById('companyLogoPreview');
        const fallback = document.getElementById('companyLogoFallback');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                if (fallback) {
                    fallback.classList.add('d-none');
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
