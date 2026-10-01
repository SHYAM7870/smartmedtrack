# Comprehensive Survey Handoff Report: Routes, Controllers, Middleware & Admin Features

**Agent**: Explorer 1 (Codebase Explorer: Routes, Controllers, and Middleware)  
**Working Directory**: `c:\xampp\htdocs\laravel_project\.agents\teamwork\teamwork_preview_explorer_survey_1`  
**Milestone**: Phase 0 — Discovery & Codebase Survey  
**Target Recipient**: `orchestrator_1` (Conversation ID: `3d204b94-674b-4110-a908-9135375ff846`)  
**Timestamp**: 2026-09-29T05:25:00Z  

---

## 1. Observation

### 1.1 Routing Architecture & Route Files
- **Route Definitions File**: `routes/web.php` (Lines 1–132, Total: 132 lines).
- **Console Routes**: `routes/console.php` (Lines 1–9, contains single artisan `inspire` command).
- **API Routes**: `routes/api.php` does **NOT exist** in the project filesystem.
- **Admin Route Grouping**: Defined at `routes/web.php:38–108` using:
  ```php
  Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () { ... });
  ```
- **Total Existing Admin Routes**: Exactly 41 routes are currently defined under `/admin/` in `routes/web.php`:
  1. `GET  /admin/dashboard` ➔ `AdminDashboardController::class, 'index'` ➔ `admin.dashboard` (Line 41)
  2. `GET  /admin/organizations` ➔ `AdminDashboardController::class, 'organizations'` ➔ `admin.organizations` (Line 44)
  3. `GET  /admin/organizations/{id}` ➔ `AdminDashboardController::class, 'showOrganization'` ➔ `admin.organizations.show` (Line 45)
  4. `GET  /admin/manufacturers` ➔ `AdminDashboardController::class, 'manufacturers'` ➔ `admin.manufacturers` (Line 46)
  5. `GET  /admin/distributors` ➔ `AdminDashboardController::class, 'distributors'` ➔ `admin.distributors` (Line 47)
  6. `GET  /admin/pharmacies` ➔ `AdminDashboardController::class, 'pharmacies'` ➔ `admin.pharmacies` (Line 48)
  7. `POST /admin/organizations/{id}/approve` ➔ `AdminDashboardController::class, 'approve'` ➔ `admin.organizations.approve` (Line 51)
  8. `POST /admin/organizations/{id}/reject` ➔ `AdminDashboardController::class, 'reject'` ➔ `admin.organizations.reject` (Line 52)
  9. `POST /admin/organizations/{id}/suspend` ➔ `AdminDashboardController::class, 'suspend'` ➔ `admin.organizations.suspend` (Line 53)
  10. `POST /admin/organizations/{id}/reactivate` ➔ `AdminDashboardController::class, 'reactivate'` ➔ `admin.organizations.reactivate` (Line 54)
  11. `POST /admin/organizations/{id}/status` ➔ `AdminDashboardController::class, 'updateOrganizationStatus'` ➔ `admin.organizations.update-status` (Line 55)
  12. `GET  /admin/organizations/{id}/verify` ➔ `AdminDashboardController::class, 'verifyOrganization'` ➔ `admin.organizations.verify` (Line 57)
  13. `POST /admin/organizations/{id}/verify` ➔ `AdminDashboardController::class, 'submitVerification'` ➔ `admin.organizations.verify.submit` (Line 58)
  14. `GET  /admin/users` ➔ `AdminDashboardController::class, 'users'` ➔ `admin.users` (Line 62)
  15. `GET  /admin/users/{id}` ➔ `AdminDashboardController::class, 'showUser'` ➔ `admin.users.show` (Line 63)
  16. `POST /admin/users/{id}/status` ➔ `AdminDashboardController::class, 'updateUserStatus'` ➔ `admin.users.update-status` (Line 64)
  17. `POST /admin/users/{id}/approve` ➔ `AdminDashboardController::class, 'approve'` ➔ `admin.users.approve` (Line 65)
  18. `POST /admin/users/{id}/reject` ➔ `AdminDashboardController::class, 'reject'` ➔ `admin.users.reject` (Line 66)
  19. `POST /admin/users/{id}/suspend` ➔ `AdminDashboardController::class, 'suspend'` ➔ `admin.users.suspend` (Line 67)
  20. `POST /admin/users/{id}/activate` ➔ `AdminDashboardController::class, 'activate'` ➔ `admin.users.activate` (Line 68)
  21. `POST /admin/users/{id}/deactivate` ➔ `AdminDashboardController::class, 'deactivate'` ➔ `admin.users.deactivate` (Line 69)
  22. `POST /admin/users/{id}/reactivate` ➔ `AdminDashboardController::class, 'reactivate'` ➔ `admin.users.reactivate` (Line 70)
  23. `POST /admin/users/{id}/reset-access` ➔ `AdminDashboardController::class, 'resetAccess'` ➔ `admin.users.reset-access` (Line 71)
  24. `POST /admin/users/{id}/delete` ➔ `AdminDashboardController::class, 'deleteUser'` ➔ `admin.users.delete` (Line 72)
  25. `GET  /admin/batches` ➔ `AdminDashboardController::class, 'batches'` ➔ `admin.batches` (Line 75)
  26. `POST /admin/batches/{id}/recall` ➔ `AdminDashboardController::class, 'recallBatch'` ➔ `admin.batches.recall` (Line 76)
  27. `POST /admin/batches/{id}/lift-recall` ➔ `AdminDashboardController::class, 'liftRecall'` ➔ `admin.batches.lift-recall` (Line 77)
  28. `GET  /admin/shipments` ➔ `AdminDashboardController::class, 'shipments'` ➔ `admin.shipments` (Line 80)
  29. `GET  /admin/verifications` ➔ `AdminDashboardController::class, 'verifications'` ➔ `admin.verifications` (Line 83)
  30. `POST /admin/verifications/{id}/resolve` ➔ `AdminDashboardController::class, 'resolveVerification'` ➔ `admin.verifications.resolve` (Line 84)
  31. `GET  /admin/complaints` ➔ `AdminDashboardController::class, 'complaints'` ➔ `admin.complaints` (Line 87)
  32. `POST /admin/complaints/{id}/status` ➔ `AdminDashboardController::class, 'updateComplaintStatus'` ➔ `admin.complaints.status` (Line 88)
  33. `GET  /admin/audit-logs` ➔ `AdminDashboardController::class, 'auditLogs'` ➔ `admin.audit-logs` (Line 91)
  34. `GET  /admin/system-health` ➔ `AdminDashboardController::class, 'systemHealth'` ➔ `admin.system-health` (Line 92)
  35. `GET  /admin/investigations` ➔ `AdminDashboardController::class, 'investigations'` ➔ `admin.investigations` (Line 95)
  36. `POST /admin/investigations` ➔ `AdminDashboardController::class, 'storeInvestigation'` ➔ `admin.investigations.store` (Line 96)
  37. `POST /admin/investigations/{id}/status` ➔ `AdminDashboardController::class, 'updateInvestigationStatus'` ➔ `admin.investigations.status` (Line 97)
  38. `POST /admin/regulatory-alerts` ➔ `AdminDashboardController::class, 'storeRegulatoryAlert'` ➔ `admin.regulatory-alerts.store` (Line 100)
  39. `GET  /admin/reports/export` ➔ `AdminDashboardController::class, 'exportReport'` ➔ `admin.reports.export` (Line 103)
  40. `GET  /admin/settings` ➔ `AdminDashboardController::class, 'settings'` ➔ `admin.settings` (Line 106)
  41. `POST /admin/settings` ➔ `AdminDashboardController::class, 'updateSettings'` ➔ `admin.settings.update` (Line 107)

