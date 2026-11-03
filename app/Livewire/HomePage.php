<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\MenuItem;
use Livewire\Component;

class HomePage extends Component
{
    public function addToCart($itemId)
    {
        \App\Services\CartService::add($itemId, 1);
        return redirect('/checkout');
    }

    public function render()
    {
        return view('livewire.home-page', [
            'categories' => Category::where('is_active', true)->get(),
            'menuItems' => MenuItem::where('is_available', true)->with('category')->get(),
        ]);
    }
    public function addToCart($itemId)
{
    \App\Services\CartService::add($itemId, 1);
    
    // Dispatches a browser event to show a success toast or update a cart icon
    $this->dispatch('cart-updated'); 
    
    return redirect('/checkout');
}
}