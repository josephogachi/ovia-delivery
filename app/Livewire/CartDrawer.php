<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Attributes\On;
use Livewire\Component;

class CartDrawer extends Component
{
    /** Re-render whenever any page changes the cart. */
    #[On('cart-updated')]
    public function refresh(): void
    {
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

    public function render()
    {
        return view('livewire.cart-drawer', [
            'cart'  => CartService::getCart(),
            'count' => CartService::count(),
            'total' => CartService::getTotal(),
        ]);
    }
}