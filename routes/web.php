<?php

use App\Livewire\Account\Orders;
use App\Livewire\Account\Profile;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\CheckoutPage;
use App\Livewire\HomePage;
use App\Livewire\PromotionDetail;
use App\Livewire\PromotionsPage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class);
Route::get('/promotions', PromotionsPage::class);
Route::get('/promotions/{promotion}', PromotionDetail::class);

// Customer accounts
Route::middleware('guest:customer')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::post('/logout', function () {
    Auth::guard('customer')->logout();   // logs out the customer only (not the admin session)
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');

// An account is required to place an order
Route::get('/checkout', CheckoutPage::class)->middleware('auth:customer');

// Customer account area
Route::middleware('auth:customer')->prefix('account')->group(function () {
    Route::get('/', Profile::class)->name('account');
    Route::get('/orders', Orders::class)->name('account.orders');
});