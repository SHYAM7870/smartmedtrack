@extends('layouts.manufacturer')

@section('title', 'Manufacturer Company Profile | SmartMedTrack')
@section('page-title', 'Manufacturer Company Profile')
@section('page-subtitle', 'Maintain Organization Specs, Licenses, Certifications & Regulatory Records')

@push('styles')
<style>
    .mfg-profile-page {
        --mp-ink: var(--smt-text-dark);
        --mp-muted: var(--smt-text-muted);
        --mp-border: var(--smt-border);
        --mp-card: var(--smt-card-bg);
        color: var(--mp-ink);
    }

    .mfg-hero-card {
        background: linear-gradient(135deg, #10213D 0%, #162E54 60%, #0D9488 100%);
        border-radius: var(--smt-radius-lg);
        color: #ffffff;
        padding: 28px 32px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 16px 36px rgba(16, 33, 61, 0.16);
        margin-bottom: 24px;
        border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .mfg-hero-card::after {
        content: "";
        position: absolute;
        top: -40px;
        right: -40px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(13, 148, 136, 0.35) 0%, transparent 70%);
        pointer-events: none;
    }

    .mfg-section-card {
        background: var(--smt-card-bg);
        border: 1px solid var(--smt-card-border);
        border-radius: var(--smt-radius);
        padding: 24px 28px;
        margin-bottom: 20px;
        box-shadow: var(--smt-shadow-sm);
        transition: border-color var(--smt-transition-fast), box-shadow var(--smt-transition-fast);
    }

    .mfg-section-card:hover {
        border-color: var(--smt-card-border-hover);
    }

    .mfg-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 16px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--smt-border);
    }

    .mfg-section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
        font-size: 0.96rem;
        font-weight: 800;
        color: var(--smt-text-dark);
    }

    .mfg-section-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .mfg-logo-box {
        width: 104px;
        height: 104px;
        border-radius: 16px;
        background: #ffffff;
        border: 2px solid var(--smt-primary-teal);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 6px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        flex-shrink: 0;
        overflow: hidden;
    }

    body.dark-theme .mfg-logo-box {
        background: #091527;
        border-color: rgba(13, 148, 136, 0.6);
    }

    .mfg-logo-img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .mfg-upload-area {
        border: 2px dashed var(--smt-border);
        border-radius: var(--smt-radius-sm);
        padding: 16px 20px;
        background: rgba(148, 163, 184, 0.05);
        transition: all var(--smt-transition-fast);
    }

    .mfg-upload-area:hover {
        border-color: var(--smt-primary-teal);
        background: var(--smt-teal-subtle);
    }

    .mfg-doc-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 9999px;
        background: var(--smt-teal-light);
        color: var(--smt-teal-dark);
        font-size: 0.78rem;
        font-weight: 750;
        text-decoration: none;
        transition: opacity var(--smt-transition-fast);
    }

    .mfg-doc-pill:hover {
        opacity: 0.88;
        color: var(--smt-teal-dark);
    }

    body.dark-theme .mfg-doc-pill {
        background: rgba(13, 148, 136, 0.22);
        color: #2dd4bf;
    }
</style>
@endpush

