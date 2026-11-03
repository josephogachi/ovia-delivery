<?php

use App\Livewire\CheckoutPage;
use App\Livewire\HomePage;
use App\Livewire\PromotionDetail;
use App\Livewire\PromotionsPage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class);
Route::get('/promotions', PromotionsPage::class);
Route::get('/promotions/{promotion}', PromotionDetail::class);
Route::get('/checkout', CheckoutPage::class);