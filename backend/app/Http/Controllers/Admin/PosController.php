<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PosController extends Controller
{
    public function __construct(public OrderService $orderService) {}

    public function index(): View
    {
        $products = Product::query()
            ->with(['brand', 'category'])
            ->where('status', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        $customers = Customer::query()
            ->orderBy('full_name')
            ->take(100)
            ->get();

        $coupons = Coupon::query()
            ->where('status', true)
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->get();

        return view('admin.pos.index', [
            'products' => $products,
            'customers' => $customers,
            'coupons' => $coupons,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['required', Rule::in(['cod', 'bank_transfer', 'vnpay', 'momo'])],
            'note' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.size' => ['nullable', 'string', 'max:20'],
            'items.*.color' => ['nullable', 'string', 'max:60'],
            'items.*.custom_design' => ['nullable', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $order = DB::transaction(function () use ($validated, $request): Order {
            if (! empty($validated['customer_id'])) {
                $customer = Customer::query()->findOrFail($validated['customer_id']);
            } else {
                $customer = Customer::create([
                    'user_id' => null,
                    'full_name' => $validated['customer_name'] ?: 'Khách hàng',
                    'phone' => $validated['customer_phone'] ?? '',
                    'address' => 'Mua trực tiếp tại cửa hàng Sneaker Zone',
                ]);
            }

            $cashierNote = trim('Bán tại quầy bởi '.$request->user()->name.(! empty($validated['note']) ? ' · '.$validated['note'] : ''));

            return $this->orderService->createOrder(
                orderData: [
                    'customer_id' => $customer->id,
                    'shipping_name' => $customer->full_name,
                    'shipping_phone' => $customer->phone,
                    'shipping_address' => 'Mua trực tiếp tại cửa hàng Sneaker Zone',
                    'note' => $cashierNote,
                    'shipping_fee' => 0,
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => 'paid',
                    'status' => 'completed',
                ],
                items: $validated['items'],
                couponCode: $validated['coupon_code'] ?? null,
            );
        });

        return redirect()
            ->route('admin.pos.receipt', $order->code)
            ->with('success', "Thanh toán tại quầy thành công! Mã hóa đơn: {$order->code}");
    }

    public function receipt(string $code): View
    {
        $order = Order::query()
            ->with(['customer', 'coupon', 'details'])
            ->where('code', $code)
            ->firstOrFail();

        return view('admin.pos.receipt', ['order' => $order]);
    }
}
