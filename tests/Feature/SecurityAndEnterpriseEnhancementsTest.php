<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\PlatformSetting;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAndEnterpriseEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $manufacturer;
    protected User $distributor;
    protected User $pharmacy;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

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

        $this->pharmacy = User::create([
            'name' => 'CareRx Pharmacy',
            'first_name' => 'CareRx',
            'last_name' => 'Dispensary',
            'email' => 'dispense@carerx.com',
            'password' => bcrypt('CareRx@123456'),
            'role' => 'pharmacy',
            'status' => 'approved',
            'phone' => '+1888999000',
        ]);
    }

    /**
     * Test registration disallows disallowed file types for license documents
     */
    public function test_registration_rejects_unauthorized_document_file_types(): void
    {
        $file = UploadedFile::fake()->create('malicious.php', 100, 'application/x-php');

        $response = $this->post(route('register.submit'), [
            'role' => 'manufacturer',
            'first_name' => 'Pharma',
            'last_name' => 'Test',
            'email' => 'test@pharmamfg.com',
            'phone' => '+1122334455',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'company_name' => 'Pharma Test Corp',
            'license_number' => 'MFG-TEST-100',
            'registration_number' => 'REG-100',
            'address' => '100 Medical St',
            'city' => 'New York',
            'state' => 'NY',
            'pin_code' => '10001',
            'terms' => '1',
            'license_document' => $file,
        ]);

        $response->assertSessionHasErrors('license_document');
    }

    /**
     * Test registration accepts valid PDF document
     */
    public function test_registration_accepts_valid_pdf_documents(): void
    {
        $file = UploadedFile::fake()->create('license.pdf', 500, 'application/pdf');

        $response = $this->post(route('register.submit'), [
            'role' => 'manufacturer',
            'first_name' => 'Pharma',
            'last_name' => 'Test',
            'email' => 'testvalid@pharmamfg.com',
            'phone' => '+1122334455',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'company_name' => 'Pharma Test Corp',
            'license_number' => 'MFG-TEST-101',
            'registration_number' => 'REG-101',
            'address' => '100 Medical St',
            'city' => 'New York',
            'state' => 'NY',
            'pin_code' => '10001',
            'terms' => '1',
            'license_document' => $file,
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', ['email' => 'testvalid@pharmamfg.com']);
    }

    /**
     * Test pharmacy profile rejects disallowed file extensions
     */
    public function test_pharmacy_profile_rejects_disallowed_file_types(): void
    {
        $file = UploadedFile::fake()->create('exploit.exe', 100, 'application/octet-stream');

        $response = $this->actingAs($this->pharmacy)->post(route('pharmacy.profile.update'), [
            'organization_name' => 'CareRx Dispensary New',
            'license_number' => 'PHARM-LIC-555',
            'document_file' => $file,
        ]);

        $response->assertSessionHasErrors('document_file');
    }

    /**
     * Test admin can update and manage authority headquarters profile via PlatformSetting
     */
    public function test_admin_authority_profile_manages_headquarters_details(): void
    {
        $response = $this->actingAs($this->admin)->post(route('profile.update'), [
            'first_name' => 'System',
            'last_name' => 'Administrator',
            'phone' => '+1000999888',
            'address' => '900 Pennsylvania Avenue NW',
            'city' => 'Washington',
            'state' => 'DC',
            'pin_code' => '20004',
            'jurisdiction' => 'National Food and Drug Regulatory Command Center',
        ]);

        $response->assertSessionHas('success_message');

        $this->assertEquals('900 Pennsylvania Avenue NW', PlatformSetting::where('key', 'authority_address')->value('value'));
        $this->assertEquals('Washington', PlatformSetting::where('key', 'authority_city')->value('value'));
        $this->assertEquals('DC', PlatformSetting::where('key', 'authority_state')->value('value'));

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->admin->id,
            'action' => 'Admin Authority Profile Updated',
        ]);
    }
}
