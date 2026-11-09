<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\RawMaterial;
use App\Models\ProductionPlan;
use App\Models\ProductionPlanItem;
use App\Models\ProductionRecord;
use App\Models\QualityTest;
use App\Models\StockReservation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shipment;
use App\Models\Recall;
use App\Models\RecallReturn;
use App\Models\ManufacturerProfile;
use App\Models\DistributorProfile;
use Carbon\Carbon;

class ManufacturerPanelFunctionalityTest extends TestCase
{
    use RefreshDatabase;

    protected User $manufacturer;
    protected User $distributor;

    protected function setUp(): void
    {
        parent::setUp();

        // Create Manufacturer User
        $this->manufacturer = User::create([
            'name' => 'AstraGen Pharma',
            'first_name' => 'AstraGen',
            'last_name' => 'Pharma',
            'email' => 'mfg@astragen.com',
            'password' => bcrypt('Password@123'),
            'role' => 'manufacturer',
            'status' => 'approved',
            'phone' => '+1555123456',
        ]);

        ManufacturerProfile::create([
            'user_id' => $this->manufacturer->id,
            'company_name' => 'AstraGen Pharmaceuticals Ltd',
            'license_number' => 'MFG-LIC-998877',
            'registration_number' => 'REG-US-7788',
            'address' => '100 Biopark Drive',
            'city' => 'Boston',
            'state' => 'MA',
            'pin_code' => '02115',
        ]);

        // Create Distributor User
        $this->distributor = User::create([
            'name' => 'Apex Healthcare Logistics',
            'first_name' => 'Apex',
            'last_name' => 'Logistics',
            'email' => 'dist@apexlogistics.com',
            'password' => bcrypt('Password@123'),
            'role' => 'distributor_pharmacy',
            'status' => 'approved',
            'phone' => '+1555987654',
        ]);

        DistributorProfile::create([
            'user_id' => $this->distributor->id,
            'organization_name' => 'Apex Healthcare Logistics',
            'organization_type' => 'distributor',
            'license_number' => 'DIST-LIC-4455',
            'address' => '500 Logistics Way',
            'city' => 'Chicago',
            'state' => 'IL',
            'pin_code' => '60601',
        ]);
    }

    protected function makeProduct(array $attributes = []): Product
    {
        return Product::create(array_merge([
            'user_id' => $this->manufacturer->id,
            'product_name' => 'Standard Medicine ' . rand(100, 999),
            'generic_name' => 'Generic Active Molecule',
            'brand_name' => 'BrandMed',
            'dosage_form' => 'Tablet',
            'strength' => '500mg',
            'unit_of_measurement' => 'Boxes',
            'category' => 'Antibiotic',
            'classification' => 'Prescription (Rx)',
            'status' => 'active',
            'registration_number' => 'REG-' . rand(10000, 99999),
        ], $attributes));
    }

    /**
     * 17. Company - Manage Company Profile
     */
    public function test_17_company_manage_company_profile(): void
    {
        // View profile page
        $viewResp = $this->actingAs($this->manufacturer)->get(route('manufacturer.profile'));
        $viewResp->assertStatus(200);
        $viewResp->assertSee('AstraGen Pharmaceuticals');

        // Update company profile
        $updateResp = $this->actingAs($this->manufacturer)->post(route('manufacturer.profile.update'), [
            'company_name' => 'AstraGen Global Therapeutics',
            'registration_number' => 'REG-US-7788-UPDATED',
            'license_number' => 'MFG-LIC-998877',
            'address' => '102 Biopark Parkway',
            'city' => 'Cambridge',
            'state' => 'MA',
            'pin_code' => '02142',
            'official_email' => 'compliance@astragen.com',
        ]);

        $updateResp->assertRedirect();
        $this->assertDatabaseHas('manufacturer_profiles', [
            'user_id' => $this->manufacturer->id,
            'company_name' => 'AstraGen Global Therapeutics',
            'registration_number' => 'REG-US-7788-UPDATED',
        ]);
    }

