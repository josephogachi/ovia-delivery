<?php

namespace App\Filament\Widgets;

use App\Support\Analytics;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class OrdersChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Revenue and orders';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = ['default' => 'full', 'lg' => 8];

    protected static ?string $maxHeight = '300px';

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('dashboard.revenue') ?? false;
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $s = Analytics::series(Analytics::range($this->filters['range'] ?? null));

        return [
            'datasets' => [
                [
                    'type' => 'line', 'label' => 'Revenue (Ksh.)', 'data' => $s['revenue'], 'yAxisID' => 'y',
                    'borderColor' => '#0b3d1e', 'backgroundColor' => 'rgba(11,61,30,.12)', 'fill' => true, 'tension' => 0.35, 'pointRadius' => 2,
                ],
                [
                    'type' => 'bar', 'label' => 'Orders', 'data' => $s['counts'], 'yAxisID' => 'y1',
                    'backgroundColor' => '#f5a524', 'borderRadius' => 4,
                ],
            ],
            'labels' => $s['labels'],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x'  => ['display' => true, 'grid' => ['display' => false]],
                'y'  => ['display' => true, 'beginAtZero' => true, 'position' => 'left'],
                'y1' => ['display' => true, 'beginAtZero' => true, 'position' => 'right', 'grid' => ['drawOnChartArea' => false], 'ticks' => ['precision' => 0]],
            ],
        ];
    }
}