@extends('layouts.auth')

@section('title', 'Password Recovery — SmartMedTrack')

@push('styles')
<style>
:root {
    --smt-primary-navy: #071A33;
    --smt-navy-deep: #051326;
    --smt-teal: #00BFA6;
    --smt-teal-hover: #00a892;
    --smt-teal-light: rgba(0, 191, 166, 0.12);
    --smt-text-dark: #0f172a;
    --smt-text-muted: #64748b;
}

html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background-color: #030d1a;
    color: #ffffff;
}

.smt-app-container {
    position: relative;
    width: 100vw;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: radial-gradient(circle at 70% 30%, #0d2545 0%, #061528 50%, #020914 100%);
    overflow: hidden;
    padding: 24px;
    box-sizing: border-box;
}

/* Background Visual Effects */
.smt-bg-visual {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background-image: 
        radial-gradient(circle at 20% 75%, rgba(0, 191, 166, 0.18) 0%, transparent 45%),
        radial-gradient(circle at 80% 20%, rgba(13, 37, 69, 0.85) 0%, transparent 60%);
}

.smt-bg-grid {
    position: absolute;
    inset: 0;
    z-index: 1;
    opacity: 0.04;
    background-image: linear-gradient(rgba(255, 255, 255, 0.2) 1px, transparent 1px),
                      linear-gradient(90deg, rgba(255, 255, 255, 0.2) 1px, transparent 1px);
    background-size: 36px 36px;
    pointer-events: none;
}

/* Header & Footer Outer Labels */
.smt-outer-top-right {
    position: absolute;
    top: 20px;
    right: 32px;
    z-index: 10;
    text-align: right;
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.65);
    font-style: italic;
}
.smt-outer-top-right .comment-tag {
    color: var(--smt-teal);
    font-style: normal;
    font-weight: 600;
}

.smt-outer-bottom-left {
    position: absolute;
    bottom: 18px;
    left: 32px;
    z-index: 10;
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.5);
}

.smt-outer-bottom-right {
    position: absolute;
    bottom: 18px;
    right: 32px;
    z-index: 10;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.65);
}

/* Elevated Premium Center Recovery Card */
.smt-recovery-card {
    position: relative;
    z-index: 5;
    width: 100%;
    max-width: 500px;
    background: #ffffff;
    border-radius: 26px;
    padding: 2.6rem 2.8rem;
    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.12);
    color: var(--smt-text-dark);
    backdrop-filter: blur(16px);
}

/* Brand Logo Header */
.smt-brand-header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 1.8rem;
}

.smt-logo-badge {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, rgba(0, 191, 166, 0.2) 0%, rgba(7, 26, 51, 0.6) 100%);
    border: 1.5px solid var(--smt-teal);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 20px rgba(0, 191, 166, 0.35);
    flex-shrink: 0;
}

.smt-brand-title {
    font-size: 1.45rem;
    font-weight: 800;
    color: #071A33;
    letter-spacing: -0.4px;
    margin: 0;
    line-height: 1.1;
}

.smt-brand-title .brand-teal {
    color: var(--smt-teal);
}

.smt-brand-tagline {
    font-size: 0.64rem;
    font-weight: 700;
    letter-spacing: 2.2px;
    color: var(--smt-teal);
    text-transform: uppercase;
    margin-top: 2px;
}

/* Content Headings */
.smt-card-heading {
    margin-bottom: 1.5rem;
}

.smt-sub-prompt {
    font-size: 0.84rem;
    color: var(--smt-text-muted);
    line-height: 1.55;
    margin: 4px 0 0 0;
}

.smt-main-title {
    font-size: 1.75rem;
    font-weight: 800;
    color: #071A33;
    letter-spacing: -0.5px;
    margin: 0;
}

/* Form Controls */
.smt-form {
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
}

.smt-form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.smt-label {
    font-size: 0.82rem;
    font-weight: 700;
    color: #0f172a;
}

.smt-input-box {
    position: relative;
    display: flex;
    align-items: center;
}

.smt-input-icon {
    position: absolute;
    left: 14px;
    font-size: 1.1rem;
    color: #94a3b8;
    pointer-events: none;
}

.smt-input-control {
    width: 100%;
    height: 48px;
    padding: 0 16px 0 44px;
    border: 1.5px solid #e2e8f0;
    border-radius: 14px;
    font-size: 0.88rem;
    color: #0f172a;
    background: #f8fafc;
    transition: all 0.2s ease;
    outline: none;
}

.smt-input-control:focus {
    background: #ffffff;
    border-color: var(--smt-teal);
    box-shadow: 0 0 0 4px rgba(0, 191, 166, 0.14);
}

.smt-input-control.is-invalid {
    border-color: #ef4444;
    background: #fffafa;
}

.smt-inline-error {
    font-size: 0.75rem;
    color: #ef4444;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 4px;
}

