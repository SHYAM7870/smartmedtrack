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
use App\Http\Controllers\Manufacturer\ProductionPlanController;
use App\Http\Controllers\Manufacturer\ProductionRecordController;
use App\Http\Controllers\Manufacturer\BatchController;
use App\Http\Controllers\Manufacturer\QualityController;
use App\Http\Controllers\Manufacturer\InventoryController;
use App\Http\Controllers\Manufacturer\OrderController;
use App\Http\Controllers\Manufacturer\ShipmentController;
use App\Http\Controllers\Manufacturer\RecallController;
use App\Http\Controllers\Manufacturer\AlertController;
use App\Http\Controllers\Manufacturer\ReportController;
use App\Http\Controllers\Distributor\DistributorAlertController;
use App\Http\Controllers\Distributor\DistributorDashboardController;
use App\Http\Controllers\Distributor\DistributorInventoryController;
use App\Http\Controllers\Distributor\DistributorRecallController;
use App\Http\Controllers\Distributor\DistributorReportController;
use App\Http\Controllers\Distributor\DistributorReturnController;

use App\Http\Controllers\Distributor\DistributorShipmentController;
use App\Http\Controllers\Distributor\PharmacyOrderController;
use App\Http\Controllers\Distributor\ShipmentReceivingController;
use App\Http\Controllers\Distributor\VerificationController as DistributorVerificationController;
use App\Http\Controllers\Pharmacy\PharmacyDashboardController;
use App\Http\Controllers\Pharmacy\PharmacyOrderController as PharmacyMedicineOrderController;
use App\Http\Controllers\Pharmacy\PharmacyReceivingController;
use App\Http\Controllers\Pharmacy\PharmacyVerificationController;
use App\Http\Controllers\Pharmacy\PharmacyInventoryController;
use App\Http\Controllers\Pharmacy\PharmacySalesController;
use App\Http\Controllers\Pharmacy\PharmacyReturnController;
use App\Http\Controllers\Pharmacy\PharmacyRecallController;
use App\Http\Controllers\Pharmacy\PharmacyAlertController;
use App\Http\Controllers\Pharmacy\PharmacyReportController;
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
    Route::get('/analytics/data', [AdminDashboardController::class, 'analyticsData'])->name('analytics.data');
    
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
    Route::get('/track', function (\Illuminate\Http\Request $request) { return redirect()->route('admin.traceability', ['search' => $request->query('query', $request->query('search', ''))]); })->name('track');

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

    // Production Plans
    Route::resource('production-plans', ProductionPlanController::class);
    Route::post('/production-plans/{id}/status', [ProductionPlanController::class, 'updateStatus'])->name('production-plans.update-status');

    // Production Records
    Route::resource('production-records', ProductionRecordController::class);
    Route::post('/production-records/{id}/quality', [ProductionRecordController::class, 'updateQuality'])->name('production-records.update-quality');

    // Batches & Expiry Management
    Route::resource('batches', BatchController::class);
    Route::post('/batches/{id}/set-expiry', [BatchController::class, 'setExpiry'])->name('batches.set-expiry');
    Route::post('/batches/{id}/status', [BatchController::class, 'updateStatus'])->name('batches.update-status');

    // Quality Control & Batch Release/Hold
    Route::resource('quality', QualityController::class);
    Route::post('/quality/batches/{id}/release',   [QualityController::class, 'releaseBatch'])->name('quality.release');
    Route::post('/quality/batches/{id}/hold',      [QualityController::class, 'holdBatch'])   ->name('quality.hold');
    Route::post('/quality/batches/{id}/lift-hold', [QualityController::class, 'liftHold'])   ->name('quality.lift-hold');

    // Inventory & Stock Reservations
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/reserve', [InventoryController::class, 'reserve'])->name('inventory.reserve');
    Route::post('/inventory/reservations/{id}/release', [InventoryController::class, 'releaseReservation'])->name('inventory.reservations.release');

    // Distributor Orders & Fulfillment
    Route::resource('orders', OrderController::class);
    Route::post('/orders/{id}/approve',  [OrderController::class, 'approve'])->name('orders.approve');
    Route::post('/orders/{id}/reject',   [OrderController::class, 'reject'])->name('orders.reject');
    Route::post('/orders/{id}/dispatch', [OrderController::class, 'dispatchShipment'])->name('orders.dispatch');

    // Shipments Logistics & Telemetry Tracking
    Route::resource('shipments', ShipmentController::class);
    Route::post('/shipments/{id}/status',            [ShipmentController::class, 'updateStatus'])->name('shipments.update-status');
    Route::post('/shipments/{id}/temperature-alert', [ShipmentController::class, 'toggleTemperatureAlert'])->name('shipments.temperature-alert');

    // Recalls & Returned Stock Management
    Route::resource('recalls', RecallController::class);
    Route::post('/recalls/{id}/status',          [RecallController::class, 'updateStatus'])->name('recalls.update-status');
    Route::post('/recalls/{id}/returns',         [RecallController::class, 'recordReturn'])->name('recalls.returns.store');
    Route::post('/recalls/returns/{id}/disposition', [RecallController::class, 'updateDisposition'])->name('recalls.returns.disposition');

    // Expiry Alerts & Pharmacovigilance
    Route::get('/alerts/expiry',               [AlertController::class, 'expiryAlerts'])->name('alerts.expiry');
    Route::post('/alerts/batches/{id}/quarantine', [AlertController::class, 'quarantineBatch'])->name('alerts.batches.quarantine');

    // Analytics & Compliance Reports
    Route::get('/reports/production',          [ReportController::class, 'productionReport'])->name('reports.production');
    Route::get('/reports/production/export',   [ReportController::class, 'exportProductionCsv'])->name('reports.production.export');
    Route::get('/reports/inventory',           [ReportController::class, 'inventoryReport'])->name('reports.inventory');
    Route::get('/reports/inventory/export',    [ReportController::class, 'exportInventoryCsv'])->name('reports.inventory.export');
});