### 1.2 Authentication & Authorization Middleware
- **Framework Version**: Laravel 12 (`"laravel/framework": "^12.0"` in `composer.json:10`).
- **Middleware Registration**: `bootstrap/app.php:14–18`:
  ```php
  ->withMiddleware(function (Middleware $middleware): void {
      $middleware->alias([
          'role' => RoleMiddleware::class,
      ]);
  })
  ```
- **RoleMiddleware Implementation**: `app/Http/Middleware/RoleMiddleware.php:17–49`:
  - Line 19–21: Unauthenticated requests redirected: `if (!Auth::check()) return redirect()->route('login');`
  - Line 25–27: Role check: `if ($user->role !== $role) abort(403, 'Unauthorized. Access restricted for your assigned role.');`
  - Line 29–46: Status check: `if ($user->status !== 'approved' && $user->status !== 'verified') { Auth::logout(); ... return redirect()->route('login')->withErrors(['email' => $statusMsg]); }`
  - Result: Only users with `role === 'admin'` AND `status` in `['approved', 'verified']` are granted access to any `/admin/*` route.

### 1.3 Controllers Survey
- **Controllers Directory**: `app/Http/Controllers/`
  - `Admin/AdminDashboardController.php` (1,153 lines, 37 public methods handling all 41 existing routes).
  - `Manufacturer/ProductController.php` (150 lines): Scoped exclusively to `$user = Auth::user(); Product::where('user_id', $user->id)`. Returns views in `manufacturer/products/`.
  - `Manufacturer/RawMaterialController.php` (215 lines): Manages manufacturer raw material lots.
  - `Manufacturer/ManufacturerDashboardController.php` (45 lines).
  - `Distributor/DistributorDashboardController.php` (35 lines).
  - `ProfileController.php` (65 lines).
  - `Auth/LoginController.php`, `Auth/RegisterController.php`, `Auth/LogoutController.php`.
