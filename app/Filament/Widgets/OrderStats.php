<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static ?string $pollingInterval = '15s';

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('orders.view') ?? false;
    }

    protected function getStats(): array
    {
        $stats = [
            Stat::make('Orders today', Order::whereDate('created_at', today())->count()),
        ];

        // money figures only for roles that may see them
        if (auth()->user()->hasPermission('dashboard.revenue')) {
            $revenue = Order::where('payment_status', 'paid')->whereDate('paid_at', today())->sum('total_amount');
            $stats[] = Stat::make('Revenue today', 'Ksh. ' . number_format($revenue, 0))->description('Paid orders');
        }

        $stats[] = Stat::make('New orders', Order::where('order_status', 'new')->count())
            ->description('Waiting to be confirmed')->color('warning');

        $stats[] = Stat::make('Unpaid', Order::whereIn('payment_status', ['pending', 'failed'])->where('order_status', '!=', 'cancelled')->count())
            ->description('Pending or failed payment')->color('danger');

        return $stats;
    }
}