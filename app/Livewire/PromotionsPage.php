<?php

namespace App\Livewire;

use App\Models\Promotion;
use Livewire\Component;

class PromotionsPage extends Component
{
    public function render()
    {
        $promotions = Promotion::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('end_date')->orWhere('end_date', '>=', now());
            })
            ->orderByDesc('created_at')
            ->get();

        return view('livewire.promotions-page', ['promotions' => $promotions]);
    }
}
