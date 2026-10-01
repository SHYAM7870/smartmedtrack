# Project: Pharmaceutical Traceability Admin Panel Completion

## Architecture
- **Framework**: Laravel 12 on PHP 8.2+ with SQLite database (`database/database.sqlite`).
- **Authentication & Authorization**: Session-based auth with `RoleMiddleware` restricting `/admin/*` routes to users with `role === 'admin'` and status in `['approved', 'verified']`.
- **UI Architecture**: Blade templates extending `layouts.dashboard` with Bootstrap 5.3.3 and Bootstrap Icons.
- **Centralized Navigation Architecture**: Centralized `admin.partials.sidebar` partial to unify navigation across all admin views.
- **Data Model Relationships**:
  - `Product` hasMany `ProductBatch` (`batches`)
  - `Product` belongsTo `User` (`manufacturer`)
  - `ProductBatch` belongsTo `Product` (`product`), belongsTo `User` (`manufacturer`)
  - `ProductBatch` hasMany `Shipment` (`shipments`)
  - `ProductBatch` hasMany `VerificationLog` (`verificationLogs`)
  - `Shipment` belongsTo `User` (`sender`), belongsTo `User` (`receiver`), belongsTo `ProductBatch` (`batch`)
  - `VerificationLog` belongsTo `ProductBatch` (`batch`), belongsTo `User` (`resolver`)

## Feature Inventory
Every feature from the Survey phase is mapped to its assigned milestone:

| # | Feature | Description | Milestone | Source |
|---|---------|-------------|-----------|--------|
| 1 | Admin Dashboard & Executive Command | Authority overview with 12 dynamic metric cards, live table surveillance, quick actions | M3 | survey |
| 2 | Organizations Registry Hub | Comprehensive registry of manufacturers, distributors, pharmacies with status filters | M3 | survey |
| 3 | Manufacturers Directory | Filtered view for registered pharmaceutical manufacturers and profiles | M3 | survey |
| 4 | Distributors Directory | Filtered view for certified wholesale distribution hubs and cold-chain handlers | M3 | survey |
| 5 | Pharmacies Directory | Filtered view for licensed dispensing community and clinical hospital pharmacies | M3 | survey |
| 6 | Organization Verification Workflow | 6-point regulatory verification checklist, document review, dynamic risk score (0-100%) | M3 | survey |
| 7 | User Accounts & Access Control | Complete user account management, role filtering, credential reset, status mutation | M3 | survey |
| 8 | Dedicated Admin Medicines Catalog Page (R1) | Cross-manufacturer medicines catalog with search, filters (mfg, dosage, status), batch association modal | M1 | survey, R1 |
| 9 | Product Batches & Recalls Management | Batch inventory, active/recalled/expired status filtering, emergency recall issuance & lift | M3 | survey |
| 10 | Unified Medicine Traceability Tracker View (R2) | Omni-lookup by Batch #, GTIN, or Serial # with 5-stage visual lifecycle timeline & cold chain telemetry | M2 | survey, R2 |
| 11 | Shipments Surveillance & Logistics | Real-time freight tracking, temperature excursion monitoring, chain-of-custody transfer | M3 | survey |
| 12 | Counterfeit Scans & Authenticity Verifications | QR scan authentication logs, anomaly threat risk scores, resolution workflow | M3 | survey |
| 13 | Incident Investigations & Forensics | Formal case files for suspect batches/organizations, evidence notes, status workflow | M3 | survey |
| 14 | Adverse Events & Quality Complaints | Defect and adverse event reports, severity badges, recall linkage, investigation notes | M3 | survey |
| 15 | Cryptographic Audit Trail & Logs | Immutable regulatory event log with user tracking, IP address, polymorphic entity reference | M3 | survey |
| 16 | System Diagnostics & Platform Infrastructure / Settings | System health metrics, DB latency, active sessions, platform rules, regulatory safety alerts | M3 | survey |

## Milestones

