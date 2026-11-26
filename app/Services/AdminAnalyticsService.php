<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Investigation;
use App\Models\Order;
use App\Models\PharmacyOrder;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductionRecord;
use App\Models\QualityTest;
use App\Models\Recall;
use App\Models\RecallReturn;
use App\Models\Shipment;
use App\Models\User;
use App\Models\VerificationLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminAnalyticsService
{
    /**
     * Parse and validate date filters from request.
     * Supported: 7d, 30d (default), 90d, year, custom
     */
    public function resolveDateRange(Request $request): array
    {
        $period = $request->input('period', '30d');
        $now = Carbon::now();

        switch ($period) {
            case '7d':
                $startDate = $now->copy()->subDays(6)->startOfDay();
                $endDate = $now->copy()->endOfDay();
                $label = 'Last 7 Days';
                break;

            case '90d':
                $startDate = $now->copy()->subDays(89)->startOfDay();
                $endDate = $now->copy()->endOfDay();
                $label = 'Last 90 Days';
                break;

            case 'year':
                $startDate = $now->copy()->startOfYear();
                $endDate = $now->copy()->endOfDay();
                $label = 'This Year (' . $now->year . ')';
                break;

            case 'custom':
                $startInput = $request->input('start_date');
                $endInput = $request->input('end_date');

                if ($startInput && $endInput) {
                    try {
                        $parsedStart = Carbon::parse($startInput)->startOfDay();
                        $parsedEnd = Carbon::parse($endInput)->endOfDay();

                        if ($parsedEnd->gte($parsedStart)) {
                            $startDate = $parsedStart;
                            $endDate = $parsedEnd;
                            $label = $startDate->format('M d, Y') . ' — ' . $endDate->format('M d, Y');
                            break;
                        }
                    } catch (\Exception $e) {
                        // Fallback to 30d on parse error
                    }
                }
                // Fallthrough if invalid custom dates
                $period = '30d';
                $startDate = $now->copy()->subDays(29)->startOfDay();
                $endDate = $now->copy()->endOfDay();
                $label = 'Last 30 Days';
                break;

            case '30d':
            default:
                $period = '30d';
                $startDate = $now->copy()->subDays(29)->startOfDay();
                $endDate = $now->copy()->endOfDay();
                $label = 'Last 30 Days';
                break;
        }

        $durationDays = max(1, $startDate->diffInDays($endDate) + 1);
        $prevEndDate = $startDate->copy()->subSecond();
        $prevStartDate = $startDate->copy()->subDays($durationDays)->startOfDay();

        return [
            'period'         => $period,
            'label'          => $label,
            'start_date'     => $startDate,
            'end_date'       => $endDate,
            'prev_start'     => $prevStartDate,
            'prev_end'       => $prevEndDate,
            'start_date_str' => $startDate->format('Y-m-d'),
            'end_date_str'   => $endDate->format('Y-m-d'),
        ];
    }

    /**
     * Compute the 16 real-data KPI cards.
     */
    public function getKpiCards(array $range): array
    {
        $start = $range['start_date'];
        $end = $range['end_date'];
        $now = Carbon::now();

        // 1. Total Registered Users
        $totalUsers = User::count();
        $usersInPeriod = User::whereBetween('created_at', [$start, $end])->count();

        // 2. Pending User Registrations
        $pendingRegistrations = User::where('status', 'pending')->where('role', '!=', 'admin')->count();
        $pendingInPeriod = User::where('status', 'pending')->where('role', '!=', 'admin')->whereBetween('created_at', [$start, $end])->count();

        // 3. Verified Organizations
        $verifiedOrganizations = User::whereIn('status', ['approved', 'verified'])->where('role', '!=', 'admin')->count();

        // 4. Total Manufacturers
        $totalManufacturers = User::where(function ($q) {
            $q->where('role', 'manufacturer')->orWhereHas('manufacturerProfile');
        })->where('role', '!=', 'admin')->count();

        // 5. Total Distributors
        $totalDistributors = User::where(function ($q) {
            $q->where('role', 'distributor')
              ->orWhere(function ($sub) {
                  $sub->where('role', 'distributor_pharmacy')
                      ->where(function ($dp) {
                          $dp->whereHas('distributorProfile', fn($p) => $p->where('organization_type', 'distributor'))
                             ->orWhereDoesntHave('distributorProfile');
                      });
              });
        })->where('role', '!=', 'admin')->count();

        // 6. Total Pharmacies
        $totalPharmacies = User::where(function ($q) {
            $q->where('role', 'pharmacy')
              ->orWhere(function ($sub) {
                  $sub->where('role', 'distributor_pharmacy')
                      ->whereHas('distributorProfile', fn($p) => $p->where('organization_type', 'pharmacy'));
              });
        })->where('role', '!=', 'admin')->count();

        // 7. Total Registered Medicines
        $totalMedicines = Product::count();
        $medicinesInPeriod = Product::whereBetween('created_at', [$start, $end])->count();

        // 8. Active Batches
        $activeBatches = ProductBatch::where('status', 'active')->count();

        // 9. Pending Quality-Control Batches
        $pendingQcBatches = ProductBatch::where(function ($q) {
            $q->where('status', 'quarantined')->orWhereNull('released_at');
        })->where('status', '!=', 'recalled')->count();

        // 10. Released Batches
        $releasedBatches = ProductBatch::whereNotNull('released_at')->where('status', '!=', 'recalled')->count();
        $releasedInPeriod = ProductBatch::whereNotNull('released_at')->where('status', '!=', 'recalled')->whereBetween('released_at', [$start, $end])->count();

        // 11. Recalled Batches
        $recalledBatches = ProductBatch::where('status', 'recalled')->count();
        $recalledInPeriod = ProductBatch::where('status', 'recalled')->whereBetween('recalled_at', [$start, $end])->count();

        // 12. Total Orders
        $totalMfgOrders = Order::count();
        $totalPharmOrders = PharmacyOrder::count();
        $totalOrders = $totalMfgOrders + $totalPharmOrders;
        $ordersInPeriod = Order::whereBetween('created_at', [$start, $end])->count() + PharmacyOrder::whereBetween('created_at', [$start, $end])->count();

        // 13. Total Shipments
        $totalShipments = Shipment::count();
        $shipmentsInPeriod = Shipment::whereBetween('created_at', [$start, $end])->count();

        // 14. Active Recalls
        $activeRecalls = Recall::whereIn('status', ['initiated', 'active', 'in_progress', 'quarantine_review'])->count();

        // 15. Expiring Medicine Batches (next 90 days, mutually exclusive from expired/recalled)
        $expiringBatches = ProductBatch::whereBetween('expiry_date', [$now, $now->copy()->addDays(90)])
            ->whereNotIn('status', ['recalled', 'expired'])
            ->count();

        // 16. Suspicious Activities
        $suspiciousScans = VerificationLog::whereIn('result', ['counterfeit', 'suspicious', 'recalled'])->count();
        $openInvestigations = Investigation::where('status', 'open')->count();
        $suspiciousActivities = $suspiciousScans + $openInvestigations;
        $suspiciousInPeriod = VerificationLog::whereIn('result', ['counterfeit', 'suspicious', 'recalled'])->whereBetween('created_at', [$start, $end])->count();

        return [
            [
                'id'          => 'total_users',
                'title'       => 'Total Registered Users',
                'value'       => $totalUsers,
                'period_text' => "+{$usersInPeriod} in selected period",
                'icon'        => 'bi-people-fill',
                'color'       => 'blue',
                'status'      => 'info',
                'url'         => route('admin.users'),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'pending_registrations',
                'title'       => 'Pending Registrations',
                'value'       => $pendingRegistrations,
                'period_text' => "{$pendingInPeriod} submitted recently",
                'icon'        => 'bi-hourglass-split',
                'color'       => 'warning',
                'status'      => $pendingRegistrations > 0 ? 'warning' : 'success',
                'url'         => route('admin.users', ['status' => 'pending']),
                'is_snapshot' => false,
            ],
            [
                'id'          => 'verified_organizations',
                'title'       => 'Verified Organizations',
                'value'       => $verifiedOrganizations,
                'period_text' => 'Compliant GMP & GSP entities',
                'icon'        => 'bi-patch-check-fill',
                'color'       => 'teal',
                'status'      => 'success',
                'url'         => route('admin.organizations', ['status' => 'approved']),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'total_manufacturers',
                'title'       => 'Total Manufacturers',
                'value'       => $totalManufacturers,
                'period_text' => 'Licensed pharma production plants',
                'icon'        => 'bi-building',
                'color'       => 'blue',
                'status'      => 'info',
                'url'         => route('admin.manufacturers'),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'total_distributors',
                'title'       => 'Total Distributors',
                'value'       => $totalDistributors,
                'period_text' => 'Logistics & wholesale supply hubs',
                'icon'        => 'bi-truck-front-fill',
                'color'       => 'teal',
                'status'      => 'info',
                'url'         => route('admin.distributors'),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'total_pharmacies',
                'title'       => 'Total Pharmacies',
                'value'       => $totalPharmacies,
                'period_text' => 'Point-of-dispense healthcare units',
                'icon'        => 'bi-hospital-fill',
                'color'       => 'purple',
                'status'      => 'info',
                'url'         => route('admin.pharmacies'),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'total_medicines',
                'title'       => 'Registered Medicines',
                'value'       => $totalMedicines,
                'period_text' => "+{$medicinesInPeriod} in selected period",
                'icon'        => 'bi-capsule-pill',
                'color'       => 'blue',
                'status'      => 'info',
                'url'         => route('admin.medicines'),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'active_batches',
                'title'       => 'Active Batches',
                'value'       => $activeBatches,
                'period_text' => 'Live in national supply chain',
                'icon'        => 'bi-boxes',
                'color'       => 'teal',
                'status'      => 'success',
                'url'         => route('admin.batches', ['status' => 'active']),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'pending_qc_batches',
                'title'       => 'Pending QC Batches',
                'value'       => $pendingQcBatches,
                'period_text' => 'Awaiting lab release clearance',
                'icon'        => 'bi-clipboard2-pulse-fill',
                'color'       => 'warning',
                'status'      => $pendingQcBatches > 0 ? 'warning' : 'success',
                'url'         => route('admin.batches', ['status' => 'quarantined']),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'released_batches',
                'title'       => 'Released Batches',
                'value'       => $releasedBatches,
                'period_text' => "+{$releasedInPeriod} released in period",
                'icon'        => 'bi-check2-circle',
                'color'       => 'success',
                'status'      => 'success',
                'url'         => route('admin.batches', ['status' => 'active']),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'recalled_batches',
                'title'       => 'Recalled Batches',
                'value'       => $recalledBatches,
                'period_text' => $recalledInPeriod > 0 ? "{$recalledInPeriod} issued in period" : 'No new recalls in period',
                'icon'        => 'bi-exclamation-octagon-fill',
                'color'       => 'danger',
                'status'      => $recalledBatches > 0 ? 'danger' : 'success',
                'url'         => route('admin.batches', ['status' => 'recalled']),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'total_orders',
                'title'       => 'Total Orders',
                'value'       => $totalOrders,
                'period_text' => "+{$ordersInPeriod} placed in period",
                'icon'        => 'bi-cart-check-fill',
                'color'       => 'blue',
                'status'      => 'info',
                'url'         => route('admin.shipments'),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'total_shipments',
                'title'       => 'Total Shipments',
                'value'       => $totalShipments,
                'period_text' => "+{$shipmentsInPeriod} tracked in period",
                'icon'        => 'bi-send-fill',
                'color'       => 'teal',
                'status'      => 'info',
                'url'         => route('admin.shipments'),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'active_recalls',
                'title'       => 'Active Recalls',
                'value'       => $activeRecalls,
                'period_text' => 'Ongoing quarantine actions',
                'icon'        => 'bi-megaphone-fill',
                'color'       => 'danger',
                'status'      => $activeRecalls > 0 ? 'danger' : 'success',
                'url'         => route('admin.batches', ['status' => 'recalled']),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'expiring_batches',
                'title'       => 'Expiring Batches (<90d)',
                'value'       => $expiringBatches,
                'period_text' => 'Batches expiring within 90 days',
                'icon'        => 'bi-clock-history',
                'color'       => 'warning',
                'status'      => $expiringBatches > 0 ? 'warning' : 'success',
                'url'         => route('admin.batches'),
                'is_snapshot' => true,
            ],
            [
                'id'          => 'suspicious_activities',
                'title'       => 'Suspicious Activities',
                'value'       => $suspiciousActivities,
                'period_text' => "{$suspiciousInPeriod} alerts in period",
                'icon'        => 'bi-shield-exclamation',
                'color'       => 'danger',
                'status'      => $suspiciousActivities > 0 ? 'danger' : 'success',
                'url'         => route('admin.verifications'),
                'is_snapshot' => true,
            ],
        ];
    }

    /**
     * Generate standard time intervals / buckets for line and bar charts.
     */
    public function generateBuckets(Carbon $startDate, Carbon $endDate): array
    {
        $diffDays = $startDate->diffInDays($endDate) + 1;
        $buckets = [];

        if ($diffDays <= 14) {
            // Daily granularity
            $cursor = $startDate->copy()->startOfDay();
            while ($cursor->lte($endDate)) {
                $bStart = $cursor->copy()->startOfDay();
                $bEnd = $cursor->copy()->endOfDay();
                $buckets[] = [
                    'label' => $cursor->format('M d'),
                    'start' => $bStart,
                    'end'   => $bEnd,
                ];
                $cursor->addDay();
            }
        } elseif ($diffDays <= 60) {
            // Group every 2-3 days or daily (approx 15-30 points)
            $step = ($diffDays > 31) ? 2 : 1;
            $cursor = $startDate->copy()->startOfDay();
            while ($cursor->lte($endDate)) {
                $bStart = $cursor->copy()->startOfDay();
                $bEnd = $cursor->copy()->addDays($step - 1)->endOfDay();
                if ($bEnd->gt($endDate)) {
                    $bEnd = $endDate->copy()->endOfDay();
                }
                $label = ($step > 1 && $bStart->format('M d') !== $bEnd->format('M d'))
                    ? $bStart->format('M d') . '-' . $bEnd->format('d')
                    : $bStart->format('M d');

                $buckets[] = [
                    'label' => $label,
                    'start' => $bStart,
                    'end'   => $bEnd,
                ];
                $cursor->addDays($step);
            }
        } elseif ($diffDays <= 180) {
            // Weekly granularity
            $cursor = $startDate->copy()->startOfDay();
            while ($cursor->lte($endDate)) {
                $bStart = $cursor->copy()->startOfDay();
                $bEnd = $cursor->copy()->addDays(6)->endOfDay();
                if ($bEnd->gt($endDate)) {
                    $bEnd = $endDate->copy()->endOfDay();
                }
                $buckets[] = [
                    'label' => $bStart->format('M d') . ' - ' . $bEnd->format('M d'),
                    'start' => $bStart,
                    'end'   => $bEnd,
                ];
                $cursor->addDays(7);
            }
        } else {
            // Monthly granularity
            $cursor = $startDate->copy()->startOfMonth();
            while ($cursor->lte($endDate)) {
                $bStart = $cursor->copy()->startOfMonth();
                $bEnd = $cursor->copy()->endOfMonth();
                if ($bStart->lt($startDate)) {
                    $bStart = $startDate->copy();
                }
                if ($bEnd->gt($endDate)) {
                    $bEnd = $endDate->copy();
                }
                $buckets[] = [
                    'label' => $cursor->format('M Y'),
                    'start' => $bStart,
                    'end'   => $bEnd,
                ];
                $cursor->addMonth();
            }
        }

        return $buckets;
    }

    /**
     * Graph 1: Supply Chain Activity (Line chart)
     * Orders created, Orders approved, Shipments created, Shipments delivered.
     */
    public function getSupplyChainActivityChart(array $range): array
    {
        $buckets = $this->generateBuckets($range['start_date'], $range['end_date']);
        $start = $range['start_date'];
        $end = $range['end_date'];

        $orders = Order::whereBetween('created_at', [$start, $end])
            ->orWhereBetween('approved_at', [$start, $end])
            ->get(['id', 'status', 'created_at', 'approved_at']);

        $pharmOrders = PharmacyOrder::whereBetween('created_at', [$start, $end])
            ->orWhereBetween('approved_at', [$start, $end])
            ->get(['id', 'status', 'created_at', 'approved_at']);

        $shipments = Shipment::whereBetween('created_at', [$start, $end])
            ->orWhereBetween('delivered_at', [$start, $end])
            ->get(['id', 'status', 'created_at', 'delivered_at']);

        $labels = [];
        $ordersCreatedData = [];
        $ordersApprovedData = [];
        $shipmentsCreatedData = [];
        $shipmentsDeliveredData = [];

        foreach ($buckets as $b) {
            $labels[] = $b['label'];
            $bStart = $b['start'];
            $bEnd = $b['end'];

            // Orders Created
            $oc = $orders->filter(fn($o) => $o->created_at && $o->created_at->between($bStart, $bEnd))->count()
                + $pharmOrders->filter(fn($o) => $o->created_at && $o->created_at->between($bStart, $bEnd))->count();

            // Orders Approved
            $oa = $orders->filter(fn($o) => ($o->approved_at && $o->approved_at->between($bStart, $bEnd)) || ($o->status === 'approved' && $o->created_at && $o->created_at->between($bStart, $bEnd)))->count()
                + $pharmOrders->filter(fn($o) => ($o->approved_at && $o->approved_at->between($bStart, $bEnd)) || ($o->status === 'approved' && $o->created_at && $o->created_at->between($bStart, $bEnd)))->count();

            // Shipments Created
            $sc = $shipments->filter(fn($s) => $s->created_at && $s->created_at->between($bStart, $bEnd))->count();

            // Shipments Delivered
            $sd = $shipments->filter(fn($s) => ($s->delivered_at && $s->delivered_at->between($bStart, $bEnd)) || ($s->status === 'delivered' && $s->created_at && $s->created_at->between($bStart, $bEnd)))->count();

            $ordersCreatedData[] = $oc;
            $ordersApprovedData[] = $oa;
            $shipmentsCreatedData[] = $sc;
            $shipmentsDeliveredData[] = $sd;
        }

        return [
            'type'   => 'line',
            'labels' => $labels,
            'datasets' => [
                [
                    'label'           => 'Orders Created',
                    'data'            => $ordersCreatedData,
                    'borderColor'     => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'tension'         => 0.35,
                    'fill'            => false,
                    'borderWidth'     => 2.5,
                ],
                [
                    'label'           => 'Orders Approved',
                    'data'            => $ordersApprovedData,
                    'borderColor'     => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'tension'         => 0.35,
                    'fill'            => false,
                    'borderWidth'     => 2,
                ],
                [
                    'label'           => 'Shipments Created',
                    'data'            => $shipmentsCreatedData,
                    'borderColor'     => '#0d9488',
                    'backgroundColor' => 'rgba(13, 148, 136, 0.1)',
                    'tension'         => 0.35,
                    'fill'            => false,
                    'borderWidth'     => 2,
                ],
                [
                    'label'           => 'Shipments Delivered',
                    'data'            => $shipmentsDeliveredData,
                    'borderColor'     => '#8b5cf6',
                    'backgroundColor' => 'rgba(139, 92, 246, 0.1)',
                    'tension'         => 0.35,
                    'fill'            => false,
                    'borderWidth'     => 2,
                ],
            ],
        ];
    }

    /**
     * Graph 2: Batch Status Distribution (Doughnut chart)
     */
    public function getBatchStatusDistributionChart(): array
    {
        $now = Carbon::now();

        $releasedCount = ProductBatch::where('status', 'active')
            ->where('expiry_date', '>=', $now)
            ->count();

        $quarantineCount = ProductBatch::where('status', 'quarantined')
            ->where('expiry_date', '>=', $now)
            ->count();

        $holdCount = ProductBatch::where('status', 'hold')
            ->where('expiry_date', '>=', $now)
            ->count();

        $recalledCount = ProductBatch::where('status', 'recalled')->count();

        $expiredCount = ProductBatch::where(function ($q) use ($now) {
            $q->where('status', 'expired')
              ->orWhere('expiry_date', '<', $now);
        })->where('status', '!=', 'recalled')->count();

        $otherCount = ProductBatch::whereNotIn('status', ['active', 'quarantined', 'hold', 'recalled', 'expired'])
            ->where('expiry_date', '>=', $now)
            ->count();

        $labels = ['Released / Active', 'Pending Inspection', 'On Hold', 'Recalled', 'Expired'];
        $data = [$releasedCount, $quarantineCount, $holdCount, $recalledCount, $expiredCount];
        $colors = ['#10b981', '#f59e0b', '#64748b', '#ef4444', '#dc2626'];

        if ($otherCount > 0) {
            $labels[] = 'Other Statuses';
            $data[] = $otherCount;
            $colors[] = '#8b5cf6';
        }

        return [
            'type'     => 'doughnut',
            'labels'   => $labels,
            'datasets' => [
                [
                    'data'            => $data,
                    'backgroundColor' => $colors,
                    'borderWidth'     => 2,
                    'hoverOffset'     => 4,
                ],
            ],
            'total'    => array_sum($data),
        ];
    }

    /**
     * Graph 3: Organization Verification (Doughnut chart)
     */
    public function getOrganizationVerificationChart(): array
    {
        $approved = User::where('role', '!=', 'admin')
            ->whereIn('status', ['approved', 'verified'])
            ->count();

        $pending = User::where('role', '!=', 'admin')
            ->where('status', 'pending')
            ->count();

        $rejected = User::where('role', '!=', 'admin')
            ->where('status', 'rejected')
            ->count();

        $suspended = User::where('role', '!=', 'admin')
            ->where('status', 'suspended')
            ->count();

        return [
            'type'     => 'doughnut',
            'labels'   => ['Approved / Verified', 'Pending Review', 'Suspended', 'Rejected'],
            'datasets' => [
                [
                    'data'            => [$approved, $pending, $suspended, $rejected],
                    'backgroundColor' => ['#0d9488', '#f59e0b', '#ef4444', '#64748b'],
                    'borderWidth'     => 2,
                    'hoverOffset'     => 4,
                ],
            ],
            'total'    => $approved + $pending + $rejected + $suspended,
        ];
    }

    /**
     * Graph 4: Production Analytics (Bar chart)
     * Production volume, number of batches, quality testing outcomes (pass/fail).
     */
    public function getProductionAnalyticsChart(array $range): array
    {
        $buckets = $this->generateBuckets($range['start_date'], $range['end_date']);
        $start = $range['start_date'];
        $end = $range['end_date'];

        $records = ProductionRecord::whereBetween('created_at', [$start, $end])
            ->get(['id', 'quantity_produced', 'quantity_rejected', 'quality_status', 'created_at']);

        $tests = QualityTest::whereBetween('tested_at', [$start->toDateString(), $end->toDateString()])
            ->orWhereBetween('created_at', [$start, $end])
            ->get(['id', 'test_result', 'tested_at', 'created_at']);

        $labels = [];
        $volumeData = [];
        $batchCountData = [];
        $qcPassData = [];
        $qcFailData = [];

        foreach ($buckets as $b) {
            $labels[] = $b['label'];
            $bStart = $b['start'];
            $bEnd = $b['end'];

            $bucketRecords = $records->filter(fn($r) => $r->created_at && $r->created_at->between($bStart, $bEnd));
            $bucketTests = $tests->filter(function ($t) use ($bStart, $bEnd) {
                $testDate = $t->tested_at ? Carbon::parse($t->tested_at) : $t->created_at;
                return $testDate && $testDate->between($bStart, $bEnd);
            });

            $volumeData[] = (int) $bucketRecords->sum('quantity_produced');
            $batchCountData[] = $bucketRecords->count();
            $qcPassData[] = $bucketTests->where('test_result', 'passed')->count();
            $qcFailData[] = $bucketTests->where('test_result', 'failed')->count();
        }

        return [
            'type'   => 'bar',
            'labels' => $labels,
            'datasets' => [
                [
                    'label'           => 'Units Produced',
                    'data'            => $volumeData,
                    'backgroundColor' => 'rgba(13, 148, 136, 0.75)',
                    'borderColor'     => '#0d9488',
                    'borderWidth'     => 1,
                    'yAxisID'         => 'y',
                ],
                [
                    'label'           => 'QC Passed Tests',
                    'data'            => $qcPassData,
                    'backgroundColor' => 'rgba(16, 185, 129, 0.75)',
                    'borderColor'     => '#10b981',
                    'borderWidth'     => 1,
                    'yAxisID'         => 'y1',
                ],
                [
                    'label'           => 'QC Failed / Flagged',
                    'data'            => $qcFailData,
                    'backgroundColor' => 'rgba(239, 68, 68, 0.75)',
                    'borderColor'     => '#ef4444',
                    'borderWidth'     => 1,
                    'yAxisID'         => 'y1',
                ],
            ],
        ];
    }

    /**
     * Graph 5: Recall Analytics (Bar chart)
     * Total cases, active recalls, completed recalls, affected batches, returned stock.
     */
    public function getRecallAnalyticsChart(): array
    {
        $totalCases = Recall::count();
        $activeRecalls = Recall::whereIn('status', ['initiated', 'active', 'in_progress', 'quarantine_review'])->count();
        $completedRecalls = Recall::where('status', 'completed')->count();
        $affectedBatches = Recall::whereNotNull('product_batch_id')->distinct('product_batch_id')->count('product_batch_id');
        $returnedStock = (int) (RecallReturn::sum('quantity_returned') ?: Recall::sum('returned_quantity'));

        return [
            'type'   => 'bar',
            'labels' => ['Total Recall Cases', 'Active Recalls', 'Completed Recalls', 'Affected Batches', 'Returned Units'],
            'datasets' => [
                [
                    'label'           => 'Recall Telemetry',
                    'data'            => [$totalCases, $activeRecalls, $completedRecalls, $affectedBatches, $returnedStock],
                    'backgroundColor' => [
                        'rgba(239, 68, 68, 0.75)',
                        'rgba(249, 115, 22, 0.75)',
                        'rgba(16, 185, 129, 0.75)',
                        'rgba(139, 92, 246, 0.75)',
                        'rgba(13, 148, 136, 0.75)',
                    ],
                    'borderColor'     => ['#ef4444', '#f97316', '#10b981', '#8b5cf6', '#0d9488'],
                    'borderWidth'     => 1.5,
                ],
            ],
        ];
    }

    /**
     * Graph 6: Expiry Monitoring (Bar chart)
     * Mutually exclusive buckets: Expired, Expiring <= 30d, 31-60d, 61-90d, Safe (>90d).
     */
    public function getExpiryMonitoringChart(): array
    {
        $now = Carbon::now();
        $in30 = $now->copy()->addDays(30);
        $in31 = $now->copy()->addDays(31);
        $in60 = $now->copy()->addDays(60);
        $in61 = $now->copy()->addDays(61);
        $in90 = $now->copy()->addDays(90);

        // 1. Expired (past expiry_date)
        $expired = ProductBatch::where('expiry_date', '<', $now)
            ->where('status', '!=', 'recalled')
            ->count();

        // 2. Expiring in 1 - 30 days
        $expiring30 = ProductBatch::whereBetween('expiry_date', [$now, $in30])
            ->whereNotIn('status', ['recalled', 'expired'])
            ->count();

        // 3. Expiring in 31 - 60 days
        $expiring60 = ProductBatch::whereBetween('expiry_date', [$in31, $in60])
            ->whereNotIn('status', ['recalled', 'expired'])
            ->count();

        // 4. Expiring in 61 - 90 days
        $expiring90 = ProductBatch::whereBetween('expiry_date', [$in61, $in90])
            ->whereNotIn('status', ['recalled', 'expired'])
            ->count();

        // 5. Safe shelf life (> 90 days)
        $healthy = ProductBatch::where('expiry_date', '>', $in90)
            ->whereNotIn('status', ['recalled', 'expired'])
            ->count();

        return [
            'type'   => 'bar',
            'labels' => ['Expired', '1 – 30 Days', '31 – 60 Days', '61 – 90 Days', '> 90 Days (Safe)'],
            'datasets' => [
                [
                    'label'           => 'Batch Count by Expiry Horizon',
                    'data'            => [$expired, $expiring30, $expiring60, $expiring90, $healthy],
                    'backgroundColor' => [
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(249, 115, 22, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                    ],
                    'borderColor'     => ['#ef4444', '#f97316', '#f59e0b', '#3b82f6', '#10b981'],
                    'borderWidth'     => 1.5,
                ],
            ],
        ];
    }

    /**
     * Graph 7: User Registration Trends (Area / Line chart)
     * New user registrations over time grouped by role.
     */
    public function getUserRegistrationTrendsChart(array $range): array
    {
        $buckets = $this->generateBuckets($range['start_date'], $range['end_date']);
        $start = $range['start_date'];
        $end = $range['end_date'];

        $users = User::whereBetween('created_at', [$start, $end])
            ->with(['distributorProfile'])
            ->get(['id', 'role', 'created_at']);

        $labels = [];
        $mfgData = [];
        $distData = [];
        $pharmData = [];

        foreach ($buckets as $b) {
            $labels[] = $b['label'];
            $bStart = $b['start'];
            $bEnd = $b['end'];

            $bucketUsers = $users->filter(fn($u) => $u->created_at && $u->created_at->between($bStart, $bEnd));

            $mfgData[] = $bucketUsers->where('role', 'manufacturer')->count();

            $distData[] = $bucketUsers->filter(function ($u) {
                if ($u->role === 'distributor') return true;
                if ($u->role === 'distributor_pharmacy') {
                    return optional($u->distributorProfile)->organization_type !== 'pharmacy';
                }
                return false;
            })->count();

            $pharmData[] = $bucketUsers->filter(function ($u) {
                if ($u->role === 'pharmacy') return true;
                if ($u->role === 'distributor_pharmacy') {
                    return optional($u->distributorProfile)->organization_type === 'pharmacy';
                }
                return false;
            })->count();
        }

        return [
            'type'   => 'line',
            'labels' => $labels,
            'datasets' => [
                [
                    'label'           => 'Manufacturers',
                    'data'            => $mfgData,
                    'borderColor'     => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.15)',
                    'fill'            => true,
                    'tension'         => 0.35,
                    'borderWidth'     => 2,
                ],
                [
                    'label'           => 'Distributors',
                    'data'            => $distData,
                    'borderColor'     => '#0d9488',
                    'backgroundColor' => 'rgba(13, 148, 136, 0.15)',
                    'fill'            => true,
                    'tension'         => 0.35,
                    'borderWidth'     => 2,
                ],
                [
                    'label'           => 'Pharmacies',
                    'data'            => $pharmData,
                    'borderColor'     => '#8b5cf6',
                    'backgroundColor' => 'rgba(139, 92, 246, 0.15)',
                    'fill'            => true,
                    'tension'         => 0.35,
                    'borderWidth'     => 2,
                ],
            ],
        ];
    }

    /**
     * Graph 8: Shipment Performance (Bar chart)
     * Pending, in-transit, delivered, delayed/held, cancelled.
     */
    public function getShipmentPerformanceChart(): array
    {
        $pending = Shipment::where('status', 'pending')->count();
        $inTransit = Shipment::where('status', 'in_transit')->count();
        $delivered = Shipment::where('status', 'delivered')->count();
        $delayedOrHeld = Shipment::whereIn('status', ['held_customs', 'delayed'])
            ->orWhere('temperature_alert', true)
            ->count();
        $cancelled = Shipment::where('status', 'cancelled')->count();

        return [
            'type'   => 'bar',
            'labels' => ['Pending', 'In-Transit', 'Delivered', 'Delayed / Alert', 'Cancelled'],
            'datasets' => [
                [
                    'label'           => 'Shipment Volume by Status',
                    'data'            => [$pending, $inTransit, $delivered, $delayedOrHeld, $cancelled],
                    'backgroundColor' => [
                        'rgba(100, 116, 139, 0.75)',
                        'rgba(13, 148, 136, 0.75)',
                        'rgba(16, 185, 129, 0.75)',
                        'rgba(245, 158, 11, 0.75)',
                        'rgba(239, 68, 68, 0.75)',
                    ],
                    'borderColor'     => ['#64748b', '#0d9488', '#10b981', '#f59e0b', '#ef4444'],
                    'borderWidth'     => 1.5,
                ],
            ],
            'total'  => $pending + $inTransit + $delivered + $delayedOrHeld + $cancelled,
        ];
    }

    /**
     * Compile complete analytics payload for controller and JSON API.
     */
    public function getFullAnalytics(Request $request): array
    {
        $range = $this->resolveDateRange($request);
        $kpiCards = $this->getKpiCards($range);

        $graphs = [
            'supply_chain_activity'   => $this->getSupplyChainActivityChart($range),
            'batch_status'            => $this->getBatchStatusDistributionChart(),
            'organization_status'     => $this->getOrganizationVerificationChart(),
            'production_analytics'    => $this->getProductionAnalyticsChart($range),
            'recall_analytics'        => $this->getRecallAnalyticsChart(),
            'expiry_monitoring'       => $this->getExpiryMonitoringChart(),
            'user_registration_trends'=> $this->getUserRegistrationTrendsChart($range),
            'shipment_performance'    => $this->getShipmentPerformanceChart(),
        ];

        return [
            'range'    => [
                'period'     => $range['period'],
                'label'      => $range['label'],
                'start_date' => $range['start_date_str'],
                'end_date'   => $range['end_date_str'],
            ],
            'kpis'     => $kpiCards,
            'graphs'   => $graphs,
        ];
    }
}
