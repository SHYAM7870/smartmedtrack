@extends('layouts.auth')

@section('title', 'SmartMedTrack — Multi-Step Organization Registration')

@push('styles')
<style>
/* ==========================================================================
   SMARTMEDTRACK — MULTI-STEP ENTERPRISE REGISTRATION UI (2026 EDITION)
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
    padding: 16px 24px;
    box-sizing: border-box;
}

/* Background Atmosphere */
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

/* Outer Frame Annotations */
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
    max-width: 1420px;
    height: 94vh;
    max-height: 870px;
    display: grid;
    grid-template-columns: 46% 54%;
    border-radius: 26px;
    backdrop-filter: blur(16px);
    overflow: hidden;
}

/* ==========================================================================
   LEFT COLUMN — BRAND & ECOSYSTEM VISUALS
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

/* Hero Typography */
.smt-hero-content {
    margin-top: 1rem;
    margin-bottom: 0.8rem;
}

.smt-hero-title {
    font-size: 2.1rem;
    font-weight: 800;
    line-height: 1.2;
    color: #ffffff;
    letter-spacing: -0.5px;
    margin-bottom: 0.5rem;
}

.smt-hero-title .glow-teal {
    background: linear-gradient(90deg, #00BFA6 0%, #2bf7dc 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 0 0 28px rgba(0, 191, 166, 0.4);
}

.smt-hero-desc {
    font-size: 0.86rem;
    line-height: 1.5;
    color: rgba(255, 255, 255, 0.75);
    max-width: 440px;
    margin: 0;
}

/* 4 Feature Badges */
.smt-feature-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-top: 0.8rem;
    margin-bottom: 1rem;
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

/* Visual Stage */
.smt-visual-stage {
    position: relative;
    width: 100%;
    min-height: 160px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 0.2rem 0;
}

.smt-vial-wrapper {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.smt-shield-halo {
    position: absolute;
    width: 125px;
    height: 150px;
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

.smt-box-graphic {
    position: relative;
    width: 130px;
    height: 85px;
    background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(226, 232, 240, 0.9) 100%);
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    padding: 8px 10px;
    color: #0f172a;
    font-size: 0.52rem;
    font-weight: 700;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    border-left: 4px solid var(--smt-teal);
}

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
    max-width: 155px;
}

.smt-globe-icon {
    font-size: 1.4rem;
    color: var(--smt-teal);
}

.smt-badge-text {
    font-size: 0.56rem;
    font-weight: 700;
    letter-spacing: 0.6px;
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.3;
    text-transform: uppercase;
}

/* Supply Chain Pipeline */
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
    gap: 4px;
}

.smt-node-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: rgba(0, 191, 166, 0.12);
    border: 1.5px solid var(--smt-teal);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--smt-teal);
    font-size: 1rem;
    box-shadow: 0 0 14px rgba(0, 191, 166, 0.25);
}

.smt-node-label {
    font-size: 0.66rem;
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
   RIGHT COLUMN — MULTI-STEP REGISTRATION CARD
   ========================================================================== */
.smt-right-panel {
    position: relative;
    background: #ffffff;
    border-radius: 24px;
    margin: 10px;
    padding: 2rem 2.6rem;
    display: flex;
    flex-direction: column;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.1);
    color: var(--smt-text-dark);
    overflow-y: auto;
    z-index: 5;
}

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

.smt-card-inner {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    min-height: 100%;
}

/* Top Bar */
.smt-card-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.2rem;
}

.smt-lang-picker {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    font-size: 0.78rem;
    font-weight: 600;
    color: #334155;
    cursor: pointer;
}

.smt-signin-prompt {
    font-size: 0.82rem;
    color: #64748b;
}

.smt-signin-link {
    color: var(--smt-teal);
    font-weight: 700;
    text-decoration: none;
}

.smt-signin-link:hover {
    text-decoration: underline;
}

/* 4-Step Progress Indicator */
.smt-stepper-container {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.6rem;
    padding: 0 10px;
}

.smt-stepper-line {
    position: absolute;
    top: 15px;
    left: 40px;
    right: 40px;
    height: 2px;
    background: #e2e8f0;
    z-index: 1;
}

.smt-stepper-progress {
    position: absolute;
    top: 15px;
    left: 40px;
    height: 2px;
    background: var(--smt-teal);
    z-index: 2;
    transition: width 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    width: 0%;
}

.smt-step-item {
    position: relative;
    z-index: 3;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    cursor: pointer;
}

.smt-step-dot {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid #cbd5e1;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: 700;
    transition: all 0.25s ease;
}

.smt-step-item.active .smt-step-dot {
    background: var(--smt-teal);
    border-color: var(--smt-teal);
    color: #ffffff;
    box-shadow: 0 0 0 4px rgba(0, 191, 166, 0.2);
}

.smt-step-item.completed .smt-step-dot {
    background: #f0fdf9;
    border-color: var(--smt-teal);
    color: var(--smt-teal);
}

.smt-step-name {
    font-size: 0.74rem;
    font-weight: 600;
    color: #64748b;
    transition: color 0.2s;
}

.smt-step-item.active .smt-step-name {
    color: var(--smt-teal);
    font-weight: 700;
}

.smt-step-item.completed .smt-step-name {
    color: #0f172a;
}

/* Dynamic Step Containers */
.smt-step-pane {
    display: none;
    animation: fadeIn 0.3s ease-in-out;
}

