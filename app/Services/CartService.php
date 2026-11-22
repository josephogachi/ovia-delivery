<?php

namespace App\Services;

use App\Models\MenuItem;
use Illuminate\Support\Facades\Session;

class CartService
{
    public static function add(int $menuItemId, int $quantity = 1): void
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$menuItemId])) {
            $cart[$menuItemId]['quantity'] += $quantity;
        } else {
            $item = MenuItem::findOrFail($menuItemId);
            $cart[$menuItemId] = [
                'id'       => $item->id,
                'name'     => $item->name,
                'price'    => $item->active_price, // dynamic price from the promotion logic
                'image'    => $item->image,
                'quantity' => $quantity,
            ];
        }

        Session::put('cart', $cart);
    }

    /** Set an exact quantity; 0 or less removes the line. */
    public static function setQuantity(int $menuItemId, int $quantity): void
    {
        $cart = Session::get('cart', []);

        if (! isset($cart[$menuItemId])) {
            return;
        }

        if ($quantity <= 0) {
            unset($cart[$menuItemId]);
        } else {
            $cart[$menuItemId]['quantity'] = min($quantity, 50);
        }

        Session::put('cart', $cart);
    }

    public static function remove(int $menuItemId): void
    {
        $cart = Session::get('cart', []);
        unset($cart[$menuItemId]);
        Session::put('cart', $cart);
    }

    public static function getCart(): array
    {
        return Session::get('cart', []);
    }

    public static function count(): int
    {
        return array_sum(array_column(self::getCart(), 'quantity'));
    }

    public static function getTotal(): float
    {
        return array_reduce(self::getCart(), function ($total, $item) {
            return $total + ($item['price'] * $item['quantity']);
        }, 0);
    }

    public static function clear(): void
    {
        Session::forget('cart');
    }
}