- **Admin Controller Methods & Returned Views**:
  - `index()` ➔ view `admin.dashboard` (compacts 19 dynamic counters and Eloquent model collections).
  - `organizations()` ➔ view `admin.organizations` (filters by type, status, search; 9 KPI counters).
  - `showOrganization($id)` ➔ view `admin.organization-details` (loads org, activityHistory, batches, shipments).
  - `manufacturers()`, `distributors()`, `pharmacies()` ➔ proxies to `organizations()` with type pre-filled.
  - `users()` ➔ view `admin.users` (loads users filtered by role/status/search, 5 KPI counters).
  - `showUser($id)` ➔ proxies to `showOrganization($id)` returning `admin.organization-details`.
  - Status/action mutators (`updateOrganizationStatus`, `updateUserStatus`, `approve`, `reject`, `suspend`, `reactivate`, `deactivate`, `resetAccess`, `deleteUser`) ➔ mutate database record, log to `AuditLog`, return `back()`.
  - `batches()` ➔ view `admin.batches` (loads batches with product & manufacturer, status counts).
  - `recallBatch($id)` & `liftRecall($id)` ➔ update batch status, timestamp, audit log, return `back()`.
  - `shipments()` ➔ view `admin.shipments` (loads shipments with sender, receiver, batch.product, status counts).
  - `verifications()` ➔ view `admin.verifications` (loads verification logs with batch.product, resolver, counts).
  - `resolveVerification($id)` ➔ updates log `resolved = true`, audit log, returns `back()`.
  - `complaints()` ➔ view `admin.complaints` (loads complaints with product & user, counts).
  - `updateComplaintStatus($id)` ➔ updates status, audit log, returns `back()`.
  - `auditLogs()` ➔ view `admin.audit-logs` (loads paginated audit logs with user).
  - `systemHealth()` ➔ view `admin.system-health` (relational DB status, latency, server time, sessions).
  - `verifyOrganization($id)` ➔ view `admin.verify-organization` (checklist form, existing verification record, audit trail).
  - `submitVerification($id)` ➔ computes risk score from 6 checks, updates `OrganizationVerification` and `User` status, audit log, redirects back.
  - `investigations()` ➔ view `admin.investigations` (loads cases with batch.product, targetUser, creator).
  - `storeInvestigation()` & `updateInvestigationStatus($id)` ➔ case CRUD and status tracking.
  - `storeRegulatoryAlert()` ➔ creates `RegulatoryAlert`, logs to audit, returns `back()`.
  - `exportReport()` ➔ returns `StreamedResponse` generating CSV download for `organizations`, `batches`, `shipments`, `verifications`, `audit_logs`.
  - `settings()` ➔ view `admin.settings` (loads `PlatformSetting` key-value pairs, lists broadcasted alerts).
  - `updateSettings()` ➔ updates `PlatformSetting`, audit log, returns `back()`.

### 1.4 Status of `/admin/medicines` and `/admin/track`
- **Route `/admin/medicines` (or `/admin/products`)**:
  - `routes/web.php`: **DOES NOT EXIST**.
  - Controllers: **NO** admin method exists.
  - Views: **NO** `admin/medicines.blade.php` exists.
  - Direct request returns `404 Not Found`.
- **Route `/admin/track` (Traceability Tracker)**:
  - `routes/web.php`: **DOES NOT EXIST**.
  - Controllers: **NO** admin method exists.
  - Views: **NO** `admin/track.blade.php` exists.
  - Direct request returns `404 Not Found`.

