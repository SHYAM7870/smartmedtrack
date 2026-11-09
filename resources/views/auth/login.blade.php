@extends('layouts.auth')

@section('title', 'SmartMedTrack — Trace. Verify. Trust.')

@push('styles')
<style>
/* ==========================================================================
   SMARTMEDTRACK — ENTERPRISE PRODUCTION LOGIN UI (2026 EDITION)
   Exact match to official reference layout & styling
   ========================================================================== */

:root {
    --smt-primary-navy: #071A33;
    --smt-navy-deep: #051326;
    --smt-navy-surface: #0a1f3d;
    --smt-teal: #00BFA6;
    --smt-teal-hover: #00a892;
    --smt-teal-light: rgba(0, 191, 166, 0.12);
    --smt-teal-border: rgba(0, 191, 166, 0.4);
    --smt-cyan-glow: #00f0d4;
    --smt-text-dark: #0f172a;
    --smt-text-muted: #64748b;
    --smt-border-light: #e2e8f0;
    --smt-card-bg: #ffffff;
}

/* Base Body & Container */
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
    padding: 18px 24px;
    box-sizing: border-box;
}

/* Background Atmospheric Elements */
.smt-bg-visual {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background-image: 
        radial-gradient(circle at 20% 75%, rgba(0, 191, 166, 0.15) 0%, transparent 40%),
        radial-gradient(circle at 50% 20%, rgba(13, 37, 69, 0.8) 0%, transparent 60%);
    background-size: cover;
    background-position: center;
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

/* Top Right & Bottom Header/Footers on Outer Frame */
.smt-outer-top-right {
    position: absolute;
    top: 14px;
    right: 28px;
    z-index: 10;
    text-align: right;
    font-size: 0.72rem;
    color: rgba(255, 255, 255, 0.65);
    font-weight: 500;
    letter-spacing: 0.3px;
    font-style: italic;
}
.smt-outer-top-right .comment-tag {
    color: var(--smt-teal);
    font-style: normal;
    font-weight: 600;
}

.smt-outer-bottom-left {
    position: absolute;
    bottom: 12px;
    left: 28px;
    z-index: 10;
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.5);
    font-weight: 400;
}

.smt-outer-bottom-right {
    position: absolute;
    bottom: 12px;
    right: 28px;
    z-index: 10;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.65);
    font-weight: 500;
}

.smt-pulse-line {
    display: inline-flex;
    align-items: center;
    color: var(--smt-teal);
}

/* Main Split View Container */
.smt-main-frame {
    position: relative;
    z-index: 5;
    width: 100%;
    max-width: 1400px;
    height: 94vh;
    max-height: 860px;
    display: grid;
    grid-template-columns: 48% 52%;
    border-radius: 26px;
    backdrop-filter: blur(16px);
    overflow: hidden;
}

/* ==========================================================================
   LEFT COLUMN — BRAND, VISUAL, HERO & SUPPLY CHAIN
   ========================================================================== */
.smt-left-panel {
    position: relative;
    padding: 2.2rem 2.8rem 1.8rem 2.2rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden;
    z-index: 2;
}

/* Pharmaceutical Factory & Laboratory Photo Background Layer */
.smt-left-backdrop {
    position: absolute;
    inset: 0;
    z-index: -1;
    background-image: 
        linear-gradient(135deg, rgba(7, 26, 51, 0.94) 0%, rgba(5, 19, 38, 0.88) 50%, rgba(3, 13, 26, 0.95) 100%),
        url('https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=1200&q=80');
    background-size: cover;
    background-position: center;
    filter: saturate(1.1);
}

/* Brand Logo */
.smt-brand-header {
    display: flex;
    align-items: center;
    gap: 14px;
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
    font-size: 1.55rem;
    font-weight: 800;
    color: #ffffff;
    letter-spacing: -0.3px;
    margin: 0;
    line-height: 1.1;
}

.smt-brand-tagline {
    font-size: 0.66rem;
    font-weight: 700;
    letter-spacing: 2.4px;
    color: var(--smt-teal);
    text-transform: uppercase;
    margin-top: 3px;
}

