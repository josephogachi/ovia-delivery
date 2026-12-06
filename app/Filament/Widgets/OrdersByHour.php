<?php

namespace App\Filament\Widgets;

use App\Support\Analytics;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class OrdersByHour extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Busiest hours';

    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = ['default' => 'full', 'lg' => 6];

    protected static ?string $maxHeight = '260px';

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('orders.view') ?? false;
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $hours = Analytics::byHour(Analytics::range($this->filters['range'] ?? null));
        $max   = max($hours) ?: 1;

        return [
            'datasets' => [[
                'label'           => 'Orders',
                'data'            => $hours,
                'backgroundColor' => array_map(fn ($n) => $n === $max ? '#0b3d1e' : '#f5a524', $hours),
                'borderRadius'    => 4,
            ]],
            'labels' => array_map(fn ($h) => Carbon::createFromTime($h)->format('gA'), array_keys($hours)),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => false]],
            'scales'  => ['x' => ['display' => true, 'grid' => ['display' => false]], 'y' => ['display' => true, 'beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }
}