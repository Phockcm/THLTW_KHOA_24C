<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BrandController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CommentController;
use App\Http\Controllers\Api\V1\CouponController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\OrderDetailController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('auth/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');

    // Public catalog read endpoints (by ID and by slug)
    Route::get('categories/slug/{category:slug}', [CategoryController::class, 'show'])->name('categories.show-by-slug');
    Route::apiResource('categories', CategoryController::class)->only(['index', 'show']);

    Route::get('brands/slug/{brand:slug}', [BrandController::class, 'show'])->name('brands.show-by-slug');
    Route::apiResource('brands', BrandController::class)->only(['index', 'show']);

    Route::get('products/slug/{product:slug}', [ProductController::class, 'show'])->name('products.show-by-slug');
    Route::apiResource('products', ProductController::class)->only(['index', 'show']);

    Route::apiResource('comments', CommentController::class)->only(['index', 'show']);

    // Authenticated user endpoints
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('auth/me', [AuthController::class, 'me'])->name('auth.me');
        Route::match(['put', 'patch'], 'auth/me', [AuthController::class, 'updateProfile'])->name('auth.me.update');
        Route::match(['put', 'patch'], 'auth/password', [AuthController::class, 'updatePassword'])->name('auth.password.update');
        Route::delete('auth/me', [AuthController::class, 'destroyAccount'])->name('auth.me.destroy');
        Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::post('auth/logout-all', [AuthController::class, 'logoutAll'])->name('auth.logout-all');

        Route::apiResource('comments', CommentController::class)->only(['store', 'update', 'destroy']);
        Route::get('coupons/code/{coupon:code}', [CouponController::class, 'show'])->name('coupons.show-by-code');
        Route::get('my-orders', [OrderController::class, 'myOrders'])->name('orders.mine');

        // Staff & Admin management endpoints
        Route::middleware('role:admin,staff')->group(function () {
            Route::apiResource('categories', CategoryController::class)->only(['store', 'update', 'destroy']);
            Route::apiResource('brands', BrandController::class)->only(['store', 'update', 'destroy']);
            Route::apiResource('products', ProductController::class)->only(['store', 'update', 'destroy']);

            Route::apiResource('coupons', CouponController::class);
            Route::apiResource('customers', CustomerController::class);

            Route::get('orders/code/{order:code}', [OrderController::class, 'show'])->name('orders.show-by-code');
            Route::apiResource('orders', OrderController::class);
            Route::apiResource('order-details', OrderDetailController::class);
        });

        // Admin-only user management
        Route::middleware('role:admin')->group(function () {
            Route::apiResource('users', UserController::class);
        });
    });
});
