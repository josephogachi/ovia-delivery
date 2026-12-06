<?php

namespace App\Filament\Widgets;

use App\Models\OrderItem;
use App\Support\Analytics;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget as BaseWidget;

class BestSellers extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 6;

    protected static ?string $heading = 'Best sellers';

    protected int | string | array $columnSpan = ['default' => 'full', 'lg' => 6];

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('orders.view') ?? false;
    }

    public function table(Table $table): Table
    {
        $range = Analytics::range($this->filters['range'] ?? null);

        return $table
            ->query(
                OrderItem::query()
                    ->with('menuItem')
                    ->selectRaw('MIN(order_items.id) as id, order_items.menu_item_id, SUM(order_items.quantity) as sold')
                    ->whereHas('order', fn ($q) => $q->where('order_status', '!=', 'cancelled')->whereBetween('created_at', [$range['start'], $range['end']]))
                    ->groupBy('order_items.menu_item_id')
                    ->orderByDesc('sold')
                    ->limit(5)
            )
            ->defaultKeySort(false)
            ->paginated(false)
            ->emptyStateHeading('No sales in this period')
            ->columns([
                Tables\Columns\TextColumn::make('menuItem.name')->label('Dish')->placeholder('Removed dish'),
                Tables\Columns\TextColumn::make('sold')->label('Sold')->alignEnd(),
            ]);
    }
}