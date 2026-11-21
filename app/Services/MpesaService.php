<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MpesaService
{
    public function configured(): bool
    {
        return config('mpesa.consumer_key') && config('mpesa.consumer_secret') && config('mpesa.passkey') && config('mpesa.shortcode');
    }

    protected function base(): string
    {
        return config('mpesa.env') === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    protected function token(): string
    {
        return Cache::remember('mpesa_access_token', 3000, function () {
            $response = Http::withBasicAuth(config('mpesa.consumer_key'), config('mpesa.consumer_secret'))
                ->acceptJson()
                ->get($this->base() . '/oauth/v1/generate', ['grant_type' => 'client_credentials']);

            if (! $response->successful() || ! $response->json('access_token')) {
                throw new RuntimeException('M-Pesa token request failed: ' . $response->body());
            }

            return $response->json('access_token');
        });
    }

    protected function timestamp(): string
    {
        return now('Africa/Nairobi')->format('YmdHis');
    }

    protected function password(string $timestamp): string
    {
        return base64_encode(config('mpesa.shortcode') . config('mpesa.passkey') . $timestamp);
    }

    protected function callbackUrl(): string
    {
        return config('mpesa.callback_url') ?: url('/mpesa/callback/' . config('mpesa.callback_secret'));
    }

    /** Sends the M-Pesa PIN prompt to the customer's phone. */
    public function stkPush(Order $order, string $phone): void
    {
        $timestamp = $this->timestamp();

        $response = Http::withToken($this->token())->acceptJson()
            ->post($this->base() . '/mpesa/stkpush/v1/processrequest', [
                'BusinessShortCode' => config('mpesa.shortcode'),
                'Password'          => $this->password($timestamp),
                'Timestamp'         => $timestamp,
                'TransactionType'   => config('mpesa.transaction_type'),
                'Amount'            => (int) ceil($order->total_amount),
                'PartyA'            => $phone,
                'PartyB'            => config('mpesa.party_b') ?: config('mpesa.shortcode'),
                'PhoneNumber'       => $phone,
                'CallBackURL'       => $this->callbackUrl(),
                'AccountReference'  => 'OVIA' . $order->id,
                'TransactionDesc'   => 'Ovia order ' . $order->id,
            ]);

        if (! $response->successful() || (string) $response->json('ResponseCode') !== '0') {
            Log::warning('M-Pesa STK push failed', ['order' => $order->id, 'body' => $response->body()]);
            throw new RuntimeException('STK push rejected');
        }

        $order->update([
            'checkout_request_id'  => $response->json('CheckoutRequestID'),
            'mpesa_phone'          => $phone,
            'payment_status'       => 'pending',
            'payment_note'         => null,
            'payment_requested_at' => now(),
        ]);
    }

    /** Asks Safaricom about a prompt (used when the callback has not arrived yet). */
    public function query(Order $order): void
    {
        if (! $order->checkout_request_id) {
            return;
        }

        $timestamp = $this->timestamp();

        $response = Http::withToken($this->token())->acceptJson()
            ->post($this->base() . '/mpesa/stkpushquery/v1/query', [
                'BusinessShortCode' => config('mpesa.shortcode'),
                'Password'          => $this->password($timestamp),
                'Timestamp'         => $timestamp,
                'CheckoutRequestID' => $order->checkout_request_id,
            ]);

        $code = $response->json('ResultCode');

        // while the customer is still entering the PIN, Safaricom answers with an error: keep waiting
        if ($code === null) {
            return;
        }

        if ((string) $code === '0') {
            $this->markPaid($order, null);
        } else {
            $this->markFailed($order, $response->json('ResultDesc') ?: 'Payment was not completed.');
        }
    }

    /** Safaricom calls this when the customer pays or cancels. */
    public function handleCallback(array $callback): void
    {
        $order = Order::where('checkout_request_id', $callback['CheckoutRequestID'] ?? '')->first();
        if (! $order) {
            return;
        }

        if ((string) ($callback['ResultCode'] ?? '') === '0') {
            $items = collect($callback['CallbackMetadata']['Item'] ?? [])->pluck('Value', 'Name');

            if ((int) ($items['Amount'] ?? 0) < (int) ceil($order->total_amount)) {
                Log::warning('M-Pesa amount mismatch', ['order' => $order->id, 'items' => $items]);
                $this->markFailed($order, 'The amount paid did not match the order total.');
                return;
            }

            $this->markPaid($order, $items['MpesaReceiptNumber'] ?? null);
        } else {
            $this->markFailed($order, $callback['ResultDesc'] ?? 'Payment was not completed.');
        }
    }

    public function markPaid(Order $order, ?string $receipt): void
    {
        $order->update([
            'payment_status' => 'paid',
            'mpesa_receipt'  => $receipt ?: $order->mpesa_receipt,
            'paid_at'        => $order->paid_at ?? now(),
            'payment_note'   => null,
        ]);
    }

    public function markFailed(Order $order, string $note): void
    {
        if ($order->payment_status === 'paid') {
            return; // never downgrade a paid order
        }

        $order->update(['payment_status' => 'failed', 'payment_note' => $note]);
    }
}