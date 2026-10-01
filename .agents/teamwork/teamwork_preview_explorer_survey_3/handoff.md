# Handoff Report: Database Schema, Eloquent Models & Data Relationships

**Agent**: Explorer 3 (Codebase Explorer: Database Schema, Eloquent Models & Data Relationships)  
**Date**: 2026-09-29T05:25:00Z  
**Target File**: `c:\xampp\htdocs\laravel_project\.agents\teamwork\teamwork_preview_explorer_survey_3\handoff.md`  
**Status**: Complete  

---

## 1. Observation

Direct examination of `database/migrations/`, `app/Models/`, `database/seeders/`, `config/database.php`, `phpunit.xml`, and `routes/web.php` reveals the following verified facts:

### 1.1 Database Driver & Environment Configuration
- **Runtime Connection**: SQLite (`database/database.sqlite`, size 110,592 bytes).
  - Default configured in `config/database.php`: `'default' => env('DB_CONNECTION', 'sqlite')`.
  - `.env.example` specifies `DB_CONNECTION=sqlite`.
- **Test Runner Setup**:
  - PHPUnit 11.5.50 (`phpunit/phpunit` in `composer.json`).
  - `phpunit.xml` configures an in-memory SQLite database (`<env name="DB_CONNECTION" value="sqlite"/>`, `<env name="DB_DATABASE" value=":memory:"/>`).
  - Test suites: `tests/Feature` (e.g. `tests/Feature/AuthAndDashboardTest.php`) and `tests/Unit`.
  - Command: `php artisan test` or `vendor/bin/phpunit`.

### 1.2 Entity Model & Migration Map

| Entity / Concept | Migration File | Table Name | Eloquent Model | Primary Key & Foreign Keys |
| :--- | :--- | :--- | :--- | :--- |
| **User & Roles** | `0001_01_01_000000_create_users_table.php` | `users` | `App\Models\User` | PK: `id`<br>Roles: `admin`, `manufacturer`, `distributor_pharmacy`<br>Statuses: `pending`, `approved`, `rejected`, `suspended` |
| **Manufacturer Profile** | `2026_08_21_000001_create_manufacturer_profiles_table.php`<br>`2026_09_08_113441_add_detailed_fields...` | `manufacturer_profiles` | `App\Models\ManufacturerProfile` | PK: `id`<br>FK: `user_id` -> `users.id` (cascade) |
| **Distributor Profile** | `2026_08_21_000002_create_distributor_profiles_table.php` | `distributor_profiles` | `App\Models\DistributorProfile` | PK: `id`<br>FK: `user_id` -> `users.id` (cascade)<br>`organization_type`: `'distributor'` vs `'pharmacy'` |
| **Organization Verification** | `2026_09_10_160000_create_organization_verifications_table.php` | `organization_verifications` | `App\Models\OrganizationVerification` | PK: `id`<br>FK: `organization_id` -> `users.id`<br>FK: `reviewed_by` -> `users.id` |
| **Medicine / Product Master** | `2026_09_08_114148_create_products_table.php` | `products` | `App\Models\Product` | PK: `id`<br>FK: `user_id` -> `users.id` (manufacturer) |
| **Product Batches** | `2026_09_10_150000_create_admin_system_tables.php` | `product_batches` | `App\Models\ProductBatch` | PK: `id`<br>FK: `product_id` -> `products.id` (cascade)<br>FK: `user_id` -> `users.id` (manufacturer) |
| **Shipments / Transfers** | `2026_09_10_150000_create_admin_system_tables.php` | `shipments` | `App\Models\Shipment` | PK: `id`<br>FK: `sender_id` -> `users.id`<br>FK: `receiver_id` -> `users.id` (nullable)<br>FK: `batch_id` -> `product_batches.id` (nullable) |
| **Verification / Scans** | `2026_09_10_150000_create_admin_system_tables.php` | `verification_logs` | `App\Models\VerificationLog` | PK: `id`<br>FK: `batch_id` -> `product_batches.id` (nullable)<br>FK: `resolved_by` -> `users.id` (nullable) |
| **Complaints / Adverse Events** | `2026_09_10_150000_create_admin_system_tables.php` | `complaints` | `App\Models\Complaint` | PK: `id`<br>FK: `user_id` -> `users.id` (reporter)<br>FK: `product_id` -> `products.id` (nullable) |
| **Incident Investigations** | `2026_09_19_110000_create_admin_extended_tables.php` | `investigations` | `App\Models\Investigation` | PK: `id`<br>FK: `target_batch_id` -> `product_batches.id`<br>FK: `target_user_id` -> `users.id`<br>FK: `created_by` -> `users.id` |
| **Regulatory Safety Alerts** | `2026_09_19_110000_create_admin_extended_tables.php` | `regulatory_alerts` | `App\Models\RegulatoryAlert` | PK: `id`<br>FK: `created_by` -> `users.id` |
| **Audit Logs** | `2026_09_10_150000_create_admin_system_tables.php` | `audit_logs` | `App\Models\AuditLog` | PK: `id`<br>FK: `user_id` -> `users.id`<br>`entity_type`, `entity_id` (polymorphic convention) |
| **Platform Settings & Rules** | `2026_09_19_110000_create_admin_extended_tables.php` | `platform_settings` | `App\Models\PlatformSetting` | PK: `id`<br>Unique: `key` |
| **Raw Materials** | `2026_09_08_114822_create_raw_materials_table.php` | `raw_materials` | `App\Models\RawMaterial` | PK: `id`<br>FK: `user_id` -> `users.id` (manufacturer) |

