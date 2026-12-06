<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Support\Analytics;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class StatusBreakdown extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Orders by status';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = ['default' => 'full', 'lg' => 4];

    protected static ?string $maxHeight = '300px';

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('orders.view') ?? false;
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $counts = Analytics::statusCounts(Analytics::range($this->filters['range'] ?? null));
        $colors = ['new' => '#f5a524', 'confirmed' => '#60a5fa', 'preparing' => '#38bdf8', 'out_for_delivery' => '#0b3d1e', 'delivered' => '#22c55e', 'cancelled' => '#ef4444'];

        $labels = $data = $bg = [];
        foreach (array_keys(Order::STATUS_LABELS) as $key) {
            if (! empty($counts[$key])) {
                $labels[] = Order::STATUS_LABELS[$key];
                $data[]   = $counts[$key];
                $bg[]     = $colors[$key] ?? '#9ca3af';
            }
        }

        return ['datasets' => [['data' => $data, 'backgroundColor' => $bg, 'borderWidth' => 0]], 'labels' => $labels];
    }

    protected function getOptions(): array
    {
        return [
            'scales'  => ['x' => ['display' => false], 'y' => ['display' => false]],
            'cutout'  => '62%',
            'plugins' => ['legend' => ['position' => 'bottom']],
        ];
    }
}