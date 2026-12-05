<?php

namespace App\Livewire;

use App\Livewire\Concerns\AddsToCart;
use App\Models\Promotion;
use Livewire\Component;

class PromotionDetail extends Component
{
    use AddsToCart;

    public Promotion $promotion;

    public function mount(Promotion $promotion): void
    {
        // an offer that is switched off or outside its dates is not shown
        abort_unless(Promotion::active()->whereKey($promotion->id)->exists(), 404);

        $this->promotion = $promotion->load(['menuItems' => function ($query) {
            $query->where('is_available', true)->with('category');
        }]);
    }

    public function render()
    {
        $promotion = $this->promotion;

        return view('livewire.promotion-detail')
            ->title($promotion->title . ' - Ovia')
            ->layoutData([
                'description' => $promotion->title . ' at Ovia'
                    . ($promotion->discount_percentage ? ' - ' . number_format($promotion->discount_percentage, 0) . '% off selected items.' : '.')
                    . ' Order online for delivery in Nairobi.',
                'image'       => ($promotion->media_path && ! $promotion->isVideo()) ? asset('storage/' . ltrim($promotion->media_path, '/')) : null,
            ]);
    }
}