/* Left Hero Typography */
.smt-hero-content {
    margin-top: 1.2rem;
    margin-bottom: 1rem;
}

.smt-hero-title {
    font-size: 2.1rem;
    font-weight: 800;
    line-height: 1.2;
    color: #ffffff;
    letter-spacing: -0.5px;
    margin-bottom: 0.6rem;
}

.smt-hero-title .glow-teal {
    background: linear-gradient(90deg, #00BFA6 0%, #2bf7dc 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 0 0 28px rgba(0, 191, 166, 0.4);
}

.smt-hero-desc {
    font-size: 0.88rem;
    line-height: 1.5;
    color: rgba(255, 255, 255, 0.75);
    max-width: 440px;
    margin: 0;
}

/* 4 Feature Badges Grid */
.smt-feature-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-top: 1rem;
    margin-bottom: 1.2rem;
}

.smt-feature-pill {
    background: rgba(7, 26, 51, 0.65);
    border: 1px solid rgba(0, 191, 166, 0.28);
    border-radius: 12px;
    padding: 10px 8px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    backdrop-filter: blur(10px);
    transition: all 0.25s ease;
}

.smt-feature-pill:hover {
    border-color: var(--smt-teal);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0, 191, 166, 0.2);
}

.smt-feature-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: rgba(0, 191, 166, 0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--smt-teal);
    font-size: 1rem;
    margin-bottom: 6px;
}

.smt-feature-text {
    font-size: 0.68rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.2;
}

/* Center Visual Stage (Medicine Vial + Packaging + Shield Aura) */
.smt-visual-stage {
    position: relative;
    width: 100%;
    min-height: 170px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 0.2rem 0;
}

/* Left Box Graphic */
.smt-box-graphic-left {
    position: relative;
    width: 105px;
    height: 80px;
    background: linear-gradient(135deg, rgba(255,255,255,0.92) 0%, rgba(226, 232, 240, 0.88) 100%);
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    padding: 8px;
    color: #0f172a;
    font-size: 0.52rem;
    font-weight: 700;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    border-left: 4px solid var(--smt-teal);
    transform: perspective(600px) rotateY(15deg) rotateZ(-2deg);
}

.smt-box-qr {
    display: flex;
    align-items: center;
    gap: 4px;
}

/* Center Glowing Medicine Bottle / Vial */
.smt-vial-wrapper {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.smt-shield-halo {
    position: absolute;
    width: 130px;
    height: 155px;
    border: 2px solid var(--smt-teal);
    border-radius: 20px 20px 60px 60px;
    box-shadow: 0 0 35px rgba(0, 191, 166, 0.45), inset 0 0 20px rgba(0, 191, 166, 0.25);
    background: radial-gradient(circle, rgba(0, 191, 166, 0.15) 0%, transparent 70%);
    z-index: 1;
    pointer-events: none;
    animation: pulseShield 3s infinite ease-in-out;
}

@keyframes pulseShield {
    0%, 100% { transform: scale(1); opacity: 0.85; }
    50% { transform: scale(1.04); opacity: 1; box-shadow: 0 0 45px rgba(0, 240, 212, 0.6); }
}

.smt-vial-svg {
    position: relative;
    z-index: 2;
    filter: drop-shadow(0 15px 25px rgba(0, 0, 0, 0.6));
}

/* Right Glass Floating Badge */
.smt-glass-badge {
    background: rgba(7, 26, 51, 0.65);
    border: 1px solid rgba(0, 191, 166, 0.35);
    border-radius: 14px;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    backdrop-filter: blur(12px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.3);
    max-width: 160px;
}

.smt-globe-icon {
    font-size: 1.4rem;
    color: var(--smt-teal);
}

.smt-badge-text {
    font-size: 0.58rem;
    font-weight: 700;
    letter-spacing: 0.6px;
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.3;
    text-transform: uppercase;
}

/* Supply Chain Pipeline Tracker */
.smt-pipeline-wrapper {
    margin-top: 0.6rem;
    background: rgba(4, 17, 33, 0.55);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    padding: 12px 16px;
    backdrop-filter: blur(8px);
}

.smt-pipeline {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
}

.smt-pipe-node {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    cursor: default;
}

.smt-node-circle {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(0, 191, 166, 0.12);
    border: 1.5px solid var(--smt-teal);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--smt-teal);
    font-size: 1.05rem;
    box-shadow: 0 0 14px rgba(0, 191, 166, 0.25);
    transition: all 0.2s ease;
}

