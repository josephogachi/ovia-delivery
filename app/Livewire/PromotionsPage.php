<?php

namespace App\Livewire;

use App\Models\Promotion;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Offers - Ovia')]
class PromotionsPage extends Component
{
    public function render()
    {
        return view('livewire.promotions-page', [
            'promotions' => Promotion::active()->orderByDesc('created_at')->get(),
        ])->layoutData([
            'description' => 'Current offers and promotions from Ovia. Save on your favorite foods.',
        ]);
    }
}