### 1.3 Verified Schema Details

#### A. `products` Table (`database/migrations/2026_09_08_114148_create_products_table.php`)
- `id` (bigint unsigned PK)
- `user_id` (foreignId -> `users.id`)
- `product_name` (varchar 255)
- `generic_name` (varchar 255)
- `brand_name` (varchar 255, nullable)
- `category` (varchar 100, e.g. Cardiovascular, Antibiotics, Endocrinology, Central Nervous System)
- `dosage_form` (varchar 100, e.g. Tablet, Capsule, Injection, Syrup, Ointment)
- `strength` (varchar 100, e.g. 50mg, 500mg, 100 IU/ml, 10mg)
- `composition` (text, nullable - active ingredients)
- `unit_of_measurement` (varchar 50, e.g. Box, Bottle, Vial, Cartridge, Strip)
- `classification` (enum: `'Prescription (Rx)'`, `'Over The Counter (OTC)'`, `'Controlled Substance'`)
- `storage_conditions` (varchar 255, nullable)
- `shelf_life` (varchar 100, nullable)
- `manufacturer_name` (varchar 255, nullable)
- `regulatory_approval_number` (varchar 255, nullable, e.g. FDA-NDA-028491, FDA-ANDA-078192)
- `registration_number` (varchar 255, nullable, NDC registration)
- `description` (text, nullable)
- `packaging_type` (varchar 100, nullable)
- `product_image` (varchar 255, nullable)
- `status` (enum: `'active'`, `'inactive'`, `'discontinued'`, `'under_review'`)
- `created_at`, `updated_at` (timestamps)

#### B. `product_batches` Table (`database/migrations/2026_09_10_150000_create_admin_system_tables.php`)
- `id` (bigint unsigned PK)
- `product_id` (foreignId -> `products.id`, nullable, cascade)
- `user_id` (foreignId -> `users.id`, cascade)
- `batch_number` (varchar 255, unique, e.g. `BT-2026-CV50-01`)
- `gtin` (varchar 255, nullable, 14-digit Global Trade Item Number, e.g. `00388410501091`)
- `manufacturing_date` (date)
- `expiry_date` (date)
- `quantity` (integer)
- `unit_of_measurement` (varchar 255, default `'units'`)
- `status` (varchar 255, default `'active'`; values: `'active'`, `'recalled'`, `'expired'`, `'quarantined'`)
- `recall_reason` (text, nullable)
- `recalled_at` (timestamp, nullable)
- `qr_code_secret` (varchar 255, nullable, cryptographic packaging signature, e.g. `SMT-SEC-998822-A1`)
- `created_at`, `updated_at` (timestamps)

#### C. `shipments` Table (`database/migrations/2026_09_10_150000_create_admin_system_tables.php`)
- `id` (bigint unsigned PK)
- `tracking_number` (varchar 255, unique, e.g. `SMT-TRK-8891024-US`)
- `sender_id` (foreignId -> `users.id`, cascade)
- `receiver_id` (foreignId -> `users.id`, nullable, set null)
- `receiver_name` (varchar 255)
- `batch_id` (foreignId -> `product_batches.id`, nullable, set null)
- `product_name` (varchar 255)
- `quantity` (integer)
- `origin_address` (varchar 255)
- `destination_address` (varchar 255)
- `status` (varchar 255, default `'in_transit'`; values: `'in_transit'`, `'delivered'`, `'held_customs'`, `'delayed'`, `'cancelled'`)
- `dispatched_at` (timestamp, nullable)
- `estimated_delivery` (timestamp, nullable)
- `delivered_at` (timestamp, nullable)
- `temperature_alert` (boolean, default false - flags cold-chain excursions)
- `created_at`, `updated_at` (timestamps)

