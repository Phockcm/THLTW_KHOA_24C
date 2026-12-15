<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(public OrderService $orderService) {}

    public function index(Request $request): View|RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Giỏ hàng đang trống. Hãy chọn sản phẩm trước khi thanh toán.');
        }

        $subtotal = collect($cart)->sum(fn (array $item) => $item['price'] * $item['quantity']);
        $shippingFee = $subtotal >= 1500000 ? 0 : 30000;
        $customer = $request->user()?->customer;

        return view('pages.checkout', [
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

            $cartSubtotal = collect($cart)->sum(fn (array $item) => $item['price'] * $item['quantity']);
            $shippingFee = $cartSubtotal >= 1500000 ? 0.0 : 30000.0;

            $items = collect($cart)->map(fn (array $item) => [
                'product_id' => (int) $item['product_id'],
                'size' => $item['size'] ?? null,
                'color' => $item['color'] ?? null,
                'custom_design' => $item['custom_design'] ?? null,
                'quantity' => (int) $item['quantity'],
            ])->values()->all();

            return $this->orderService->createOrder(
                orderData: [
                    'customer_id' => $customer->id,
                    'shipping_name' => $validated['shipping_name'],
                    'shipping_phone' => $validated['shipping_phone'],
                    'shipping_address' => trim($validated['shipping_address'].(! empty($validated['city']) ? ', '.$validated['city'] : '')),
                    'note' => $validated['note'] ?? null,
                    'shipping_fee' => $shippingFee,
                    'payment_method' => $validated['payment_method'],
                ],
                items: $items,
                couponCode: $validated['coupon_code'] ?? null,
            );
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

        return view('pages.order-success', ['order' => $order]);
    }
}