.smt-pipe-node:hover .smt-node-circle {
    transform: scale(1.1);
    background: rgba(0, 191, 166, 0.25);
    box-shadow: 0 0 20px rgba(0, 191, 166, 0.5);
}

.smt-node-label {
    font-size: 0.68rem;
    font-weight: 600;
    color: #e2e8f0;
}

.smt-pipe-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--smt-teal);
    opacity: 0.75;
    font-size: 0.85rem;
    margin-top: -14px;
}

/* ==========================================================================
   RIGHT COLUMN — WHITE ELEVATED AUTHENTICATION CARD
   ========================================================================== */
.smt-right-panel {
    position: relative;
    background: #ffffff;
    border-radius: 24px;
    margin: 10px;
    padding: 2.2rem 2.8rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.1);
    color: var(--smt-text-dark);
    overflow-y: auto;
    z-index: 5;
}

/* Decorative Watermark Curve in Right Panel */
.smt-card-watermark {
    position: absolute;
    bottom: -30px;
    right: -20px;
    width: 260px;
    height: 260px;
    background: radial-gradient(circle, rgba(0, 191, 166, 0.07) 0%, transparent 70%);
    pointer-events: none;
    z-index: 0;
}

.smt-card-content {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    height: 100%;
    justify-content: space-between;
}

/* Top Bar: Language Dropdown + Quote */
.smt-card-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.8rem;
}

.smt-quote-msg {
    font-size: 0.78rem;
    color: #64748b;
    font-style: italic;
    font-weight: 500;
}

.smt-lang-picker {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    font-size: 0.78rem;
    font-weight: 600;
    color: #334155;
    cursor: pointer;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    transition: all 0.2s;
}

.smt-lang-picker:hover {
    border-color: var(--smt-teal);
    color: var(--smt-teal);
}

/* Card Header */
.smt-login-heading {
    margin-bottom: 1.2rem;
}

.smt-sub-welcome {
    font-size: 0.85rem;
    font-weight: 600;
    color: #64748b;
    margin: 0;
}

.smt-main-title {
    font-size: 1.95rem;
    font-weight: 800;
    color: #071A33;
    letter-spacing: -0.5px;
    margin: 2px 0 4px 0;
}

.smt-main-title .brand-accent {
    color: #071A33;
}

.smt-main-title .brand-teal {
    color: var(--smt-teal);
}

.smt-sub-prompt {
    font-size: 0.82rem;
    color: #64748b;
    margin: 0;
}

/* Role Selector Component */
.smt-role-section {
    margin-bottom: 1.2rem;
}

.smt-role-title {
    font-size: 0.84rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 0.6rem;
}

.smt-role-deck {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
}

.smt-role-card {
    position: relative;
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px 8px 12px 8px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    cursor: pointer;
    transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
    user-select: none;
}

.smt-role-card:hover {
    border-color: var(--smt-teal);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0, 191, 166, 0.12);
}

.smt-role-card.selected {
    border-color: var(--smt-teal);
    background: #f0fdf9;
    box-shadow: 0 0 0 1px var(--smt-teal), 0 6px 20px rgba(0, 191, 166, 0.14);
}

.smt-card-check {
    position: absolute;
    top: 6px;
    right: 6px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: var(--smt-teal);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.65rem;
    opacity: 0;
    transform: scale(0.5);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.smt-role-card.selected .smt-card-check {
    opacity: 1;
    transform: scale(1);
}

.smt-role-icon {
    font-size: 1.5rem;
    color: #071A33;
    margin-bottom: 6px;
    transition: color 0.2s;
}

.smt-role-card.selected .smt-role-icon {
    color: var(--smt-teal);
}

.smt-role-name {
    font-size: 0.78rem;
    font-weight: 700;
    color: #071A33;
    line-height: 1.2;
    margin-bottom: 3px;
}

.smt-role-desc {
    font-size: 0.64rem;
    color: #64748b;
    line-height: 1.3;
}

/* Authentication Form */
.smt-form {
    display: flex;
    flex-direction: column;
    gap: 0.9rem;
}

.smt-form-group {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.smt-label-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.smt-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #0f172a;
}

.smt-forgot-btn {
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--smt-teal);
    text-decoration: none;
    transition: color 0.2s;
}

