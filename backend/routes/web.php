<?php

use App\Http\Controllers\Admin\CatalogController as AdminCatalogController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PosController as AdminPosController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Shop\AuthController as FrontendAuthController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Shop\ShopController;
use App\Http\Controllers\Shop\SocialiteController;
use Illuminate\Support\Facades\Route;

// ── Frontend Storefront ───────────────────────────────────────────────────────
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
    Route::get('/login', [FrontendAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [FrontendAuthController::class, 'login'])->name('login.store');
    Route::get('/register', [FrontendAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [FrontendAuthController::class, 'register'])->name('register.store');

    Route::whereIn('provider', ['google', 'facebook', 'github'])
        ->prefix('auth/{provider}')
        ->name('socialite.')
        ->group(function () {
            Route::get('redirect', [SocialiteController::class, 'redirect'])->name('redirect');
            Route::get('callback', [SocialiteController::class, 'callback'])->name('callback');
        });
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [FrontendAuthController::class, 'logout'])->name('logout');
    Route::get('/account', [FrontendAuthController::class, 'account'])->name('account.index');
    Route::patch('/account/profile', [FrontendAuthController::class, 'updateProfile'])->name('account.profile.update');
});

// ── Backend Admin Panel ───────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin,staff'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Thanh toán trực tiếp tại quầy (POS) cho nhân viên
        Route::get('pos', [AdminPosController::class, 'index'])->name('pos.index');
        Route::post('pos', [AdminPosController::class, 'store'])->name('pos.store');
        Route::get('pos/receipt/{code}', [AdminPosController::class, 'receipt'])->name('pos.receipt');

        // Sản phẩm + Xóa tạm / Khôi phục / Xóa vĩnh viễn
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::patch('products/{id}/restore', [AdminProductController::class, 'restore'])->name('products.restore');
        Route::delete('products/{id}/force-delete', [AdminProductController::class, 'forceDelete'])->name('products.force-delete');

        // Đơn hàng
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

        // Danh mục, Thương hiệu, Mã giảm giá (CRUD + Soft Delete)
        Route::get('catalog', [AdminCatalogController::class, 'index'])->name('catalog.index');
        Route::post('catalog/categories', [AdminCatalogController::class, 'storeCategory'])->name('catalog.categories.store');
        Route::patch('catalog/categories/{category}', [AdminCatalogController::class, 'updateCategory'])->name('catalog.categories.update');
        Route::delete('catalog/categories/{category}', [AdminCatalogController::class, 'destroyCategory'])->name('catalog.categories.destroy');
        Route::patch('catalog/categories/{id}/restore', [AdminCatalogController::class, 'restoreCategory'])->name('catalog.categories.restore');
        Route::delete('catalog/categories/{id}/force-delete', [AdminCatalogController::class, 'forceDeleteCategory'])->name('catalog.categories.force-delete');

        Route::post('catalog/brands', [AdminCatalogController::class, 'storeBrand'])->name('catalog.brands.store');
        Route::patch('catalog/brands/{brand}', [AdminCatalogController::class, 'updateBrand'])->name('catalog.brands.update');
        Route::delete('catalog/brands/{brand}', [AdminCatalogController::class, 'destroyBrand'])->name('catalog.brands.destroy');
        Route::patch('catalog/brands/{id}/restore', [AdminCatalogController::class, 'restoreBrand'])->name('catalog.brands.restore');
        Route::delete('catalog/brands/{id}/force-delete', [AdminCatalogController::class, 'forceDeleteBrand'])->name('catalog.brands.force-delete');

        Route::post('catalog/coupons', [AdminCatalogController::class, 'storeCoupon'])->name('catalog.coupons.store');
        Route::patch('catalog/coupons/{coupon}', [AdminCatalogController::class, 'updateCoupon'])->name('catalog.coupons.update');
        Route::delete('catalog/coupons/{coupon}', [AdminCatalogController::class, 'destroyCoupon'])->name('catalog.coupons.destroy');
        Route::patch('catalog/coupons/{id}/restore', [AdminCatalogController::class, 'restoreCoupon'])->name('catalog.coupons.restore');
        Route::delete('catalog/coupons/{id}/force-delete', [AdminCatalogController::class, 'forceDeleteCoupon'])->name('catalog.coupons.force-delete');

        // Khách hàng (CRUD + Soft Delete)
        Route::get('customers', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::post('customers', [AdminCustomerController::class, 'store'])->name('customers.store');
        Route::patch('customers/{customer}', [AdminCustomerController::class, 'update'])->name('customers.update');
        Route::delete('customers/{customer}', [AdminCustomerController::class, 'destroy'])->name('customers.destroy');
        Route::patch('customers/{id}/restore', [AdminCustomerController::class, 'restore'])->name('customers.restore');
        Route::delete('customers/{id}/force-delete', [AdminCustomerController::class, 'forceDelete'])->name('customers.force-delete');

        // Bình luận (Ẩn/Hiện + Soft Delete)
        Route::get('comments', [AdminCommentController::class, 'index'])->name('comments.index');
        Route::patch('comments/{comment}/toggle', [AdminCommentController::class, 'toggleStatus'])->name('comments.toggle');
        Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');
        Route::patch('comments/{id}/restore', [AdminCommentController::class, 'restore'])->name('comments.restore');
        Route::delete('comments/{id}/force-delete', [AdminCommentController::class, 'forceDelete'])->name('comments.force-delete');

        // Người dùng — chỉ Admin
        Route::middleware('role:admin')->group(function () {
            Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
            Route::post('users', [AdminUserController::class, 'store'])->name('users.store');
            Route::patch('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
            Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
            Route::patch('users/{id}/restore', [AdminUserController::class, 'restore'])->name('users.restore');
            Route::delete('users/{id}/force-delete', [AdminUserController::class, 'forceDelete'])->name('users.force-delete');
        });
    });
