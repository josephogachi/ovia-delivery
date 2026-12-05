<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\MenuItem;
use App\Services\CartService;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Menu - Ovia')]
class MenuPage extends Component
{
    public ?int $category = null;
    public string $search = '';
    public int $perPage = 12;

    public function setCategory(?int $categoryId = null): void
    {
        $this->category = $categoryId;
        $this->perPage = 12;
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->category = null;
        $this->perPage = 12;
    }

    public function updatedSearch(): void
    {
        $this->perPage = 12;
    }

    public function loadMore(): void
    {
        $this->perPage += 12;
    }

    public function add(int $id): void
    {
        if (! auth('customer')->check()) {
            session(['pending_item' => $id]);
            $this->redirect(route('login'));
            return;
        }

        CartService::add($id, 1);
        $this->dispatch('cart-updated');
    }

    public function decrement(int $id): void
    {
        $line = CartService::getCart()[$id] ?? null;

        if ($line) {
            CartService::setQuantity($id, $line['quantity'] - 1);
            $this->dispatch('cart-updated');
        }
    }

    public function render()
    {
        $query = MenuItem::query()
            ->where('is_available', true)
            ->with('category')
            ->orderBy('name');

        if ($this->category) {
            $query->where('category_id', $this->category);
        }

        $term = trim($this->search);
        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', '%' . $term . '%')
                    ->orWhere('description', 'like', '%' . $term . '%');
            });
        }

        $total = (clone $query)->count();
        $items = $query->limit($this->perPage)->get();

        return view('livewire.menu-page', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'items'      => $items,
            'total'      => $total,
            'cart'       => CartService::getCart(),
            'cartCount'  => CartService::count(),
            'cartTotal'  => CartService::getTotal(),
        ])->layoutData([
            'description' => 'Browse the Ovia menu and order your favorites for delivery in Nairobi.',
        ]);
    }
}
