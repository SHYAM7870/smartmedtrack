<?php

namespace Tests\Feature;

use App\Models\Investigation;
use App\Models\Order;
use App\Models\PharmacyOrder;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductionPlan;
use App\Models\ProductionRecord;
use App\Models\QualityTest;
use App\Models\Recall;
use App\Models\RecallReturn;
use App\Models\Shipment;
use App\Models\User;
use App\Models\VerificationLog;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAnalyticsDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $manufacturer;
    private User $distributor;
    private User $pharmacy;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role'   => 'admin',
            'status' => 'approved',
            'email'  => 'superadmin@smartmedtrack.gov',
        ]);

        $this->manufacturer = User::factory()->create([
            'role'   => 'manufacturer',
            'status' => 'approved',
            'email'  => 'mfg@pharma.com',
        ]);

        $this->distributor = User::factory()->create([
            'role'   => 'distributor',
            'status' => 'approved',
            'email'  => 'dist@logistics.com',
        ]);

        $this->pharmacy = User::factory()->create([
            'role'   => 'pharmacy',
            'status' => 'approved',
            'email'  => 'rx@pharmacy.com',
        ]);
    }

    /**
     * Test admin can access dashboard and view the 16 KPIs and 8 graph containers.
     */
    public function test_admin_can_access_dashboard_and_render_all_components(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Authority Command Center');
        $response->assertSee('National Pharmaceutical Regulatory Indicators');
        $response->assertSee('Graph 1: Supply Chain Activity');
        $response->assertSee('Graph 2: Batch Status Distribution');
        $response->assertSee('Graph 3: Organization Verification');
        $response->assertSee('Graph 4: Production Volume');
        $response->assertSee('Graph 5: Recall Analytics');
        $response->assertSee('Graph 6: Expiry Horizon Monitoring');
        $response->assertSee('Graph 7: Organization', false);
        $response->assertSee('Graph 8: Shipment Logistics Performance');
        $response->assertSee('chartSupplyChain');
        $response->assertSee('chartBatchStatus');
        $response->assertSee('chartOrgStatus');
        $response->assertSee('chartProduction');
        $response->assertSee('chartRecalls');
        $response->assertSee('chartExpiry');
        $response->assertSee('chartUserTrends');
        $response->assertSee('chartShipments');
    }

    /**
     * Test non-admin roles and unauthenticated users cannot access analytics endpoint.
     */
    public function test_rbac_strictly_blocks_non_admin_from_analytics(): void
    {
        // 1. Guest -> redirected to login
        $guestResp = $this->get(route('admin.analytics.data'));
        $guestResp->assertRedirect(route('login'));

        // 2. Manufacturer -> 403 Forbidden
        $mfgResp = $this->actingAs($this->manufacturer)->get(route('admin.analytics.data'));
        $mfgResp->assertStatus(403);

        // 3. Distributor -> 403 Forbidden
        $distResp = $this->actingAs($this->distributor)->get(route('admin.analytics.data'));
        $distResp->assertStatus(403);

        // 4. Pharmacy -> 403 Forbidden
        $pharmResp = $this->actingAs($this->pharmacy)->get(route('admin.analytics.data'));
        $pharmResp->assertStatus(403);
    }

    /**
     * Test admin can query JSON analytics endpoint and receive structured telemetry.
     */
    public function test_admin_can_retrieve_json_analytics_data(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('admin.analytics.data', ['period' => '30d']));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'range' => ['period', 'label', 'start_date', 'end_date'],
            'kpis'  => [
                '*' => ['id', 'title', 'value', 'period_text', 'icon', 'color', 'status', 'url', 'is_snapshot']
            ],
            'graphs' => [
                'supply_chain_activity'   => ['type', 'labels', 'datasets'],
                'batch_status'            => ['type', 'labels', 'datasets', 'total'],
                'organization_status'     => ['type', 'labels', 'datasets', 'total'],
                'production_analytics'    => ['type', 'labels', 'datasets'],
                'recall_analytics'        => ['type', 'labels', 'datasets'],
                'expiry_monitoring'       => ['type', 'labels', 'datasets'],
                'user_registration_trends'=> ['type', 'labels', 'datasets'],
                'shipment_performance'    => ['type', 'labels', 'datasets', 'total'],
            ]
        ]);

        $data = $response->json();
        $this->assertCount(16, $data['kpis']);
    }

    /**
     * Test analytics KPI calculations match actual database records.
     */
    public function test_kpi_calculations_reflect_exact_database_records(): void
    {
        // Seed test data
        $product = Product::create([
            'user_id'              => $this->manufacturer->id,
            'product_name'         => 'Paracetamol Forte 500mg',
            'generic_name'         => 'Paracetamol',
            'category'             => 'Analgesics',
            'dosage_form'          => 'Tablet',
            'strength'             => '500mg',
            'unit_of_measurement'  => 'Boxes',
            'status'               => 'active',
        ]);

        $activeBatch = ProductBatch::create([
            'product_id'          => $product->id,
            'user_id'             => $this->manufacturer->id,
            'batch_number'        => 'LOT-ACT-001',
            'gtin'                => '08901234567890',
            'manufacturing_date'  => Carbon::now()->subMonths(2),
            'expiry_date'         => Carbon::now()->addMonths(12),
            'quantity'            => 5000,
            'quantity_reserved'   => 0,
            'unit_of_measurement' => 'Boxes',
            'status'              => 'active',
            'released_at'         => Carbon::now()->subMonths(2),
        ]);

        $quarantineBatch = ProductBatch::create([
            'product_id'          => $product->id,
            'user_id'             => $this->manufacturer->id,
            'batch_number'        => 'LOT-QC-002',
            'gtin'                => '08901234567891',
            'manufacturing_date'  => Carbon::now()->subDays(5),
            'expiry_date'         => Carbon::now()->addMonths(18),
            'quantity'            => 3000,
            'quantity_reserved'   => 0,
            'unit_of_measurement' => 'Boxes',
            'status'              => 'quarantined',
            'released_at'         => null,
        ]);

        $recalledBatch = ProductBatch::create([
            'product_id'          => $product->id,
            'user_id'             => $this->manufacturer->id,
            'batch_number'        => 'LOT-REC-003',
            'gtin'                => '08901234567892',
            'manufacturing_date'  => Carbon::now()->subMonths(6),
            'expiry_date'         => Carbon::now()->addMonths(6),
            'quantity'            => 1000,
            'quantity_reserved'   => 0,
            'unit_of_measurement' => 'Boxes',
            'status'              => 'recalled',
            'recalled_at'         => Carbon::now()->subDays(2),
            'recall_reason'       => 'Packaging seal failure',
        ]);

        $recall = Recall::create([
            'recall_number'          => 'REC-2026-001',
            'user_id'                => $this->manufacturer->id,
            'product_id'             => $product->id,
            'product_batch_id'       => $recalledBatch->id,
            'title'                  => 'Seal Compromise Recall',
            'recall_class'           => 'Class II',
            'recall_reason_category' => 'Packaging Defect',
            'reason_description'     => 'Moisture ingress risk',
            'action_required'        => 'Quarantine and return',
            'affected_quantity'      => 1000,
            'returned_quantity'      => 450,
            'quarantined_quantity'   => 550,
            'status'                 => 'active',
            'initiated_at'           => Carbon::now()->subDays(2),
        ]);

        $order = Order::create([
            'order_number'            => 'ORD-2026-001',
            'manufacturer_id'         => $this->manufacturer->id,
            'distributor_id'          => $this->distributor->id,
            'distributor_name'        => 'Prime Logistics',
            'distributor_email'       => 'dist@logistics.com',
            'shipping_address'        => 'Warehouse Hub 4',
            'order_date'              => Carbon::now()->subDays(3),
            'requested_delivery_date' => Carbon::now()->addDays(4),
            'total_amount'            => 12500.00,
            'status'                  => 'approved',
            'approved_at'             => Carbon::now()->subDays(2),
        ]);

        $shipment = Shipment::create([
            'tracking_number'     => 'TRK-2026-9999',
            'sender_id'           => $this->manufacturer->id,
            'receiver_id'         => $this->distributor->id,
            'receiver_name'       => 'Prime Logistics',
            'batch_id'            => $activeBatch->id,
            'product_name'        => 'Paracetamol Forte 500mg',
            'quantity'            => 2000,
            'origin_address'      => 'Plant Alpha',
            'destination_address' => 'Central Hub',
            'status'              => 'in_transit',
            'dispatched_at'       => Carbon::now()->subDay(),
        ]);

        $verificationAlert = VerificationLog::create([
            'batch_id'         => $recalledBatch->id,
            'serial_number'    => 'SN-FAKE-001',
            'product_name'     => 'Paracetamol Forte 500mg',
            'scanned_by_type'  => 'consumer',
            'location_city'    => 'New York',
            'location_country' => 'USA',
            'result'           => 'counterfeit',
            'risk_score'       => 95,
            'alert_message'    => 'Invalid cryptographic signature',
            'resolved'         => false,
        ]);

        // Request analytics via JSON
        $response = $this->actingAs($this->admin)->getJson(route('admin.analytics.data'));
        $response->assertStatus(200);

        $kpis = collect($response->json('kpis'))->keyBy('id');

        $this->assertEquals(1, $kpis['total_medicines']['value']);
        $this->assertEquals(1, $kpis['active_batches']['value']);
        $this->assertEquals(1, $kpis['pending_qc_batches']['value']);
        $this->assertEquals(1, $kpis['recalled_batches']['value']);
        $this->assertEquals(1, $kpis['active_recalls']['value']);
        $this->assertEquals(1, $kpis['total_orders']['value']);
        $this->assertEquals(1, $kpis['total_shipments']['value']);
        $this->assertGreaterThanOrEqual(1, $kpis['suspicious_activities']['value']);
    }

    /**
     * Test date range filters (7d, 30d, 90d, year, custom).
     */
    public function test_date_range_filters_and_custom_boundaries(): void
    {
        // 7 Days filter
        $resp7d = $this->actingAs($this->admin)->getJson(route('admin.analytics.data', ['period' => '7d']));
        $resp7d->assertStatus(200);
        $this->assertEquals('7d', $resp7d->json('range.period'));
        $this->assertEquals('Last 7 Days', $resp7d->json('range.label'));

        // 90 Days filter
        $resp90d = $this->actingAs($this->admin)->getJson(route('admin.analytics.data', ['period' => '90d']));
        $resp90d->assertStatus(200);
        $this->assertEquals('90d', $resp90d->json('range.period'));
        $this->assertEquals('Last 90 Days', $resp90d->json('range.label'));

        // This Year filter
        $respYear = $this->actingAs($this->admin)->getJson(route('admin.analytics.data', ['period' => 'year']));
        $respYear->assertStatus(200);
        $this->assertEquals('year', $respYear->json('range.period'));

        // Custom Date Range filter
        $customStart = Carbon::now()->subDays(15)->format('Y-m-d');
        $customEnd = Carbon::now()->format('Y-m-d');
        $respCustom = $this->actingAs($this->admin)->getJson(route('admin.analytics.data', [
            'period'     => 'custom',
            'start_date' => $customStart,
            'end_date'   => $customEnd,
        ]));
        $respCustom->assertStatus(200);
        $this->assertEquals('custom', $respCustom->json('range.period'));
        $this->assertEquals($customStart, $respCustom->json('range.start_date'));
        $this->assertEquals($customEnd, $respCustom->json('range.end_date'));

        // Invalid Custom Date Range (end < start) gracefully fallbacks to 30d
        $respInvalid = $this->actingAs($this->admin)->getJson(route('admin.analytics.data', [
            'period'     => 'custom',
            'start_date' => '2026-11-20',
            'end_date'   => '2026-11-01',
        ]));
        $respInvalid->assertStatus(200);
        $this->assertEquals('30d', $respInvalid->json('range.period'));
    }

    /**
     * Test expiry monitoring buckets are strictly mutually exclusive.
     */
    public function test_expiry_monitoring_mutually_exclusive_categories(): void
    {
        $product = Product::create([
            'user_id'              => $this->manufacturer->id,
            'product_name'         => 'Amoxicillin 250mg',
            'generic_name'         => 'Amoxicillin',
            'category'             => 'Antibiotics',
            'dosage_form'          => 'Capsule',
            'strength'             => '250mg',
            'unit_of_measurement'  => 'Boxes',
            'status'               => 'active',
        ]);

        $now = Carbon::now();

        // 1. Expired batch
        ProductBatch::create([
            'product_id' => $product->id, 'user_id' => $this->manufacturer->id,
            'batch_number' => 'LOT-EXP-01', 'gtin' => '08909999999991',
            'manufacturing_date' => $now->copy()->subYears(2),
            'expiry_date' => $now->copy()->subDays(5),
            'quantity' => 100, 'quantity_reserved' => 0, 'unit_of_measurement' => 'Boxes', 'status' => 'expired',
        ]);

        // 2. Expiring in 15 days (<30d)
        ProductBatch::create([
            'product_id' => $product->id, 'user_id' => $this->manufacturer->id,
            'batch_number' => 'LOT-EXP-15', 'gtin' => '08909999999992',
            'manufacturing_date' => $now->copy()->subMonths(11),
            'expiry_date' => $now->copy()->addDays(15),
            'quantity' => 100, 'quantity_reserved' => 0, 'unit_of_measurement' => 'Boxes', 'status' => 'active',
        ]);

        // 3. Expiring in 45 days (31-60d)
        ProductBatch::create([
            'product_id' => $product->id, 'user_id' => $this->manufacturer->id,
            'batch_number' => 'LOT-EXP-45', 'gtin' => '08909999999993',
            'manufacturing_date' => $now->copy()->subMonths(10),
            'expiry_date' => $now->copy()->addDays(45),
            'quantity' => 100, 'quantity_reserved' => 0, 'unit_of_measurement' => 'Boxes', 'status' => 'active',
        ]);

        // 4. Expiring in 75 days (61-90d)
        ProductBatch::create([
            'product_id' => $product->id, 'user_id' => $this->manufacturer->id,
            'batch_number' => 'LOT-EXP-75', 'gtin' => '08909999999994',
            'manufacturing_date' => $now->copy()->subMonths(9),
            'expiry_date' => $now->copy()->addDays(75),
            'quantity' => 100, 'quantity_reserved' => 0, 'unit_of_measurement' => 'Boxes', 'status' => 'active',
        ]);

        // 5. Safe batch (>90d)
        ProductBatch::create([
            'product_id' => $product->id, 'user_id' => $this->manufacturer->id,
            'batch_number' => 'LOT-EXP-SAFE', 'gtin' => '08909999999995',
            'manufacturing_date' => $now->copy()->subMonths(1),
            'expiry_date' => $now->copy()->addMonths(12),
            'quantity' => 100, 'quantity_reserved' => 0, 'unit_of_measurement' => 'Boxes', 'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin)->getJson(route('admin.analytics.data'));
        $response->assertStatus(200);

        $expiryGraph = $response->json('graphs.expiry_monitoring');
        $counts = $expiryGraph['datasets'][0]['data'];

        // Should have exactly 1 in each of the 5 mutually exclusive buckets
        $this->assertEquals(1, $counts[0], 'Expired count');
        $this->assertEquals(1, $counts[1], '1-30d count');
        $this->assertEquals(1, $counts[2], '31-60d count');
        $this->assertEquals(1, $counts[3], '61-90d count');
        $this->assertEquals(1, $counts[4], '>90d safe count');
        $this->assertEquals(5, array_sum($counts), 'Total batches in chart should match total created batches without double counting');
    }
}