.smt-step-pane.active {
    display: block;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Step Header */
.smt-step-header {
    margin-bottom: 1.2rem;
}

.smt-step-title {
    font-size: 1.7rem;
    font-weight: 800;
    color: #071A33;
    letter-spacing: -0.4px;
    margin: 0 0 4px 0;
}

.smt-step-desc {
    font-size: 0.84rem;
    color: #64748b;
    margin: 0;
}

/* Role Selector Deck */
.smt-role-section {
    margin-bottom: 1.2rem;
}

.smt-role-label {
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
    transition: all 0.2s ease;
}

.smt-role-card.selected .smt-card-check {
    opacity: 1;
    transform: scale(1);
}

.smt-role-icon {
    font-size: 1.45rem;
    color: #071A33;
    margin-bottom: 6px;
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
    font-size: 0.62rem;
    color: #64748b;
    line-height: 1.3;
}

/* Authority Alert Banner */
.smt-authority-notice {
    display: none;
    background: #fffbeb;
    border: 1px solid #fde68a;
    border-radius: 12px;
    padding: 12px 16px;
    color: #92400e;
    font-size: 0.8rem;
    margin-bottom: 1rem;
}

.smt-authority-notice.show {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

/* Form Controls */
.smt-form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 0.8rem;
}

.smt-form-group {
    display: flex;
    flex-direction: column;
    gap: 5px;
    margin-bottom: 0.8rem;
}

.smt-label {
    font-size: 0.78rem;
    font-weight: 600;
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
    font-size: 1rem;
    color: #94a3b8;
    pointer-events: none;
}

.smt-input-control, .smt-select-control {
    width: 100%;
    height: 44px;
    padding: 0 14px 0 40px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
    color: #0f172a;
    background: #f8fafc;
    transition: all 0.2s ease;
    outline: none;
}

.smt-input-control:focus, .smt-select-control:focus {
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
    padding: 4px;
}

.smt-eye-btn:hover {
    color: var(--smt-teal);
}

.smt-inline-error {
    font-size: 0.72rem;
    color: #ef4444;
    font-weight: 500;
    display: none;
    margin-top: 2px;
}

.smt-inline-error.show {
    display: block;
}

/* Password Checklist */
.smt-pwd-rules {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 8px 12px;
    margin-top: 4px;
}

.smt-rule-item {
    font-size: 0.68rem;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 5px;
}

.smt-rule-item.valid {
    color: #16a34a;
    font-weight: 600;
}

.smt-rule-item.valid i::before {
    content: "\F26E"; /* bi-check-circle-fill */
}

/* File Upload Zone */
.smt-upload-zone {
    border: 2px dashed #cbd5e1;
    border-radius: 14px;
    padding: 16px;
    text-align: center;
    background: #f8fafc;
    cursor: pointer;
    transition: all 0.2s;
    margin-bottom: 8px;
}

.smt-upload-zone:hover {
    border-color: var(--smt-teal);
    background: #f0fdf9;
}

.smt-upload-icon {
    font-size: 1.6rem;
    color: var(--smt-teal);
    margin-bottom: 4px;
}

.smt-upload-text {
    font-size: 0.78rem;
    font-weight: 600;
    color: #0f172a;
    margin: 0;
}

.smt-upload-hint {
    font-size: 0.68rem;
    color: #64748b;
    margin: 2px 0 0 0;
}

.smt-file-chip {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #f0fdf9;
    border: 1px solid #99f6e4;
    border-radius: 8px;
    padding: 6px 12px;
    margin-top: 6px;
    font-size: 0.75rem;
    color: #0f766e;
}

.smt-file-chip .remove-file {
    cursor: pointer;
    color: #ef4444;
    font-size: 0.9rem;
}

/* Verification Step Cards */
.smt-summary-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px 18px;
    margin-bottom: 1rem;
}

.smt-summary-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.8rem;
}

.smt-summary-row:last-child {
    border-bottom: none;
}

.smt-summary-label {
    color: #64748b;
    font-weight: 500;
}

.smt-summary-val {
    color: #0f172a;
    font-weight: 700;
}

/* Verification Roadmap */
.smt-verification-flow {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
    margin: 1.2rem 0;
}

.smt-vflow-step {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 8px;
    text-align: center;
    font-size: 0.68rem;
    font-weight: 600;
    color: #64748b;
}

.smt-vflow-step.active {
    border-color: var(--smt-teal);
    background: #f0fdf9;
    color: var(--smt-teal);
}

/* Review Section Cards */
.smt-review-section {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px 18px;
    margin-bottom: 10px;
}

.smt-review-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.smt-review-title {
    font-size: 0.82rem;
    font-weight: 700;
    color: #071A33;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.smt-edit-btn {
    font-size: 0.75rem;
    color: var(--smt-teal);
    font-weight: 700;
    cursor: pointer;
    background: none;
    border: none;
}

.smt-edit-btn:hover {
    text-decoration: underline;
}

/* Action Buttons */
.smt-btn-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-top: 1.4rem;
}

