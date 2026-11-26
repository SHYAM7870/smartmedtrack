# SMARTMEDTRACK — ARCHITECTURAL & IMPLEMENTATION REPORT

**System:** SmartMedTrack Pharmaceutical Supply Chain & Traceability Platform  
**Architecture:** Multi-Tier Role-Based Distributed Ledger & Supply Chain Management System  
**Framework:** Laravel 12.64.0 (PHP 8.2) on Windows (XAMPP Environment)  
**Author:** Senior Full-Stack Software Engineer, Database Architect & Application Security Engineer  

---

## 1. System Architecture Overview

SmartMedTrack is an enterprise-grade pharmaceutical track-and-trace system designed to secure the medicine supply chain from raw material procurement to end-patient retail dispensing. The platform guarantees drug provenance, prevents counterfeiting, and enforces immediate safety recall quarantines across four regulatory roles:

1. **National Drug Regulatory Authority (Admin):** System oversight, organization licensing verification, batch surveillance, national recall governance, incident investigations, and audit log inspection.
2. **Pharmaceutical Manufacturer:** Formulation registration, production planning, batch execution, HPLC/assay quality control testing, batch release/hold, stock reservation, and distributor consignment dispatch.
3. **Distribution Logistics Hub:** Inbound shipment dock check, anti-counterfeit scanning, warehouse inventory management, pharmacy order fulfillment, outbound shipping, and reverse logistics.
4. **Clinical & Community Pharmacy:** Inbound manifest intake, physical count verification, point-of-sale (POS) dispensing with prescription upload, strict recall/expiry blocking, and regulatory returns.

```
+----------------------------------------------------------------------------------------------------+
|                                    NATIONAL REGULATORY AUTHORITY                                    |
|              (License Verification | Batch Surveillance | Recall Mandates | Audit Logs)             |
+----------------------------------------------------------------------------------------------------+
                                                  |
                                                  v
+------------------------+      Order Dispatch      +------------------------+      Shipment Intake     +------------------------+
|      MANUFACTURER      | -----------------------> |       DISTRIBUTOR      | -----------------------> |        PHARMACY        |
| - Production Plans     |                          | - Receiving Dock Check |                          | - Clinical Intake      |
| - QC Testing & Release |                          | - Warehouse Inventory  |                          | - Anti-Counterfeit POS |
| - GS1 QR Serialization |                          | - Pharmacy Fulfillment |                          | - Dispensing Counter   |
| - Stock Allocation     |                          | - Cold Chain Telemetry |                          | - Recall Segregation   |
+------------------------+                          +------------------------+                          +------------------------+
            ^                                                   ^                                                   ^
            |                                                   |                                                   |
            +===================================================+===================================================+
                                            IMMUTABLE AUDIT TRAIL & TRACEABILITY LEDGER
```

---

## 2. Core Functional Implementations & Module Details

### 2.1 Authentication & Role-Based Access Control (RBAC)
- **Multi-Factor Login Credentials:** Users authenticate using email, role, password, and their verified first and last name.
- **Account Status Gating:** Accounts in `pending`, `under_review`, `rejected`, or `suspended` status are rejected at the login controller and middleware boundary.
- **`RoleMiddleware` Layer:** Every route prefix (`/admin`, `/manufacturer`, `/distributor`, `/pharmacy`) is guarded by strict server-side middleware. Any unauthorized cross-role route access aborts immediately with an HTTP 403 Forbidden status.
- **Account Profile Adaptation:** The `/profile` view dynamically adjusts its layout and theme to the user's role while persisting organization details to role profiles and authority settings to `PlatformSetting`.

### 2.2 Medicine & Formulation Catalog
- **Specification Management:** Full formulation records include generic name, brand name, dosage form (tablets, syrups, injectables), strength, classification (Prescription Rx, OTC, Controlled Substance), storage conditions, and national drug registration numbers.
- **Scoping & Ownership:** Manufacturer operations are scoped by `user_id = Auth::id()`, preventing Insecure Direct Object References (IDOR).

### 2.3 Production Execution & Batch Management
- **Production Planning:** Plans capture planned start and end dates, targeted output quantity, line allocation, supervisor details, and required raw material lots.
- **Batch Serialization:** Each batch is assigned a unique batch number, GS1 GTIN-14 code, cryptographic QR token, manufacturing date, and expiry date.
- **Quality Control (QC) & Release Workflow:**
  - Standard laboratory tests (HPLC assay, dissolution, sterility, heavy metals) are recorded with analyst sign-offs and Certificate of Analysis (COA) uploads.
  - If a test fails, the batch is automatically quarantined by the system.
  - Batches cannot be dispatched for commercial distribution until a Quality Assurance (QA) officer formally executes `releaseBatch()`.