#### D. `verification_logs` Table (`database/migrations/2026_09_10_150000_create_admin_system_tables.php`)
- `id` (bigint unsigned PK)
- `batch_id` (foreignId -> `product_batches.id`, nullable, set null)
- `serial_number` (varchar 255, e.g. `SMT-QR-9901-FAKE-01`)
- `product_name` (varchar 255, nullable)
- `scanned_by_type` (varchar 255, default `'consumer'`; values: `'consumer'`, `'pharmacy'`, `'distributor'`, `'inspector'`)
- `location_city` (varchar 255, nullable)
- `location_country` (varchar 255, default `'United States'`)
- `ip_address` (varchar 255, nullable)
- `result` (varchar 255, default `'genuine'`; values: `'genuine'`, `'suspicious'`, `'counterfeit'`, `'expired'`, `'recalled'`)
- `risk_score` (integer, default 0, range 0-100)
- `alert_message` (varchar 255, nullable)
- `resolved` (boolean, default false)
- `resolved_by` (foreignId -> `users.id`, nullable, set null)
- `created_at`, `updated_at` (timestamps)

### 1.4 Seeded Sample Data Inventory (`database/seeders/AdminDashboardSeeder.php`)
- **Admin**: `admin@smartmedtrack.com` (`Dr. Victoria Vance (Authority Admin)`)
- **Manufacturers (3)**:
  - `Nova BioPharma Labs` (Approved, license `MFG-USA-2024-8841`)
  - `Apex Therapeutics Global` (Approved, license `MFG-MA-2025-4109`)
  - `Zenith Biosolutions` (Pending, license `MFG-CA-2026-9932`)
- **Distributors (3)**:
  - `MediLogix Supply Network` (Approved, Chicago, license `DIST-IL-2024-0091`)
  - `QuickPharma Express Delivery` (Approved, Houston, license `DIST-TX-2025-1184`)
  - `National MedSupply Co.` (Pending, Miami, license `DIST-FL-2026-3391`)
- **Pharmacies (3)**:
  - `CarePlus Community Pharmacy` (Approved, Newark, license `PHARM-NJ-2024-5501`)
  - `MetroHealth Clinical Pharmacy` (Approved, Seattle, license `PHARM-WA-2025-8812`)
  - `Discount Meds Express` (Suspended, Las Vegas, license `PHARM-NV-2024-7719`)
- **Medicines / Products (4)**:
  1. `CardioVexin 50mg (Atorvastatin)` (Nova BioPharma, Category: Cardiovascular, Form: Tablet, 50mg, FDA-NDA-028491)
  2. `Amoxicillin Trihydrate 500mg` (Nova BioPharma, Category: Antibiotics, Form: Capsule, 500mg, FDA-ANDA-078192)
  3. `InsuloFast Rapid Insulin 100 IU/ml` (Apex Therapeutics, Category: Endocrinology, Form: Injection, 100 IU/ml, FDA-BLA-761002)
  4. `NeuroCalm 10mg (Diazepam)` (Apex Therapeutics, Category: Central Nervous System, Form: Tablet, 10mg, FDA-NDA-019984)
- **Batches (4)**:
  1. `BT-2026-CV50-01` (CardioVexin, GTIN: `00388410501091`, Qty: 50,000, Status: active, QR Secret: `SMT-SEC-998822-A1`)
  2. `BT-2026-AMX-04` (Amoxicillin, GTIN: `00388415002088`, Qty: 25,000, Status: active, QR Secret: `SMT-SEC-776611-B2`)
  3. `BT-2026-INS-99` (InsuloFast, GTIN: `00341091000512`, Qty: 15,000, Status: recalled, Reason: 'Suspected cold-chain excursion during regional freight transfer exceeding 12°C limit', QR Secret: `SMT-SEC-112233-C3`)
  4. `BT-2023-NC10-EXP` (NeuroCalm, GTIN: `00341090103099`, Qty: 10,000, Status: expired, QR Secret: `SMT-SEC-445566-D4`)
