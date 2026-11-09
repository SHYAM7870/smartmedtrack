<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\ManufacturerProfile;
use App\Models\DistributorProfile;

class RoleLayoutsAndPageConnectivityTest extends TestCase
{
    use RefreshDatabase;
    protected function getOrCreateUser(string $role, string $status = 'approved'): User
    {
        $user = User::where('role', $role)->where('status', $status)->first();
        if (!$user) {
            $user = User::create([
                'first_name' => ucfirst($role),
                'last_name' => 'Tester',
                'name' => ucfirst($role) . ' Tester',
                'email' => $role . '_test_' . time() . '@example.com',
                'phone' => '1234567890',
                'password' => bcrypt('password123'),
                'role' => $role,
                'status' => $status,
            ]);

            if ($role === 'manufacturer') {
                ManufacturerProfile::create([
                    'user_id' => $user->id,
                    'company_name' => 'Apex Pharma Ltd',
                    'registration_number' => 'REG-MFG-1001',
                    'license_number' => 'MFG-TEST-999',
                    'address' => 'Industrial Area Phase 2',
                    'city' => 'Mumbai',
                    'state' => 'Maharashtra',
                    'pin_code' => '400001',
                    'country' => 'India',
                ]);
            } elseif ($role === 'distributor_pharmacy') {
                DistributorProfile::create([
                    'user_id' => $user->id,
                    'organization_name' => 'Metro Logistics Hub',
                    'organization_type' => 'distributor',
                    'license_number' => 'DIST-TEST-999',
                    'address' => 'Central Warehouse Boulevard',
                    'city' => 'Delhi',
                    'state' => 'Delhi',
                    'pin_code' => '110001',
                    'country' => 'India',
                ]);
            }
        }
        return $user;
    }

    public function test_public_authentication_pages_load_successfully()
    {
        $routes = [
            '/login',
            '/register',
            '/forgot-password',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }

    public function test_admin_portal_pages_and_layout_connectivity()
    {
        $admin = $this->getOrCreateUser('admin', 'approved');

        $adminRoutes = [
            '/admin/dashboard',
            '/admin/organizations',
            '/admin/manufacturers',
            '/admin/distributors',
            '/admin/pharmacies',
            '/admin/users',
            '/admin/medicines',
            '/admin/batches',
            '/admin/traceability',
            '/admin/shipments',
            '/admin/verifications',
            '/admin/investigations',
            '/admin/audit-logs',
        ];

        foreach ($adminRoutes as $route) {
            $response = $this->actingAs($admin)->get($route);
            $response->assertStatus(200);
            $response->assertSee('National Regulator', false);
            $response->assertSee('SmartMedTrack', false);
        }
    }

    public function test_manufacturer_plant_pages_and_layout_connectivity()
    {
        $manufacturer = $this->getOrCreateUser('manufacturer', 'verified');

        $mfgRoutes = [
            '/manufacturer/dashboard',
            '/manufacturer/profile',
            '/manufacturer/products',
            '/manufacturer/products/create',
            '/manufacturer/rawmaterials',
            '/manufacturer/rawmaterials/create',
            '/manufacturer/production-plans',
            '/manufacturer/production-plans/create',
            '/manufacturer/production-records',
            '/manufacturer/production-records/create',
            '/manufacturer/batches',
            '/manufacturer/batches/create',
            '/manufacturer/quality',
            '/manufacturer/quality/create',
            '/manufacturer/inventory',
            '/manufacturer/orders',
            '/manufacturer/orders/create',
            '/manufacturer/shipments',
            '/manufacturer/shipments/create',
            '/manufacturer/recalls',
            '/manufacturer/recalls/create',
            '/manufacturer/alerts/expiry',
            '/manufacturer/reports/production',
            '/manufacturer/reports/inventory',
        ];

        foreach ($mfgRoutes as $route) {
            $response = $this->actingAs($manufacturer)->get($route);
            $response->assertStatus(200);
            $response->assertSee('GMP Manufacturing', false);
            $response->assertSee('SmartMedTrack', false);
        }
    }

    public function test_distributor_hub_pages_and_layout_connectivity()
    {
        $distributor = $this->getOrCreateUser('distributor_pharmacy', 'approved');

        $distRoutes = [
            '/distributor/dashboard',
            '/distributor/profile',
            '/distributor/receiving',
            '/distributor/verification',
            '/distributor/inventory',
            '/distributor/orders',
            '/distributor/shipments',
            '/distributor/returns',
            '/distributor/recalls',
            '/distributor/alerts/low-stock',
            '/distributor/alerts/expiry',
            '/distributor/reports/stock',
            '/distributor/reports/shipments',
        ];

        foreach ($distRoutes as $route) {
            $response = $this->actingAs($distributor)->get($route);
            $response->assertStatus(200);
            $response->assertSee('Distribution Hub', false);
            $response->assertSee('SmartMedTrack', false);
        }
    }

    public function test_account_profile_adapts_to_each_role_layout()
    {
        $admin = $this->getOrCreateUser('admin', 'approved');
        $mfg = $this->getOrCreateUser('manufacturer', 'verified');
        $dist = $this->getOrCreateUser('distributor_pharmacy', 'approved');

        // Admin profile
        $responseAdmin = $this->actingAs($admin)->get('/profile');
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertSee('National Regulator', false);

        // Manufacturer profile
        $responseMfg = $this->actingAs($mfg)->get('/profile');
        $responseMfg->assertStatus(200);
        $responseMfg->assertSee('GMP Manufacturing', false);

        // Distributor profile
        $responseDist = $this->actingAs($dist)->get('/profile');
        $responseDist->assertStatus(200);
        $responseDist->assertSee('Distribution Hub', false);
    }

    public function test_cross_role_access_is_properly_restricted()
    {
        $mfg = $this->getOrCreateUser('manufacturer', 'verified');
        $admin = $this->getOrCreateUser('admin', 'approved');

        // Manufacturer cannot access Admin dashboard
        $response1 = $this->actingAs($mfg)->get('/admin/dashboard');
        $response1->assertStatus(403);

        // Admin cannot access Manufacturer dashboard
        $response2 = $this->actingAs($admin)->get('/manufacturer/dashboard');
        $response2->assertStatus(403);
    }
}
