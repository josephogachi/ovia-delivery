<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\MaxWidth;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()

            // look and feel
            ->brandName('Ovia')
            ->brandLogo(asset('images/logo.png'))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('images/pwa/icon-192.png'))
            ->font('Urbanist')
            ->maxContentWidth(MaxWidth::Full)
            ->sidebarCollapsibleOnDesktop()
            ->unsavedChangesAlerts()
            ->colors([
                'primary' => [
                    50  => '240, 247, 242',
                    100 => '219, 237, 223',
                    200 => '185, 218, 194',
                    300 => '139, 192, 155',
                    400 => '90, 160, 114',
                    500 => '56, 131, 85',
                    600 => '39, 104, 67',
                    700 => '31, 83, 55',
                    800 => '26, 67, 45',
                    900 => '11, 61, 30',
                    950 => '6, 36, 15',
                ],
                'warning' => Color::Amber,
            ])

            // menu order
            ->navigationGroups(['Sales', 'Menu', 'Settings'])

            // bell with order, payment and cancellation notifications
            ->databaseNotifications()
            ->databaseNotificationsPolling('15s')

            // pages and widgets are found automatically.
            // The custom Dashboard (with the period filter) lives in app/Filament/Pages/Dashboard.php,
            // so Filament's own default dashboard and welcome widgets are not registered here.
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')

            // beep + pop-up when a new order arrives (only for staff who may receive order alerts)
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): string => auth()->user()?->hasPermission('orders.alerts')
                    ? Blade::render("@livewire('admin.new-order-alert')")
                    : ''
            )

            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}