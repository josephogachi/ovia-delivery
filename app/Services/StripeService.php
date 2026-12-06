<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/** Card payments through Stripe Checkout (Stripe hosts the card form, so card numbers never touch our server). */
class StripeService
{
    private const API = 'https://api.stripe.com/v1';

    // currencies Stripe counts in whole units (no cents)
    private const ZERO_DECIMAL = ['bif', 'clp', 'djf', 'gnf', 'jpy', 'kmf', 'krw', 'mga', 'pyg', 'rwf', 'ugx', 'vnd', 'vuv', 'xaf', 'xof', 'xpf'];

    protected function settings(): PaymentSetting
    {
        return PaymentSetting::current();
    }

    public function configured(): bool
    {
        return $this->settings()->stripeReady();
    }

    protected function http()
    {
        return Http::withToken((string) $this->settings()->stripe_secret_key)->acceptJson()->timeout(30);
    }

    /** Used by the admin "Test connection" button: throws if Stripe rejects the key. */
    public function testConnection(): void
    {
        $response = $this->http()->get(self::API . '/balance');

        if (! $response->successful()) {
            throw new RuntimeException($response->json('error.message') ?: 'Stripe rejected the key');
        }
    }

    protected function minorUnits(float $amount, string $currency): int
    {
        return in_array($currency, self::ZERO_DECIMAL, true) ? (int) round($amount) : (int) round($amount * 100);
    }

    /** Creates a Checkout page for the order and returns its address. */
    public function createCheckout(Order $order): string
    {
        $currency = strtolower($this->settings()->stripe_currency ?: 'kes');

        $payload = [
            'mode'                                                        => 'payment',
            'success_url'                                                 => route('checkout.pay', ['order' => $order->id, 'stripe' => 'success']),
            'cancel_url'                                                  => route('checkout.pay', ['order' => $order->id]),
            'client_reference_id'                                         => (string) $order->id,
            'metadata[order_id]'                                          => (string) $order->id,
            'payment_intent_data[metadata][order_id]'                     => (string) $order->id,
            'line_items[0][quantity]'                                     => 1,
            'line_items[0][price_data][currency]'                         => $currency,
            'line_items[0][price_data][unit_amount]'                      => $this->minorUnits((float) $order->total_amount, $currency),
            'line_items[0][price_data][product_data][name]'               => 'Ovia order #' . $order->id,
        ];

        if ($email = $order->customer?->email) {
            $payload['customer_email'] = $email;
        }

        $response = $this->http()->asForm()->post(self::API . '/checkout/sessions', $payload);

        if (! $response->successful() || ! $response->json('url')) {
            Log::warning('Stripe checkout failed', ['order' => $order->id, 'body' => $response->body()]);
            throw new RuntimeException('Stripe checkout could not be created');
        }

        $order->update([
            'payment_method'       => 'stripe',
            'stripe_session_id'    => $response->json('id'),
            'payment_status'       => 'pending',
            'payment_note'         => null,
            'payment_requested_at' => now(),
        ]);

        return $response->json('url');
    }

    /** Asks Stripe whether the customer paid (works even if the webhook has not arrived). */
    public function sync(Order $order): void
    {
        if (! $order->stripe_session_id || $order->payment_status === 'paid') {
            return;
        }

        $response = $this->http()->get(self::API . '/checkout/sessions/' . $order->stripe_session_id);

        if (! $response->successful()) {
            return;
        }

        if ($response->json('payment_status') === 'paid') {
            $this->markPaid($order, $response->json('payment_intent'));
        } elseif ($response->json('status') === 'expired') {
            $this->markFailed($order, 'The card payment page expired. Please try again.');
        }
    }

    /** Checks that a webhook really came from Stripe. */
    public function verifySignature(string $payload, ?string $header): bool
    {
        $secret = $this->settings()->stripe_webhook_secret;

        if (! $secret || ! $header) {
            return false;
        }

        $timestamp = null;
        $signatures = [];
        foreach (explode(',', $header) as $part) {
            [$k, $v] = array_pad(explode('=', trim($part), 2), 2, null);
            if ($k === 't') {
                $timestamp = $v;
            } elseif ($k === 'v1') {
                $signatures[] = $v;
            }
        }

        if (! $timestamp || abs(time() - (int) $timestamp) > 300) {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp . '.' . $payload, $secret);

        foreach ($signatures as $signature) {
            if (hash_equals($expected, (string) $signature)) {
                return true;
            }
        }

        return false;
    }

    public function handleEvent(array $event): void
    {
        $type    = $event['type'] ?? '';
        $session = $event['data']['object'] ?? [];

        if (! in_array($type, ['checkout.session.completed', 'checkout.session.async_payment_succeeded', 'checkout.session.async_payment_failed', 'checkout.session.expired'], true)) {
            return;
        }

        $orderId = $session['metadata']['order_id'] ?? $session['client_reference_id'] ?? null;
        $order   = $orderId ? Order::find($orderId) : null;

        if (! $order) {
            return;
        }

        if (($session['payment_status'] ?? '') === 'paid') {
            $this->markPaid($order, $session['payment_intent'] ?? null);
        } elseif ($type === 'checkout.session.expired') {
            $this->markFailed($order, 'The card payment page expired. Please try again.');
        } elseif ($type === 'checkout.session.async_payment_failed') {
            $this->markFailed($order, 'The card payment failed.');
        }
    }

    public function markPaid(Order $order, ?string $paymentIntent): void
    {
        $order->update([
            'payment_status'        => 'paid',
            'stripe_payment_intent' => $paymentIntent ?: $order->stripe_payment_intent,
            'paid_at'               => $order->paid_at ?? now(),
            'payment_note'          => null,
        ]);
    }

    public function markFailed(Order $order, string $note): void
    {
        if ($order->payment_status === 'paid') {
            return;
        }

        $order->update(['payment_status' => 'failed', 'payment_note' => $note]);
    }
}