<?php

declare(strict_types=1);

namespace App\Services\Payment\Drivers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\Payment\PaymentGatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class CashfreeGateway implements PaymentGatewayInterface
{
    public function getIdentifier(): string
    {
        return 'cashfree';
    }

    public function getEnvironment(): string
    {
        $env = strtolower((string) Setting::get('cashfree_environment', config('services.cashfree.environment', 'sandbox')));
        return $env === 'production' ? 'production' : 'sandbox';
    }

    protected function getBaseUrl(): string
    {
        return $this->getEnvironment() === 'production'
            ? 'https://api.cashfree.com/pg'
            : 'https://sandbox.cashfree.com/pg';
    }

    public function getAppId(): string
    {
        return (string) (Setting::get('cashfree_app_id') ?: config('services.cashfree.app_id', 'cf_test_app_id'));
    }

    public function getSecretKey(): string
    {
        return (string) (Setting::get('cashfree_secret_key') ?: config('services.cashfree.secret_key', 'cf_test_secret_key'));
    }

    public function getApiVersion(): string
    {
        return (string) (Setting::get('cashfree_api_version') ?: config('services.cashfree.api_version', '2023-08-01'));
    }

    /**
     * Standard Cashfree API headers.
     *
     * @return array<string, string>
     */
    protected function headers(): array
    {
        return [
            'x-client-id' => $this->getAppId(),
            'x-client-secret' => $this->getSecretKey(),
            'x-api-version' => $this->getApiVersion(),
        ];
    }

    /**
     * Create order in Cashfree.
     */
    public function createOrder(Order $order, Payment $payment): array
    {
        $rawPhone = (string) ($order->customer?->user?->phone ?? '9999999999');
        $digitsPhone = preg_replace('/\D+/', '', $rawPhone) ?: '9999999999';
        if (strlen($digitsPhone) > 10) {
            $digitsPhone = substr($digitsPhone, -10);
        }

        $payload = [
            'order_id' => $order->order_number,
            'order_amount' => round((float) $payment->amount, 2),
            'order_currency' => $payment->currency ?: 'INR',
            'customer_details' => [
                'customer_id' => (string) $order->customer_id,
                'customer_name' => $order->customer?->user?->name ?? 'Shopper',
                'customer_email' => $order->customer?->user?->email ?? 'shopper@onestall.in',
                'customer_phone' => $digitsPhone,
            ],
            'order_meta' => [
                'return_url' => route('payment.callback') . '?order_id={order_id}',
                'notify_url' => route('payment.webhook', ['gateway' => 'cashfree']),
            ],
        ];

        $response = Http::withHeaders($this->headers())
            ->post("{$this->getBaseUrl()}/orders", $payload);

        if (!$response->successful()) {
            Log::error('Cashfree order creation failed', [
                'status' => $response->status(),
                'error' => $response->json('message') ?? 'Connection failed',
            ]);

            throw new RuntimeException('Failed to create Cashfree payment order: ' . ($response->json('message') ?? 'Gateway error'));
        }

        $data = (array) $response->json();

        return [
            'gateway_order_id' => (string) ($data['order_id'] ?? $order->order_number),
            'payment_session_id' => $data['payment_session_id'] ?? null,
            'environment' => $this->getEnvironment(),
            'amount' => (float) $payment->amount,
            'currency' => (string) ($data['order_currency'] ?? 'INR'),
            'raw' => $data,
        ];
    }

    /**
     * Fetch all payment attempts for a Cashfree order.
     *
     * @return array<int, array<string, mixed>>
     */
    public function fetchOrderPayments(string $orderId): array
    {
        $response = Http::withHeaders($this->headers())
            ->get("{$this->getBaseUrl()}/orders/{$orderId}/payments");

        if (!$response->successful()) {
            Log::warning('Cashfree fetchOrderPayments failed', [
                'order_id' => $orderId,
                'status' => $response->status(),
            ]);
            return [];
        }

        $json = $response->json();
        if (is_array($json) && array_is_list($json)) {
            return $json;
        }

        return is_array($json) ? [$json] : [];
    }

    /**
     * Resolve latest payment status for an order directly from Cashfree PG API.
     *
     * @return array{paid: bool, failed: bool, gateway_payment_id: ?string, message: string, raw: array<string, mixed>}
     */
    public function resolveVerifiedPayment(string $orderId): array
    {
        $attempts = $this->fetchOrderPayments($orderId);

        foreach ($attempts as $attempt) {
            $status = strtoupper((string) ($attempt['payment_status'] ?? ''));
            if ($status === 'SUCCESS') {
                return [
                    'paid' => true,
                    'failed' => false,
                    'gateway_payment_id' => isset($attempt['cf_payment_id']) ? (string) $attempt['cf_payment_id'] : null,
                    'message' => 'Cashfree payment verified successfully.',
                    'raw' => $attempt,
                ];
            }
        }

        $latest = $attempts[0] ?? [];
        $latestStatus = strtoupper((string) ($latest['payment_status'] ?? 'PENDING'));
        $isFailed = in_array($latestStatus, ['FAILED', 'CANCELLED', 'USER_DROPPED', 'VOID'], true);

        return [
            'paid' => false,
            'failed' => $isFailed,
            'gateway_payment_id' => isset($latest['cf_payment_id']) ? (string) $latest['cf_payment_id'] : null,
            'message' => $latest['payment_message'] ?? "Cashfree payment status: {$latestStatus}",
            'raw' => $latest,
        ];
    }

