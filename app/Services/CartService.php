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
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->active_price, // Uses the dynamic price from our promotion logic
                'quantity' => $quantity,
            ];
        }
        
        Session::put('cart', $cart);
    }

    public static function getCart(): array
    {
        return Session::get('cart', []);
    }

    public static function getTotal(): float
    {
        $cart = self::getCart();
        return array_reduce($cart, function ($total, $item) {
            return $total + ($item['price'] * $item['quantity']);
        }, 0);
    }

    public static function clear(): void
    {
        Session::forget('cart');
    }
}