// Distributor / Pharmacy Routes
Route::middleware(['auth', 'role:distributor_pharmacy'])->prefix('distributor')->name('distributor.')->group(function () {
    Route::get('/dashboard', [DistributorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [DistributorDashboardController::class, 'companyProfile'])->name('profile');
    Route::post('/profile', [DistributorDashboardController::class, 'updateCompanyProfile'])->name('profile.update');

    // 41-44 Receiving Inbound Shipments
    Route::get('/receiving',                         [ShipmentReceivingController::class, 'index'])->name('receiving.index');
    Route::get('/receiving/{id}',                    [ShipmentReceivingController::class, 'show'])->name('receiving.show');
    Route::post('/receiving/{id}/check-quantity',    [ShipmentReceivingController::class, 'checkQuantity'])->name('receiving.check-quantity');
    Route::post('/receiving/{id}/accept',            [ShipmentReceivingController::class, 'acceptShipment'])->name('receiving.accept');
    Route::post('/receiving/{id}/report-issue',      [ShipmentReceivingController::class, 'reportIssue'])->name('receiving.report-issue');

    // Medicine Verification & Anti-Counterfeit Scanner
    Route::get('/verification',                      [DistributorVerificationController::class, 'index'])->name('verification.index');
    Route::post('/verification/verify',              [DistributorVerificationController::class, 'verify'])->name('verification.verify');

    // 46-47 Warehouse Stock & Inventory Management
    Route::get('/inventory',                         [DistributorInventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory',                        [DistributorInventoryController::class, 'store'])->name('inventory.store');
    Route::post('/inventory/{id}/update-stock',       [DistributorInventoryController::class, 'updateStock'])->name('inventory.update-stock');

    // 48-49 Orders: Receive & Approve Pharmacy Orders
    Route::get('/orders',                            [PharmacyOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders',                           [PharmacyOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}',                       [PharmacyOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/approve',              [PharmacyOrderController::class, 'approve'])->name('orders.approve');
    Route::post('/orders/{id}/reject',               [PharmacyOrderController::class, 'reject'])->name('orders.reject');

    // 50-51 Shipments: Create Pharmacy Shipment & Track Delivery
    Route::get('/shipments',                         [DistributorShipmentController::class, 'index'])->name('shipments.index');
    Route::post('/shipments',                        [DistributorShipmentController::class, 'store'])->name('shipments.store');
    Route::get('/shipments/{id}',                    [DistributorShipmentController::class, 'show'])->name('shipments.show');
    Route::post('/shipments/{id}/status',            [DistributorShipmentController::class, 'updateStatus'])->name('shipments.update-status');

    // 52 Returns: Handle Returns & Stock Dispositions
    Route::get('/returns',                           [DistributorReturnController::class, 'index'])->name('returns.index');
    Route::post('/returns',                          [DistributorReturnController::class, 'store'])->name('returns.store');
    Route::get('/returns/{id}',                      [DistributorReturnController::class, 'show'])->name('returns.show');
    Route::post('/returns/{id}/disposition',         [DistributorReturnController::class, 'updateDisposition'])->name('returns.update-disposition');

    // Recalls: Handle Recalled Stock & Reverse Logistics
    Route::get('/recalls',                           [DistributorRecallController::class, 'index'])->name('recalls.index');
    Route::get('/recalls/{id}',                      [DistributorRecallController::class, 'show'])->name('recalls.show');
    Route::post('/recalls/{id}/quarantine',          [DistributorRecallController::class, 'quarantineStock'])->name('recalls.quarantine');
    Route::post('/recalls/{id}/pharmacy-return',     [DistributorRecallController::class, 'logPharmacyReturn'])->name('recalls.pharmacy-return');
    Route::post('/recalls/{id}/return-to-manufacturer', [DistributorRecallController::class, 'returnToManufacturer'])->name('recalls.return-to-manufacturer');

    // 54 Alerts: Low stock alert & 55 Alerts: Expiry alert
    Route::get('/alerts/low-stock',                  [DistributorAlertController::class, 'lowStockAlerts'])->name('alerts.low-stock');
    Route::post('/alerts/inventory/{id}/reorder-level', [DistributorAlertController::class, 'updateReorderLevel'])->name('alerts.reorder-level');
    Route::get('/alerts/expiry',                     [DistributorAlertController::class, 'expiryAlerts'])->name('alerts.expiry');
    Route::post('/alerts/inventory/{id}/quarantine', [DistributorAlertController::class, 'quarantineExpiry'])->name('alerts.quarantine-expiry');

    // 56 Reports: Stock report & 57 Reports: Shipment report
    Route::get('/reports/stock',                     [DistributorReportController::class, 'stockReport'])->name('reports.stock');
    Route::get('/reports/stock/export',              [DistributorReportController::class, 'exportStockCsv'])->name('reports.stock.export');
    Route::get('/reports/shipments',                 [DistributorReportController::class, 'shipmentReport'])->name('reports.shipments');
    Route::get('/reports/shipments/export',          [DistributorReportController::class, 'exportShipmentCsv'])->name('reports.shipments.export');
});

// Pharmacy Routes (Role: pharmacy or distributor_pharmacy with organization_type = pharmacy)
Route::middleware(['auth', 'role:pharmacy'])->prefix('pharmacy')->name('pharmacy.')->group(function () {
    // Dashboard & Profile
    Route::get('/dashboard', [PharmacyDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [PharmacyDashboardController::class, 'profile'])->name('profile');
    Route::post('/profile', [PharmacyDashboardController::class, 'updateProfile'])->name('profile.update');

    // 59 Orders: Create medicine order & Order history
    Route::get('/orders', [PharmacyMedicineOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [PharmacyMedicineOrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [PharmacyMedicineOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}', [PharmacyMedicineOrderController::class, 'show'])->name('orders.show');

    // 60-62 Receiving: Inbound shipments from Distributors
    Route::get('/receiving', [PharmacyReceivingController::class, 'index'])->name('receiving.index');
    Route::get('/receiving/{id}', [PharmacyReceivingController::class, 'show'])->name('receiving.show');
    Route::post('/receiving/{id}/check-quantity', [PharmacyReceivingController::class, 'checkQuantity'])->name('receiving.check-quantity');
    Route::post('/receiving/{id}/accept', [PharmacyReceivingController::class, 'acceptShipment'])->name('receiving.accept');
    Route::post('/receiving/{id}/report-issue', [PharmacyReceivingController::class, 'reportIssue'])->name('receiving.report-issue');

    // 63-64 Verification: Scan / Verify QR & Medicine Status Check
    Route::get('/verification', [PharmacyVerificationController::class, 'index'])->name('verification.index');
    Route::post('/verification/verify', [PharmacyVerificationController::class, 'verify'])->name('verification.verify');

    // 65 & 67 Inventory: View stock, batch & expiry tracking, update stock
    Route::get('/inventory', [PharmacyInventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [PharmacyInventoryController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{id}', [PharmacyInventoryController::class, 'show'])->name('inventory.show');
    Route::post('/inventory/{id}/update-stock', [PharmacyInventoryController::class, 'updateStock'])->name('inventory.update-stock');

    // 66 Inventory: Record sale / dispensing (POS) & Sales history
    Route::get('/sales', [PharmacySalesController::class, 'index'])->name('sales.index');
    Route::get('/sales/create', [PharmacySalesController::class, 'create'])->name('sales.create');
    Route::post('/sales', [PharmacySalesController::class, 'store'])->name('sales.store');
    Route::get('/sales/{id}', [PharmacySalesController::class, 'show'])->name('sales.show');

    // 68 Returns: Return medicine to distributor & Return history
    Route::get('/returns', [PharmacyReturnController::class, 'index'])->name('returns.index');
    Route::post('/returns', [PharmacyReturnController::class, 'store'])->name('returns.store');

    // 69 Recalls: Block recalled medicine
    Route::get('/recalls', [PharmacyRecallController::class, 'index'])->name('recalls.index');
    Route::post('/recalls/{id}/block', [PharmacyRecallController::class, 'blockStock'])->name('recalls.block');
    Route::post('/recalls/{id}/unblock', [PharmacyRecallController::class, 'unblockStock'])->name('recalls.unblock');

    // 70 & 71 Alerts: Low stock & Expiry alerts
    Route::get('/alerts/low-stock', [PharmacyAlertController::class, 'lowStock'])->name('alerts.low-stock');
    Route::get('/alerts/expiry', [PharmacyAlertController::class, 'expiry'])->name('alerts.expiry');

    // 72 & 73 Reports: Inventory & Sales reports + CSV export
    Route::get('/reports/inventory', [PharmacyReportController::class, 'inventoryReport'])->name('reports.inventory');
    Route::get('/reports/inventory/export', [PharmacyReportController::class, 'exportInventoryCsv'])->name('reports.inventory.export');
    Route::get('/reports/sales', [PharmacyReportController::class, 'salesReport'])->name('reports.sales');
    Route::get('/reports/sales/export', [PharmacyReportController::class, 'exportSalesCsv'])->name('reports.sales.export');
});




// Profile Routes (Any authenticated & approved role)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});