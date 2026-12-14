<?php

use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\Web\Admin\CatalogController as AdminCatalogController;
use App\Http\Controllers\Web\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Web\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Web\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Web\AuthController as WebAuthController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/products/{product:slug}', [ShopController::class, 'show'])->name('shop.show');
Route::post('/products/{product:slug}/comments', [ShopController::class, 'storeComment'])
    ->middleware('auth')
    ->name('shop.comments.store');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::patch('/{key}', [CartController::class, 'update'])->name('update');
    Route::delete('/{key}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/', [CartController::class, 'clear'])->name('clear');
});

Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('index');
    Route::post('/', [CheckoutController::class, 'store'])->name('store');
    Route::get('/success/{code}', [CheckoutController::class, 'success'])->name('success');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])->name('login.store');
    Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register'])->name('register.store');

    Route::whereIn('provider', ['google', 'facebook', 'github'])
        ->prefix('auth/{provider}')
        ->name('socialite.')
        ->group(function () {
            Route::get('redirect', [SocialiteController::class, 'redirect'])->name('redirect');
            Route::get('callback', [SocialiteController::class, 'callback'])->name('callback');
        });
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');
    Route::get('/account', [WebAuthController::class, 'account'])->name('account.index');
    Route::patch('/account/profile', [WebAuthController::class, 'updateProfile'])->name('account.profile.update');
});

Route::middleware(['auth', 'role:admin,staff'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

        Route::get('catalog', [AdminCatalogController::class, 'index'])->name('catalog.index');
        Route::post('catalog/categories', [AdminCatalogController::class, 'storeCategory'])->name('catalog.categories.store');
        Route::delete('catalog/categories/{category}', [AdminCatalogController::class, 'destroyCategory'])->name('catalog.categories.destroy');
        Route::post('catalog/brands', [AdminCatalogController::class, 'storeBrand'])->name('catalog.brands.store');
        Route::delete('catalog/brands/{brand}', [AdminCatalogController::class, 'destroyBrand'])->name('catalog.brands.destroy');
        Route::post('catalog/coupons', [AdminCatalogController::class, 'storeCoupon'])->name('catalog.coupons.store');
        Route::delete('catalog/coupons/{coupon}', [AdminCatalogController::class, 'destroyCoupon'])->name('catalog.coupons.destroy');
    });
