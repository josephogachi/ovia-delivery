<?php

namespace App\Filament\Pages;

use App\Models\PaymentSetting;
use App\Services\MpesaService;
use App\Services\StripeService;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Str;

class PaymentSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationLabel = 'Payments';

    protected static ?string $title = 'Payments';

    protected static ?int $navigationSort = 7;

    protected static string $view = 'filament.pages.payment-settings';

    public ?array $data = [];

    /** which secrets are already saved (the secrets themselves are never sent back to the browser) */
    public array $saved = [];

    private const SECRETS = ['mpesa_consumer_key', 'mpesa_consumer_secret', 'mpesa_passkey', 'stripe_secret_key', 'stripe_webhook_secret'];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission('payments.manage') ?? false;
    }

    public function mount(): void
    {
        $s = PaymentSetting::current();
        $c = $s->mpesaConfig();

        foreach (self::SECRETS as $field) {
            $this->saved[$field] = filled($s->{$field}) || (str_starts_with($field, 'mpesa_') && filled($c[str_replace('mpesa_', '', $field)] ?? null));
        }

        $this->form->fill([
            'mpesa_enabled'          => $s->mpesa_enabled,
            'mpesa_env'              => $c['env'],
            'mpesa_transaction_type' => $c['transaction_type'],
            'mpesa_shortcode'        => $c['shortcode'],
            'mpesa_party_b'          => $c['party_b'],
            'mpesa_callback_url'     => $s->mpesa_callback_url,
            'stripe_enabled'         => $s->stripe_enabled,
            'stripe_currency'        => $s->stripe_currency ?: 'kes',
            'cod_enabled'            => $s->cod_enabled,
        ]);
    }

    protected function secretField(string $name, string $label): Forms\Components\TextInput
    {
        return Forms\Components\TextInput::make($name)->label($label)->password()->revealable()->autocomplete('new-password')
            ->helperText(fn () => ($this->saved[$name] ?? false) ? 'A value is saved. Leave empty to keep it.' : 'Not set yet.');
    }

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->schema([
                Forms\Components\Tabs::make('Methods')->tabs([

                    Forms\Components\Tabs\Tab::make('M-Pesa')->icon('heroicon-o-device-phone-mobile')->schema([
                        Forms\Components\Toggle::make('mpesa_enabled')->label('Accept M-Pesa payments')->live(),
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\Select::make('mpesa_env')->label('Mode')
                                ->options(['sandbox' => 'Sandbox (testing)', 'production' => 'Live (real money)'])->required()
                                ->helperText('Use Sandbox until Safaricom has approved your live account.'),
                            Forms\Components\Select::make('mpesa_transaction_type')->label('Account type')
                                ->options(['CustomerPayBillOnline' => 'Paybill', 'CustomerBuyGoodsOnline' => 'Till (Buy Goods)'])->required()->live(),
                            Forms\Components\TextInput::make('mpesa_shortcode')->label(fn (Forms\Get $get) => $get('mpesa_transaction_type') === 'CustomerBuyGoodsOnline' ? 'Store number' : 'Paybill number')
                                ->required(fn (Forms\Get $get) => (bool) $get('mpesa_enabled')),
                            Forms\Components\TextInput::make('mpesa_party_b')->label('Till number')
                                ->visible(fn (Forms\Get $get) => $get('mpesa_transaction_type') === 'CustomerBuyGoodsOnline'),
                        ]),
                        Forms\Components\Grid::make(3)->schema([
                            $this->secretField('mpesa_consumer_key', 'Consumer key'),
                            $this->secretField('mpesa_consumer_secret', 'Consumer secret'),
                            $this->secretField('mpesa_passkey', 'Passkey'),
                        ]),
                        Forms\Components\TextInput::make('mpesa_callback_url')->label('Callback address (optional)')->url()
                            ->helperText('Leave empty to use this website. Only fill it when testing on your own computer through a tunnel.'),
                        Forms\Components\Placeholder::make('callback_preview')->label('Address Safaricom will call')
                            ->content(fn () => app(MpesaService::class)->callbackUrl()),
                        Forms\Components\Actions::make([
                            Forms\Components\Actions\Action::make('testMpesa')->label('Test M-Pesa keys')->icon('heroicon-o-check-badge')->color('gray')->action('testMpesa'),
                        ])->label('Save first, then test'),
                    ]),

                    Forms\Components\Tabs\Tab::make('Card (Stripe)')->icon('heroicon-o-credit-card')->schema([
                        Forms\Components\Toggle::make('stripe_enabled')->label('Accept card payments')->live(),
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('stripe_currency')->label('Currency code')->required()->maxLength(3)
                                ->helperText('For example kes, usd. It must be a currency your Stripe account can accept.'),
                        ]),
                        Forms\Components\Grid::make(2)->schema([
                            $this->secretField('stripe_secret_key', 'Secret key (sk_...)'),
                            $this->secretField('stripe_webhook_secret', 'Webhook signing secret (whsec_...)'),
                        ]),
                        Forms\Components\Placeholder::make('stripe_webhook_url')->label('Webhook address to add in Stripe')
                            ->content(fn () => url('/stripe/webhook') . '   (event: checkout.session.completed)'),
                        Forms\Components\Actions::make([
                            Forms\Components\Actions\Action::make('testStripe')->label('Test Stripe key')->icon('heroicon-o-check-badge')->color('gray')->action('testStripe'),
                        ])->label('Save first, then test'),
                    ]),

                    Forms\Components\Tabs\Tab::make('Pay on delivery')->icon('heroicon-o-banknotes')->schema([
                        Forms\Components\Toggle::make('cod_enabled')->label('Accept cash or M-Pesa on delivery')
                            ->helperText('The order is saved as unpaid. When the rider collects the money, open the order and use "Mark as paid".'),
                    ]),
                ])->columnSpanFull(),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // keep a saved secret when the box is left empty
        foreach (self::SECRETS as $field) {
            if (blank($data[$field] ?? null)) {
                unset($data[$field]);
            }
        }

        $data['mpesa_callback_url'] = filled($data['mpesa_callback_url'] ?? null) ? $data['mpesa_callback_url'] : null;
        $data['mpesa_party_b']      = filled($data['mpesa_party_b'] ?? null) ? $data['mpesa_party_b'] : null;
        $data['stripe_currency']    = strtolower($data['stripe_currency'] ?? 'kes');

        $settings = PaymentSetting::current();
        if (blank($settings->mpesa_callback_secret)) {
            $data['mpesa_callback_secret'] = Str::random(40);
        }

        $settings->update($data);

        foreach (self::SECRETS as $field) {
            if (filled($this->data[$field] ?? null)) {
                $this->saved[$field] = true;
                $this->data[$field] = null;
            }
        }

        Notification::make()->title('Payment settings saved')->success()->send();
    }

    public function testMpesa(): void
    {
        try {
            app(MpesaService::class)->testConnection();
            Notification::make()->title('M-Pesa keys work')->body('Safaricom accepted the consumer key and secret.')->success()->send();
        } catch (\Throwable $e) {
            Notification::make()->title('M-Pesa keys were rejected')->body('Check the consumer key, secret and the Sandbox / Live mode, save, and try again.')->danger()->send();
        }
    }

    public function testStripe(): void
    {
        try {
            app(StripeService::class)->testConnection();
            Notification::make()->title('Stripe key works')->success()->send();
        } catch (\Throwable $e) {
            Notification::make()->title('Stripe rejected the key')->body($e->getMessage())->danger()->send();
        }
    }
}