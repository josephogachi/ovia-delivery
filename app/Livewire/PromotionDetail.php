<?php
namespace App\Livewire;

use App\Models\Promotion;
use Livewire\Component;

class PromotionDetail extends Component
{
    public Promotion $promotion;

    public function mount(Promotion $promotion)
    {
        // The router will automatically fetch the promotion by ID
        $this->promotion = $promotion->load(['menuItems' => function ($query) {
            $query->where('is_available', true)->with('category');
        }]);
    }

    public function render()
    {
        return view('livewire.promotion-detail');
    }
}