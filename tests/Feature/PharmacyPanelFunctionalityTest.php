<?php

namespace Tests\Feature;

use App\Models\DistributorProfile;
use App\Models\PharmacyInventory;
use App\Models\PharmacyOrder;
use App\Models\PharmacyReturn;
use App\Models\PharmacySale;
use App\Models\PharmacySaleItem;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Recall;
use App\Models\Shipment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PharmacyPanelFunctionalityTest extends TestCase
{
    use RefreshDatabase;

    private User $pharmacyUser;
    private User $distributorUser;
    private User $manufacturerUser;
    private Product $product;
    private ProductBatch $batch;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Create Pharmacy User
        $this->pharmacyUser = User::create([
            'name' => 'Metro Care Pharmacy',
            'first_name' => 'Metro Care',
            'last_name' => 'Pharmacy',
            'email' => 'pharmacy@metrocare.test',
            'password' => Hash::make('password123'),
            'role' => 'distributor_pharmacy',
            'status' => 'approved',
            'phone' => '+1555987654',
        ]);

        DistributorProfile::create([
            'user_id' => $this->pharmacyUser->id,
            'organization_name' => 'Metro Care Dispensary Inc.',
            'organization_type' => 'pharmacy',
            'license_number' => 'PHARM-2026-WB-8891',
            'address' => '742 Healthcare Boulevard',
            'city' => 'Metropolis',
            'state' => 'New York',
            'pin_code' => '10001',
            'authorized_person' => 'Dr. Metro PharmD',
            'contact_number' => '+1555987654',
        ]);

        // 2. Create Distributor User
        $this->distributorUser = User::create([
            'name' => 'Apex Logistics Distribution',
            'first_name' => 'Apex',
            'last_name' => 'Logistics',
            'email' => 'distributor@apexpharma.test',
            'password' => Hash::make('password123'),
            'role' => 'distributor',
            'status' => 'approved',
            'phone' => '+1987654321',
        ]);

        DistributorProfile::create([
            'user_id' => $this->distributorUser->id,
            'organization_name' => 'Apex Logistics Central Hub',
            'organization_type' => 'distributor',
            'license_number' => 'DIST-2026-001',
            'address' => '100 Logistics Way',
            'city' => 'Metropolis',
            'state' => 'New York',
            'pin_code' => '10001',
        ]);

        // 3. Create Manufacturer User
        $this->manufacturerUser = User::create([
            'name' => 'BioPharma Lab Ltd',
            'first_name' => 'BioPharma',
            'last_name' => 'Lab',
            'email' => 'mfg@biopharmalab.test',
            'password' => Hash::make('password123'),
            'role' => 'manufacturer',
            'status' => 'approved',
            'phone' => '+1555123456',
        ]);

        // 4. Create Product & Batch
        $this->product = Product::create([
            'user_id' => $this->manufacturerUser->id,
            'product_name' => 'Amoxicillin 500mg Trihydrate',
            'generic_name' => 'Amoxicillin',
            'brand_name' => 'Amoxil',
            'dosage_form' => 'Capsule',
            'strength' => '500mg',
            'category' => 'Antibiotics',
            'classification' => 'Prescription (Rx)',
            'unit_of_measurement' => 'bottles',
            'status' => 'active',
            'registration_number' => 'REG-AMX-9988',
        ]);

        $this->batch = ProductBatch::create([
            'product_id' => $this->product->id,
            'user_id' => $this->manufacturerUser->id,
            'batch_number' => 'BAT-AMX-2026-001',
            'gtin' => '08901234567890',
            'manufacturing_date' => Carbon::now()->subMonths(2),
            'expiry_date' => Carbon::now()->addMonths(22),
            'quantity' => 5000,
            'unit_of_measurement' => 'bottles',
            'status' => 'approved',
            'qr_code_secret' => 'SECRET-BAT-AMX-2026-001',
        ]);
    }

    /**
     * Test Dashboard renders with KPIs and correct layout
     */
    public function test_pharmacy_dashboard_renders_with_kpis(): void
    {
        $response = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dispensary Command Center');
        $response->assertSee('Metro Care Pharmacy');
        $response->assertSee('Total SKUs');
        $response->assertSee('In Stock Units');
        $response->assertSee('Low Stock');
        $response->assertSee('Expiring Soon');
        $response->assertSee('Active Orders');
        $response->assertSee("Today's Sales", false);
    }

    /**
     * Test Pharmacy Profile view and update
     */
    public function test_pharmacy_profile_view_and_update(): void
    {
        $viewResponse = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.profile'));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Pharmacy Operating Credentials');

        $updateResponse = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.profile.update'), [
            'company_name' => 'Metro Care Clinical Pharmacy',
            'license_number' => 'PHARM-2026-NY-9900',
            'pharmacist_in_charge' => 'Dr. Alice Smith, PharmD',
            'phone_number' => '+1 555-444-3322',
            'address' => '500 Health Way',
            'city' => 'New York City',
            'state' => 'NY',
            'postal_code' => '10001',
            'operating_hours' => '24/7 Service',
        ]);

        $updateResponse->assertRedirect();
        $updateResponse->assertSessionHas('success');

        $this->assertDatabaseHas('distributor_profiles', [
            'user_id' => $this->pharmacyUser->id,
            'organization_name' => 'Metro Care Clinical Pharmacy',
            'license_number' => 'PHARM-2026-NY-9900',
            'city' => 'New York City',
        ]);
    }

    /**
     * Test Item 59: Orders - Create medicine order and view list
     */
    public function test_pharmacy_order_creation_and_listing(): void
    {
        // 1. Create order
        $createResponse = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.orders.store'), [
            'distributor_id' => $this->distributorUser->id,
            'medicine_name' => 'Amoxicillin 500mg Trihydrate',
            'dosage_form' => 'Capsule',
            'quantity_requested' => 250,
            'urgency' => 'high',
            'notes' => 'Urgent replenishment for outpatient department',
        ]);

        $createResponse->assertRedirect(route('pharmacy.orders.index'));
        $createResponse->assertSessionHas('success');

        $this->assertDatabaseHas('pharmacy_orders', [
            'pharmacy_user_id' => $this->pharmacyUser->id,
            'distributor_id' => $this->distributorUser->id,
            'status' => 'pending',
        ]);

        $order = PharmacyOrder::where('pharmacy_user_id', $this->pharmacyUser->id)->first();

        // 2. View order details
        $showResponse = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.orders.show', $order->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee($order->order_number);
        $showResponse->assertSee('250 units');
    }

    /**
     * Test Item 60-62: Receiving - View incoming shipment, inspect, and accept shipment into inventory
     */
    public function test_pharmacy_receiving_inspection_and_accept_stocks_into_inventory(): void
    {
        // Create an incoming shipment dispatched to this pharmacy
        $shipment = Shipment::create([
            'tracking_number' => 'SHP-PHARM-2026-001',
            'sender_id' => $this->distributorUser->id,
            'receiver_id' => $this->pharmacyUser->id,
            'receiver_name' => 'Metro Care Pharmacy',
            'product_name' => 'Amoxicillin 500mg Trihydrate',
            'batch_id' => $this->batch->id,
            'quantity' => 150,
            'origin_address' => 'Apex Distribution Central',
            'destination_address' => 'Metro Care Pharmacy',
            'status' => 'delivered',
            'dispatched_at' => Carbon::now()->subDays(1),
            'carrier_name' => 'FedEx Health Express',
        ]);

        // 1. View receiving index
        $indexResponse = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.receiving.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('SHP-PHARM-2026-001');

        // 2. View receiving details / inspection
        $showResponse = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.receiving.show', $shipment->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('SHP-PHARM-2026-001');

        // 3. Accept shipment & stock into pharmacy inventory
        $acceptResponse = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.receiving.accept', $shipment->id), [
            'received_quantity' => 150,
            'unit_price' => 18.50,
            'reorder_level' => 25,
            'storage_location' => 'Dispensary Bay A-12',
        ]);

        $acceptResponse->assertRedirect(route('pharmacy.inventory.index'));
        $acceptResponse->assertSessionHas('success');

        // Verify inventory added
        $this->assertDatabaseHas('pharmacy_inventories', [
            'user_id' => $this->pharmacyUser->id,
            'batch_number' => $this->batch->batch_number,
            'current_stock' => 150,
            'unit_price' => 18.50,
            'status' => 'in_stock',
        ]);

        // Verify shipment marked accepted
        $shipment->refresh();
        $this->assertEquals('accepted', $shipment->status);
    }

    /**
     * Test Item 60 & 62: Reporting shipment issue / discrepancy
     */
    public function test_pharmacy_receiving_report_issue(): void
    {
        $shipment = Shipment::create([
            'tracking_number' => 'SHP-ISSUE-9900',
            'sender_id' => $this->distributorUser->id,
            'receiver_id' => $this->pharmacyUser->id,
            'receiver_name' => 'Metro Care Pharmacy',
            'product_name' => 'Damaged Vials',
            'quantity' => 100,
            'origin_address' => 'Apex Distribution Central',
            'destination_address' => 'Metro Care Pharmacy',
            'status' => 'delivered',
        ]);

        $response = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.receiving.report-issue', $shipment->id), [
            'issue_category' => 'damaged',
            'issue_description' => 'Carton water damage observed upon unboxing; 30 ampoules broken.',
        ]);

        $response->assertRedirect(route('pharmacy.receiving.index'));
        $response->assertSessionHas('warning');

        $shipment->refresh();
        $this->assertEquals('issue_reported', $shipment->status);
    }

    /**
     * Test Item 63 & 64: Verification - Scan QR code for genuine medicine
     */
    public function test_pharmacy_verification_genuine_medicine(): void
    {
        $response = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.verification.verify'), [
            'qr_payload' => $this->batch->batch_number,
            'location_city' => 'Metropolis',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('verification_result');
        $result = session('verification_result');

        $this->assertEquals('genuine', $result['result']);
        $this->assertEquals(0, $result['risk_score']);
        $this->assertEquals($this->batch->batch_number, $result['batch_number']);
    }

    /**
     * Test Item 64: Verification - Flagged recalled medicine
     */
    public function test_pharmacy_verification_recalled_medicine_alert(): void
    {
        // Mark batch as recalled
        $this->batch->update([
            'status' => 'recalled',
            'recall_reason' => 'Particulate contamination detected in quality audit.',
        ]);

        $response = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.verification.verify'), [
            'qr_payload' => $this->batch->batch_number,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('verification_result');
        $result = session('verification_result');

        $this->assertEquals('recalled', $result['result']);
        $this->assertEquals(100, $result['risk_score']);
        $this->assertStringContainsString('DO NOT DISPENSE', $result['alert_message']);
    }

    /**
     * Test Item 64: Verification - Expired medicine alert
     */
    public function test_pharmacy_verification_expired_medicine_alert(): void
    {
        // Set batch expiry to the past
        $this->batch->update([
            'status' => 'approved',
            'expiry_date' => Carbon::now()->subMonths(1),
        ]);

        $response = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.verification.verify'), [
            'qr_payload' => $this->batch->batch_number,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('verification_result');
        $result = session('verification_result');

        $this->assertEquals('expired', $result['result']);
        $this->assertEquals(80, $result['risk_score']);
        $this->assertStringContainsString('EXPIRED', $result['alert_message']);
    }

    /**
     * Test Item 65 & 67: Inventory - Manual direct intake & catalog view
     */
    public function test_pharmacy_inventory_view_and_manual_stock_intake(): void
    {
        $response = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.inventory.store'), [
            'item_name' => 'Paracetamol 650mg Extra',
            'batch_number' => 'BAT-PCM-2026-90',
            'dosage_form' => 'Tablet',
            'category' => 'Analgesics',
            'current_stock' => 200,
            'reorder_level' => 30,
            'unit_price' => 8.50,
            'storage_location' => 'Shelf C-01',
            'expiry_date' => Carbon::now()->addYear()->format('Y-m-d'),
        ]);

        $response->assertRedirect(route('pharmacy.inventory.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pharmacy_inventories', [
            'user_id' => $this->pharmacyUser->id,
            'item_name' => 'Paracetamol 650mg Extra',
            'current_stock' => 200,
            'unit_price' => 8.50,
        ]);

        $indexResponse = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.inventory.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Paracetamol 650mg Extra');
    }

    /**
     * Test Item 65 & 67: Inventory - Update stock level & parameters
     */
    public function test_pharmacy_inventory_update_stock_and_reorder_level(): void
    {
        $inventory = PharmacyInventory::create([
            'user_id' => $this->pharmacyUser->id,
            'item_name' => 'Ibuprofen 400mg',
            'batch_number' => 'BAT-IBU-101',
            'current_stock' => 50,
            'reorder_level' => 15,
            'unit_price' => 6.00,
            'status' => 'in_stock',
            'expiry_date' => Carbon::now()->addMonths(12),
        ]);

        $updateResponse = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.inventory.update-stock', $inventory->id), [
            'current_stock' => 10, // Drop below reorder level (15)
            'reorder_level' => 15,
            'unit_price' => 6.50,
            'storage_location' => 'Shelf D-02',
            'status' => 'in_stock',
        ]);

        $updateResponse->assertRedirect();
        $updateResponse->assertSessionHas('success');

        $inventory->refresh();
        $this->assertEquals(10, $inventory->current_stock);
        $this->assertEquals(6.50, $inventory->unit_price);
        $this->assertEquals('low_stock', $inventory->status); // auto updated to low_stock
    }

    /**
     * Test Item 66: Sales & Dispensing - Record sale via POS, deduct stock, and generate receipt
     */
    public function test_pharmacy_sales_pos_dispensing_deducts_inventory_and_generates_receipt(): void
    {
        $inventory = PharmacyInventory::create([
            'user_id' => $this->pharmacyUser->id,
            'item_name' => 'Cetirizine 10mg',
            'batch_number' => 'BAT-CET-55',
            'current_stock' => 100,
            'reorder_level' => 10,
            'unit_price' => 12.00,
            'status' => 'in_stock',
            'expiry_date' => Carbon::now()->addYear(),
        ]);

        $posResponse = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.sales.store'), [
            'customer_name' => 'John Patient',
            'customer_phone' => '+1555111222',
            'prescription_number' => 'RX-9901-ALLERGY',
            'doctor_name' => 'Dr. Wilson MD',
            'payment_method' => 'card',
            'discount_amount' => 2.00,
            'tax_amount' => 1.00,
            'notes' => '1 tablet before sleep',
            'items' => [
                [
                    'pharmacy_inventory_id' => $inventory->id,
                    'quantity' => 5,
                    'unit_price' => 12.00,
                ],
            ],
        ]);

        // Expect redirect to sales receipt
        $posResponse->assertRedirect();
        $posResponse->assertSessionHas('success');

        // Verify stock deducted: 100 - 5 = 95
        $inventory->refresh();
        $this->assertEquals(95, $inventory->current_stock);

        // Verify sale record created: (5 * 12) - 2 + 1 = 59.00
        $sale = PharmacySale::where('user_id', $this->pharmacyUser->id)->latest()->first();
        $this->assertNotNull($sale);
        $this->assertEquals('John Patient', $sale->customer_name);
        $this->assertEquals(60.00, $sale->subtotal);
        $this->assertEquals(59.00, $sale->total_amount);

        // Verify receipt view
        $receiptResponse = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.sales.show', $sale->id));
        $receiptResponse->assertStatus(200);
        $receiptResponse->assertSee($sale->receipt_number);
        $receiptResponse->assertSee('John Patient');
        $receiptResponse->assertSee('Cetirizine 10mg');
    }

    /**
     * Test Item 66: Sales - Block dispensing if item is recalled or expired
     */
    public function test_pharmacy_sales_blocks_dispensing_recalled_or_expired_stock(): void
    {
        $recalledInventory = PharmacyInventory::create([
            'user_id' => $this->pharmacyUser->id,
            'item_name' => 'Recalled Syrups',
            'batch_number' => 'BAT-RECALLED-01',
            'current_stock' => 50,
            'reorder_level' => 10,
            'unit_price' => 15.00,
            'status' => 'recalled',
            'expiry_date' => Carbon::now()->addYear(),
        ]);

        $response = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.sales.store'), [
            'customer_name' => 'Walk-in',
            'payment_method' => 'cash',
            'items' => [
                [
                    'pharmacy_inventory_id' => $recalledInventory->id,
                    'quantity' => 1,
                    'unit_price' => 15.00,
                ],
            ],
        ]);

        $response->assertSessionHas('error');
        $recalledInventory->refresh();
        $this->assertEquals(50, $recalledInventory->current_stock); // No stock deducted
    }

    /**
     * Test Item 68: Returns - Return medicine to distributor and deduct stock
     */
    public function test_pharmacy_returns_initiates_rma_and_deducts_inventory(): void
    {
        $inventory = PharmacyInventory::create([
            'user_id' => $this->pharmacyUser->id,
            'distributor_id' => $this->distributorUser->id,
            'item_name' => 'Damaged Packaging Vials',
            'batch_number' => 'BAT-VIAL-99',
            'current_stock' => 40,
            'reorder_level' => 5,
            'unit_price' => 20.00,
            'status' => 'in_stock',
            'expiry_date' => Carbon::now()->addMonths(6),
        ]);

        $response = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.returns.store'), [
            'pharmacy_inventory_id' => $inventory->id,
            'quantity_returned' => 10,
            'return_reason' => 'damaged',
            'distributor_id' => $this->distributorUser->id,
            'notes' => 'Cracked outer carton during shelf stocking',
        ]);

        $response->assertRedirect(route('pharmacy.returns.index'));
        $response->assertSessionHas('success');

        // Stock decreased: 40 - 10 = 30
        $inventory->refresh();
        $this->assertEquals(30, $inventory->current_stock);

        $this->assertDatabaseHas('pharmacy_returns', [
            'user_id' => $this->pharmacyUser->id,
            'distributor_id' => $this->distributorUser->id,
            'batch_number' => 'BAT-VIAL-99',
            'quantity_returned' => 10,
            'return_reason' => 'damaged',
            'status' => 'pending',
        ]);
    }

    /**
     * Test Item 69: Recalls - View notices and block recalled medicine from stock
     */
    public function test_pharmacy_recalls_view_and_block_quarantine_stock(): void
    {
        $inventory = PharmacyInventory::create([
            'user_id' => $this->pharmacyUser->id,
            'item_name' => 'Safety Alert Formulation',
            'batch_number' => 'BAT-ALERT-77',
            'current_stock' => 80,
            'reorder_level' => 10,
            'unit_price' => 14.00,
            'status' => 'in_stock',
            'expiry_date' => Carbon::now()->addYear(),
        ]);

        $response = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.recalls.block', $inventory->id), [
            'action' => 'recalled',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $inventory->refresh();
        $this->assertEquals('recalled', $inventory->status);
    }

    /**
     * Test Item 69: Recalls - Unblock stock if verified cleared
     */
    public function test_pharmacy_recalls_unblock_stock(): void
    {
        $inventory = PharmacyInventory::create([
            'user_id' => $this->pharmacyUser->id,
            'item_name' => 'Cleared Formulation',
            'batch_number' => 'BAT-CLEARED-88',
            'current_stock' => 60,
            'reorder_level' => 10,
            'unit_price' => 14.00,
            'status' => 'quarantined',
            'expiry_date' => Carbon::now()->addYear(),
        ]);

        $response = $this->actingAs($this->pharmacyUser)->post(route('pharmacy.recalls.unblock', $inventory->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $inventory->refresh();
        $this->assertEquals('in_stock', $inventory->status);
    }

    /**
     * Test Item 70: Alerts - Low stock view
     */
    public function test_pharmacy_alerts_low_stock_view(): void
    {
        PharmacyInventory::create([
            'user_id' => $this->pharmacyUser->id,
            'item_name' => 'Low Stock SKU',
            'batch_number' => 'BAT-LOW-01',
            'current_stock' => 3,
            'reorder_level' => 20,
            'unit_price' => 5.00,
            'status' => 'low_stock',
            'expiry_date' => Carbon::now()->addYear(),
        ]);

        $response = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.alerts.low-stock'));
        $response->assertStatus(200);
        $response->assertSee('Low Stock SKU');
        $response->assertSee('Reorder');
    }

    /**
     * Test Item 71: Alerts - Expiry view
     */
    public function test_pharmacy_alerts_expiry_view(): void
    {
        PharmacyInventory::create([
            'user_id' => $this->pharmacyUser->id,
            'item_name' => 'Expiring Soon SKU',
            'batch_number' => 'BAT-EXP-01',
            'current_stock' => 15,
            'reorder_level' => 5,
            'unit_price' => 10.00,
            'status' => 'in_stock',
            'expiry_date' => Carbon::now()->addDays(20),
        ]);

        $response = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.alerts.expiry'));
        $response->assertStatus(200);
        $response->assertSee('Expiring Soon SKU');
    }

    /**
     * Test Item 72: Reports - Inventory report and CSV download
     */
    public function test_pharmacy_inventory_report_and_csv_export(): void
    {
        PharmacyInventory::create([
            'user_id' => $this->pharmacyUser->id,
            'item_name' => 'Audit Report Item',
            'batch_number' => 'BAT-RPT-01',
            'current_stock' => 50,
            'reorder_level' => 10,
            'unit_price' => 15.00,
            'status' => 'in_stock',
            'expiry_date' => Carbon::now()->addYear(),
        ]);

        $viewResponse = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.reports.inventory'));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Audit Report Item');
        $viewResponse->assertSee('$750.00'); // 50 * 15

        $exportResponse = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.reports.inventory.export'));
        $exportResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', $exportResponse->headers->get('Content-Type'));
    }

    /**
     * Test Item 73: Reports - Sales report and CSV download
     */
    public function test_pharmacy_sales_report_and_csv_export(): void
    {
        $sale = PharmacySale::create([
            'invoice_number' => 'REC-RPT-2026-001',
            'user_id' => $this->pharmacyUser->id,
            'customer_name' => 'Audit Customer',
            'dispensed_at' => Carbon::now(),
            'subtotal' => 100.00,
            'total_amount' => 100.00,
            'payment_method' => 'cash',
            'payment_status' => 'completed',
        ]);

        $viewResponse = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.reports.sales'));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('REC-RPT-2026-001');

        $exportResponse = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.reports.sales.export'));
        $exportResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', $exportResponse->headers->get('Content-Type'));
    }

    /**
     * Test Security: Unauthorized user (e.g. manufacturer) cannot access pharmacy routes
     */
    public function test_unauthorized_user_cannot_access_pharmacy_routes(): void
    {
        $response = $this->actingAs($this->manufacturerUser)->get(route('pharmacy.dashboard'));
        $response->assertStatus(403);
    }

    /**
     * Test Item 69 Bugfix: Search on pharmacy recalls by product name executes without SQL column error
     */
    public function test_pharmacy_recalls_search_by_product_name_does_not_crash(): void
    {
        Recall::create([
            'user_id' => $this->manufacturerUser->id,
            'recall_number' => 'RCL-TEST-99',
            'product_id' => $this->product->id,
            'product_batch_id' => $this->batch->id,
            'manufacturer_id' => $this->manufacturerUser->id,
            'title' => 'Quality safety testing recall',
            'reason_description' => 'Quality testing issue',
            'recall_class' => 'Class II',
            'status' => 'active',
            'initiated_at' => now(),
        ]);

        $response = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.recalls.index', ['search' => 'Amoxicillin']));
        $response->assertStatus(200);
        $response->assertSee('RCL-TEST-99');
    }

    /**
     * Test Item 61: Receiving check physical quantity endpoint and discrepancy tracking
     */
    public function test_pharmacy_receiving_physical_quantity_check_flow(): void
    {
        $shipment = Shipment::create([
            'tracking_number' => 'TRK-QTY-CHECK-01',
            'sender_id' => $this->distributorUser->id,
            'receiver_id' => $this->pharmacyUser->id,
            'receiver_name' => $this->pharmacyUser->name,
            'distributor_id' => $this->distributorUser->id,
            'pharmacy_id' => $this->pharmacyUser->id,
            'product_id' => $this->product->id,
            'product_batch_id' => $this->batch->id,
            'product_name' => $this->product->product_name,
            'batch_number' => $this->batch->batch_number,
            'quantity' => 100,
            'status' => 'delivered',
            'receiving_status' => 'pending',
            'origin_address' => 'Central Hub',
            'destination_address' => 'Dispensary Dock',
        ]);

        // Submit physical check with discrepancy (95 units instead of 100)
        $response = $this->actingAs($this->pharmacyUser)
            ->post(route('pharmacy.receiving.check-quantity', $shipment->id), [
                'received_quantity' => 95,
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('shipments', [
            'id' => $shipment->id,
            'received_quantity' => 95,
            'receiving_status' => 'verified_quantity',
        ]);

        $detailResponse = $this->actingAs($this->pharmacyUser)->get(route('pharmacy.receiving.show', $shipment->id));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('95 units');
        $detailResponse->assertSee('short of manifest');
    }

    /**
     * Test Item 66: POS sale with online/upi payment method saves cleanly without enum truncation
     */
    public function test_pharmacy_sales_pos_online_payment_method_saves_cleanly(): void
    {
        $inventory = PharmacyInventory::create([
            'user_id' => $this->pharmacyUser->id,
            'item_name' => 'Amoxil Test POS',
            'batch_number' => 'BAT-POS-ONLINE',
            'current_stock' => 100,
            'reorder_level' => 10,
            'unit_price' => 25.00,
            'status' => 'in_stock',
            'expiry_date' => Carbon::now()->addYear(),
        ]);

        $payload = [
            'customer_name' => 'Sarah Connor',
            'payment_method' => 'online', // tests conversion to 'upi'
            'items' => [
                [
                    'pharmacy_inventory_id' => $inventory->id,
                    'quantity' => 2,
                    'unit_price' => 25.00,
                ],
            ],
        ];

        $response = $this->actingAs($this->pharmacyUser)
            ->post(route('pharmacy.sales.store'), $payload);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('pharmacy_sales', [
            'customer_name' => 'Sarah Connor',
            'payment_method' => 'upi',
            'total_amount' => 50.00,
        ]);

        // Inventory should be decremented from 100 to 98
        $this->assertEquals(98, $inventory->fresh()->current_stock);
    }
}
