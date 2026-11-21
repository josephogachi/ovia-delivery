<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Promotion;
use App\Services\CartService;
use Livewire\Component;

class HomePage extends Component
{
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

    public function addToCart($itemId)
    {
        // An account is required to order: remember the dish, send the guest to login,
        // and the login/register page adds it to the cart afterwards.
        if (! auth('customer')->check()) {
            session(['pending_item' => $itemId]);

            return redirect()->guest(route('login'))
                ->with('status', 'Please login or create an account to place your order.');
        }

        CartService::add($itemId, 1);

        $this->dispatch('cart-updated');

        return redirect('/checkout');
    }

    /** Find the promotion's image/video whatever the column is called, and say if it is a video. */
    private function promoMedia(Promotion $promo): array
    {
        $fields = ['image', 'media', 'media_path', 'banner', 'banner_image', 'image_path',
                   'video', 'video_path', 'thumbnail', 'photo', 'file'];

        $path = null;
        foreach ($fields as $field) {
            $value = $promo->{$field} ?? null;
            if (is_array($value)) {
                $value = $value[0] ?? null;
            }
            if (! empty($value)) {
                $path = $value;
                break;
            }
        }

        if (! $path) {
            return ['url' => null, 'video' => false];
        }

        $url = preg_match('#^https?://#i', $path) ? $path : asset('storage/' . ltrim($path, '/'));
        $isVideo = preg_match('/\.(mp4|webm|mov|ogg|m4v)(\?.*)?$/i', $path)
            || strtolower((string) ($promo->media_type ?? $promo->type ?? '')) === 'video';

        return ['url' => $url, 'video' => (bool) $isVideo];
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

        // Adjust the filter to your promotions table (e.g. starts_at / ends_at checks)
        $promotions = Promotion::where('is_active', true)->latest()->get()
            ->map(fn ($p) => ['id' => $p->id, 'title' => $p->title ?? $p->name ?? 'Promotion'] + $this->promoMedia($p))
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
        ]);
    }
}