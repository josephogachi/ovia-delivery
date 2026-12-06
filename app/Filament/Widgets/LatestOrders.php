<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use App\Support\Analytics;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrders extends BaseWidget
{
    protected static ?int $sort = 4;

    protected static ?string $heading = 'Live orders';

    protected int | string | array $columnSpan = 'full';

    protected static ?string $pollingInterval = '10s';

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('orders.view') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::query()->whereIn('order_status', Analytics::ACTIVE)->oldest())
            ->paginated([10])
            ->defaultPaginationPageOption(10)
            ->emptyStateHeading('No active orders')
            ->emptyStateDescription('New orders appear here as soon as they are placed.')
            ->recordUrl(fn (Order $record) => OrderResource::getUrl('view', ['record' => $record]))
            ->recordClasses(fn (Order $record) => $record->order_status === 'new' ? 'bg-amber-50 dark:bg-amber-500/10' : null)
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('Order')->prefix('#')->weight('bold'),
                Tables\Columns\TextColumn::make('customer_name')->label('Customer')->description(fn (Order $record) => $record->customer_phone),
                Tables\Columns\TextColumn::make('delivery_address')->label('Deliver to')->limit(28)->toggleable(),
                Tables\Columns\TextColumn::make('total_amount')->label('Total')->formatStateUsing(fn ($state) => OrderResource::money($state)),
                Tables\Columns\TextColumn::make('order_status')->label('Status')->badge()
                    ->formatStateUsing(fn ($state) => Order::STATUS_LABELS[$state] ?? $state)
                    ->color(fn ($state) => OrderResource::statusColor($state)),
                Tables\Columns\TextColumn::make('payment_status')->label('Payment')->badge()
                    ->formatStateUsing(fn ($state) => Order::PAYMENT_LABELS[$state] ?? $state)
                    ->color(fn ($state) => OrderResource::paymentColor($state)),
                Tables\Columns\TextColumn::make('created_at')->label('Waiting')->since()
                    ->color(fn (Order $record) => $record->created_at->lt(now()->subMinutes(30)) ? 'danger' : 'gray')
                    ->weight(fn (Order $record) => $record->created_at->lt(now()->subMinutes(30)) ? 'bold' : null),
            ])
            ->actions([
                Tables\Actions\Action::make('advance')
                    ->label(fn (Order $record) => 'Mark ' . strtolower(Order::STATUS_LABELS[$record->nextStatus()] ?? ''))
                    ->icon('heroicon-o-arrow-right-circle')->color('success')->size('sm')
                    ->visible(fn (Order $record) => auth()->user()->canAdvance($record))
                    ->action(function (Order $record) {
                        if (auth()->user()->canAdvance($record)) {
                            $record->update(['order_status' => $record->nextStatus()]);
                        }
                    }),
            ]);
    }
}