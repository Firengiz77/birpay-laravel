<?php

namespace Firengiz77\Birpay;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class Birpay
{
    public static function getPaymentAuthToken(): string
    {
        $response = Http::timeout(10)
            ->connectTimeout(5)
            ->asForm()
            ->post(config('birpay.token_url'), [
                'grant_type'    => 'client_credentials',
                'scope'         => config('birpay.scope'),
                'client_id'     => config('birpay.client_id'),
                'client_secret' => config('birpay.client_secret'),
            ]);

        if ($response->failed()) {
            throw new \Exception('Failed to get payment auth token: ' . $response->body());
        }

        return $response->json('access_token');
    }

    public static function createPayment($order, float $amount, ?int $installmentMonth = null): array
    {
        $metadata = ['orderNo' => $order->id];

        if (!empty($installmentMonth)) {
            $metadata['instalmentTerms'] = $installmentMonth;
        }

        $response = Http::timeout(30)
            ->connectTimeout(5)
            ->withHeaders([
                'X-Idempotency-Key' => (string) Str::uuid(),
                'Authorization'     => 'Bearer ' . self::getPaymentAuthToken(),
            ])
            ->post(config('birpay.base_url'), [
                'amount' => [
                    'value'    => $amount,
                    'currency' => 'AZN',
                ],
                'capture'      => true,
                'description'  => 'Order #' . $order->id,
                'confirmation' => [
                    'type'      => config('birpay.type'),
                    'returnUrl' => config('birpay.return_url'),
                ],
                'posDetail' => [
                    'merchantId' => config('birpay.merchant_id'),
                    'terminalId' => config('birpay.terminal_id'),
                ],
                'metadata' => $metadata,
            ]);

        if ($response->failed()) {
            throw new \Exception('Payment API error: ' . $response->body());
        }

        return $response->json();
    }

    public static function getPayment(string $sessionId): array
    {
        $response = Http::timeout(15)
            ->connectTimeout(5)
            ->withHeaders([
                'X-Idempotency-Key' => (string) Str::uuid(),
                'Authorization'     => 'Bearer ' . self::getPaymentAuthToken(),
            ])
            ->get(config('birpay.base_url') . '/' . $sessionId);

        if ($response->failed()) {
            throw new \Exception('Payment API error: ' . $response->body());
        }

        return $response->json();
    }

    public static function refundPayment(string $sessionId, float $amount): array
    {
        $response = Http::timeout(30)
            ->connectTimeout(5)
            ->withHeaders([
                'X-Idempotency-Key' => (string) Str::uuid(),
                'Authorization'     => 'Bearer ' . self::getPaymentAuthToken(),
            ])
            ->asJson()
            ->post(config('birpay.base_url') . '/' . $sessionId . '/refund', [
                'amount'      => $amount,
                'description' => 'Refund for session ' . $sessionId,
            ]);

        if ($response->failed()) {
            throw new \Exception('Refund API error: ' . $response->body());
        }

        return $response->json();
    }
}