### 1.5 Admin Sidebar Navigation State
- In `resources/views/admin/dashboard.blade.php:8–47`: Exactly 10 links are rendered:
  1. Dashboard (`admin.dashboard`)
  2. Organizations Registry (`admin.organizations`)
  3. User Accounts (`admin.users`)
  4. Batches & Recalls (`admin.batches`)
  5. Shipments Tracking (`admin.shipments`)
  6. Counterfeit & Scans (`admin.verifications`)
  7. Investigations (`admin.investigations`)
  8. Complaints (`admin.complaints`)
  9. Audit Trail (`admin.audit-logs`)
  10. Settings & Rules (`admin.settings`)
  *(Missing: System Diagnostics, Medicines Catalog, Traceability Tracker, Reports/Export)*
- In `resources/views/admin/shipments.blade.php` and 9 other admin views: Exactly 11 links are rendered (adds `admin.system-health`).
  *(Still missing: Medicines Catalog, Traceability Tracker, Reports/Export)*
- Sidebar HTML is copy-pasted across 13 distinct blade files rather than extracted into a shared blade partial.

---

## 2. Logic Chain

1. **Routing to Controller Mapping**:
   Every route in `routes/web.php` for admin maps to `App\Http\Controllers\Admin\AdminDashboardController`. The controller contains rich Eloquent querying logic and audit logging. However, when a request hits `/admin/medicines` or `/admin/track`, Laravel matches no registered route in `RouteCollection` and throws a `NotFoundHttpException` (HTTP 404).

2. **Manufacturer vs Admin Medicines Logic**:
   `Manufacturer\ProductController` exists but filters strictly by `$user->id`:
   ```php
   $products = Product::where('user_id', $user->id)->orderBy('created_at', 'desc')->paginate(12);
   ```
   Admin needs a cross-manufacturer catalog where an administrator can view medicines from **any** manufacturer, filter by manufacturer name/ID, filter by dosage form and classification, search by brand/generic name, and see associated batch counts and batch details. Because `Product` model (`app/Models/Product.php`) does not currently declare `batches()`, calling `$product->batches` would trigger an exception unless `batches()` (`hasMany(ProductBatch::class, 'product_id')`) is added to `Product.php`.

3. **Traceability Lifecycle Data Chain**:
   To satisfy Requirement R2 (`/admin/track`), the supply chain lifecycle consists of three interconnected database tables:
   - **Origin**: `ProductBatch` (`app/Models/ProductBatch.php`) storing `batch_number`, `gtin`, `manufacturing_date`, `expiry_date`, `quantity`, `user_id` (manufacturer), and `status`.
   - **Chain of Custody**: `Shipment` (`app/Models/Shipment.php`) linked via `batch_id`, with `sender_id`, `receiver_id`, `receiver_name`, `origin_address`, `destination_address`, `status`, `dispatched_at`, `delivered_at`, `temperature_alert`.
   - **Authentication / Dispensing / Consumer**: `VerificationLog` (`app/Models/VerificationLog.php`) linked via `batch_id`, with `serial_number`, `scanned_by_type` (`consumer`, `pharmacy`, `distributor`, `inspector`), `location_city`, `result` (`genuine`, `suspicious`, `counterfeit`, `recalled`), `risk_score`.
   Therefore, querying by `batch_number`, `gtin`, or `serial_number` can seamlessly stitch together a full timeline from Manufacturer ➔ Shipment ➔ Wholesaler/Distributor ➔ Dispensing Pharmacy ➔ Consumer Scan.

4. **16-Feature Inventory Decomposition**:
   Examining the user requirements in `ORIGINAL_REQUEST.md`, comments in `routes/web.php` (`// 9. Investigations (#14)`, `// 10. Safety Broadcasts (#15)`, `// 11. Data Exporter (#16)`, `// 12. Settings (#18)`), database tables, and view files reveals the full 16-feature suite of the National Pharmaceutical Traceability Command Center. 14 features currently have functional routes and views, but 2 are completely absent (`/admin/medicines` and `/admin/track`), and the navigation is fragmented.

---

## 3. Caveats

1. **No Shared Sidebar Component**:
   Currently, all 13 admin blade files repeat identical `@section('sidebar-menu')` code. Updating the sidebar requires either updating all 13 files or refactoring them to `@include('admin.partials.sidebar')` (which is standard and clean).
2. **Missing Eloquent Relation**:
   `app/Models/Product.php` has `manufacturer()` (`belongsTo(User::class, 'user_id')`) and `user_id`, but lacks `public function batches() { return $this->hasMany(ProductBatch::class, 'product_id'); }`. This must be added to enable eager loading `$product->load('batches')`.
3. **Unused View File**:
   `resources/views/admin/user-details.blade.php` is an orphaned file. In `AdminDashboardController::showUser()`, the controller forwards to `showOrganization()`, which returns `admin.organization-details`. This causes no runtime errors, but should be documented.
