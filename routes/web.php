<?php

use App\Livewire\HomePage;
use App\Livewire\PromotionsPage;
use App\Livewire\PromotionDetail;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class);
Route::get('/promotions', PromotionsPage::class);
Route::get('/promotions/{promotion}', PromotionDetail::class);