.smt-btn-secondary {
    height: 48px;
    padding: 0 20px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    background: #ffffff;
    color: #334155;
    font-size: 0.86rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.smt-btn-secondary:hover {
    border-color: #cbd5e1;
    background: #f8fafc;
}

.smt-btn-primary {
    flex: 1;
    height: 48px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(90deg, #071A33 0%, #0d3859 40%, #00BFA6 100%);
    color: #ffffff;
    font-size: 0.9rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    box-shadow: 0 6px 18px rgba(7, 26, 51, 0.25);
    transition: all 0.25s ease;
}

.smt-btn-primary:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(0, 191, 166, 0.3);
    background: linear-gradient(90deg, #0a254a 0%, #10436b 40%, #00d4b8 100%);
}

.smt-btn-primary:disabled {
    opacity: 0.75;
    cursor: not-allowed;
}

/* Success Modal / Screen */
.smt-success-screen {
    display: none;
    text-align: center;
    padding: 1.5rem 0.5rem;
}

.smt-success-screen.show {
    display: block;
    animation: fadeIn 0.3s ease-in;
}

.smt-success-icon {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: #f0fdf9;
    border: 2px solid var(--smt-teal);
    color: var(--smt-teal);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    box-shadow: 0 0 30px rgba(0, 191, 166, 0.25);
    margin-bottom: 1rem;
}

.smt-reg-badge {
    display: inline-block;
    padding: 4px 14px;
    border-radius: 20px;
    background: #fef3c7;
    color: #92400e;
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin: 8px 0 16px 0;
}

/* Responsive */
@media (max-width: 1080px) {
    .smt-main-frame { grid-template-columns: 42% 58%; }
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
    .smt-form-grid-2 { grid-template-columns: 1fr; }
    .smt-feature-grid { grid-template-columns: repeat(2, 1fr); }
    .smt-verification-flow { grid-template-columns: repeat(2, 1fr); }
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
        <span class="comment-tag">A Safer Tomorrow</span><br>
        Through<br>
        Trusted Medicines
    </div>

    <div class="smt-outer-bottom-left">
        &copy; 2026 SmartMedTrack. All rights reserved.
    </div>

    <div class="smt-outer-bottom-right">
        <span>Medicines You Can Trust</span>
        <span class="smt-pulse-line">
            <svg width="34" height="16" viewBox="0 0 34 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 8H8L11 2L15 14L19 5L22 10L25 8H33" stroke="#00BFA6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
    </div>

    <!-- Main Split View Container -->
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
                        <path d="M14 2L3 6.5V14C3 20.8 7.7 27.1 14 29C20.3 27.1 25 20.8 25 14V6.5L14 2Z" fill="url(#regShieldGrad)" stroke="#00BFA6" stroke-width="1.6"/>
                        <rect x="12" y="7" width="4" height="12" rx="1.5" fill="#ffffff"/>
                        <rect x="8" y="11" width="12" height="4" rx="1.5" fill="#ffffff"/>
                        <path d="M14 14C14 14 18 12 21 15C22 16 23 18 22 20C21 22 19 22.5 17 22C14.5 21.5 14 18 14 14Z" fill="#00BFA6"/>
                        <defs>
                            <linearGradient id="regShieldGrad" x1="3" y1="2" x2="25" y2="29" gradientUnits="userSpaceOnUse">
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
                    Be Part of a<br>
                    <span class="glow-teal">Safer Healthcare</span><br>
                    Ecosystem
                </h2>
                <p class="smt-hero-desc">
                    Join SmartMedTrack and help build a transparent, credible and secure medicine supply chain.
                </p>
            </div>

            <!-- 3. 4 Feature Badges -->
            <div class="smt-feature-grid">
                <div class="smt-feature-pill">
                    <div class="smt-feature-icon"><i class="bi bi-shield-check"></i></div>
                    <span class="smt-feature-text">Verified<br>Network</span>
                </div>
                <div class="smt-feature-pill">
                    <div class="smt-feature-icon"><i class="bi bi-qr-code-scan"></i></div>
                    <span class="smt-feature-text">Medicine<br>Traceability</span>
                </div>
                <div class="smt-feature-pill">
                    <div class="smt-feature-icon"><i class="bi bi-people"></i></div>
                    <span class="smt-feature-text">Safe<br>Communities</span>
                </div>
                <div class="smt-feature-pill">
                    <div class="smt-feature-icon"><i class="bi bi-flower1"></i></div>
                    <span class="smt-feature-text">A Healthier<br>Tomorrow</span>
                </div>
            </div>

            <!-- 4. Pharmaceutical Visual Artifacts -->
            <div class="smt-visual-stage">
                <!-- Center Medicine Bottle with Glowing Shield -->
                <div class="smt-vial-wrapper">
                    <div class="smt-shield-halo"></div>
                    <svg class="smt-vial-svg" width="85" height="135" viewBox="0 0 90 140" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="32" y="4" width="26" height="14" rx="4" fill="#cbd5e1"/>
                        <rect x="30" y="16" width="30" height="6" rx="2" fill="#94a3b8"/>
                        <rect x="18" y="22" width="54" height="106" rx="14" fill="#071A33" stroke="#00BFA6" stroke-width="1.8"/>
                        <rect x="22" y="44" width="46" height="66" rx="6" fill="#f8fafc"/>
                        <text x="45" y="58" text-anchor="middle" font-size="5" font-weight="bold" fill="#071A33">TRUSTED</text>
                        <text x="45" y="65" text-anchor="middle" font-size="4.5" font-weight="bold" fill="#00BFA6">MEDICINES</text>
                        <text x="45" y="72" text-anchor="middle" font-size="4.5" font-weight="bold" fill="#64748b">BRIGHTER</text>
                        <rect x="35" y="78" width="20" height="20" rx="3" fill="#071A33"/>
                        <rect x="38" y="81" width="5" height="5" fill="#00BFA6"/>
                        <rect x="47" y="81" width="5" height="5" fill="#00BFA6"/>
                        <rect x="38" y="90" width="5" height="5" fill="#00BFA6"/>
                    </svg>
                </div>

                <!-- Box Graphic -->
                <div class="smt-box-graphic">
                    <div style="font-size: 0.6rem; font-weight: 800; color: #071A33; display: flex; align-items: center; gap: 4px;">
                        <i class="bi bi-shield-check" style="color: var(--smt-teal);"></i> SmartMedTrack
                    </div>
                    <div style="font-size: 0.48rem; color: #64748b; margin-top: 2px;">TRACE . VERIFY . TRUST</div>
                    <div style="font-size: 0.55rem; font-weight: 800; color: #0f172a; margin-top: 4px; line-height: 1.1;">
                        QUALITY TRACKED<br>PEOPLE PROTECTED
                    </div>
                </div>

                <!-- Right Glass Floating Badge -->
                <div class="smt-glass-badge">
                    <i class="bi bi-globe2 smt-globe-icon"></i>
                    <div class="smt-badge-text">
                        FROM<br>MANUFACTURER<br>TO PATIENT<br><span style="color: var(--smt-teal);">A SAFER WORLD</span>
                    </div>
                </div>
            </div>

            <!-- 5. Supply Chain Pipeline -->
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
             RIGHT SIDE: 4-STEP MULTI-STEP REGISTRATION
             ========================================== -->
        <section class="smt-right-panel">
            <div class="smt-card-watermark"></div>

            <div class="smt-card-inner">
                <!-- Top Bar -->
                <div class="smt-card-topbar">
                    <div class="smt-lang-picker">
                        <i class="bi bi-globe"></i>
                        <span>English</span>
                        <i class="bi bi-chevron-down" style="font-size: 0.65rem;"></i>
                    </div>
                    <div class="smt-signin-prompt">
                        Already have an account? <a href="{{ route('login') }}" class="smt-signin-link">Sign in</a>
                    </div>
                </div>

                <!-- 4-Step Progress Indicator -->
                <div class="smt-stepper-container" id="stepperContainer">
                    <div class="smt-stepper-line"></div>
                    <div class="smt-stepper-progress" id="stepperProgress"></div>

                    <div class="smt-step-item active" id="stepIndicator1" onclick="goToStep(1)">
                        <div class="smt-step-dot" id="dot1">1</div>
                        <span class="smt-step-name">Account</span>
                    </div>

                    <div class="smt-step-item" id="stepIndicator2" onclick="goToStep(2)">
                        <div class="smt-step-dot" id="dot2">2</div>
                        <span class="smt-step-name">Organization</span>
                    </div>

                    <div class="smt-step-item" id="stepIndicator3" onclick="goToStep(3)">
                        <div class="smt-step-dot" id="dot3">3</div>
                        <span class="smt-step-name">Verification</span>
                    </div>

                    <div class="smt-step-item" id="stepIndicator4" onclick="goToStep(4)">
                        <div class="smt-step-dot" id="dot4">4</div>
                        <span class="smt-step-name">Review</span>
                    </div>
                </div>

                <!-- Multi-Step Form -->
                <form id="smtMultiStepForm" method="POST" action="{{ route('register.submit') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="role" id="selectedRoleInput" value="manufacturer">

                    <!-- ========================================================
                         STEP 1: ACCOUNT INFORMATION & ROLE SELECTION
                         ======================================================== -->
                    <div class="smt-step-pane active" id="stepPane1">
                        <div class="smt-step-header">
                            <h2 class="smt-step-title">Create Your Account</h2>
                            <p class="smt-step-desc">Join SmartMedTrack and be part of a trusted medicine network.</p>
                        </div>

                        <!-- Role Selector -->
                        <div class="smt-role-section">
                            <div class="smt-role-label">Select Your Role</div>
                            <div class="smt-role-deck">
                                <!-- Manufacturer -->
                                <div class="smt-role-card selected" data-role="manufacturer" onclick="handleRoleSelect('manufacturer', this)">
                                    <div class="smt-card-check"><i class="bi bi-check-lg"></i></div>
                                    <div class="smt-role-icon"><i class="bi bi-building"></i></div>
                                    <div class="smt-role-name">Manufacturer</div>
                                    <div class="smt-role-desc">Produce for a healthier tomorrow</div>
                                </div>

                                <!-- Distributor -->
                                <div class="smt-role-card" data-role="distributor" onclick="handleRoleSelect('distributor', this)">
                                    <div class="smt-card-check"><i class="bi bi-check-lg"></i></div>
                                    <div class="smt-role-icon"><i class="bi bi-truck"></i></div>
                                    <div class="smt-role-name">Distributor</div>
                                    <div class="smt-role-desc">Move medicines with responsibility</div>
                                </div>

                                <!-- Pharmacy -->
                                <div class="smt-role-card" data-role="pharmacy" onclick="handleRoleSelect('pharmacy', this)">
                                    <div class="smt-card-check"><i class="bi bi-check-lg"></i></div>
                                    <div class="smt-role-icon"><i class="bi bi-bag-plus"></i></div>
                                    <div class="smt-role-name">Pharmacy</div>
                                    <div class="smt-role-desc">Serve communities with genuine medicines</div>
                                </div>

                                <!-- Admin / Authority -->
                                <div class="smt-role-card" data-role="admin" onclick="handleRoleSelect('admin', this)">
                                    <div class="smt-card-check"><i class="bi bi-check-lg"></i></div>
                                    <div class="smt-role-icon"><i class="bi bi-bank"></i></div>
                                    <div class="smt-role-name">Admin / Authority</div>
                                    <div class="smt-role-desc">Regulate for a safer nation</div>
                                </div>
                            </div>
                        </div>

                        <!-- Restricted Authority Notice -->
                        <div class="smt-authority-notice" id="authorityNotice">
                            <div>
                                <strong><i class="bi bi-shield-lock-fill me-1"></i> Admin / Authority accounts are restricted.</strong><br>
                                Contact the SmartMedTrack system administrator to request authorized regulatory credentials.
                            </div>
                            <button type="button" class="btn btn-sm btn-dark" onclick="alert('Authorization request logged. Please contact support@smartmedtrack.com');">Request Access</button>
                        </div>

                        <!-- Account Details Fields -->
                        <div class="smt-form-grid-2">
                            <div class="smt-form-group">
                                <label class="smt-label" for="firstName">First Name *</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-person smt-input-icon"></i>
                                    <input type="text" name="first_name" id="firstName" class="smt-input-control" placeholder="e.g. Alexander" value="{{ old('first_name') }}" required>
                                </div>
                                <div class="smt-inline-error" id="firstNameError">First name is required.</div>
                            </div>

                            <div class="smt-form-group">
                                <label class="smt-label" for="lastName">Last Name *</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-person smt-input-icon"></i>
                                    <input type="text" name="last_name" id="lastName" class="smt-input-control" placeholder="e.g. Fleming" value="{{ old('last_name') }}" required>
                                </div>
                                <div class="smt-inline-error" id="lastNameError">Last name is required.</div>
                            </div>
                        </div>

                        <div class="smt-form-grid-2">
                            <div class="smt-form-group">
                                <label class="smt-label" for="emailAddr">Email Address *</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-envelope smt-input-icon"></i>
                                    <input type="email" name="email" id="emailAddr" class="smt-input-control" placeholder="you@organization.com" value="{{ old('email') }}" required>
                                </div>
                                <div class="smt-inline-error" id="emailError">Valid email address is required.</div>
                            </div>

                            <div class="smt-form-group">
                                <label class="smt-label" for="phoneNum">Phone Number</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-telephone smt-input-icon"></i>
                                    <input type="tel" name="phone" id="phoneNum" class="smt-input-control" placeholder="+1 (555) 000-0000" value="{{ old('phone') }}">
                                </div>
                            </div>
                        </div>

                        <div class="smt-form-grid-2">
                            <div class="smt-form-group">
                                <label class="smt-label" for="regPassword">Password *</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-lock smt-input-icon"></i>
                                    <input type="password" name="password" id="regPassword" class="smt-input-control" placeholder="Create a password" required oninput="validatePasswordRules(this.value)">
                                    <button type="button" class="smt-eye-btn" onclick="togglePass('regPassword', this)"><i class="bi bi-eye"></i></button>
                                </div>
                                <div class="smt-inline-error" id="passwordError">Password does not meet requirements.</div>
                            </div>

                            <div class="smt-form-group">
                                <label class="smt-label" for="confirmPassword">Confirm Password *</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-lock smt-input-icon"></i>
                                    <input type="password" name="password_confirmation" id="confirmPassword" class="smt-input-control" placeholder="Confirm your password" required>
                                    <button type="button" class="smt-eye-btn" onclick="togglePass('confirmPassword', this)"><i class="bi bi-eye"></i></button>
                                </div>
                                <div class="smt-inline-error" id="confirmPasswordError">Passwords do not match.</div>
                            </div>
                        </div>

                        <!-- Real-time Password Checklist -->
                        <div class="smt-pwd-rules" id="pwdRulesBox">
                            <div class="smt-rule-item" id="ruleLen"><i class="bi bi-circle"></i> 8+ characters</div>
                            <div class="smt-rule-item" id="ruleUpper"><i class="bi bi-circle"></i> Uppercase letter</div>
                            <div class="smt-rule-item" id="ruleLower"><i class="bi bi-circle"></i> Lowercase letter</div>
                            <div class="smt-rule-item" id="ruleNum"><i class="bi bi-circle"></i> Number & Symbol</div>
                        </div>

                        <!-- Terms Checkbox -->
                        <div class="d-flex align-items-center gap-2 mt-3 mb-2">
                            <input type="checkbox" name="terms" id="termsAgree" class="form-check-input" required checked>
                            <label for="termsAgree" class="smt-label m-0" style="font-weight: 500; font-size: 0.76rem;">
                                I agree to the <a href="#" class="text-teal" style="color: var(--smt-teal);">Terms of Service</a> and <a href="#" class="text-teal" style="color: var(--smt-teal);">Privacy Policy</a> *
                            </label>
                        </div>
                        <div class="smt-inline-error" id="termsError">You must accept the terms.</div>

                        <!-- Action Button -->
                        <div class="smt-btn-row">
                            <button type="button" class="smt-btn-primary w-100" onclick="validateAndGoStep2()">
                                <span>Continue to Organization Details</span>
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>

                        <div class="text-center mt-3" style="font-size: 0.74rem; color: #64748b;">
                            <i class="bi bi-shield-check text-teal me-1" style="color: var(--smt-teal);"></i> Your information is secure with 256-bit encryption.
                        </div>
                    </div>

                    <!-- ========================================================
                         STEP 2: ORGANIZATION DETAILS & DOCUMENT UPLOADS
                         ======================================================== -->
                    <div class="smt-step-pane" id="stepPane2">
                        <div class="smt-step-header">
                            <h2 class="smt-step-title" id="orgStepTitle">Organization Details</h2>
                            <p class="smt-step-desc">Enter your licensed pharmaceutical entity details and regulatory documents.</p>
                        </div>

                        <!-- Organization Name & Registration Numbers -->
                        <div class="smt-form-grid-2">
                            <div class="smt-form-group">
                                <label class="smt-label" id="orgNameLabel" for="orgName">Organization Name *</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-building smt-input-icon"></i>
                                    <input type="text" name="company_name" id="orgName" class="smt-input-control" placeholder="e.g. Apex BioPharma Inc." required>
                                </div>
                                <div class="smt-inline-error" id="orgNameError">Organization name is required.</div>
                            </div>

                            <div class="smt-form-group">
                                <label class="smt-label" id="regNumberLabel" for="regNumber">Company Registration Number *</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-file-earmark-text smt-input-icon"></i>
                                    <input type="text" name="registration_number" id="regNumber" class="smt-input-control" placeholder="e.g. REG-8492019" required>
                                </div>
                                <div class="smt-inline-error" id="regNumberError">Registration number is required.</div>
                            </div>
                        </div>

                        <div class="smt-form-grid-2">
                            <div class="smt-form-group">
                                <label class="smt-label" id="licenseLabel" for="licenseNumber">Manufacturing License Number *</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-patch-check smt-input-icon"></i>
                                    <input type="text" name="license_number" id="licenseNumber" class="smt-input-control" placeholder="e.g. MFG-LIC-99482" required>
                                </div>
                                <div class="smt-inline-error" id="licenseError">License number is required.</div>
                            </div>

                            <div class="smt-form-group">
                                <label class="smt-label" for="officialEmail">Official Business Email *</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-envelope-at smt-input-icon"></i>
                                    <input type="email" name="official_email" id="officialEmail" class="smt-input-control" placeholder="compliance@organization.com">
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="smt-form-group">
                            <label class="smt-label" for="orgAddress">Registered Business Address *</label>
                            <div class="smt-input-box">
                                <i class="bi bi-geo-alt smt-input-icon"></i>
                                <input type="text" name="address" id="orgAddress" class="smt-input-control" placeholder="Street address, Suite / Floor" required>
                            </div>
                            <div class="smt-inline-error" id="addressError">Address is required.</div>
                        </div>

                        <!-- City, State, Country, Postal Code -->
                        <div class="smt-form-grid-2">
                            <div class="smt-form-group">
                                <label class="smt-label" for="orgCity">City *</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-buildings smt-input-icon"></i>
                                    <input type="text" name="city" id="orgCity" class="smt-input-control" placeholder="City" required>
                                </div>
                                <div class="smt-inline-error" id="cityError">City is required.</div>
                            </div>

                            <div class="smt-form-group">
                                <label class="smt-label" for="orgState">State / Province *</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-map smt-input-icon"></i>
                                    <input type="text" name="state" id="orgState" class="smt-input-control" placeholder="State" required>
                                </div>
                                <div class="smt-inline-error" id="stateError">State is required.</div>
                            </div>
                        </div>

                        <div class="smt-form-grid-2">
                            <div class="smt-form-group">
                                <label class="smt-label" for="orgCountry">Country *</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-globe smt-input-icon"></i>
                                    <select name="country" id="orgCountry" class="smt-select-control">
                                        <option value="United States" selected>United States</option>
                                        <option value="United Kingdom">United Kingdom</option>
                                        <option value="Germany">Germany</option>
                                        <option value="Switzerland">Switzerland</option>
                                        <option value="India">India</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="Canada">Canada</option>
                                    </select>
                                </div>
                            </div>

                            <div class="smt-form-group">
                                <label class="smt-label" for="orgPin">Postal / PIN Code *</label>
                                <div class="smt-input-box">
                                    <i class="bi bi-postcard smt-input-icon"></i>
                                    <input type="text" name="pin_code" id="orgPin" class="smt-input-control" placeholder="Postal Code" required>
                                </div>
                                <div class="smt-inline-error" id="pinError">Postal code is required.</div>
                            </div>
                        </div>

                        <!-- Document Uploads -->
                        <div class="smt-form-group mt-2">
                            <label class="smt-label"><i class="bi bi-file-earmark-arrow-up text-teal me-1" style="color: var(--smt-teal);"></i> Regulatory Document Uploads (PDF, JPG, PNG)</label>
                            
                            <!-- License Upload Box -->
                            <div class="smt-upload-zone" onclick="document.getElementById('licenseFileInput').click()">
                                <input type="file" id="licenseFileInput" name="license_document" style="display: none;" accept=".pdf,.png,.jpg,.jpeg" onchange="handleFileSelected(this, 'licenseChip')">
                                <div class="smt-upload-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                                <p class="smt-upload-text">Upload Operating / Manufacturing License</p>
                                <p class="smt-upload-hint">PDF, JPG, PNG up to 10MB</p>
                            </div>
                            <div id="licenseChip" style="display: none;"></div>

                            <!-- Registration Certificate Box -->
                            <div class="smt-upload-zone mt-2" onclick="document.getElementById('regFileInput').click()">
                                <input type="file" id="regFileInput" name="registration_document" style="display: none;" accept=".pdf,.png,.jpg,.jpeg" onchange="handleFileSelected(this, 'regChip')">
                                <div class="smt-upload-icon"><i class="bi bi-file-earmark-medical"></i></div>
                                <p class="smt-upload-text">Upload Company Registration Certificate</p>
                                <p class="smt-upload-hint">PDF, JPG, PNG up to 10MB</p>
                            </div>
                            <div id="regChip" style="display: none;"></div>
                        </div>

                        <!-- Buttons -->
                        <div class="smt-btn-row">
                            <button type="button" class="smt-btn-secondary" onclick="goToStep(1)">
                                <i class="bi bi-arrow-left"></i> <span>Back</span>
                            </button>
                            <button type="button" class="smt-btn-primary" onclick="validateAndGoStep3()">
                                <span>Continue to Verification</span> <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- ========================================================
                         STEP 3: VERIFICATION & AUDIT PROCESS
                         ======================================================== -->
                    <div class="smt-step-pane" id="stepPane3">
                        <div class="smt-step-header">
                            <h2 class="smt-step-title">Verify Your Organization</h2>
                            <p class="smt-step-desc">SmartMedTrack maintains a verified network to ensure pharmaceutical supply-chain authenticity.</p>
                        </div>

                        <!-- Verification Summary Card -->
                        <div class="smt-summary-card">
                            <div class="smt-summary-row">
                                <span class="smt-summary-label">Applicant Name</span>
                                <span class="smt-summary-val" id="sumApplicant">-</span>
                            </div>
                            <div class="smt-summary-row">
                                <span class="smt-summary-label">Account Email</span>
                                <span class="smt-summary-val" id="sumEmail">-</span>
                            </div>
                            <div class="smt-summary-row">
                                <span class="smt-summary-label">Role Selected</span>
                                <span class="smt-summary-val text-teal" style="color: var(--smt-teal);" id="sumRole">Manufacturer</span>
                            </div>
                            <div class="smt-summary-row">
                                <span class="smt-summary-label">Entity Name</span>
                                <span class="smt-summary-val" id="sumOrg">-</span>
                            </div>
                            <div class="smt-summary-row">
                                <span class="smt-summary-label">License Number</span>
                                <span class="smt-summary-val" id="sumLic">-</span>
                            </div>
                        </div>

                        <!-- Verification Process Roadmap -->
                        <div class="smt-role-label mt-2">Official Verification Process:</div>
                        <div class="smt-verification-flow">
                            <div class="smt-vflow-step active">
                                <i class="bi bi-1-circle-fill text-teal d-block mb-1" style="font-size: 1rem; color: var(--smt-teal);"></i>
                                1. Information Submitted
                            </div>
                            <div class="smt-vflow-step">
                                <i class="bi bi-2-circle d-block mb-1" style="font-size: 1rem;"></i>
                                2. Document Verification
                            </div>
                            <div class="smt-vflow-step">
                                <i class="bi bi-3-circle d-block mb-1" style="font-size: 1rem;"></i>
                                3. Authority Review
                            </div>
                            <div class="smt-vflow-step">
                                <i class="bi bi-4-circle d-block mb-1" style="font-size: 1rem;"></i>
                                4. Account Activation
                            </div>
                        </div>

                        <!-- Email Verification Notification Simulation -->
                        <div class="p-3 bg-light rounded-3 border mt-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="smt-label m-0"><i class="bi bi-envelope-check text-teal me-1" style="color: var(--smt-teal);"></i> Email Verification Sent</span>
                                <button type="button" class="btn btn-sm btn-link text-teal p-0 text-decoration-none" id="resendBtn" onclick="resendEmailVerification()">Resend Email</button>
                            </div>
                            <p class="text-muted small m-0">A confirmation link and security PIN has been dispatched to <strong id="sentEmailDisplay">your email</strong>. You may proceed with the registration review.</p>
                        </div>

                        <!-- Buttons -->
                        <div class="smt-btn-row">
                            <button type="button" class="smt-btn-secondary" onclick="goToStep(2)">
                                <i class="bi bi-arrow-left"></i> <span>Back</span>
                            </button>
                            <button type="button" class="smt-btn-primary" onclick="goToStep(4)">
                                <span>Continue to Final Review</span> <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- ========================================================
                         STEP 4: FINAL REVIEW & SUBMIT
                         ======================================================== -->
                    <div class="smt-step-pane" id="stepPane4">
                        <div class="smt-step-header">
                            <h2 class="smt-step-title">Review Your Registration</h2>
                            <p class="smt-step-desc">Please verify all information before final submission for regulatory approval.</p>
                        </div>

                        <!-- Review Card 1: Account -->
                        <div class="smt-review-section">
                            <div class="smt-review-header">
                                <span class="smt-review-title"><i class="bi bi-person-check text-teal me-1" style="color: var(--smt-teal);"></i> Account Credentials</span>
                                <button type="button" class="smt-edit-btn" onclick="goToStep(1)">Edit Account</button>
                            </div>
                            <div class="row g-2 small">
                                <div class="col-6"><span class="text-muted">Full Name:</span> <strong id="revName">-</strong></div>
                                <div class="col-6"><span class="text-muted">Email:</span> <strong id="revEmail">-</strong></div>
                                <div class="col-6"><span class="text-muted">Phone:</span> <strong id="revPhone">-</strong></div>
                                <div class="col-6"><span class="text-muted">Role:</span> <strong class="text-teal" style="color: var(--smt-teal);" id="revRole">-</strong></div>
                            </div>
                        </div>

                        <!-- Review Card 2: Organization -->
                        <div class="smt-review-section">
                            <div class="smt-review-header">
                                <span class="smt-review-title"><i class="bi bi-building-check text-teal me-1" style="color: var(--smt-teal);"></i> Organization & Licensing</span>
                                <button type="button" class="smt-edit-btn" onclick="goToStep(2)">Edit Organization</button>
                            </div>
                            <div class="row g-2 small">
                                <div class="col-6"><span class="text-muted">Entity:</span> <strong id="revOrgName">-</strong></div>
                                <div class="col-6"><span class="text-muted">Reg No:</span> <strong id="revRegNo">-</strong></div>
                                <div class="col-6"><span class="text-muted">License:</span> <strong id="revLicNo">-</strong></div>
                                <div class="col-6"><span class="text-muted">Address:</span> <strong id="revAddress">-</strong></div>
                            </div>
                        </div>

                        <!-- Review Card 3: Documents -->
                        <div class="smt-review-section">
                            <div class="smt-review-header">
                                <span class="smt-review-title"><i class="bi bi-files text-teal me-1" style="color: var(--smt-teal);"></i> Uploaded Documents</span>
                                <button type="button" class="smt-edit-btn" onclick="goToStep(2)">Edit Documents</button>
                            </div>
                            <div class="small" id="revDocsList">
                                <div class="text-muted">Standard regulatory documents attached.</div>
                            </div>
                        </div>

                        <!-- Final Attestation Checkbox -->
                        <div class="d-flex align-items-start gap-2 mt-3 p-3 bg-light rounded-3 border">
                            <input type="checkbox" id="finalConfirm" class="form-check-input mt-1" required checked>
                            <label for="finalConfirm" class="smt-label m-0" style="font-size: 0.76rem; font-weight: 600; line-height: 1.4;">
                                I confirm under regulatory penalty that the information provided is accurate, authentic, and belongs to my licensed pharmaceutical organization.
                            </label>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="smt-btn-row">
                            <button type="button" class="smt-btn-secondary" onclick="goToStep(3)">
                                <i class="bi bi-arrow-left"></i> <span>Back</span>
                            </button>
                            <button type="submit" class="smt-btn-primary" id="finalSubmitBtn">
                                <span id="submitBtnText">Submit Registration</span>
                                <i class="bi bi-arrow-right" id="submitBtnArrow"></i>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- ========================================================
                     POST-SUBMISSION SUCCESS / APPROVAL TRACKER VIEW
                     ======================================================== -->
                <div class="smt-success-screen" id="successScreen">
                    <div class="smt-success-icon"><i class="bi bi-check-lg"></i></div>
                    <h3 class="smt-step-title mb-1">Registration Submitted Successfully</h3>
                    <div class="smt-reg-badge" id="successStatusBadge">STATUS: PENDING VERIFICATION</div>
                    
                    <p class="text-muted small mb-3" style="max-width: 480px; margin: 0 auto;">
                        Your registration has been submitted for review. Our authorized regulatory team will review your organization details and documents.
                    </p>

                    <div class="smt-summary-card text-start my-3" style="max-width: 460px; margin: 0 auto;">
                        <div class="smt-summary-row">
                            <span class="smt-summary-label">Registration ID</span>
                            <span class="smt-summary-val text-teal" style="color: var(--smt-teal);" id="successRegId">SMT-REG-84920193</span>
                        </div>
                        <div class="smt-summary-row">
                            <span class="smt-summary-label">Registered Entity</span>
                            <span class="smt-summary-val" id="successEntity">-</span>
                        </div>
                        <div class="smt-summary-row">
                            <span class="smt-summary-label">Assigned Role</span>
                            <span class="smt-summary-val" id="successRole">-</span>
                        </div>
                    </div>

                    <!-- Workflow Roadmap -->
                    <div class="p-3 bg-light rounded-3 border my-3 text-start small" style="max-width: 460px; margin: 0 auto;">
                        <div class="fw-bold mb-2 text-dark">Expected Workflow:</div>
                        <div class="d-flex align-items-center gap-2 mb-1 text-success fw-semibold">
                            <i class="bi bi-check-circle-fill"></i> 1. Registration Submitted
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-1 text-success fw-semibold">
                            <i class="bi bi-check-circle-fill"></i> 2. Email Verified
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-1 text-primary fw-semibold">
                            <i class="bi bi-hourglass-split"></i> 3. Documents Under Authority Review
                        </div>
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="bi bi-circle"></i> 4. Account Activation & Access
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-center gap-2">
                        <a href="{{ route('login') }}" class="smt-btn-primary text-decoration-none px-4" style="height: 44px; display: inline-flex;">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Return to Sign In
                        </a>
                    </div>
                </div>

            </div>
        </section>
    </main>
</div>
@endsection

@push('scripts')
<script>
// State Tracking
let currentStep = 1;
let selectedRole = 'manufacturer';

// Role Selection Handler
function handleRoleSelect(role, elem) {
    selectedRole = role;
    document.getElementById('selectedRoleInput').value = (role === 'pharmacy') ? 'pharmacy' : role;
    
    document.querySelectorAll('.smt-role-card').forEach(card => card.classList.remove('selected'));
    elem.classList.add('selected');

    const authNotice = document.getElementById('authorityNotice');
    if (role === 'admin') {
        authNotice.classList.add('show');
    } else {
        authNotice.classList.remove('show');
    }

    // Dynamic Labels for Step 2
    if (role === 'manufacturer') {
        document.getElementById('orgStepTitle').textContent = 'Manufacturer Details';
        document.getElementById('orgNameLabel').textContent = 'Company / Manufacturer Name *';
        document.getElementById('licenseLabel').textContent = 'Manufacturing License Number *';
    } else if (role === 'distributor') {
        document.getElementById('orgStepTitle').textContent = 'Distributor Details';
        document.getElementById('orgNameLabel').textContent = 'Distributor Organization Name *';
        document.getElementById('licenseLabel').textContent = 'Distribution License Number *';
    } else if (role === 'pharmacy') {
        document.getElementById('orgStepTitle').textContent = 'Pharmacy Details';
        document.getElementById('orgNameLabel').textContent = 'Pharmacy Store Name *';
        document.getElementById('licenseLabel').textContent = 'Pharmacy License Number *';
    }
}

// Step Navigation
function goToStep(step) {
    if (step < 1 || step > 4) return;
    currentStep = step;

    // Update Panes
    document.querySelectorAll('.smt-step-pane').forEach((pane, idx) => {
        pane.classList.toggle('active', (idx + 1) === step);
    });

    // Update Progress Stepper
    for (let i = 1; i <= 4; i++) {
        const item = document.getElementById(`stepIndicator${i}`);
        const dot = document.getElementById(`dot${i}`);
        
        item.classList.remove('active', 'completed');
        if (i < step) {
            item.classList.add('completed');
            dot.innerHTML = '<i class="bi bi-check-lg"></i>';
        } else if (i === step) {
            item.classList.add('active');
            dot.textContent = i;
        } else {
            dot.textContent = i;
        }
    }

    // Progress line width
    const progressWidth = ((step - 1) / 3) * 100;
    document.getElementById('stepperProgress').style.width = `${progressWidth}%`;

    // Populate data for step 3 and 4
    if (step === 3 || step === 4) {
        populateReviewData();
    }
}

// Step 1 Validation & Transition
function validateAndGoStep1() {
    goToStep(1);
}

function validateAndGoStep2() {
    if (selectedRole === 'admin') {
        alert('Admin and Authority accounts cannot be registered publicly. Please contact system administrators.');
        return;
    }

    let isValid = true;
    const firstName = document.getElementById('firstName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();
    const email = document.getElementById('emailAddr').value.trim();
    const password = document.getElementById('regPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const terms = document.getElementById('termsAgree').checked;

    // First Name check
    if (!firstName) {
        document.getElementById('firstNameError').classList.add('show');
        isValid = false;
    } else {
        document.getElementById('firstNameError').classList.remove('show');
    }

    // Last Name check
    if (!lastName) {
        document.getElementById('lastNameError').classList.add('show');
        isValid = false;
    } else {
        document.getElementById('lastNameError').classList.remove('show');
    }

    // Email check
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        document.getElementById('emailError').classList.add('show');
        isValid = false;
    } else {
        document.getElementById('emailError').classList.remove('show');
    }

    // Password check
    if (password.length < 8) {
        document.getElementById('passwordError').classList.add('show');
        isValid = false;
    } else {
        document.getElementById('passwordError').classList.remove('show');
    }

    // Confirm password check
    if (password !== confirmPassword) {
        document.getElementById('confirmPasswordError').classList.add('show');
        isValid = false;
    } else {
        document.getElementById('confirmPasswordError').classList.remove('show');
    }

    // Terms check
    if (!terms) {
        document.getElementById('termsError').classList.add('show');
        isValid = false;
    } else {
        document.getElementById('termsError').classList.remove('show');
    }

    if (isValid) {
        goToStep(2);
    }
}

// Step 2 Validation & Transition
function validateAndGoStep3() {
    let isValid = true;
    const orgName = document.getElementById('orgName').value.trim();
    const regNo = document.getElementById('regNumber').value.trim();
    const licNo = document.getElementById('licenseNumber').value.trim();
    const address = document.getElementById('orgAddress').value.trim();
    const city = document.getElementById('orgCity').value.trim();
    const state = document.getElementById('orgState').value.trim();
    const pin = document.getElementById('orgPin').value.trim();

    if (!orgName) { document.getElementById('orgNameError').classList.add('show'); isValid = false; } else { document.getElementById('orgNameError').classList.remove('show'); }
    if (!regNo) { document.getElementById('regNumberError').classList.add('show'); isValid = false; } else { document.getElementById('regNumberError').classList.remove('show'); }
    if (!licNo) { document.getElementById('licenseError').classList.add('show'); isValid = false; } else { document.getElementById('licenseError').classList.remove('show'); }
    if (!address) { document.getElementById('addressError').classList.add('show'); isValid = false; } else { document.getElementById('addressError').classList.remove('show'); }
    if (!city) { document.getElementById('cityError').classList.add('show'); isValid = false; } else { document.getElementById('cityError').classList.remove('show'); }
    if (!state) { document.getElementById('stateError').classList.add('show'); isValid = false; } else { document.getElementById('stateError').classList.remove('show'); }
    if (!pin) { document.getElementById('pinError').classList.add('show'); isValid = false; } else { document.getElementById('pinError').classList.remove('show'); }

    if (isValid) {
        goToStep(3);
    }
}

// Populate Step 3 & Step 4 with form values
function populateReviewData() {
    const firstName = document.getElementById('firstName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();
    const name = `${firstName} ${lastName}`.trim() || '-';
    const email = document.getElementById('emailAddr').value || '-';
    const phone = document.getElementById('phoneNum').value || '-';
    const roleCapital = selectedRole.charAt(0).toUpperCase() + selectedRole.slice(1);
    const orgName = document.getElementById('orgName').value || '-';
    const regNo = document.getElementById('regNumber').value || '-';
    const licNo = document.getElementById('licenseNumber').value || '-';
    const addr = `${document.getElementById('orgAddress').value || ''}, ${document.getElementById('orgCity').value || ''} ${document.getElementById('orgState').value || ''}`;

    // Step 3
    document.getElementById('sumApplicant').textContent = name;
    document.getElementById('sumEmail').textContent = email;
    document.getElementById('sumRole').textContent = roleCapital;
    document.getElementById('sumOrg').textContent = orgName;
    document.getElementById('sumLic').textContent = licNo;
    document.getElementById('sentEmailDisplay').textContent = email;

    // Step 4
    document.getElementById('revName').textContent = name;
    document.getElementById('revEmail').textContent = email;
    document.getElementById('revPhone').textContent = phone;
    document.getElementById('revRole').textContent = roleCapital;
    document.getElementById('revOrgName').textContent = orgName;
    document.getElementById('revRegNo').textContent = regNo;
    document.getElementById('revLicNo').textContent = licNo;
    document.getElementById('revAddress').textContent = addr;
}

// Live Password Requirements Validator
function validatePasswordRules(val) {
    const lenValid = val.length >= 8;
    const upperValid = /[A-Z]/.test(val);
    const lowerValid = /[a-z]/.test(val);
    const numValid = /[0-9]/.test(val) || /[^A-Za-z0-9]/.test(val);

    document.getElementById('ruleLen').classList.toggle('valid', lenValid);
    document.getElementById('ruleUpper').classList.toggle('valid', upperValid);
    document.getElementById('ruleLower').classList.toggle('valid', lowerValid);
    document.getElementById('ruleNum').classList.toggle('valid', numValid);
}

// Toggle Show/Hide Password
function togglePass(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// File Selection Handler
function handleFileSelected(input, targetChipId) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const chip = document.getElementById(targetChipId);
        chip.style.display = 'block';
        chip.innerHTML = `
            <div class="smt-file-chip">
                <span><i class="bi bi-file-earmark-check me-1"></i> ${file.name} (${(file.size / 1024).toFixed(1)} KB)</span>
                <span class="remove-file" onclick="removeFile('${input.id}', '${targetChipId}')">&times;</span>
            </div>
        `;
    }
}

function removeFile(inputId, targetChipId) {
    document.getElementById(inputId).value = '';
    document.getElementById(targetChipId).style.display = 'none';
}

function resendEmailVerification() {
    const btn = document.getElementById('resendBtn');
    btn.disabled = true;
    btn.textContent = 'Sent! (60s)';
    let timer = 60;
    const interval = setInterval(() => {
        timer--;
        if (timer <= 0) {
            clearInterval(interval);
            btn.disabled = false;
            btn.textContent = 'Resend Email';
        } else {
            btn.textContent = `Sent! (${timer}s)`;
        }
    }, 1000);
}

// Form Submission via AJAX for Seamless Transition
document.getElementById('smtMultiStepForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const submitBtn = document.getElementById('finalSubmitBtn');
    const btnText = document.getElementById('submitBtnText');
    const btnArrow = document.getElementById('submitBtnArrow');

    submitBtn.disabled = true;
    btnText.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Submitting Registration...';
    btnArrow.style.display = 'none';

    const formData = new FormData(this);

    fetch("{{ route('register.submit') }}", {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Hide Form & Stepper
            document.getElementById('smtMultiStepForm').style.display = 'none';
            document.getElementById('stepperContainer').style.display = 'none';

            // Show Success Screen
            const screen = document.getElementById('successScreen');
            document.getElementById('successRegId').textContent = data.registration_id;
            document.getElementById('successEntity').textContent = document.getElementById('orgName').value || 'Apex BioPharma';
            document.getElementById('successRole').textContent = data.role;
            screen.classList.add('show');
        } else {
            alert(data.message || 'Registration error occurred.');
            submitBtn.disabled = false;
            btnText.textContent = 'Submit Registration';
            btnArrow.style.display = 'inline-block';
        }
    })
    .catch(err => {
        // Fallback standard submit if needed
        this.submit();
    });
});
</script>
@endpush
