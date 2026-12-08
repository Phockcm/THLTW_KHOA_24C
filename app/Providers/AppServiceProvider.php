<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.shop', function (BladeView $view): void {
            $navCategories = Schema::hasTable('categories')
                ? Category::query()->where('status', true)->orderBy('sort_order')->take(8)->get()
                : collect();

            $navBrands = Schema::hasTable('brands')
                ? Brand::query()->where('status', true)->orderBy('name')->take(8)->get()
                : collect();

            $cart = session('cart', []);
            $cartCount = collect($cart)->sum('quantity');

            $view->with([
                'navCategories' => $navCategories,
                'navBrands' => $navBrands,
                'cartCount' => $cartCount,
            ]);
        });
    }
}