- **Shipments (4)**:
  1. `SMT-TRK-8891024-US` (Nova BioPharma -> MediLogix, Batch `BT-2026-CV50-01`, Qty: 12,000, Status: in_transit)
  2. `SMT-TRK-7740192-TX` (Apex Therapeutics -> QuickPharma, Batch `BT-2026-AMX-04`, Qty: 8,500, Status: in_transit)
  3. `SMT-TRK-6610283-NJ` (MediLogix [Distributor] -> CarePlus Pharmacy, Batch `BT-2026-CV50-01`, Qty: 1,500, Status: delivered)
  4. `SMT-TRK-9920194-HELD` (Apex Therapeutics -> MetroHealth Pharmacy, Batch `BT-2026-INS-99`, Qty: 3,000, Status: held_customs, Temperature Alert: true)
- **Verification Logs (3)**:
  1. `SMT-QR-9901-FAKE-01` (Batch `BT-2026-CV50-01`, Result: counterfeit, Risk Score: 95, Miami, Alert: Duplicate QR key)
  2. `SMT-QR-7712-SUSP-02` (Batch `BT-2026-AMX-04`, Result: suspicious, Risk Score: 78, Atlanta, Alert: Wholesaler manifest mismatch)
  3. `SMT-QR-1104-RECL-03` (Batch `BT-2026-INS-99`, Result: recalled, Risk Score: 88, Chicago, Alert: Belongs to active recall)
- **Complaints (2)**:
  1. `CMP-2026-8801` (CarePlus Pharmacy on InsuloFast `BT-2026-INS-99`, Broken seal & cloudiness, Critical, Pending)
  2. `CMP-2026-7749` (QuickPharma on Amoxicillin `BT-2026-AMX-04`, Low barcode contrast, Medium, Investigating)
- **Audit Logs (3)**:
  1. `ORGANIZATION_APPROVED` (Nova BioPharma)
  2. `BATCH_RECALL_ISSUED` (InsuloFast `BT-2026-INS-99`)
  3. `COUNTERFEIT_ALERT_FLAGGED` (`SMT-QR-9901-FAKE-01`)

---

## 2. Logic Chain

### 2.1 Traceability Dataflow & Multi-Hop Chain of Custody
The database structure supports end-to-end pharmaceutical lifecycle tracking across five distinct milestones:

```
[Phase 1: Raw Materials]
      │
      ▼
[Phase 2: Product & Batch Formulation] (products, product_batches)
      │
      ├─────────────────────────────────────────────┐
      ▼ (Hop 1 Shipment)                            ▼ (Direct or Wholesale)
[Phase 3: Primary Freight] (shipments)         [Phase 4: Secondary Freight] (shipments)
Sender: Manufacturer (user_id)                Sender: Distributor (user_id)
Receiver: Distributor (user_id)                Receiver: Pharmacy (user_id)
Status: in_transit / delivered                 Status: in_transit / delivered
Temp Alert: true/false                         Temp Alert: true/false
      │                                             │
      └──────────────────────┬──────────────────────┘
                             ▼
             [Phase 5: Point-of-Care & Consumer Scan]
                     (verification_logs)
              Scanned by: Pharmacy / Consumer / Inspector
              Attributes: serial_number, result, risk_score, alert_message
                             │
                             ├─────────────────────────────────────────────┐
                             ▼ (Quality Failure / Excursion)               ▼ (Authentic)
                     [Complaints & Recalls]                         [Audit Logged]
                 complaints, investigations,                         audit_logs
                 product_batches (status=recalled)
```

1. **Step 1 (Batch Release)**: A batch is created in `product_batches` referencing `product_id` and `user_id` (Manufacturer). The manufacturer generates serialized barcodes with `batch_number`, `gtin`, `expiry_date`, and `qr_code_secret`.
2. **Step 2 (Primary Logistics Transfer)**: The manufacturer creates a shipment in `shipments` referencing `batch_id`, `sender_id` (Manufacturer), `receiver_id` (Distributor), recording departure address and destination hub.
3. **Step 3 (Secondary Logistics Transfer)**: The distributor transfers packages to local retail or hospital pharmacies, creating an additional shipment in `shipments` with the same `batch_id`, where `sender_id` is the Distributor and `receiver_id` is the Pharmacy.
4. **Step 4 (Dispense & Verification)**: When scanned by a pharmacy at intake or by a consumer at dispensing, a record is added to `verification_logs` with `serial_number`, `batch_id`, `scanned_by_type`, `location_city`, `result`, and `risk_score`.
5. **Step 5 (Adverse Event / Recall / Incident)**: Any anomaly triggers a `complaints` record or `investigations` case. The Admin can issue an emergency regulatory recall on `product_batches.status` (`'recalled'`), which logs an entry in `audit_logs` and sends safety broadcasts via `regulatory_alerts`.

