<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\VerificationLog;
use App\Models\Investigation;
use App\Models\AuditLog;
use App\Models\OrganizationVerification;
use App\Models\ManufacturerProfile;
use App\Models\DistributorProfile;
use Carbon\Carbon;

class AdminPanelFunctionalityTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create Admin user with first_name and last_name
        $this->admin = User::create([
            'name' => 'System Admin',
            'first_name' => 'System',
            'last_name' => 'Admin',
            'email' => 'admin@smartmedtrack.gov',
            'password' => bcrypt('Admin@123456'),
            'role' => 'admin',
            'status' => 'approved',
            'phone' => '+1234567890',
        ]);
    }

    /**
     * 1. Account Admin Login
     */
    public function test_01_account_admin_login(): void
    {
        // Test login page rendered
        $response = $this->get('/login');
        $response->assertStatus(200);

        // Test valid login with correct role and first/last name
        $loginResponse = $this->post('/login', [
            'first_name' => 'System',
            'last_name' => 'Admin',
            'email' => 'admin@smartmedtrack.gov',
            'password' => 'Admin@123456',
            'role' => 'admin',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);

        // Test authenticated access to admin dashboard
        $dashResponse = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $dashResponse->assertStatus(200);
        $dashResponse->assertSee('Authority Command Center');
    }

    /**
     * 2. Users - View Users
     */
    public function test_02_users_view_users(): void
    {
        User::create([
            'name' => 'Apex Pharma User',
            'first_name' => 'Apex',
            'last_name' => 'Pharma',
            'email' => 'apex@pharma.com',
            'password' => bcrypt('password'),
            'role' => 'manufacturer',
            'status' => 'pending',
            'phone' => '+1122334455',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.users'));
        $response->assertStatus(200);
        $response->assertSee('Apex Pharma');
        $response->assertSee('apex@pharma.com');
    }

    /**
     * 3. Users - Approve Registration
     */
    public function test_03_users_approve_registration(): void
    {
        $pendingUser = User::create([
            'name' => 'Pending Manufacturer',
            'first_name' => 'Pending',
            'last_name' => 'Manufacturer',
            'email' => 'pending@mfg.com',
            'password' => bcrypt('password'),
            'role' => 'manufacturer',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.users.approve', $pendingUser->id));
        $response->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $pendingUser->id,
            'status' => 'approved',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'ORGANIZATION_APPROVED',
            'entity_id' => $pendingUser->id,
        ]);
    }

    /**
     * 4. Users - Reject Registration
     */
    public function test_04_users_reject_registration(): void
    {
        $pendingUser = User::create([
            'name' => 'Bogus Distributor',
            'first_name' => 'Bogus',
            'last_name' => 'Distributor',
            'email' => 'bogus@dist.com',
            'password' => bcrypt('password'),
            'role' => 'distributor_pharmacy',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.users.reject', $pendingUser->id));
        $response->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $pendingUser->id,
            'status' => 'rejected',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'ORGANIZATION_REJECTED',
            'entity_id' => $pendingUser->id,
        ]);
    }

    /**
     * 5. Users - Suspend Account
     */
    public function test_05_users_suspend_account(): void
    {
        $activeUser = User::create([
            'name' => 'Active Pharmacy',
            'first_name' => 'Active',
            'last_name' => 'Pharmacy',
            'email' => 'active@pharmacy.com',
            'password' => bcrypt('password'),
            'role' => 'distributor_pharmacy',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.users.suspend', $activeUser->id));
        $response->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $activeUser->id,
            'status' => 'suspended',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'ORGANIZATION_SUSPENDED',
            'entity_id' => $activeUser->id,
        ]);
    }

    /**
     * 6. Verification - Verify Organization
     */
    public function test_06_verification_verify_organization(): void
    {
        $mfg = User::create([
            'name' => 'MedVantage Labs',
            'first_name' => 'MedVantage',
            'last_name' => 'Labs',
            'email' => 'verify@medvantage.com',
            'password' => bcrypt('password'),
            'role' => 'manufacturer',
            'status' => 'pending',
        ]);

        ManufacturerProfile::create([
            'user_id' => $mfg->id,
            'company_name' => 'MedVantage Laboratories Inc',
            'license_number' => 'LIC-2026-MFG-998',
            'registration_number' => 'REG-998-A',
            'address' => '100 Pharma Blvd',
            'city' => 'Boston',
            'state' => 'MA',
            'pin_code' => '02115',
        ]);

        // Access verification checklist page
        $viewResponse = $this->actingAs($this->admin)->get(route('admin.organizations.verify', $mfg->id));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('MedVantage');

        // Submit complete verification decision
        $postResponse = $this->actingAs($this->admin)->post(route('admin.organizations.verify.submit', $mfg->id), [
            'verification_decision' => 'verified',
            'check_org_info' => 1,
            'check_license' => 1,
            'check_registration_cert' => 1,
            'check_supporting_docs' => 1,
            'check_validity_expiry' => 1,
            'check_submitted_info' => 1,
            'documents_authentic' => 1,
            'notes_general' => 'All certificates and licenses verified against national database.',
        ]);

        $postResponse->assertRedirect(route('admin.organizations.verify', $mfg->id));

        $this->assertDatabaseHas('users', [
            'id' => $mfg->id,
            'status' => 'verified',
        ]);

        $this->assertDatabaseHas('organization_verifications', [
            'organization_id' => $mfg->id,
            'verification_status' => 'verified',
            'check_license' => 1,
            'risk_score' => 0,
        ]);
    }

    /**
     * 7. Verification - Check Licenses
     */
    public function test_07_verification_check_licenses(): void
    {
        $org = User::create([
            'name' => 'BioHealth Distribution',
            'first_name' => 'BioHealth',
            'last_name' => 'Distribution',
            'email' => 'license@biohealth.com',
            'password' => bcrypt('password'),
            'role' => 'distributor_pharmacy',
            'status' => 'under_review',
        ]);

        DistributorProfile::create([
            'user_id' => $org->id,
            'organization_name' => 'BioHealth Distribution Network',
            'organization_type' => 'distributor',
            'license_number' => 'LIC-DIST-8889-EU',
            'address' => '25 Supply Chain Way',
            'city' => 'Chicago',
            'state' => 'IL',
            'pin_code' => '60601',
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.organizations.verify.submit', $org->id), [
            'verification_decision' => 'in_review',
            'check_org_info' => 1,
            'check_license' => 1,
            'license_expiry_date' => Carbon::now()->addYears(2)->toDateString(),
            'notes_license' => 'FDA/EU GMP license verified on official authority registry.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('organization_verifications', [
            'organization_id' => $org->id,
            'check_license' => 1,
            'notes_license' => 'FDA/EU GMP license verified on official authority registry.',
        ]);
    }

    /**
     * 8. Verification - Check Documents
     */
    public function test_08_verification_check_documents(): void
    {
        $org = User::create([
            'name' => 'Global Therapeutics',
            'first_name' => 'Global',
            'last_name' => 'Therapeutics',
            'email' => 'docs@globalthera.com',
            'password' => bcrypt('password'),
            'role' => 'manufacturer',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.organizations.verify.submit', $org->id), [
            'verification_decision' => 'more_docs_requested',
            'check_registration_cert' => 0,
            'check_supporting_docs' => 0,
            'documents_authentic' => 0,
            'additional_docs_required' => 'Missing ISO 9001 and GMP manufacturing site inspection certificates.',
            'notes_documents' => 'Document signatures need secondary notarization.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('organization_verifications', [
            'organization_id' => $org->id,
            'verification_status' => 'more_docs_requested',
            'additional_docs_required' => 'Missing ISO 9001 and GMP manufacturing site inspection certificates.',
        ]);
    }

    /**
     * 9. Medicines - View Medicines
     */
    public function test_09_medicines_view_medicines(): void
    {
        $mfg = User::create([
            'name' => 'PharmaCorp',
            'first_name' => 'Pharma',
            'last_name' => 'Corp',
            'email' => 'pharmacorp@pharma.com',
            'password' => bcrypt('password'),
            'role' => 'manufacturer',
            'status' => 'approved',
        ]);

        Product::create([
            'user_id' => $mfg->id,
            'product_name' => 'Amoxicillin 500mg Capsules',
            'generic_name' => 'Amoxicillin',
            'brand_name' => 'Amoxil-500',
            'dosage_form' => 'Capsule',
            'strength' => '500mg',
            'unit_of_measurement' => 'Boxes',
            'category' => 'Antibiotic',
            'status' => 'active',
            'registration_number' => 'REG-AMX-2026-001',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.medicines'));
        $response->assertStatus(200);
        $response->assertSee('Amoxicillin 500mg Capsules');
        $response->assertSee('Amoxil-500');

        // Test filtering by category
        $filterResponse = $this->actingAs($this->admin)->get(route('admin.medicines', ['category' => 'Antibiotic']));
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Amoxicillin 500mg Capsules');
    }

    /**
     * 10. Batches - Monitor Batches
     */
    public function test_10_batches_monitor_batches(): void
    {
        $mfg = User::create([
            'name' => 'PharmaCorp 2',
            'first_name' => 'Pharma',
            'last_name' => 'Corp 2',
            'email' => 'pc2@pharma.com',
            'password' => bcrypt('password'),
            'role' => 'manufacturer',
            'status' => 'approved',
        ]);

        $product = Product::create([
            'user_id' => $mfg->id,
            'product_name' => 'Paracetamol 500mg Tablets',
            'generic_name' => 'Paracetamol',
            'dosage_form' => 'Tablet',
            'strength' => '500mg',
            'unit_of_measurement' => 'Boxes',
            'category' => 'Analgesic',
            'status' => 'active',
        ]);

        ProductBatch::create([
            'user_id' => $mfg->id,
            'product_id' => $product->id,
            'batch_number' => 'BATCH-PARA-2026-X1',
            'gtin' => '08901234567890',
            'manufacturing_date' => Carbon::now()->subMonths(2)->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(22)->toDateString(),
            'quantity' => 10000,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.batches'));
        $response->assertStatus(200);
        $response->assertSee('BATCH-PARA-2026-X1');
        $response->assertSee('08901234567890');
    }

    /**
     * 11. Traceability - Track Medicine
     */
    public function test_11_traceability_track_medicine(): void
    {
        $mfg = User::create([
            'name' => 'Nova Biotech',
            'first_name' => 'Nova',
            'last_name' => 'Biotech',
            'email' => 'nova@biotech.com',
            'password' => bcrypt('password'),
            'role' => 'manufacturer',
            'status' => 'approved',
        ]);

        $product = Product::create([
            'user_id' => $mfg->id,
            'product_name' => 'Insulin Glargine 100 IU/ml',
            'generic_name' => 'Insulin Glargine',
            'dosage_form' => 'Injection',
            'strength' => '100 IU/ml',
            'unit_of_measurement' => 'Vials',
            'category' => 'Endocrinology',
            'status' => 'active',
            'registration_number' => 'REG-INS-100',
        ]);

        ProductBatch::create([
            'user_id' => $mfg->id,
            'product_id' => $product->id,
            'batch_number' => 'BATCH-INS-999',
            'gtin' => '08909998887771',
            'manufacturing_date' => Carbon::now()->subMonths(1)->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(23)->toDateString(),
            'quantity' => 5000,
            'status' => 'active',
        ]);

        // Query traceability by batch number
        $response = $this->actingAs($this->admin)->get(route('admin.traceability', ['search' => 'BATCH-INS-999']));
        $response->assertStatus(200);
        $response->assertSee('BATCH-INS-999');
        $response->assertSee('Insulin Glargine');
    }

    /**
     * 12. Verification - View Verification Activity
     */
    public function test_12_verification_view_verification_activity(): void
    {
        $log = VerificationLog::create([
            'serial_number' => 'SN-VERIF-TEST-7788',
            'product_name' => 'CardioGuard 10mg',
            'result' => 'counterfeit',
            'scanned_by_type' => 'consumer',
            'location_city' => 'Chicago',
            'risk_score' => 95,
            'resolved' => false,
        ]);

        // View verification logs
        $response = $this->actingAs($this->admin)->get(route('admin.verifications'));
        $response->assertStatus(200);
        $response->assertSee('SN-VERIF-TEST-7788');
        $response->assertSee('CardioGuard 10mg');

        // Resolve verification
        $resolveResp = $this->actingAs($this->admin)->post(route('admin.verifications.resolve', $log->id));
        $resolveResp->assertRedirect();

        $this->assertDatabaseHas('verification_logs', [
            'id' => $log->id,
            'resolved' => true,
            'resolved_by' => $this->admin->id,
        ]);
    }

    /**
     * 13. Security - Review Suspicious Activity
     */
    public function test_13_security_review_suspicious_activity(): void
    {
        // View investigations & security review
        $response = $this->actingAs($this->admin)->get(route('admin.investigations'));
        $response->assertStatus(200);

        // Store new investigation case
        $createResp = $this->actingAs($this->admin)->post(route('admin.investigations.store'), [
            'title' => 'Suspected Counterfeit Alert in Distribution Center #4',
            'description' => 'Discrepancy in packaging barcode detected during retail intake scan.',
            'incident_type' => 'Counterfeit Product',
            'priority' => 'critical',
            'assigned_investigator' => 'Agent Miller',
        ]);

        $createResp->assertRedirect();

        $this->assertDatabaseHas('investigations', [
            'title' => 'Suspected Counterfeit Alert in Distribution Center #4',
            'priority' => 'critical',
            'status' => 'open',
        ]);

        $inv = Investigation::where('title', 'Suspected Counterfeit Alert in Distribution Center #4')->first();

        // Update investigation status
        $updateResp = $this->actingAs($this->admin)->post(route('admin.investigations.status', $inv->id), [
            'status' => 'under_investigation',
            'findings' => 'Field sample seized for laboratory chromatography analysis.',
        ]);

        $updateResp->assertRedirect();

        $this->assertDatabaseHas('investigations', [
            'id' => $inv->id,
            'status' => 'under_investigation',
            'findings' => 'Field sample seized for laboratory chromatography analysis.',
        ]);
    }

    /**
     * 14. Recalls - Monitor Recalls
     */
    public function test_14_recalls_monitor_recalls(): void
    {
        $mfg = User::create([
            'name' => 'Pharma Recall Co',
            'first_name' => 'Pharma',
            'last_name' => 'Recall',
            'email' => 'recall@pharma.com',
            'password' => bcrypt('password'),
            'role' => 'manufacturer',
            'status' => 'approved',
        ]);

        $product = Product::create([
            'user_id' => $mfg->id,
            'product_name' => 'Recall Test Med 100mg',
            'generic_name' => 'Recall Generic',
            'dosage_form' => 'Syrup',
            'strength' => '100mg',
            'unit_of_measurement' => 'Bottles',
            'category' => 'Pediatric',
            'status' => 'active',
        ]);

        $batch = ProductBatch::create([
            'user_id' => $mfg->id,
            'product_id' => $product->id,
            'batch_number' => 'BATCH-RECALL-001',
            'gtin' => '08901112223334',
            'manufacturing_date' => Carbon::now()->subMonths(3)->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(21)->toDateString(),
            'quantity' => 2000,
            'status' => 'active',
        ]);

        // Issue recall
        $recallResp = $this->actingAs($this->admin)->post(route('admin.batches.recall', $batch->id), [
            'recall_reason' => 'Particulate contamination detected in quality control audit.',
        ]);

        $recallResp->assertRedirect();

        $this->assertDatabaseHas('product_batches', [
            'id' => $batch->id,
            'status' => 'recalled',
            'recall_reason' => 'Particulate contamination detected in quality control audit.',
        ]);

        // Lift recall
        $liftResp = $this->actingAs($this->admin)->post(route('admin.batches.lift-recall', $batch->id));
        $liftResp->assertRedirect();

        $this->assertDatabaseHas('product_batches', [
            'id' => $batch->id,
            'status' => 'active',
            'recall_reason' => null,
        ]);
    }

    /**
     * 15. Reports - System Reports Export
     */
    public function test_15_reports_system_reports(): void
    {
        // Test export reports CSV for various models
        $types = ['organizations', 'batches', 'shipments', 'verifications', 'audit'];

        foreach ($types as $type) {
            $response = $this->actingAs($this->admin)->get(route('admin.reports.export', ['type' => $type]));
            $response->assertStatus(200);
            $response->assertHeader('Content-Disposition');
        }
    }

    /**
     * 16. Audit - View Activity History
     */
    public function test_16_audit_view_activity_history(): void
    {
        AuditLog::create([
            'user_id' => $this->admin->id,
            'action' => 'REGULATORY_AUDIT_INITIALIZED',
            'category' => 'compliance',
            'entity_type' => 'User',
            'entity_id' => $this->admin->id,
            'details' => 'Full automated system inspection initialized by Chief Regulatory Officer.',
            'ip_address' => '127.0.0.1',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.audit-logs'));
        $response->assertStatus(200);
        $response->assertSee('REGULATORY_AUDIT_INITIALIZED');
        $response->assertSee('Full automated system inspection initialized');
    }

    /**
     * 17. Audit - Handle Array and JSON Structured Details without ViewException
     */
    public function test_17_admin_dashboard_and_audit_logs_render_with_array_details(): void
    {
        // Create an audit log with associative array details (as saved by distributor seeder / telemetry)
        AuditLog::create([
            'user_id' => $this->admin->id,
            'action' => 'Distributor Medicine Verification Performed',
            'category' => 'security',
            'entity_type' => 'VerificationLog',
            'entity_id' => 1,
            'details' => [
                'serial_number' => 'SMT-TEST-SERIAL-999',
                'product_name' => 'Amoxicillin 500mg',
                'result' => 'VERIFIED_GENUINE',
                'risk_score' => 0,
            ],
            'ip_address' => '127.0.0.1',
            'created_at' => Carbon::now(),
        ]);

        // 1. Admin Dashboard renders without mb_strwidth error
        $dashResponse = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $dashResponse->assertStatus(200);
        $dashResponse->assertSee('SMT-TEST-SERIAL-999');

        // 2. Audit Logs page renders without htmlspecialchars / array to string error
        $auditResponse = $this->actingAs($this->admin)->get(route('admin.audit-logs'));
        $auditResponse->assertStatus(200);
        $auditResponse->assertSee('SMT-TEST-SERIAL-999');

        // 3. Export audit CSV formats without array to string conversion
        $exportResponse = $this->actingAs($this->admin)->get(route('admin.reports.export', ['type' => 'audit']));
        $exportResponse->assertStatus(200);
    }

    /**
     * 18. Medicines - Track Batch Link Redirects to Traceability Hub
     */
    public function test_18_admin_track_redirects_to_traceability(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/track?query=BAT-TEST-001');
        $response->assertRedirect(route('admin.traceability', ['search' => 'BAT-TEST-001']));
    }
}
