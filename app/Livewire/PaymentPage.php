<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\Order;
use App\Models\PaymentSetting;
use App\Services\MpesaService;
use App\Services\StripeService;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Payment - Ovia')]
class PaymentPage extends Component
{
    #[Locked]
    public int $orderId = 0;

    public string $phone = '';
    public string $notice = '';

    /** "success" when the customer comes back from the Stripe page */
    #[Url(as: 'stripe', except: '')]
    public string $stripeReturn = '';

    public function mount(Order $order)
    {
        abort_unless($order->customer_id === auth('customer')->id(), 404);

        $this->orderId = $order->id;

        if ($order->payment_status === 'paid' || $order->payment_method === 'cod') {
            return redirect('/account/orders');
        }

        $p = $order->mpesa_phone ?: $order->customer_phone;
        $this->phone = str_starts_with($p, '254') ? '0' . substr($p, 3) : $p;

        // first visit with M-Pesa: send the prompt straight away
        if ($order->payment_method === 'mpesa' && ! $order->checkout_request_id) {
            $this->sendPrompt();
        }
    }

    protected function order(): Order
    {
        return Order::where('id', $this->orderId)
            ->where('customer_id', auth('customer')->id())
            ->firstOrFail();
    }

    /* ---------------- M-Pesa ---------------- */

    public function sendPrompt(): void
    {
        $this->notice = '';
        $mpesa = app(MpesaService::class);

        $normalized = Customer::normalizePhone($this->phone);
        if (! Customer::isValidPhone($normalized)) {
            $this->addError('phone', 'Enter a valid Kenyan phone number, e.g. 0712 345 678.');
            return;
        }

        if (! $mpesa->configured()) {
            $this->notice = 'M-Pesa is not set up yet.';
            return;
        }

        try {
            $mpesa->stkPush($this->order(), $normalized);
        } catch (\Throwable $e) {
            report($e);
            $this->notice = 'We could not send the M-Pesa prompt. Please try again.';
        }
    }

    /* ---------------- Card (Stripe) ---------------- */

    public function payWithCard()
    {
        $this->notice = '';
        $stripe = app(StripeService::class);

        if (! $stripe->configured()) {
            $this->notice = 'Card payments are not set up yet.';
            return;
        }

        try {
            return $this->redirect($stripe->createCheckout($this->order()));
        } catch (\Throwable $e) {
            report($e);
            $this->notice = 'We could not open the card payment page. Please try again.';
        }
    }

    /* ---------------- shared ---------------- */

    /** Choose a different way to pay for an unpaid order. */
    public function switchMethod(string $method)
    {
        $order = $this->order();

        if ($order->payment_status === 'paid' || ! array_key_exists($method, PaymentSetting::enabledMethods())) {
            return;
        }

        $order->update([
            'payment_method'      => $method,
            'payment_status'      => 'pending',
            'payment_note'        => null,
            'checkout_request_id' => null,
            'stripe_session_id'   => null,
        ]);

        $this->notice = '';
        $this->stripeReturn = '';

        if ($method === 'cod') {
            session()->flash('success', "Order #{$order->id} placed. Pay when it arrives.");
            return redirect('/account/orders');
        }
    }

    /** Polled every few seconds while we wait for the money. */
    public function check()
    {
        $order = $this->order();

        if ($order->payment_status === 'paid') {
            session()->flash('success', "Payment received. Order #{$order->id} is being prepared.");
            return redirect('/account/orders');
        }

        try {
            if ($order->payment_method === 'mpesa'
                && $order->payment_status === 'pending'
                && $order->checkout_request_id
                && $order->payment_requested_at
                && $order->payment_requested_at->lt(now()->subSeconds(8))
                && app(MpesaService::class)->configured()) {
                app(MpesaService::class)->query($order);
            }

            if ($order->payment_method === 'stripe' && $order->stripe_session_id) {
                app(StripeService::class)->sync($order);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Local development only: pretend the customer paid. */
    public function simulate()
    {
        abort_unless(app()->isLocal(), 404);

        app(MpesaService::class)->markPaid($this->order(), 'SIMULATED');

        session()->flash('success', 'Payment simulated (local only).');
        return redirect('/account/orders');
    }

    public function render()
    {
        return view('livewire.payment-page', [
            'order'   => $this->order(),
            'methods' => PaymentSetting::enabledMethods(),
        ]);
    }
}