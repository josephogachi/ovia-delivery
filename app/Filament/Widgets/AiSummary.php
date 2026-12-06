<?php

namespace App\Filament\Widgets;

use App\Services\AiInsightsService;
use App\Support\Analytics;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AiSummary extends Widget
{
    use InteractsWithPageFilters;

    protected static string $view = 'filament.widgets.ai-summary';

    protected static ?int $sort = 8;

    protected int | string | array $columnSpan = ['default' => 'full', 'lg' => 6];

    public ?string $error = null;

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('dashboard.revenue') ?? false;
    }

    protected function range(): array
    {
        return Analytics::range($this->filters['range'] ?? null);
    }

    protected function cacheKey(): string
    {
        return 'ai_summary_' . $this->range()['key'];
    }

    /** Asks the AI. Saved for 6 hours so the dashboard stays fast and cheap. */
    public function generate(): void
    {
        $this->error = null;

        try {
            Cache::put($this->cacheKey(), app(AiInsightsService::class)->summary($this->range()), now()->addHours(6));
        } catch (\Throwable $e) {
            report($e);
            $this->error = 'The AI summary could not be made. Check the API key in Store settings and try again.';
        }
    }

    protected function getViewData(): array
    {
        $service = app(AiInsightsService::class);
        $summary = Cache::get($this->cacheKey());

        return [
            'enabled' => $service->enabled(),
            'label'   => $this->range()['label'],
            'html'    => $summary ? Str::markdown($summary, ['html_input' => 'strip', 'allow_unsafe_links' => false]) : null,
        ];
    }
}