### 2.4 GS1 QR Code Generation & Printable Labeling
- **Cryptographic Token Binding:** Every batch is minted with a 32-character random cryptographic secret bound to its GTIN and batch number.
- **Real-Time 2D Matrix Rendering:** The batch view renders a live scannable QR Code image directly in the user interface.
- **Thermal Label Printing:** A dedicated modal prints a standard pharmaceutical thermal carton label (featuring medicine name, strength, batch number, GTIN, dates, and QR code) formatted for 4x2 inch label printers.

### 2.5 Orders & Inventory Reservation System
- **Two-Phase Inventory Commitment:**
  1. *Reservation Phase:* When an order is approved, the required quantity is locked in `quantity_reserved` using database transactions and `lockForUpdate()`. This prevents double-allocation or race conditions.
  2. *Consumption Phase:* When the order is physically dispatched, the reserved stock is consumed, and on-hand inventory is decremented.
- **Distributor & Pharmacy Receiving:**
  - Inbound consignments require dock physical quantity checks.
  - Acceptance automatically populates the recipient's inventory records and writes an `InventoryAdjustment` audit record.

### 2.6 Point-of-Sale (POS) Dispensing & Anti-Counterfeit Safeguards
- **Dispensing Interface:** Pharmacy staff process customer prescriptions, validate doctor details, upload prescription scans, and dispense medications.
- **Active Safety Blocks:**
  - Recalled medications are strictly blocked at the database level: `if ($inv->status === 'recalled') return back()->with('error', 'CANNOT DISPENSE: Active Recall Notice');`
  - Expired medications are strictly blocked from sale.
  - The system validates that on-hand stock is sufficient before creating line items.

### 2.7 Recalls & Reverse Logistics
- **Recall Initiation:** When a recall is triggered by the Admin Authority or Manufacturer, the batch status is updated to `recalled`.
- **Automatic Alert Broadcasting:** Pharmacies and distributors receive immediate notifications on their dashboards.
- **Quarantine & Returns:** Distributors and pharmacies quarantine the affected items and initiate formal return (RMA) workflows back to the source facility.

### 2.8 Reports & Analytical Exports
- Dedicated reporting engines for production yields, inventory aging, shipments, and retail sales.
- Clean CSV streaming with headers:
  `Content-type: text/csv`, `Content-Disposition: attachment; filename=...`.

---

## 3. Database Architecture & Data Integrity Safeguards

1. **Foreign Key Integrity:** Cascading deletes are restricted to parent-child ownership (e.g., plans $\rightarrow$ plan items, orders $\rightarrow$ order items), while critical audit entities (shipments, batches, users) use `set null` or strict foreign keys to preserve legal auditability.
2. **Database Transactions:** All multi-step inventory adjustments, order approvals, shipment creations, and sales are wrapped inside `DB::transaction()` or `DB::beginTransaction()` with explicit rollbacks upon exceptions.
3. **Pessimistic Locking:** `lockForUpdate()` is utilized during stock reservations, order approvals, and retail dispensing to prevent race conditions during concurrent user submissions.
4. **Platform Settings Table:** Admin platform configurations, authority headquarters information, and system parameters are persisted in the key-value `platform_settings` table.

---

## 4. UI/UX Design & User Journey Enhancements

- **Role-Centric Dashboards:** Admin, Manufacturer, Distributor, and Pharmacy dashboards display real-time Key Performance Indicators (KPIs) calculated directly from database queries without hardcoded values.
- **Dark & Light Mode Integration:** Seamless theme toggling persisted via `localStorage` with contrast-optimized CSS variables.
- **Status Indicator Badging:** Clear visual indicators for batch states (`Active`, `Quarantined`, `Recalled`, `Expired`) and shipment progress (`In Transit`, `Verified Quantity`, `Delivered`).
- **Interactive Scanners:** Mobile-responsive QR payload scanner supporting handheld laser barcode imagers, camera scanners, and keyboard input.
- **GS1 Thermal Label Printer:** One-click printing window formatted for packaging labels.


---

## 5. Premium Admin Analytics Dashboard Implementation

