<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\TextEntry\TextEntrySize;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $new = Order::where('order_status', 'new')->count();

        return $new > 0 ? (string) $new : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function statusColor(?string $state): string
    {
        return match ($state) {
            'new'                   => 'warning',
            'confirmed', 'preparing' => 'info',
            'out_for_delivery'      => 'primary',
            'delivered'             => 'success',
            'cancelled'             => 'danger',
            default                 => 'gray',
        };
    }

    public static function paymentColor(?string $state): string
    {
        return match ($state) {
            'paid'   => 'success',
            'failed' => 'danger',
            default  => 'warning',
        };
    }

    public static function money($state): string
    {
        return 'Ksh. ' . number_format((float) $state, 0);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->poll('10s')
            ->recordClasses(fn (Order $record) => $record->order_status === 'new' ? 'bg-amber-50 dark:bg-amber-500/10' : null)
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('Order')->prefix('#')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('customer_name')->label('Customer')->weight(FontWeight::Bold)->searchable()
                    ->description(fn (Order $record) => $record->customer_phone),
                Tables\Columns\TextColumn::make('customer_phone')->label('Phone')->searchable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('delivery_address')->label('Deliver to')->limit(30)->toggleable(),
                Tables\Columns\TextColumn::make('total_amount')->label('Total')->formatStateUsing(fn ($state) => self::money($state))->sortable(),
                Tables\Columns\TextColumn::make('order_status')->label('Status')->badge()
                    ->formatStateUsing(fn ($state) => Order::STATUS_LABELS[$state] ?? $state)
                    ->color(fn ($state) => self::statusColor($state)),
                Tables\Columns\TextColumn::make('payment_method')->label('Method')->toggleable()
                    ->formatStateUsing(fn ($state) => \App\Models\PaymentSetting::METHOD_LABELS[$state] ?? $state),
                Tables\Columns\TextColumn::make('payment_status')->label('Payment')->badge()
                    ->formatStateUsing(fn ($state) => Order::PAYMENT_LABELS[$state] ?? $state)
                    ->color(fn ($state) => self::paymentColor($state)),
                Tables\Columns\TextColumn::make('created_at')->label('Placed')->since()->dateTimeTooltip()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('order_status')->label('Status')->options(Order::STATUS_LABELS),
                Tables\Filters\SelectFilter::make('payment_status')->label('Payment')->options(Order::PAYMENT_LABELS),
                Tables\Filters\Filter::make('today')->label('Today only')
                    ->query(fn (Builder $query) => $query->whereDate('created_at', today())),
            ])
            ->actions([
                Tables\Actions\Action::make('advance')
                    ->label(fn (Order $record) => 'Mark ' . strtolower(Order::STATUS_LABELS[$record->nextStatus()] ?? ''))
                    ->icon('heroicon-o-arrow-right-circle')
                    ->color('success')
                    ->visible(fn (Order $record) => auth()->user()->canAdvance($record))
                    ->action(function (Order $record) {
                        if (auth()->user()->canAdvance($record)) {
                            $record->update(['order_status' => $record->nextStatus()]);
                        }
                    }),
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make()->schema([
                Grid::make(['default' => 2, 'md' => 4])->schema([
                    TextEntry::make('id')->label('Order')->prefix('#')->weight(FontWeight::Bold)->size(TextEntrySize::Large),
                    TextEntry::make('order_status')->label('Status')->badge()
                        ->formatStateUsing(fn ($state) => Order::STATUS_LABELS[$state] ?? $state)
                        ->color(fn ($state) => self::statusColor($state)),
                    TextEntry::make('payment_status')->label('Payment')->badge()
                        ->formatStateUsing(fn ($state) => Order::PAYMENT_LABELS[$state] ?? $state)
                        ->color(fn ($state) => self::paymentColor($state)),
                    TextEntry::make('created_at')->label('Placed')->dateTime('d M Y, g:i A'),
                ]),
            ]),

            Section::make('Customer and delivery')->columns(2)->schema([
                TextEntry::make('customer_name')->label('Name'),
                TextEntry::make('customer_phone')->label('Phone')
                    ->url(fn (Order $record) => 'tel:+' . $record->customer_phone)->color('primary'),
                TextEntry::make('delivery_address')->label('Deliver to')->columnSpanFull(),
                TextEntry::make('notes')->label('Notes')->placeholder('None')->columnSpanFull(),
            ]),

            Section::make('Items')->schema([
                RepeatableEntry::make('items')->label('')->columns(4)->schema([
                    TextEntry::make('menuItem.name')->label('Dish')->placeholder('Removed dish'),
                    TextEntry::make('quantity')->label('Qty'),
                    TextEntry::make('unit_price')->label('Price')->formatStateUsing(fn ($state) => self::money($state)),
                    TextEntry::make('line_total')->label('Total')
                        ->state(fn ($record) => self::money($record->unit_price * $record->quantity)),
                ]),
                TextEntry::make('subtotal')->label('Subtotal')->formatStateUsing(fn ($state) => self::money($state))->placeholder('-'),
                TextEntry::make('delivery_fee')->label('Delivery fee')->formatStateUsing(fn ($state) => $state > 0 ? self::money($state) : 'Free'),
                TextEntry::make('total_amount')->label('Order total')
                    ->formatStateUsing(fn ($state) => self::money($state))
                    ->weight(FontWeight::Bold)->size(TextEntrySize::Large),
            ]),

            Section::make('Payment')->columns(3)->schema([
                TextEntry::make('payment_method')->label('Method')
                    ->formatStateUsing(fn ($state) => \App\Models\PaymentSetting::METHOD_LABELS[$state] ?? $state),
                TextEntry::make('mpesa_receipt')->label('M-Pesa code')->placeholder('-')->visible(fn (Order $record) => $record->payment_method === 'mpesa'),
                TextEntry::make('stripe_payment_intent')->label('Stripe reference')->placeholder('-')->visible(fn (Order $record) => $record->payment_method === 'stripe'),
                TextEntry::make('mpesa_phone')->label('Paid from')->placeholder('-'),
                TextEntry::make('paid_at')->label('Paid at')->dateTime('d M Y, g:i A')->placeholder('-'),
                TextEntry::make('payment_note')->label('Note')->visible(fn (Order $record) => filled($record->payment_note))->columnSpanFull(),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view'  => Pages\ViewOrder::route('/{record}'),
        ];
    }
}