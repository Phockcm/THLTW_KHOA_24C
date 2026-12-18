<?php

namespace App\Http\Controllers\Shop;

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

        return view('pages.cart', [
            'cart' => $cart,
            'subtotal' => $subtotal,
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size' => ['required', 'string', 'max:20'],
            'color' => ['nullable', 'string', 'max:60'],
            'custom_laces' => ['nullable', 'string', 'max:50'],
            'custom_insole' => ['nullable', 'string', 'max:50'],
            'custom_text' => ['nullable', 'string', 'max:20'],
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:20'],
        ]);

        $product = Product::query()->findOrFail($validated['product_id']);
        abort_unless($product->status, 404);
        $size = $validated['size'];
        if (! in_array($size, $product->availableSizes(), true)) {
            return back()->withErrors(['size' => 'Size đã chọn không có trong danh sách của sản phẩm.']);
        }
        $color = $validated['color'] ?? ($product->color ?? 'Tiêu chuẩn');
        $quantity = (int) ($validated['quantity'] ?? 1);

        $customParts = [];
        if (! empty($validated['custom_laces']) && $validated['custom_laces'] !== 'Mặc định') {
            $customParts[] = 'Dây: '.$validated['custom_laces'];
        }
        if (! empty($validated['custom_insole']) && $validated['custom_insole'] !== 'Tiêu chuẩn') {
            $customParts[] = 'Lót: '.$validated['custom_insole'];
        }
        if (! empty($validated['custom_text'])) {
            $customParts[] = 'Thêu: '.trim($validated['custom_text']);
        }
        $customDesign = ! empty($customParts) ? implode(' · ', $customParts) : null;

        $key = $product->id.'_'.md5($size.'|'.$color.'|'.($customDesign ?? ''));

        $cart = $request->session()->get('cart', []);
        $existingQtyForProduct = collect($cart)
            ->where('product_id', $product->id)
            ->sum('quantity');

        if (($cart[$key]['quantity'] ?? 0) + $quantity > 20) {
            return back()->withErrors(['quantity' => 'Mỗi lựa chọn chỉ được đặt tối đa 20 đôi.']);
        }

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
                'color' => $color,
                'custom_design' => $customDesign,
                'price' => $product->finalPrice(),
                'quantity' => $quantity,
            ];
        }

        $request->session()->put('cart', $cart);

        return back()->with('success', "Đã thêm \"{$product->name}\" (Size {$size} · {$color}) vào giỏ hàng.");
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

            if (! $product?->status || ! in_array($cart[$key]['size'], $product->availableSizes(), true)) {
                return back()->with('error', 'Lựa chọn này đã ngừng bán. Hãy xóa khỏi giỏ hàng.');
            }

            if ($product->stock < ($otherSizesQty + (int) $validated['quantity'])) {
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
