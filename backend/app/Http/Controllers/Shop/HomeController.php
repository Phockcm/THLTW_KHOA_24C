<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::query()
            ->with(['category', 'brand'])
            ->where('status', true)
            ->orderByDesc('is_featured')
            ->latest('id')
            ->take(8)
            ->get();

        $categories = Category::query()
            ->where('status', true)
            ->withCount('products')
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $brands = Brand::query()
            ->where('status', true)
            ->withCount('products')
            ->orderBy('name')
            ->get();

        $activeCoupons = Coupon::query()
            ->where('status', true)
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->latest('id')
            ->take(3)
            ->get();

        return view('pages.home', [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories,
            'brands' => $brands,
            'activeCoupons' => $activeCoupons,
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
