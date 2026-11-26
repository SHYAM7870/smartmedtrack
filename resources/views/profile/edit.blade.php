@extends('layouts.app')

@section('title', 'Account Profile | SmartMedTrack')
@section('page-title', 'Account Profile')
@section('page-subtitle', 'Manage Your Basic Account & Contact Information')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @if (session('success_message'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm" role="alert" style="background: rgba(16, 185, 129, 0.12); color: #065F46; border-left: 4px solid #10B981 !important;">
                    <i class="bi bi-check-circle-fill me-2"></i> <strong>Success!</strong> {{ session('success_message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="card border-0 shadow-sm rounded-4 mb-4" style="background:var(--smt-card-bg, #ffffff);border:1px solid var(--smt-border-color, #e4eaf2) !important;">
                <div class="card-header py-3 px-4 border-bottom-0" style="background:transparent;">
                    <h6 class="fw-bold mb-0" style="color:var(--smt-text-dark, #172b4d);">Profile Details & Contact Info</h6>
                </div>
                <div class="card-body px-4 pt-0">
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- PROFILE AVATAR DISPLAY & UPLOAD -->
                        <div class="d-flex align-items-center gap-4 p-3 rounded-4 mb-4" style="background:var(--smt-soft-bg, #f4f7fb);border:1px solid var(--smt-border-color, #e4eaf2);">
                            <div class="position-relative">
                                @if ($user->profile_image)
                                    <img src="{{ asset('storage/' . $user->profile_image) }}" id="avatarPreview" alt="Profile Picture" class="rounded-circle object-fit-cover shadow-sm" style="width: 84px; height: 84px; border: 3px solid var(--smt-primary-teal, #0d9488);">
                                @else
                                    <div id="avatarFallback" class="rounded-circle shadow-sm" style="width: 84px; height: 84px; background: var(--smt-primary-navy, #10213d); color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; border: 3px solid var(--smt-primary-teal, #0d9488);">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <img src="#" id="avatarPreview" alt="Profile Picture" class="rounded-circle object-fit-cover shadow-sm d-none" style="width: 84px; height: 84px; border: 3px solid var(--smt-primary-teal, #0d9488);">
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <label for="profile_image" class="form-label fw-bold mb-1" style="color:var(--smt-text-dark, #172b4d);">Profile Image</label>
                                <input type="file" name="profile_image" id="profile_image" class="form-control form-control-sm @error('profile_image') is-invalid @enderror" accept="image/*" onchange="previewUserAvatar(event)">
                                <small class="text-muted d-block mt-1" style="font-size: 11px;">Upload a personal avatar (PNG, JPG, WEBP, max 2MB).</small>
                                @error('profile_image')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">First Name</label>
                                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name', $user->first_name) }}" required>
                                @error('first_name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">Last Name</label>
                                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name', $user->last_name) }}" required>
                                @error('last_name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">Email Address (Read Only)</label>
                                <input type="email" class="form-control" style="background:var(--smt-soft-bg, #f4f7fb);border-color:var(--smt-border-color, #e4eaf2);" value="{{ $user->email }}" readonly disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">Phone Number</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" required>
                                @error('phone')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">Assigned Role</label>
                                <input type="text" class="form-control text-capitalize" style="background:var(--smt-soft-bg, #f4f7fb);border-color:var(--smt-border-color, #e4eaf2);" value="{{ str_replace('_', ' ', $user->role) }}" readonly disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">Organization / Entity Name</label>
                                <input type="text" class="form-control" style="background:var(--smt-soft-bg, #f4f7fb);border-color:var(--smt-border-color, #e4eaf2);" value="{{ $user->organization_name }}" readonly disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">Account Status</label>
                                <div>
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-semibold text-capitalize">{{ $user->status }}</span>
                                </div>
                            </div>

                            <div class="col-12"><hr class="my-2" style="border-color:var(--smt-border-color, #e4eaf2);"></div>

                            @if ($user->role === 'admin')
                                <div class="col-12">
                                    <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">Authority Headquarters / Command Center Address</label>
                                    <input type="text" name="address" class="form-control" value="{{ old('address', $authoritySettings['address'] ?? 'National Medicine Regulatory Authority HQ') }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">City</label>
                                    <input type="text" name="city" class="form-control" value="{{ old('city', $authoritySettings['city'] ?? 'Washington') }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">State / Jurisdiction</label>
                                    <input type="text" name="state" class="form-control" value="{{ old('state', $authoritySettings['state'] ?? 'DC') }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">Postal / PIN Code</label>
                                    <input type="text" name="pin_code" class="form-control" value="{{ old('pin_code', $authoritySettings['pin_code'] ?? '20001') }}">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">Regulatory Oversight Jurisdiction</label>
                                    <input type="text" name="jurisdiction" class="form-control" value="{{ old('jurisdiction', $authoritySettings['jurisdiction'] ?? 'National Pharmaceutical Supply Chain Oversight & Track-and-Trace') }}">
                                </div>
                            @else
                                <div class="col-12">
                                    <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">Street Address</label>
                                    <input type="text" name="address" class="form-control" value="{{ old('address', $user->role === 'manufacturer' ? ($user->manufacturerProfile->address ?? '') : ($user->distributorProfile->address ?? '')) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">City</label>
                                    <input type="text" name="city" class="form-control" value="{{ old('city', $user->role === 'manufacturer' ? ($user->manufacturerProfile->city ?? '') : ($user->distributorProfile->city ?? '')) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">State</label>
                                    <input type="text" name="state" class="form-control" value="{{ old('state', $user->role === 'manufacturer' ? ($user->manufacturerProfile->state ?? '') : ($user->distributorProfile->state ?? '')) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">PIN Code</label>
                                    <input type="text" name="pin_code" class="form-control" value="{{ old('pin_code', $user->role === 'manufacturer' ? ($user->manufacturerProfile->pin_code ?? '') : ($user->distributorProfile->pin_code ?? '')) }}">
                                </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="smt-btn smt-btn-primary px-4 py-2 fw-bold">
                                <i class="bi bi-check-circle-fill me-1"></i> Save Profile Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- SECURITY & CHANGE PASSWORD CARD -->
            <div class="card border-0 shadow-sm rounded-4 mb-4" style="background:var(--smt-card-bg, #ffffff);border:1px solid var(--smt-border-color, #e4eaf2) !important;">
                <div class="card-header py-3 px-4 border-bottom-0" style="background:transparent;">
                    <h6 class="fw-bold mb-0" style="color:var(--smt-text-dark, #172b4d);">Security & Password Management</h6>
                </div>
                <div class="card-body px-4 pt-0">
                    <form method="POST" action="{{ route('profile.password.update') }}">
                        @csrf

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">Current Password <span class="text-danger">*</span></label>
                                <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="Enter current password" required>
                                @error('current_password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">New Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimum 8 characters" required>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small" style="color:var(--smt-text-dark, #172b4d);">Confirm New Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Re-type new password" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="smt-btn smt-btn-primary px-4 py-2 fw-bold">
                                <i class="bi bi-shield-lock-fill me-1"></i> Update Account Password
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
    function previewUserAvatar(event) {
        const input = event.target;
        const preview = document.getElementById('avatarPreview');
        const fallback = document.getElementById('avatarFallback');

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
