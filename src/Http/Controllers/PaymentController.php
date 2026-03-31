<?php

namespace Firengiz77\Birpay\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Firengiz77\Birpay\Birpay;

class PaymentController extends Controller
{
    /**
     * Birpay webhook callback — ödəniş nəticəsini qəbul edir.
     */
    public function callback(Request $request): JsonResponse
    {
        $payload = $request->input('payload', []);
        $sessionId = $payload['id'] ?? null;
        $status = $payload['status'] ?? null;

        Log::channel(config('birpay.log_channel', 'stack'))->info('Payment callback received', [
            'session_id' => $sessionId,
            'status'     => $status,
        ]);

        if ($status !== 'succeeded' || !$sessionId) {
            return response()->json(['message' => 'Ignored'], 200);
        }

        return response()->json(['message' => 'OK'], 200);
    }

    /**
     * Birpay-dən ödəniş detallarını əldə edir.
     */
    public function show(string $sessionId): JsonResponse
    {
        $data = Birpay::getPayment($sessionId);

        return response()->json($data);
    }

    /**
     * Ödənişi geri qaytarır (refund).
     */
    public function refund(Request $request, string $sessionId): JsonResponse
    {
        $amount = $request->input('amount');
        $result = Birpay::refundPayment($sessionId, (float) $amount);

        return response()->json($result);
    }
}
