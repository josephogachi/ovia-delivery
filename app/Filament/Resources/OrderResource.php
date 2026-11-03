<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            \Filament\Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable()->label('Order Time'),
            \Filament\Tables\Columns\TextColumn::make('customer_name')->searchable(),
            \Filament\Tables\Columns\TextColumn::make('customer_phone')->searchable(),
            \Filament\Tables\Columns\TextColumn::make('total_amount')->money('KES'),
            \Filament\Tables\Columns\BadgeColumn::make('payment_status')
                ->colors([
                    'danger' => 'failed',
                    'warning' => 'pending',
                    'success' => 'paid',
                ]),
            \Filament\Tables\Columns\SelectColumn::make('order_status')
                ->options([
                    'new' => 'New Order',
                    'processing' => 'Processing in Kitchen',
                    'dispatched' => 'Out for Delivery',
                    'delivered' => 'Delivered',
                    'cancelled' => 'Cancelled',
                ]),
        ])
        ->defaultSort('created_at', 'desc')
        ->poll('10s'); // Auto-refreshes the page every 10 seconds for live order popping
}

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