.smt-forgot-btn:hover {
    color: #009682;
    text-decoration: underline;
}

.smt-input-box {
    position: relative;
    display: flex;
    align-items: center;
}

.smt-input-icon {
    position: absolute;
    left: 14px;
    font-size: 1.05rem;
    color: #94a3b8;
    pointer-events: none;
}

.smt-input-control {
    width: 100%;
    height: 46px;
    padding: 0 42px 0 42px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.86rem;
    color: #0f172a;
    background: #f8fafc;
    transition: all 0.2s ease;
    outline: none;
}

.smt-input-control:focus {
    background: #ffffff;
    border-color: var(--smt-teal);
    box-shadow: 0 0 0 4px rgba(0, 191, 166, 0.12);
}

.smt-input-control.is-invalid {
    border-color: #ef4444;
    background: #fffafa;
}

.smt-eye-btn {
    position: absolute;
    right: 12px;
    background: none;
    border: none;
    color: #94a3b8;
    font-size: 1.1rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 4px;
    transition: color 0.2s;
}

.smt-eye-btn:hover {
    color: var(--smt-teal);
}

.smt-form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

@media (max-width: 520px) {
    .smt-form-grid-2 {
        grid-template-columns: 1fr;
    }
}

.smt-inline-error {
    font-size: 0.74rem;
    color: #ef4444;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 2px;
}

/* Remember Me Checkbox */
.smt-checkbox-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: -2px;
}

.smt-checkbox-row input[type="checkbox"] {
    width: 16px;
    height: 16px;
    border-radius: 4px;
    border: 1.5px solid #cbd5e1;
    accent-color: var(--smt-teal);
    cursor: pointer;
}

.smt-checkbox-label {
    font-size: 0.78rem;
    color: #64748b;
    cursor: pointer;
    font-weight: 500;
}

/* Primary Gradient Submit Button */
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
    box-shadow: 0 6px 20px rgba(7, 26, 51, 0.25);
    transition: all 0.25s ease;
    margin-top: 0.3rem;
}

.smt-submit-btn:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 10px 26px rgba(0, 191, 166, 0.3);
    background: linear-gradient(90deg, #0a254a 0%, #10436b 40%, #00d4b8 100%);
}

.smt-submit-btn:hover:not(:disabled) .smt-btn-arrow {
    transform: translateX(4px);
}

.smt-btn-arrow {
    transition: transform 0.25s ease;
    font-size: 1.1rem;
}

.smt-submit-btn:disabled {
    opacity: 0.75;
    cursor: not-allowed;
}

/* Bottom Registration Prompt */
.smt-register-footer {
    text-align: center;
    font-size: 0.8rem;
    color: #64748b;
    margin-top: 0.8rem;
}

.smt-register-link {
    color: var(--smt-teal);
    font-weight: 700;
    text-decoration: none;
    margin-left: 4px;
    transition: color 0.2s;
}

.smt-register-link:hover {
    color: #009682;
    text-decoration: underline;
}

/* Flash Messages */
.smt-flash-alert {
    padding: 10px 14px;
    border-radius: 10px;
    font-size: 0.8rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 0.8rem;
}
.smt-flash-error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
.smt-flash-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }

/* Responsive adjustments */
@media (max-width: 1080px) {
    .smt-main-frame { grid-template-columns: 44% 56%; }
    .smt-hero-title { font-size: 1.8rem; }
}

@media (max-width: 880px) {
    body { overflow-y: auto; }
    .smt-app-container { height: auto; padding: 10px; }
    .smt-main-frame { grid-template-columns: 1fr; height: auto; max-height: none; }
    .smt-left-panel { padding: 1.5rem; }
    .smt-right-panel { margin: 0; padding: 1.5rem; }
    .smt-outer-top-right, .smt-outer-bottom-left, .smt-outer-bottom-right { display: none; }
}

