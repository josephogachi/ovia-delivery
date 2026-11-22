<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class OrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'orders';

    protected static ?string $title = 'Orders';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->defaultSort('created_at', 'desc')
            ->recordUrl(fn (Order $record) => OrderResource::getUrl('view', ['record' => $record]))
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('Order')->prefix('#'),
                Tables\Columns\TextColumn::make('total_amount')->label('Total')->formatStateUsing(fn ($state) => OrderResource::money($state)),
                Tables\Columns\TextColumn::make('order_status')->label('Status')->badge()
                    ->formatStateUsing(fn ($state) => Order::STATUS_LABELS[$state] ?? $state)
                    ->color(fn ($state) => OrderResource::statusColor($state)),
                Tables\Columns\TextColumn::make('payment_status')->label('Payment')->badge()
                    ->formatStateUsing(fn ($state) => Order::PAYMENT_LABELS[$state] ?? $state)
                    ->color(fn ($state) => OrderResource::paymentColor($state)),
                Tables\Columns\TextColumn::make('created_at')->label('Placed')->dateTime('d M Y, g:i A'),
            ]);
    }
}