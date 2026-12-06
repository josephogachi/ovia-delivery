<?php

namespace App\Livewire\Admin;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Livewire\Component;

class NewOrderAlert extends Component
{
    public int $lastId = 0;

    public function mount(): void
    {
        $this->lastId = (int) Order::max('id');
    }

    public function check(): void
    {
        if (! auth()->check() || ! auth()->user()->hasPermission('orders.alerts')) {
            return;
        }

        $orders = Order::where('id', '>', $this->lastId)->orderBy('id')->get();

        foreach ($orders as $order) {
            Notification::make()
                ->title("New order #{$order->id}")
                ->body("{$order->customer_name} - Ksh. " . number_format($order->total_amount, 0))
                ->icon('heroicon-o-shopping-bag')
                ->iconColor('warning')
                ->duration(10000)
                ->actions([
                    Action::make('view')->label('View order')->button()->markAsRead()
                        ->url(OrderResource::getUrl('view', ['record' => $order], panel: 'admin')),
                ])
                ->send();

            $this->lastId = $order->id;
        }

        if ($orders->isNotEmpty()) {
            $this->dispatch('ovia-new-order');
        }
    }

    public function render()
    {
        return view('livewire.admin.new-order-alert');
    }
}