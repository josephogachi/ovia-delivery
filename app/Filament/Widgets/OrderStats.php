<?php

namespace App\Filament\Widgets;

use App\Support\Analytics;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderStats extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 1;

    protected static ?string $pollingInterval = '30s';

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('orders.view') ?? false;
    }

    protected function getColumns(): int
    {
        return 4;
    }

    /** "12% more than the period before" with an arrow and a colour. */
    protected function trend(?float $pct, bool $upIsGood = true): array
    {
        if ($pct === null) {
            return ['New this period', 'heroicon-m-sparkles', 'info'];
        }
        if ($pct == 0) {
            return ['Same as before', 'heroicon-m-minus', 'gray'];
        }

        $good = $upIsGood ? $pct > 0 : $pct < 0;

        return [
            abs($pct) . '% ' . ($pct > 0 ? 'more' : 'less') . ' than before',
            $pct > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down',
            $good ? 'success' : 'danger',
        ];
    }

    protected function getStats(): array
    {
        $user   = auth()->user();
        $range  = Analytics::range($this->filters['range'] ?? null);
        $m      = Analytics::metrics($range);
        $series = Analytics::series($range);
        $stats  = [];

        [$text, $icon, $color] = $this->trend($m['change']['orders']);
        $stats[] = Stat::make('Orders', number_format($m['cur']['orders']))
            ->description($text)->descriptionIcon($icon)->descriptionColor($color)->chart($series['counts'])->color($color);

        if ($user->hasPermission('dashboard.revenue')) {
            [$text, $icon, $color] = $this->trend($m['change']['revenue']);
            $stats[] = Stat::make('Revenue', 'Ksh. ' . number_format($m['cur']['revenue'], 0))
                ->description($text)->descriptionIcon($icon)->descriptionColor($color)->chart($series['revenue'])->color($color);

            [$text, $icon, $color] = $this->trend($m['change']['aov']);
            $stats[] = Stat::make('Average order', 'Ksh. ' . number_format($m['cur']['aov'], 0))
                ->description($text)->descriptionIcon($icon)->descriptionColor($color);
        }

        if ($user->hasPermission('customers.view')) {
            [$text, $icon, $color] = $this->trend($m['change']['customers']);
            $stats[] = Stat::make('New customers', number_format($m['cur']['customers']))
                ->description($text)->descriptionIcon($icon)->descriptionColor($color);
        }

        $delivery = $m['cur']['delivery'];
        $stats[] = Stat::make('Average delivery time', $delivery === null ? '-' : $delivery . ' min')
            ->description($delivery === null ? 'No deliveries yet' : ($delivery > 30 ? 'Above the 30 minute promise' : 'Within the 30 minute promise'))
            ->descriptionIcon($delivery === null ? 'heroicon-m-minus' : ($delivery > 30 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle'))
            ->descriptionColor($delivery === null ? 'gray' : ($delivery > 30 ? 'danger' : 'success'));

        return $stats;
    }
}