<?php

namespace App\Filament\Widgets;

use App\Models\OrderItem;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class BestSellers extends BaseWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Best sellers';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                OrderItem::query()
                    ->with('menuItem')
                    ->selectRaw('MIN(order_items.id) as id, order_items.menu_item_id, SUM(order_items.quantity) as sold')
                    ->whereHas('order', fn ($q) => $q->where('order_status', '!=', 'cancelled'))
                    ->groupBy('order_items.menu_item_id')
                    ->orderByDesc('sold')
                    ->limit(5)
            )
            ->defaultKeySort(false)
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('menuItem.name')->label('Dish')->placeholder('Removed dish'),
                Tables\Columns\TextColumn::make('sold')->label('Sold')->alignEnd(),
            ]);
    }
}