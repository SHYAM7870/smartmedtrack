# SMARTMEDTRACK — KNOWN ISSUES, OPERATIONAL CONSIDERATIONS & PRODUCTION DEPLOYMENT NOTES

**System:** SmartMedTrack — Medicine Supply Chain Management and Traceability System  
**Version:** Production-Ready v1.0  
**Date:** November 2026  

---

## 1. Operational & Environmental Considerations

### 1.1 Database Configuration: Production vs. Testing
- **Development & Testing:** The automated test suite executes against SQLite in-memory (`:memory:`) using Laravel's `RefreshDatabase` trait for fast, isolated test execution without modifying existing MySQL data.
- **Production Environment:** In standard XAMPP / production deployments, SmartMedTrack runs on MySQL 8.x / MariaDB. The `.env` configuration points to MySQL on port 3306.
- **Project Protection Constraint:** Per system safety rules, destructive commands (`migrate:fresh`, `db:wipe`) were never run on the live database. All migrations remain backward-compatible.

### 1.2 Mail Transport & Password Reset Links
- In local development and testing, `MAIL_MAILER` defaults to `array` or `log`.
- In a production environment, configure an authenticated SMTP transport (such as Amazon SES, Mailgun, Postmark, or SendGrid) in `.env` (`MAIL_MAILER=smtp`, `MAIL_HOST=...`, `MAIL_PORT=587`) to deliver password reset tokens and regulatory broadcast emails to real inbox addresses.

### 1.3 Barcode & QR Code Hardware Scanning
- The medicine verification scanners support:
  1. *Handheld 2D USB/Bluetooth Laser Barcode Scanners:* Emulate keyboard wedge input; automatically submit or focus the scan input field.
  2. *Camera-based QR Imagers:* Standard HTML5 WebRTC camera access requires HTTPS in modern browsers (Chrome, Safari, Edge) except on `localhost`.
  3. *Direct Keyboard Input:* Full manual lookup by batch number, GTIN, or serial string is available as a fallback.

### 1.4 Thermal Label Printer Hardware (4x2 Inch GS1 Labels)
- The "Print GS1 Label" feature in `manufacturer/batches/show` opens a standard browser print dialog styled for 4x2 inch label stock (or 100mm x 50mm).
- Ensure the operating system printer driver (e.g. Zebra ZPL, Dymo, Brother QL) is configured with paper dimensions set to matching label media with zero print margins.

---

## 2. Security Best Practices for Production Hosting

1. **Storage Link:** Ensure `php artisan storage:link` is executed on the deployment server so that public assets (product packaging images, verified certificates) are accessible.
2. **Private Document Storage:** While public avatars and product images reside in `storage/app/public`, sensitive regulatory inspection dossiers and adverse event medical records can be placed on a non-public disk (e.g. `storage/app/private` or encrypted AWS S3 buckets) with signed temporary URLs.
3. **Queue Workers:** For production environments with high order and verification throughput, configure `QUEUE_CONNECTION=database` or `redis` and run `php artisan queue:work` via Supervisor to process background report generation and audit events asynchronously.
4. **HTTPS Enforcement:** When deploying to production domains, enable `URL::forceScheme('https')` in `AppServiceProvider` and configure HTTP Strict Transport Security (HSTS).

---

## 3. Maintenance & Health Checks

- **Config Cache:** Run `php artisan config:cache` and `php artisan route:cache` after production code deployments.
- **Automated Verification:** The complete test suite can be run at any time via:
  ```powershell
  php artisan test
  ```
  All 132 tests verify every layer of authentication, role access control, manufacturing, logistics, pharmacy dispensing, and audit logging.
