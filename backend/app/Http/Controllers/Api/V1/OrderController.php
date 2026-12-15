<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreOrderRequest;
use App\Http\Requests\Api\V1\UpdateOrderRequest;
use App\Http\Resources\Api\V1\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(public OrderService $orderService) {}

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

        $order = $this->orderService->createOrder(
            orderData: $validated,
            items: $validated['items'],
            couponCode: $validated['coupon_code'] ?? null,
            couponId: isset($validated['coupon_id']) ? (int) $validated['coupon_id'] : null,
        );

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
                $this->orderService->restoreInventoryAndCoupon($order);
            }

            $order->update($validated);
        });

        return new OrderResource($order->fresh()->load(['customer', 'coupon', 'details']));
    }

    public function destroy(Order $order): JsonResponse
    {
        DB::transaction(function () use ($order): void {
            if ($order->status !== 'cancelled') {
                $this->orderService->restoreInventoryAndCoupon($order);
            }

            $order->delete();
        });

        return response()->json(['message' => 'Đã xóa đơn hàng.']);
    }
}
