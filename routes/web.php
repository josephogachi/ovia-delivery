<?php

use App\Livewire\Account\Orders;
use App\Livewire\Account\Profile;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\CheckoutPage;
use App\Http\Controllers\MpesaCallbackController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\StripeWebhookController;
use App\Livewire\HomePage;
use App\Livewire\MenuPage;
use App\Livewire\PaymentPage;
use App\Livewire\PromotionDetail;
use App\Livewire\PromotionsPage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class);
Route::get('/menu', MenuPage::class)->name('menu');
Route::get('/promotions', PromotionsPage::class);
Route::get('/promotions/{promotion}', PromotionDetail::class);

// Customer accounts
Route::middleware('guest:customer')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
});

Route::post('/logout', function () {
    Auth::guard('customer')->logout();   // logs out the customer only (not the admin session)
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');

// An account is required to place an order
Route::get('/checkout', CheckoutPage::class)->middleware('auth:customer');
Route::get('/checkout/pay/{order}', PaymentPage::class)->middleware('auth:customer')->name('checkout.pay');

// Safaricom calls this (no CSRF, protected by the secret in the URL)
Route::post('/mpesa/callback/{secret}', [MpesaCallbackController::class, 'handle'])
    ->withoutMiddleware([
        \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ]);

// Stripe calls this (no CSRF; every request is checked against the webhook signing secret)
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])
    ->withoutMiddleware([
        \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ]);

// Customer account area
Route::middleware('auth:customer')->prefix('account')->group(function () {
    Route::get('/', Profile::class)->name('account');
    Route::get('/orders', Orders::class)->name('account.orders');
});

// Search engines
Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);

// Legal pages
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/cookies', 'pages.cookies')->name('cookies');