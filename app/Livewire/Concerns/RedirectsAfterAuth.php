<?php

namespace App\Livewire\Concerns;

use App\Services\CartService;

trait RedirectsAfterAuth
{
    /** After login/register: finish the order the guest started, or go back where they were. */
    protected function afterAuth()
    {
        if ($itemId = session()->pull('pending_item')) {
            CartService::add($itemId, 1);
            $this->dispatch('cart-updated');

            return redirect('/checkout');
        }

        return redirect()->intended('/');
    }
}