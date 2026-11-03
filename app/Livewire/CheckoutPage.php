<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use Livewire\Component;

class CheckoutPage extends Component
{
    public $customer_name;
    public $customer_phone;
    public $delivery_address;
    public $notes;

    protected $rules = [
        'customer_name' => 'required|string|max:255',
        'customer_phone' => 'required|string|regex:/^(?:254|\+254|0)?(7[0-9]{8}|1[0-9]{8})$/',
        'delivery_address' => 'required|string',
    ];

    public function placeOrder()
    {
        $this->validate();

        $cart = CartService::getCart();
        if (empty($cart)) {
            session()->flash('error', 'Your cart is empty.');
            return;
        }

        // 1. Create the Parent Order
        $order = Order::create([
            'customer_name' => $this->customer_name,
            'customer_phone' => $this->formatPhoneNumber($this->customer_phone),
            'delivery_address' => $this->delivery_address,
            'notes' => $this->notes,
            'total_amount' => CartService::getTotal(),
            'order_status' => 'new',
            'payment_status' => 'pending',
        ]);

        // 2. Attach the specific foods to the order
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_item_id' => $item['id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
            ]);
        }

        // 3. Clear the cart and redirect to the upcoming M-Pesa payment page
        CartService::clear();
        
        // For now, redirect to home. In the next step, we will route to M-Pesa push.
        return redirect('/')->with('success', 'Order placed successfully! Preparing for payment.');
    }

    private function formatPhoneNumber($phone)
    {
        // Normalizes Kenyan numbers to 254XXXXXXXXX for Safaricom Daraja API
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            return '254' . substr($phone, 1);
        }
        if (str_starts_with($phone, '7') || str_starts_with($phone, '1')) {
            return '254' . $phone;
        }
        return $phone;
    }

    public function render()
    {
        return view('livewire.checkout-page', [
            'cart' => CartService::getCart(),
            'total' => CartService::getTotal(),
        ]);
    }
}