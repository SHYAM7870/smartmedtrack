<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\DistributorInventory;
use App\Models\DistributorProfile;
use App\Models\ManufacturerProfile;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PharmacyInventory;
use App\Models\PharmacyOrder;
use App\Models\PharmacyOrderItem;
use App\Models\PharmacySale;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductionPlan;
use App\Models\ProductionRecord;
use App\Models\QualityTest;
use App\Models\Recall;
use App\Models\Shipment;
use App\Models\StockReservation;
use App\Models\User;
use App\Models\VerificationLog;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EndToEndWorkflowsMasterTest extends TestCase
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

        // Admin User
        $this->admin = User::create([
            'name' => 'Dr. Eleanor Vance',
            'first_name' => 'Eleanor',
            'last_name' => 'Vance',
            'email' => 'admin@fda-regulator.gov',
            'password' => bcrypt('Admin@123456'),
            'role' => 'admin',
            'status' => 'approved',
            'phone' => '+12025550199',
        ]);

        // Manufacturer User
        $this->manufacturer = User::create([
            'name' => 'Novartis Plant Lead',
            'first_name' => 'Novartis',
            'last_name' => 'Lead',
            'email' => 'mfg@novartis-pharma.com',
            'password' => bcrypt('Mfg@123456'),
            'role' => 'manufacturer',
            'status' => 'approved',
            'phone' => '+16175550144',
        ]);

        ManufacturerProfile::create([
            'user_id' => $this->manufacturer->id,
            'company_name' => 'Novartis Biologicals LLC',
            'license_number' => 'FDA-MFG-99881',
            'registration_number' => 'REG-BIO-4412',
            'address' => '500 Tech Square',
            'city' => 'Cambridge',
            'state' => 'MA',
            'pin_code' => '02139',
        ]);

        // Distributor User
        $this->distributor = User::create([
            'name' => 'McKesson Hub Manager',
            'first_name' => 'McKesson',
            'last_name' => 'Hub',
            'email' => 'dist@mckesson-logistics.com',
            'password' => bcrypt('Dist@123456'),
            'role' => 'distributor_pharmacy',
            'status' => 'approved',
            'phone' => '+13125550188',
        ]);

        DistributorProfile::create([
            'user_id' => $this->distributor->id,
            'organization_name' => 'McKesson Distribution Hub East',
            'organization_type' => 'distributor',
            'license_number' => 'DIST-LIC-7788',
            'registration_number' => 'REG-DIST-991',
            'address' => '1200 Logistics Parkway',
            'city' => 'Chicago',
            'state' => 'IL',
            'pin_code' => '60607',
        ]);

        // Pharmacy User
        $this->pharmacy = User::create([
            'name' => 'Walgreens Dispensary Lead',
            'first_name' => 'Walgreens',
            'last_name' => 'Dispensary',
            'email' => 'rx@walgreens-dispensary.com',
            'password' => bcrypt('Pharm@123456'),
            'role' => 'pharmacy',
            'status' => 'approved',
            'phone' => '+12125550177',
        ]);

        DistributorProfile::create([
            'user_id' => $this->pharmacy->id,
            'organization_name' => 'Walgreens Community Pharmacy #4102',
            'organization_type' => 'pharmacy',
            'license_number' => 'PHARM-LIC-3321',
            'registration_number' => 'REG-RX-882',
            'address' => '350 Fifth Avenue',
            'city' => 'New York',
            'state' => 'NY',
            'pin_code' => '10118',
        ]);
    }

    /**
     * WORKFLOW 1: Manufacturer to Distributor Full Lifecycle
     */
    public function test_workflow_1_manufacturer_to_distributor(): void
    {
        // 1. Manufacturer creates medicine
        $productResp = $this->actingAs($this->manufacturer)->post(route('manufacturer.products.store'), [
            'product_name' => 'Amoxicillin Trihydrate 500mg',
            'generic_name' => 'Amoxicillin',
            'dosage_form' => 'Capsule',
            'strength' => '500mg',
            'unit_of_measurement' => 'Boxes',
            'category' => 'Antibiotics',
            'classification' => 'Prescription (Rx)',
            'status' => 'active',
            'registration_number' => 'FDA-NDC-55112-99',
        ]);
        $productResp->assertRedirect();
        $product = Product::where('user_id', $this->manufacturer->id)->where('product_name', 'Amoxicillin Trihydrate 500mg')->firstOrFail();

        // 2. Manufacturer plans production
        $planResp = $this->actingAs($this->manufacturer)->post(route('manufacturer.production-plans.store'), [
            'plan_code' => 'PLAN-2026-AMX-01',
            'product_id' => $product->id,
            'planned_quantity' => 10000,
            'unit_of_measurement' => 'Boxes',
            'planned_start_date' => Carbon::now()->subDays(5)->toDateString(),
            'planned_end_date' => Carbon::now()->toDateString(),
            'priority' => 'high',
            'supervisor_name' => 'Dr. Robert Jenkins',
            'status' => 'completed',
        ]);
        $planResp->assertRedirect();
        $plan = ProductionPlan::where('plan_code', 'PLAN-2026-AMX-01')->firstOrFail();

        // 3. Manufacturer records production & 4. Creates batch
        $batch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $product->id,
            'batch_number' => 'BAT-AMX-2026-001',
            'gtin' => '01003664720000001726053110BAT001',
            'manufacturing_date' => Carbon::now()->subDays(2)->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(24)->toDateString(),
            'quantity' => 10000,
            'quantity_reserved' => 0,
            'unit_of_measurement' => 'Boxes',
            'status' => 'quarantined',
            'qr_code_secret' => 'AMX-SEC-KEY-9988776655',
        ]);

        $recordResp = $this->actingAs($this->manufacturer)->post(route('manufacturer.production-records.store'), [
            'record_code' => 'REC-2026-AMX-01',
            'production_plan_id' => $plan->id,
            'product_id' => $product->id,
            'batch_number' => $batch->batch_number,
            'quantity_produced' => 10000,
            'unit_of_measurement' => 'Boxes',
            'manufacturing_date' => Carbon::now()->subDays(2)->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(24)->toDateString(),
            'operator_name' => 'Dr. Robert Jenkins',
            'quality_status' => 'pending_qa',
        ]);
        $recordResp->assertRedirect();

        // 5. Manufacturer records quality testing
        $qcResp = $this->actingAs($this->manufacturer)->post(route('manufacturer.quality.store'), [
            'test_code' => 'QC-2026-AMX-99',
            'product_batch_id' => $batch->id,
            'test_type' => 'Assay and Dissolution HPLC',
            'sample_size' => '20 Capsules',
            'tested_at' => Carbon::now()->toDateString(),
            'testing_laboratory' => 'Central QC Analytical Lab',
            'analyst_name' => 'Senior Chemist Alice',
            'test_result' => 'passed',
        ]);
        $qcResp->assertRedirect();

        // 6. Manufacturer releases batch
        $releaseResp = $this->actingAs($this->manufacturer)->post(route('manufacturer.quality.release', $batch->id), [
            'qa_officer' => 'Dr. Sarah Connor, Chief Quality Officer',
            'release_notes' => 'Meets all USP 44-NF 39 monograph specifications. Approved for distribution.',
        ]);
        $releaseResp->assertRedirect();
        $batch->refresh();
        $this->assertEquals('active', $batch->status);
        $this->assertNotNull($batch->released_at);

        // 7. Verify batch QR generation
        $batchView = $this->actingAs($this->manufacturer)->get(route('manufacturer.batches.show', $batch->id));
        $batchView->assertStatus(200);
        $batchView->assertSee('BAT-AMX-2026-001');
        $batchView->assertSee('GS1 Digital Identity');

        // 8. Manufacturer receives distributor order
        $orderResp = $this->actingAs($this->manufacturer)->post(route('manufacturer.orders.store'), [
            'order_number' => 'ORD-DIST-2026-01',
            'distributor_id' => $this->distributor->id,
            'distributor_name' => 'McKesson Distribution Hub East',
            'distributor_email' => $this->distributor->email,
            'shipping_address' => '1200 Logistics Parkway, Chicago, IL',
            'order_date' => Carbon::now()->toDateString(),
            'priority' => 'high',
            'items' => [
                [
                    'product_id' => $product->id,
                    'batch_id' => $batch->id,
                    'quantity' => 2000,
                    'unit_price' => 18.50,
                    'unit' => 'Boxes',
                ]
            ]
        ]);
        $orderResp->assertRedirect();
        $order = Order::where('order_number', 'ORD-DIST-2026-01')->firstOrFail();

        // 9. Manufacturer approves order & 10. Reserves stock
        $approveResp = $this->actingAs($this->manufacturer)->post(route('manufacturer.orders.approve', $order->id), [
            'expected_dispatch_date' => Carbon::now()->addDays(2)->toDateString(),
            'approval_notes' => 'Allocated from Batch BAT-AMX-2026-001',
            'officer_name' => 'Operations Director',
            'auto_reserve' => 1,
        ]);
        $approveResp->assertSessionHas('success_message');
        $batch->refresh();
        $this->assertEquals(2000, $batch->quantity_reserved);

        // 11. Manufacturer dispatches shipment
        $dispatchResp = $this->actingAs($this->manufacturer)->post(route('manufacturer.orders.dispatch', $order->id));
        $dispatchResp->assertRedirect();

        $shipment = Shipment::where('receiver_id', $this->distributor->id)->latest()->firstOrFail();
        $this->assertEquals('in_transit', $shipment->status);
        $this->assertEquals(2000, $shipment->quantity);

        // 12. Distributor views incoming shipment
        $distShipmentView = $this->actingAs($this->distributor)->get(route('distributor.receiving.show', $shipment->id));
        $distShipmentView->assertStatus(200);

        // 13. Distributor checks physical quantity
        $checkQtyResp = $this->actingAs($this->distributor)->post(route('distributor.receiving.check-quantity', $shipment->id), [
            'received_quantity' => 2000,
            'verification_notes' => 'All 2000 boxes present and sealed in tamper-evident cartons.',
        ]);
        $checkQtyResp->assertSessionHas('success_message');
        $shipment->refresh();
        $this->assertEquals('verified_quantity', $shipment->receiving_status);

        // 14. Distributor verifies medicine via anti-counterfeit QR scanner
        $verifyResp = $this->actingAs($this->distributor)->post(route('distributor.verification.verify'), [
            'qr_payload' => $batch->batch_number,
            'location_city' => 'Chicago Receiving Dock',
        ]);
        $verifyResp->assertSessionHas('verification_result');
        $verifyResult = session('verification_result');
        $this->assertEquals('genuine', $verifyResult['result']);

        // 15. Distributor accepts shipment into inventory
        $acceptResp = $this->actingAs($this->distributor)->post(route('distributor.receiving.accept', $shipment->id), [
            'storage_section' => 'Aisle 4, Bay B (Controlled Room Temp)',
            'acceptance_notes' => 'Accepted and stocked into primary warehouse inventory.',
        ]);
        $acceptResp->assertSessionHas('success_message');

        // 16. Distributor inventory updated
        $distInventory = DistributorInventory::where('user_id', $this->distributor->id)->where('batch_number', $batch->batch_number)->firstOrFail();
        $this->assertEquals(2000, $distInventory->current_stock);
        $this->assertEquals('in_stock', $distInventory->status);
    }

    /**
     * WORKFLOW 2: Distributor to Pharmacy Full Lifecycle
     */
    public function test_workflow_2_distributor_to_pharmacy(): void
    {
        // Setup initial product & batch in ledger
        $metProduct = Product::create([
            'user_id' => $this->manufacturer->id,
            'product_name' => 'Metformin HCl 500mg ER',
            'generic_name' => 'Metformin',
            'dosage_form' => 'Extended Release Tablet',
            'strength' => '500mg',
            'unit_of_measurement' => 'Boxes',
            'category' => 'Antidiabetic',
            'classification' => 'Prescription (Rx)',
            'status' => 'active',
        ]);

        $metBatch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'product_id' => $metProduct->id,
            'batch_number' => 'BAT-MET-2026-90',
            'gtin' => '0100776655443322',
            'manufacturing_date' => Carbon::now()->subMonths(2)->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(18)->toDateString(),
            'quantity' => 10000,
            'status' => 'active',
        ]);

        // Setup initial inventory in distributor warehouse
        $distInventory = DistributorInventory::create([
            'user_id' => $this->distributor->id,
            'product_id' => $metProduct->id,
            'product_batch_id' => $metBatch->id,
            'item_name' => 'Metformin HCl 500mg ER',
            'generic_name' => 'Metformin',
            'category' => 'Antidiabetic',
            'dosage_form' => 'Extended Release Tablet',
            'strength' => '500mg',
            'batch_number' => 'BAT-MET-2026-90',
            'current_stock' => 5000,
            'reorder_level' => 500,
            'storage_location' => 'Aisle 2 Bay C',
            'expiry_date' => Carbon::now()->addMonths(18),
            'unit_price' => 12.00,
            'status' => 'in_stock',
        ]);

        // 1. Pharmacy creates order
        $orderResp = $this->actingAs($this->pharmacy)->post(route('pharmacy.orders.store'), [
            'distributor_id' => $this->distributor->id,
            'required_by_date' => Carbon::now()->addDays(3)->toDateString(),
            'notes' => 'Urgent replenishment for clinical dispensary.',
            'items' => [
                [
                    'distributor_inventory_id' => $distInventory->id,
                    'quantity' => 300,
                    'unit_price' => 12.00,
                ]
            ]
        ]);
        $orderResp->assertRedirect();
        $pharmacyOrder = PharmacyOrder::where('pharmacy_user_id', $this->pharmacy->id)->latest()->firstOrFail();

        // 2. Distributor receives pharmacy order
        $distOrderView = $this->actingAs($this->distributor)->get(route('distributor.orders.show', $pharmacyOrder->id));
        $distOrderView->assertStatus(200);

        // 3. Distributor approves pharmacy order & 4. Reserves/deducts stock
        $distApproveResp = $this->actingAs($this->distributor)->post(route('distributor.orders.approve', $pharmacyOrder->id));
        $distApproveResp->assertRedirect();
        $pharmacyOrder->refresh();
        $this->assertEquals('approved', $pharmacyOrder->status);

        // 5. Distributor creates pharmacy shipment
        $shipResp = $this->actingAs($this->distributor)->post(route('distributor.shipments.store'), [
            'order_id' => $pharmacyOrder->id,
            'receiver_name' => 'Walgreens Community Pharmacy #4102',
            'destination_address' => '350 Fifth Avenue, New York, NY',
            'inventory_id' => $distInventory->id,
            'quantity' => 300,
            'estimated_delivery' => Carbon::now()->addDay()->toDateString(),
            'origin_address' => '1200 Logistics Parkway, Chicago, IL',
        ]);
        $shipResp->assertRedirect();

        $pharmacyShipment = Shipment::where('receiver_id', $this->pharmacy->id)->latest()->firstOrFail();

        // 6. Pharmacy views incoming shipment
        $pharmacyShipView = $this->actingAs($this->pharmacy)->get(route('pharmacy.receiving.show', $pharmacyShipment->id));
        $pharmacyShipView->assertStatus(200);

        // 7. Pharmacy checks quantity
        $pharmacyCheckQty = $this->actingAs($this->pharmacy)->post(route('pharmacy.receiving.check-quantity', $pharmacyShipment->id), [
            'received_quantity' => 300,
        ]);
        $pharmacyCheckQty->assertSessionHas('success');

        // 8. Pharmacy accepts shipment into inventory
        $pharmacyAccept = $this->actingAs($this->pharmacy)->post(route('pharmacy.receiving.accept', $pharmacyShipment->id), [
            'storage_location' => 'Dispensary Shelf B-4',
            'received_quantity' => 300,
            'unit_price' => 15.00,
        ]);
        $pharmacyAccept->assertRedirect();

        // 9. Pharmacy stock is updated
        $pharmacyInventory = PharmacyInventory::where('user_id', $this->pharmacy->id)->where('batch_number', 'BAT-MET-2026-90')->firstOrFail();
        $this->assertEquals(300, $pharmacyInventory->current_stock);
        $this->assertContains($pharmacyInventory->status, ['in_stock', 'active']);
    }

    /**
     * WORKFLOW 3: Pharmacy Medicine Verification and Dispensing (POS)
     */
    public function test_workflow_3_pharmacy_medicine_verification_and_dispensing(): void
    {
        $batch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'batch_number' => 'BAT-LIP-2026-101',
            'gtin' => '0100889977665511',
            'manufacturing_date' => Carbon::now()->subMonths(1)->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(20)->toDateString(),
            'quantity' => 5000,
            'status' => 'active',
            'qr_code_secret' => 'LIP-TOKEN-SEC-77',
        ]);

        $pharmacyStock = PharmacyInventory::create([
            'user_id' => $this->pharmacy->id,
            'item_name' => 'Lipitor 20mg Atorvastatin',
            'generic_name' => 'Atorvastatin Calcium',
            'dosage_form' => 'Film-Coated Tablet',
            'strength' => '20mg',
            'batch_number' => 'BAT-LIP-2026-101',
            'current_stock' => 500,
            'reorder_level' => 50,
            'storage_location' => 'Shelf C-1',
            'expiry_date' => Carbon::now()->addMonths(20),
            'unit_price' => 25.00,
            'status' => 'active',
        ]);

        // 1. Scan medicine QR code
        $verifyResp = $this->actingAs($this->pharmacy)->post(route('pharmacy.verification.verify'), [
            'qr_payload' => 'BAT-LIP-2026-101',
            'location_city' => 'Manhattan Dispensary',
        ]);
        $verifyResp->assertSessionHas('verification_result');
        $result = session('verification_result');

        // 2, 3, 4, 5. Verify status, expiration, and genuineness
        $this->assertEquals('genuine', $result['result']);
        $this->assertEquals(0, $result['risk_score']);

        // 6. Pharmacy records POS sale / dispensing
        $saleResp = $this->actingAs($this->pharmacy)->post(route('pharmacy.sales.store'), [
            'customer_name' => 'John Doe',
            'customer_phone' => '+15551239988',
            'doctor_name' => 'Dr. Gregory House, MD',
            'prescription_number' => 'RX-2026-9901',
            'payment_method' => 'cash',
            'items' => [
                [
                    'pharmacy_inventory_id' => $pharmacyStock->id,
                    'quantity' => 30,
                    'unit_price' => 25.00,
                    'dosage_instructions' => 'Take 1 tablet orally once daily at bedtime.',
                ]
            ]
        ]);
        $saleResp->assertRedirect();

        // 7. Inventory is deducted
        $pharmacyStock->refresh();
        $this->assertEquals(470, $pharmacyStock->current_stock);

        // 8. Sale record created & audited
        $sale = PharmacySale::where('user_id', $this->pharmacy->id)->latest()->firstOrFail();
        $this->assertEquals('John Doe', $sale->customer_name);
        $this->assertEquals(750.00, (float) $sale->total_amount);
    }

    /**
     * WORKFLOW 4: Recall Management Lifecycle
     */
    public function test_workflow_4_recall_management(): void
    {
        $batch = ProductBatch::create([
            'user_id' => $this->manufacturer->id,
            'batch_number' => 'BAT-RECALL-CRIT-99',
            'gtin' => '0100778899001122',
            'manufacturing_date' => Carbon::now()->subMonths(2)->toDateString(),
            'expiry_date' => Carbon::now()->addMonths(14)->toDateString(),
            'quantity' => 2500,
            'status' => 'active',
        ]);

        $pharmacyStock = PharmacyInventory::create([
            'user_id' => $this->pharmacy->id,
            'item_name' => 'Contaminated Formulation 10mg',
            'batch_number' => 'BAT-RECALL-CRIT-99',
            'current_stock' => 150,
            'status' => 'active',
            'unit_price' => 20.00,
        ]);

        // 1. Admin or Authorized Manufacturer initiates recall
        $recallResp = $this->actingAs($this->admin)->post(route('admin.batches.recall', $batch->id), [
            'recall_reason' => 'Particulate contamination detected in stability testing. Immediate Class I recall.',
        ]);
        $recallResp->assertRedirect();

        $batch->refresh();
        $this->assertEquals('recalled', $batch->status);

        // 2. Pharmacy blocks recalled medicine
        $blockResp = $this->actingAs($this->pharmacy)->post(route('pharmacy.recalls.block', $pharmacyStock->id), [
            'action' => 'recalled',
            'reason' => 'Class I Recall mandated by National Drug Authority',
        ]);
        $blockResp->assertRedirect();
        $pharmacyStock->refresh();
        $this->assertEquals('recalled', $pharmacyStock->status);

        // 3. Attempting to dispense recalled stock in POS is strictly blocked
        $blockedSale = $this->actingAs($this->pharmacy)->post(route('pharmacy.sales.store'), [
            'customer_name' => 'Jane Smith',
            'payment_method' => 'cash',
            'items' => [
                [
                    'pharmacy_inventory_id' => $pharmacyStock->id,
                    'quantity' => 10,
                    'unit_price' => 20.00,
                ]
            ]
        ]);
        $blockedSale->assertSessionHas('error');
        // Stock remains un-dispensed
        $pharmacyStock->refresh();
        $this->assertEquals(150, $pharmacyStock->current_stock);
    }

    /**
     * WORKFLOW 5: User Verification and Organization Approval
     */
    public function test_workflow_5_user_verification_and_organization_approval(): void
    {
        // 1. Organization registers
        $regFile = UploadedFile::fake()->create('gmp_cert.pdf', 300, 'application/pdf');

        $regResp = $this->post(route('register.submit'), [
            'role' => 'distributor',
            'first_name' => 'Cardinal',
            'last_name' => 'Logistics',
            'email' => 'contact@cardinal-health-hub.com',
            'phone' => '+18005559988',
            'password' => 'Cardinal@123456',
            'password_confirmation' => 'Cardinal@123456',
            'company_name' => 'Cardinal Healthcare Logistics',
            'organization_type' => 'distributor',
            'license_number' => 'DIST-CARD-9901',
            'registration_number' => 'REG-US-CARD-88',
            'address' => '7000 Cardinal Place',
            'city' => 'Dublin',
            'state' => 'OH',
            'pin_code' => '43017',
            'terms' => '1',
            'license_document' => $regFile,
        ]);
        $regResp->assertRedirect(route('login'));

        $newUser = User::where('email', 'contact@cardinal-health-hub.com')->firstOrFail();
        $this->assertEquals('pending', $newUser->status);

        // 2. Pending user cannot log in
        $unapprovedLogin = $this->post(route('login.submit'), [
            'first_name' => 'Cardinal',
            'last_name' => 'Logistics',
            'email' => 'contact@cardinal-health-hub.com',
            'password' => 'Cardinal@123456',
            'role' => 'distributor',
        ]);
        $unapprovedLogin->assertSessionHasErrors('login_error');
        $this->assertGuest();

        // 3. Admin reviews organization & licenses
        $orgView = $this->actingAs($this->admin)->get(route('admin.organizations.show', $newUser->id));
        $orgView->assertStatus(200);
        $orgView->assertSee('DIST-CARD-9901');

        // 4. Admin submits verification check
        $verifySubmit = $this->actingAs($this->admin)->post(route('admin.organizations.verify.submit', $newUser->id), [
            'license_valid' => 1,
            'gdp_valid' => 1,
            'tax_valid' => 1,
            'facility_inspected' => 1,
            'notes' => 'State board pharmacy license and DEA cold storage registration verified.',
        ]);
        $verifySubmit->assertRedirect();

        // 5. Admin approves registration
        $approveResp = $this->actingAs($this->admin)->post(route('admin.users.approve', $newUser->id));
        $approveResp->assertRedirect();

        $newUser->refresh();
        $this->assertEquals('approved', $newUser->status);

        // 6. Organization can now log in and access dashboard
        $approvedLogin = $this->post(route('login.submit'), [
            'first_name' => 'Cardinal',
            'last_name' => 'Logistics',
            'email' => 'contact@cardinal-health-hub.com',
            'password' => 'Cardinal@123456',
            'role' => 'distributor',
        ]);
        $approvedLogin->assertRedirect(route('distributor.dashboard'));
        $this->assertAuthenticatedAs($newUser);
    }
}