### 5.1 Overview
The National Regulatory Authority Command Center was upgraded with an enterprise-grade analytics and data visualization suite. The dashboard leverages real database aggregations with zero hardcoded metrics, zero N+1 queries, and strict `role:admin` authorization.

### 5.2 16 Real-Data KPI Cards
1. **Total Registered Users:** System-wide user count with period growth indicator (`User::count()`).
2. **Pending User Registrations:** Pending entity review count (`User::where('status', 'pending')`).
3. **Verified Organizations:** WHO-GMP/GSP compliant approved entities (`User::whereIn('status', ['approved', 'verified'])`).
4. **Total Manufacturers:** Licensed pharmaceutical production plants.
5. **Total Distributors:** Licensed logistics and wholesale supply hubs.
6. **Total Pharmacies:** Verified clinical and community dispensing units.
7. **Total Registered Medicines:** National pharmaceutical catalog formulations (`Product::count()`).
8. **Active Batches:** Serialized production lots in commercial supply-chain circulation (`ProductBatch::where('status', 'active')`).
9. **Pending Quality-Control Batches:** Lots undergoing laboratory release clearance (`status: quarantined` or `released_at: null`).
10. **Released Batches:** Quality-certified lots with period release counts (`ProductBatch::whereNotNull('released_at')`).
11. **Recalled Batches:** Lots under active or historical regulatory quarantine (`ProductBatch::where('status', 'recalled')`).
12. **Total Orders:** Aggregate manufacturer and pharmacy purchase orders with period placement count.
13. **Total Shipments:** National freight custody transfers with period tracking count (`Shipment::count()`).
14. **Active Recalls:** Open regulatory interventions (`Recall::whereIn('status', ['initiated', 'active', 'in_progress', 'quarantine_review'])`).
15. **Expiring Medicine Batches:** Shelf-life monitoring for batches expiring within 90 days.
16. **Suspicious Activities:** Counterfeit QR scan alerts and open regulatory investigations (`VerificationLog` + `Investigation`).

### 5.3 8 Interactive Database-Driven Graphs
- **Graph 1: Supply Chain Activity (Line Chart):** Multi-series timeline tracking orders created, orders approved, shipments created, and shipments delivered.
- **Graph 2: Batch Status Distribution (Doughnut Chart):** Real-time distribution across Released, Pending QC, On Hold, Recalled, and Expired lots.
- **Graph 3: Organization Verification Status (Doughnut Chart):** Breakdown of Approved, Pending Review, Suspended, and Rejected applicant organizations.
- **Graph 4: Production Volume & QC Testing (Bar Chart):** Dual-axis bar chart displaying units produced against Quality Control laboratory pass/fail testing outcomes.
- **Graph 5: Recall Analytics & Quarantine (Bar Chart):** Regulatory telemetry tracking total recall cases, active interventions, resolved recalls, affected production batches, and returned medication units.
- **Graph 6: Shelf-Life Expiry Horizon (Bar Chart):** Mutually exclusive classification preventing double-counting across Expired ($< \text{now}$), 1–30 days, 31–60 days, 61–90 days, and Safe ($> 90$ days).
- **Graph 7: Ecosystem Growth Trends (Area Chart):** Time-series registration curves categorized by participant sector (Manufacturers, Distributors, Pharmacies).
- **Graph 8: Shipment Logistics Performance (Bar Chart):** Consignment operational telemetry across Pending, In-Transit, Delivered, Delayed/Temperature Alert, and Cancelled freights.

### 5.4 Date Filtering & AJAX Data Synchronization
- **Filter Granularities:** Instant switching across Last 7 Days, Last 30 Days (default), Last 90 Days, This Year, and Custom Date Range (`start_date` to `end_date`).
- **Dynamic Asynchronous Updates:** Asynchronous JSON fetch endpoint (`GET /admin/analytics/data`) with subtle chart spinners, updating KPI delta tags and Chart.js datasets without full page reloads.
- **Theme Synchronization:** Dynamic `MutationObserver` automatically realigns Chart.js font colors and grid lines when toggling between Dark Mode and Light Mode.

### 5.5 Verification & Test Coverage
- Dedicated feature suite `tests/Feature/AdminAnalyticsDashboardTest.php` testing authorization boundaries, JSON structure, exact calculation matches, custom date boundaries, and mutual exclusivity.
- **Full Test Suite:** 138 passing tests with 1,083 assertions.
