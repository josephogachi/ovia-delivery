<?php

namespace App\Observers;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use App\Models\User;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;

class OrderObserver
{
    /** Active staff who hold a permission. */
    protected function staff(string $permission): Collection
    {
        return User::where('is_active', true)->get()->filter(fn (User $u) => $u->hasPermission($permission));
    }

    protected function viewAction(Order $order): Action
    {
        return Action::make('view')->label('View order')->button()->markAsRead()
            ->url(OrderResource::getUrl('view', ['record' => $order], panel: 'admin'));
    }

    public function created(Order $order): void
    {
        $recipients = $this->staff('orders.alerts');
        if ($recipients->isEmpty()) {
            return;
        }

        Notification::make()
            ->title("New order #{$order->id}")
            ->body("{$order->customer_name} - Ksh. " . number_format($order->total_amount, 0))
            ->icon('heroicon-o-shopping-bag')->iconColor('warning')
            ->actions([$this->viewAction($order)])
            ->sendToDatabase($recipients);
    }

    public function updated(Order $order): void
    {
        if ($order->wasChanged('payment_status')) {
            $recipients = $this->staff('orders.mark_paid');

            if ($order->payment_status === 'paid' && $recipients->isNotEmpty()) {
                Notification::make()->title("Payment received for order #{$order->id}")
                    ->body('Ksh. ' . number_format($order->total_amount, 0) . ' (' . ($order->payment_method ?? 'payment') . ')')
                    ->icon('heroicon-o-banknotes')->iconColor('success')
                    ->actions([$this->viewAction($order)])->sendToDatabase($recipients);
            } elseif ($order->payment_status === 'failed' && $recipients->isNotEmpty()) {
                Notification::make()->title("Payment failed for order #{$order->id}")
                    ->body($order->payment_note ?: 'The customer may need help.')
                    ->icon('heroicon-o-exclamation-triangle')->iconColor('danger')
                    ->actions([$this->viewAction($order)])->sendToDatabase($recipients);
            }
        }

        if ($order->wasChanged('order_status')) {
            // remember when it was delivered (used for the average delivery time)
            if ($order->order_status === 'delivered' && ! $order->delivered_at) {
                Order::whereKey($order->id)->update(['delivered_at' => now()]);
            }

            if ($order->order_status === 'cancelled') {
                $recipients = $this->staff('orders.cancel');
                if ($recipients->isNotEmpty()) {
                    Notification::make()->title("Order #{$order->id} was cancelled")
                        ->icon('heroicon-o-x-circle')->iconColor('gray')
                        ->actions([$this->viewAction($order)])->sendToDatabase($recipients);
                }
            }
        }
    }
}