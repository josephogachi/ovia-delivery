<?php

namespace App\Livewire;

use App\Livewire\Concerns\AddsToCart;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Promotion;
use Livewire\Component;

class HomePage extends Component
{
    use AddsToCart;

    /** IDs of the random items used by the hero wheel (picked once so they stay stable). */
    public array $heroIds = [];

    /** Live food search typed in the hero. */
    public string $search = '';

    public function mount(): void
    {
        $this->heroIds = MenuItem::where('is_available', true)
            ->whereNotNull('image')
            ->inRandomOrder()
            ->limit(5)
            ->pluck('id')
            ->all();
    }

    public function render()
    {
        $heroData = MenuItem::with('category')->whereIn('id', $this->heroIds)
            ->get()
            ->sortBy(fn ($item) => array_search($item->id, $this->heroIds))
            ->map(fn ($item) => [
                'id'     => $item->id,
                'name'   => $item->name,
                'price'  => number_format($item->active_price ?? $item->price, 0),
                'old'    => ($item->active_price ?? $item->price) < $item->price ? number_format($item->price, 0) : null,
                'cat'    => $item->category->name ?? 'Menu',
                'rating' => $item->rating ?? '4.8',
                'image'  => asset('storage/' . $item->image),
            ])
            ->values()
            ->all();

        // only offers that are switched on and within their dates
        $promotions = Promotion::active()->latest()->get()
            ->map(fn ($p) => [
                'id'    => $p->id,
                'title' => $p->title,
                'url'   => $p->media_path ? asset('storage/' . ltrim($p->media_path, '/')) : null,
                'video' => $p->isVideo(),
            ])
            ->all();

        $term = trim($this->search);
        $results = strlen($term) >= 2
            ? MenuItem::where('is_available', true)
                ->where('name', 'like', '%' . $term . '%')
                ->with('category')
                ->limit(6)
                ->get()
            : collect();

        return view('livewire.home-page', [
            'results'    => $results,
            'categories' => Category::where('is_active', true)->get(),
            'heroData'   => $heroData,
            'promotions' => $promotions,
        ])->layoutData([
            'description' => config('ovia.description'),
            'jsonLd'      => [
                '@context'    => 'https://schema.org',
                '@type'       => 'Restaurant',
                'name'        => config('ovia.name'),
                'url'         => url('/'),
                'image'       => asset('images/og-image.jpg'),
                'telephone'   => config('ovia.phone'),
                'priceRange'  => 'KES',
                'hasMenu'     => url('/menu'),
                'openingHoursSpecification' => \App\Models\StoreSetting::current()->schemaHours(),
                'address'     => [
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => config('ovia.street'),
                    'addressLocality' => config('ovia.city'),
                    'addressCountry'  => 'KE',
                ],
            ],
        ]);
    }
}