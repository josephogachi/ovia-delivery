<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Promotion;
use App\Services\CartService;
use Livewire\Component;

class HomePage extends Component
{
    /** IDs of the 2 random items shown in the hero (picked once so they stay stable on re-render). */
    public array $heroIds = [];

    public function mount(): void
    {
        $this->heroIds = MenuItem::where('is_available', true)
            ->whereNotNull('image')
            ->inRandomOrder()
            ->limit(2)
            ->pluck('id')
            ->all();
    }

    public function addToCart($itemId)
    {
        CartService::add($itemId, 1);

        $this->dispatch('cart-updated');

        return redirect('/checkout');
    }

    public function render()
    {
        $heroItems = MenuItem::with('category')
            ->whereIn('id', $this->heroIds)
            ->get()
            ->sortBy(fn ($item) => array_search($item->id, $this->heroIds))
            ->values();

        return view('livewire.home-page', [
            'categories' => Category::where('is_active', true)->get(),
            'heroPizza'  => $heroItems->get(0),
            'heroBurger' => $heroItems->get(1),
            // Adjust to your promotions table (e.g. add starts_at / ends_at checks)
            'promotions' => Promotion::where('is_active', true)->latest()->get(),
        ]);
    }
}