4. **Data Exporter & Safety Alerts UI**:
   - `admin.reports.export` exists as a `GET` route returning a streamed CSV, but has no dedicated reports dashboard page; it is triggered via buttons.
   - `admin.regulatory-alerts.store` exists as a `POST` route, but its form is embedded within `admin.settings` rather than having its own dedicated navigation item.
5. **No `routes/api.php`**:
   The application is purely server-rendered Blade with session auth and CSRF protection. No API tokens or Sanctum routes are configured or required.

---

## 4. Conclusion: 16 Admin Panel Features Audit & Action Plan

### 4.1 Master Audit Table (Features 1 to 16)

| # | Feature Name | Route Path | HTTP Method | Route Name | Controller Method | View Template | DB Models Used | Current Status |
|---|--------------|------------|-------------|------------|-------------------|---------------|----------------|----------------|
| **1** | **Authority Dashboard Overview** | `/admin/dashboard` | `GET` | `admin.dashboard` | `AdminDashboardController@index` | `admin.dashboard` | `User`, `Product`, `ProductBatch`, `Shipment`, `VerificationLog`, `Complaint`, `AuditLog` | **Operational** (100% dynamic DB metrics) |
| **2** | **Organizations Registry** | `/admin/organizations` | `GET` | `admin.organizations` | `AdminDashboardController@organizations` | `admin.organizations` | `User`, `ManufacturerProfile`, `DistributorProfile`, `Product` | **Operational** (Filters for mfg, dist, pharm, status) |
| **3** | **Organization Dossier Inspection** | `/admin/organizations/{id}` | `GET` | `admin.organizations.show` | `AdminDashboardController@showOrganization` | `admin.organization-details` | `User`, `ProductBatch`, `Shipment`, `AuditLog` | **Operational** (Detailed dossier with audit history) |
| **4** | **Organization Verification Workflow** | `/admin/organizations/{id}/verify` | `GET`, `POST` | `admin.organizations.verify` / `.submit` | `AdminDashboardController@verifyOrganization` & `submitVerification` | `admin.verify-organization` | `User`, `OrganizationVerification`, `AuditLog` | **Operational** (6 compliance checks, risk scoring 0-100) |
| **5** | **User Accounts Management** | `/admin/users` | `GET`, `POST` | `admin.users`, actions: `.approve`, `.reject`, `.suspend`, `.activate`, `.deactivate`, `.reactivate`, `.reset-access`, `.delete` | `AdminDashboardController@users` & action handlers | `admin.users` | `User`, `ManufacturerProfile`, `DistributorProfile`, `AuditLog` | **Operational** (Role filtering, credentials reset, status mutations) |
| **6** | **Dedicated Admin Medicines Catalog (R1)** | `/admin/medicines` (or `/admin/products`) | `GET` | `admin.medicines` | `AdminDashboardController@medicines` (or `AdminMedicineController@index`) | `admin.medicines` | `Product`, `User`, `ProductBatch` | **MISSING (404)** ❌ (Must be implemented) |
| **7** | **Batches & Recalls Management** | `/admin/batches` | `GET`, `POST` | `admin.batches`, `.recall`, `.lift-recall` | `AdminDashboardController@batches`, `recallBatch`, `liftRecall` | `admin.batches` | `ProductBatch`, `Product`, `User`, `AuditLog` | **Operational** (Active/recalled/expired filter, recall modal) |
| **8** | **Unified Traceability Tracker (R2)** | `/admin/track` | `GET` | `admin.track` | `AdminDashboardController@track` (or `AdminTrackController@index`) | `admin.track` | `ProductBatch`, `Product`, `User`, `Shipment`, `VerificationLog`, `Complaint` | **MISSING (404)** ❌ (Must be implemented) |
| **9** | **Shipments Surveillance & Logistics** | `/admin/shipments` | `GET` | `admin.shipments` | `AdminDashboardController@shipments` | `admin.shipments` | `Shipment`, `User`, `ProductBatch`, `Product` | **Operational** (Telemetry, status filter, in-transit KPIs) |
| **10** | **Verification Scans & Counterfeit Alerts** | `/admin/verifications` | `GET`, `POST` | `admin.verifications`, `.resolve` | `AdminDashboardController@verifications`, `resolveVerification` | `admin.verifications` | `VerificationLog`, `ProductBatch`, `Product`, `User`, `AuditLog` | **Operational** (Counterfeit detection, risk scores, resolver action) |
| **11** | **Adverse Events & Complaints** | `/admin/complaints` | `GET`, `POST` | `admin.complaints`, `.status` | `AdminDashboardController@complaints`, `updateComplaintStatus` | `admin.complaints` | `Complaint`, `Product`, `User`, `AuditLog` | **Operational** (Defect reports, severity badges, admin investigation notes) |
| **12** | **Incident Investigations Management** | `/admin/investigations` | `GET`, `POST` | `admin.investigations`, `.store`, `.status` | `AdminDashboardController@investigations`, `storeInvestigation`, `updateInvestigationStatus` | `admin.investigations` | `Investigation`, `ProductBatch`, `User`, `AuditLog` | **Operational** (Case creation, target batch/user links, evidence tracking) |
| **13** | **Targeted Regulatory Safety Broadcasts** | `/admin/regulatory-alerts` (Broadcasts) | `POST` | `admin.regulatory-alerts.store` | `AdminDashboardController@storeRegulatoryAlert` | Form inside `admin.settings` | `RegulatoryAlert`, `User`, `AuditLog` | **Operational** (Can also be given dedicated GET route or modal) |
| **14** | **Comprehensive Data Exporter & Reports** | `/admin/reports/export` | `GET` | `admin.reports.export` | `AdminDashboardController@exportReport` | Streamed CSV download | `User`, `ProductBatch`, `Shipment`, `VerificationLog`, `AuditLog` | **Operational** (Exports 5 CSV datasets; needs dedicated sidebar link or reports page) |
| **15** | **Regulatory Audit Trail & Logs** | `/admin/audit-logs` | `GET` | `admin.audit-logs` | `AdminDashboardController@auditLogs` | `admin.audit-logs` | `AuditLog`, `User` | **Operational** (Paginated cryptographic audit stream with IP and filters) |
| **16** | **System Diagnostics & Platform Health** | `/admin/system-health` | `GET` | `admin.system-health` | `AdminDashboardController@systemHealth` | `admin.system-health` | Direct DB connection, sessions table, system telemetry | **Operational** (Live DB latency, node status, uptime) |
| *(17)* | **Platform Settings & Controlled Document Rules** | `/admin/settings` | `GET`, `POST` | `admin.settings`, `.update` | `AdminDashboardController@settings`, `updateSettings` | `admin.settings` | `PlatformSetting`, `RegulatoryAlert`, `AuditLog` | **Operational** (Controlled doc rules, recall templates) |

