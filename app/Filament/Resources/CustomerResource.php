<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers\OrdersRelationManager;
use App\Models\Customer;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    /** 254712345678 -> 0712345678 */
    public static function localPhone(?string $phone): string
    {
        return $phone && str_starts_with($phone, '254') ? '0' . substr($phone, 3) : (string) $phone;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withCount('orders')
                ->withSum(['orders as spent' => fn ($q) => $q->where('payment_status', 'paid')], 'total_amount'))
            ->columns([
                Tables\Columns\TextColumn::make('name')->weight(FontWeight::Bold)->searchable()->sortable(),
                Tables\Columns\TextColumn::make('phone')->searchable()->formatStateUsing(fn ($state) => self::localPhone($state)),
                Tables\Columns\TextColumn::make('email')->searchable()->placeholder('-')->toggleable(),
                Tables\Columns\TextColumn::make('orders_count')->label('Orders')->sortable(),
                Tables\Columns\TextColumn::make('spent')->label('Paid so far')->sortable()->visible(fn () => auth()->user()->hasPermission('dashboard.revenue'))
                    ->formatStateUsing(fn ($state) => 'Ksh. ' . number_format((float) $state, 0)),
                Tables\Columns\TextColumn::make('created_at')->label('Joined')->date('d M Y')->sortable(),
            ])
            ->actions([Tables\Actions\ViewAction::make()]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('Customer')->columns(2)->schema([
                TextEntry::make('name'),
                TextEntry::make('phone')->formatStateUsing(fn ($state) => self::localPhone($state))
                    ->url(fn (Customer $record) => 'tel:+' . $record->phone)->color('primary'),
                TextEntry::make('email')->placeholder('-'),
                TextEntry::make('created_at')->label('Joined')->dateTime('d M Y, g:i A'),
            ]),
        ]);
    }

    public static function getRelations(): array
    {
        return [OrdersRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomers::route('/'),
            'view'  => Pages\ViewCustomer::route('/{record}'),
        ];
    }
}