<?php

namespace App\Livewire\Concerns;

use App\Services\CartService;

trait AddsToCart
{
    /** An account is required to order: remember the dish, send guests to login, add it after. */
    public function addToCart($itemId)
    {
        if (! auth('customer')->check()) {
            session(['pending_item' => $itemId]);

            return redirect()->guest(route('login'))
                ->with('status', 'Please login or create an account to place your order.');
        }

        CartService::add($itemId, 1);

        $this->dispatch('cart-updated');

        return redirect('/checkout');
    }
}