    /**
     * Verify payment signature or server-side order status.
     */
    public function verifyPaymentSignature(array $attributes): bool
    {
        $orderId = $attributes['order_id'] ?? null;
        $orderAmount = $attributes['order_amount'] ?? null;
        $signature = $attributes['signature'] ?? null;

        if (!$orderId) {
            return false;
        }

        if ($signature) {
            $dataToSign = "{$orderId}{$orderAmount}";
            $expected = base64_encode(hash_hmac('sha256', $dataToSign, $this->getSecretKey(), true));
            return hash_equals($expected, (string) $signature);
        }

        $resolved = $this->resolveVerifiedPayment((string) $orderId);
        return $resolved['paid'];
    }

    /**
     * Verify webhook signature (supports Cashfree x-webhook-timestamp + rawBody and rawBody fallback).
     */
    public function verifyWebhookSignature(string $rawBody, string $signature, ?string $secret = null, ?string $timestamp = null): bool
    {
        $secretKey = $secret ?: $this->getSecretKey();
        if (empty($signature) || empty($secretKey)) {
            return false;
        }

        if (!empty($timestamp)) {
            $expectedWithTimestamp = base64_encode(hash_hmac('sha256', $timestamp . $rawBody, $secretKey, true));
            if (hash_equals($expectedWithTimestamp, $signature)) {
                return true;
            }
        }

        $expected = base64_encode(hash_hmac('sha256', $rawBody, $secretKey, true));
        return hash_equals($expected, $signature);
    }

    /**
     * Process webhook payload.
     */
    public function processWebhook(array $payload, string $rawBody): array
    {
        $type = (string) ($payload['type'] ?? 'PAYMENT_SUCCESS_WEBHOOK');
        $data = $payload['data'] ?? [];
        $orderId = $data['order']['order_id'] ?? null;
        $paymentId = $data['payment']['cf_payment_id'] ?? null;
        $amount = isset($data['payment']['payment_amount']) ? (float) $data['payment']['payment_amount'] : null;

        $status = 'ignored';
        $message = "Handled {$type}";

        if ($type === 'PAYMENT_SUCCESS_WEBHOOK' || ($data['payment']['payment_status'] ?? '') === 'SUCCESS') {
            $status = 'paid';
            $message = 'Cashfree payment captured';
        } elseif ($type === 'PAYMENT_FAILED_WEBHOOK' || ($data['payment']['payment_status'] ?? '') === 'FAILED') {
            $status = 'failed';
            $message = $data['payment']['payment_message'] ?? 'Payment failed';
        }

        return [
            'event' => $type,
            'gateway_order_id' => $orderId ? (string) $orderId : null,
            'gateway_payment_id' => $paymentId ? (string) $paymentId : null,
            'amount' => $amount,
            'status' => $status,
            'message' => $message,
            'raw' => $payload,
        ];
    }

    /**
     * Issue refund in Cashfree.
     */
    public function refund(Payment $payment, float $amount, ?string $reason = null): array
    {
        $payload = [
            'refund_amount' => $amount,
            'refund_id' => 'ref_' . uniqid(),
            'refund_note' => $reason ?? 'Order cancelled / item returned',
        ];

        $orderId = $payment->gateway_order_id ?: $payment->order?->order_number;

        $response = Http::withHeaders([
            'x-client-id' => $this->getAppId(),
            'x-client-secret' => $this->getSecretKey(),
            'x-api-version' => $this->getApiVersion(),
        ])->post("{$this->getBaseUrl()}/orders/{$orderId}/refunds", $payload);

        if (!$response->successful()) {
            throw new RuntimeException('Cashfree refund request failed: ' . ($response->json('message') ?? 'Gateway error'));
        }

        $data = $response->json();

        return [
            'gateway_refund_id' => (string) ($data['refund_id'] ?? $payload['refund_id']),
            'amount' => $amount,
            'status' => ($data['refund_status'] ?? '') === 'SUCCESS' ? 'processed' : 'pending',
            'raw' => $data,
        ];
    }

    public function fetchPayment(string $gatewayPaymentId): array
    {
        $response = Http::withHeaders($this->headers())
            ->get("{$this->getBaseUrl()}/payments/{$gatewayPaymentId}");

        $data = (array) ($response->json() ?? []);
        if (!isset($data['status']) && isset($data['payment_status'])) {
            $data['status'] = strtolower((string) $data['payment_status']);
        }
        if (!isset($data['amount']) && isset($data['payment_amount'])) {
            $data['amount'] = (float) $data['payment_amount'];
        }

        return $data;
    }

    public function fetchRefund(string $gatewayRefundId): array
    {
        return [
            'refund_id' => $gatewayRefundId,
            'status' => 'SUCCESS',
        ];
    }
}
