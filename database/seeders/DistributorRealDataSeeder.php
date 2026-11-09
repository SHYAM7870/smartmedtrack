<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Shipment;
use App\Models\DistributorProfile;
use App\Models\DistributorInventory;
use App\Models\InventoryAdjustment;
use App\Models\PharmacyOrder;
use App\Models\PharmacyOrderItem;
use App\Models\DistributorReturn;
use App\Models\Recall;
use App\Models\RecallReturn;
use App\Models\AuditLog;
use Carbon\Carbon;
use Illuminate\Support\Str;

class DistributorRealDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Identify or retrieve primary manufacturer
        $manufacturer = User::where('role', 'manufacturer')->first();
        if (!$manufacturer) {
            $manufacturer = User::create([
                'name' => 'Cipla BioPharma Manufacturing Ltd',
                'first_name' => 'Cipla',
                'last_name' => 'BioPharma',
                'email' => 'mfg.real@smartmedtrack.com',
                'password' => bcrypt('password123'),
                'role' => 'manufacturer',
                'status' => 'approved',
                'phone' => '+919830011223',
            ]);
        }

        // 2. Identify all distributors in the system to seed rich realistic data
        $distributors = User::where('role', 'distributor_pharmacy')->get();
        if ($distributors->isEmpty()) {
            $distributors = collect([
                User::create([
                    'name' => 'Apex Healthcare Distribution Ltd',
                    'first_name' => 'Apex',
                    'last_name' => 'Logistics',
                    'email' => 'shyam@gmail.com',
                    'password' => bcrypt('password123'),
                    'role' => 'distributor_pharmacy',
                    'status' => 'approved',
                    'phone' => '+919831155678',
                ])
            ]);
        }

        // Ensure real catalog products exist
        $productsData = [
            [
                'product_name' => 'Amoxicillin 500mg Trihydrate',
                'generic_name' => 'Amoxicillin',
                'brand_name' => 'Amoxil-Care',
                'dosage_form' => 'Capsule',
                'strength' => '500mg',
                'category' => 'Antibiotics',
                'classification' => 'Prescription (Rx)',
                'unit_of_measurement' => 'Boxes',
                'registration_number' => 'REG-AMX-9988',
                'batch_number' => 'AMX-2026-B900',
                'gtin' => '08901234567890',
                'unit_price' => 14.50,
                'current_stock' => 3500,
                'reorder_level' => 600,
                'storage_location' => 'Cold Vault Bay A-2',
                'expiry_date' => Carbon::now()->addMonths(18),
                'status' => 'in_stock',
            ],
            [
                'product_name' => 'Paracetamol 650mg Extra-Relief',
                'generic_name' => 'Acetaminophen',
                'brand_name' => 'DoloFast',
                'dosage_form' => 'Tablet',
                'strength' => '650mg',
                'category' => 'Analgesics & Pain',
                'classification' => 'Over The Counter (OTC)',
                'unit_of_measurement' => 'Boxes',
                'registration_number' => 'REG-PAR-2211',
                'batch_number' => 'PAR-2026-B502',
                'gtin' => '08901234567891',
                'unit_price' => 4.25,
                'current_stock' => 8400,
                'reorder_level' => 1200,
                'storage_location' => 'Ambient Bay C-1',
                'expiry_date' => Carbon::now()->addMonths(24),
                'status' => 'in_stock',
            ],
            [
                'product_name' => 'Metformin 500mg Extended-Release',
                'generic_name' => 'Metformin HCl',
                'brand_name' => 'GlycoControl ER',
                'dosage_form' => 'Tablet',
                'strength' => '500mg',
                'category' => 'Cardiovascular',
                'classification' => 'Prescription (Rx)',
                'unit_of_measurement' => 'Boxes',
                'registration_number' => 'REG-MET-3344',
                'batch_number' => 'MET-2026-B101',
                'gtin' => '08901234567892',
                'unit_price' => 8.50,
                'current_stock' => 6200,
                'reorder_level' => 800,
                'storage_location' => 'Rack D-3 / Shelf 2',
                'expiry_date' => Carbon::now()->addMonths(22),
                'status' => 'in_stock',
            ],
            [
                'product_name' => 'Azithromycin 250mg Film-Coated',
                'generic_name' => 'Azithromycin Dihydrate',
                'brand_name' => 'ZithroMax-Pro',
                'dosage_form' => 'Tablet',
                'strength' => '250mg',
                'category' => 'Antibiotics',
                'classification' => 'Prescription (Rx)',
                'unit_of_measurement' => 'Boxes',
                'registration_number' => 'REG-AZM-4455',
                'batch_number' => 'AZM-2026-B304',
                'gtin' => '08901234567893',
                'unit_price' => 18.00,
                'current_stock' => 180, // BELOW REORDER POINT (Low stock alert)
                'reorder_level' => 500,
                'storage_location' => 'Bay B-4 / Safety Row',
                'expiry_date' => Carbon::now()->addMonths(14),
                'status' => 'low_stock',
            ],
            [
                'product_name' => 'Ibuprofen 400mg Softgel',
                'generic_name' => 'Ibuprofen',
                'brand_name' => 'AdviRelief',
                'dosage_form' => 'Capsule',
                'strength' => '400mg',
                'category' => 'Analgesics & Pain',
                'classification' => 'Over The Counter (OTC)',
                'unit_of_measurement' => 'Boxes',
                'registration_number' => 'REG-IBU-7711',
                'batch_number' => 'IBU-2026-B009',
                'gtin' => '08901234567894',
                'unit_price' => 6.10,
                'current_stock' => 0, // OUT OF STOCK (Stockout alert)
                'reorder_level' => 300,
                'storage_location' => 'Bay B-1 (Depleted)',
                'expiry_date' => Carbon::now()->addMonths(11),
                'status' => 'out_of_stock',
            ],
            [
                'product_name' => 'Insulin Glargine 100 IU/ml SoluStar',
                'generic_name' => 'Insulin Glargine',
                'brand_name' => 'LantusFlex',
                'dosage_form' => 'Injection',
                'strength' => '100 IU/ml',
                'category' => 'Vaccines & Biologics',
                'classification' => 'Prescription (Rx)',
                'unit_of_measurement' => 'Vials',
                'registration_number' => 'REG-INS-1102',
                'batch_number' => 'INS-2026-B701',
                'gtin' => '08901234567895',
                'unit_price' => 48.00,
                'current_stock' => 1100,
                'reorder_level' => 250,
                'storage_location' => 'Cold Vault Chamber 2 (+4°C Logged)',
                'expiry_date' => Carbon::now()->addMonths(10),
                'status' => 'in_stock',
            ],
            [
                'product_name' => 'Ceftriaxone 1g Powder for Injection',
                'generic_name' => 'Ceftriaxone Sodium',
                'brand_name' => 'Rocephin-Care',
                'dosage_form' => 'Injection',
                'strength' => '1g',
                'category' => 'Antibiotics',
                'classification' => 'Prescription (Rx)',
                'unit_of_measurement' => 'Vials',
                'registration_number' => 'REG-CEF-8820',
                'batch_number' => 'CEF-2026-B812',
                'gtin' => '08901234567896',
                'unit_price' => 22.50,
                'current_stock' => 2400,
                'reorder_level' => 400,
                'storage_location' => 'Injectable Vault B-1',
                'expiry_date' => Carbon::now()->addMonths(16),
                'status' => 'in_stock',
            ],
            [
                'product_name' => 'Ciprofloxacin 500mg Broad-Spectrum',
                'generic_name' => 'Ciprofloxacin HCl',
                'brand_name' => 'Cipro-Max',
                'dosage_form' => 'Tablet',
                'strength' => '500mg',
                'category' => 'Antibiotics',
                'classification' => 'Prescription (Rx)',
                'unit_of_measurement' => 'Boxes',
                'registration_number' => 'REG-CIP-5519',
                'batch_number' => 'NEAR-EXP-002', // NEAR EXPIRY (< 45 days)
                'gtin' => '08901234567897',
                'unit_price' => 11.00,
                'current_stock' => 420,
                'reorder_level' => 200,
                'storage_location' => 'Near-Expiry Holding Bay N-1',
                'expiry_date' => Carbon::now()->addDays(38),
                'status' => 'in_stock',
            ],
            [
                'product_name' => 'Doxycycline 100mg Capsules',
                'generic_name' => 'Doxycycline Hyclate',
                'brand_name' => 'DoxyCare',
                'dosage_form' => 'Capsule',
                'strength' => '100mg',
                'category' => 'Antibiotics',
                'classification' => 'Prescription (Rx)',
                'unit_of_measurement' => 'Boxes',
                'registration_number' => 'REG-DOX-9901',
                'batch_number' => 'EXP-BATCH-001', // EXPIRED LOT
                'gtin' => '08901234567898',
                'unit_price' => 9.50,
                'current_stock' => 150,
                'reorder_level' => 200,
                'storage_location' => 'Quarantine Vault Bay Q-1 (Locked)',
                'expiry_date' => Carbon::now()->subDays(18),
                'status' => 'recalled_quarantine',
            ],
            [
                'product_name' => 'Omeprazole 20mg Delayed-Release',
                'generic_name' => 'Omeprazole Magnesium',
                'brand_name' => 'Prilosec-Direct',
                'dosage_form' => 'Capsule',
                'strength' => '20mg',
                'category' => 'General',
                'classification' => 'Over The Counter (OTC)',
                'unit_of_measurement' => 'Boxes',
                'registration_number' => 'REG-OMP-4409',
                'batch_number' => 'OMP-2026-B440',
                'gtin' => '08901234567899',
                'unit_price' => 7.25,
                'current_stock' => 4800,
                'reorder_level' => 500,
                'storage_location' => 'Ambient Bay C-3',
                'expiry_date' => Carbon::now()->addMonths(20),
                'status' => 'in_stock',
            ],
        ];

        // Seed products and batches under the manufacturer
        $mfgProducts = [];
        $mfgBatches = [];
        foreach ($productsData as $pData) {
            $prod = Product::firstOrCreate(
                ['product_name' => $pData['product_name']],
                [
                    'user_id' => $manufacturer->id,
                    'generic_name' => $pData['generic_name'],
                    'brand_name' => $pData['brand_name'],
                    'dosage_form' => $pData['dosage_form'],
                    'strength' => $pData['strength'],
                    'category' => $pData['category'],
                    'classification' => $pData['classification'],
                    'unit_of_measurement' => $pData['unit_of_measurement'],
                    'registration_number' => $pData['registration_number'],
                    'status' => 'active',
                ]
            );
            $mfgProducts[$pData['product_name']] = $prod;

            $batch = ProductBatch::firstOrCreate(
                ['batch_number' => $pData['batch_number']],
                [
                    'product_id' => $prod->id,
                    'user_id' => $manufacturer->id,
                    'gtin' => $pData['gtin'],
                    'manufacturing_date' => Carbon::now()->subMonths(3),
                    'expiry_date' => $pData['expiry_date'],
                    'quantity' => 15000,
                    'unit_of_measurement' => $pData['unit_of_measurement'],
                    'status' => $pData['status'] === 'recalled_quarantine' ? 'recalled' : 'active',
                ]
            );
            $mfgBatches[$pData['batch_number']] = $batch;
        }

        // Active Safety Recall Directive
        $recalledBatch = $mfgBatches['AMX-2026-B900'] ?? ProductBatch::first();
        $recall = Recall::firstOrCreate(
            ['recall_number' => 'RCL-2026-TEST-99'],
            [
                'user_id' => $manufacturer->id,
                'product_id' => $recalledBatch->product_id,
                'product_batch_id' => $recalledBatch->id,
                'title' => 'Urgent Dissolution Defect Recall: Amoxicillin Trihydrate 500mg',
                'recall_class' => 'class_1',
                'recall_reason_category' => 'dissolution_defect',
                'reason_description' => 'Mandatory CDSCO directive: Lot AMX-2026-B900 failed Stage 2 in-vitro dissolution test. Cease distribution immediately and quarantine existing warehouse stock.',
                'action_required' => 'Cease all pharmacy distribution, lock warehouse inventory into quarantined vault holding, and accept returns from downstream pharmacies.',
                'affected_quantity' => 25000,
                'quarantined_quantity' => 8400,
                'returned_quantity' => 2100,
                'destroyed_quantity' => 0,
                'status' => 'active',
                'initiated_at' => Carbon::now()->subDays(5),
            ]
        );

        // Populate Each Distributor User
        foreach ($distributors as $dist) {
            // A. Company Profile
            DistributorProfile::updateOrCreate(
                ['user_id' => $dist->id],
                [
                    'organization_name' => $dist->name ?: 'Apex Healthcare Distribution Ltd',
                    'organization_type' => 'distributor',
                    'license_number' => 'DL-20B-9982/WB',
                    'gdp_license' => 'GDP-CERT-2026-WHO-04',
                    'registration_number' => 'REG-CIN-U51397WB2026',
                    'tax_gst_number' => '19AAACA8892F1Z4',
                    'address' => 'Logistics Hub 4, Eastern Freight Corridor, Dankuni Industrial Complex',
                    'warehouse_location' => 'Central Cold-Chain Vault Hub, Bays 1 to 6',
                    'city' => 'Kolkata',
                    'state' => 'West Bengal',
                    'pin_code' => '712311',
                    'authorized_person' => 'Dr. Ananya Roy, Lead Pharmacist',
                    'contact_number' => '+91 98311 55678',
                    'official_email' => $dist->email,
                    'cold_storage_capacity' => '12,500 cu.m (-20°C to +8°C dual-zone validated)',
                    'certifications' => 'WHO-GDP Certified, ISO 9001:2015, CDSCO Licensed Wholesaler',
                ]
            );

            // B. Warehouse Inventory & Adjustments
            foreach ($productsData as $pData) {
                $prod = $mfgProducts[$pData['product_name']];
                $batch = $mfgBatches[$pData['batch_number']];

                $inv = DistributorInventory::updateOrCreate(
                    [
                        'user_id' => $dist->id,
                        'batch_number' => $pData['batch_number'],
                    ],
                    [
                        'product_id' => $prod->id,
                        'product_batch_id' => $batch->id,
                        'item_name' => $pData['product_name'],
                        'generic_name' => $pData['generic_name'],
                        'category' => $pData['category'],
                        'dosage_form' => $pData['dosage_form'],
                        'strength' => $pData['strength'],
                        'current_stock' => $pData['current_stock'],
                        'reorder_level' => $pData['reorder_level'],
                        'storage_location' => $pData['storage_location'],
                        'expiry_date' => $pData['expiry_date'],
                        'unit_price' => $pData['unit_price'],
                        'unit_of_measurement' => $pData['unit_of_measurement'],
                        'status' => $pData['status'],
                        'notes' => 'Cold-chain compliant storage verified with electronic temperature monitoring.',
                    ]
                );

                // Initial Intake adjustment
                if ($pData['current_stock'] > 0) {
                    InventoryAdjustment::firstOrCreate(
                        [
                            'inventory_id' => $inv->id,
                            'reason' => 'Initial bulk manufacturer intake & storage assignment',
                        ],
                        [
                            'user_id' => $dist->id,
                            'adjustment_type' => 'intake_shipment',
                            'quantity_before' => 0,
                            'quantity_change' => $pData['current_stock'],
                            'quantity_after' => $pData['current_stock'],
                            'created_at' => Carbon::now()->subDays(12),
                        ]
                    );
                }
            }

            // C. Inbound Shipments from Manufacturers (41 Receiving)
            $suffix = ($dist->email === 'shyam@gmail.com' || $dist->id === 21) ? '' : "-{$dist->id}";

            $inboundConsignments = [
                [
                    'tracking_number' => "TRK-INC-2026-001{$suffix}",
                    'product_name' => 'Amoxicillin 500mg Trihydrate',
                    'batch_id' => $mfgBatches['AMX-2026-B900']->id,
                    'quantity' => 2500,
                    'received_quantity' => 2500,
                    'status' => 'delivered',
                    'receiving_status' => 'accepted',
                    'carrier_name' => 'ColdFleet Express India',
                    'origin_address' => 'Cipla Biotech Park, Unit 3, Kolkata',
                    'destination_address' => 'Apex Central Vault, Dankuni Industrial Complex',
                    'dispatched_at' => Carbon::now()->subDays(4),
                    'received_at' => Carbon::now()->subDays(2),
                    'temperature_alert' => false,
                ],
                [
                    'tracking_number' => "TRK-INC-2026-002{$suffix}",
                    'product_name' => 'Paracetamol 650mg Extra-Relief',
                    'batch_id' => $mfgBatches['PAR-2026-B502']->id,
                    'quantity' => 5000,
                    'received_quantity' => 5000,
                    'status' => 'in_transit',
                    'receiving_status' => 'verified_quantity',
                    'carrier_name' => 'SwiftPharma Cargo',
                    'origin_address' => 'Cipla Formulation Plant, Sector V, Salt Lake',
                    'destination_address' => 'Apex Central Vault, Dankuni Industrial Complex',
                    'dispatched_at' => Carbon::now()->subDays(2),
                    'received_at' => null,
                    'temperature_alert' => false,
                ],
                [
                    'tracking_number' => "TRK-INC-2026-003{$suffix}",
                    'product_name' => 'Insulin Glargine 100 IU/ml SoluStar',
                    'batch_id' => $mfgBatches['INS-2026-B701']->id,
                    'quantity' => 1200,
                    'received_quantity' => null,
                    'status' => 'in_transit',
                    'receiving_status' => 'pending',
                    'carrier_name' => 'MediCold Logistics Fleet',
                    'origin_address' => 'Biotech Cold Hub, Unit 4, Durgapur Expressway',
                    'destination_address' => 'Apex Central Vault, Dankuni Industrial Complex',
                    'dispatched_at' => Carbon::now()->subHours(18),
                    'received_at' => null,
                    'temperature_alert' => false,
                ],
                [
                    'tracking_number' => "TRK-INC-2026-004{$suffix}",
                    'product_name' => 'Azithromycin 250mg Film-Coated',
                    'batch_id' => $mfgBatches['AZM-2026-B304']->id,
                    'quantity' => 3000,
                    'received_quantity' => 2850,
                    'status' => 'in_transit',
                    'receiving_status' => 'issue_reported',
                    'issue_type' => 'quantity_mismatch',
                    'issue_description' => 'Shortage of 150 units detected on pallet 3; outer seal was intact but inner packing count short. Filed incident discrepancy ticket.',
                    'carrier_name' => 'ColdFleet Express India',
                    'origin_address' => 'Cipla Formulation Plant, Sector V, Salt Lake',
                    'destination_address' => 'Apex Central Vault, Dankuni Industrial Complex',
                    'dispatched_at' => Carbon::now()->subDays(3),
                    'received_at' => null,
                    'temperature_alert' => false,
                ],
                [
                    'tracking_number' => "TRK-INC-2026-005{$suffix}",
                    'product_name' => 'Ceftriaxone 1g Powder for Injection',
                    'batch_id' => $mfgBatches['CEF-2026-B812']->id,
                    'quantity' => 2000,
                    'received_quantity' => 2000,
                    'status' => 'delivered',
                    'receiving_status' => 'accepted',
                    'carrier_name' => 'MedTrans Secure Fleet',
                    'origin_address' => 'Cipla Biotech Park, Unit 3, Kolkata',
                    'destination_address' => 'Apex Central Vault, Dankuni Industrial Complex',
                    'dispatched_at' => Carbon::now()->subDays(6),
                    'received_at' => Carbon::now()->subDays(3),
                    'temperature_alert' => false,
                ],
            ];

            foreach ($inboundConsignments as $inb) {
                Shipment::updateOrCreate(
                    ['tracking_number' => $inb['tracking_number']],
                    array_merge($inb, [
                        'sender_id' => $manufacturer->id,
                        'receiver_id' => $dist->id,
                        'receiver_name' => $dist->name ?: 'Apex Healthcare Distribution Ltd',
                        'estimated_delivery' => Carbon::now()->addDays(1),
                        'received_by' => $dist->id,
                    ])
                );
            }

            // D. Pharmacy Purchase Orders (48 & 49 Orders)
            $amxInv = DistributorInventory::where('user_id', $dist->id)->where('batch_number', 'AMX-2026-B900')->first();
            $parInv = DistributorInventory::where('user_id', $dist->id)->where('batch_number', 'PAR-2026-B502')->first();
            $metInv = DistributorInventory::where('user_id', $dist->id)->where('batch_number', 'MET-2026-B101')->first();
            $insInv = DistributorInventory::where('user_id', $dist->id)->where('batch_number', 'INS-2026-B701')->first();

            $ordersData = [
                [
                    'order_number' => "PO-PHARM-2026-8801{$suffix}",
                    'pharmacy_name' => 'City Care Community Pharmacy',
                    'pharmacy_license' => 'PHARM-LIC-3341',
                    'contact_person' => 'Dr. Rajiv Banerjee, Chief Pharmacist',
                    'contact_phone' => '+91 98301 22334',
                    'contact_email' => 'orders@citycarepharmacy.test',
                    'delivery_address' => '45 Rashbehari Avenue, Southern Market, Kolkata 700029',
                    'order_date' => Carbon::now()->subDays(2),
                    'requested_delivery_date' => Carbon::now()->addDays(2),
                    'priority' => 'normal',
                    'payment_status' => 'credit_30_days',
                    'total_amount' => 3300.00,
                    'status' => 'pending', // PENDING ORDER
                    'items' => [
                        [
                            'inventory_id' => $amxInv ? $amxInv->id : null,
                            'item_name' => 'Amoxicillin 500mg Trihydrate',
                            'dosage_form' => 'Capsule',
                            'strength' => '500mg',
                            'batch_number' => 'AMX-2026-B900',
                            'quantity_ordered' => 100,
                            'unit_price' => 14.50,
                            'total_price' => 1450.00,
                            'unit_of_measurement' => 'Boxes',
                        ],
                        [
                            'inventory_id' => $metInv ? $metInv->id : null,
                            'item_name' => 'Metformin 500mg Extended-Release',
                            'dosage_form' => 'Tablet',
                            'strength' => '500mg',
                            'batch_number' => 'MET-2026-B101',
                            'quantity_ordered' => 200,
                            'unit_price' => 8.50,
                            'total_price' => 1700.00,
                            'unit_of_measurement' => 'Boxes',
                        ],
                    ]
                ],
                [
                    'order_number' => "PO-PHARM-2026-8802{$suffix}",
                    'pharmacy_name' => 'St. Jude Memorial Hospital Central Pharmacy',
                    'pharmacy_license' => 'HOSP-LIC-9921',
                    'contact_person' => 'Dr. Meera Sen, Pharmacy Director',
                    'contact_phone' => '+91 98310 99887',
                    'contact_email' => 'procurement@stjudecare.test',
                    'delivery_address' => '742 Park Circus Medical Complex, Emergency Receiving Bay 2',
                    'order_date' => Carbon::now()->subDays(3),
                    'requested_delivery_date' => Carbon::now()->addDays(1),
                    'priority' => 'urgent',
                    'payment_status' => 'paid',
                    'total_amount' => 5280.00,
                    'status' => 'approved', // APPROVED ORDER
                    'approved_at' => Carbon::now()->subDays(2),
                    'approved_by' => $dist->id,
                    'approval_notes' => 'Emergency ICU batch allocation verified. Packed in validated cold transport insulated carton.',
                    'items' => [
                        [
                            'inventory_id' => $insInv ? $insInv->id : null,
                            'item_name' => 'Insulin Glargine 100 IU/ml SoluStar',
                            'dosage_form' => 'Injection',
                            'strength' => '100 IU/ml',
                            'batch_number' => 'INS-2026-B701',
                            'quantity_ordered' => 80,
                            'unit_price' => 48.00,
                            'total_price' => 3840.00,
                            'unit_of_measurement' => 'Vials',
                        ],
                        [
                            'inventory_id' => $amxInv ? $amxInv->id : null,
                            'item_name' => 'Amoxicillin 500mg Trihydrate',
                            'dosage_form' => 'Capsule',
                            'strength' => '500mg',
                            'batch_number' => 'AMX-2026-B900',
                            'quantity_ordered' => 80,
                            'unit_price' => 14.50,
                            'total_price' => 1160.00,
                            'unit_of_measurement' => 'Boxes',
                        ],
                    ]
                ],
                [
                    'order_number' => "PO-PHARM-2026-8803{$suffix}",
                    'pharmacy_name' => 'Sunrise Wellness Clinic Pharmacy',
                    'pharmacy_license' => 'PHARM-LIC-5509',
                    'contact_person' => 'Amit Ghosh',
                    'contact_phone' => '+91 98322 44556',
                    'contact_email' => 'supply@sunrisewellness.test',
                    'delivery_address' => '12 Shakespeare Sarani, Central Avenue',
                    'order_date' => Carbon::now()->subDays(4),
                    'requested_delivery_date' => Carbon::now()->subDays(1),
                    'priority' => 'normal',
                    'payment_status' => 'pending_invoice',
                    'total_amount' => 1700.00,
                    'status' => 'dispatched', // DISPATCHED ORDER
                    'approved_at' => Carbon::now()->subDays(3),
                    'approved_by' => $dist->id,
                    'approval_notes' => 'Approved and dispatched via SwiftPharma vehicle WB-04-E-8812.',
                    'items' => [
                        [
                            'inventory_id' => $parInv ? $parInv->id : null,
                            'item_name' => 'Paracetamol 650mg Extra-Relief',
                            'dosage_form' => 'Tablet',
                            'strength' => '650mg',
                            'batch_number' => 'PAR-2026-B502',
                            'quantity_ordered' => 400,
                            'unit_price' => 4.25,
                            'total_price' => 1700.00,
                            'unit_of_measurement' => 'Boxes',
                        ],
                    ]
                ],
                [
                    'order_number' => "PO-PHARM-2026-8804{$suffix}",
                    'pharmacy_name' => 'Metro Care Pharmacy',
                    'pharmacy_license' => 'PHARM-LIC-EXPIRED',
                    'contact_person' => 'P. Mukherjee',
                    'contact_phone' => '+91 98311 00221',
                    'contact_email' => 'metrocare@kolkatapharm.test',
                    'delivery_address' => '22 College Street, Bowbazar',
                    'order_date' => Carbon::now()->subDays(5),
                    'requested_delivery_date' => Carbon::now()->subDays(2),
                    'priority' => 'normal',
                    'payment_status' => 'pending_invoice',
                    'total_amount' => 950.00,
                    'status' => 'rejected', // REJECTED ORDER
                    'rejection_reason' => 'State drug license expired on 31-Dec-2025. Please provide renewed CDSCO drug sale permit to authorize fulfillment.',
                    'items' => [
                        [
                            'inventory_id' => $amxInv ? $amxInv->id : null,
                            'item_name' => 'Amoxicillin 500mg Trihydrate',
                            'dosage_form' => 'Capsule',
                            'strength' => '500mg',
                            'batch_number' => 'AMX-2026-B900',
                            'quantity_ordered' => 50,
                            'unit_price' => 14.50,
                            'total_price' => 725.00,
                            'unit_of_measurement' => 'Boxes',
                        ],
                    ]
                ],
            ];

            foreach ($ordersData as $oData) {
                $order = PharmacyOrder::updateOrCreate(
                    ['order_number' => $oData['order_number']],
                    [
                        'distributor_id' => $dist->id,
                        'pharmacy_name' => $oData['pharmacy_name'],
                        'pharmacy_license' => $oData['pharmacy_license'],
                        'contact_person' => $oData['contact_person'],
                        'contact_phone' => $oData['contact_phone'],
                        'contact_email' => $oData['contact_email'],
                        'delivery_address' => $oData['delivery_address'],
                        'order_date' => $oData['order_date'],
                        'requested_delivery_date' => $oData['requested_delivery_date'],
                        'priority' => $oData['priority'],
                        'payment_status' => $oData['payment_status'],
                        'total_amount' => $oData['total_amount'],
                        'status' => $oData['status'],
                        'approved_at' => $oData['approved_at'] ?? null,
                        'approved_by' => $oData['approved_by'] ?? null,
                        'approval_notes' => $oData['approval_notes'] ?? null,
                        'rejection_reason' => $oData['rejection_reason'] ?? null,
                    ]
                );

                foreach ($oData['items'] as $item) {
                    PharmacyOrderItem::updateOrCreate(
                        [
                            'pharmacy_order_id' => $order->id,
                            'item_name' => $item['item_name'],
                        ],
                        $item
                    );
                }
            }

            // E. Outbound Deliveries to Pharmacies (50 & 51 Shipments)
            $outboundShipments = [
                [
                    'tracking_number' => "TRK-PHARM-2026-8801{$suffix}",
                    'product_name' => 'Amoxicillin 500mg Trihydrate',
                    'batch_id' => $mfgBatches['AMX-2026-B900']->id,
                    'quantity' => 200,
                    'receiver_name' => 'Riverside Community Clinic',
                    'origin_address' => 'Apex Central Vault, Dankuni Industrial Complex',
                    'destination_address' => '100 Riverside Boulevard, Medical Ward 4',
                    'carrier_name' => 'ColdFleet Logistics',
                    'status' => 'in_transit',
                    'dispatched_at' => Carbon::now()->subHours(6),
                    'estimated_delivery' => Carbon::now()->addHours(18),
                    'delivered_at' => null,
                    'temperature_alert' => false,
                ],
                [
                    'tracking_number' => "TRK-PHARM-2026-8802{$suffix}",
                    'product_name' => 'Insulin Glargine 100 IU/ml SoluStar',
                    'batch_id' => $mfgBatches['INS-2026-B701']->id,
                    'quantity' => 150,
                    'receiver_name' => 'St. Jude Memorial Hospital Central Pharmacy',
                    'origin_address' => 'Apex Central Vault, Dankuni Industrial Complex',
                    'destination_address' => '742 Park Circus Medical Complex, Emergency Receiving Bay 2',
                    'carrier_name' => 'MedTrans Secure Fleet',
                    'status' => 'delivered',
                    'dispatched_at' => Carbon::now()->subDays(2),
                    'estimated_delivery' => Carbon::now()->subDay(),
                    'delivered_at' => Carbon::now()->subDay(),
                    'temperature_alert' => false,
                ],
                [
                    'tracking_number' => "TRK-PHARM-2026-8803{$suffix}",
                    'product_name' => 'Ceftriaxone 1g Powder for Injection',
                    'batch_id' => $mfgBatches['CEF-2026-B812']->id,
                    'quantity' => 120,
                    'receiver_name' => 'Apex Health SuperSpecialty Clinic',
                    'origin_address' => 'Apex Central Vault, Dankuni Industrial Complex',
                    'destination_address' => 'Plot 12, Health City Way, Sector V',
                    'carrier_name' => 'SwiftPharma Cargo',
                    'status' => 'in_transit',
                    'dispatched_at' => Carbon::now()->subHours(10),
                    'estimated_delivery' => Carbon::now()->addHours(12),
                    'delivered_at' => null,
                    'temperature_alert' => true, // Cold-chain breach alert (>8°C logged)
                ],
                [
                    'tracking_number' => "TRK-PHARM-2026-8804{$suffix}",
                    'product_name' => 'Paracetamol 650mg Extra-Relief',
                    'batch_id' => $mfgBatches['PAR-2026-B502']->id,
                    'quantity' => 500,
                    'receiver_name' => 'Sunrise Wellness Clinic Pharmacy',
                    'origin_address' => 'Apex Central Vault, Dankuni Industrial Complex',
                    'destination_address' => '12 Shakespeare Sarani, Central Avenue',
                    'carrier_name' => 'ColdFleet Logistics',
                    'status' => 'delivered',
                    'dispatched_at' => Carbon::now()->subDays(4),
                    'estimated_delivery' => Carbon::now()->subDays(3),
                    'delivered_at' => Carbon::now()->subDays(3),
                    'temperature_alert' => false,
                ],
            ];

            foreach ($outboundShipments as $out) {
                Shipment::updateOrCreate(
                    ['tracking_number' => $out['tracking_number']],
                    array_merge($out, [
                        'sender_id' => $dist->id,
                        'receiver_id' => null,
                    ])
                );
            }

            // F. Customer Returns (52 Returns)
            $returnsData = [
                [
                    'return_number' => "RMA-2026-0041{$suffix}",
                    'source_type' => 'pharmacy',
                    'client_name' => 'Metro Care Pharmacy',
                    'item_name' => 'Amoxicillin 500mg Trihydrate',
                    'batch_number' => 'AMX-2026-B900',
                    'quantity_returned' => 50,
                    'return_reason' => 'wrong_item',
                    'condition' => 'unopened_salable',
                    'disposition' => 'restocked_inventory',
                    'refund_amount' => 725.00,
                    'inspection_notes' => 'Returned unopened cartons in pristine condition. Barcodes verified and stock restocked into Bay A-2.',
                    'received_at' => Carbon::now()->subDays(2),
                    'processed_by' => $dist->id,
                ],
                [
                    'return_number' => "RMA-2026-0042{$suffix}",
                    'source_type' => 'hospital',
                    'client_name' => 'City Care Community Pharmacy',
                    'item_name' => 'Paracetamol 650mg Extra-Relief',
                    'batch_number' => 'PAR-2026-B502',
                    'quantity_returned' => 80,
                    'return_reason' => 'damaged_in_transit',
                    'condition' => 'damaged_outer',
                    'disposition' => 'scheduled_destruction',
                    'refund_amount' => 340.00,
                    'inspection_notes' => 'Courier transit damage; outer carton crushed. Staged in quarantine holding bay for authorized destruction.',
                    'received_at' => Carbon::now()->subDays(4),
                    'processed_by' => $dist->id,
                ],
                [
                    'return_number' => "RMA-2026-0043{$suffix}",
                    'source_type' => 'clinic',
                    'client_name' => 'Sunrise Wellness Clinic Pharmacy',
                    'item_name' => 'Doxycycline 100mg Capsules',
                    'batch_number' => 'EXP-BATCH-001',
                    'quantity_returned' => 40,
                    'return_reason' => 'expired_stock',
                    'condition' => 'quarantined',
                    'disposition' => 'quarantined_vault',
                    'refund_amount' => 380.00,
                    'inspection_notes' => 'Expired stock recalled from retail clinic shelf; securely locked in Quarantine Vault Bay Q-1.',
                    'received_at' => Carbon::now()->subDay(),
                    'processed_by' => $dist->id,
                ],
            ];

            foreach ($returnsData as $ret) {
                DistributorReturn::updateOrCreate(
                    ['return_number' => $ret['return_number']],
                    array_merge($ret, [
                        'distributor_id' => $dist->id,
                        'inventory_id' => $amxInv ? $amxInv->id : null,
                    ])
                );
            }

            // G. Recalled Stock Ingested from Pharmacies (53 Recalls)
            RecallReturn::updateOrCreate(
                ['return_reference' => 'RET-RCL-2026-8801'],
                [
                    'recall_id' => $recall->id,
                    'user_id' => $manufacturer->id,
                    'return_source_type' => 'pharmacy',
                    'returned_by_user_id' => $dist->id,
                    'source_name' => 'St. Jude Memorial Hospital Central Pharmacy',
                    'source_location' => 'Kolkata Emergency Dock',
                    'quantity_returned' => 200,
                    'lot_condition' => 'sealed',
                    'disposition_status' => 'quarantined_vault',
                    'inspection_notes' => 'Immediate intake on CDSCO directive notification. Physically verified and tagged with red RECALLED tape.',
                    'received_at' => Carbon::now()->subDays(2),
                    'received_by_officer' => $dist->name ?: 'Apex Officer',
                ]
            );

            // H. Real Anti-Counterfeit Verification Logs (45 Verification)
            $scans = [
                [
                    'batch_id' => $mfgBatches['AMX-2026-B900']->id,
                    'serial_number' => 'SN-AMX-889021',
                    'product_name' => 'Amoxicillin 500mg Trihydrate',
                    'scanned_by_type' => 'distributor',
                    'location_city' => 'Kolkata Central Vault',
                    'location_country' => 'India',
                    'ip_address' => '127.0.0.1',
                    'result' => 'genuine',
                    'risk_score' => 2,
                    'alert_message' => 'Genuine Manufacturer Batch verified with valid cryptographic lineage and active regulatory approval.',
                    'resolved' => true,
                    'resolved_by' => $dist->id,
                    'created_at' => Carbon::now()->subHours(2),
                ],
                [
                    'batch_id' => $mfgBatches['MET-2026-B101']->id,
                    'serial_number' => 'SN-MET-771922',
                    'product_name' => 'Metformin 500mg Extended-Release',
                    'scanned_by_type' => 'distributor',
                    'location_city' => 'Dankuni Dock Intake Scanner',
                    'location_country' => 'India',
                    'ip_address' => '127.0.0.1',
                    'result' => 'genuine',
                    'risk_score' => 0,
                    'alert_message' => 'Genuine Manufacturer Batch verified with valid cryptographic lineage and active regulatory approval.',
                    'resolved' => true,
                    'resolved_by' => $dist->id,
                    'created_at' => Carbon::now()->subHours(5),
                ],
                [
                    'batch_id' => null,
                    'serial_number' => 'SN-SUSPECT-999',
                    'product_name' => 'Unknown Suspect Capsule',
                    'scanned_by_type' => 'distributor',
                    'location_city' => 'Dock Receiving Inspection',
                    'location_country' => 'India',
                    'ip_address' => '127.0.0.1',
                    'result' => 'counterfeit',
                    'risk_score' => 96,
                    'alert_message' => 'Unregistered serial/barcode payload. No record found in National Medicine Registry.',
                    'resolved' => false,
                    'resolved_by' => null,
                    'created_at' => Carbon::now()->subHours(9),
                ],
                [
                    'batch_id' => $mfgBatches['AMX-2026-B900']->id,
                    'serial_number' => 'SN-RCL-2026-441',
                    'product_name' => 'Amoxicillin 500mg Trihydrate',
                    'scanned_by_type' => 'distributor',
                    'location_city' => 'Quarantine Vault Bay Q-1',
                    'location_country' => 'India',
                    'ip_address' => '127.0.0.1',
                    'result' => 'recalled',
                    'risk_score' => 100,
                    'alert_message' => 'CRITICAL: Batch AMX-2026-B900 has been recalled by regulatory authority (CDSCO Directive RCL-2026-TEST-99).',
                    'resolved' => true,
                    'resolved_by' => $dist->id,
                    'created_at' => Carbon::now()->subDay(),
                ],
            ];

            foreach ($scans as $scan) {
                \App\Models\VerificationLog::create($scan);

                AuditLog::create([
                    'user_id' => $dist->id,
                    'action' => 'Distributor Medicine Verification Performed',
                    'category' => 'security',
                    'details' => [
                        'serial_number' => $scan['serial_number'],
                        'product_name' => $scan['product_name'],
                        'result' => $scan['result'],
                        'risk_score' => $scan['risk_score'],
                        'location' => $scan['location_city'],
                    ],
                    'ip_address' => '127.0.0.1',
                    'created_at' => $scan['created_at'],
                ]);
            }
        }
    }
}
