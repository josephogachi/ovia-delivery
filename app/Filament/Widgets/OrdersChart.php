<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrdersChart extends ChartWidget
{

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('orders.view') ?? false;
    }

    protected static ?string $heading = 'Orders, last 7 days';

    protected static ?int $sort = 2;

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $labels = [];
        $counts = [];

        foreach (range(6, 0) as $daysAgo) {
            $day = today()->subDays($daysAgo);
            $labels[] = $day->format('D d');
            $counts[] = Order::whereDate('created_at', $day)->count();
        }

        return [
            'datasets' => [['label' => 'Orders', 'data' => $counts, 'backgroundColor' => '#0b3d1e']],
            'labels'   => $labels,
        ];
    }
}