@section('content')
<div class="mfg-profile-page">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11">

            <!-- HERO IDENTITY HEADER -->
            <div class="mfg-hero-card">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="mfg-logo-box">
                            @if ($profile->logo)
                                <img src="{{ asset('storage/' . $profile->logo) }}" id="companyLogoPreviewHero" alt="Company Logo" class="mfg-logo-img">
                            @else
                                <div id="companyLogoFallbackHero" class="text-teal" style="font-size: 2.2rem; font-weight: 800;">
                                    <i class="bi bi-building"></i>
                                </div>
                                <img src="#" id="companyLogoPreviewHero" alt="Company Logo" class="mfg-logo-img d-none">
                            @endif
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge rounded-pill px-3 py-1.5 fw-bold" style="background: rgba(13, 148, 136, 0.25); color: #5eead4; border: 1px solid rgba(94, 234, 212, 0.35);">
                                    <i class="bi bi-patch-check-fill me-1"></i> Verified Manufacturing Partner
                                </span>
                                @if($profile->license_number)
                                    <span class="badge bg-white bg-opacity-10 text-white rounded-pill px-2.5 py-1 small">
                                        LIC: {{ $profile->license_number }}
                                    </span>
                                @endif
                            </div>
                            <h3 class="fw-bold mb-1 text-white">{{ $profile->company_name ?: 'Authorized Pharmaceutical Facility' }}</h3>
                            <p class="text-white text-opacity-75 small mb-0">
                                <i class="bi bi-geo-alt me-1"></i>{{ $profile->city ? $profile->city . ($profile->state ? ', ' . $profile->state : '') : 'Facility address on record' }}
                                @if($profile->registration_number)
                                    <span class="mx-1.5 opacity-50">&bull;</span>
                                    <span>REG: {{ $profile->registration_number }}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="text-md-end">
                        <div class="small text-white text-opacity-75">National Regulatory Registry</div>
                        <div class="fw-bold text-white small mt-1">GMP Surveillance Active</div>
                    </div>
                </div>
            </div>

            <!-- FORM START -->
            <form method="POST" action="{{ route('manufacturer.profile.update') }}" enctype="multipart/form-data">
                @csrf

                <!-- SECTION 1: LOGO & VISUAL BRAND IDENTITY -->
                <div class="mfg-section-card">
                    <div class="mfg-section-head">
                        <div class="mfg-section-title">
                            <span class="mfg-section-icon" style="background: var(--smt-teal-light); color: var(--smt-primary-teal);">
                                <i class="bi bi-image"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Brand & Official Emblem</h6>
                                <div class="small text-muted">Public representation across supply chain manifests & portals</div>
                            </div>
                        </div>
                        <span class="smt-badge teal">Identity</span>
                    </div>

                    <div class="d-flex flex-column flex-md-row align-items-md-center gap-4 mfg-upload-area">
                        <div class="mfg-logo-box">
                            @if ($profile->logo)
                                <img src="{{ asset('storage/' . $profile->logo) }}" id="companyLogoPreview" alt="Company Logo" class="mfg-logo-img">
                            @else
                                <div id="companyLogoFallback" class="text-teal" style="font-size: 2.2rem; font-weight: 800;">
                                    <i class="bi bi-building"></i>
                                </div>
                                <img src="#" id="companyLogoPreview" alt="Company Logo" class="mfg-logo-img d-none">
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <label for="logo" class="form-label fw-bold mb-1">Upload Official Corporate Logo</label>
                            <input type="file" name="logo" id="logo" class="form-control form-control-sm @error('logo') is-invalid @enderror" accept="image/*" onchange="previewCompanyLogo(event)">
                            <small class="text-muted d-block mt-1">Accepts PNG, JPG, or WEBP (Max 2MB). High resolution with transparent background recommended.</small>
                            @error('logo')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: LEGAL & REGULATORY LICENSING -->
                <div class="mfg-section-card">
                    <div class="mfg-section-head">
                        <div class="mfg-section-title">
                            <span class="mfg-section-icon" style="background: var(--smt-info-bg); color: var(--smt-info);">
                                <i class="bi bi-card-checklist"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">1. Legal & Regulatory Licensing</h6>
                                <div class="small text-muted">Statutory registration numbers validated by drug control authorities</div>
                            </div>
                        </div>
                        <span class="smt-badge info">Statutory</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Company Legal Name <span class="text-danger">*</span></label>
                            <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $profile->company_name) }}" required placeholder="e.g. Apex Biotech Laboratories Ltd.">
                            @error('company_name')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Corporate Registration Number <span class="text-danger">*</span></label>
                            <input type="text" name="registration_number" class="form-control @error('registration_number') is-invalid @enderror" value="{{ old('registration_number', $profile->registration_number) }}" required placeholder="e.g. CIN-U24239MH2012PLC88410">
                            @error('registration_number')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Manufacturing License No. <span class="text-danger">*</span></label>
                            <input type="text" name="license_number" class="form-control @error('license_number') is-invalid @enderror" value="{{ old('license_number', $profile->license_number) }}" required placeholder="e.g. MFG-LIC-2024-9981">
                            @error('license_number')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">State Pharmaceutical License</label>
                            <input type="text" name="pharma_license" class="form-control" placeholder="e.g. PHARM-LIC-9908" value="{{ old('pharma_license', $profile->pharma_license) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Tax / GST Identification Number</label>
                            <input type="text" name="tax_gst_number" class="form-control" placeholder="e.g. 27AABCU9603R1ZM" value="{{ old('tax_gst_number', $profile->tax_gst_number) }}">
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: LOCATIONS & FACTORY FACILITIES -->
                <div class="mfg-section-card">
                    <div class="mfg-section-head">
                        <div class="mfg-section-title">
                            <span class="mfg-section-icon" style="background: var(--smt-danger-bg); color: var(--smt-danger);">
                                <i class="bi bi-geo-alt"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">2. Addresses & Manufacturing Facilities</h6>
                                <div class="small text-muted">Registered corporate domicile and authorized batch synthesis plant</div>
                            </div>
                        </div>
                        <span class="smt-badge danger">Facilities</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Registered Headquarters Address <span class="text-danger">*</span></label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3" required placeholder="Full registered corporate office address">{{ old('address', $profile->address) }}</textarea>
                            @error('address')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark">Manufacturing Plant / Facility Location</label>
                            <textarea name="factory_location" class="form-control" rows="3" placeholder="Facility Plot 41-45, Biotech Pharma SEZ Industrial Corridor">{{ old('factory_location', $profile->factory_location) }}</textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">City</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $profile->city) }}" placeholder="e.g. Mumbai">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">State / Region</label>
                            <input type="text" name="state" class="form-control" value="{{ old('state', $profile->state) }}" placeholder="e.g. Maharashtra">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Postal / PIN Code</label>
                            <input type="text" name="pin_code" class="form-control" value="{{ old('pin_code', $profile->pin_code) }}" placeholder="e.g. 400001">
                        </div>
                    </div>
                </div>

                <!-- SECTION 4: AUTHORIZED PERSON & COMMUNICATIONS -->
                <div class="mfg-section-card">
                    <div class="mfg-section-head">
                        <div class="mfg-section-title">
                            <span class="mfg-section-icon" style="background: var(--smt-teal-light); color: var(--smt-primary-teal);">
                                <i class="bi bi-person-badge"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">3. Authorized Personnel & Liaison</h6>
                                <div class="small text-muted">Designated regulatory officer for quality recall and audits</div>
                            </div>
                        </div>
                        <span class="smt-badge teal">Liaison</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Authorized Officer / Representative</label>
                            <input type="text" name="authorized_person" class="form-control" placeholder="e.g. Dr. Rajesh Verma (VP Regulatory)" value="{{ old('authorized_person', $profile->authorized_person) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Direct Phone / Hotline</label>
                            <input type="text" name="contact_number" class="form-control" placeholder="+91 22 4589 1200" value="{{ old('contact_number', $profile->contact_number) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Official Regulatory Email</label>
                            <input type="email" name="official_email" class="form-control" placeholder="regulatory@pharma.com" value="{{ old('official_email', $profile->official_email) }}">
                        </div>
                    </div>
                </div>

                <!-- SECTION 5: CERTIFICATIONS & REGULATORY DOCUMENTS -->
                <div class="mfg-section-card">
                    <div class="mfg-section-head">
                        <div class="mfg-section-title">
                            <span class="mfg-section-icon" style="background: var(--smt-warning-bg); color: var(--smt-warning);">
                                <i class="bi bi-patch-check"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">4. Certifications & Audit Clearance Documents</h6>
                                <div class="small text-muted">Proof of compliance with Good Manufacturing Practice (GMP) standards</div>
                            </div>
                        </div>
                        <span class="smt-badge warning">Clearance</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold small text-dark">Certifications (WHO-GMP, US FDA, ISO, etc.)</label>
                            <input type="text" name="certifications" class="form-control" placeholder="e.g. WHO-GMP Certified, ISO 9001:2015, US-FDA Audited" value="{{ old('certifications', $profile->certifications) }}">
                            <small class="text-muted d-block mt-1">Comma-separated list of recognized pharmaceutical credentials.</small>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-semibold small text-dark">Compliance Documents (PDF / Scanned Copy)</label>
                            <input type="file" name="document_file" class="form-control form-control-sm @error('document_file') is-invalid @enderror" accept=".pdf,image/*">
                            @if ($profile->documents)
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $profile->documents) }}" target="_blank" class="mfg-doc-pill">
                                        <i class="bi bi-file-earmark-pdf-fill"></i> View Active Regulatory Document
                                    </a>
                                </div>
                            @endif
                            @error('document_file')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- SECTION 6: SETTLEMENT & CLEARING INFORMATION -->
                <div class="mfg-section-card">
                    <div class="mfg-section-head">
                        <div class="mfg-section-title">
                            <span class="mfg-section-icon" style="background: var(--smt-success-bg); color: var(--smt-success);">
                                <i class="bi bi-bank"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">5. Financial & Settlement Credentials (Optional)</h6>
                                <div class="small text-muted">Commercial banking details for supply chain escrow clearance</div>
                            </div>
                        </div>
                        <span class="smt-badge success">Settlement</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Bank Institution Name</label>
                            <input type="text" name="bank_name" class="form-control" placeholder="e.g. Standard Chartered Bank" value="{{ old('bank_name', $profile->bank_name) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Commercial Account Number</label>
                            <input type="text" name="bank_account_number" class="form-control" placeholder="e.g. 9812003847291" value="{{ old('bank_account_number', $profile->bank_account_number) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">IFSC / SWIFT / BIC Code</label>
                            <input type="text" name="bank_ifsc_swift" class="form-control" placeholder="e.g. SCBL0036001" value="{{ old('bank_ifsc_swift', $profile->bank_ifsc_swift) }}">
                        </div>
                    </div>
                </div>

                <!-- FORM ACTIONS BAR -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-2 mb-5">
                    <a href="{{ route('manufacturer.dashboard') }}" class="btn smt-btn-outline">
                        <i class="bi bi-arrow-left me-1.5"></i> Back to Dashboard
                    </a>
                    <button type="submit" class="btn smt-btn-primary">
                        <i class="bi bi-check-circle-fill me-1.5"></i> Save Company Profile
                    </button>
                </div>

            </form>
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
        const previewHero = document.getElementById('companyLogoPreviewHero');
        const fallbackHero = document.getElementById('companyLogoFallbackHero');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                if (preview) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                }
                if (fallback) {
                    fallback.classList.add('d-none');
                }
                if (previewHero) {
                    previewHero.src = e.target.result;
                    previewHero.classList.remove('d-none');
                }
                if (fallbackHero) {
                    fallbackHero.classList.add('d-none');
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