@media (max-width: 520px) {
    .smt-role-deck { grid-template-columns: repeat(2, 1fr); }
    .smt-feature-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>
@endpush

@section('content')
<div class="smt-app-container">

    <!-- Ambient Grid & Glows -->
    <div class="smt-bg-visual"></div>
    <div class="smt-bg-grid"></div>

    <!-- Outer Frame Annotations -->
    <div class="smt-outer-top-right">
        <span class="comment-tag">// A Safer Tomorrow</span><br>
        Through Trusted Medicines
    </div>

    <div class="smt-outer-bottom-left">
        &copy; 2026 SmartMedTrack. All rights reserved.
    </div>

    <div class="smt-outer-bottom-right">
        <span>Safe Medicines. Stronger Communities.</span>
        <span class="smt-pulse-line">
            <svg width="34" height="16" viewBox="0 0 34 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 8H8L11 2L15 14L19 5L22 10L25 8H33" stroke="#00BFA6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
    </div>

    <!-- Main 2-Column Split Frame -->
    <main class="smt-main-frame">

        <!-- ==========================================
             LEFT SIDE: BRANDING, VISUALS, TRACEABILITY
             ========================================== -->
        <section class="smt-left-panel">
            <div class="smt-left-backdrop"></div>

            <!-- 1. Brand Logo -->
            <div class="smt-brand-header">
                <div class="smt-logo-badge">
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Shield contour -->
                        <path d="M14 2L3 6.5V14C3 20.8 7.7 27.1 14 29C20.3 27.1 25 20.8 25 14V6.5L14 2Z" fill="url(#shieldGrad)" stroke="#00BFA6" stroke-width="1.6"/>
                        <!-- Medical cross (top-left) -->
                        <rect x="12" y="7" width="4" height="12" rx="1.5" fill="#ffffff"/>
                        <rect x="8" y="11" width="12" height="4" rx="1.5" fill="#ffffff"/>
                        <!-- Leaf overlay (bottom-right) -->
                        <path d="M14 14C14 14 18 12 21 15C22 16 23 18 22 20C21 22 19 22.5 17 22C14.5 21.5 14 18 14 14Z" fill="#00BFA6"/>
                        <defs>
                            <linearGradient id="shieldGrad" x1="3" y1="2" x2="25" y2="29" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#0a2540" stop-opacity="0.9"/>
                                <stop offset="1" stop-color="#00BFA6" stop-opacity="0.3"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <div>
                    <h1 class="smt-brand-title">SmartMedTrack</h1>
                    <div class="smt-brand-tagline">TRACE . VERIFY . TRUST</div>
                </div>
            </div>

            <!-- 2. Hero Headline -->
            <div class="smt-hero-content">
                <h2 class="smt-hero-title">
                    Ensuring<br>
                    <span class="glow-teal">Safe Medicines</span><br>
                    Through Transparency
                </h2>
                <p class="smt-hero-desc">
                    Connecting Manufacturers, Distributors, Pharmacies and Authorities under one trusted platform.
                </p>
            </div>

            <!-- 3. 4 Feature Pills -->
            <div class="smt-feature-grid">
                <div class="smt-feature-pill">
                    <div class="smt-feature-icon"><i class="bi bi-shield-check"></i></div>
                    <span class="smt-feature-text">Trace<br>Every Step</span>
                </div>
                <div class="smt-feature-pill">
                    <div class="smt-feature-icon"><i class="bi bi-qr-code-scan"></i></div>
                    <span class="smt-feature-text">Verify<br>Authenticity</span>
                </div>
                <div class="smt-feature-pill">
                    <div class="smt-feature-icon"><i class="bi bi-diagram-3"></i></div>
                    <span class="smt-feature-text">Ensure<br>Safety</span>
                </div>
                <div class="smt-feature-pill">
                    <div class="smt-feature-icon"><i class="bi bi-people"></i></div>
                    <span class="smt-feature-text">Build<br>Trust</span>
                </div>
            </div>

            <!-- 4. Pharmaceutical Visual Artifacts Stage -->
            <div class="smt-visual-stage">
                <!-- Left Box -->
                <div class="smt-box-graphic-left">
                    <div style="font-size: 0.5rem; color: #0284c7; text-transform: uppercase; letter-spacing: 0.5px;">Authentic</div>
                    <div style="font-size: 0.65rem; font-weight: 800; line-height: 1.1;">
                        QUALITY<br>TRACKED<br>PEOPLE<br>PROTECTED
                    </div>
                    <div class="smt-box-qr">
                        <i class="bi bi-qr-code" style="font-size: 0.95rem; color: #0f172a;"></i>
                        <span style="font-size: 0.45rem; color: #64748b;">SERIAL #7849</span>
                    </div>
                </div>

                <!-- Center Medicine Bottle with Glowing Shield -->
                <div class="smt-vial-wrapper">
                    <div class="smt-shield-halo"></div>
                    <svg class="smt-vial-svg" width="90" height="140" viewBox="0 0 90 140" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Cap -->
                        <rect x="32" y="4" width="26" height="14" rx="4" fill="#cbd5e1"/>
                        <rect x="30" y="16" width="30" height="6" rx="2" fill="#94a3b8"/>
                        <!-- Bottle Body -->
                        <rect x="18" y="22" width="54" height="106" rx="14" fill="#071A33" stroke="#00BFA6" stroke-width="1.8"/>
                        <!-- Glass reflection -->
                        <path d="M22 28C22 28 26 50 26 80C26 110 22 120 22 120" stroke="rgba(255,255,255,0.25)" stroke-width="2" stroke-linecap="round"/>
                        <!-- Label area -->
                        <rect x="22" y="44" width="46" height="66" rx="6" fill="#f8fafc"/>
                        <!-- Label text & QR -->
                        <text x="45" y="58" text-anchor="middle" font-size="5.5" font-weight="bold" fill="#071A33" font-family="sans-serif">BETTER</text>
                        <text x="45" y="66" text-anchor="middle" font-size="5.5" font-weight="bold" fill="#00BFA6" font-family="sans-serif">HEALTHIER</text>
                        <text x="45" y="74" text-anchor="middle" font-size="5" font-weight="600" fill="#64748b" font-family="sans-serif">TOMORROW</text>
                        <!-- QR Code -->
                        <rect x="35" y="80" width="20" height="20" rx="3" fill="#071A33"/>
                        <rect x="38" y="83" width="5" height="5" fill="#00BFA6"/>
                        <rect x="47" y="83" width="5" height="5" fill="#00BFA6"/>
                        <rect x="38" y="92" width="5" height="5" fill="#00BFA6"/>
                        <rect x="45" y="90" width="4" height="4" fill="#ffffff"/>
                    </svg>
                </div>

                <!-- Right Glass Floating Badge -->
                <div class="smt-glass-badge">
                    <i class="bi bi-globe2 smt-globe-icon"></i>
                    <div class="smt-badge-text">
                        FROM<br>MANUFACTURER<br>TO PATIENT<br><span style="color: var(--smt-teal);">A SAFER WORLD</span>
                    </div>
                </div>
            </div>

            <!-- 5. Supply Chain Flow -->
            <div class="smt-pipeline-wrapper">
                <div class="smt-pipeline">
                    <div class="smt-pipe-node">
                        <div class="smt-node-circle"><i class="bi bi-building"></i></div>
                        <span class="smt-node-label">Manufacturer</span>
                    </div>
                    <div class="smt-pipe-arrow"><i class="bi bi-arrow-right"></i></div>

                    <div class="smt-pipe-node">
                        <div class="smt-node-circle"><i class="bi bi-truck"></i></div>
                        <span class="smt-node-label">Distributor</span>
                    </div>
                    <div class="smt-pipe-arrow"><i class="bi bi-arrow-right"></i></div>

                    <div class="smt-pipe-node">
                        <div class="smt-node-circle"><i class="bi bi-bag-plus"></i></div>
                        <span class="smt-node-label">Pharmacy</span>
                    </div>
                    <div class="smt-pipe-arrow"><i class="bi bi-arrow-right"></i></div>

                    <div class="smt-pipe-node">
                        <div class="smt-node-circle"><i class="bi bi-person-check"></i></div>
                        <span class="smt-node-label">Patient</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
             RIGHT SIDE: AUTHENTICATION FORM & ROLE CARDS
             ========================================== -->
        <section class="smt-right-panel">
            <div class="smt-card-watermark"></div>

            <div class="smt-card-content">
                <!-- Top Toolbar -->
                <div class="smt-card-topbar">
                    <div class="smt-quote-msg">"Together for a Healthier Tomorrow"</div>
                    <div class="smt-lang-picker">
                        <i class="bi bi-globe"></i>
                        <span>English</span>
                        <i class="bi bi-chevron-down" style="font-size: 0.65rem;"></i>
                    </div>
                </div>

                <!-- Flash Alerts -->
                @if (session('success_message'))
                    <div class="smt-flash-alert smt-flash-success">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('success_message') }}</span>
                    </div>
                @endif

                @if ($errors->has('login_error'))
                    <div class="smt-flash-alert smt-flash-error">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>{{ $errors->first('login_error') }}</span>
                    </div>
                @endif

                <!-- Login Header -->
                <div class="smt-login-heading">
                    <p class="smt-sub-welcome">Welcome to</p>
                    <h2 class="smt-main-title">
                        <span class="brand-accent">SmartMed</span><span class="brand-teal">Track</span>
                    </h2>
                    <p class="smt-sub-prompt">Sign in to access your dashboard</p>
                </div>

                <!-- Role Selection Matrix (4 Cards) -->
                <div class="smt-role-section">
                    <div class="smt-role-title">Select Your Role</div>
                    <div class="smt-role-deck">
                        <!-- 1. Manufacturer -->
                        <div class="smt-role-card {{ old('role', 'manufacturer') === 'manufacturer' ? 'selected' : '' }}"
                             data-role="manufacturer"
                             onclick="selectRole('manufacturer', this)">
                            <div class="smt-card-check"><i class="bi bi-check-lg"></i></div>
                            <div class="smt-role-icon"><i class="bi bi-building"></i></div>
                            <div class="smt-role-name">Manufacturer</div>
                            <div class="smt-role-desc">Produce for a healthier tomorrow</div>
                        </div>

                        <!-- 2. Distributor -->
                        <div class="smt-role-card {{ old('role') === 'distributor' ? 'selected' : '' }}"
                             data-role="distributor"
                             onclick="selectRole('distributor', this)">
                            <div class="smt-card-check"><i class="bi bi-check-lg"></i></div>
                            <div class="smt-role-icon"><i class="bi bi-truck"></i></div>
                            <div class="smt-role-name">Distributor</div>
                            <div class="smt-role-desc">Move medicines with responsibility</div>
                        </div>

                        <!-- 3. Pharmacy -->
                        <div class="smt-role-card {{ old('role') === 'pharmacy' ? 'selected' : '' }}"
                             data-role="pharmacy"
                             onclick="selectRole('pharmacy', this)">
                            <div class="smt-card-check"><i class="bi bi-check-lg"></i></div>
                            <div class="smt-role-icon"><i class="bi bi-bag-plus"></i></div>
                            <div class="smt-role-name">Pharmacy</div>
                            <div class="smt-role-desc">Serve communities with genuine medicines</div>
                        </div>

                        <!-- 4. Admin / Authority -->
                        <div class="smt-role-card {{ old('role') === 'admin' ? 'selected' : '' }}"
                             data-role="admin"
                             onclick="selectRole('admin', this)">
                            <div class="smt-card-check"><i class="bi bi-check-lg"></i></div>
                            <div class="smt-role-icon"><i class="bi bi-bank"></i></div>
                            <div class="smt-role-name">Admin / Authority</div>
                            <div class="smt-role-desc">Regulate for a safer nation</div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('login.submit') }}" id="smtAuthForm" class="smt-form">
                    @csrf
                    <!-- Dynamic Hidden Role Input -->
                    <input type="hidden" name="role" id="roleInput" value="{{ old('role', 'manufacturer') }}">

                    <!-- First Name and Last Name Fields -->
                    <div class="smt-form-grid-2">
                        <div class="smt-form-group">
                            <label class="smt-label" for="first_name">First Name</label>
                            <div class="smt-input-box">
                                <i class="bi bi-person smt-input-icon"></i>
                                <input type="text" 
                                       name="first_name" 
                                       id="first_name" 
                                       class="smt-input-control @error('first_name') is-invalid @enderror" 
                                       placeholder="e.g. Alexander" 
                                       value="{{ old('first_name') }}" 
                                       required 
                                       autofocus>
                            </div>
                            @error('first_name')
                                <div class="smt-inline-error">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="smt-form-group">
                            <label class="smt-label" for="last_name">Last Name</label>
                            <div class="smt-input-box">
                                <i class="bi bi-person smt-input-icon"></i>
                                <input type="text" 
                                       name="last_name" 
                                       id="last_name" 
                                       class="smt-input-control @error('last_name') is-invalid @enderror" 
                                       placeholder="e.g. Fleming" 
                                       value="{{ old('last_name') }}" 
                                       required>
                            </div>
                            @error('last_name')
                                <div class="smt-inline-error">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div class="smt-form-group">
                        <label class="smt-label" for="email">Email Address</label>
                        <div class="smt-input-box">
                            <i class="bi bi-envelope smt-input-icon"></i>
                            <input type="email" 
                                   name="email" 
                                   id="email" 
                                   class="smt-input-control @error('email') is-invalid @enderror" 
                                   placeholder="you@organization.com" 
                                   value="{{ old('email') }}" 
                                   required>
                        </div>
                        @error('email')
                            <div class="smt-inline-error">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="smt-form-group">
                        <div class="smt-label-row">
                            <label class="smt-label" for="password">Password</label>
                            <a href="{{ route('password.request') }}" class="smt-forgot-btn">Forgot Password?</a>
                        </div>
                        <div class="smt-input-box">
                            <i class="bi bi-lock smt-input-icon"></i>
                            <input type="password" 
                                   name="password" 
                                   id="password" 
                                   class="smt-input-control @error('password') is-invalid @enderror" 
                                   placeholder="Enter your password" 
                                   required>
                            <button type="button" class="smt-eye-btn" onclick="togglePasswordVisibility()" title="Toggle password visibility">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="smt-inline-error">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Remember Me Checkbox -->
                    <div class="smt-checkbox-row">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="smt-checkbox-label" for="remember">Remember me on this device</label>
                    </div>

                    <!-- Primary Action Button -->
                    <button type="submit" class="smt-submit-btn" id="submitBtn">
                        <span id="btnText">Sign In to SmartMedTrack</span>
                        <i class="bi bi-arrow-right smt-btn-arrow" id="btnArrow"></i>
                    </button>
                </form>

                <!-- Registration Link -->
                <div class="smt-register-footer">
                    Don't have an account? <a href="{{ route('register') }}" class="smt-register-link">Register here</a>
                </div>
            </div>
        </section>
    </main>
</div>
@endsection

@push('scripts')
<script>
// Role Selection Switcher
function selectRole(roleKey, cardElem) {
    document.getElementById('roleInput').value = roleKey;
    document.querySelectorAll('.smt-role-card').forEach(card => card.classList.remove('selected'));
    cardElem.classList.add('selected');
}

// Password Reveal Toggle
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.remove('bi-eye');
        eyeIcon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('bi-eye-slash');
        eyeIcon.classList.add('bi-eye');
    }
}

// Form Submission & Animated Loading State
document.getElementById('smtAuthForm').addEventListener('submit', function(e) {
    const firstName = document.getElementById('first_name') ? document.getElementById('first_name').value.trim() : '';
    const lastName = document.getElementById('last_name') ? document.getElementById('last_name').value.trim() : '';
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;

    if (!firstName || !lastName || !email || !password) {
        return; // Let native/server validation run
    }

    const btn = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    const btnArrow = document.getElementById('btnArrow');

    btn.disabled = true;
    btnText.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Signing In...';
    btnArrow.style.display = 'none';
});
</script>
@endpush