    /**
     * 18. Products - Add Medicine
     */
    public function test_18_products_add_medicine(): void
    {
        $response = $this->actingAs($this->manufacturer)->post(route('manufacturer.products.store'), [
            'product_name' => 'Metformin HCl 500mg Extended Release',
            'generic_name' => 'Metformin Hydrochloride',
            'brand_name' => 'GlucoCare XR',
            'dosage_form' => 'Tablet',
            'strength' => '500mg',
            'unit_of_measurement' => 'Boxes',
            'category' => 'Antidiabetic',
            'classification' => 'Prescription (Rx)',
            'storage_conditions' => 'Store below 25°C',
            'shelf_life' => '24 Months',
            'status' => 'active',
            'regulatory_approval_number' => 'FDA-NDA-021444',
            'registration_number' => 'REG-MET-2026',
        ]);

        $response->assertRedirect(route('manufacturer.products.index'));

        $this->assertDatabaseHas('products', [
            'user_id' => $this->manufacturer->id,
            'product_name' => 'Metformin HCl 500mg Extended Release',
            'generic_name' => 'Metformin Hydrochloride',
            'brand_name' => 'GlucoCare XR',
        ]);
    }

    /**
     * 19. Products - Edit Medicine
     */
    public function test_19_products_edit_medicine(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Atorvastatin 20mg',
            'generic_name' => 'Atorvastatin Calcium',
            'strength' => '20mg',
            'category' => 'Cardiovascular',
        ]);

        $editViewResp = $this->actingAs($this->manufacturer)->get(route('manufacturer.products.edit', $product->id));
        $editViewResp->assertStatus(200);
        $editViewResp->assertSee('Atorvastatin 20mg');

        $updateResp = $this->actingAs($this->manufacturer)->put(route('manufacturer.products.update', $product->id), [
            'product_name' => 'Atorvastatin 40mg Double Strength',
            'generic_name' => 'Atorvastatin Calcium',
            'brand_name' => 'LipidGuard Forte',
            'dosage_form' => 'Tablet',
            'strength' => '40mg',
            'unit_of_measurement' => 'Boxes',
            'category' => 'Cardiovascular',
            'classification' => 'Prescription (Rx)',
            'status' => 'active',
            'registration_number' => 'REG-ATO-001-REV',
        ]);

        $updateResp->assertRedirect(route('manufacturer.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'product_name' => 'Atorvastatin 40mg Double Strength',
            'strength' => '40mg',
        ]);
    }

    /**
     * 20. Products - View Medicines
     */
    public function test_20_products_view_medicines(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Ciprofloxacin 500mg Tablets',
            'generic_name' => 'Ciprofloxacin Hydrochloride',
            'brand_name' => 'CiproSafe',
        ]);

        $indexResp = $this->actingAs($this->manufacturer)->get(route('manufacturer.products.index'));
        $indexResp->assertStatus(200);
        $indexResp->assertSee('Ciprofloxacin 500mg Tablets');
        $indexResp->assertSee('CiproSafe');

        $showResp = $this->actingAs($this->manufacturer)->get(route('manufacturer.products.show', $product->id));
        $showResp->assertStatus(200);
        $showResp->assertSee('Ciprofloxacin 500mg Tablets');
    }

    /**
     * 21. Production - Plan Production
     */
    public function test_21_production_plan_production(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Azithromycin 500mg Tablets',
        ]);

        $rawMaterial = RawMaterial::create([
            'user_id' => $this->manufacturer->id,
            'material_name' => 'Azithromycin Active Substance',
            'material_code' => 'API-AZI-01',
            'lot_number' => 'LOT-AZI-9988',
            'quantity_received' => 500.0,
            'quantity_available' => 500.0,
            'current_stock' => 500.0,
            'received_date' => Carbon::now()->subMonths(1)->toDateString(),
            'expiry_date' => Carbon::now()->addYears(2)->toDateString(),
            'category' => 'Active Pharmaceutical Ingredient (API)',
            'supplier_name' => 'PharmaChem Global',
            'unit' => 'kg',
            'unit_of_measurement' => 'kg',
            'status' => 'available',
        ]);

        $createResp = $this->actingAs($this->manufacturer)->post(route('manufacturer.production-plans.store'), [
            'plan_code' => 'PP-2026-AZI-001',
            'product_id' => $product->id,
            'planned_quantity' => 20000,
            'unit_of_measurement' => 'Boxes',
            'planned_start_date' => Carbon::now()->addDays(2)->toDateString(),
            'planned_end_date' => Carbon::now()->addDays(7)->toDateString(),
            'priority' => 'high',
            'status' => 'scheduled',
            'notes' => 'Q4 Antibiotic Strategic Reserve Batch Plan',
            'raw_materials' => [
                [
                    'id' => $rawMaterial->id,
                    'qty' => 50.0,
                    'unit' => 'kg',
                ]
            ]
        ]);

        $createResp->assertRedirect();

        $this->assertDatabaseHas('production_plans', [
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'planned_quantity' => 20000,
        ]);
    }

    /**
     * 22. Production - Record Production
     */
    public function test_22_production_record_production(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Omeprazole 20mg Capsules',
        ]);

        $plan = ProductionPlan::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'plan_code' => 'PLAN-' . rand(1000, 9999),
            'planned_quantity' => 10000,
            'target_quantity' => 10000,
            'planned_start_date' => Carbon::now()->subDays(2)->toDateString(),
            'planned_end_date' => Carbon::now()->addDays(5)->toDateString(),
            'unit_of_measurement' => 'Boxes',
            'status' => 'in_progress',
        ]);

        $recordResp = $this->actingAs($this->manufacturer)->post(route('manufacturer.production-records.store'), [
            'record_code' => 'PR-2026-OME-001',
            'production_plan_id' => $plan->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-OME-2026-X1',
            'quantity_produced' => 9950,
            'unit_of_measurement' => 'Boxes',
            'manufacturing_date' => Carbon::now()->subDays(1)->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(24)->toDateString(),
            'supervisor_name' => 'Dr. Lisa Hayes, Chief Pharmacist',
            'quality_status' => 'pending_qa',
        ]);

        $recordResp->assertRedirect();

        $this->assertDatabaseHas('production_records', [
            'user_id' => $this->manufacturer->id,
            'batch_number' => 'BAT-OME-2026-X1',
            'quantity_produced' => 9950,
        ]);
    }

    /**
     * 23. Batches - Create Batch
     */
    public function test_23_batches_create_batch(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Levofloxacin 500mg',
        ]);

        $response = $this->actingAs($this->manufacturer)->post(route('manufacturer.batches.store'), [
            'product_id' => $product->id,
            'batch_number' => 'BAT-LEVO-9922',
            'gtin' => '0108901234567890',
            'manufacturing_date' => Carbon::now()->toDateString(),
            'expiry_date' => Carbon::now()->addYears(2)->toDateString(),
            'quantity' => 15000,
            'unit_of_measurement' => 'Boxes',
            'status' => 'active',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('product_batches', [
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-LEVO-9922',
            'gtin' => '0108901234567890',
            'quantity' => 15000,
        ]);
    }

    /**
     * 24. Batches - Set Expiry
     */
    public function test_24_batches_set_expiry(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Pantoprazole 40mg',
        ]);

        $batch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-PANTO-110',
            'gtin' => '01089000000001',
            'manufacturing_date' => Carbon::now()->subMonths(6)->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(18)->toDateString(),
            'quantity' => 8000,
            'unit_of_measurement' => 'Boxes',
            'status' => 'active',
        ]);

        $newExpiry = Carbon::now()->addMonths(36)->toDateString();

        $response = $this->actingAs($this->manufacturer)->post(route('manufacturer.batches.set-expiry', $batch->id), [
            'expiry_date' => $newExpiry,
            'expiry_reason' => 'Extended 36-month stability study approved by QA committee.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('product_batches', [
            'id' => $batch->id,
            'expiry_date' => $newExpiry . ' 00:00:00',
        ]);
    }

    /**
     * 25. Quality - Record Quality Test
     */
    public function test_25_quality_record_quality_test(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Doxycycline 100mg',
        ]);

        $batch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-DOXY-330',
            'gtin' => '01089000000330',
            'manufacturing_date' => Carbon::now()->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(24)->toDateString(),
            'quantity' => 5000,
            'unit_of_measurement' => 'Boxes',
            'status' => 'quarantined',
        ]);

        $response = $this->actingAs($this->manufacturer)->post(route('manufacturer.quality.store'), [
            'test_code' => 'QC-TEST-DOXY-001',
            'product_batch_id' => $batch->id,
            'test_type' => 'Dissolution & Assay Analysis',
            'analyst_name' => 'Analytical Chemist J. Doe',
            'tested_at' => Carbon::now()->toDateString(),
            'test_result' => 'passed',
            'remarks' => 'Batch exceeds pharmacopeial purity criteria.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('quality_tests', [
            'user_id' => $this->manufacturer->id,
            'product_batch_id' => $batch->id,
            'test_result' => 'passed',
        ]);
    }

    /**
     * 26. Quality - Release Batch
     */
    public function test_26_quality_release_batch(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Ibuprofen 400mg',
        ]);

        $batch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-IBU-400',
            'gtin' => '01089000000400',
            'manufacturing_date' => Carbon::now()->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(24)->toDateString(),
            'quantity' => 12000,
            'unit_of_measurement' => 'Boxes',
            'status' => 'quarantined',
        ]);

        $response = $this->actingAs($this->manufacturer)->post(route('manufacturer.quality.release', $batch->id), [
            'qa_officer' => 'Dr. Lisa Hayes',
            'release_notes' => 'Batch passed all microbiological and assay tests.',
        ]);
        $response->assertRedirect();

        $this->assertDatabaseHas('product_batches', [
            'id' => $batch->id,
            'status' => 'active',
        ]);
    }

    /**
     * 27. Quality - Hold Batch
     */
    public function test_27_quality_hold_batch(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Cetirizine 10mg',
        ]);

        $batch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-CET-10',
            'gtin' => '01089000000010',
            'manufacturing_date' => Carbon::now()->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(24)->toDateString(),
            'quantity' => 6000,
            'unit_of_measurement' => 'Boxes',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->manufacturer)->post(route('manufacturer.quality.hold', $batch->id), [
            'hold_reason' => 'Investigating raw material certificate variance.',
            'qa_officer' => 'Dr. Robert QA Lead',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('product_batches', [
            'id' => $batch->id,
            'status' => 'quarantined',
        ]);
    }

    /**
     * 28. QR / Serial - Generate QR
     */
    public function test_28_qr_serial_generate_qr(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Amlodipine 5mg',
        ]);

        // Creating batch generates automatic QR serialization token and GTIN
        $this->actingAs($this->manufacturer)->post(route('manufacturer.batches.store'), [
            'product_id' => $product->id,
            'batch_number' => 'BAT-AML-QR-01',
            'gtin' => '01089055443322',
            'manufacturing_date' => Carbon::now()->toDateString(),
            'expiry_date' => Carbon::now()->addYears(2)->toDateString(),
            'quantity' => 10000,
            'unit_of_measurement' => 'Boxes',
            'status' => 'active',
        ]);

        $batch = ProductBatch::where('batch_number', 'BAT-AML-QR-01')->first();
        $this->assertNotNull($batch->qr_code_secret);
        $this->assertEquals(32, strlen($batch->qr_code_secret));

        // View dossier where QR matrix & serialized tokens are displayed
        $response = $this->actingAs($this->manufacturer)->get(route('manufacturer.batches.show', $batch->id));
        $response->assertStatus(200);
        $response->assertSee($batch->qr_code_secret);
        $response->assertSee('01089055443322');
    }

    /**
     * 29. Inventory - View Stock
     */
    public function test_29_inventory_view_stock(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Clopidogrel 75mg',
        ]);

        ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-CLOP-001',
            'gtin' => '01089077665544',
            'manufacturing_date' => Carbon::now()->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(24)->toDateString(),
            'quantity' => 8500,
            'unit_of_measurement' => 'Boxes',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->manufacturer)->get(route('manufacturer.inventory.index'));
        $response->assertStatus(200);
        $response->assertSee('Clopidogrel 75mg');
        $response->assertSee('8,500');
    }

    /**
     * 30. Inventory - Reserve Stock
     */
    public function test_30_inventory_reserve_stock(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Salbutamol Inhaler 100mcg',
            'unit_of_measurement' => 'Units',
        ]);

        $batch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-SALB-01',
            'gtin' => '01089011223344',
            'manufacturing_date' => Carbon::now()->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(24)->toDateString(),
            'quantity' => 5000,
            'unit_of_measurement' => 'Units',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->manufacturer)->post(route('manufacturer.inventory.reserve'), [
            'inventory_type' => 'finished_batch',
            'product_batch_id' => $batch->id,
            'reserved_quantity' => 1500,
            'purpose' => 'Emergency Pandemic Distribution Reserve',
            'reserved_for' => 'Apex Healthcare Logistics',
            'reserved_by' => 'Logistics Officer',
            'notes' => 'Reserved for priority distribution',
        ]);

        $response->assertRedirect();

        $batch->refresh();
        $this->assertEquals(1500, $batch->quantity_reserved);
        $this->assertEquals(3500, $batch->free_quantity);
    }

    /**
     * 31. Orders - Receive Distributor Order
     */
    public function test_31_orders_receive_distributor_order(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Losartan 50mg',
        ]);

        $batch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-LOS-01',
            'gtin' => '01089055555555',
            'manufacturing_date' => Carbon::now()->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(24)->toDateString(),
            'quantity' => 5000,
            'unit_of_measurement' => 'Boxes',
            'status' => 'active',
        ]);

        $orderData = [
            'order_number' => 'PO-RCV-' . rand(1000, 9999),
            'distributor_type' => 'registered',
            'distributor_id' => $this->distributor->id,
            'distributor_name' => $this->distributor->name,
            'shipping_address' => '500 Logistics Way, Chicago, IL',
            'order_date' => Carbon::now()->toDateString(),
            'requested_delivery_date' => Carbon::now()->addDays(5)->toDateString(),
            'priority' => 'high',
            'items' => [
                [
                    'product_id' => $product->id,
                    'batch_id' => $batch->id,
                    'quantity' => 1000,
                    'unit_price' => 15.00,
                    'unit' => 'Boxes',
                ]
            ],
        ];

        $response = $this->actingAs($this->manufacturer)->post(route('manufacturer.orders.store'), $orderData);
        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'order_number' => $orderData['order_number'],
            'distributor_id' => $this->distributor->id,
            'status' => 'pending',
        ]);
    }

    /**
     * 32. Orders - Approve Order
     */
    public function test_32_orders_approve_order(): void
    {
        $order = Order::create([
            'manufacturer_id' => $this->manufacturer->id,
            'distributor_id' => $this->distributor->id,
            'distributor_name' => $this->distributor->name,
            'shipping_address' => '500 Logistics Way, Chicago, IL',
            'order_number' => 'PO-APPR-998',
            'order_date' => Carbon::now()->toDateString(),
            'status' => 'pending',
            'total_amount' => 25000.00,
        ]);

        $response = $this->actingAs($this->manufacturer)->post(route('manufacturer.orders.approve', $order->id), [
            'officer_name' => 'Logistics Director David',
            'expected_dispatch_date' => Carbon::now()->addDays(2)->toDateString(),
            'approval_notes' => 'Stock verified and approved for packing.',
        ]);
        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'approved',
        ]);
    }

    /**
     * 33. Shipments - Create Shipment
     */
    public function test_33_shipments_create_shipment(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Rabeprazole 20mg',
        ]);

        $batch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-RAB-01',
            'gtin' => '01089000112233',
            'manufacturing_date' => Carbon::now()->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(24)->toDateString(),
            'quantity' => 10000,
            'unit_of_measurement' => 'Boxes',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->manufacturer)->post(route('manufacturer.shipments.store'), [
            'tracking_number' => 'TRK-2026-RAB-01',
            'batch_id' => $batch->id,
            'receiver_type' => 'registered',
            'receiver_id' => $this->distributor->id,
            'receiver_name' => $this->distributor->name,
            'quantity' => 2500,
            'origin_address' => 'AstraGen Boston Plant #1',
            'destination_address' => 'Apex Chicago Central Depot',
            'carrier_name' => 'ColdChain Express Logistics',
            'dispatched_at' => Carbon::now()->format('Y-m-d\TH:i'),
            'estimated_delivery' => Carbon::now()->addDays(3)->toDateString(),
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('shipments', [
            'sender_id' => $this->manufacturer->id,
            'receiver_id' => $this->distributor->id,
            'batch_id' => $batch->id,
            'quantity' => 2500,
            'status' => 'in_transit',
        ]);
    }

    /**
     * 34. Shipments - Track Shipment
     */
    public function test_34_shipments_track_shipment(): void
    {
        $shipment = Shipment::create([
            'sender_id' => $this->manufacturer->id,
            'receiver_id' => $this->distributor->id,
            'receiver_name' => 'Apex Healthcare Logistics',
            'tracking_number' => 'TRK-2026-X9988',
            'product_name' => 'Insulin Vials 10ml',
            'quantity' => 1200,
            'origin_address' => 'Boston BioPark',
            'destination_address' => 'Chicago Medical Center',
            'carrier_name' => 'PharmaLogistics Pro',
            'status' => 'in_transit',
            'dispatched_at' => Carbon::now()->subHours(8),
        ]);

        // View shipments surveillance list
        $indexResp = $this->actingAs($this->manufacturer)->get(route('manufacturer.shipments.index'));
        $indexResp->assertStatus(200);
        $indexResp->assertSee('TRK-2026-X9988');

        // View single shipment live telemetry tracking
        $showResp = $this->actingAs($this->manufacturer)->get(route('manufacturer.shipments.show', $shipment->id));
        $showResp->assertStatus(200);
        $showResp->assertSee('TRK-2026-X9988');
        $showResp->assertSee('Chicago Medical Center');
    }

    /**
     * 35. Recalls - Create Recall
     */
    public function test_35_recalls_create_recall(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Eye Drops 10ml',
            'generic_name' => 'Carboxymethylcellulose',
            'dosage_form' => 'Drops',
            'strength' => '0.5%',
            'unit_of_measurement' => 'Bottles',
        ]);

        $batch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-EYE-999',
            'gtin' => '01089000999000',
            'manufacturing_date' => Carbon::now()->subMonths(1)->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(23)->toDateString(),
            'quantity' => 4000,
            'unit_of_measurement' => 'Bottles',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->manufacturer)->post(route('manufacturer.recalls.store'), [
            'recall_number' => 'RCL-2026-0099',
            'product_batch_id' => $batch->id,
            'title' => 'Voluntary Class II Recall for Eye Drops',
            'recall_class' => 'class_2',
            'recall_reason_category' => 'quality_defect',
            'reason_description' => 'Particulate packaging seal imperfection detected in retaining samples.',
            'action_required' => 'Quarantine all units immediately and ship returns to manufacturer.',
            'quarantine_batch' => 1,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('recalls', [
            'user_id' => $this->manufacturer->id,
            'product_batch_id' => $batch->id,
            'recall_class' => 'class_2',
        ]);

        $this->assertDatabaseHas('product_batches', [
            'id' => $batch->id,
            'status' => 'recalled',
        ]);
    }

    /**
     * 36. Recalls - Track Returned Stock
     */
    public function test_36_recalls_track_returned_stock(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Syrup Cough 100ml',
            'generic_name' => 'Dextromethorphan',
            'dosage_form' => 'Syrup',
            'strength' => '10mg/5ml',
            'unit_of_measurement' => 'Bottles',
        ]);

        $batch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-SYR-55',
            'gtin' => '01089000555555',
            'manufacturing_date' => Carbon::now()->subMonths(2)->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(22)->toDateString(),
            'quantity' => 3000,
            'unit_of_measurement' => 'Bottles',
            'status' => 'recalled',
        ]);

        $recall = Recall::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'product_batch_id' => $batch->id,
            'recall_number' => 'REC-2026-001',
            'title' => 'Emergency Cough Syrup Recall',
            'recall_class' => 'class_1',
            'recall_reason_category' => 'contamination',
            'reason_description' => 'Trace particulate matter.',
            'affected_quantity' => 3000,
            'status' => 'in_progress',
        ]);

        // Record returned stock intake
        $returnResp = $this->actingAs($this->manufacturer)->post(route('manufacturer.recalls.returns.store', $recall->id), [
            'return_reference' => 'RET-2026-001',
            'return_source_type' => 'distributor',
            'returned_by_user_id' => $this->distributor->id,
            'source_name' => $this->distributor->name,
            'source_location' => 'Midwest Regional Depot',
            'quantity_returned' => 450,
            'disposition_status' => 'in_quarantine',
            'lot_condition' => 'sealed',
            'inspection_notes' => 'Received from Midwest regional depot.',
            'received_at' => Carbon::now()->format('Y-m-d\TH:i'),
            'received_by_officer' => 'Inspector Mark QA',
        ]);

        $returnResp->assertRedirect();

        $this->assertDatabaseHas('recall_returns', [
            'recall_id' => $recall->id,
            'quantity_returned' => 450,
            'disposition_status' => 'in_quarantine',
        ]);
    }

    /**
     * 37. Alerts - Expiry Alerts
     */
    public function test_37_alerts_expiry_alerts(): void
    {
        $product = $this->makeProduct([
            'product_name' => 'Short Expiry Antiseptic',
            'generic_name' => 'Chlorhexidine',
            'dosage_form' => 'Solution',
            'strength' => '2%',
            'unit_of_measurement' => 'Bottles',
        ]);

        $expiringBatch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-EXP-001',
            'gtin' => '01089000111999',
            'manufacturing_date' => Carbon::now()->subMonths(23)->toDateString(),
            'expiry_date' => Carbon::now()->addDays(20)->toDateString(), // Near expiry (<90d)
            'quantity' => 1200,
            'unit_of_measurement' => 'Bottles',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->manufacturer)->get(route('manufacturer.alerts.expiry'));
        $response->assertStatus(200);
        $response->assertSee('BAT-EXP-001');
        $response->assertSee('Short Expiry Antiseptic');

        // Quarantine batch directly from Expiry Alert Center
        $quarantineResp = $this->actingAs($this->manufacturer)->post(route('manufacturer.alerts.batches.quarantine', $expiringBatch->id));
        $quarantineResp->assertRedirect();

        $this->assertDatabaseHas('product_batches', [
            'id' => $expiringBatch->id,
            'status' => 'quarantined',
        ]);
    }

    /**
     * 38. Reports - Production Report
     */
    public function test_38_reports_production_report(): void
    {
        // View production report
        $response = $this->actingAs($this->manufacturer)->get(route('manufacturer.reports.production'));
        $response->assertStatus(200);

        // Export production report CSV
        $exportResp = $this->actingAs($this->manufacturer)->get(route('manufacturer.reports.production.export'));
        $exportResp->assertStatus(200);
        $exportResp->assertHeader('Content-Disposition');
    }

    /**
     * 39. Reports - Inventory Report
     */
    public function test_39_reports_inventory_report(): void
    {
        // View inventory report
        $response = $this->actingAs($this->manufacturer)->get(route('manufacturer.reports.inventory'));
        $response->assertStatus(200);

        // Export inventory report CSV
        $exportResp = $this->actingAs($this->manufacturer)->get(route('manufacturer.reports.inventory.export'));
        $exportResp->assertStatus(200);
        $exportResp->assertHeader('Content-Disposition');
    }
}
