<?php

namespace Tests\Feature;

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
use Illuminate\Foundation\Testing\RefreshDatabase;

class ManufacturerModulesIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected $manufacturer;
    protected $distributor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manufacturer = User::where('role', 'manufacturer')->first();
        if (!$this->manufacturer) {
            $this->manufacturer = User::factory()->create([
                'name'     => 'Test Pharma Corp',
                'email'    => 'test_mfg_' . uniqid() . '@smartmedtrack.com',
                'role'     => 'manufacturer',
                'status'   => 'approved',
                'password' => bcrypt('password123'),
            ]);
        }

        $this->distributor = User::where('role', 'distributor_pharmacy')->first();
        if (!$this->distributor) {
            $this->distributor = User::factory()->create([
                'name'     => 'Test Distributor Agency',
                'email'    => 'test_dist_' . uniqid() . '@smartmedtrack.com',
                'role'     => 'distributor_pharmacy',
                'status'   => 'approved',
                'password' => bcrypt('password123'),
            ]);
        }
    }

    /** 1. Dashboard & Core Module Page Connectivity Test */
    public function test_all_manufacturer_pages_render_successfully()
    {
        $this->actingAs($this->manufacturer);

        $routes = [
            'manufacturer.dashboard',
            'manufacturer.products.index',
            'manufacturer.rawmaterials.index',
            'manufacturer.inventory.index',
            'manufacturer.production-plans.index',
            'manufacturer.production-plans.create',
            'manufacturer.production-records.index',
            'manufacturer.production-records.create',
            'manufacturer.batches.index',
            'manufacturer.batches.create',
            'manufacturer.quality.index',
            'manufacturer.orders.index',
            'manufacturer.orders.create',
            'manufacturer.shipments.index',
            'manufacturer.shipments.create',
            'manufacturer.recalls.index',
            'manufacturer.recalls.create',
            'manufacturer.alerts.expiry',
            'manufacturer.reports.production',
            'manufacturer.reports.inventory',
        ];

        foreach ($routes as $routeName) {
            $response = $this->get(route($routeName));
            $response->assertStatus(200);
        }
    }

    protected function createTestProduct(string $name = 'Azithromycin 500mg')
    {
        return Product::create([
            'user_id'             => $this->manufacturer->id,
            'product_name'        => $name,
            'generic_name'        => 'Azithromycin Dihydrate',
            'brand_name'          => 'AziTrack',
            'category'            => 'Antibiotic',
            'dosage_form'         => 'Tablet',
            'strength'            => '500mg',
            'unit_of_measurement' => 'Boxes',
            'status'              => 'active',
            'registration_number' => 'REG-' . rand(10000, 99999),
        ]);
    }

    /** 2. Production Planning & Production Record Workflow Test */
    public function test_production_planning_and_record_execution()
    {
        $this->actingAs($this->manufacturer);

        // A. Create a product
        $product = $this->createTestProduct('Azithromycin 500mg');

        // B. Create a raw material
        $rawMaterial = RawMaterial::create([
            'user_id'            => $this->manufacturer->id,
            'material_name'      => 'Azithromycin API Pure',
            'material_code'      => 'API-AZI-' . rand(100, 999),
            'category'           => 'Active Pharmaceutical Ingredient (API)',
            'supplier_name'      => 'Global Chem Labs',
            'quantity_received'  => 1000,
            'quantity_available' => 1000,
            'unit'               => 'kg',
            'lot_number'         => 'LOT-AZI-001',
            'received_date'      => now()->subDays(5),
            'expiry_date'        => now()->addMonths(24),
            'quality_status'     => 'approved',
            'status'             => 'available',
        ]);

        // C. Store Production Plan
        $planData = [
            'plan_code'            => 'PLN-TEST-' . rand(1000, 9999),
            'product_id'           => $product->id,
            'target_batch_number'  => 'BAT-PLN-' . rand(1000, 9999),
            'planned_quantity'     => 500,
            'unit_of_measurement'  => 'Boxes',
            'planned_start_date'   => now()->format('Y-m-d'),
            'planned_end_date'     => now()->addDays(2)->format('Y-m-d'),
            'priority'             => 'high',
            'status'               => 'scheduled',
            'raw_materials'        => [
                [
                    'id'   => $rawMaterial->id,
                    'qty'  => 50,
                    'unit' => 'kg',
                ]
            ],
        ];

        $resPlan = $this->post(route('manufacturer.production-plans.store'), $planData);
        $resPlan->assertRedirect();

        $plan = ProductionPlan::where('plan_code', $planData['plan_code'])->first();
        $this->assertNotNull($plan);
        $this->assertEquals(500, $plan->planned_quantity);

        // D. Create Production Record (Execution)
        $recordData = [
            'record_code'        => 'BPR-TEST-' . rand(1000, 9999),
            'product_id'         => $product->id,
            'production_plan_id' => $plan->id,
            'batch_number'       => 'BAT-EXEC-' . rand(1000, 9999),
            'quantity_produced'  => 495,
            'quantity_rejected'  => 5,
            'unit_of_measurement'=> 'Boxes',
            'manufacturing_date' => now()->format('Y-m-d'),
            'expiry_date'        => now()->addYears(2)->format('Y-m-d'),
            'operator_name'      => 'Senior Chemist John',
            'supervisor_name'    => 'Dr. Robert QA Lead',
            'quality_status'     => 'passed',
            'raw_materials'      => [
                [
                    'id'   => $rawMaterial->id,
                    'qty'  => 48,
                    'unit' => 'kg',
                ]
            ],
        ];

        $resRecord = $this->post(route('manufacturer.production-records.store'), $recordData);
        $resRecord->assertRedirect();

        $record = ProductionRecord::where('record_code', $recordData['record_code'])->first();
        $this->assertNotNull($record);
        $this->assertEquals(495, $record->quantity_produced);

        // Verify stock deduction on raw material
        $rawMaterial->refresh();
        $this->assertEquals(952, $rawMaterial->quantity_available);
    }

    /** 3. Quality Control Test & Batch Release/Hold Workflow */
    public function test_quality_testing_and_batch_release_hold()
    {
        $this->actingAs($this->manufacturer);

        $product = $this->createTestProduct('Paracetamol 650mg');

        $batch = ProductBatch::create([
            'user_id'            => $this->manufacturer->id,
            'product_id'         => $product->id,
            'batch_number'       => 'BAT-QC-' . rand(1000, 9999),
            'gtin'               => '010' . rand(1000000000, 9999999999) . '123',
            'manufacturing_date' => now(),
            'expiry_date'        => now()->addMonths(24),
            'quantity'           => 1000,
            'quantity_reserved'  => 0,
            'unit_of_measurement'=> 'Boxes',
            'status'             => 'quarantined',
        ]);

        // A. Record QC Test
        $testData = [
            'test_code'          => 'QC-TEST-' . rand(1000, 9999),
            'test_type'          => 'release_testing',
            'product_batch_id'   => $batch->id,
            'analyst_name'       => 'QC Analyst Sarah',
            'tested_at'          => now()->format('Y-m-d'),
            'test_result'        => 'passed',
            'remarks'            => 'All physical and microbiological specs within USP limits.',
        ];

        $resQC = $this->post(route('manufacturer.quality.store'), $testData);
        $resQC->assertRedirect();

        // B. Release Batch
        $resRelease = $this->post(route('manufacturer.quality.release', $batch->id), [
            'qa_officer'    => 'Dr. Robert QA Lead',
            'release_notes' => 'QP Certified batch meets GMP specifications.',
        ]);
        $resRelease->assertRedirect();

        $batch->refresh();
        $this->assertEquals('active', $batch->status);
        $this->assertNotNull($batch->released_at);

        // C. Hold Batch (Quarantine)
        $resHold = $this->post(route('manufacturer.quality.hold', $batch->id), [
            'qa_officer'  => 'Dr. Robert QA Lead',
            'hold_reason' => 'Suspected packaging print discrepancy under investigation.',
        ]);
        $resHold->assertRedirect();

        $batch->refresh();
        $this->assertEquals('quarantined', $batch->status);
    }

    /** 4. Inventory Reservation & Distributor Order Fulfillment Workflow */
    public function test_inventory_reservation_order_approval_and_dispatch()
    {
        $this->actingAs($this->manufacturer);

        $product = $this->createTestProduct('Amoxicillin 250mg');
        $batch = ProductBatch::create([
            'user_id'            => $this->manufacturer->id,
            'product_id'         => $product->id,
            'batch_number'       => 'BAT-ORD-' . rand(1000, 9999),
            'gtin'               => '010' . rand(1000000000, 9999999999) . '456',
            'manufacturing_date' => now(),
            'expiry_date'        => now()->addMonths(24),
            'quantity'           => 1000,
            'quantity_reserved'  => 0,
            'unit_of_measurement'=> 'Boxes',
            'status'             => 'active',
        ]);

        // A. Manual Stock Reservation
        $resData = [
            'inventory_type'    => 'finished_batch',
            'product_batch_id'  => $batch->id,
            'reserved_quantity' => 200,
            'purpose'           => 'Distributor Order Fulfillment',
            'reserved_for'      => 'VIP Distributor Agency',
            'reserved_by'       => 'Logistics Officer David',
            'reference_id'      => 'PO-TEST-101',
            'notes'             => 'Holding for VIP distributor',
        ];

        $resReserv = $this->post(route('manufacturer.inventory.reserve'), $resData);
        $resReserv->assertRedirect();

        $batch->refresh();
        $this->assertEquals(200, $batch->quantity_reserved);
        $this->assertEquals(800, $batch->free_quantity);

        // B. Receive Distributor Order
        $orderData = [
            'order_number'            => 'ORD-TEST-' . rand(1000, 9999),
            'distributor_type'        => 'registered',
            'distributor_id'          => $this->distributor->id,
            'distributor_name'        => $this->distributor->name,
            'shipping_address'        => 'Distributor Logistics Hub 4, Mumbai',
            'order_date'              => now()->format('Y-m-d'),
            'requested_delivery_date' => now()->addDays(5)->format('Y-m-d'),
            'priority'                => 'high',
            'items'                   => [
                [
                    'product_id' => $product->id,
                    'batch_id'   => $batch->id,
                    'quantity'   => 150,
                    'unit_price' => 25.50,
                    'unit'       => 'Boxes',
                ]
            ],
        ];

        $resOrder = $this->post(route('manufacturer.orders.store'), $orderData);
        $resOrder->assertRedirect();

        $order = Order::where('order_number', $orderData['order_number'])->first();
        $this->assertNotNull($order);
        $this->assertEquals('pending', $order->status);

        // C. Approve Order
        $resApprove = $this->post(route('manufacturer.orders.approve', $order->id), [
            'officer_name'           => 'Logistics Director David',
            'expected_dispatch_date' => now()->addDays(2)->format('Y-m-d'),
            'approval_notes'         => 'Stock verified and approved for packing.',
        ]);
        $resApprove->assertRedirect();

        $order->refresh();
        $this->assertEquals('approved', $order->status);

        // D. Dispatch Shipment
        $resDispatch = $this->post(route('manufacturer.orders.dispatch', $order->id));
        $resDispatch->assertRedirect();

        $order->refresh();
        $this->assertEquals('shipped', $order->status);

        // Verify Shipment Created
        $shipment = Shipment::where('receiver_id', $this->distributor->id)->latest()->first();
        $this->assertNotNull($shipment);
        $this->assertEquals('in_transit', $shipment->status);
    }

    /** 5. Shipments Telemetry & Status Milestone Test */
    public function test_shipments_creation_and_telemetry_tracking()
    {
        $this->actingAs($this->manufacturer);

        $product = $this->createTestProduct('Ciprofloxacin 500mg');
        $batch = ProductBatch::create([
            'user_id'            => $this->manufacturer->id,
            'product_id'         => $product->id,
            'batch_number'       => 'BAT-SHP-' . rand(1000, 9999),
            'gtin'               => '010' . rand(1000000000, 9999999999) . '333',
            'manufacturing_date' => now(),
            'expiry_date'        => now()->addMonths(24),
            'quantity'           => 1000,
            'quantity_reserved'  => 0,
            'unit_of_measurement'=> 'Boxes',
            'status'             => 'active',
        ]);

        // A. Standalone Shipment creation
        $shipmentData = [
            'tracking_number'     => 'TRK-TEST-' . rand(10000, 99999),
            'batch_id'            => $batch->id,
            'receiver_type'       => 'registered',
            'receiver_id'         => $this->distributor->id,
            'receiver_name'       => $this->distributor->name,
            'quantity'            => 50,
            'origin_address'      => 'Central Plant, Sector 5, Kolkata',
            'destination_address' => 'Distributor Warehouse, Hyderabad',
            'dispatched_at'       => now()->format('Y-m-d\TH:i'),
            'estimated_delivery'  => now()->addDays(3)->format('Y-m-d'),
        ];

        $resShipment = $this->post(route('manufacturer.shipments.store'), $shipmentData);
        $resShipment->assertRedirect();

        $shipment = Shipment::where('tracking_number', $shipmentData['tracking_number'])->first();
        $this->assertNotNull($shipment);

        // B. Toggle Temperature Alert
        $resAlert = $this->post(route('manufacturer.shipments.temperature-alert', $shipment->id));
        $resAlert->assertRedirect();

        $shipment->refresh();
        $this->assertTrue($shipment->temperature_alert);

        // C. Update Status to Delivered
        $resStatus = $this->post(route('manufacturer.shipments.update-status', $shipment->id), [
            'status'         => 'delivered',
            'delivered_date' => now()->format('Y-m-d\TH:i'),
            'status_note'    => 'Signed and accepted by depot supervisor.',
        ]);
        $resStatus->assertRedirect();

        $shipment->refresh();
        $this->assertEquals('delivered', $shipment->status);
        $this->assertNotNull($shipment->delivered_at);
    }

    /** 6. Recalls & Returned Stock Recovery Workflow Test */
    public function test_recall_initiation_and_return_stock_intake()
    {
        $this->actingAs($this->manufacturer);

        $product = $this->createTestProduct('Ibuprofen 400mg');
        $batch = ProductBatch::create([
            'user_id'            => $this->manufacturer->id,
            'product_id'         => $product->id,
            'batch_number'       => 'BAT-RCL-' . rand(1000, 9999),
            'gtin'               => '010' . rand(1000000000, 9999999999) . '789',
            'manufacturing_date' => now(),
            'expiry_date'        => now()->addMonths(24),
            'quantity'           => 500,
            'quantity_reserved'  => 0,
            'unit_of_measurement'=> 'Boxes',
            'status'             => 'active',
        ]);

        // A. Initiate Recall
        $recallData = [
            'recall_number'          => 'RCL-TEST-' . rand(1000, 9999),
            'product_batch_id'       => $batch->id,
            'title'                  => 'Urgent Class II Recall - Discoloration Observed',
            'recall_class'           => 'class_2',
            'recall_reason_category' => 'quality_defect',
            'reason_description'     => 'Minor pellet discoloration reported in warm humid conditions.',
            'action_required'        => 'Cease sales and return to central quarantine.',
            'quarantine_batch'       => 1,
        ];

        $resRecall = $this->post(route('manufacturer.recalls.store'), $recallData);
        $resRecall->assertRedirect();

        $recall = Recall::where('recall_number', $recallData['recall_number'])->first();
        $this->assertNotNull($recall);
        $this->assertEquals(500, $recall->affected_quantity);

        $batch->refresh();
        $this->assertEquals('recalled', $batch->status);

        // B. Log Inbound Returned Stock
        $returnData = [
            'return_reference'    => 'RET-TEST-' . rand(1000, 9999),
            'return_source_type'  => 'distributor',
            'returned_by_user_id' => $this->distributor->id,
            'source_name'         => $this->distributor->name,
            'source_location'     => 'Hyderabad Depot',
            'quantity_returned'   => 120,
            'disposition_status'  => 'in_quarantine',
            'lot_condition'       => 'sealed',
            'inspection_notes'    => 'Packs intact, transferred to Quarantine Cage 3.',
            'received_at'         => now()->format('Y-m-d\TH:i'),
            'received_by_officer' => 'QA Officer Amanda',
        ];

        $resReturn = $this->post(route('manufacturer.recalls.returns.store', $recall->id), $returnData);
        $resReturn->assertRedirect();

        $recall->refresh();
        $this->assertEquals(120, $recall->returned_quantity);
        $this->assertEquals(24.0, $recall->recovery_percentage);

        // C. Update Return Disposition to Destroyed
        $returnItem = RecallReturn::where('return_reference', $returnData['return_reference'])->first();
        $resDisp = $this->post(route('manufacturer.recalls.returns.disposition', $returnItem->id), [
            'disposition_status' => 'destroyed',
            'inspection_notes'   => 'Incinerated under official environmental witness #INC-889.',
        ]);
        $resDisp->assertRedirect();

        $recall->refresh();
        $this->assertEquals(120, $recall->destroyed_quantity);
    }

    /** 7. Expiry Alerts & Report Exports Test */
    public function test_expiry_alerts_and_reports_csv_exports()
    {
        $this->actingAs($this->manufacturer);

        // Test Expiry Alerts page
        $resAlerts = $this->get(route('manufacturer.alerts.expiry', ['timeframe' => '30_days']));
        $resAlerts->assertStatus(200);

        // Test Production CSV Export stream
        $resProdExp = $this->get(route('manufacturer.reports.production.export'));
        $resProdExp->assertStatus(200);
        $this->assertTrue(str_contains($resProdExp->headers->get('content-type'), 'text/csv'));

        // Test Inventory CSV Export stream
        $resInvExp = $this->get(route('manufacturer.reports.inventory.export', ['type' => 'batches']));
        $resInvExp->assertStatus(200);
        $this->assertTrue(str_contains($resInvExp->headers->get('content-type'), 'text/csv'));
    }
}
