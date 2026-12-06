<?php

namespace App\Filament\Pages;

use App\Models\StoreSetting;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class StoreSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Store settings';

    protected static ?string $title = 'Store settings';

    protected static ?int $navigationSort = 8;

    protected static string $view = 'filament.pages.store-settings';

    public ?array $data = [];

    public bool $aiKeySaved = false;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission('settings.manage') ?? false;
    }

    public function mount(): void
    {
        $s = StoreSetting::current();
        $this->aiKeySaved = filled($s->ai_api_key);

        $this->form->fill([
            'accepting_orders'     => $s->accepting_orders,
            'closed_message'       => $s->closed_message,
            'hours'                => $s->hours ?: StoreSetting::DEFAULT_HOURS,
            'order_cutoff_minutes' => $s->order_cutoff_minutes,
            'delivery_fee'         => $s->delivery_fee,
            'free_delivery_above'  => $s->free_delivery_above,
            'ai_enabled'           => $s->ai_enabled,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->schema([
                Forms\Components\Section::make('Taking orders')->schema([
                    Forms\Components\Toggle::make('accepting_orders')->label('Accept orders')
                        ->helperText('Switch off to stop all orders right now, for example when the kitchen is overwhelmed. It overrides the opening hours.'),
                    Forms\Components\TextInput::make('closed_message')->label('Message when paused (optional)')->maxLength(200)
                        ->placeholder('We are not taking orders right now. Please check again soon.'),
                ]),

                Forms\Components\Section::make('Opening hours')
                    ->description('Nairobi time. A closing time after midnight (for example 01:00) is fine.')
                    ->schema([
                        Forms\Components\Repeater::make('hours')->label('')
                            ->addable(false)->deletable(false)->reorderable(false)->collapsible()
                            ->itemLabel(fn (array $state): ?string => ($state['label'] ?? '') . (($state['open'] ?? false) ? '  ' . ($state['from'] ?? '') . ' - ' . ($state['to'] ?? '') : '  (closed)'))
                            ->columns(3)
                            ->schema([
                                Forms\Components\Hidden::make('key'),
                                Forms\Components\Hidden::make('label'),
                                Forms\Components\Toggle::make('open')->label('Open this day')->live(),
                                Forms\Components\TimePicker::make('from')->label('Opens')->seconds(false)
                                    ->required(fn (Forms\Get $get) => (bool) $get('open'))->disabled(fn (Forms\Get $get) => ! $get('open')),
                                Forms\Components\TimePicker::make('to')->label('Closes')->seconds(false)
                                    ->required(fn (Forms\Get $get) => (bool) $get('open'))->disabled(fn (Forms\Get $get) => ! $get('open')),
                            ]),
                        Forms\Components\TextInput::make('order_cutoff_minutes')->label('Stop taking orders before closing (minutes)')
                            ->numeric()->minValue(0)->maxValue(180)->default(0)->suffix('minutes')
                            ->helperText('For example 15 means the last order is taken 15 minutes before closing time.'),
                    ]),

                Forms\Components\Section::make('AI assistant')
                    ->description('Adds a written business summary to the dashboard, made by Claude (Anthropic). Only totals are sent - never customer names, phone numbers or addresses. You pay Anthropic for each summary.')
                    ->visible(fn () => auth()->user()?->hasPermission('payments.manage'))
                    ->schema([
                        Forms\Components\Toggle::make('ai_enabled')->label('Turn on the AI summary'),
                        Forms\Components\TextInput::make('ai_api_key')->label('Anthropic API key')->password()->revealable()->autocomplete('new-password')
                            ->helperText(fn () => $this->aiKeySaved ? 'A key is saved. Leave empty to keep it.' : 'Create a key at console.anthropic.com and paste it here.'),
                    ]),

                Forms\Components\Section::make('Delivery fee')->columns(2)->schema([
                    Forms\Components\TextInput::make('delivery_fee')->label('Delivery fee')->numeric()->minValue(0)->required()->default(0)->prefix('Ksh.'),
                    Forms\Components\TextInput::make('free_delivery_above')->label('Free delivery for orders from')->numeric()->minValue(0)->prefix('Ksh.')
                        ->helperText('Leave empty if delivery is never free.'),
                ]),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // keep disabled days from carrying old times
        $data['hours'] = collect($data['hours'])->map(function ($day) {
            if (empty($day['open'])) {
                $day['from'] = $day['to'] = null;
            }
            return $day;
        })->values()->all();

        $data['free_delivery_above'] = ($data['free_delivery_above'] ?? 0) > 0 ? $data['free_delivery_above'] : null;
        $data['order_cutoff_minutes'] = (int) ($data['order_cutoff_minutes'] ?? 0);
        $data['closed_message'] = filled($data['closed_message'] ?? null) ? $data['closed_message'] : null;

        // the AI key is only for admins, and stays when the box is left empty
        if (blank($data['ai_api_key'] ?? null) || ! auth()->user()->hasPermission('payments.manage')) {
            unset($data['ai_api_key']);
        } else {
            $this->aiKeySaved = true;
        }
        if (! auth()->user()->hasPermission('payments.manage')) {
            unset($data['ai_enabled']);
        }

        StoreSetting::current()->update($data);

        Notification::make()->title('Settings saved')->success()->send();
    }
}