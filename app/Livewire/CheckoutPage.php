<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentSetting;
use App\Models\StoreSetting;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Checkout - Ovia')]
class CheckoutPage extends Component
{
    public string $customer_name = '';
    public string $customer_phone = '';
    public string $delivery_address = '';
    public string $notes = '';
    public string $payment_method = '';

    public string $cartError = '';

    public function mount(): void
    {
        $customer = auth('customer')->user();

        $this->customer_name  = $customer->name;
        $this->customer_phone = str_starts_with($customer->phone, '254') ? '0' . substr($customer->phone, 3) : $customer->phone;

        // reuse the last delivery address
        $this->delivery_address = (string) $customer->orders()->latest()->value('delivery_address');
        $this->payment_method   = (string) array_key_first(PaymentSetting::enabledMethods());
    }

    protected function rules(): array
    {
        return [
            'customer_name'    => 'required|string|max:100',
            'customer_phone'   => ['required', function ($attribute, $value, $fail) {
                if (! Customer::isValidPhone(Customer::normalizePhone($value))) {
                    $fail('Enter a valid Kenyan phone number, e.g. 0712 345 678.');
                }
            }],
            'delivery_address' => 'required|string|max:500',
            'notes'            => 'nullable|string|max:500',
            'payment_method'   => ['required', Rule::in(array_keys(PaymentSetting::enabledMethods()))],
        ];
    }

    protected function messages(): array
    {
        return [
            'customer_name.required'    => 'Enter your name.',
            'customer_phone.required'   => 'Enter your phone number.',
            'delivery_address.required' => 'Tell us where to deliver.',
            'payment_method.required'   => 'Choose how you want to pay.',
            'payment_method.in'         => 'That payment method is not available.',
        ];
    }

    public function increment(int $id): void
    {
        $line = CartService::getCart()[$id] ?? null;
        if ($line) {
            CartService::setQuantity($id, $line['quantity'] + 1);
            $this->dispatch('cart-updated');
        }
    }

    public function decrement(int $id): void
    {
        $line = CartService::getCart()[$id] ?? null;
        if ($line) {
            CartService::setQuantity($id, $line['quantity'] - 1);
            $this->dispatch('cart-updated');
        }
    }

    public function remove(int $id): void
    {
        CartService::remove($id);
        $this->dispatch('cart-updated');
    }

    public function placeOrder()
    {
        $this->cartError = '';

        // the kitchen must be open (checked again here, on the server)
        $store = StoreSetting::status();
        if (! $store['open']) {
            $this->cartError = $store['message'];
            return;
        }

        $this->validate();

        $cart = CartService::getCart();
        if (empty($cart)) {
            $this->cartError = 'Your cart is empty.';
            return;
        }

        // Re-check every dish against the database: still available, current price.
        $menuItems = MenuItem::whereIn('id', array_keys($cart))->where('is_available', true)->get()->keyBy('id');

        $gone = [];
        foreach ($cart as $id => $line) {
            if (! $menuItems->has($id)) {
                $gone[] = $line['name'];
                CartService::remove($id);
            }
        }
        if ($gone) {
            $this->cartError = implode(', ', $gone) . ' is no longer available and was removed from your cart.';
            return;
        }

        $customer = auth('customer')->user();
        $settings = StoreSetting::current();

        $order = DB::transaction(function () use ($cart, $menuItems, $customer, $settings) {
            $subtotal = 0;
            $lines = [];

            foreach ($cart as $id => $line) {
                $price = (float) $menuItems[$id]->active_price;
                $subtotal += $price * $line['quantity'];
                $lines[] = ['menu_item_id' => $id, 'quantity' => $line['quantity'], 'unit_price' => $price];
            }

            $fee = $settings->deliveryFeeFor($subtotal);

            $order = Order::create([
                'customer_id'      => $customer->id,
                'customer_name'    => trim($this->customer_name),
                'customer_phone'   => Customer::normalizePhone($this->customer_phone),
                'delivery_address' => trim($this->delivery_address),
                'notes'            => $this->notes !== '' ? trim($this->notes) : null,
                'subtotal'         => $subtotal,
                'delivery_fee'     => $fee,
                'total_amount'     => $subtotal + $fee,
                'payment_method'   => $this->payment_method,
                'order_status'     => 'new',
                'payment_status'   => 'pending',
            ]);

            foreach ($lines as $line) {
                OrderItem::create($line + ['order_id' => $order->id]);
            }

            return $order;
        });

        CartService::clear();
        $this->dispatch('cart-updated');

        // pay on delivery: nothing to pay now
        if ($order->payment_method === 'cod') {
            session()->flash('success', "Order #{$order->id} placed. Pay when it arrives.");
            return redirect('/account/orders');
        }

        return redirect()->route('checkout.pay', $order);
    }

    public function render()
    {
        $subtotal = CartService::getTotal();
        $fee      = $subtotal > 0 ? StoreSetting::current()->deliveryFeeFor($subtotal) : 0;

        return view('livewire.checkout-page', [
            'cart'       => CartService::getCart(),
            'subtotal'   => $subtotal,
            'fee'        => $fee,
            'grandTotal' => $subtotal + $fee,
            'store'      => StoreSetting::status(),
            'methods'    => PaymentSetting::enabledMethods(),
        ]);
    }
}