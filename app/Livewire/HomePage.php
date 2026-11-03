<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\MenuItem;
use App\Services\CartService;
use Livewire\Component;

class HomePage extends Component
{
    public function addToCart($itemId)
    {
        CartService::add($itemId, 1);
        
        $this->dispatch('cart-updated'); 
        
        return redirect('/checkout');
    }

    public function render()
    {
        return view('livewire.home-page', [
            'categories' => Category::where('is_active', true)->get(),
            'menuItems' => MenuItem::where('is_available', true)->with('category')->get(),
        ]);
    }
}