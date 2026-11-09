<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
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
use Illuminate\Support\Str;

class ManufacturerRealDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Get or setup primary manufacturer user (Palash Mandal / Murphy and Faulkner Co or first manufacturer)
        $manufacturer = User::where('email', 'palash@gmail.com')->first()
            ?? User::where('role', 'manufacturer')->first();

        if (!$manufacturer) {
            $manufacturer = User::create([
                'name' => 'Cipla Healthcare Labs',
                'first_name' => 'Cipla',
                'last_name' => 'Labs',
                'email' => 'mfg.real@smartmedtrack.com',
                'password' => bcrypt('password123'),
                'role' => 'manufacturer',
                'status' => 'verified',
                'phone' => '+913322114455',
            ]);

            ManufacturerProfile::create([
                'user_id' => $manufacturer->id,
                'company_name' => 'Cipla Healthcare Manufacturing Ltd',
                'license_number' => 'MFG/WB/2026/0991',
                'registration_number' => 'REG-CIN-U24230WB2026',
                'address' => 'Plot 45, Sector V, Salt Lake',
                'factory_location' => 'Kolkata Biotech Park, Unit 3',
                'city' => 'Kolkata',
                'state' => 'West Bengal',
                'pin_code' => '700091',
                'contact_number' => '+913322114455',
                'official_email' => 'compliance@cipla.smartmedtrack.com',
            ]);
        }

        // 2. Get or setup distributor user
        $distributor = User::where('email', 'rakesh@gmail.com')->first()
            ?? User::where('role', 'distributor_pharmacy')->first();

        if (!$distributor) {
            $distributor = User::create([
                'name' => 'MedSupply Logistics India',
                'first_name' => 'MedSupply',
                'last_name' => 'Logistics',
                'email' => 'dist.real@smartmedtrack.com',
                'password' => bcrypt('password123'),
                'role' => 'distributor_pharmacy',
                'status' => 'verified',
                'phone' => '+919830012345',
            ]);

            DistributorProfile::create([
                'user_id' => $distributor->id,
                'organization_name' => 'MedSupply National Distribution Network',
                'organization_type' => 'distributor',
                'license_number' => 'DIST/WB/2026/4102',
                'address' => 'Express Cargo Complex, Airport Road',
                'city' => 'Kolkata',
                'state' => 'West Bengal',
                'pin_code' => '700052',
            ]);
        }

        $now = Carbon::now();

        // 3. Real-life Products (Medicines & Formulations)
        $realProducts = [
            [
                'product_name' => 'Paracetamol Infusion 1000mg/100ml',
                'generic_name' => 'Paracetamol (Acetaminophen)',
                'brand_name' => 'ParaHeal IV',
                'category' => 'Analgesic & Antipyretic',
                'dosage_form' => 'Infusion / IV Solution',
                'strength' => '1000mg/100ml',
                'composition' => 'Paracetamol IP 10mg/ml, Mannitol, Disodium Hydrogen Phosphate',
                'unit_of_measurement' => 'Bottles',
                'classification' => 'Prescription (Rx)',
                'storage_conditions' => 'Store below 25°C, Do not freeze',
                'shelf_life' => '24 Months',
                'manufacturer_name' => 'SmartMedTrack GMP Plant #1',
                'regulatory_approval_number' => 'CDSCO/MFG/2024/091',
                'registration_number' => 'REG-MED-88214',
                'description' => 'Sterile intravenous paracetamol infusion for rapid fever reduction and acute post-operative analgesia.',
                'packaging_type' => '100ml Glass Infusion Vial',
                'status' => 'active',
            ],
            [
                'product_name' => 'Amoxicillin & Potassium Clavulanate 625mg',
                'generic_name' => 'Amoxicillin Trihydrate + Clavulanate Potassium',
                'brand_name' => 'Clavulan-625 Duo',
                'category' => 'Antibiotic',
                'dosage_form' => 'Film-Coated Tablet',
                'strength' => '500mg + 125mg',
                'composition' => 'Amoxicillin IP 500mg, Dilute Potassium Clavulanate IP 125mg',
                'unit_of_measurement' => 'Strips',
                'classification' => 'Prescription (Rx)',
                'storage_conditions' => 'Store in a cool dry place below 25°C protected from moisture',
                'shelf_life' => '24 Months',
                'manufacturer_name' => 'SmartMedTrack GMP Plant #1',
                'regulatory_approval_number' => 'CDSCO/MFG/2024/118',
                'registration_number' => 'REG-MED-77192',
                'description' => 'Broad-spectrum beta-lactam antibacterial for respiratory tract, ENT, and soft tissue infections.',
                'packaging_type' => 'Alu-Alu Strip of 10 Tablets',
                'status' => 'active',
            ],
            [
                'product_name' => 'Azithromycin Tablets IP 500mg',
                'generic_name' => 'Azithromycin Dihydrate',
                'brand_name' => 'AziTrack-500',
                'category' => 'Antibacterial / Macrolide',
                'dosage_form' => 'Tablet',
                'strength' => '500mg',
                'composition' => 'Azithromycin Dihydrate IP equivalent to Azithromycin anhydrous 500mg',
                'unit_of_measurement' => 'Boxes',
                'classification' => 'Prescription (Rx)',
                'storage_conditions' => 'Store below 30°C',
                'shelf_life' => '36 Months',
                'manufacturer_name' => 'SmartMedTrack GMP Plant #1',
                'regulatory_approval_number' => 'CDSCO/MFG/2023/502',
                'registration_number' => 'REG-MED-44120',
                'description' => 'Macrolide antibiotic active against susceptible gram-positive and atypical pathogens.',
                'packaging_type' => 'Blister Pack of 3 Tablets',
                'status' => 'active',
            ],
            [
                'product_name' => 'Metformin Hydrochloride Prolonged-Release 500mg',
                'generic_name' => 'Metformin Hydrochloride IP',
                'brand_name' => 'GlycoCare SR-500',
                'category' => 'Antidiabetic / Biguanide',
                'dosage_form' => 'Sustained-Release Tablet',
                'strength' => '500mg',
                'composition' => 'Metformin HCl IP 500mg (in sustained release matrix)',
                'unit_of_measurement' => 'Boxes',
                'classification' => 'Prescription (Rx)',
                'storage_conditions' => 'Store protected from light and moisture',
                'shelf_life' => '36 Months',
                'manufacturer_name' => 'SmartMedTrack GMP Plant #1',
                'regulatory_approval_number' => 'CDSCO/MFG/2023/339',
                'registration_number' => 'REG-MED-66380',
                'description' => 'First-line anti-hyperglycemic oral medication for Type 2 Diabetes Mellitus management.',
                'packaging_type' => 'PVC/PVDC Blister Pack of 15 Tablets',
                'status' => 'active',
            ],
            [
                'product_name' => 'Pantoprazole Gastro-Resistant 40mg',
                'generic_name' => 'Pantoprazole Sodium Sesquihydrate',
                'brand_name' => 'PantoFast-40',
                'category' => 'Gastrointestinal / PPI',
                'dosage_form' => 'Enteric-Coated Tablet',
                'strength' => '40mg',
                'composition' => 'Pantoprazole Sodium Sesquihydrate IP eq. to Pantoprazole 40mg',
                'unit_of_measurement' => 'Strips',
                'classification' => 'Over The Counter (OTC)',
                'storage_conditions' => 'Store below 25°C',
                'shelf_life' => '24 Months',
                'manufacturer_name' => 'SmartMedTrack GMP Plant #1',
                'regulatory_approval_number' => 'CDSCO/MFG/2025/012',
                'registration_number' => 'REG-MED-99301',
                'description' => 'Proton-pump inhibitor for acid reflux, peptic ulcers, and gastroesophageal reflux disease (GERD).',
                'packaging_type' => 'Alu-Alu Strip of 10 Tablets',
                'status' => 'active',
            ],
            [
                'product_name' => 'Cetirizine Hydrochloride 10mg',
                'generic_name' => 'Cetirizine Dihydrochloride IP',
                'brand_name' => 'AllerShield-10',
                'category' => 'Antihistamine / Antiallergic',
                'dosage_form' => 'Film-Coated Tablet',
                'strength' => '10mg',
                'composition' => 'Cetirizine Dihydrochloride IP 10mg',
                'unit_of_measurement' => 'Strips',
                'classification' => 'Over The Counter (OTC)',
                'storage_conditions' => 'Store below 30°C',
                'shelf_life' => '36 Months',
                'manufacturer_name' => 'SmartMedTrack GMP Plant #1',
                'regulatory_approval_number' => 'CDSCO/MFG/2024/774',
                'registration_number' => 'REG-MED-33104',
                'description' => 'Second-generation non-sedating antihistamine for seasonal allergic rhinitis, urticaria and allergy symptoms.',
                'packaging_type' => 'Blister Pack of 10 Tablets',
                'status' => 'active',
            ]
        ];

        $createdProducts = [];
        foreach ($realProducts as $pData) {
            $createdProducts[] = Product::updateOrCreate(
                [
                    'user_id' => $manufacturer->id,
                    'product_name' => $pData['product_name']
                ],
                $pData
            );
        }

        // 4. Real-life Raw Materials (APIs and Excipients)
        $realRawMaterials = [
            [
                'material_name' => 'Paracetamol IP Pure Micronized API',
                'material_code' => 'API-PCM-019',
                'category' => 'Active Pharmaceutical Ingredient (API)',
                'supplier_name' => 'Farmson Pharmaceutical Gujarat Ltd',
                'supplier_contact' => '+912652830111',
                'supplier_email' => 'sales@farmsonpharma.com',
                'country_of_origin' => 'India',
                'lot_number' => 'LOT-PCM-2026-901',
                'invoice_number' => 'INV-FRM-8890',
                'received_date' => $now->copy()->subDays(25),
                'expiry_date' => $now->copy()->addMonths(36),
                'manufacture_date' => $now->copy()->subMonths(2),
                'quantity_received' => 2500.00,
                'quantity_available' => 1850.00,
                'quantity_consumed' => 650.00,
                'quantity_reserved' => 0.00,
                'unit' => 'kg',
                'storage_location' => 'Raw Material Warehouse A - Zone 1',
                'storage_conditions' => 'Ambient 20-25°C, Humidity < 60%',
                'quality_status' => 'approved',
                'status' => 'available',
                'notes' => 'COA verified, 99.8% assay purity compliance confirmed by internal HPLC.',
            ],
            [
                'material_name' => 'Amoxicillin Trihydrate Compacted Powder',
                'material_code' => 'API-AMX-004',
                'category' => 'Active Pharmaceutical Ingredient (API)',
                'supplier_name' => 'Aurobindo Pharma Active Materials',
                'supplier_contact' => '+914066725000',
                'supplier_email' => 'api-supply@aurobindo.com',
                'country_of_origin' => 'India',
                'lot_number' => 'LOT-AMX-2026-442',
                'invoice_number' => 'INV-AUR-4412',
                'received_date' => $now->copy()->subDays(40),
                'expiry_date' => $now->copy()->addMonths(24),
                'manufacture_date' => $now->copy()->subMonths(3),
                'quantity_received' => 1200.00,
                'quantity_available' => 820.00,
                'quantity_consumed' => 380.00,
                'quantity_reserved' => 0.00,
                'unit' => 'kg',
                'storage_location' => 'Raw Material Warehouse B - Controlled Zone',
                'storage_conditions' => 'Below 25°C, Protected from moisture',
                'quality_status' => 'approved',
                'status' => 'available',
                'notes' => 'Bulk compaction suitable for direct tabletting compression lines.',
            ],
            [
                'material_name' => 'Microcrystalline Cellulose (Avicel PH-102)',
                'material_code' => 'EXC-MCC-102',
                'category' => 'Excipient / Binder',
                'supplier_name' => 'DuPont Nutrition & Bioscience',
                'supplier_contact' => '+911244092800',
                'supplier_email' => 'pharma.ingredients@dupont.com',
                'country_of_origin' => 'United States',
                'lot_number' => 'LOT-MCC-2026-081',
                'invoice_number' => 'INV-DUP-1092',
                'received_date' => $now->copy()->subDays(60),
                'expiry_date' => $now->copy()->addMonths(48),
                'manufacture_date' => $now->copy()->subMonths(4),
                'quantity_received' => 5000.00,
                'quantity_available' => 4100.00,
                'quantity_consumed' => 900.00,
                'quantity_reserved' => 0.00,
                'unit' => 'kg',
                'storage_location' => 'Excipient Bay 3, Shelf 12',
                'storage_conditions' => 'Dry store, sealed drums',
                'quality_status' => 'approved',
                'status' => 'available',
                'notes' => 'High compressibility, moisture specification < 5.0%.',
            ],
            [
                'material_name' => 'Magnesium Stearate Vegetable Grade USP',
                'material_code' => 'EXC-MGS-003',
                'category' => 'Lubricant / Binder',
                'supplier_name' => 'Peter Greven Chemical Asia',
                'supplier_contact' => '+60389251122',
                'supplier_email' => 'asia.orders@peter-greven.com',
                'country_of_origin' => 'Malaysia',
                'lot_number' => 'LOT-MGS-2026-118',
                'invoice_number' => 'INV-PG-309',
                'received_date' => $now->copy()->subDays(15),
                'expiry_date' => $now->copy()->addMonths(30),
                'manufacture_date' => $now->copy()->subMonths(1),
                'quantity_received' => 800.00,
                'quantity_available' => 740.00,
                'quantity_consumed' => 60.00,
                'quantity_reserved' => 0.00,
                'unit' => 'kg',
                'storage_location' => 'Excipient Bay 1',
                'storage_conditions' => 'Ambient temperature',
                'quality_status' => 'approved',
                'status' => 'available',
                'notes' => 'Vegetable origin certified, heavy metals < 10 ppm.',
            ],
            [
                'material_name' => 'Pantoprazole Sodium API Sterile Grade',
                'material_code' => 'API-PAN-008',
                'category' => 'Active Pharmaceutical Ingredient (API)',
                'supplier_name' => 'Hetero Drugs Hyderabad Unit 5',
                'supplier_contact' => '+914023704923',
                'supplier_email' => 'api@heterodrugs.com',
                'country_of_origin' => 'India',
                'lot_number' => 'LOT-PAN-2026-551',
                'invoice_number' => 'INV-HET-7819',
                'received_date' => $now->copy()->subDays(5),
                'expiry_date' => $now->copy()->addMonths(28),
                'manufacture_date' => $now->copy()->subWeeks(3),
                'quantity_received' => 400.00,
                'quantity_available' => 400.00,
                'quantity_consumed' => 0.00,
                'quantity_reserved' => 0.00,
                'unit' => 'kg',
                'storage_location' => 'Quarantine Sampling Booth #2',
                'storage_conditions' => 'Store below 20°C, Nitrogen blanket',
                'quality_status' => 'under_test',
                'status' => 'available',
                'notes' => 'Sample sent to QC analytical team for HPLC assay and dissolution baseline.',
            ],
            [
                'material_name' => 'Sodium Benzoate USP Preservative',
                'material_code' => 'EXC-SBZ-002',
                'category' => 'Excipient / Binder',
                'supplier_name' => 'Emerald Performance Materials',
                'supplier_contact' => '+31102958800',
                'supplier_email' => 'info@emeraldmaterials.com',
                'country_of_origin' => 'Netherlands',
                'lot_number' => 'LOT-SBZ-2023-094',
                'invoice_number' => 'INV-EM-0091',
                'received_date' => $now->copy()->subMonths(30),
                'expiry_date' => $now->copy()->subDays(12), // Expired sample for expiry alert demonstration
                'manufacture_date' => $now->copy()->subMonths(36),
                'quantity_received' => 500.00,
                'quantity_available' => 45.00,
                'quantity_consumed' => 455.00,
                'quantity_reserved' => 0.00,
                'unit' => 'kg',
                'storage_location' => 'Rejection / Expired Goods Holding Area',
                'storage_conditions' => 'Segregated quarantined rack',
                'quality_status' => 'rejected',
                'status' => 'expired',
                'notes' => 'Shelf life elapsed. Tagged for scheduled hazardous chemical incineration.',
            ],
            [
                'material_name' => 'Dextrose Monohydrate Anhydrous IP',
                'material_code' => 'EXC-DEX-015',
                'category' => 'Excipient / Binder',
                'supplier_name' => 'Roquette Riddhi Siddhi India',
                'supplier_contact' => '+917926402431',
                'supplier_email' => 'pharma-in@roquette.com',
                'country_of_origin' => 'India',
                'lot_number' => 'LOT-DEX-2024-601',
                'invoice_number' => 'INV-ROQ-8821',
                'received_date' => $now->copy()->subMonths(20),
                'expiry_date' => $now->copy()->addDays(42), // Near expiry (≤ 90 days) for alert testing
                'manufacture_date' => $now->copy()->subMonths(24),
                'quantity_received' => 1500.00,
                'quantity_available' => 310.00,
                'quantity_consumed' => 1190.00,
                'quantity_reserved' => 0.00,
                'unit' => 'kg',
                'storage_location' => 'Raw Material Warehouse A - Bay 4',
                'storage_conditions' => 'Keep below 25°C',
                'quality_status' => 'approved',
                'status' => 'available',
                'notes' => 'Near expiry alert active (42 days remaining). Expedite priority usage.',
            ]
        ];

        $createdRawMaterials = [];
        foreach ($realRawMaterials as $rmData) {
            $createdRawMaterials[] = RawMaterial::updateOrCreate(
                [
                    'user_id' => $manufacturer->id,
                    'lot_number' => $rmData['lot_number']
                ],
                $rmData
            );
        }

        // 5. Real-life Finished Product Batches with GTIN & Expiry
        $productMap = [];
        foreach ($createdProducts as $cp) {
            $productMap[$cp->product_name] = $cp;
        }

        $realBatches = [
            [
                'product' => 'Paracetamol Infusion 1000mg/100ml',
                'batch_number' => 'BATCH-PCM-2601',
                'gtin' => '08901088210014',
                'manufacturing_date' => $now->copy()->subDays(20),
                'expiry_date' => $now->copy()->addMonths(24),
                'quantity' => 15000,
                'quantity_reserved' => 3000,
                'unit_of_measurement' => 'Bottles',
                'status' => 'active',
                'released_at' => $now->copy()->subDays(15),
                'released_by' => $manufacturer->id,
                'release_notes' => 'Sterility test and endotoxin assays passed pharmacopoeial limit. Dr. Arindam Sen (Quality Head)',
            ],
            [
                'product' => 'Amoxicillin & Potassium Clavulanate 625mg',
                'batch_number' => 'BATCH-AMX-2602',
                'gtin' => '08901088210021',
                'manufacturing_date' => $now->copy()->subDays(30),
                'expiry_date' => $now->copy()->addMonths(23),
                'quantity' => 25000,
                'quantity_reserved' => 5000,
                'unit_of_measurement' => 'Strips',
                'status' => 'active',
                'released_at' => $now->copy()->subDays(22),
                'released_by' => $manufacturer->id,
                'release_notes' => 'Content uniformity and dissolution 98.4%. Released for distribution. Dr. Arindam Sen (Quality Head)',
            ],
            [
                'product' => 'Azithromycin Tablets IP 500mg',
                'batch_number' => 'BATCH-AZI-2603',
                'gtin' => '08901088210038',
                'manufacturing_date' => $now->copy()->subDays(10),
                'expiry_date' => $now->copy()->addMonths(36),
                'quantity' => 18000,
                'quantity_reserved' => 0,
                'unit_of_measurement' => 'Boxes',
                'status' => 'active',
                'released_at' => $now->copy()->subDays(3),
                'released_by' => $manufacturer->id,
                'release_notes' => 'Complies with IP specifications across all parameters. Meera Bose (Senior QA Executive)',
            ],
            [
                'product' => 'Metformin Hydrochloride Prolonged-Release 500mg',
                'batch_number' => 'BATCH-MET-2509',
                'gtin' => '08901088210045',
                'manufacturing_date' => $now->copy()->subMonths(18),
                'expiry_date' => $now->copy()->addDays(55), // Near expiry batch (≤ 90 days)
                'quantity' => 12000,
                'quantity_reserved' => 0,
                'unit_of_measurement' => 'Boxes',
                'status' => 'active',
                'released_at' => $now->copy()->subMonths(17),
                'released_by' => $manufacturer->id,
                'release_notes' => 'Batch released. Approaching 60-day shelf life threshold. Dr. Arindam Sen',
            ],
            [
                'product' => 'Pantoprazole Gastro-Resistant 40mg',
                'batch_number' => 'BATCH-PAN-2605',
                'gtin' => '08901088210052',
                'manufacturing_date' => $now->copy()->subDays(6),
                'expiry_date' => $now->copy()->addMonths(24),
                'quantity' => 30000,
                'quantity_reserved' => 0,
                'unit_of_measurement' => 'Strips',
                'status' => 'on_hold',
                'held_at' => $now->copy()->subDays(2),
                'hold_reason' => 'Coating thickness variance detected on sub-lot C. Awaiting QA stability review.',
            ],
            [
                'product' => 'Cetirizine Hydrochloride 10mg',
                'batch_number' => 'BATCH-CET-2401',
                'gtin' => '08901088210069',
                'manufacturing_date' => $now->copy()->subMonths(37),
                'expiry_date' => $now->copy()->subDays(20), // Expired batch
                'quantity' => 8500,
                'quantity_reserved' => 0,
                'unit_of_measurement' => 'Strips',
                'status' => 'expired',
            ],
            [
                'product' => 'Paracetamol Infusion 1000mg/100ml',
                'batch_number' => 'BATCH-PCM-2511',
                'gtin' => '08901088210076',
                'manufacturing_date' => $now->copy()->subMonths(8),
                'expiry_date' => $now->copy()->addMonths(16),
                'quantity' => 10000,
                'quantity_reserved' => 0,
                'unit_of_measurement' => 'Bottles',
                'status' => 'recalled',
                'recalled_at' => $now->copy()->subDays(14),
                'recall_reason' => 'Minor particulate presence detected in sealed glass vial neck during market audit.',
            ],
        ];

        $createdBatches = [];
        foreach ($realBatches as $bData) {
            $productObj = $productMap[$bData['product']] ?? $createdProducts[0];
            $createdBatches[$bData['batch_number']] = ProductBatch::updateOrCreate(
                [
                    'user_id' => $manufacturer->id,
                    'batch_number' => $bData['batch_number']
                ],
                [
                    'product_id' => $productObj->id,
                    'gtin' => $bData['gtin'],
                    'manufacturing_date' => $bData['manufacturing_date'],
                    'expiry_date' => $bData['expiry_date'],
                    'quantity' => $bData['quantity'],
                    'quantity_reserved' => $bData['quantity_reserved'] ?? 0,
                    'unit_of_measurement' => $bData['unit_of_measurement'],
                    'status' => $bData['status'],
                    'released_at' => $bData['released_at'] ?? null,
                    'released_by' => $bData['released_by'] ?? null,
                    'release_notes' => $bData['release_notes'] ?? null,
                    'held_at' => $bData['held_at'] ?? null,
                    'hold_reason' => $bData['hold_reason'] ?? null,
                    'recalled_at' => $bData['recalled_at'] ?? null,
                    'recall_reason' => $bData['recall_reason'] ?? null,
                    'qr_code_secret' => Str::random(32),
                ]
            );
        }

        // 6. Real-life Production Plans & Records
        $plan1 = ProductionPlan::updateOrCreate(
            [
                'user_id' => $manufacturer->id,
                'plan_code' => 'PLAN-2026-Q4-01'
            ],
            [
                'product_id' => $createdProducts[0]->id,
                'target_batch_number' => 'BATCH-PCM-2608',
                'planned_quantity' => 20000,
                'unit_of_measurement' => 'Bottles',
                'planned_start_date' => $now->copy()->addDays(2),
                'planned_end_date' => $now->copy()->addDays(7),
                'priority' => 'high',
                'status' => 'scheduled',
                'assigned_line' => 'Aseptic Filling Line 2',
                'supervisor_name' => 'Rajesh Sharma (Plant Superintendent)',
                'notes' => 'Critical hospital replenishment plan for Eastern Region distribution hubs.',
            ]
        );

        $plan2 = ProductionPlan::updateOrCreate(
            [
                'user_id' => $manufacturer->id,
                'plan_code' => 'PLAN-2026-Q3-09'
            ],
            [
                'product_id' => $createdProducts[1]->id,
                'target_batch_number' => 'BATCH-AMX-2602',
                'planned_quantity' => 25000,
                'unit_of_measurement' => 'Strips',
                'planned_start_date' => $now->copy()->subDays(35),
                'planned_end_date' => $now->copy()->subDays(30),
                'priority' => 'urgent',
                'status' => 'completed',
                'assigned_line' => 'High-Speed Rotary Compression Line 4',
                'supervisor_name' => 'Suman Chatterjee (Production Head)',
                'notes' => 'Commercial export and domestic allocation batch executed without deviation.',
            ]
        );

        // Production Record linked to completed plan
        $rec1 = ProductionRecord::updateOrCreate(
            [
                'user_id' => $manufacturer->id,
                'record_code' => 'REC-PROD-2602'
            ],
            [
                'production_plan_id' => $plan2->id,
                'product_id' => $createdProducts[1]->id,
                'product_batch_id' => $createdBatches['BATCH-AMX-2602']->id,
                'batch_number' => 'BATCH-AMX-2602',
                'manufacturing_date' => $now->copy()->subDays(30),
                'expiry_date' => $now->copy()->addMonths(23),
                'quantity_produced' => 25200,
                'quantity_rejected' => 200,
                'unit_of_measurement' => 'Strips',
                'production_line' => 'High-Speed Rotary Compression Line 4',
                'operator_name' => 'Bikash Das',
                'supervisor_name' => 'Suman Chatterjee',
                'started_at' => $now->copy()->subDays(35),
                'completed_at' => $now->copy()->subDays(30),
                'quality_status' => 'passed',
                'quality_notes' => '100% blister integrity vacuum leak check passed.',
                'status' => 'completed',
                'remarks' => 'Yield achieved: 99.2% of theoretical batch size.',
            ]
        );

        // 7. Real-life Quality Control & Analytical Laboratory Tests
        QualityTest::updateOrCreate(
            [
                'user_id' => $manufacturer->id,
                'test_code' => 'QC-TEST-2026-0081'
            ],
            [
                'product_batch_id' => $createdBatches['BATCH-PCM-2601']->id,
                'test_type' => 'Finished Product Release Assay',
                'sample_size' => 40,
                'tested_at' => $now->copy()->subDays(16),
                'testing_laboratory' => 'Central QC Analytical Lab, Block C',
                'analyst_name' => 'Priyanka Ghosh (Lead Chemist)',
                'reviewer_name' => 'Dr. Arindam Sen (Quality Head)',
                'parameters' => json_encode([
                    'Assay (%)' => '100.2% (Limit 95.0% - 105.0%)',
                    'pH' => '5.6 (Limit 5.0 - 6.5)',
                    'Bacterial Endotoxins' => '< 0.5 EU/ml (Complies)',
                    'Sterility' => 'Sterile (14 Days Incubation Clear)',
                    'Particulate Matter' => 'Complies with USP <788>',
                ]),
                'test_result' => 'passed',
                'remarks' => 'Batch exhibits high chemical purity, zero contamination, and complies with IP/USP monograph.',
            ]
        );

        QualityTest::updateOrCreate(
            [
                'user_id' => $manufacturer->id,
                'test_code' => 'QC-TEST-2026-0094'
            ],
            [
                'product_batch_id' => $createdBatches['BATCH-AMX-2602']->id,
                'test_type' => 'Dissolution & Content Uniformity',
                'sample_size' => 30,
                'tested_at' => $now->copy()->subDays(23),
                'testing_laboratory' => 'Microbiology & Dissolution Suite 1',
                'analyst_name' => 'Aniket Roy',
                'reviewer_name' => 'Meera Bose',
                'parameters' => json_encode([
                    'Amoxicillin Assay' => '99.4%',
                    'Clavulanic Acid Assay' => '97.8%',
                    'Dissolution Q at 30 min' => '91% (Limit > 80%)',
                    'Disintegration Time' => '4 min 12 sec (Limit < 15 min)',
                    'Hardness' => '8.2 kp',
                ]),
                'test_result' => 'passed',
                'remarks' => 'Dissolution profile exceeds standard criteria.',
            ]
        );

        QualityTest::updateOrCreate(
            [
                'user_id' => $manufacturer->id,
                'test_code' => 'QC-TEST-2026-0105'
            ],
            [
                'product_batch_id' => $createdBatches['BATCH-PAN-2605']->id,
                'test_type' => 'Acid Resistance & Enteric Integrity',
                'sample_size' => 50,
                'tested_at' => $now->copy()->subDays(3),
                'testing_laboratory' => 'Specialized Formulations Lab',
                'analyst_name' => 'Rohan Mukherjee',
                'reviewer_name' => 'Dr. Arindam Sen',
                'parameters' => json_encode([
                    'Gastric Fluid Resistance (2h)' => '91.2% (Limit > 90%)',
                    'Buffer Stage Dissolution (45m)' => '83.4% (Limit > 75%)',
                    'Film Thickness Deviation' => '+14% on drum edge (flagged)',
                ]),
                'test_result' => 'failed',
                'remarks' => 'Non-conformance: Sub-lot C displayed coating thickness variation. Batch placed on quarantine hold.',
            ]
        );

        // 8. Real-life Stock Reservations
        StockReservation::updateOrCreate(
            [
                'user_id' => $manufacturer->id,
                'reservation_code' => 'RES-2026-ORD-501'
            ],
            [
                'inventory_type' => 'finished_batch',
                'product_batch_id' => $createdBatches['BATCH-PCM-2601']->id,
                'reserved_quantity' => 3000,
                'unit' => 'Bottles',
                'purpose' => 'Order fulfillment dispatch',
                'reference_id' => 'ORD-MED-2026-001',
                'reserved_for' => 'Apollo Hospital Central Pharmacy Group',
                'status' => 'active',
                'reserved_until' => $now->copy()->addDays(14),
                'reserved_by' => 'Inventory Dispatch Officer',
                'notes' => 'Allocated for rapid temperature-controlled transit to regional hub.',
            ]
        );

        // 9. Real-life Distributor Orders (Receive & Approve)
        $order1 = Order::updateOrCreate(
            [
                'order_number' => 'ORD-MED-2026-001',
            ],
            [
                'manufacturer_id' => $manufacturer->id,
                'distributor_id' => $distributor->id,
                'distributor_name' => 'MedSupply National Distribution Network',
                'distributor_email' => $distributor->email,
                'distributor_phone' => '+919830012345',
                'shipping_address' => 'MedSupply Central Distribution Warehouse, Zone 4, Kolkata 700052',
                'order_date' => $now->copy()->subDays(5),
                'requested_delivery_date' => $now->copy()->addDays(5),
                'expected_dispatch_date' => $now->copy()->addDays(2),
                'priority' => 'urgent',
                'payment_terms' => 'Net 30 Days',
                'total_amount' => 450000.00,
                'currency' => 'INR',
                'status' => 'approved',
                'approved_at' => $now->copy()->subDays(4),
                'approved_by' => $manufacturer->id,
                'approval_notes' => 'Credit check and stock availability verified. Approved for immediate cold-chain packaging.',
                'notes' => 'Urgent replenishment for ICU ward and emergency hospital networks.',
            ]
        );

        OrderItem::updateOrCreate(
            [
                'order_id' => $order1->id,
                'product_id' => $createdProducts[0]->id,
            ],
            [
                'product_batch_id' => $createdBatches['BATCH-PCM-2601']->id,
                'quantity_ordered' => 3000,
                'quantity_fulfilled' => 3000,
                'unit_price' => 150.00,
                'total_price' => 450000.00,
                'unit_of_measurement' => 'Bottles',
                'notes' => 'Standard commercial order.',
            ]
        );

        $order2 = Order::updateOrCreate(
            [
                'order_number' => 'ORD-MED-2026-002',
            ],
            [
                'manufacturer_id' => $manufacturer->id,
                'distributor_id' => $distributor->id,
                'distributor_name' => 'MedSupply National Distribution Network',
                'distributor_email' => $distributor->email,
                'distributor_phone' => '+919830012345',
                'shipping_address' => 'District Medical Stores Depot, Siliguri Junction, WB 734001',
                'order_date' => $now->copy()->subDays(1),
                'requested_delivery_date' => $now->copy()->addDays(10),
                'expected_dispatch_date' => $now->copy()->addDays(4),
                'priority' => 'normal',
                'payment_terms' => 'Net 45 Days',
                'total_amount' => 625000.00,
                'currency' => 'INR',
                'status' => 'pending',
                'notes' => 'Quarterly anti-infective buffer stock replenishment for North Bengal healthcare centres.',
            ]
        );

        OrderItem::updateOrCreate(
            [
                'order_id' => $order2->id,
                'product_id' => $createdProducts[1]->id,
            ],
            [
                'product_batch_id' => $createdBatches['BATCH-AMX-2602']->id,
                'quantity_ordered' => 5000,
                'quantity_fulfilled' => 0,
                'unit_price' => 125.00,
                'total_price' => 625000.00,
                'unit_of_measurement' => 'Strips',
                'notes' => 'Pending review by manufacturer commercial team.',
            ]
        );

        // 10. Real-life Outbound Shipments & GPS / Cold Chain Tracking
        Shipment::updateOrCreate(
            [
                'tracking_number' => 'TRK-IN-2026-78901'
            ],
            [
                'sender_id' => $manufacturer->id,
                'receiver_id' => $distributor->id,
                'receiver_name' => 'MedSupply National Distribution Network',
                'batch_id' => $createdBatches['BATCH-PCM-2601']->id,
                'product_name' => 'Paracetamol Infusion 1000mg/100ml',
                'quantity' => 3000,
                'received_quantity' => 0,
                'carrier_name' => 'Blue Dart Life Sciences Express',
                'origin_address' => 'SmartMedTrack GMP Plant #1, Biotech Park, Sector V, Salt Lake, Kolkata',
                'destination_address' => 'MedSupply Central Distribution Warehouse, Zone 4, Kolkata 700052',
                'status' => 'in_transit',
                'receiving_status' => 'pending',
                'dispatched_at' => $now->copy()->subHours(6),
                'estimated_delivery' => $now->copy()->addHours(18),
                'temperature_alert' => false,
            ]
        );

        Shipment::updateOrCreate(
            [
                'tracking_number' => 'TRK-IN-2026-44102'
            ],
            [
                'sender_id' => $manufacturer->id,
                'receiver_id' => $distributor->id,
                'receiver_name' => 'MedSupply National Distribution Network',
                'batch_id' => $createdBatches['BATCH-AZI-2603']->id,
                'product_name' => 'Azithromycin Tablets IP 500mg',
                'quantity' => 4500,
                'received_quantity' => 4500,
                'carrier_name' => 'Gati-KWE Pharma Transit Logistics',
                'origin_address' => 'SmartMedTrack GMP Plant #1, Biotech Park, Sector V, Salt Lake, Kolkata',
                'destination_address' => 'MedSupply Regional Transit Depot, Patna, Bihar',
                'status' => 'delivered',
                'receiving_status' => 'accepted',
                'dispatched_at' => $now->copy()->subDays(6),
                'estimated_delivery' => $now->copy()->subDays(2),
                'delivered_at' => $now->copy()->subDays(2),
                'received_at' => $now->copy()->subDays(2),
                'received_by' => $distributor->id,
                'temperature_alert' => false,
            ]
        );

        // 11. Real-life Drug Recalls & Returned Stock Tracking
        $recall = Recall::updateOrCreate(
            [
                'recall_number' => 'REC-2026-CLASS2-001'
            ],
            [
                'user_id' => $manufacturer->id,
                'product_id' => $createdProducts[0]->id,
                'product_batch_id' => $createdBatches['BATCH-PCM-2511']->id,
                'title' => 'Voluntary Class II Recall — Paracetamol Infusion Batch BATCH-PCM-2511',
                'recall_class' => 'Class II',
                'recall_reason_category' => 'Quality Defect / Particulate Matter',
                'reason_description' => 'Visible sub-visible microscopic glass flake identified in two retained inspection units during routine 6-month stability evaluation. No adverse patient events reported.',
                'action_required' => 'Halt distribution immediately. Quarantine all hospital stock and arrange reverse logistics collection.',
                'affected_quantity' => 10000,
                'returned_quantity' => 4250,
                'quarantined_quantity' => 4250,
                'destroyed_quantity' => 0,
                'status' => 'active',
                'initiated_at' => $now->copy()->subDays(14),
            ]
        );

        RecallReturn::updateOrCreate(
            [
                'recall_id' => $recall->id,
                'return_reference' => 'RET-LOG-2026-0041'
            ],
            [
                'user_id' => $manufacturer->id,
                'return_source_type' => 'Distributor Warehouse',
                'returned_by_user_id' => $distributor->id,
                'source_name' => 'MedSupply Eastern Distribution Center',
                'source_location' => 'Kolkata Hub, Bay 9',
                'quantity_returned' => 3100,
                'disposition_status' => 'quarantined',
                'lot_condition' => 'Unopened master corrugated cartons with intact tamper seals.',
                'inspection_notes' => 'Received by QA reverse-logistics officer. Transferred to Secure Hazardous Quarantine Vault.',
                'received_at' => $now->copy()->subDays(7),
                'received_by_officer' => 'Inspector P. C. Roy (State Drug Inspectorate Witnessed)',
            ]
        );

        RecallReturn::updateOrCreate(
            [
                'recall_id' => $recall->id,
                'return_reference' => 'RET-LOG-2026-0042'
            ],
            [
                'user_id' => $manufacturer->id,
                'return_source_type' => 'Hospital Pharmacy',
                'returned_by_user_id' => null,
                'source_name' => 'AMRI Hospital Inpatient Pharmacy Unit',
                'source_location' => 'Dhakuria, Kolkata',
                'quantity_returned' => 1150,
                'disposition_status' => 'quarantined',
                'lot_condition' => 'Individual infusion vials in original shipper boxes.',
                'inspection_notes' => 'Stock reconciled with delivery invoices. Awaiting destruction protocol clearance.',
                'received_at' => $now->copy()->subDays(3),
                'received_by_officer' => 'Inspector P. C. Roy',
            ]
        );
    }
}
