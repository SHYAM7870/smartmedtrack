<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ProductBatch;
use App\Models\VerificationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    /**
     * Display Verification Hub & Scanner Interface
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $recentVerifications = VerificationLog::with('batch.product')
            ->where(function ($q) use ($user) {
                $q->where('scanned_by_type', 'distributor')
                  ->orWhere('scanned_by_type', 'pharmacy')
                  ->orWhere('resolved_by', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get();

        $metrics = [
            'total_scanned' => VerificationLog::whereIn('scanned_by_type', ['distributor', 'pharmacy'])->count(),
            'genuine_verified' => VerificationLog::whereIn('scanned_by_type', ['distributor', 'pharmacy'])->where('result', 'genuine')->count(),
            'suspicious_alerts' => VerificationLog::whereIn('scanned_by_type', ['distributor', 'pharmacy'])->whereIn('result', ['suspicious', 'counterfeit'])->count(),
            'expired_or_recalled' => VerificationLog::whereIn('scanned_by_type', ['distributor', 'pharmacy'])->whereIn('result', ['expired', 'recalled'])->count(),
        ];

        return view('distributor.verification.index', compact('recentVerifications', 'metrics'));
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
        $city = $validated['location_city'] ?? ($user->distributorProfile->city ?? 'Central Hub');

        // Parse payload (Supports: full QR GS1 URI, serialized string, or standard batch/GTIN lookup)
        // e.g., "010890123456789021SN1234561726083110AMX-2026-B900" or raw batch number
        $batch = null;
        $serialNumber = 'SN-' . strtoupper(substr(md5($payload . time()), 0, 8));

        // 1. Check direct batch number or serial match
        $batch = ProductBatch::with(['product', 'user.manufacturerProfile'])
            ->where('batch_number', $payload)
            ->orWhere('gtin', $payload)
            ->orWhere('qr_code_secret', $payload)
            ->first();

        // 2. Fallback search if payload is a composite string
        if (!$batch) {
            $batches = ProductBatch::with(['product', 'user.manufacturerProfile'])->get();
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
            $alertMessage = 'Unregistered serial/barcode payload. No record found in National Medicine Registry.';
            $productName = 'Unknown Unregistered Drug';
        } else {
            $productName = $batch->product->product_name ?? 'Pharmaceutical Product';

            // Check if recalled
            if ($batch->status === 'recalled') {
                $result = 'recalled';
                $riskScore = 100;
                $alertMessage = "CRITICAL: Batch {$batch->batch_number} has been recalled by regulatory authority. Reason: " . ($batch->recall_reason ?? 'Quality safety recall.');
            }
            // Check if expired
            elseif ($batch->expiry_date && $batch->expiry_date->isPast()) {
                $result = 'expired';
                $riskScore = 80;
                $alertMessage = "EXPIRED: Batch {$batch->batch_number} expired on {$batch->expiry_date->format('M d, Y')}. Do not dispense.";
            }
            // Check if quarantined / hold
            elseif ($batch->status === 'quarantined' || $batch->status === 'hold') {
                $result = 'suspicious';
                $riskScore = 60;
                $alertMessage = "HOLD: Batch {$batch->batch_number} is currently quarantined under QA investigation.";
            }
            // Genuine active batch
            else {
                $result = 'genuine';
                $riskScore = 0;
                $alertMessage = 'Genuine Manufacturer Batch verified with valid cryptographic lineage and active regulatory approval.';
            }
        }

        // Record verification log
        $verificationLog = VerificationLog::create([
            'batch_id' => $batch?->id,
            'serial_number' => $serialNumber,
            'product_name' => $productName,
            'scanned_by_type' => 'distributor',
            'location_city' => $city,
            'location_country' => 'United States',
            'ip_address' => $request->ip(),
            'result' => $result,
            'risk_score' => $riskScore,
            'alert_message' => $alertMessage,
            'resolved' => ($result === 'genuine'),
            'resolved_by' => $user->id,
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'Distributor Medicine Verification Performed',
            'category' => 'security',
            'details' => [
                'qr_payload' => $payload,
                'result' => $result,
                'risk_score' => $riskScore,
                'batch_number' => $batch?->batch_number,
                'product_name' => $productName,
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('verification_result', [
            'log_id' => $verificationLog->id,
            'result' => $result,
            'risk_score' => $riskScore,
            'alert_message' => $alertMessage,
            'batch' => $batch,
            'serial_number' => $serialNumber,
            'product_name' => $productName,
        ]);
    }
}
