@extends('layouts.dashboard')

@section('title', 'Account Profile | SmartMedTrack')
@section('page-title', 'Account Profile')
@section('page-subtitle', 'Manage Your Basic Account & Contact Information')

@section('sidebar-menu')
    @if (Auth::user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="nav-link-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Dashboard Overview">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.organizations') }}" class="nav-link-custom {{ request()->routeIs('admin.organizations*') || request()->routeIs('admin.manufacturers') || request()->routeIs('admin.distributors') || request()->routeIs('admin.pharmacies') ? 'active' : '' }}" title="Organizations Registry">
            <i class="bi bi-building-gear"></i>
            <span>Organizations Registry</span>
        </a>
        <a href="{{ route('admin.users') }}" class="nav-link-custom {{ request()->routeIs('admin.users*') ? 'active' : '' }}" title="User Accounts">
            <i class="bi bi-people-fill"></i>
            <span>User Accounts</span>
        </a>
        <a href="{{ route('admin.batches') }}" class="nav-link-custom {{ request()->routeIs('admin.batches*') ? 'active' : '' }}" title="Batches & Recalls">
            <i class="bi bi-boxes"></i>
            <span>Batches & Recalls</span>
        </a>
        <a href="{{ route('admin.shipments') }}" class="nav-link-custom {{ request()->routeIs('admin.shipments*') ? 'active' : '' }}" title="Shipments Surveillance">
            <i class="bi bi-truck-front-fill"></i>
            <span>Shipments Tracking</span>
        </a>
        <a href="{{ route('admin.verifications') }}" class="nav-link-custom {{ request()->routeIs('admin.verifications*') ? 'active' : '' }}" title="Counterfeit Scans">
            <i class="bi bi-qr-code-scan"></i>
            <span>Counterfeit & Scans</span>
        </a>
        <a href="{{ route('admin.investigations') }}" class="nav-link-custom {{ request()->routeIs('admin.investigations*') ? 'active' : '' }}" title="Incident Investigations">
            <i class="bi bi-shield-shaded"></i>
            <span>Investigations</span>
        </a>
        <a href="{{ route('admin.audit-logs') }}" class="nav-link-custom {{ request()->routeIs('admin.audit-logs*') ? 'active' : '' }}" title="Audit Logs">
            <i class="bi bi-journal-code"></i>
            <span>Audit Trail</span>
        </a>
    @elseif (Auth::user()->role === 'manufacturer')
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
    @else
        <a href="{{ route('distributor.dashboard') }}" class="nav-link-custom {{ request()->routeIs('distributor.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
    @endif
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @if (session('success_message'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm" role="alert" style="background: rgba(16, 185, 129, 0.12); color: #065F46; border-left: 4px solid #10B981 !important;">
                    <i class="bi bi-check-circle-fill me-2"></i> <strong>Success!</strong> {{ session('success_message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom-0">
                    <h6 class="fw-bold mb-0 text-dark">Profile Details & Contact Info</h6>
                </div>
                <div class="card-body px-4 pt-0">
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- PROFILE AVATAR DISPLAY & UPLOAD -->
                        <div class="d-flex align-items-center gap-4 p-3 bg-light rounded-4 mb-4">
                            <div class="position-relative">
                                @if ($user->profile_image)
                                    <img src="{{ asset('storage/' . $user->profile_image) }}" id="avatarPreview" alt="Profile Picture" class="rounded-circle object-fit-cover shadow-sm" style="width: 84px; height: 84px; border: 3px solid var(--smt-teal);">
                                @else
                                    <div id="avatarFallback" class="rounded-circle shadow-sm" style="width: 84px; height: 84px; background: var(--smt-navy); color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; border: 3px solid var(--smt-teal);">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <img src="#" id="avatarPreview" alt="Profile Picture" class="rounded-circle object-fit-cover shadow-sm d-none" style="width: 84px; height: 84px; border: 3px solid var(--smt-teal);">
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <label for="profile_image" class="form-label fw-bold text-dark mb-1">Profile Image</label>
                                <input type="file" name="profile_image" id="profile_image" class="form-control form-control-sm @error('profile_image') is-invalid @enderror" accept="image/*" onchange="previewUserAvatar(event)">
                                <small class="text-muted d-block mt-1" style="font-size: 11px;">Upload a personal avatar (PNG, JPG, WEBP, max 2MB).</small>
                                @error('profile_image')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Full Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Email Address (Read Only)</label>
                                <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Phone Number</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" required>
                                @error('phone')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Assigned Role</label>
                                <input type="text" class="form-control bg-light text-capitalize" value="{{ str_replace('_', ' ', $user->role) }}" readonly disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Organization / Entity Name</label>
                                <input type="text" class="form-control bg-light" value="{{ $user->organization_name }}" readonly disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Account Status</label>
                                <div>
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-semibold text-capitalize">{{ $user->status }}</span>
                                </div>
                            </div>

                            @if ($user->role !== 'admin')
                                <div class="col-12"><hr class="my-2"></div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small text-dark">Street Address</label>
                                    <input type="text" name="address" class="form-control" value="{{ old('address', $user->role === 'manufacturer' ? $user->manufacturerProfile->address : $user->distributorProfile->address) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">City</label>
                                    <input type="text" name="city" class="form-control" value="{{ old('city', $user->role === 'manufacturer' ? $user->manufacturerProfile->city : $user->distributorProfile->city) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">State</label>
                                    <input type="text" name="state" class="form-control" value="{{ old('state', $user->role === 'manufacturer' ? $user->manufacturerProfile->state : $user->distributorProfile->state) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-dark">PIN Code</label>
                                    <input type="text" name="pin_code" class="form-control" value="{{ old('pin_code', $user->role === 'manufacturer' ? $user->manufacturerProfile->pin_code : $user->distributorProfile->pin_code) }}">
                                </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn text-white px-4 py-2.5 fw-bold rounded-3" style="background: #00BFA6; border: none; box-shadow: 0 4px 14px rgba(0, 191, 166, 0.35);">
                                <i class="bi bi-check-circle-fill me-1.5"></i> Save Profile Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- SECURITY & CHANGE PASSWORD CARD -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom-0">
                    <h6 class="fw-bold mb-0 text-dark">Security & Password Management</h6>
                </div>
                <div class="card-body px-4 pt-0">
                    <form method="POST" action="{{ route('profile.password.update') }}">
                        @csrf

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Current Password <span class="text-danger">*</span></label>
                                <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="Enter current password" required>
                                @error('current_password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">New Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimum 8 characters" required>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Confirm New Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Re-type new password" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn text-white px-4 py-2.5 fw-bold rounded-3" style="background: #0F172A; border: none; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.25);">
                                <i class="bi bi-shield-lock-fill me-1.5"></i> Update Account Password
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
