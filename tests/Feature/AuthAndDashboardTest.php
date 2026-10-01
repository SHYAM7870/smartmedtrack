<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('SmartMedTrack');
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('SmartMedTrack');
    }

    public function test_manufacturer_registration_creates_pending_account(): void
    {
        $response = $this->post('/register', [
            'role' => 'manufacturer',
            'name' => 'Apex Pharma Test',
            'email' => 'apex@pharma.test',
            'phone' => '+1555000111',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'terms' => '1',
            'company_name' => 'Apex Pharma Inc',
            'license_number' => 'MFG-99881',
            'registration_number' => 'REG-110022',
            'address' => '100 Industrial Way',
            'city' => 'Chicago',
            'state' => 'IL',
            'pin_code' => '60601',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('success_message');

        $this->assertDatabaseHas('users', [
            'email' => 'apex@pharma.test',
            'role' => 'manufacturer',
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('manufacturer_profiles', [
            'company_name' => 'Apex Pharma Inc',
            'license_number' => 'MFG-99881',
        ]);
    }

    public function test_pending_user_cannot_login(): void
    {
        $user = User::create([
            'name' => 'Pending Manufacturer',
            'email' => 'pending@mfg.test',
            'phone' => '+1555000222',
            'password' => 'Secret123!',
            'role' => 'manufacturer',
            'status' => 'pending',
        ]);

        $response = $this->post('/login', [
            'role' => 'manufacturer',
            'email' => 'pending@mfg.test',
            'password' => 'Secret123!',
        ]);

        $response->assertSessionHasErrors('login_error');
        $this->assertGuest();
    }

    public function test_role_mismatch_prevents_login(): void
    {
        $user = User::create([
            'name' => 'Approved Manufacturer',
            'email' => 'mfg@test.com',
            'phone' => '+1555000333',
            'password' => 'Secret123!',
            'role' => 'manufacturer',
            'status' => 'approved',
        ]);

        // Select Admin role instead of Manufacturer
        $response = $this->post('/login', [
            'role' => 'admin',
            'email' => 'mfg@test.com',
            'password' => 'Secret123!',
        ]);

        $response->assertSessionHasErrors('login_error');
        $this->assertGuest();
    }

    public function test_approved_admin_can_login_and_access_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin@smartmedtrack.test',
            'phone' => '+1555000444',
            'password' => 'Admin@123',
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $response = $this->post('/login', [
            'role' => 'admin',
            'email' => 'admin@smartmedtrack.test',
            'password' => 'Admin@123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_manufacturer_cannot_access_admin_dashboard(): void
    {
        $mfg = User::create([
            'name' => 'Approved Mfg',
            'email' => 'mfg_ok@test.com',
            'phone' => '+1555000555',
            'password' => 'Secret123!',
            'role' => 'manufacturer',
            'status' => 'approved',
        ]);

        $this->actingAs($mfg);

        $response = $this->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_logout_clears_session(): void
    {
        $user = User::create([
            'name' => 'Logged User',
            'email' => 'logged@test.com',
            'phone' => '+1555000666',
            'password' => 'Secret123!',
            'role' => 'manufacturer',
            'status' => 'approved',
        ]);

        $this->actingAs($user);

        $response = $this->post('/logout');
        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_dashboard_role_counts_are_accurate(): void
    {
        $admin = User::create([
            'name' => 'Authority Admin',
            'email' => 'admin@smt.test',
            'password' => 'Admin@123',
            'role' => 'admin',
            'status' => 'approved',
        ]);

        // 2 Manufacturers
        User::create(['name' => 'Mfg 1', 'email' => 'mfg1@test.com', 'password' => 'Pass123!', 'role' => 'manufacturer', 'status' => 'approved']);
        User::create(['name' => 'Mfg 2', 'email' => 'mfg2@test.com', 'password' => 'Pass123!', 'role' => 'manufacturer', 'status' => 'pending']);

        // 2 Distributors (one distributor_pharmacy, one direct distributor)
        $d1 = User::create(['name' => 'Dist 1', 'email' => 'dist1@test.com', 'password' => 'Pass123!', 'role' => 'distributor_pharmacy', 'status' => 'approved']);
        \App\Models\DistributorProfile::create(['user_id' => $d1->id, 'organization_name' => 'Dist 1 Org', 'organization_type' => 'distributor', 'license_number' => 'D-111', 'address' => 'A', 'city' => 'C', 'state' => 'S', 'pin_code' => '111']);
        User::create(['name' => 'Dist 2', 'email' => 'dist2@test.com', 'password' => 'Pass123!', 'role' => 'distributor', 'status' => 'approved']);

        // 2 Pharmacies (one distributor_pharmacy, one direct pharmacy)
        $p1 = User::create(['name' => 'Pharm 1', 'email' => 'pharm1@test.com', 'password' => 'Pass123!', 'role' => 'distributor_pharmacy', 'status' => 'approved']);
        \App\Models\DistributorProfile::create(['user_id' => $p1->id, 'organization_name' => 'Pharm 1 Org', 'organization_type' => 'pharmacy', 'license_number' => 'P-222', 'address' => 'A', 'city' => 'C', 'state' => 'S', 'pin_code' => '222']);
        User::create(['name' => 'Pharm 2', 'email' => 'pharm2@test.com', 'password' => 'Pass123!', 'role' => 'pharmacy', 'status' => 'suspended']);

        $this->actingAs($admin);

        $response = $this->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertViewHas('totalManufacturers', 2);
        $response->assertViewHas('totalDistributors', 2);
        $response->assertViewHas('totalPharmacies', 2);
        $response->assertViewHas('pendingRegistrations', 1);
        $response->assertViewHas('suspendedOrganizations', 1);
        $response->assertViewHas('totalUsers', 7);
    }

    public function test_admin_can_update_user_status_to_approved_or_blocked(): void
    {
        $admin = User::create([
            'name' => 'Authority Admin',
            'email' => 'admin_status@smt.test',
            'password' => 'Admin@123',
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $user = User::create([
            'name' => 'Test User Account',
            'email' => 'user_status@test.com',
            'password' => 'Pass123!',
            'role' => 'distributor_pharmacy',
            'status' => 'pending',
        ]);

        $this->actingAs($admin);

        // Approve
        $response1 = $this->post("/admin/users/{$user->id}/status", ['status' => 'approved']);
        $response1->assertSessionHas('success_message');
        $this->assertDatabaseHas('users', ['id' => $user->id, 'status' => 'approved']);

        // Check view badge shows Active / Approved
        $userResponse = $this->get('/admin/users');
        $userResponse->assertSee('Active / Approved');

        // Block / Suspend
        $response2 = $this->post("/admin/users/{$user->id}/status", ['status' => 'suspended']);
        $response2->assertSessionHas('success_message');
        $this->assertDatabaseHas('users', ['id' => $user->id, 'status' => 'suspended']);
    }

    public function test_password_reset_flow_works_completely(): void
    {
        $user = User::create([
            'name' => 'Reset User',
            'email' => 'reset_user@test.com',
            'password' => 'OldPassword123!',
            'role' => 'manufacturer',
            'status' => 'approved',
        ]);

        // 1. Request reset link
        $response = $this->post('/forgot-password', [
            'email' => 'reset_user@test.com',
        ]);

        $response->assertSessionHas('status');
        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => 'reset_user@test.com',
        ]);

        // Get stored token from DB
        $rawToken = 'test-token-123456';
        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', 'reset_user@test.com')->update([
            'token' => \Illuminate\Support\Facades\Hash::make($rawToken),
            'created_at' => \Carbon\Carbon::now(),
        ]);

        // 2. Render reset password screen
        $resetViewResponse = $this->get("/reset-password/{$rawToken}?email=reset_user@test.com");
        $resetViewResponse->assertStatus(200);

        // 3. Submit password update
        $updateResponse = $this->post('/reset-password', [
            'token' => $rawToken,
            'email' => 'reset_user@test.com',
            'password' => 'NewStrongPassword123!',
            'password_confirmation' => 'NewStrongPassword123!',
        ]);

        $updateResponse->assertRedirect('/login');
        $updateResponse->assertSessionHas('success_message');

        // Verify login works with new password
        $loginResponse = $this->post('/login', [
            'role' => 'manufacturer',
            'email' => 'reset_user@test.com',
            'password' => 'NewStrongPassword123!',
        ]);

        $loginResponse->assertRedirect('/manufacturer/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_traceability_returns_lineage(): void
    {
        $admin = User::create([
            'name' => 'Authority Admin',
            'email' => 'admin_trace@smt.test',
            'password' => 'Admin@123',
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $mfg = User::create([
            'name' => 'Mfg Facility',
            'email' => 'mfg_trace@test.com',
            'password' => 'Pass123!',
            'role' => 'manufacturer',
            'status' => 'approved',
        ]);

        $product = \App\Models\Product::create([
            'user_id' => $mfg->id,
            'product_name' => 'Paracetamol 500mg',
            'generic_name' => 'Paracetamol',
            'category' => 'Analgesic',
            'dosage_form' => 'Tablet',
            'strength' => '500mg',
            'unit_of_measurement' => 'tablets',
            'classification' => 'Over The Counter (OTC)',
            'status' => 'active',
        ]);

        $batch = \App\Models\ProductBatch::create([
            'product_id' => $product->id,
            'user_id' => $mfg->id,
            'batch_number' => 'BAT-2026-TRACE-01',
            'gtin' => 'GTIN-00112233',
            'manufacturing_date' => '2026-01-01',
            'expiry_date' => '2028-01-01',
            'quantity' => 50000,
            'status' => 'active',
        ]);

        $this->actingAs($admin);

        $response = $this->get('/admin/traceability?search=BAT-2026-TRACE-01');
        $response->assertStatus(200);
        $response->assertSee('BAT-2026-TRACE-01');
        $response->assertSee('Paracetamol 500mg');
    }
}
