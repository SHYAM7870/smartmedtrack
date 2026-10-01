<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Complaint;
use App\Models\DistributorProfile;
use App\Models\ManufacturerProfile;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Shipment;
use App\Models\User;
use App\Models\VerificationLog;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminDashboardSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure Admin exists
        $admin = User::firstOrCreate(
            ['email' => 'admin@smartmedtrack.com'],
            [
                'name' => 'Dr. Victoria Vance (Authority Admin)',
                'password' => Hash::make('Admin@2026!'),
                'role' => 'admin',
                'status' => 'approved',
                'phone' => '+1 (800) 555-9090'
            ]
        );

        // 2. Manufacturers
        $mfg1 = User::firstOrCreate(
            ['email' => 'compliance@novabiopharma.com'],
            [
                'name' => 'Nova BioPharma Labs',
                'password' => Hash::make('Password@123'),
                'role' => 'manufacturer',
                'status' => 'approved',
                'phone' => '+1 (555) 234-5678'
            ]
        );
        ManufacturerProfile::firstOrCreate(
            ['user_id' => $mfg1->id],
            [
                'company_name' => 'Nova BioPharma Laboratories Inc.',
                'license_number' => 'MFG-USA-2024-8841',
                'registration_number' => 'REG-NY-909281',
                'address' => '742 Evergreen Bioscience Pkwy, Suite 400',
                'city' => 'New York',
                'state' => 'NY',
                'pin_code' => '10001',
                'official_email' => 'compliance@novabiopharma.com',
                'contact_number' => '+1 (555) 234-5678'
            ]
        );

        $mfg2 = User::firstOrCreate(
            ['email' => 'operations@apextherapeutics.com'],
            [
                'name' => 'Apex Therapeutics Global',
                'password' => Hash::make('Password@123'),
                'role' => 'manufacturer',
                'status' => 'approved',
                'phone' => '+1 (555) 345-6789'
            ]
        );
        ManufacturerProfile::firstOrCreate(
            ['user_id' => $mfg2->id],
            [
                'company_name' => 'Apex Therapeutics Global Ltd',
                'license_number' => 'MFG-MA-2025-4109',
                'registration_number' => 'REG-MA-774819',
                'address' => '120 Cambridge Innovation Way',
                'city' => 'Boston',
                'state' => 'MA',
                'pin_code' => '02138',
                'official_email' => 'operations@apextherapeutics.com',
                'contact_number' => '+1 (555) 345-6789'
            ]
        );

        $mfgPending = User::firstOrCreate(
            ['email' => 'regulatory@zenithpharma.com'],
            [
                'name' => 'Zenith Biosolutions',
                'password' => Hash::make('Password@123'),
                'role' => 'manufacturer',
                'status' => 'pending',
                'phone' => '+1 (555) 456-7890'
            ]
        );
        ManufacturerProfile::firstOrCreate(
            ['user_id' => $mfgPending->id],
            [
                'company_name' => 'Zenith Biosolutions Corp.',
                'license_number' => 'MFG-CA-2026-9932',
                'registration_number' => 'REG-CA-112093',
                'address' => '500 Mission Bay Blvd',
                'city' => 'San Francisco',
                'state' => 'CA',
                'pin_code' => '94158',
                'official_email' => 'regulatory@zenithpharma.com',
                'contact_number' => '+1 (555) 456-7890'
            ]
        );

        // 3. Distributors
        $dist1 = User::firstOrCreate(
            ['email' => 'logistics@medilogixdist.com'],
            [
                'name' => 'MediLogix Supply Network',
                'password' => Hash::make('Password@123'),
                'role' => 'distributor_pharmacy',
                'status' => 'approved',
                'phone' => '+1 (555) 567-8901'
            ]
        );
        DistributorProfile::firstOrCreate(
            ['user_id' => $dist1->id],
            [
                'organization_name' => 'MediLogix Cold-Chain Distribution Ltd',
                'organization_type' => 'distributor',
                'license_number' => 'DIST-IL-2024-0091',
                'address' => '880 Logistics Center Dr',
                'city' => 'Chicago',
                'state' => 'IL',
                'pin_code' => '60607'
            ]
        );

        $dist2 = User::firstOrCreate(
            ['email' => 'dispatch@quickpharmaexpress.com'],
            [
                'name' => 'QuickPharma Express Delivery',
                'password' => Hash::make('Password@123'),
                'role' => 'distributor_pharmacy',
                'status' => 'approved',
                'phone' => '+1 (555) 678-9012'
            ]
        );
        DistributorProfile::firstOrCreate(
            ['user_id' => $dist2->id],
            [
                'organization_name' => 'QuickPharma Express Distribution',
                'organization_type' => 'distributor',
                'license_number' => 'DIST-TX-2025-1184',
                'address' => '1040 Energy Hub Pkwy',
                'city' => 'Houston',
                'state' => 'TX',
                'pin_code' => '77002'
            ]
        );

        $distPending = User::firstOrCreate(
            ['email' => 'contact@nationalmedsupply.com'],
            [
                'name' => 'National MedSupply Co.',
                'password' => Hash::make('Password@123'),
                'role' => 'distributor_pharmacy',
                'status' => 'pending',
                'phone' => '+1 (555) 789-0123'
            ]
        );
        DistributorProfile::firstOrCreate(
            ['user_id' => $distPending->id],
            [
                'organization_name' => 'National MedSupply Logistics Inc.',
                'organization_type' => 'distributor',
                'license_number' => 'DIST-FL-2026-3391',
                'address' => '400 Biscayne Bay Blvd',
                'city' => 'Miami',
                'state' => 'FL',
                'pin_code' => '33132'
            ]
        );

        // 4. Pharmacies
        $pharm1 = User::firstOrCreate(
            ['email' => 'pharmacist@careplusrx.com'],
            [
                'name' => 'CarePlus Community Pharmacy',
                'password' => Hash::make('Password@123'),
                'role' => 'distributor_pharmacy',
                'status' => 'approved',
                'phone' => '+1 (555) 890-1234'
            ]
        );
        DistributorProfile::firstOrCreate(
            ['user_id' => $pharm1->id],
            [
                'organization_name' => 'CarePlus Community Pharmacy #104',
                'organization_type' => 'pharmacy',
                'license_number' => 'PHARM-NJ-2024-5501',
                'address' => '120 Market Street',
                'city' => 'Newark',
                'state' => 'NJ',
                'pin_code' => '07102'
            ]
        );

        $pharm2 = User::firstOrCreate(
            ['email' => 'info@metrohealthpharmacy.com'],
            [
                'name' => 'MetroHealth Clinical Pharmacy',
                'password' => Hash::make('Password@123'),
                'role' => 'distributor_pharmacy',
                'status' => 'approved',
                'phone' => '+1 (555) 901-2345'
            ]
        );
        DistributorProfile::firstOrCreate(
            ['user_id' => $pharm2->id],
            [
                'organization_name' => 'MetroHealth Clinical Pharmacy Center',
                'organization_type' => 'pharmacy',
                'license_number' => 'PHARM-WA-2025-8812',
                'address' => '650 Pine Street',
                'city' => 'Seattle',
                'state' => 'WA',
                'pin_code' => '98101'
            ]
        );

        $pharmSuspended = User::firstOrCreate(
            ['email' => 'licensing@discountmedsstore.com'],
            [
                'name' => 'Discount Meds Express',
                'password' => Hash::make('Password@123'),
                'role' => 'distributor_pharmacy',
                'status' => 'suspended',
                'phone' => '+1 (555) 012-3456'
            ]
        );
        DistributorProfile::firstOrCreate(
            ['user_id' => $pharmSuspended->id],
            [
                'organization_name' => 'Discount Meds Express Retailers',
                'organization_type' => 'pharmacy',
                'license_number' => 'PHARM-NV-2024-7719',
                'address' => '300 Sunset Boulevard',
                'city' => 'Las Vegas',
                'state' => 'NV',
                'pin_code' => '89101'
            ]
        );

        // 5. Products
        $p1 = Product::firstOrCreate(
            ['product_name' => 'CardioVexin 50mg (Atorvastatin)'],
            [
                'user_id' => $mfg1->id,
                'generic_name' => 'Atorvastatin Calcium',
                'brand_name' => 'CardioVexin',
                'category' => 'Cardiovascular',
                'dosage_form' => 'Tablet',
                'strength' => '50mg',
                'composition' => 'Atorvastatin Calcium Trihydrate',
                'unit_of_measurement' => 'Box',
                'classification' => 'Prescription (Rx)',
                'storage_conditions' => 'Store below 25°C in dry place',
                'shelf_life' => '24 Months',
                'manufacturer_name' => 'Nova BioPharma Laboratories Inc.',
                'regulatory_approval_number' => 'FDA-NDA-028491',
                'registration_number' => 'NDC-8841-050-10',
                'description' => 'HMG-CoA reductase inhibitor indicated for lipid disorders and cardiovascular risk reduction.',
                'packaging_type' => 'Blister Pack 3x10',
                'status' => 'active'
            ]
        );

        $p2 = Product::firstOrCreate(
            ['product_name' => 'Amoxicillin Trihydrate 500mg'],
            [
                'user_id' => $mfg1->id,
                'generic_name' => 'Amoxicillin Trihydrate',
                'brand_name' => 'AmoxApex',
                'category' => 'Antibiotics',
                'dosage_form' => 'Capsule',
                'strength' => '500mg',
                'composition' => 'Amoxicillin Trihydrate IP',
                'unit_of_measurement' => 'Bottle',
                'classification' => 'Prescription (Rx)',
                'storage_conditions' => 'Store below 25°C',
                'shelf_life' => '36 Months',
                'manufacturer_name' => 'Nova BioPharma Laboratories Inc.',
                'regulatory_approval_number' => 'FDA-ANDA-078192',
                'registration_number' => 'NDC-8841-500-20',
                'description' => 'Broad-spectrum penicillin antibiotic for bacterial infections.',
                'packaging_type' => 'Bottle of 100 Capsules',
                'status' => 'active'
            ]
        );

        $p3 = Product::firstOrCreate(
            ['product_name' => 'InsuloFast Rapid Insulin 100 IU/ml'],
            [
                'user_id' => $mfg2->id,
                'generic_name' => 'Insulin Aspart',
                'brand_name' => 'InsuloFast',
                'category' => 'Endocrinology',
                'dosage_form' => 'Injection',
                'strength' => '100 IU/ml',
                'composition' => 'Recombinant Human Insulin Aspart',
                'unit_of_measurement' => 'Vial',
                'classification' => 'Prescription (Rx)',
                'storage_conditions' => 'Store refrigerated 2°C to 8°C. Do not freeze.',
                'shelf_life' => '18 Months',
                'manufacturer_name' => 'Apex Therapeutics Global Ltd',
                'regulatory_approval_number' => 'FDA-BLA-761002',
                'registration_number' => 'NDC-4109-100-05',
                'description' => 'Fast-acting mealtime insulin analogue for glycemic control in Type 1 and Type 2 diabetes.',
                'packaging_type' => 'Cartridge 5x3ml',
                'status' => 'active'
            ]
        );

        $p4 = Product::firstOrCreate(
            ['product_name' => 'NeuroCalm 10mg (Diazepam)'],
            [
                'user_id' => $mfg2->id,
                'generic_name' => 'Diazepam',
                'brand_name' => 'NeuroCalm',
                'category' => 'Central Nervous System',
                'dosage_form' => 'Tablet',
                'strength' => '10mg',
                'composition' => 'Diazepam USP',
                'unit_of_measurement' => 'Box',
                'classification' => 'Controlled Substance',
                'storage_conditions' => 'Store at controlled room temperature 20°C to 25°C',
                'shelf_life' => '36 Months',
                'manufacturer_name' => 'Apex Therapeutics Global Ltd',
                'regulatory_approval_number' => 'FDA-NDA-019984',
                'registration_number' => 'NDC-4109-010-30',
                'description' => 'Benzodiazepine indicated for management of acute anxiety disorders and muscle spasms.',
                'packaging_type' => 'Blister Pack 10x10',
                'status' => 'active'
            ]
        );

        // 6. Batches
        $b1 = ProductBatch::firstOrCreate(
            ['batch_number' => 'BT-2026-CV50-01'],
            [
                'product_id' => $p1->id,
                'user_id' => $mfg1->id,
                'gtin' => '00388410501091',
                'manufacturing_date' => Carbon::now()->subMonths(2),
                'expiry_date' => Carbon::now()->addMonths(22),
                'quantity' => 50000,
                'unit_of_measurement' => 'Boxes',
                'status' => 'active',
                'qr_code_secret' => 'SMT-SEC-998822-A1'
            ]
        );

        $b2 = ProductBatch::firstOrCreate(
            ['batch_number' => 'BT-2026-AMX-04'],
            [
                'product_id' => $p2->id,
                'user_id' => $mfg1->id,
                'gtin' => '00388415002088',
                'manufacturing_date' => Carbon::now()->subMonths(5),
                'expiry_date' => Carbon::now()->addMonths(31),
                'quantity' => 25000,
                'unit_of_measurement' => 'Bottles',
                'status' => 'active',
                'qr_code_secret' => 'SMT-SEC-776611-B2'
            ]
        );

        $b3 = ProductBatch::firstOrCreate(
            ['batch_number' => 'BT-2026-INS-99'],
            [
                'product_id' => $p3->id,
                'user_id' => $mfg2->id,
                'gtin' => '00341091000512',
                'manufacturing_date' => Carbon::now()->subMonths(1),
                'expiry_date' => Carbon::now()->addMonths(17),
                'quantity' => 15000,
                'unit_of_measurement' => 'Cartridges',
                'status' => 'recalled',
                'recall_reason' => 'Suspected cold-chain excursion during regional freight transfer exceeding 12°C limit.',
                'recalled_at' => Carbon::now()->subDays(3),
                'qr_code_secret' => 'SMT-SEC-112233-C3'
            ]
        );

        $b4 = ProductBatch::firstOrCreate(
            ['batch_number' => 'BT-2023-NC10-EXP'],
            [
                'product_id' => $p4->id,
                'user_id' => $mfg2->id,
                'gtin' => '00341090103099',
                'manufacturing_date' => Carbon::now()->subMonths(37),
                'expiry_date' => Carbon::now()->subMonths(1),
                'quantity' => 10000,
                'unit_of_measurement' => 'Boxes',
                'status' => 'expired',
                'qr_code_secret' => 'SMT-SEC-445566-D4'
            ]
        );

        // 7. Shipments
        Shipment::firstOrCreate(
            ['tracking_number' => 'SMT-TRK-8891024-US'],
            [
                'sender_id' => $mfg1->id,
                'receiver_id' => $dist1->id,
                'receiver_name' => 'MediLogix Cold-Chain Distribution Ltd',
                'batch_id' => $b1->id,
                'product_name' => 'CardioVexin 50mg',
                'quantity' => 12000,
                'origin_address' => 'Nova BioPharma Labs, New York, NY',
                'destination_address' => 'MediLogix Logistics Hub, Chicago, IL',
                'status' => 'in_transit',
                'dispatched_at' => Carbon::now()->subDays(1),
                'estimated_delivery' => Carbon::now()->addDays(2),
                'temperature_alert' => false
            ]
        );

        Shipment::firstOrCreate(
            ['tracking_number' => 'SMT-TRK-7740192-TX'],
            [
                'sender_id' => $mfg2->id,
                'receiver_id' => $dist2->id,
                'receiver_name' => 'QuickPharma Express Distribution',
                'batch_id' => $b2->id,
                'product_name' => 'Amoxicillin Trihydrate 500mg',
                'quantity' => 8500,
                'origin_address' => 'Apex Therapeutics Global, Boston, MA',
                'destination_address' => 'QuickPharma Freight Center, Houston, TX',
                'status' => 'in_transit',
                'dispatched_at' => Carbon::now()->subHours(18),
                'estimated_delivery' => Carbon::now()->addDays(1),
                'temperature_alert' => false
            ]
        );

        Shipment::firstOrCreate(
            ['tracking_number' => 'SMT-TRK-6610283-NJ'],
            [
                'sender_id' => $dist1->id,
                'receiver_id' => $pharm1->id,
                'receiver_name' => 'CarePlus Community Pharmacy #104',
                'batch_id' => $b1->id,
                'product_name' => 'CardioVexin 50mg',
                'quantity' => 1500,
                'origin_address' => 'MediLogix Hub, Chicago, IL',
                'destination_address' => 'CarePlus Store, Newark, NJ',
                'status' => 'delivered',
                'dispatched_at' => Carbon::now()->subDays(4),
                'delivered_at' => Carbon::now()->subDays(1),
                'temperature_alert' => false
            ]
        );

        Shipment::firstOrCreate(
            ['tracking_number' => 'SMT-TRK-9920194-HELD'],
            [
                'sender_id' => $mfg2->id,
                'receiver_id' => $pharm2->id,
                'receiver_name' => 'MetroHealth Clinical Pharmacy',
                'batch_id' => $b3->id,
                'product_name' => 'InsuloFast Rapid Insulin',
                'quantity' => 3000,
                'origin_address' => 'Apex Therapeutics Global, Boston, MA',
                'destination_address' => 'MetroHealth Center, Seattle, WA',
                'status' => 'held_customs',
                'dispatched_at' => Carbon::now()->subDays(3),
                'estimated_delivery' => Carbon::now()->addDays(3),
                'temperature_alert' => true
            ]
        );

        // 8. Verification Logs
        VerificationLog::firstOrCreate(
            ['serial_number' => 'SMT-QR-9901-FAKE-01'],
            [
                'batch_id' => $b1->id,
                'product_name' => 'CardioVexin 50mg',
                'scanned_by_type' => 'consumer',
                'location_city' => 'Miami',
                'location_country' => 'United States',
                'ip_address' => '198.51.100.44',
                'result' => 'counterfeit',
                'risk_score' => 95,
                'alert_message' => 'Duplicate QR security key detected across 4 distinct IP subnets within 10 minutes.',
                'resolved' => false
            ]
        );

        VerificationLog::firstOrCreate(
            ['serial_number' => 'SMT-QR-7712-SUSP-02'],
            [
                'batch_id' => $b2->id,
                'product_name' => 'Amoxicillin Trihydrate 500mg',
                'scanned_by_type' => 'pharmacy',
                'location_city' => 'Atlanta',
                'location_country' => 'United States',
                'ip_address' => '203.0.113.88',
                'result' => 'suspicious',
                'risk_score' => 78,
                'alert_message' => 'Serial number mismatch with designated regional wholesaler manifest.',
                'resolved' => false
            ]
        );

        VerificationLog::firstOrCreate(
            ['serial_number' => 'SMT-QR-1104-RECL-03'],
            [
                'batch_id' => $b3->id,
                'product_name' => 'InsuloFast Rapid Insulin',
                'scanned_by_type' => 'inspector',
                'location_city' => 'Chicago',
                'location_country' => 'United States',
                'ip_address' => '192.0.2.14',
                'result' => 'recalled',
                'risk_score' => 88,
                'alert_message' => 'Scanned unit belongs to active regulatory Recall Batch BT-2026-INS-99.',
                'resolved' => false
            ]
        );

        // 9. Complaints
        Complaint::firstOrCreate(
            ['complaint_ticket' => 'CMP-2026-8801'],
            [
                'user_id' => $pharm1->id,
                'reporter_name' => 'Dr. Marcus Brody, Chief Pharmacist',
                'reporter_email' => 'pharmacist@careplusrx.com',
                'reporter_type' => 'pharmacy',
                'product_id' => $p3->id,
                'batch_number' => 'BT-2026-INS-99',
                'title' => 'Packaging Seal Damage & Cloudiness in Insulin Vials',
                'description' => 'Received carton with broken security seal and abnormal turbidity in several Insulin cartridges upon temperature inspection.',
                'severity' => 'critical',
                'status' => 'pending',
                'admin_notes' => 'Batch BT-2026-INS-99 was placed under quarantine recall review.'
            ]
        );

        Complaint::firstOrCreate(
            ['complaint_ticket' => 'CMP-2026-7749'],
            [
                'user_id' => $dist2->id,
                'reporter_name' => 'Elena Rostova, Quality Manager',
                'reporter_email' => 'dispatch@quickpharmaexpress.com',
                'reporter_type' => 'distributor',
                'product_id' => $p2->id,
                'batch_number' => 'BT-2026-AMX-04',
                'title' => 'Barcode Scannability Degradation on Outer Shipper Cases',
                'description' => 'Outer 2D matrix on secondary carton experiencing low contrast under automated warehouse sorter cameras.',
                'severity' => 'medium',
                'status' => 'investigating',
                'admin_notes' => 'Contacted Nova BioPharma packaging engineers.'
            ]
        );

        // 10. Audit Logs
        AuditLog::firstOrCreate(
            ['action' => 'ORGANIZATION_APPROVED', 'details' => 'Approved manufacturing partner registration for Nova BioPharma Laboratories Inc.'],
            [
                'user_id' => $admin->id,
                'category' => 'organization',
                'entity_type' => 'User',
                'entity_id' => $mfg1->id,
                'ip_address' => '127.0.0.1',
                'created_at' => Carbon::now()->subHours(5)
            ]
        );

        AuditLog::firstOrCreate(
            ['action' => 'BATCH_RECALL_ISSUED', 'details' => 'Initiated nationwide regulatory recall for InsuloFast Batch BT-2026-INS-99.'],
            [
                'user_id' => $admin->id,
                'category' => 'batch',
                'entity_type' => 'ProductBatch',
                'entity_id' => $b3->id,
                'ip_address' => '127.0.0.1',
                'created_at' => Carbon::now()->subHours(2)
            ]
        );

        AuditLog::firstOrCreate(
            ['action' => 'COUNTERFEIT_ALERT_FLAGGED', 'details' => 'Broadcasted high-severity counterfeit alert for serial SMT-QR-9901-FAKE-01.'],
            [
                'user_id' => $admin->id,
                'category' => 'security',
                'entity_type' => 'VerificationLog',
                'entity_id' => 1,
                'ip_address' => '127.0.0.1',
                'created_at' => Carbon::now()->subMinutes(45)
            ]
        );
    }
}
