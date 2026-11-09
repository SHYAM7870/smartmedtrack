<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Complaint;
use App\Models\DistributorProfile;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Shipment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DistributorPanelFunctionalityTest extends TestCase
{
    use RefreshDatabase;

    private User $distributorUser;
    private User $manufacturerUser;
    private Product $product;
    private ProductBatch $batch;

    protected function setUp(): void
    {
        parent::setUp();

        // Create an approved distributor user
        $this->distributorUser = User::create([
            'name' => 'Apex Pharma Distribution',
            'first_name' => 'Apex',
            'last_name' => 'Distribution',
            'email' => 'contact@apexpharma.test',
            'password' => Hash::make('password123'),
            'role' => 'distributor_pharmacy',
            'status' => 'approved',
            'phone' => '+1987654321',
        ]);

        // Create an approved manufacturer user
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
            'batch_number' => 'AMX-2026-B900',
            'gtin' => '08901234567890',
            'manufacturing_date' => Carbon::now()->subMonths(1),
            'expiry_date' => Carbon::now()->addYears(2),
            'quantity' => 10000,
            'unit_of_measurement' => 'bottles',
            'status' => 'active',
        ]);
    }

    /**
     * Company Profile: View Company Profile
     */
    public function test_distributor_can_view_company_profile_page_and_auto_provisions_if_missing(): void
    {
        $response = $this->actingAs($this->distributorUser)
            ->get(route('distributor.profile'));

        $response->assertStatus(200);
        $response->assertSee('Company Profile');
        $response->assertSee('Distribution Licenses');
        $response->assertSee('Distributor Profile');
        $response->assertSee('Regulatory Licensing');
        $response->assertSee($this->distributorUser->name);

        $this->assertDatabaseHas('distributor_profiles', [
            'user_id' => $this->distributorUser->id,
            'organization_name' => 'Apex Distribution',
        ]);
    }

    /**
     * Company Profile: Update Company Profile
     */
    public function test_distributor_can_update_company_profile_with_enterprise_attributes(): void
    {
        Storage::fake('public');

        // Existing profile
        DistributorProfile::create([
            'user_id' => $this->distributorUser->id,
            'organization_name' => 'Old Apex Distributor',
            'organization_type' => 'distributor',
            'license_number' => 'DIST-OLD-11',
            'address' => 'Old Address 101',
            'city' => 'Old City',
            'state' => 'Old State',
            'pin_code' => '110001',
        ]);

        $logoFile = UploadedFile::fake()->create('dist_logo.png', 100, 'image/png');
        $documentFile = UploadedFile::fake()->create('gdp_license.pdf', 500, 'application/pdf');

        $updateData = [
            'organization_name' => 'Apex National Distribution Hub',
            'organization_type' => 'distributor',
            'registration_number' => 'REG-DIST-8849',
            'license_number' => 'DL-998822-WH',
            'gdp_license' => 'WHO-GDP-9901-2026',
            'tax_gst_number' => 'GSTIN27AABCA1234F1Z1',
            'address' => 'Plot 45, Pharma City Central',
            'warehouse_location' => 'Cold Logistics Hub B, Unit 4',
            'city' => 'Metropolis',
            'state' => 'Maharashtra',
            'pin_code' => '400001',
            'contact_number' => '+91 98765 43210',
            'official_email' => 'logistics@apexdistribution.test',
            'authorized_person' => 'Dr. Robert Harrison',
            'cold_storage_capacity' => '15,000 cu.m (-20°C to +8°C)',
            'certifications' => 'WHO-GDP, ISO 9001:2015, FDA Compliant',
            'logo' => $logoFile,
            'document_file' => $documentFile,
        ];

        $response = $this->actingAs($this->distributorUser)
            ->post(route('distributor.profile.update'), $updateData);

        $response->assertRedirect();
        $response->assertSessionHas('success_message', 'Organization company profile updated successfully.');

        $this->assertDatabaseHas('distributor_profiles', [
            'user_id' => $this->distributorUser->id,
            'organization_name' => 'Apex National Distribution Hub',
            'license_number' => 'DL-998822-WH',
            'gdp_license' => 'WHO-GDP-9901-2026',
            'warehouse_location' => 'Cold Logistics Hub B, Unit 4',
            'cold_storage_capacity' => '15,000 cu.m (-20°C to +8°C)',
            'city' => 'Metropolis',
            'pin_code' => '400001',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->distributorUser->id,
            'action' => 'Distributor Company Profile Updated',
            'category' => 'profile',
        ]);
    }

    /**
     * 41. Receiving: View incoming shipment
     */
    public function test_41_distributor_can_view_incoming_shipment_list_and_details(): void
    {
        $shipment = Shipment::create([
            'tracking_number' => 'TRK-INC-2026-001',
            'sender_id' => $this->manufacturerUser->id,
            'receiver_id' => $this->distributorUser->id,
            'receiver_name' => $this->distributorUser->name,
            'batch_id' => $this->batch->id,
            'product_name' => $this->product->product_name,
            'quantity' => 2500,
            'origin_address' => 'BioPharma Plant 1, Pharma Valley',
            'destination_address' => 'Apex Warehouse Dock 4, Metropolis',
            'status' => 'in_transit',
            'receiving_status' => 'pending',
            'dispatched_at' => Carbon::now()->subDays(2),
            'estimated_delivery' => Carbon::now()->addDay(),
        ]);

        // Index
        $indexResponse = $this->actingAs($this->distributorUser)
            ->get(route('distributor.receiving.index'));

        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('TRK-INC-2026-001');
        $indexResponse->assertSee($this->product->product_name);
        $indexResponse->assertSee('2,500');

        // Show
        $showResponse = $this->actingAs($this->distributorUser)
            ->get(route('distributor.receiving.show', $shipment->id));

        $showResponse->assertStatus(200);
        $showResponse->assertSee('TRK-INC-2026-001');
        $showResponse->assertSee('AMX-2026-B900');
        $showResponse->assertSee('Inbound Pending');
    }

    /**
     * 42. Receiving: Check quantity
     */
    public function test_42_distributor_can_verify_and_check_physical_quantity(): void
    {
        $shipment = Shipment::create([
            'tracking_number' => 'TRK-INC-2026-002',
            'sender_id' => $this->manufacturerUser->id,
            'receiver_id' => $this->distributorUser->id,
            'receiver_name' => $this->distributorUser->name,
            'batch_id' => $this->batch->id,
            'product_name' => $this->product->product_name,
            'quantity' => 1500,
            'origin_address' => 'BioPharma Plant 1',
            'destination_address' => 'Apex Warehouse Dock 4',
            'status' => 'in_transit',
            'receiving_status' => 'pending',
        ]);

        $response = $this->actingAs($this->distributorUser)
            ->post(route('distributor.receiving.check-quantity', $shipment->id), [
                'received_quantity' => 1500,
                'verification_notes' => '100% outer carton barcode count verified by dock scanner.',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success_message');

        $this->assertDatabaseHas('shipments', [
            'id' => $shipment->id,
            'received_quantity' => 1500,
            'receiving_status' => 'verified_quantity',
            'received_by' => $this->distributorUser->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->distributorUser->id,
            'action' => 'Shipment Quantity Count Verified',
            'category' => 'shipment',
        ]);
    }

    /**
     * 43. Receiving: Accept shipment
     */
    public function test_43_distributor_can_accept_incoming_shipment_into_inventory(): void
    {
        $shipment = Shipment::create([
            'tracking_number' => 'TRK-INC-2026-003',
            'sender_id' => $this->manufacturerUser->id,
            'receiver_id' => $this->distributorUser->id,
            'receiver_name' => $this->distributorUser->name,
            'batch_id' => $this->batch->id,
            'product_name' => $this->product->product_name,
            'quantity' => 3000,
            'origin_address' => 'BioPharma Plant 1',
            'destination_address' => 'Apex Warehouse Dock 4',
            'status' => 'in_transit',
            'receiving_status' => 'pending',
        ]);

        $response = $this->actingAs($this->distributorUser)
            ->post(route('distributor.receiving.accept', $shipment->id), [
                'storage_section' => 'Cold Vault Section B-12',
                'acceptance_notes' => 'Seals intact, temperature sensors recorded nominal +4.1°C throughout transit.',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success_message');

        $this->assertDatabaseHas('shipments', [
            'id' => $shipment->id,
            'status' => 'delivered',
            'receiving_status' => 'accepted',
            'received_quantity' => 3000,
            'received_by' => $this->distributorUser->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->distributorUser->id,
            'action' => 'Incoming Shipment Accepted & Stocked',
            'category' => 'shipment',
        ]);

        $this->assertDatabaseHas('distributor_inventories', [
            'user_id' => $this->distributorUser->id,
            'current_stock' => 3000,
            'storage_location' => 'Cold Vault Section B-12',
        ]);

        $this->assertDatabaseHas('inventory_adjustments', [
            'user_id' => $this->distributorUser->id,
            'adjustment_type' => 'intake_shipment',
            'quantity_change' => 3000,
        ]);
    }

    /**
     * 44. Receiving: Report shipment issue
     */
    public function test_44_distributor_can_report_shipment_issue_and_file_incident_ticket(): void
    {
        $shipment = Shipment::create([
            'tracking_number' => 'TRK-INC-2026-004',
            'sender_id' => $this->manufacturerUser->id,
            'receiver_id' => $this->distributorUser->id,
            'receiver_name' => $this->distributorUser->name,
            'batch_id' => $this->batch->id,
            'product_name' => $this->product->product_name,
            'quantity' => 500,
            'origin_address' => 'BioPharma Plant 1',
            'destination_address' => 'Apex Warehouse Dock 4',
            'status' => 'in_transit',
            'receiving_status' => 'pending',
        ]);

        $response = $this->actingAs($this->distributorUser)
            ->post(route('distributor.receiving.report-issue', $shipment->id), [
                'issue_type' => 'temperature_violation',
                'severity' => 'critical',
                'issue_description' => 'Cold chain temperature logger recorded 18.5°C for 6 consecutive hours during transit.',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('warning_message');

        $this->assertDatabaseHas('shipments', [
            'id' => $shipment->id,
            'receiving_status' => 'issue_reported',
            'issue_type' => 'temperature_violation',
            'received_by' => $this->distributorUser->id,
        ]);

        // Verified incident was filed in complaints registry
        $this->assertDatabaseHas('complaints', [
            'user_id' => $this->distributorUser->id,
            'batch_number' => $this->batch->batch_number,
            'severity' => 'critical',
            'status' => 'investigating',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->distributorUser->id,
            'action' => 'Shipment Issue Discrepancy Filed',
            'category' => 'security',
        ]);
    }

    /**
     * Verification: Verify medicine (Genuine, Expired, Recalled, and Counterfeit)
     */
    public function test_distributor_can_view_verification_hub_and_verify_genuine_medicine(): void
    {
        $response = $this->actingAs($this->distributorUser)
            ->get(route('distributor.verification.index'));

        $response->assertStatus(200);
        $response->assertSee('Medicine Verification');
        $response->assertSee('Anti-Counterfeit Scanner');

        // Verify genuine batch
        $verifyResponse = $this->actingAs($this->distributorUser)
            ->post(route('distributor.verification.verify'), [
                'qr_payload' => $this->batch->batch_number,
                'location_city' => 'Metropolis Central Vault',
            ]);

        $verifyResponse->assertRedirect();
        $verifyResponse->assertSessionHas('verification_result');

        $this->assertDatabaseHas('verification_logs', [
            'batch_id' => $this->batch->id,
            'product_name' => $this->product->product_name,
            'result' => 'genuine',
            'scanned_by_type' => 'distributor',
            'location_city' => 'Metropolis Central Vault',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->distributorUser->id,
            'action' => 'Distributor Medicine Verification Performed',
            'category' => 'security',
        ]);
    }

    public function test_distributor_verification_flags_counterfeit_payloads(): void
    {
        $verifyResponse = $this->actingAs($this->distributorUser)
            ->post(route('distributor.verification.verify'), [
                'qr_payload' => 'UNREGISTERED-COUNTERFEIT-QR-CODE-1092',
                'location_city' => 'Metropolis Dock',
            ]);

        $verifyResponse->assertRedirect();
        $verifyResponse->assertSessionHas('verification_result');

        $this->assertDatabaseHas('verification_logs', [
            'product_name' => 'Unknown Unregistered Drug',
            'result' => 'counterfeit',
            'risk_score' => 95,
            'scanned_by_type' => 'distributor',
        ]);
    }

    /**
     * 46. Inventory: View stock
     */
    public function test_46_distributor_can_view_warehouse_stock_inventory(): void
    {
        $inventory = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'item_name' => 'Amoxicillin 500mg Trihydrate',
            'generic_name' => 'Amoxicillin',
            'category' => 'Antibiotics',
            'dosage_form' => 'Capsule',
            'strength' => '500mg',
            'batch_number' => 'AMX-2026-B900',
            'current_stock' => 1250,
            'reorder_level' => 100,
            'storage_location' => 'Cold Vault Bay A-2',
            'expiry_date' => Carbon::now()->addYears(2),
            'unit_price' => 18.50,
            'unit_of_measurement' => 'Boxes',
            'status' => 'in_stock',
        ]);

        $response = $this->actingAs($this->distributorUser)
            ->get(route('distributor.inventory.index'));

        $response->assertStatus(200);
        $response->assertSee('Warehouse Inventory');
        $response->assertSee('Amoxicillin 500mg Trihydrate');
        $response->assertSee('1,250');
        $response->assertSee('Cold Vault Bay A-2');
    }

    /**
     * 46b. Inventory: View stock with linked product and manufacturer relationships (Tests regression for product.user / manufacturer relation)
     */
    public function test_46b_distributor_inventory_loads_correctly_with_linked_product_and_manufacturer(): void
    {
        // Give manufacturer a profile
        \App\Models\ManufacturerProfile::create([
            'user_id' => $this->manufacturerUser->id,
            'company_name' => 'BioPharma Lab Global Ltd',
            'license_number' => 'MFG-GLOBAL-2026',
            'registration_number' => 'REG-MFG-9901',
            'address' => '400 Science Park Drive',
            'city' => 'Boston',
            'state' => 'MA',
            'pin_code' => '02108',
        ]);

        $inventory = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'product_id' => $this->product->id,
            'product_batch_id' => $this->batch->id,
            'manufacturer_id' => $this->manufacturerUser->id,
            'manufacturer_source_type' => 'existing',
            'item_name' => $this->product->product_name,
            'generic_name' => $this->product->generic_name,
            'category' => $this->product->category,
            'dosage_form' => $this->product->dosage_form,
            'strength' => $this->product->strength,
            'batch_number' => $this->batch->batch_number,
            'current_stock' => 1250,
            'reorder_level' => 100,
            'storage_location' => 'Cold Vault Bay A-2',
            'expiry_date' => Carbon::now()->addYears(2),
            'unit_price' => 18.50,
            'unit_of_measurement' => 'bottles',
            'status' => 'in_stock',
        ]);

        $response = $this->actingAs($this->distributorUser)
            ->get(route('distributor.inventory.index'));

        $response->assertStatus(200);
        $response->assertSee('BioPharma Lab Global Ltd');
        $response->assertSee('Warehouse Inventory');
        $response->assertSee('AMX-2026-B900');
        $this->assertEquals('BioPharma Lab Global Ltd', $inventory->source_display_name);
    }

    /**
     * 46c. Inventory: View stock with other external supplier and invoice document
     */
    public function test_46c_distributor_inventory_loads_with_other_custom_supplier_and_invoice(): void
    {
        $inventory = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'manufacturer_source_type' => 'other',
            'custom_manufacturer_name' => 'Apex Overseas Pharma Corp',
            'custom_manufacturer_details' => 'Facility Plant 4, Berlin Germany. GMP-1092',
            'invoice_file' => 'invoices/sample_inv.pdf',
            'item_name' => 'Cephalexin 500mg Oral',
            'generic_name' => 'Cephalexin',
            'category' => 'Antibiotics',
            'dosage_form' => 'Capsule',
            'strength' => '500mg',
            'batch_number' => 'CPH-2026-09',
            'current_stock' => 800,
            'reorder_level' => 50,
            'storage_location' => 'Shelf C-1',
            'expiry_date' => Carbon::now()->addYears(1),
            'unit_price' => 24.00,
            'unit_of_measurement' => 'Boxes',
            'status' => 'in_stock',
        ]);

        $response = $this->actingAs($this->distributorUser)
            ->get(route('distributor.inventory.index'));

        $response->assertStatus(200);
        $response->assertSee('Apex Overseas Pharma Corp');
        $response->assertSee('External Supplier');
        $this->assertEquals('Apex Overseas Pharma Corp', $inventory->source_display_name);
    }

    /**
     * 47. Inventory: Update stock
     */
    public function test_47_distributor_can_update_stock_and_record_adjustments(): void
    {
        $inventory = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'item_name' => 'Paracetamol 650mg Fast-Action',
            'generic_name' => 'Acetaminophen',
            'category' => 'Analgesics & Pain',
            'dosage_form' => 'Tablet',
            'strength' => '650mg',
            'batch_number' => 'PARA-2026-X11',
            'current_stock' => 500,
            'reorder_level' => 80,
            'storage_location' => 'Main Bay 3',
            'expiry_date' => Carbon::now()->addYears(3),
            'unit_price' => 5.20,
            'unit_of_measurement' => 'Boxes',
            'status' => 'in_stock',
        ]);

        // Add 300 units
        $response = $this->actingAs($this->distributorUser)
            ->post(route('distributor.inventory.update-stock', $inventory->id), [
                'adjustment_type' => 'add_stock',
                'adjustment_quantity' => 300,
                'reorder_level' => 100,
                'storage_location' => 'Main Bay 3 / Shelf B',
                'unit_price' => 5.20,
                'reason' => 'Restock shipment received from manufacturer dock intake',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success_message');

        $this->assertDatabaseHas('distributor_inventories', [
            'id' => $inventory->id,
            'current_stock' => 800,
            'reorder_level' => 100,
            'storage_location' => 'Main Bay 3 / Shelf B',
            'status' => 'in_stock',
        ]);

        $this->assertDatabaseHas('inventory_adjustments', [
            'inventory_id' => $inventory->id,
            'user_id' => $this->distributorUser->id,
            'adjustment_type' => 'add_stock',
            'quantity_before' => 500,
            'quantity_change' => 300,
            'quantity_after' => 800,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->distributorUser->id,
            'action' => 'Distributor Stock Quantity Updated',
            'category' => 'inventory',
        ]);
    }

    /**
     * 48. Orders: Receive pharmacy order
     */
    public function test_48_distributor_can_receive_and_view_pharmacy_orders(): void
    {
        $inventory = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'item_name' => 'Ciprofloxacin 500mg USP',
            'generic_name' => 'Ciprofloxacin',
            'category' => 'Antibiotics',
            'dosage_form' => 'Tablet',
            'strength' => '500mg',
            'batch_number' => 'CIPRO-2026-A1',
            'current_stock' => 1000,
            'reorder_level' => 50,
            'storage_location' => 'Main Bay 2',
            'unit_price' => 22.00,
            'unit_of_measurement' => 'Boxes',
            'status' => 'in_stock',
        ]);

        // Receive order
        $orderData = [
            'pharmacy_name' => 'City Care Community Pharmacy',
            'pharmacy_license' => 'PHARM-REG-7711',
            'contact_person' => 'Dr. Jessica Taylor',
            'contact_phone' => '+1 555 444 3333',
            'contact_email' => 'care@citycarepharmacy.test',
            'delivery_address' => '100 Medical Center Blvd, Suite 4',
            'requested_delivery_date' => Carbon::now()->addDays(2)->format('Y-m-d'),
            'priority' => 'high',
            'payment_status' => 'credit_30_days',
            'items' => [
                [
                    'inventory_id' => $inventory->id,
                    'quantity_ordered' => 150,
                ],
            ],
        ];

        $postResp = $this->actingAs($this->distributorUser)
            ->post(route('distributor.orders.store'), $orderData);

        $postResp->assertRedirect();
        $postResp->assertSessionHas('success_message');

        $this->assertDatabaseHas('pharmacy_orders', [
            'distributor_id' => $this->distributorUser->id,
            'pharmacy_name' => 'City Care Community Pharmacy',
            'total_amount' => 3300.00,
            'status' => 'pending',
        ]);

        // View orders listing
        $viewResp = $this->actingAs($this->distributorUser)
            ->get(route('distributor.orders.index'));

        $viewResp->assertStatus(200);
        $viewResp->assertSee('Pharmacy Purchase Orders');
        $viewResp->assertSee('City Care Community Pharmacy');
        $viewResp->assertSee('$3,300.00');
    }

    /**
     * 49. Orders: Approve pharmacy order and allocate stock
     */
    public function test_49_distributor_can_approve_pharmacy_order_and_allocate_stock(): void
    {
        $inventory = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'item_name' => 'Azithromycin 250mg Z-Pak',
            'generic_name' => 'Azithromycin',
            'category' => 'Antibiotics',
            'dosage_form' => 'Tablet',
            'strength' => '250mg',
            'batch_number' => 'AZM-2026-X8',
            'current_stock' => 500,
            'reorder_level' => 40,
            'storage_location' => 'Bay 4',
            'unit_price' => 30.00,
            'unit_of_measurement' => 'Boxes',
            'status' => 'in_stock',
        ]);

        $order = \App\Models\PharmacyOrder::create([
            'order_number' => 'RX-ORD-2026-9901',
            'distributor_id' => $this->distributorUser->id,
            'pharmacy_name' => 'Green Valley Hospital Pharmacy',
            'delivery_address' => '99 Health Parkway',
            'order_date' => now(),
            'priority' => 'urgent',
            'payment_status' => 'paid',
            'total_amount' => 3000.00,
            'status' => 'pending',
        ]);

        \App\Models\PharmacyOrderItem::create([
            'pharmacy_order_id' => $order->id,
            'inventory_id' => $inventory->id,
            'item_name' => $inventory->item_name,
            'dosage_form' => $inventory->dosage_form,
            'strength' => $inventory->strength,
            'batch_number' => $inventory->batch_number,
            'quantity_ordered' => 100,
            'quantity_fulfilled' => 0,
            'unit_price' => 30.00,
            'total_price' => 3000.00,
            'unit_of_measurement' => 'Boxes',
        ]);

        // Approve Order
        $approveResp = $this->actingAs($this->distributorUser)
            ->post(route('distributor.orders.approve', $order->id), [
                'approval_notes' => 'Allocated 100 boxes from Bay 4 for express hospital dispatch.',
            ]);

        $approveResp->assertRedirect();
        $approveResp->assertSessionHas('success_message');

        $this->assertDatabaseHas('pharmacy_orders', [
            'id' => $order->id,
            'status' => 'approved',
            'approved_by' => $this->distributorUser->id,
        ]);

        // Stock decreased from 500 to 400
        $this->assertDatabaseHas('distributor_inventories', [
            'id' => $inventory->id,
            'current_stock' => 400,
        ]);

        $this->assertDatabaseHas('inventory_adjustments', [
            'inventory_id' => $inventory->id,
            'user_id' => $this->distributorUser->id,
            'adjustment_type' => 'dispatch_order',
            'quantity_before' => 500,
            'quantity_change' => -100,
            'quantity_after' => 400,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->distributorUser->id,
            'action' => 'Pharmacy Order Approved & Dispatched',
            'category' => 'orders',
        ]);
    }

    /**
     * 50. Shipments: Create pharmacy shipment
     */
    public function test_50_distributor_can_create_pharmacy_shipment(): void
    {
        $inventory = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'item_name' => 'Metformin 500mg ER',
            'generic_name' => 'Metformin',
            'category' => 'Cardiovascular',
            'dosage_form' => 'Tablet',
            'strength' => '500mg',
            'batch_number' => 'MET-2026-B1',
            'current_stock' => 800,
            'reorder_level' => 50,
            'storage_location' => 'Main Bay 1',
            'unit_price' => 10.00,
            'unit_of_measurement' => 'Boxes',
            'status' => 'in_stock',
        ]);

        $shipmentData = [
            'receiver_name' => 'Mercy General Hospital Pharmacy',
            'destination_address' => '200 Health Boulevard, Wing C',
            'inventory_id' => $inventory->id,
            'quantity' => 120,
            'estimated_delivery' => Carbon::now()->addDays(2)->format('Y-m-d'),
            'origin_address' => 'Apex Central Warehouse Bay 1',
        ];

        $response = $this->actingAs($this->distributorUser)
            ->post(route('distributor.shipments.store'), $shipmentData);

        $response->assertRedirect();
        $response->assertSessionHas('success_message');

        $this->assertDatabaseHas('shipments', [
            'sender_id' => $this->distributorUser->id,
            'receiver_name' => 'Mercy General Hospital Pharmacy',
            'product_name' => 'Metformin 500mg ER',
            'quantity' => 120,
            'status' => 'in_transit',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->distributorUser->id,
            'action' => 'Pharmacy Shipment Dispatched',
            'category' => 'shipment',
        ]);

        $inventory->refresh();
        $this->assertEquals(680, $inventory->current_stock);

        $this->assertDatabaseHas('inventory_adjustments', [
            'inventory_id' => $inventory->id,
            'user_id' => $this->distributorUser->id,
            'adjustment_type' => 'dispatch_shipment',
            'quantity_change' => -120,
            'quantity_after' => 680,
        ]);
    }

    /**
     * 51. Shipments: Track delivery & telemetry
     */
    public function test_51_distributor_can_track_shipment_and_update_telemetry(): void
    {
        $shipment = Shipment::create([
            'tracking_number' => 'TRK-PHARM-2026-8801',
            'sender_id' => $this->distributorUser->id,
            'receiver_name' => 'Riverside Community Clinic',
            'product_name' => 'Omeprazole 20mg Delayed-Release',
            'quantity' => 60,
            'origin_address' => 'Apex Central Logistics Hub',
            'destination_address' => '45 River Road',
            'status' => 'in_transit',
            'receiving_status' => 'pending',
            'dispatched_at' => now(),
            'estimated_delivery' => Carbon::now()->addDay(),
            'temperature_alert' => false,
        ]);

        // Track / View details
        $viewResp = $this->actingAs($this->distributorUser)
            ->get(route('distributor.shipments.show', $shipment->id));

        $viewResp->assertStatus(200);
        $viewResp->assertSee('TRK-PHARM-2026-8801');
        $viewResp->assertSee('Riverside Community Clinic');
        $viewResp->assertSee('In Transit');

        // Update status to delivered with temperature alert toggle
        $statusResp = $this->actingAs($this->distributorUser)
            ->post(route('distributor.shipments.update-status', $shipment->id), [
                'status' => 'delivered',
                'temperature_alert' => 0,
            ]);

        $statusResp->assertRedirect();
        $statusResp->assertSessionHas('success_message');

        $this->assertDatabaseHas('shipments', [
            'id' => $shipment->id,
            'status' => 'delivered',
            'receiving_status' => 'accepted',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->distributorUser->id,
            'action' => 'Shipment Delivery Status Updated',
            'category' => 'shipment',
        ]);
    }

    /**
     * Validation checks on Distributor Profile
     */
    public function test_distributor_profile_validation_requires_critical_fields(): void
    {
        $response = $this->actingAs($this->distributorUser)
            ->post(route('distributor.profile.update'), [
                'organization_name' => '',
                'organization_type' => 'invalid_type',
                'license_number' => '',
                'address' => '',
                'city' => '',
                'state' => '',
                'pin_code' => '',
            ]);

        $response->assertSessionHasErrors([
            'organization_name',
            'organization_type',
            'license_number',
            'address',
            'city',
            'state',
            'pin_code',
        ]);
    }

    /**
     * 52. Returns: Handle returns
     */
    public function test_52_distributor_can_log_and_handle_returns(): void
    {
        $inventory = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'item_name' => 'Amoxicillin 500mg Trihydrate',
            'generic_name' => 'Amoxicillin',
            'category' => 'Antibiotics',
            'dosage_form' => 'Capsule',
            'strength' => '500mg',
            'batch_number' => $this->batch->batch_number,
            'current_stock' => 100,
            'reorder_level' => 20,
            'storage_location' => 'Vault A',
            'expiry_date' => Carbon::now()->addYear(),
            'unit_price' => 15.00,
            'unit_of_measurement' => 'Boxes',
            'status' => 'in_stock',
        ]);

        // View returns list
        $listResponse = $this->actingAs($this->distributorUser)
            ->get(route('distributor.returns.index'));

        $listResponse->assertStatus(200);
        $listResponse->assertSee('Pharmacy & Customer Returns (RMA)', false);


        // Log a return with disposition pending_inspection
        $storeResponse = $this->actingAs($this->distributorUser)
            ->post(route('distributor.returns.store'), [
                'source_type' => 'pharmacy',
                'client_name' => 'Metro Care Pharmacy',
                'inventory_id' => $inventory->id,
                'item_name' => 'Amoxicillin 500mg Trihydrate',
                'batch_number' => $this->batch->batch_number,
                'quantity_returned' => 45,
                'return_reason' => 'wrong_item',
                'condition' => 'unopened_salable',
                'disposition' => 'pending_inspection',
                'inspection_notes' => 'Pharmacy received 45 extra units not in initial purchase order.',
            ]);

        $storeResponse->assertRedirect();
        $storeResponse->assertSessionHas('success_message');

        $returnRecord = \App\Models\DistributorReturn::where('client_name', 'Metro Care Pharmacy')->first();
        $this->assertNotNull($returnRecord);
        $this->assertEquals('pending_inspection', $returnRecord->disposition);
        $this->assertEquals(45, $returnRecord->quantity_returned);
        $this->assertStringStartsWith('RMA-', $returnRecord->return_number);

        // View return details
        $showResponse = $this->actingAs($this->distributorUser)
            ->get(route('distributor.returns.show', $returnRecord->id));

        $showResponse->assertStatus(200);
        $showResponse->assertSee($returnRecord->return_number);
        $showResponse->assertSee('Metro Care Pharmacy');

        // Update disposition to restocked_inventory
        $dispositionResponse = $this->actingAs($this->distributorUser)
            ->post(route('distributor.returns.update-disposition', $returnRecord->id), [
                'disposition' => 'restocked_inventory',
                'condition' => 'unopened_salable',
                'inspection_notes' => 'Seal verified intact, cold chain loggers compliant. Product eligible for restock.',
            ]);

        $dispositionResponse->assertRedirect();
        $dispositionResponse->assertSessionHas('success_message');

        $returnRecord->refresh();
        $this->assertEquals('restocked_inventory', $returnRecord->disposition);
        $this->assertEquals($this->distributorUser->id, $returnRecord->processed_by);

        // Verify inventory increased by 45 (100 + 45 = 145)
        $this->assertDatabaseHas('distributor_inventories', [
            'id' => $inventory->id,
            'current_stock' => 145,
        ]);

        $this->assertDatabaseHas('inventory_adjustments', [
            'inventory_id' => $inventory->id,
            'adjustment_type' => 'return_restock',
            'quantity_change' => 45,
            'quantity_after' => 145,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->distributorUser->id,
            'action' => 'Return RMA Disposition Updated',
        ]);
    }

    /**
     * Recalls: Handle recalled stock
     */
    public function test_distributor_can_view_active_recalls_and_quarantine_stock(): void
    {
        $recall = \App\Models\Recall::create([
            'recall_number' => 'RCL-2026-TEST-99',
            'user_id' => $this->manufacturerUser->id,
            'product_id' => $this->product->id,
            'product_batch_id' => $this->batch->id,
            'title' => 'Urgent Dissolution Defect Recall',
            'recall_class' => 'class_1',
            'recall_reason_category' => 'quality_defect',
            'reason_description' => 'Sub-potent dissolution rate detected in stability retention samples.',
            'action_required' => 'Halt distribution immediately and quarantine existing stock.',
            'affected_quantity' => 1000,
            'status' => 'initiated',
        ]);

        $inventory = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'item_name' => $this->product->product_name,
            'generic_name' => $this->product->generic_name,
            'category' => 'Antibiotics',
            'dosage_form' => 'Tablet',
            'strength' => '500mg',
            'batch_number' => $this->batch->batch_number,
            'current_stock' => 200,
            'reorder_level' => 30,
            'storage_location' => 'Main Bay 2',
            'expiry_date' => Carbon::now()->addYear(),
            'unit_price' => 20.00,
            'unit_of_measurement' => 'Boxes',
            'status' => 'in_stock',
        ]);

        // 1. View recalls list
        $listResp = $this->actingAs($this->distributorUser)
            ->get(route('distributor.recalls.index'));

        $listResp->assertStatus(200);
        $listResp->assertSee('RCL-2026-TEST-99');
        $listResp->assertSee('Urgent Dissolution Defect Recall');

        // 2. View single recall
        $showResp = $this->actingAs($this->distributorUser)
            ->get(route('distributor.recalls.show', $recall->id));

        $showResp->assertStatus(200);
        $showResp->assertSee('RCL-2026-TEST-99');
        $showResp->assertSee('200 units');

        // 3. Quarantine warehouse stock
        $quarantineResp = $this->actingAs($this->distributorUser)
            ->post(route('distributor.recalls.quarantine', $recall->id), [
                'quarantine_location' => 'Vault Bay Q-9 (Secured)',
                'quarantine_notes' => 'Quarantined all 200 units following Class 1 directive.',
            ]);

        $quarantineResp->assertRedirect();
        $quarantineResp->assertSessionHas('success_message');

        $inventory->refresh();
        $this->assertEquals('recalled_quarantine', $inventory->status);
        $this->assertEquals('Vault Bay Q-9 (Secured)', $inventory->storage_location);

        $this->assertDatabaseHas('inventory_adjustments', [
            'inventory_id' => $inventory->id,
            'adjustment_type' => 'recalled_quarantine',
        ]);

        // 4. Intake return from pharmacy
        $pharmacyReturnResp = $this->actingAs($this->distributorUser)
            ->post(route('distributor.recalls.pharmacy-return', $recall->id), [
                'pharmacy_name' => 'St. Luke Community Pharmacy',
                'pharmacy_location' => 'Metropolis Branch 4',
                'quantity_returned' => 30,
                'lot_condition' => 'sealed',
                'inspection_notes' => 'Intact packaging returned by pharmacy staff.',
            ]);

        $pharmacyReturnResp->assertRedirect();
        $pharmacyReturnResp->assertSessionHas('success_message');

        $this->assertDatabaseHas('recall_returns', [
            'recall_id' => $recall->id,
            'returned_by_user_id' => $this->distributorUser->id,
            'source_name' => 'St. Luke Community Pharmacy',
            'quantity_returned' => 30,
        ]);

        // 5. Dispatch recalled units back to manufacturer
        $dispatchResp = $this->actingAs($this->distributorUser)
            ->post(route('distributor.recalls.return-to-manufacturer', $recall->id), [
                'quantity_to_ship' => 200,
                'carrier_name' => 'PharmaSecure Reverse Logistics',
                'tracking_code' => 'TRK-REV-TEST-001',
                'shipping_notes' => 'Returning 200 quarantined units for destruction protocol.',
            ]);

        $dispatchResp->assertRedirect();
        $dispatchResp->assertSessionHas('success_message');

        $this->assertDatabaseHas('shipments', [
            'tracking_number' => 'TRK-REV-TEST-001',
            'sender_id' => $this->distributorUser->id,
            'receiver_id' => $this->manufacturerUser->id,
            'quantity' => 200,
            'status' => 'in_transit',
        ]);

        $inventory->refresh();
        $this->assertEquals(0, $inventory->current_stock);
    }

    /**
     * 54. Alerts: Low stock alert
     */
    public function test_54_distributor_low_stock_alerts_and_reorder_threshold(): void
    {
        $item1 = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'item_name' => 'Azithromycin 250mg Film-Coated',
            'generic_name' => 'Azithromycin',
            'category' => 'Antibiotics',
            'dosage_form' => 'Tablet',
            'strength' => '250mg',
            'batch_number' => 'AZI-2026-LOW-01',
            'current_stock' => 15,
            'reorder_level' => 50,
            'storage_location' => 'Bay 4',
            'expiry_date' => Carbon::now()->addYear(),
            'unit_price' => 22.00,
            'unit_of_measurement' => 'Boxes',
            'status' => 'low_stock',
        ]);

        $item2 = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'item_name' => 'Ibuprofen 400mg Softgel',
            'generic_name' => 'Ibuprofen',
            'category' => 'Analgesics',
            'dosage_form' => 'Capsule',
            'strength' => '400mg',
            'batch_number' => 'IBU-2026-OUT-02',
            'current_stock' => 0,
            'reorder_level' => 100,
            'storage_location' => 'Bay 5',
            'expiry_date' => Carbon::now()->addYear(),
            'unit_price' => 12.00,
            'unit_of_measurement' => 'Boxes',
            'status' => 'out_of_stock',
        ]);

        // 1. View low stock alerts page
        $response = $this->actingAs($this->distributorUser)
            ->get(route('distributor.alerts.low-stock'));

        $response->assertStatus(200);
        $response->assertSee('Low Stock & Reorder Alerts', false);
        $response->assertSee('Azithromycin 250mg Film-Coated');
        $response->assertSee('Ibuprofen 400mg Softgel');
        $response->assertSee('Out of Stock');

        // 2. Filter by out_of_stock severity
        $filterResponse = $this->actingAs($this->distributorUser)
            ->get(route('distributor.alerts.low-stock', ['severity' => 'out_of_stock']));

        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Ibuprofen 400mg Softgel');
        $filterResponse->assertDontSee('Azithromycin 250mg Film-Coated');

        // 3. Update reorder threshold
        $updateResp = $this->actingAs($this->distributorUser)
            ->post(route('distributor.alerts.reorder-level', $item1->id), [
                'reorder_level' => 10,
            ]);

        $updateResp->assertRedirect();
        $updateResp->assertSessionHas('success_message');

        $item1->refresh();
        $this->assertEquals(10, $item1->reorder_level);
        $this->assertEquals('in_stock', $item1->status); // 15 > 10 => in_stock
    }

    /**
     * 55. Alerts: Expiry alert
     */
    public function test_55_distributor_expiry_alerts_and_quarantine(): void
    {
        $expiredItem = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'item_name' => 'Cough Syrup Formula X',
            'generic_name' => 'Dextromethorphan',
            'category' => 'Respiratory',
            'dosage_form' => 'Syrup',
            'strength' => '100ml',
            'batch_number' => 'EXP-BATCH-001',
            'current_stock' => 80,
            'reorder_level' => 20,
            'storage_location' => 'Main Bay A-1',
            'expiry_date' => Carbon::now()->subDays(5),
            'unit_price' => 8.50,
            'unit_of_measurement' => 'Bottles',
            'status' => 'in_stock',
        ]);

        $nearExpiryItem = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'item_name' => 'Salbutamol Inhaler 100mcg',
            'generic_name' => 'Salbutamol',
            'category' => 'Respiratory',
            'dosage_form' => 'Inhaler',
            'strength' => '100mcg',
            'batch_number' => 'NEAR-EXP-002',
            'current_stock' => 120,
            'reorder_level' => 30,
            'storage_location' => 'Main Bay A-2',
            'expiry_date' => Carbon::now()->addDays(20),
            'unit_price' => 14.00,
            'unit_of_measurement' => 'Units',
            'status' => 'in_stock',
        ]);

        // 1. View expiry alerts page
        $response = $this->actingAs($this->distributorUser)
            ->get(route('distributor.alerts.expiry'));

        $response->assertStatus(200);
        $response->assertSee('Batch Expiry & Quality Alerts', false);
        $response->assertSee('EXP-BATCH-001');
        $response->assertSee('NEAR-EXP-002');
        $response->assertSee('EXPIRED');

        // 2. Filter by 30_days timeframe
        $filterResponse = $this->actingAs($this->distributorUser)
            ->get(route('distributor.alerts.expiry', ['timeframe' => '30_days']));

        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('NEAR-EXP-002');
        $filterResponse->assertDontSee('EXP-BATCH-001');

        // 3. Quarantine expired stock
        $quarantineResp = $this->actingAs($this->distributorUser)
            ->post(route('distributor.alerts.quarantine-expiry', $expiredItem->id), [
                'quarantine_location' => 'Quarantine Vault E-9',
                'quarantine_reason' => 'Expired batch flagged during morning inspection.',
            ]);

        $quarantineResp->assertRedirect();
        $quarantineResp->assertSessionHas('success_message');

        $expiredItem->refresh();
        $this->assertEquals('recalled_quarantine', $expiredItem->status);
        $this->assertEquals('Quarantine Vault E-9', $expiredItem->storage_location);

        $this->assertDatabaseHas('inventory_adjustments', [
            'inventory_id' => $expiredItem->id,
            'adjustment_type' => 'expiry_quarantine',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->distributorUser->id,
            'action' => 'Warehouse Stock Quarantined on Expiry Alert',
        ]);
    }

    /**
     * 56. Reports: Stock report
     */
    public function test_56_distributor_stock_report_and_csv_export(): void
    {
        $item = \App\Models\DistributorInventory::create([
            'user_id' => $this->distributorUser->id,
            'item_name' => 'Metformin 500mg Extended-Release',
            'generic_name' => 'Metformin Hydrochloride',
            'category' => 'Antidiabetic',
            'dosage_form' => 'Tablet',
            'strength' => '500mg',
            'batch_number' => 'MET-2026-REP-01',
            'current_stock' => 500,
            'reorder_level' => 100,
            'storage_location' => 'Bay 7',
            'expiry_date' => Carbon::now()->addYear(),
            'unit_price' => 10.00,
            'unit_of_measurement' => 'Boxes',
            'status' => 'in_stock',
        ]);

        // 1. View Stock Report
        $response = $this->actingAs($this->distributorUser)
            ->get(route('distributor.reports.stock'));

        $response->assertStatus(200);
        $response->assertSee('Warehouse Stock & Valuation Report', false);
        $response->assertSee('Metformin 500mg Extended-Release');
        $response->assertSee('$5,000.00'); // 500 * $10

        // 2. Export Stock CSV
        $csvResponse = $this->actingAs($this->distributorUser)
            ->get(route('distributor.reports.stock.export'));

        $csvResponse->assertStatus(200);
        $this->assertTrue($csvResponse->headers->get('content-type') === 'text/csv; charset=UTF-8' || str_contains($csvResponse->headers->get('content-type'), 'text/csv'));
    }

    /**
     * 57. Reports: Shipment report
     */
    public function test_57_distributor_shipment_report_and_csv_export(): void
    {
        // Outbound shipment
        $outbound = Shipment::create([
            'tracking_number' => 'TRK-REP-OUT-001',
            'sender_id' => $this->distributorUser->id,
            'receiver_name' => 'City General Clinic',
            'batch_id' => $this->batch->id,
            'product_name' => $this->product->product_name,
            'quantity' => 100,
            'carrier_name' => 'Apex Express',
            'origin_address' => 'Distributor Hub',
            'destination_address' => 'City General',
            'status' => 'delivered',
            'receiving_status' => 'accepted',
            'dispatched_at' => now()->subDay(),
            'delivered_at' => now(),
            'temperature_alert' => false,
        ]);

        // Inbound shipment
        $inbound = Shipment::create([
            'tracking_number' => 'TRK-REP-IN-002',
            'sender_id' => $this->manufacturerUser->id,
            'receiver_id' => $this->distributorUser->id,
            'receiver_name' => $this->distributorUser->name,
            'batch_id' => $this->batch->id,
            'product_name' => $this->product->product_name,
            'quantity' => 400,
            'carrier_name' => 'ColdFleet Logistics',
            'origin_address' => 'Mfr Plant',
            'destination_address' => 'Distributor Dock',
            'status' => 'in_transit',
            'receiving_status' => 'pending',
            'temperature_alert' => true,
        ]);

        // 1. View Shipment Report
        $response = $this->actingAs($this->distributorUser)
            ->get(route('distributor.reports.shipments'));

        $response->assertStatus(200);
        $response->assertSee('Shipment & Logistics Analytics Report', false);
        $response->assertSee('TRK-REP-OUT-001');
        $response->assertSee('TRK-REP-IN-002');
        $response->assertSee('ColdFleet Logistics');

        // 2. Filter by direction (outbound)
        $outboundFilter = $this->actingAs($this->distributorUser)
            ->get(route('distributor.reports.shipments', ['direction' => 'outbound']));

        $outboundFilter->assertStatus(200);
        $outboundFilter->assertSee('TRK-REP-OUT-001');
        $outboundFilter->assertDontSee('TRK-REP-IN-002');

        // 3. Export Shipment CSV
        $csvResponse = $this->actingAs($this->distributorUser)
            ->get(route('distributor.reports.shipments.export'));

        $csvResponse->assertStatus(200);
        $this->assertTrue($csvResponse->headers->get('content-type') === 'text/csv; charset=UTF-8' || str_contains($csvResponse->headers->get('content-type'), 'text/csv'));
    }

    /**
     * Test adding stock item with an existing registered manufacturer
     */
    public function test_distributor_can_add_stock_from_existing_registered_manufacturer(): void
    {
        $payload = [
            'item_name' => 'Ciprofloxacin 500mg USP',
            'generic_name' => 'Ciprofloxacin',
            'category' => 'Antibiotics',
            'dosage_form' => 'Tablet',
            'strength' => '500mg',
            'batch_number' => 'CIPRO-2026-REG1',
            'current_stock' => 750,
            'reorder_level' => 150,
            'storage_location' => 'Bay 4 / Shelf C',
            'expiry_date' => Carbon::now()->addYears(2)->format('Y-m-d'),
            'unit_price' => 14.50,
            'unit_of_measurement' => 'Boxes',
            'notes' => 'Direct supply from verified origin facility',
            'manufacturer_source_type' => 'existing',
            'manufacturer_id' => $this->manufacturerUser->id,
        ];

        $response = $this->actingAs($this->distributorUser)
            ->post(route('distributor.inventory.store'), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success_message');

        $this->assertDatabaseHas('distributor_inventories', [
            'user_id' => $this->distributorUser->id,
            'item_name' => 'Ciprofloxacin 500mg USP',
            'batch_number' => 'CIPRO-2026-REG1',
            'current_stock' => 750,
            'manufacturer_source_type' => 'existing',
            'manufacturer_id' => $this->manufacturerUser->id,
            'custom_manufacturer_name' => null,
        ]);

        $viewResponse = $this->actingAs($this->distributorUser)
            ->get(route('distributor.inventory.index'));

        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Ciprofloxacin 500mg USP');
        $viewResponse->assertSee('Registered Manufacturer');
        $viewResponse->assertSee($this->manufacturerUser->name);
    }

    /**
     * Test adding stock item with an external / other manufacturer, custom details, and invoice file upload
     */
    public function test_distributor_can_add_stock_from_other_external_manufacturer_with_details_and_invoice(): void
    {
        Storage::fake('public');

        $invoiceFile = UploadedFile::fake()->create('supplier_invoice_2026.pdf', 500, 'application/pdf');

        $payload = [
            'item_name' => 'Omeprazole 20mg Delayed-Release',
            'generic_name' => 'Omeprazole',
            'category' => 'General',
            'dosage_form' => 'Capsule',
            'strength' => '20mg',
            'batch_number' => 'OMP-EXT-9921',
            'current_stock' => 1200,
            'reorder_level' => 200,
            'storage_location' => 'Warehouse Section D / Cold Bay',
            'expiry_date' => Carbon::now()->addYears(3)->format('Y-m-d'),
            'unit_price' => 9.80,
            'unit_of_measurement' => 'Bottles',
            'notes' => 'Direct import under licensed import declaration',
            'manufacturer_source_type' => 'other',
            'custom_manufacturer_name' => 'Pfizer Global Biologics',
            'custom_manufacturer_details' => 'Origin: Puurs Facility, Belgium. License: BE-MFG-9021. Contact: logistics@pfizer.test',
            'invoice_file' => $invoiceFile,
        ];

        $response = $this->actingAs($this->distributorUser)
            ->post(route('distributor.inventory.store'), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success_message');

        $inventory = \App\Models\DistributorInventory::where('batch_number', 'OMP-EXT-9921')->first();
        $this->assertNotNull($inventory);
        $this->assertEquals('other', $inventory->manufacturer_source_type);
        $this->assertEquals('Pfizer Global Biologics', $inventory->custom_manufacturer_name);
        $this->assertStringContainsString('Puurs Facility', $inventory->custom_manufacturer_details);
        $this->assertNotNull($inventory->invoice_file);
        $this->assertNull($inventory->manufacturer_id);

        Storage::disk('public')->assertExists($inventory->invoice_file);

        $viewResponse = $this->actingAs($this->distributorUser)
            ->get(route('distributor.inventory.index'));

        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Omeprazole 20mg Delayed-Release');
        $viewResponse->assertSee('External Supplier');
        $viewResponse->assertSee('Pfizer Global Biologics');
        $viewResponse->assertSee('View Invoice');
    }
}





