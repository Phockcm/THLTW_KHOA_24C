<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()
            ->with(['category', 'brand'])
            ->where('status', true);

        if ($request->filled('search')) {
            $search = (string) $request->input('search');
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $slug = (string) $request->input('category');
            $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
        }

        if ($request->filled('brand')) {
            $slug = (string) $request->input('brand');
            $query->whereHas('brand', fn ($q) => $q->where('slug', $slug));
        }

        if ($request->filled('gender')) {
            $query->where('gender', (string) $request->input('gender'));
        }

        $sort = (string) $request->input('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            'popular' => $query->orderByDesc('views'),
            default => $query->latest('id'),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::query()->where('status', true)->withCount('products')->orderBy('sort_order')->get();
        $brands = Brand::query()->where('status', true)->withCount('products')->orderBy('name')->get();

        return view('pages.shop', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'sort' => $sort,
        ]);
    }

    public function show(Product $product): View
    {
        $product->increment('views');
        $product->load(['category', 'brand']);

        $comments = Comment::query()
            ->with(['user', 'replies.user'])
            ->where('product_id', $product->id)
            ->whereNull('parent_id')
            ->where('status', true)
            ->latest('id')
            ->get();

        $relatedProducts = Product::query()
            ->with(['category', 'brand'])
            ->where('status', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        $sizes = $product->size
            ? array_values(array_filter(array_map('trim', explode(',', $product->size))))
            : ['39', '40', '41', '42'];

        return view('pages.product', [
            'product' => $product,
            'comments' => $comments,
            'relatedProducts' => $relatedProducts,
            'sizes' => $sizes,
        ]);
    }

    public function storeComment(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        Comment::create([
            'product_id' => $product->id,
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
            'rating' => $validated['rating'],
            'status' => true,
        ]);

        return back()->with('success', 'Cảm ơn bạn đã gửi đánh giá sản phẩm!');
    }
}
