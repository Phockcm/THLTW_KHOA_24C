<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $request->session()->get('cart', []);
        $subtotal = collect($cart)->sum(fn (array $item) => $item['price'] * $item['quantity']);

        return view('shop.cart', [
            'cart' => $cart,
            'subtotal' => $subtotal,
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size' => ['nullable', 'string', 'max:20'],
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:20'],
        ]);

        $product = Product::query()->findOrFail($validated['product_id']);
        $size = $validated['size'] ?? '40';
        $quantity = (int) ($validated['quantity'] ?? 1);
        $key = $product->id.'_'.$size;

        $cart = $request->session()->get('cart', []);
        $existingQtyForProduct = collect($cart)
            ->where('product_id', $product->id)
            ->sum('quantity');

        if ($product->stock < ($existingQtyForProduct + $quantity)) {
            return back()->with('error', "Sản phẩm \"{$product->name}\" chỉ còn {$product->stock} đôi trong kho.");
        }

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $cart[$key] = [
                'key' => $key,
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'brand' => $product->brand?->name,
                'size' => $size,
                'price' => $product->finalPrice(),
                'quantity' => $quantity,
            ];
        }

        $request->session()->put('cart', $cart);

        return back()->with('success', "Đã thêm \"{$product->name}\" (Size {$size}) vào giỏ hàng.");
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $cart = $request->session()->get('cart', []);

        if (isset($cart[$key])) {
            $product = Product::query()->find($cart[$key]['product_id']);
            $otherSizesQty = collect($cart)
                ->reject(fn (array $item, string $k) => $k === $key)
                ->where('product_id', $cart[$key]['product_id'])
                ->sum('quantity');

            if ($product !== null && $product->stock < ($otherSizesQty + (int) $validated['quantity'])) {
                return back()->with('error', "Sản phẩm \"{$product->name}\" chỉ còn {$product->stock} đôi trong kho.");
            }

            $cart[$key]['quantity'] = (int) $validated['quantity'];
            $request->session()->put('cart', $cart);
        }

        return back()->with('success', 'Đã cập nhật số lượng giỏ hàng.');
    }

    public function remove(Request $request, string $key): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$key]);
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget('cart');

        return back()->with('success', 'Đã làm trống giỏ hàng.');
    }
}
