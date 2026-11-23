<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use App\Services\MpesaService;
use Filament\Actions;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('advance')
                ->label(fn () => 'Mark ' . strtolower(Order::STATUS_LABELS[$this->record->nextStatus()] ?? ''))
                ->icon('heroicon-o-arrow-right-circle')
                ->color('success')
                ->visible(fn () => auth()->user()->canAdvance($this->record))
                ->action(function () {
                    $this->record->update(['order_status' => $this->record->nextStatus()]);
                    Notification::make()->title('Order updated')->success()->send();
                }),

            Actions\Action::make('markPaid')
                ->label('Mark as paid')
                ->icon('heroicon-o-banknotes')
                ->color('warning')
                ->visible(fn () => $this->record->payment_status !== 'paid' && auth()->user()->hasPermission('orders.mark_paid'))
                ->form([
                    TextInput::make('mpesa_receipt')->label('M-Pesa code (optional)')->maxLength(30),
                ])
                ->action(function (array $data) {
                    app(MpesaService::class)->markPaid($this->record, $data['mpesa_receipt'] ?? null);
                    Notification::make()->title('Marked as paid')->success()->send();
                }),

            Actions\Action::make('cancel')
                ->label('Cancel order')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn () => auth()->user()->hasPermission('orders.cancel') && ! in_array($this->record->order_status, ['delivered', 'cancelled'], true))
                ->action(function () {
                    $this->record->update(['order_status' => 'cancelled']);
                    Notification::make()->title('Order cancelled')->success()->send();
                }),
        ];
    }
}