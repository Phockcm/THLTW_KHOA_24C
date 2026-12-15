<?php

namespace App\Http\Controllers\Admin;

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
    public function index(Request $request): View
    {
        $showTrashed = $request->boolean('trashed');

        return view('admin.catalog.index', [
            'showTrashed' => $showTrashed,
            'categories' => $showTrashed
                ? Category::onlyTrashed()->withCount('products')->latest('deleted_at')->get()
                : Category::query()->withCount('products')->orderBy('sort_order')->get(),
            'brands' => $showTrashed
                ? Brand::onlyTrashed()->withCount('products')->latest('deleted_at')->get()
                : Brand::query()->withCount('products')->orderBy('name')->get(),
            'coupons' => $showTrashed
                ? Coupon::onlyTrashed()->latest('deleted_at')->get()
                : Coupon::query()->latest('id')->get(),
            'trashedCount' => Category::onlyTrashed()->count() + Brand::onlyTrashed()->count() + Coupon::onlyTrashed()->count(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:255']]);
        $slug = Str::slug($validated['name']);
        if (Category::withTrashed()->where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(3));
        }

        Category::create(['name' => $validated['name'], 'slug' => $slug, 'status' => true]);

        return back()->with('success', 'Đã thêm danh mục mới.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:255']]);
        $category->update(['name' => $validated['name']]);

        return back()->with('success', 'Đã cập nhật danh mục.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Không thể xóa tạm danh mục khi vẫn còn sản phẩm đang bán.');
        }

        $category->delete();

        return back()->with('success', 'Đã chuyển danh mục vào thùng rác.');
    }

    public function restoreCategory(int $id): RedirectResponse
    {
        Category::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Đã khôi phục danh mục.');
    }

    public function forceDeleteCategory(int $id): RedirectResponse
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        if ($category->products()->withTrashed()->exists()) {
            return back()->with('error', 'Không thể xóa vĩnh viễn danh mục vì vẫn còn sản phẩm liên kết.');
        }

        $category->forceDelete();

        return back()->with('success', 'Đã xóa vĩnh viễn danh mục.');
    }

    public function storeBrand(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:100'],
        ]);
        $slug = Str::slug($validated['name']);
        if (Brand::withTrashed()->where('slug', $slug)->exists()) {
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

    public function updateBrand(Request $request, Brand $brand): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:100'],
        ]);
        $brand->update($validated);

        return back()->with('success', 'Đã cập nhật thương hiệu.');
    }

    public function destroyBrand(Brand $brand): RedirectResponse
    {
        if ($brand->products()->exists()) {
            return back()->with('error', 'Không thể xóa tạm thương hiệu khi vẫn còn sản phẩm đang bán.');
        }

        $brand->delete();

        return back()->with('success', 'Đã chuyển thương hiệu vào thùng rác.');
    }

    public function restoreBrand(int $id): RedirectResponse
    {
        Brand::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Đã khôi phục thương hiệu.');
    }

    public function forceDeleteBrand(int $id): RedirectResponse
    {
        $brand = Brand::onlyTrashed()->findOrFail($id);
        if ($brand->products()->withTrashed()->exists()) {
            return back()->with('error', 'Không thể xóa vĩnh viễn thương hiệu vì vẫn còn sản phẩm liên kết.');
        }

        $brand->forceDelete();

        return back()->with('success', 'Đã xóa vĩnh viễn thương hiệu.');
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

    public function updateCoupon(Request $request, Coupon $coupon): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('coupons', 'code')->ignore($coupon->id)],
            'type' => ['required', Rule::in(['fixed', 'percent'])],
            'value' => ['required', 'numeric', 'min:0'],
        ]);

        $coupon->update([
            'code' => strtoupper(trim($validated['code'])),
            'type' => $validated['type'],
            'value' => $validated['value'],
        ]);

        return back()->with('success', 'Đã cập nhật mã giảm giá.');
    }

    public function destroyCoupon(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return back()->with('success', 'Đã chuyển mã giảm giá vào thùng rác.');
    }

    public function restoreCoupon(int $id): RedirectResponse
    {
        Coupon::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Đã khôi phục mã giảm giá.');
    }

    public function forceDeleteCoupon(int $id): RedirectResponse
    {
        Coupon::onlyTrashed()->findOrFail($id)->forceDelete();

        return back()->with('success', 'Đã xóa vĩnh viễn mã giảm giá.');
    }
}
