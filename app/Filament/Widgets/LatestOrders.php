<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrders extends BaseWidget
{

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('orders.view') ?? false;
    }

    protected static ?int $sort = 4;

    protected static ?string $heading = 'Latest orders';

    protected int | string | array $columnSpan = 'full';

    protected static ?string $pollingInterval = '15s';

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::query()->latest())
            ->paginated([5])
            ->defaultPaginationPageOption(5)
            ->recordUrl(fn (Order $record) => OrderResource::getUrl('view', ['record' => $record]))
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('Order')->prefix('#'),
                Tables\Columns\TextColumn::make('customer_name')->label('Customer'),
                Tables\Columns\TextColumn::make('total_amount')->label('Total')->formatStateUsing(fn ($state) => OrderResource::money($state)),
                Tables\Columns\TextColumn::make('order_status')->label('Status')->badge()
                    ->formatStateUsing(fn ($state) => Order::STATUS_LABELS[$state] ?? $state)
                    ->color(fn ($state) => OrderResource::statusColor($state)),
                Tables\Columns\TextColumn::make('payment_status')->label('Payment')->badge()
                    ->formatStateUsing(fn ($state) => Order::PAYMENT_LABELS[$state] ?? $state)
                    ->color(fn ($state) => OrderResource::paymentColor($state)),
                Tables\Columns\TextColumn::make('created_at')->label('Placed')->since(),
            ]);
    }
}