### 2.2 Unified Tracker Multi-Identifier Resolution Logic (`/admin/track`)
When an administrator enters an identifier into `/admin/track` (`$q`), the lookup follows a cascade across tables:
1. **Serial Number Match**: Query `VerificationLog::where('serial_number', $q)->first()`. If found, retrieve `$log->batch`.
2. **Batch Number Match**: Query `ProductBatch::where('batch_number', $q)->first()`.
3. **GTIN Match**: Query `ProductBatch::where('gtin', $q)->first()`.
4. **Shipment Tracking Match**: Query `Shipment::where('tracking_number', $q)->first()`. If found, retrieve `$shipment->batch`.
5. **Fuzzy Search Fallback**: Substring match `ProductBatch::where('batch_number', 'like', "%{$q}%")->orWhere('gtin', 'like', "%{$q}%")->first()`.

Once the target `ProductBatch` is resolved, the application fetches the entire lifecycle timeline:
- **Product Details & Formula**: `$batch->product` with manufacturer company profile.
- **Shipments Chain**: `Shipment::where('batch_id', $batch->id)->with(['sender.manufacturerProfile', 'sender.distributorProfile', 'receiver.distributorProfile'])->orderBy('dispatched_at', 'asc')->get()`.
- **Authentication Logs**: `VerificationLog::where('batch_id', $batch->id)->orderBy('created_at', 'asc')->get()`.
- **Complaints & Adverse Events**: `Complaint::where('batch_number', $batch->batch_number)->orWhere('product_id', $batch->product_id)->get()`.
- **Investigations**: `Investigation::where('target_batch_id', $batch->id)->get()`.
- **Audit Logs**: `AuditLog::where('entity_type', 'ProductBatch')->where('entity_id', $batch->id)->get()`.

---

## 3. Caveats

1. **Missing `batches()` Relationship in `Product` Model**:
   - `app/Models/Product.php` currently defines only `public function manufacturer()`.
   - It **does not** define `batches()`.
   - Attempting `$product->batches` or `Product::with('batches')` or `withCount('batches')` will throw a `BadMethodCallException: Call to undefined relationship [batches] on model [App\Models\Product]`.
   - **Fix Required**: Add to `app/Models/Product.php`:
     ```php
     public function batches()
     {
         return $this->hasMany(ProductBatch::class, 'product_id');
     }
     ```
2. **Missing `batches()` and `shipments()` on `User` Model**:
   - `app/Models/User.php` defines `products()`, `manufacturerProfile()`, and `distributorProfile()`, but lacks `batches()` (`hasMany(ProductBatch::class)`), `sentShipments()` (`hasMany(Shipment::class, 'sender_id')`), and `receivedShipments()` (`hasMany(Shipment::class, 'receiver_id')`).
3. **Missing Routes & Methods for R1 and R2**:
   - In `routes/web.php`, there are currently **no** routes for `/admin/medicines` and `/admin/track`.
   - In `AdminDashboardController.php`, there are **no** `medicines()` and `track()` action methods.
4. **Denormalization in `products` and `shipments`**:
   - `products.manufacturer_name` and `shipments.product_name`, `shipments.receiver_name` are denormalized string columns alongside foreign keys (`products.user_id`, `shipments.sender_id`, `shipments.receiver_id`, `shipments.batch_id`).
   - Query code should prefer relationship access (`$product->manufacturer->organization_name`, `$shipment->batch->product->product_name`) with graceful fallbacks to the denormalized string columns.
5. **No Direct Foreign Key to Organization in `verification_logs`**:
   - `verification_logs` stores `scanned_by_type` (`'consumer'`, `'pharmacy'`, `'distributor'`, `'inspector'`) and `location_city`, `ip_address`, but does not store an explicit foreign key to `users` for the scanner.

---

## 4. Conclusion: Exact Data Models, Relationships, and Queries

To satisfy **R1** (Medicines Catalog), **R2** (Unified Traceability Tracker), and **R3** (Admin Panel 16 Dynamic Features), the following implementations are required:

