<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreOrderRequest;
use App\Http\Requests\Api\V1\UpdateOrderRequest;
use App\Http\Resources\Api\V1\OrderResource;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Order::query()
            ->with(['customer', 'coupon', 'details'])
            ->latest('id');

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', (string) $request->input('payment_status'));
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->integer('customer_id'));
        }

        if ($request->filled('search')) {
            $search = (string) $request->input('search');
            $query->where('code', 'like', "%{$search}%");
        }

        return OrderResource::collection($query->paginate($request->integer('per_page', 15)));
    }

    /**
     * Danh sách đơn hàng của chính khách hàng đang đăng nhập.
     */
    public function myOrders(Request $request): AnonymousResourceCollection
    {
        $customerId = $request->user()->customer?->id;

        if ($customerId === null) {
            return OrderResource::collection(collect());
        }

        $orders = Order::query()
            ->with(['coupon', 'details'])
            ->where('customer_id', $customerId)
            ->latest('id')
            ->paginate($request->integer('per_page', 15));

        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $order = DB::transaction(function () use ($validated): Order {
            $productIds = collect($validated['items'])->pluck('product_id')->unique()->all();
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0.0;
            $detailPayloads = [];
            $requestedTotals = [];

            foreach ($validated['items'] as $item) {
                $pid = (int) $item['product_id'];
                $requestedTotals[$pid] = ($requestedTotals[$pid] ?? 0) + (int) $item['quantity'];
            }

            foreach ($requestedTotals as $pid => $totalQty) {
                /** @var Product $product */
                $product = $products->get($pid);
                if ($product->stock < $totalQty) {
                    throw ValidationException::withMessages([
                        'items' => ["Sản phẩm \"{$product->name}\" chỉ còn {$product->stock} đôi trong kho."],
                    ]);
                }
            }

            foreach ($validated['items'] as $item) {
                /** @var Product $product */
                $product = $products->get($item['product_id']);
                $price = $product->finalPrice();
                $quantity = (int) $item['quantity'];
                $lineTotal = $price * $quantity;
                $subtotal += $lineTotal;

                $detailPayloads[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'size' => $item['size'] ?? null,
                    'price' => $price,
                    'quantity' => $quantity,
                    'total' => $lineTotal,
                ];
            }

            $coupon = null;
            if (! empty($validated['coupon_id'])) {
                $coupon = Coupon::query()->lockForUpdate()->find($validated['coupon_id']);
            } elseif (! empty($validated['coupon_code'])) {
                $coupon = Coupon::query()->lockForUpdate()->where('code', strtoupper($validated['coupon_code']))->first();
            }

            $discount = 0.0;
            if ($coupon !== null) {
                if (! $coupon->isUsable($subtotal)) {
                    throw ValidationException::withMessages([
                        'coupon_code' => ['Mã giảm giá không hợp lệ hoặc không đủ điều kiện áp dụng.'],
                    ]);
                }

                $discount = $coupon->calculateDiscount($subtotal);
                $coupon->increment('used_count');
            }

            foreach ($requestedTotals as $pid => $totalQty) {
                /** @var Product $product */
                $product = $products->get($pid);
                $product->decrement('stock', $totalQty);
            }

            $shippingFee = (float) ($validated['shipping_fee'] ?? 0);
            $total = max(0, $subtotal - $discount + $shippingFee);

            $order = Order::create([
                'code' => 'SNK'.now()->format('Ymd').strtoupper(Str::random(6)),
                'customer_id' => $validated['customer_id'],
                'coupon_id' => $coupon?->id,
                'shipping_name' => $validated['shipping_name'],
                'shipping_phone' => $validated['shipping_phone'],
                'shipping_address' => $validated['shipping_address'],
                'note' => $validated['note'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'payment_method' => $validated['payment_method'] ?? 'cod',
                'payment_status' => 'unpaid',
                'status' => 'pending',
            ]);

            $order->details()->createMany($detailPayloads);

            return $order;
        });

        return (new OrderResource($order->load(['customer', 'coupon', 'details'])))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Order $order): OrderResource
    {
        return new OrderResource($order->load(['customer', 'coupon', 'details.product']));
    }

    public function update(UpdateOrderRequest $request, Order $order): OrderResource
    {
        $validated = $request->validated();

        DB::transaction(function () use ($order, $validated): void {
            $wasCancelled = $order->status === 'cancelled';
            $willCancel = ($validated['status'] ?? $order->status) === 'cancelled';

            if (array_key_exists('shipping_fee', $validated)) {
                $shippingFee = (float) $validated['shipping_fee'];
                $validated['total'] = max(0, (float) $order->subtotal - (float) $order->discount + $shippingFee);
            }

            if (! $wasCancelled && $willCancel) {
                $this->restoreInventoryAndCoupon($order);
            }

            $order->update($validated);
        });

        return new OrderResource($order->fresh()->load(['customer', 'coupon', 'details']));
    }

    public function destroy(Order $order): JsonResponse
    {
        DB::transaction(function () use ($order): void {
            if ($order->status !== 'cancelled') {
                $this->restoreInventoryAndCoupon($order);
            }

            $order->delete();
        });

        return response()->json(['message' => 'Đã xóa đơn hàng.']);
    }

    private function restoreInventoryAndCoupon(Order $order): void
    {
        $order->loadMissing('details');

        foreach ($order->details as $detail) {
            Product::withTrashed()
                ->where('id', $detail->product_id)
                ->increment('stock', $detail->quantity);
        }

        if ($order->coupon_id !== null) {
            Coupon::query()
                ->where('id', $order->coupon_id)
                ->where('used_count', '>', 0)
                ->decrement('used_count');
        }
    }
}
