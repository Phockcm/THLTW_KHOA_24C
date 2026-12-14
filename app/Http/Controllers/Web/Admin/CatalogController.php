<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        return view('admin.catalog.index', [
            'categories' => Category::query()->withCount('products')->orderBy('sort_order')->get(),
            'brands' => Brand::query()->withCount('products')->orderBy('name')->get(),
            'coupons' => Coupon::query()->latest('id')->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:255']]);
        $slug = Str::slug($validated['name']);
        if (Category::query()->where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(3));
        }

        Category::create(['name' => $validated['name'], 'slug' => $slug, 'status' => true]);

        return back()->with('success', 'Đã thêm danh mục mới.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Không thể xóa danh mục vì vẫn còn sản phẩm.');
        }

        $category->delete();

        return back()->with('success', 'Đã xóa danh mục.');
    }

    public function storeBrand(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:100'],
        ]);
        $slug = Str::slug($validated['name']);
        if (Brand::query()->where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(3));
        }

        Brand::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'country' => $validated['country'] ?? null,
            'status' => true,
        ]);

        return back()->with('success', 'Đã thêm thương hiệu mới.');
    }

    public function destroyBrand(Brand $brand): RedirectResponse
    {
        if ($brand->products()->exists()) {
            return back()->with('error', 'Không thể xóa thương hiệu vì vẫn còn sản phẩm.');
        }

        $brand->delete();

        return back()->with('success', 'Đã xóa thương hiệu.');
    }

    public function storeCoupon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'type' => ['required', Rule::in(['fixed', 'percent'])],
            'value' => ['required', 'numeric', 'min:0'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        Coupon::create([
            'code' => strtoupper(trim($validated['code'])),
            'type' => $validated['type'],
            'value' => $validated['value'],
            'min_order_amount' => $validated['min_order_amount'] ?? 0,
            'status' => true,
        ]);

        return back()->with('success', 'Đã tạo mã giảm giá mới.');
    }

    public function destroyCoupon(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return back()->with('success', 'Đã xóa mã giảm giá.');
    }
}