### 4.1 Model Relationship Enhancements
In `app/Models/Product.php`, add:
```php
public function batches()
{
    return $this->hasMany(ProductBatch::class, 'product_id');
}
```

In `app/Models/User.php`, add:
```php
public function batches()
{
    return $this->hasMany(ProductBatch::class, 'user_id');
}

public function sentShipments()
{
    return $this->hasMany(Shipment::class, 'sender_id');
}

public function receivedShipments()
{
    return $this->hasMany(Shipment::class, 'receiver_id');
}
```

### 4.2 Exact Controller Implementation for `/admin/medicines` (R1)
Route: `GET /admin/medicines` -> `AdminDashboardController@medicines` (name: `admin.medicines`)

```php
public function medicines(Request $request)
{
    $query = Product::with([
        'manufacturer.manufacturerProfile',
        'batches' => function ($q) {
            $q->orderBy('created_at', 'desc');
        }
    ])
    ->withCount('batches')
    ->withSum('batches as total_produced_units', 'quantity');

    if ($request->filled('search')) {
        $s = trim($request->search);
        $query->where(function ($q) use ($s) {
            $q->where('product_name', 'like', "%{$s}%")
              ->orWhere('generic_name', 'like', "%{$s}%")
              ->orWhere('brand_name', 'like', "%{$s}%")
              ->orWhere('regulatory_approval_number', 'like', "%{$s}%")
              ->orWhere('registration_number', 'like', "%{$s}%")
              ->orWhereHas('manufacturer.manufacturerProfile', function ($mq) use ($s) {
                  $mq->where('company_name', 'like', "%{$s}%");
              });
        });
    }

    if ($request->filled('category')) {
        $query->where('category', $request->category);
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

    if ($request->filled('manufacturer_id')) {
        $query->where('user_id', $request->manufacturer_id);
    }

    $medicines = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

    // Summary Metric Cards
    $totalMedicines = Product::count();
    $activeMedicines = Product::where('status', 'active')->count();
    $totalBatches = ProductBatch::count();
    $recalledBatches = ProductBatch::where('status', 'recalled')->count();

    // Filter Options
    $categories = Product::distinct()->pluck('category')->filter()->values();
    $dosageForms = Product::distinct()->pluck('dosage_form')->filter()->values();
    $manufacturers = User::where(function ($q) {
        $q->where('role', 'manufacturer')->orWhereHas('manufacturerProfile');
    })->with('manufacturerProfile')->orderBy('name')->get();

    return view('admin.medicines', compact(
        'medicines',
        'totalMedicines',
        'activeMedicines',
        'totalBatches',
        'recalledBatches',
        'categories',
        'dosageForms',
        'manufacturers'
    ));
}
```

### 4.3 Exact Controller Implementation for `/admin/track` (R2)
Route: `GET /admin/track` -> `AdminDashboardController@track` (name: `admin.track`)

