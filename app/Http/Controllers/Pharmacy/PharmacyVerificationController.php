<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ProductBatch;
use App\Models\VerificationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacyVerificationController extends Controller
{
    /**
     * 63-64. Medicine Verification Hub & QR Scanner Interface
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $recentVerifications = VerificationLog::with('batch.product')
            ->where(function ($q) use ($user) {
                $q->where('scanned_by_type', 'pharmacy')
                  ->orWhere('resolved_by', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get();

        $pharmacyLogs = VerificationLog::where('scanned_by_type', 'pharmacy')->get();
        $totalScans = $pharmacyLogs->count();
        $genuineScans = $pharmacyLogs->where('result', 'genuine')->count();
        $flaggedScans = $pharmacyLogs->whereIn('result', ['suspicious', 'counterfeit', 'expired', 'recalled'])->count();
        $avgRisk = $totalScans > 0 ? (float) $pharmacyLogs->avg('risk_score') : 0.0;

        $metrics = [
            'total_scanned' => $totalScans,
            'total_scans' => $totalScans,
            'genuine_verified' => $genuineScans,
            'genuine_scans' => $genuineScans,
            'suspicious_alerts' => $pharmacyLogs->whereIn('result', ['suspicious', 'counterfeit'])->count(),
            'expired_or_recalled' => $pharmacyLogs->whereIn('result', ['expired', 'recalled'])->count(),
            'flagged_scans' => $flaggedScans,
            'avg_risk_score' => $avgRisk,
        ];

        return view('pharmacy.verification.index', compact('recentVerifications', 'metrics'));
    }

    /**
     * Process medicine GS1 DataMatrix / QR Code / Serial Number Verification
     */
    public function verify(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'qr_payload' => ['required', 'string', 'max:500'],
            'location_city' => ['nullable', 'string', 'max:100'],
        ]);

        $payload = trim($validated['qr_payload']);

        // 1. Check direct batch number, GTIN or cryptographic secret match
        $batch = ProductBatch::with(['product.manufacturer.manufacturerProfile', 'manufacturer.manufacturerProfile'])
            ->where('batch_number', $payload)
            ->orWhere('gtin', $payload)
            ->orWhere('qr_code_secret', $payload)
            ->first();

        // 2. Fallback search if payload is composite string
        if (!$batch) {
            $batches = ProductBatch::with(['product.manufacturer.manufacturerProfile', 'manufacturer.manufacturerProfile'])->get();
            foreach ($batches as $b) {
                if (str_contains($payload, $b->batch_number) || ($b->gtin && str_contains($payload, $b->gtin))) {
                    $batch = $b;
                    break;
                }
            }
        }

        // Determine verification outcome
        $result = 'genuine';
        $riskScore = 0;
        $alertMessage = null;

        if (!$batch) {
            $result = 'counterfeit';
            $riskScore = 95;
            $alertMessage = 'Unregistered serial/barcode payload. No matching record found in the National Medicine Ledger.';
            $productName = 'Unknown Unregistered Pharmaceutical Formulation';
        } else {
            $productName = $batch->product->product_name ?? 'Pharmaceutical Product';

            // Check if recalled
            if ($batch->status === 'recalled') {
                $result = 'recalled';
                $riskScore = 100;
                $alertMessage = "CRITICAL ALERT: Batch {$batch->batch_number} has been recalled by regulatory authority. Reason: " . ($batch->recall_reason ?? 'Quality safety recall notice.') . " DO NOT DISPENSE.";
            }
            // Check if expired
            elseif ($batch->expiry_date && $batch->expiry_date->isPast()) {
                $result = 'expired';
                $riskScore = 80;
                $alertMessage = "EXPIRED: Batch {$batch->batch_number} expired on {$batch->expiry_date->format('M d, Y')}. Hazardous to dispense.";
            }
            // Check if quarantined / hold
            elseif ($batch->status === 'quarantined' || $batch->status === 'hold') {
                $result = 'suspicious';
                $riskScore = 60;
                $alertMessage = "UNDER QA HOLD: Batch {$batch->batch_number} is temporarily quarantined under regulatory investigation.";
            }
            // Genuine active batch
            else {
                $result = 'genuine';
                $riskScore = 0;
                $alertMessage = 'Genuine Pharmaceutical Batch verified with authenticated manufacturer provenance and active regulatory ledger compliance.';
            }
        }

        // Record verification log
        $verificationLog = VerificationLog::create([
            'batch_id' => $batch?->id,
            'serial_number' => substr($payload, 0, 100),
            'product_name' => $productName,
            'scanned_by_type' => 'pharmacy',
            'location_city' => $validated['location_city'] ?? $user->distributorProfile?->city ?? 'Dispensary Counter',
            'location_country' => 'United States',
            'ip_address' => $request->ip(),
            'result' => $result,
            'risk_score' => $riskScore,
            'alert_message' => $alertMessage,
            'resolved' => in_array($result, ['genuine', 'expired']),
            'resolved_by' => $user->id,
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Pharmacy Medicine QR Verification Performed',
            'category' => 'verification',
            'details' => [
                'result' => $result,
                'batch_number' => $batch?->batch_number,
                'product_name' => $productName,
                'risk_score' => $riskScore,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('verification_result', [
            'id' => $verificationLog->id,
            'result' => $result,
            'product_name' => $productName,
            'batch_number' => $batch?->batch_number ?? 'N/A',
            'expiry_date' => $batch?->expiry_date ? $batch->expiry_date->format('M d, Y') : 'N/A',
            'manufacturer_name' => $batch?->product?->manufacturer?->organization_name ?? $batch?->manufacturer?->organization_name ?? 'Licensed Producer',
            'dosage_form' => $batch?->product?->dosage_form ?? 'Tablet',
            'strength' => $batch?->product?->strength ?? 'Standard',
            'risk_score' => $riskScore,
            'alert_message' => $alertMessage,
            'payload' => $payload,
        ]);
    }
}
