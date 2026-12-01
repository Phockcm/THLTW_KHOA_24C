<?php

use App\Http\Controllers\Auth\SocialiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')
    ->whereIn('provider', ['google', 'facebook', 'github'])
    ->prefix('auth/{provider}')
    ->name('socialite.')
    ->group(function () {
        Route::get('redirect', [SocialiteController::class, 'redirect'])->name('redirect');
        Route::get('callback', [SocialiteController::class, 'callback'])->name('callback');
    });