```php
public function track(Request $request)
{
    $searchTerm = trim($request->input('q') ?? $request->input('search') ?? '');

    $batch = null;
    $matchedVerification = null;
    $matchedShipment = null;
    $searchedIdentifierType = null;

    if (!empty($searchTerm)) {
        // 1. Check Serial Number in VerificationLog
        $matchedVerification = VerificationLog::with(['batch.product', 'batch.manufacturer.manufacturerProfile'])
            ->where('serial_number', $searchTerm)
            ->first();

        if ($matchedVerification && $matchedVerification->batch) {
            $batch = $matchedVerification->batch;
            $searchedIdentifierType = 'Serial Code';
        }

        // 2. Check Batch Number
        if (!$batch) {
            $batch = ProductBatch::with(['product.manufacturer.manufacturerProfile', 'manufacturer.manufacturerProfile'])
                ->where('batch_number', $searchTerm)
                ->first();
            if ($batch) {
                $searchedIdentifierType = 'Batch Number';
            }
        }

        // 3. Check GTIN
        if (!$batch) {
            $batch = ProductBatch::with(['product.manufacturer.manufacturerProfile', 'manufacturer.manufacturerProfile'])
                ->where('gtin', $searchTerm)
                ->first();
            if ($batch) {
                $searchedIdentifierType = 'GTIN';
            }
        }

        // 4. Check Shipment Tracking Number
        if (!$batch) {
            $matchedShipment = Shipment::with('batch.product')->where('tracking_number', $searchTerm)->first();
            if ($matchedShipment && $matchedShipment->batch) {
                $batch = $matchedShipment->batch;
                $searchedIdentifierType = 'Tracking Number';
            }
        }

        // 5. Loose match fallback
        if (!$batch) {
            $batch = ProductBatch::with(['product.manufacturer.manufacturerProfile', 'manufacturer.manufacturerProfile'])
                ->where('batch_number', 'like', "%{$searchTerm}%")
                ->orWhere('gtin', 'like', "%{$searchTerm}%")
                ->first();
            if ($batch) {
                $searchedIdentifierType = 'Batch (Fuzzy Match)';
            }
        }
    }

    $shipments = collect();
    $verifications = collect();
    $complaints = collect();
    $investigations = collect();
    $auditLogs = collect();
    $timeline = collect();

    if ($batch) {
        $shipments = Shipment::with([
            'sender.manufacturerProfile',
            'sender.distributorProfile',
            'receiver.distributorProfile',
            'receiver.manufacturerProfile'
        ])
        ->where('batch_id', $batch->id)
        ->orderBy('dispatched_at', 'asc')
        ->get();

        $verifications = VerificationLog::with('resolver')
            ->where('batch_id', $batch->id)
            ->orderBy('created_at', 'asc')
            ->get();

        $complaints = Complaint::where('batch_number', $batch->batch_number)
            ->orWhere('product_id', $batch->product_id)
            ->orderBy('created_at', 'asc')
            ->get();

        $investigations = Investigation::where('target_batch_id', $batch->id)
            ->orderBy('created_at', 'asc')
            ->get();

        $auditLogs = AuditLog::where('entity_type', 'ProductBatch')
            ->where('entity_id', $batch->id)
            ->orderBy('created_at', 'asc')
            ->get();

        // Build Chronological Timeline Events
        // Stage 1: Manufacturing Release
        $timeline->push([
            'stage' => 'MANUFACTURER',
            'timestamp' => $batch->manufacturing_date ?? $batch->created_at,
            'title' => 'Batch Formulated & Quality Released',
            'description' => "Lot {$batch->batch_number} released by " . ($batch->manufacturer->organization_name ?? 'Manufacturer') . ". Quantity: " . number_format($batch->quantity) . " {$batch->unit_of_measurement}.",
            'badge' => 'bg-primary',
            'icon' => 'bi-boxes',
            'meta' => [
                'GTIN' => $batch->gtin ?? 'N/A',
                'Expiry' => $batch->expiry_date ? $batch->expiry_date->format('M d, Y') : 'N/A',
                'Status' => strtoupper($batch->status),
            ]
        ]);

        // Stage 2..N: Logistics Transfers & Hops
        foreach ($shipments as $s) {
            $isPharmacy = $s->receiver && $s->receiver->isPharmacy();
            $stageName = $isPharmacy ? 'PHARMACY RECEIPT' : 'DISTRIBUTOR LOGISTICS';
            $badgeColor = $isPharmacy ? 'bg-success' : 'bg-info';

            // Dispatch Event
            $timeline->push([
                'stage' => $stageName,
                'timestamp' => $s->dispatched_at ?? $s->created_at,
                'title' => "Dispatched via Custody Transfer (Track #{$s->tracking_number})",
                'description' => "From {$s->origin_address} ({$s->sender->organization_name}) to {$s->destination_address} ({$s->receiver_name}).",
                'badge' => $badgeColor,
                'icon' => 'bi-truck',
                'meta' => [
                    'Quantity' => number_format($s->quantity) . ' units',
                    'Cold Chain' => $s->temperature_alert ? 'EXCURSION ALERT' : 'Normal (2-8°C / Controlled)',
                    'Status' => ucfirst(str_replace('_', ' ', $s->status)),
                ]
            ]);

            // Delivery Event (if delivered)
            if ($s->status === 'delivered' || $s->delivered_at) {
                $timeline->push([
                    'stage' => $stageName,
                    'timestamp' => $s->delivered_at ?? $s->updated_at,
                    'title' => "Custody Receipt Confirmed at Facility",
                    'description' => "Delivered and verified into inventory at {$s->destination_address} by {$s->receiver_name}.",
                    'badge' => 'bg-success',
                    'icon' => 'bi-check2-circle',
                    'meta' => [
                        'Facility' => $s->receiver_name,
                        'Tracking Ref' => $s->tracking_number,
                    ]
                ]);
            }
        }

        // Stage N+1..M: Verification Scans
        foreach ($verifications as $v) {
            $badge = match ($v->result) {
                'genuine' => 'bg-teal',
                'counterfeit' => 'bg-danger',
                'suspicious' => 'bg-warning',
                'recalled' => 'bg-danger',
                default => 'bg-secondary'
            };

            $timeline->push([
                'stage' => 'CONSUMER / POINT-OF-CARE',
                'timestamp' => $v->created_at,
                'title' => "Verification Scan (" . ucfirst($v->scanned_by_type) . ")",
                'description' => "Serial {$v->serial_number} authenticated. Result: " . strtoupper($v->result) . " (Risk Score: {$v->risk_score}/100) at {$v->location_city}, {$v->location_country}.",
                'badge' => $badge,
                'icon' => $v->result === 'genuine' ? 'bi-shield-check' : 'bi-shield-x',
                'meta' => [
                    'Scanner' => ucfirst($v->scanned_by_type),
                    'Location' => "{$v->location_city}, {$v->location_country}",
                    'Alert' => $v->alert_message ?? 'Authenticity ledger confirmed',
                ]
            ]);
        }

        // Stage: Complaints & Recalls (if any)
        foreach ($complaints as $c) {
            $timeline->push([
                'stage' => 'SAFETY SURVEILLANCE',
                'timestamp' => $c->created_at,
                'title' => "Adverse Event / Complaint Filed ({$c->complaint_ticket})",
                'description' => "Reported by {$c->reporter_name} ({$c->reporter_type}): {$c->title} - {$c->description}",
                'badge' => $c->severity === 'critical' ? 'bg-danger' : 'bg-warning',
                'icon' => 'bi-exclamation-octagon',
                'meta' => [
                    'Severity' => strtoupper($c->severity),
                    'Status' => ucfirst($c->status),
                ]
            ]);
        }

        if ($batch->status === 'recalled') {
            $timeline->push([
                'stage' => 'REGULATORY ENFORCEMENT',
                'timestamp' => $batch->recalled_at ?? $batch->updated_at,
                'title' => "MANDATORY REGULATORY RECALL ORDERED",
                'description' => "Reason: " . ($batch->recall_reason ?? 'Regulatory order issued by SmartMedTrack Authority.'),
                'badge' => 'bg-danger',
                'icon' => 'bi-shield-slash-fill',
                'meta' => [
                    'Enforcement' => 'Recall Active Across All Hubs',
                    'Recalled At' => $batch->recalled_at ? $batch->recalled_at->format('M d, Y H:i') : 'Immediate',
                ]
            ]);
        }

        // Sort entire timeline chronologically
        $timeline = $timeline->sortBy('timestamp')->values();
    }

    $recentBatches = ProductBatch::with('product')->orderBy('created_at', 'desc')->limit(6)->get();

    return view('admin.track', compact(
        'searchTerm',
        'searchedIdentifierType',
        'batch',
        'matchedVerification',
        'matchedShipment',
        'shipments',
        'verifications',
        'complaints',
        'investigations',
        'auditLogs',
        'timeline',
        'recentBatches'
    ));
}
```

