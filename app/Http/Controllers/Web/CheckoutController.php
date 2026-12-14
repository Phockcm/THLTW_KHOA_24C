<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Giỏ hàng đang trống. Hãy chọn sản phẩm trước khi thanh toán.');
        }

        $subtotal = collect($cart)->sum(fn (array $item) => $item['price'] * $item['quantity']);
        $shippingFee = $subtotal >= 1500000 ? 0 : 30000;
        $customer = $request->user()?->customer;

        return view('shop.checkout', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'shippingFee' => $shippingFee,
            'customer' => $customer,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Giỏ hàng đang trống.');
        }

        $validated = $request->validate([
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_phone' => ['required', 'string', 'max:20'],
            'shipping_email' => ['nullable', 'email', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:1000'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['required', Rule::in(['cod', 'bank_transfer', 'vnpay', 'momo'])],
        ]);

        $order = DB::transaction(function () use ($request, $validated, $cart): Order {
            $productIds = collect($cart)->pluck('product_id')->unique()->all();
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $requestedTotals = [];
            foreach ($cart as $item) {
                $pid = (int) $item['product_id'];
                $requestedTotals[$pid] = ($requestedTotals[$pid] ?? 0) + (int) $item['quantity'];
            }

            foreach ($requestedTotals as $pid => $totalQty) {
                /** @var Product|null $product */
                $product = $products->get($pid);
                if ($product === null || $product->stock < $totalQty) {
                    $available = $product?->stock ?? 0;
                    $name = $product?->name ?? '#'.$pid;
                    throw ValidationException::withMessages([
                        'shipping_name' => ["Sản phẩm \"{$name}\" chỉ còn {$available} đôi trong kho."],
                    ]);
                }
            }

            $subtotal = 0.0;
            $details = [];

            foreach ($cart as $item) {
                /** @var Product $product */
                $product = $products->get($item['product_id']);
                $price = $product->finalPrice();
                $qty = (int) $item['quantity'];
                $lineTotal = $price * $qty;
                $subtotal += $lineTotal;

                $details[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'size' => $item['size'] ?? null,
                    'price' => $price,
                    'quantity' => $qty,
                    'total' => $lineTotal,
                ];
            }

            $coupon = null;
            if (! empty($validated['coupon_code'])) {
                $coupon = Coupon::query()
                    ->lockForUpdate()
                    ->where('code', strtoupper(trim($validated['coupon_code'])))
                    ->first();

                if ($coupon === null || ! $coupon->isUsable($subtotal)) {
                    throw ValidationException::withMessages([
                        'coupon_code' => ['Mã giảm giá không tồn tại, đã hết hạn hoặc chưa đủ giá trị đơn hàng tối thiểu.'],
                    ]);
                }
            }

            $user = $request->user();
            if ($user !== null) {
                $customer = Customer::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'full_name' => $validated['shipping_name'],
                        'email' => $validated['shipping_email'] ?? $user->email,
                        'phone' => $validated['shipping_phone'],
                        'address' => $validated['shipping_address'],
                        'city' => $validated['city'] ?? null,
                    ]
                );
            } else {
                $customer = Customer::create([
                    'user_id' => null,
                    'full_name' => $validated['shipping_name'],
                    'email' => $validated['shipping_email'] ?? null,
                    'phone' => $validated['shipping_phone'],
                    'address' => $validated['shipping_address'],
                    'city' => $validated['city'] ?? null,
                ]);
            }

            foreach ($requestedTotals as $pid => $totalQty) {
                /** @var Product $product */
                $product = $products->get($pid);
                $product->decrement('stock', $totalQty);
            }

            $discount = 0.0;
            if ($coupon !== null) {
                $discount = $coupon->calculateDiscount($subtotal);
                $coupon->increment('used_count');
            }

            $shippingFee = $subtotal >= 1500000 ? 0.0 : 30000.0;
            $total = max(0, $subtotal - $discount + $shippingFee);

            $order = Order::create([
                'code' => 'SNK'.now()->format('Ymd').strtoupper(Str::random(6)),
                'customer_id' => $customer->id,
                'coupon_id' => $coupon?->id,
                'shipping_name' => $validated['shipping_name'],
                'shipping_phone' => $validated['shipping_phone'],
                'shipping_address' => trim($validated['shipping_address'].(! empty($validated['city']) ? ', '.$validated['city'] : '')),
                'note' => $validated['note'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'unpaid',
                'status' => 'pending',
            ]);

            $order->details()->createMany($details);

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()
            ->route('checkout.success', $order->code)
            ->with('success', "Đặt hàng thành công! Mã đơn hàng của bạn là {$order->code}.");
    }

    public function success(string $code): View
    {
        $order = Order::query()
            ->with(['details', 'coupon'])
            ->where('code', $code)
            ->firstOrFail();

        return view('shop.order-success', ['order' => $order]);
    }
}
