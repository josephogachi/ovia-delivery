<?php

namespace App\Livewire;

use App\Livewire\Concerns\AddsToCart;
use App\Models\Category;
use App\Models\MenuItem;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Menu - Ovia')]
class MenuPage extends Component
{
    use AddsToCart;

    private const PER_PAGE = 12;

    #[Url(as: 'category', except: '')]
    public ?int $category = null;

    #[Url(as: 'search', except: '')]
    public string $search = '';

    public int $limit = self::PER_PAGE;

    public function setCategory(?int $id): void
    {
        $this->category = $id;
        $this->limit = self::PER_PAGE;
    }

    public function updatedSearch(): void
    {
        $this->limit = self::PER_PAGE;
    }

    public function clearFilters(): void
    {
        $this->reset(['category', 'search']);
        $this->limit = self::PER_PAGE;
    }

    public function loadMore(): void
    {
        $this->limit += self::PER_PAGE;
    }

    public function render()
    {
        $term = trim($this->search);

        $query = MenuItem::where('is_available', true)
            ->with('category')
            ->when($this->category, fn ($q) => $q->where('category_id', $this->category))
            ->when($term !== '', fn ($q) => $q->where(function ($w) use ($term) {
                $w->where('name', 'like', "%{$term}%")->orWhere('description', 'like', "%{$term}%");
            }));

        $total = (clone $query)->count();

        return view('livewire.menu-page', [
            'categories' => Category::where('is_active', true)->get(),
            'items'      => $query->orderBy('name')->limit($this->limit)->get(),
            'total'      => $total,
        ]);
    }
}