---

### 4.2 Exact Specification for Requirement R1 (`/admin/medicines`)

1. **Route**:
   Add to `routes/web.php` inside the admin route group:
   ```php
   Route::get('/medicines', [AdminDashboardController::class, 'medicines'])->name('medicines');
   Route::get('/medicines/{id}', [AdminDashboardController::class, 'showMedicine'])->name('medicines.show');
   ```
2. **Model Adjustment**:
   In `app/Models/Product.php`, add:
   ```php
   public function batches()
   {
       return $this->hasMany(ProductBatch::class, 'product_id');
   }
   ```
3. **Controller Method (`AdminDashboardController::medicines`)**:
   ```php
   public function medicines(Request $request)
   {
       $query = Product::with(['manufacturer', 'batches']);

       if ($request->filled('manufacturer_id')) {
           $query->where('user_id', $request->manufacturer_id);
       }

       if ($request->filled('dosage_form')) {
           $query->where('dosage_form', $request->dosage_form);
       }

       if ($request->filled('classification')) {
           $query->where('classification', $request->classification);
       }

       if ($request->filled('status')) {
           $query->where('status', $request->status);
       }

       if ($request->filled('search')) {
           $s = $request->search;
           $query->where(function ($q) use ($s) {
               $q->where('product_name', 'like', "%{$s}%")
                 ->orWhere('generic_name', 'like', "%{$s}%")
                 ->orWhere('brand_name', 'like', "%{$s}%")
                 ->orWhere('registration_number', 'like', "%{$s}%");
           });
       }

       $products = $query->orderBy('created_at', 'desc')->paginate(12);

       $totalProducts = Product::count();
       $activeProducts = Product::where('status', 'active')->count();
       $totalBatches = ProductBatch::count();
       $manufacturers = User::where(function($q) {
           $q->where('role', 'manufacturer')->orWhereHas('manufacturerProfile');
       })->get();

       $dosageForms = Product::distinct()->pluck('dosage_form')->filter();

       return view('admin.medicines', compact(
           'products',
           'totalProducts',
           'activeProducts',
           'totalBatches',
           'manufacturers',
           'dosageForms'
       ));
   }
   ```
