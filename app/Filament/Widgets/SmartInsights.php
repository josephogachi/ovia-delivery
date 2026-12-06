<?php

namespace App\Filament\Widgets;

use App\Support\Analytics;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\Widget;

class SmartInsights extends Widget
{
    use InteractsWithPageFilters;

    protected static string $view = 'filament.widgets.smart-insights';

    protected static ?int $sort = 7;

    protected static ?string $pollingInterval = '30s';

    protected int | string | array $columnSpan = ['default' => 'full', 'lg' => 6];

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('orders.view') ?? false;
    }

    protected function getViewData(): array
    {
        $range    = Analytics::range($this->filters['range'] ?? null);
        $insights = Analytics::insights($range);

        // people without the revenue permission do not see money findings
        if (! auth()->user()->hasPermission('dashboard.revenue')) {
            $insights = array_values(array_filter($insights, fn ($i) => ! str_contains(strtolower($i['title']), 'revenue')));
        }

        return ['insights' => $insights, 'label' => $range['label']];
    }
}