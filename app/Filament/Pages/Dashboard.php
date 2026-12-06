<?php

namespace App\Filament\Pages;

use App\Support\Analytics;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static ?string $title = 'Dashboard';

    public function getColumns(): int | string | array
    {
        return ['default' => 1, 'lg' => 12];
    }

    public function filtersForm(Form $form): Form
    {
        return $form->schema([
            Section::make()->schema([
                Select::make('range')->label('Period')
                    ->options(Analytics::RANGES)->default('7d')
                    ->native(false)->selectablePlaceholder(false),
            ])->columns(4),
        ]);
    }
}