4. **View Template**: Create `resources/views/admin/medicines.blade.php` matching the enterprise dark/light theme, containing:
   - KPI cards (Total Registered Medicines, Active In Circulation, Total Associated Batches, Registered Manufacturers).
   - Filter bar: Search input, Manufacturer dropdown, Dosage form dropdown, Status dropdown.
   - Products Table/Cards: Product name, Generic/Brand, Manufacturer badge, Dosage form & Strength, NDC/Registration #, Associated Batches count badge, Status badge.
   - Batch Drawer / Modal: Clicking "Batches (X)" opens a modal displaying all batches for that medicine (Batch #, GTIN, Mfg Date, Expiry Date, Status).

---

### 4.3 Exact Specification for Requirement R2 (`/admin/track`)

1. **Route**:
   Add to `routes/web.php` inside the admin route group:
   ```php
   Route::get('/track', [AdminDashboardController::class, 'track'])->name('track');
   ```
2. **Controller Method (`AdminDashboardController::track`)**:
   ```php
   public function track(Request $request)
   {
       $queryStr = trim($request->get('query', ''));
       $batch = null;
       $verificationLog = null;
       $shipments = collect();
       $verificationLogs = collect();
       $complaints = collect();

       if (!empty($queryStr)) {
           // 1. Try finding by batch_number or gtin
           $batch = ProductBatch::with(['product', 'manufacturer'])
               ->where('batch_number', $queryStr)
               ->orWhere('gtin', $queryStr)
               ->first();

           // 2. If not found by batch, try by serial number in verification logs
           if (!$batch) {
               $verificationLog = VerificationLog::with('batch.product', 'batch.manufacturer')
                   ->where('serial_number', $queryStr)
                   ->first();

               if ($verificationLog && $verificationLog->batch) {
                   $batch = $verificationLog->batch;
               }
           }

           if ($batch) {
               // Load full chain of custody shipments
               $shipments = Shipment::with(['sender', 'receiver'])
                   ->where('batch_id', $batch->id)
                   ->orderBy('dispatched_at', 'asc')
                   ->get();

               // Load all verification scans
               $verificationLogs = VerificationLog::where('batch_id', $batch->id)
                   ->orderBy('created_at', 'asc')
                   ->get();

               // Load any complaints
               $complaints = Complaint::where('batch_number', $batch->batch_number)
                   ->orWhere('product_id', $batch->product_id)
                   ->orderBy('created_at', 'desc')
                   ->get();
           }
       }

       // Recent traceable batches for quick lookup buttons
       $recentBatches = ProductBatch::with('product')
           ->orderBy('created_at', 'desc')
           ->limit(6)
           ->get();

       return view('admin.track', compact(
           'queryStr',
           'batch',
           'verificationLog',
           'shipments',
           'verificationLogs',
           'complaints',
           'recentBatches'
       ));
   }
   ```
3. **View Template**: Create `resources/views/admin/track.blade.php`:
   - Interactive search header: single high-visibility search input with toggle pills for "Batch Number", "GTIN", "Serial Code", plus quick-click badges for sample/recent batches.
   - Dynamic Timeline / Stepper (Manufacturer -> Shipment -> Distributor Hub -> Pharmacy Dispense -> Consumer Scan).
   - Real-time status cards (Batch Status, Temperature Alerts, Recall notices, Risk score).
   - Custody transfer details table showing Origin -> Destination, Transit dates, Sender & Receiver organization names.
   - Verification logs table showing scans, city locations, and authenticity verdict.

---

### 4.4 Exact Specification for Requirement R3 (Sidebar & Navigation Guarantee)

1. **Sidebar Navigation Update**:
   Update all admin views (or extract into `resources/views/admin/partials/sidebar.blade.php`) to contain links to all core features:
   ```blade
   <a href="{{ route('admin.dashboard') }}" class="nav-link-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
       <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
   </a>
   <a href="{{ route('admin.organizations') }}" class="nav-link-custom {{ request()->routeIs('admin.organizations*') || request()->routeIs('admin.manufacturers') || request()->routeIs('admin.distributors') || request()->routeIs('admin.pharmacies') ? 'active' : '' }}">
       <i class="bi bi-building-gear"></i> <span>Organizations Registry</span>
   </a>
   <a href="{{ route('admin.users') }}" class="nav-link-custom {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
       <i class="bi bi-people-fill"></i> <span>User Accounts</span>
   </a>
   <a href="{{ route('admin.medicines') }}" class="nav-link-custom {{ request()->routeIs('admin.medicines*') ? 'active' : '' }}">
       <i class="bi bi-capsule"></i> <span>Medicines Catalog</span>
   </a>
   <a href="{{ route('admin.batches') }}" class="nav-link-custom {{ request()->routeIs('admin.batches*') ? 'active' : '' }}">
       <i class="bi bi-boxes"></i> <span>Batches & Recalls</span>
   </a>
   <a href="{{ route('admin.track') }}" class="nav-link-custom {{ request()->routeIs('admin.track*') ? 'active' : '' }}">
       <i class="bi bi-geo-alt-fill"></i> <span>Traceability Tracker</span>
   </a>
   <a href="{{ route('admin.shipments') }}" class="nav-link-custom {{ request()->routeIs('admin.shipments*') ? 'active' : '' }}">
       <i class="bi bi-truck-front-fill"></i> <span>Shipments Tracking</span>
   </a>
   <a href="{{ route('admin.verifications') }}" class="nav-link-custom {{ request()->routeIs('admin.verifications*') ? 'active' : '' }}">
       <i class="bi bi-qr-code-scan"></i> <span>Counterfeit & Scans</span>
   </a>
   <a href="{{ route('admin.investigations') }}" class="nav-link-custom {{ request()->routeIs('admin.investigations*') ? 'active' : '' }}">
       <i class="bi bi-shield-shaded"></i> <span>Investigations</span>
   </a>
   <a href="{{ route('admin.complaints') }}" class="nav-link-custom {{ request()->routeIs('admin.complaints*') ? 'active' : '' }}">
       <i class="bi bi-exclamation-octagon-fill"></i> <span>Complaints</span>
   </a>
   <a href="{{ route('admin.audit-logs') }}" class="nav-link-custom {{ request()->routeIs('admin.audit-logs*') ? 'active' : '' }}">
       <i class="bi bi-journal-code"></i> <span>Audit Trail</span>
   </a>
   <a href="{{ route('admin.system-health') }}" class="nav-link-custom {{ request()->routeIs('admin.system-health*') ? 'active' : '' }}">
       <i class="bi bi-cpu"></i> <span>System Diagnostics</span>
   </a>
   <a href="{{ route('admin.settings') }}" class="nav-link-custom {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
       <i class="bi bi-gear-wide-connected"></i> <span>Settings & Rules</span>
   </a>
   ```
2. **Dashboard Widgets**:
   In `resources/views/admin/dashboard.blade.php`:
   - Add a direct link card or quick action button to `/admin/medicines` (Total Products metric card linking directly to `route('admin.medicines')`).
   - Add a dedicated "Track Batch / Medicine" search bar or quick action button in the top action banner linking directly to `route('admin.track')`.

---

## 5. Verification Method

### 5.1 Route Existence & Integrity Inspection
To verify all routes independently, inspect:
1. `routes/web.php` lines 38–108 for admin route registrations.
2. Verify route names:
   ```bash
   php artisan route:list --path=admin
   ```
   **Expected**: Exactly 43+ routes listed (41 existing + `admin.medicines` + `admin.track`).

### 5.2 Automated Feature Tests
The project features an automated test suite located at `tests/Feature/AuthAndDashboardTest.php`.
To verify authorization and routes:
1. Run feature tests:
   ```bash
   php artisan test
   ```
2. Create dedicated feature tests:
   - `test_admin_can_access_medicines_catalog()`: Tests `GET /admin/medicines`, asserts 200, asserts view has `products`, `totalProducts`, and product rows.
   - `test_admin_can_track_batch_by_batch_number()`: Tests `GET /admin/track?query=BT-2026-CV50-01`, asserts 200, asserts see `Nova BioPharma Labs`, asserts see `In Transit` / `Delivered` shipment steps.
   - `test_admin_can_track_batch_by_serial_number()`: Tests `GET /admin/track?query=SMT-QR-9901-FAKE-01`, asserts 200, asserts see counterfeit scan detection details.
   - `test_non_admin_cannot_access_medicines_or_track()`: Tests manufacturer accessing `/admin/medicines` and `/admin/track` returns 403.
   - `test_unauthenticated_redirected_to_login()`: Tests unauthenticated user visiting `/admin/medicines` redirects to `/login`.

### 5.3 Invalidation Conditions
This survey report would be invalidated if:
- `routes/web.php` has undocumented route definitions in other packages or service providers (verified: `AppServiceProvider` contains standard bootstrap code only).
- Middleware bypasses or alternate auth guards exist (verified: only `auth` and `RoleMiddleware` are applied).
