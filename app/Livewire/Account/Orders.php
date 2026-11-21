<?php

namespace App\Livewire\Account;

use App\Models\MenuItem;
use App\Services\CartService;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('My orders - Ovia')]
class Orders extends Component
{
    use WithPagination;

    /** Put the items of a past order back in the cart. */
    public function reorder(int $orderId)
    {
        $order = auth('customer')->user()->orders()->with('items')->findOrFail($orderId);

        foreach ($order->items as $item) {
            $available = $item->menu_item_id
                && MenuItem::where('id', $item->menu_item_id)->where('is_available', true)->exists();

            if ($available) {
                CartService::add($item->menu_item_id, max(1, (int) ($item->quantity ?? 1)));
            }
        }

        $this->dispatch('cart-updated');

        return redirect('/checkout');
    }

    public function render()
    {
        return view('livewire.account.orders', [
            'orders' => auth('customer')->user()->orders()->with('items.menuItem')->latest()->paginate(6),
        ]);
    }
}