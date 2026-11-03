<?php

use App\Livewire\HomePage;
use App\Livewire\PromotionsPage;
use App\Livewire\PromotionDetail;
use Illuminate\Support\Facades\Route;
use App\Livewire\CheckoutPage;


Route::get('/', HomePage::class);
Route::get('/promotions', PromotionsPage::class);
Route::get('/promotions/{promotion}', PromotionDetail::class);
Route::get('/checkout', CheckoutPage::class);