/* Primary Button */
.smt-submit-btn {
    width: 100%;
    height: 50px;
    border: none;
    border-radius: 14px;
    background: linear-gradient(90deg, #071A33 0%, #0d3859 40%, #00BFA6 100%);
    color: #ffffff;
    font-size: 0.92rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    cursor: pointer;
    box-shadow: 0 8px 22px rgba(7, 26, 51, 0.25);
    transition: all 0.25s ease;
    margin-top: 0.4rem;
}

.smt-submit-btn:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(0, 191, 166, 0.32);
    background: linear-gradient(90deg, #0a254a 0%, #10436b 40%, #00d4b8 100%);
}

.smt-submit-btn:hover:not(:disabled) .smt-btn-arrow {
    transform: translateX(4px);
}

.smt-btn-arrow {
    transition: transform 0.25s ease;
    font-size: 1.1rem;
}

/* Security Shield Footnote Box */
.smt-security-note {
    background: #f0fdf9;
    border: 1px solid rgba(0, 191, 166, 0.3);
    border-radius: 14px;
    padding: 12px 16px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 1rem;
}

.smt-security-note i {
    font-size: 1.2rem;
    color: var(--smt-teal);
    margin-top: 1px;
}

.smt-security-note p {
    font-size: 0.76rem;
    color: #334155;
    margin: 0;
    line-height: 1.45;
    font-weight: 500;
}

/* Flash Messages */
.smt-flash-alert {
    padding: 14px 16px;
    border-radius: 14px;
    font-size: 0.82rem;
    font-weight: 500;
    margin-bottom: 1.2rem;
}

.smt-flash-success {
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.smt-flash-error {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

/* Footer Link */
.smt-back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.82rem;
    font-weight: 700;
    color: #64748b;
    text-decoration: none;
    transition: color 0.2s;
    margin-top: 1.2rem;
}

.smt-back-link:hover {
    color: var(--smt-teal);
}
</style>
@endpush

@section('content')
<div class="smt-app-container">

    <!-- Background Atmospheric Lighting -->
    <div class="smt-bg-visual"></div>
    <div class="smt-bg-grid"></div>

    <!-- Outer Frame Labels -->
    <div class="smt-outer-top-right">
        <span class="comment-tag">// Security & Integrity First</span><br>
        Encrypted Account Authorization
    </div>

    <div class="smt-outer-bottom-left">
        &copy; 2026 SmartMedTrack. All rights reserved.
    </div>

    <div class="smt-outer-bottom-right">
        <span>Safe Medicines. Stronger Communities.</span>
    </div>

    <!-- Main Recovery Card -->
    <div class="smt-recovery-card">

        <!-- 1. Brand Logo Header -->
        <div class="smt-brand-header">
            <div class="smt-logo-badge">
                <svg width="26" height="26" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14 2L3 6.5V14C3 20.8 7.7 27.1 14 29C20.3 27.1 25 20.8 25 14V6.5L14 2Z" fill="url(#shieldGrad)" stroke="#00BFA6" stroke-width="1.6"/>
                    <rect x="12" y="7" width="4" height="12" rx="1.5" fill="#ffffff"/>
                    <rect x="8" y="11" width="12" height="4" rx="1.5" fill="#ffffff"/>
                    <defs>
                        <linearGradient id="shieldGrad" x1="3" y1="2" x2="25" y2="29" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#0a2540" stop-opacity="0.9"/>
                            <stop offset="1" stop-color="#00BFA6" stop-opacity="0.3"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <div>
                <h1 class="smt-brand-title">SmartMed<span class="brand-teal">Track</span></h1>
                <div class="smt-brand-tagline">TRACE . VERIFY . TRUST</div>
            </div>
        </div>

        <!-- 2. Heading Section -->
        <div class="smt-card-heading">
            <h2 class="smt-main-title">Account Recovery</h2>
            <p class="smt-sub-prompt">Enter your registered email address to receive a secure password reset link.</p>
        </div>

        <!-- 3. Status Notifications -->
        @if (session('status'))
            <div class="smt-flash-alert smt-flash-success">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                    <strong class="text-dark">{{ session('status') }}</strong>
                </div>
                @if (session('reset_url'))
                    <div class="mt-2 pt-2 border-top border-success-subtle d-flex flex-column gap-2">
                        <span class="small text-secondary">Direct Authorization Link:</span>
                        <a href="{{ session('reset_url') }}" class="btn btn-sm btn-dark text-teal fw-bold rounded-3 py-2 px-3 align-self-start">
                            Reset Password Now <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                @endif
            </div>
        @endif

        @if ($errors->any())
            <div class="smt-flash-alert smt-flash-error">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            </div>
        @endif

        <!-- 4. Form -->
        <form method="POST" action="{{ route('password.email') }}" class="smt-form">
            @csrf

            <div class="smt-form-group">
                <label class="smt-label" for="email">Registered Email Address</label>
                <div class="smt-input-box">
                    <i class="bi bi-envelope smt-input-icon"></i>
                    <input type="email" 
                           name="email" 
                           id="email" 
                           class="smt-input-control @error('email') is-invalid @enderror" 
                           placeholder="you@organization.com" 
                           value="{{ old('email') }}" 
                           required 
                           autofocus>
                </div>
                @error('email')
                    <div class="smt-inline-error">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="smt-submit-btn">
                <span>Send Reset Authorization Link</span>
                <i class="bi bi-arrow-right smt-btn-arrow"></i>
            </button>
        </form>

        <!-- 5. Security Footnote -->
        <div class="smt-security-note">
            <i class="bi bi-shield-lock-fill"></i>
            <p>SmartMedTrack uses 256-bit tokenized authorization to protect your organization credentials against unauthorized access.</p>
        </div>

        <!-- 6. Back Link -->
        <div class="text-center">
            <a href="{{ route('login') }}" class="smt-back-link">
                <i class="bi bi-arrow-left"></i> Return to Sign In
            </a>
        </div>

    </div>
</div>
@endsection