| # | Name | Scope | Dependencies | Status |
|---|------|-------|-------------|--------|
| E2E | E2E Testing Suite Track | Comprehensive opaque-box test suite (Tiers 1-4, ≥50 tests) in `tests/Feature/AdminPanelE2ETest.php` | none | IN_PROGRESS |
| M1 | Dedicated Admin Medicines Catalog (R1) | Add `batches()` to `Product.php`, implement `admin.medicines` route & controller, build `admin/medicines.blade.php` with filters & batch association modal | none | READY |
| M2 | Unified Traceability Tracker (R2) | Implement `admin.track` route & controller with omni-search, build `admin/track.blade.php` with 5-stage timeline stepper & telemetry | M1 | READY |
| M3 | Admin Sidebar & Dynamic Guarantee (R3) | Centralize sidebar in `admin.partials.sidebar`, include in all 15 views, update dashboard widgets & dynamic data | M1, M2 | PLANNED |
| M4 | Final E2E Pass & Adversarial Hardening | 100% pass on E2E test suite (Tiers 1-4), Tier 5 adversarial stress testing, Forensic Audit verification | E2E, M3 | PLANNED |

## Interface Contracts

### Product ↔ ProductBatch Model Contract
- `Product::batches()`: `hasMany(ProductBatch::class, 'product_id')`
- `Product::withCount('batches')` returns integer `batches_count`
- `ProductBatch::product()`: `belongsTo(Product::class, 'product_id')`

### Admin Controller ↔ Admin Medicines View Contract (`/admin/medicines`)
- Route: `GET /admin/medicines` (name: `admin.medicines`)
- Controller: `AdminDashboardController@medicines`
- Parameters accepted: `search` (string), `manufacturer_id` (int), `dosage_form` (string), `classification` (string), `status` (string)
- View Data Compacted:
  - `products`: LengthAwarePaginator of `Product` with `manufacturer.manufacturerProfile` and `batches`
  - `totalProducts`: integer
  - `activeProducts`: integer
  - `totalBatches`: integer
  - `manufacturers`: Collection of `User`
  - `dosageForms`: Collection of strings

### Admin Controller ↔ Traceability Tracker View Contract (`/admin/track`)
- Route: `GET /admin/track` (name: `admin.track`)
- Controller: `AdminDashboardController@track`
- Parameters accepted: `q` or `search` or `query` (string)
- Resolution Logic:
  1. Serial Number in `VerificationLog` -> resolve `batch`
  2. Batch Number in `ProductBatch` -> resolve `batch`
  3. GTIN in `ProductBatch` -> resolve `batch`
  4. Shipment Tracking Number in `Shipment` -> resolve `batch`
  5. Substring / fuzzy match fallback
- View Data Compacted:
  - `searchTerm`: string
  - `searchedIdentifierType`: string ('Batch Number', 'GTIN', 'Serial Code', etc.)
  - `batch`: `ProductBatch` or null
  - `timeline`: Collection of chronological events with `stage`, `timestamp`, `title`, `description`, `badge`, `icon`, `meta`
  - `shipments`: Collection of `Shipment`
  - `verifications`: Collection of `VerificationLog`
  - `complaints`: Collection of `Complaint`
  - `recentBatches`: Collection of recent `ProductBatch` for quick search pills

### Centralized Sidebar Contract (`admin.partials.sidebar`)
- File: `resources/views/admin/partials/sidebar.blade.php`
- Must contain direct links to all 16 items:
  - Dashboard (`admin.dashboard`)
  - Organizations Registry (`admin.organizations`)
  - Manufacturers Directory (`admin.manufacturers`)
  - Distributors Directory (`admin.distributors`)
  - Pharmacies Directory (`admin.pharmacies`)
  - User Accounts (`admin.users`)
  - Medicines Catalog [R1] (`admin.medicines`)
  - Batches & Recalls (`admin.batches`)
  - Traceability Tracker [R2] (`admin.track`)
  - Shipments Tracking (`admin.shipments`)
  - Counterfeit & Scans (`admin.verifications`)
  - Investigations (`admin.investigations`)
  - Complaints (`admin.complaints`)
  - Audit Trail (`admin.audit-logs`)
  - System Diagnostics (`admin.system-health`)
  - Settings & Rules (`admin.settings`)

## Code Layout
- Routes: `routes/web.php`
- Controllers: `app/Http/Controllers/Admin/AdminDashboardController.php`
- Models: `app/Models/Product.php`, `app/Models/ProductBatch.php`, `app/Models/User.php`
- Blade Views:
  - `resources/views/admin/medicines.blade.php` (new)
  - `resources/views/admin/track.blade.php` (new)
  - `resources/views/admin/partials/sidebar.blade.php` (new)
  - `resources/views/admin/dashboard.blade.php` (updated)
  - All existing admin views (updated to include sidebar partial)
- Tests: `tests/Feature/AdminPanelE2ETest.php` (new)
