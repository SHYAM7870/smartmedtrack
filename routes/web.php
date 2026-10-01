<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Manufacturer\ManufacturerDashboardController;
use App\Http\Controllers\Manufacturer\ProductController;
use App\Http\Controllers\Manufacturer\RawMaterialController;
use App\Http\Controllers\Distributor\DistributorDashboardController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

// Password Reset Routes (REQ #12)
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');

Route::post('/logout', [LogoutController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Role-Based Authenticated Routes
|--------------------------------------------------------------------------
*/

// Admin / Authority Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // 1. Dashboard Overview
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // 2. Organization Management
    Route::get('/organizations', [AdminDashboardController::class, 'organizations'])->name('organizations');
    Route::get('/organizations/{id}', [AdminDashboardController::class, 'showOrganization'])->name('organizations.show');
    Route::get('/manufacturers', [AdminDashboardController::class, 'manufacturers'])->name('manufacturers');
    Route::get('/distributors', [AdminDashboardController::class, 'distributors'])->name('distributors');
    Route::get('/pharmacies', [AdminDashboardController::class, 'pharmacies'])->name('pharmacies');
    
    // Organization Actions (Approve / Reject / Suspend / Reactivate / Change Status)
    Route::post('/organizations/{id}/approve', [AdminDashboardController::class, 'approve'])->name('organizations.approve');
    Route::post('/organizations/{id}/reject', [AdminDashboardController::class, 'reject'])->name('organizations.reject');
    Route::post('/organizations/{id}/suspend', [AdminDashboardController::class, 'suspend'])->name('organizations.suspend');
    Route::post('/organizations/{id}/reactivate', [AdminDashboardController::class, 'reactivate'])->name('organizations.reactivate');
    Route::post('/organizations/{id}/status', [AdminDashboardController::class, 'updateOrganizationStatus'])->name('organizations.update-status');
    // Organization Verification Workflow
    Route::get('/organizations/{id}/verify', [AdminDashboardController::class, 'verifyOrganization'])->name('organizations.verify');
    Route::post('/organizations/{id}/verify', [AdminDashboardController::class, 'submitVerification'])->name('organizations.verify.submit');


    // 3. User Accounts Management
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::get('/users/{id}', [AdminDashboardController::class, 'showUser'])->name('users.show');
    Route::post('/users/{id}/status', [AdminDashboardController::class, 'updateUserStatus'])->name('users.update-status');
    Route::post('/users/{id}/approve', [AdminDashboardController::class, 'approve'])->name('users.approve');
    Route::post('/users/{id}/reject', [AdminDashboardController::class, 'reject'])->name('users.reject');
    Route::post('/users/{id}/suspend', [AdminDashboardController::class, 'suspend'])->name('users.suspend');
    Route::post('/users/{id}/activate', [AdminDashboardController::class, 'activate'])->name('users.activate');
    Route::post('/users/{id}/deactivate', [AdminDashboardController::class, 'deactivate'])->name('users.deactivate');
    Route::post('/users/{id}/reactivate', [AdminDashboardController::class, 'reactivate'])->name('users.reactivate');
    Route::post('/users/{id}/reset-access', [AdminDashboardController::class, 'resetAccess'])->name('users.reset-access');
    Route::post('/users/{id}/delete', [AdminDashboardController::class, 'deleteUser'])->name('users.delete');

    // 4. Medicines & Formulations Catalog (R1)
    Route::get('/medicines', [AdminDashboardController::class, 'medicines'])->name('medicines');
    Route::get('/medicines/{id}', [AdminDashboardController::class, 'showMedicine'])->name('medicines.show');
    Route::get('/products', [AdminDashboardController::class, 'medicines'])->name('products');

    // 5. Batches & Recalls
    Route::get('/batches', [AdminDashboardController::class, 'batches'])->name('batches');
    Route::post('/batches/{id}/recall', [AdminDashboardController::class, 'recallBatch'])->name('batches.recall');
    Route::post('/batches/{id}/lift-recall', [AdminDashboardController::class, 'liftRecall'])->name('batches.lift-recall');

    // 5b. Traceability Hub
    Route::get('/traceability', [AdminDashboardController::class, 'traceability'])->name('traceability');

    // 5. Shipments Tracking
    Route::get('/shipments', [AdminDashboardController::class, 'shipments'])->name('shipments');

    // 6. Verifications & Counterfeit Alerts
    Route::get('/verifications', [AdminDashboardController::class, 'verifications'])->name('verifications');
    Route::post('/verifications/{id}/resolve', [AdminDashboardController::class, 'resolveVerification'])->name('verifications.resolve');

    // 7. Audit Logs
    Route::get('/audit-logs', [AdminDashboardController::class, 'auditLogs'])->name('audit-logs');

    // 8. Investigations & Security Review
    Route::get('/investigations', [AdminDashboardController::class, 'investigations'])->name('investigations');
    Route::post('/investigations', [AdminDashboardController::class, 'storeInvestigation'])->name('investigations.store');
    Route::post('/investigations/{id}/status', [AdminDashboardController::class, 'updateInvestigationStatus'])->name('investigations.status');

    // 9. Reports Exporter
    Route::get('/reports/export', [AdminDashboardController::class, 'exportReport'])->name('reports.export');
});

// Manufacturer Routes
Route::middleware(['auth', 'role:manufacturer'])->prefix('manufacturer')->name('manufacturer.')->group(function () {
    Route::get('/dashboard', [ManufacturerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ManufacturerDashboardController::class, 'companyProfile'])->name('profile');
    Route::post('/profile', [ManufacturerDashboardController::class, 'updateCompanyProfile'])->name('profile.update');
    Route::resource('products', ProductController::class);
    // Raw Materials
    Route::resource('rawmaterials', RawMaterialController::class);
    Route::post('/rawmaterials/{id}/block',   [RawMaterialController::class, 'block'])   ->name('rawmaterials.block');
    Route::post('/rawmaterials/{id}/unblock', [RawMaterialController::class, 'unblock']) ->name('rawmaterials.unblock');
    Route::post('/rawmaterials/{id}/consume', [RawMaterialController::class, 'consume']) ->name('rawmaterials.consume');
});

// Distributor / Pharmacy Routes
Route::middleware(['auth', 'role:distributor_pharmacy'])->prefix('distributor')->name('distributor.')->group(function () {
    Route::get('/dashboard', [DistributorDashboardController::class, 'index'])->name('dashboard');
});

// Profile Routes (Any authenticated & approved role)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});