---

## 5. Verification Method

To independently verify the schema, model relationships, and queries:

1. **Verify Eloquent Relationships via PHPUnit Feature Test**:
   Run the project test suite using the standard test command:
   ```bash
   php artisan test
   ```
   or
   ```bash
   vendor/bin/phpunit
   ```
   Add a Feature test verifying that:
   - `Product::find(1)->batches` returns a collection of `ProductBatch`.
   - `ProductBatch::find(1)->product` returns an instance of `Product`.
   - `ProductBatch::find(1)->shipments` returns related shipments.
   - `ProductBatch::find(1)->verificationLogs` returns related scan logs.
   - `User::find(1)->products` returns related products.
2. **Inspect Files Directly**:
   - `app/Models/Product.php` to verify the addition of `batches()`.
   - `app/Models/ProductBatch.php` lines 33-52 to confirm reverse relationships.
   - `database/migrations/2026_09_10_150000_create_admin_system_tables.php` to confirm foreign keys and column types.
   - `database/seeders/AdminDashboardSeeder.php` to verify realistic sample data.
3. **Invalidation Conditions**:
   - If `Product::with('batches')` fails with `RelationNotFoundException` or `BadMethodCallException`, `batches()` has not been added to `Product.php`.
   - If `/admin/track` returns a 404, the route was not registered in `routes/web.php`.
   - If `/admin/medicines` returns a 404, the route was not registered in `routes/web.php`.
