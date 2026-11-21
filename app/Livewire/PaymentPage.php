<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\Order;
use App\Services\MpesaService;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Pay with M-Pesa - Ovia')]
class PaymentPage extends Component
{
    #[Locked]
    public int $orderId = 0;

    public string $phone = '';
    public string $notice = '';

    public function mount(Order $order)
    {
        abort_unless($order->customer_id === auth('customer')->id(), 404);

        $this->orderId = $order->id;

        if ($order->payment_status === 'paid') {
            return redirect('/account/orders');
        }

        $p = $order->mpesa_phone ?: $order->customer_phone;
        $this->phone = str_starts_with($p, '254') ? '0' . substr($p, 3) : $p;

        // first visit: send the prompt straight away
        if (! $order->checkout_request_id) {
            $this->sendPrompt();
        }
    }

    protected function order(): Order
    {
        return Order::where('id', $this->orderId)
            ->where('customer_id', auth('customer')->id())
            ->firstOrFail();
    }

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

    /** Polled every few seconds while we wait for the customer to enter the PIN. */
    public function check()
    {
        $order = $this->order();

        if ($order->payment_status === 'paid') {
            session()->flash('success', "Payment received. Order #{$order->id} is being prepared.");
            return redirect('/account/orders');
        }

        if ($order->payment_status === 'pending'
            && $order->checkout_request_id
            && $order->payment_requested_at
            && $order->payment_requested_at->lt(now()->subSeconds(8))
            && app(MpesaService::class)->configured()) {
            try {
                app(MpesaService::class)->query($order);
            } catch (\Throwable $e) {
                report($e);
            }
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
        return view('livewire.payment-page', ['order' => $this->order()]);
    }
}