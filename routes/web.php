<?php

use App\Http\Controllers\PortfolioDetailController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/portfolio-details/{type}/{slug}', [PortfolioDetailController::class, 'show'])
    ->where('type', 'experience|projects')
    ->where('slug', '[a-z0-9-]+')
    ->name('portfolio.details');
