<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreOrderDetailRequest;
use App\Http\Requests\Api\V1\UpdateOrderDetailRequest;
use App\Http\Resources\Api\V1\OrderDetailResource;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderDetailController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = OrderDetail::query()
            ->with('product')
            ->latest('id');

        if ($request->filled('order_id')) {
            $query->where('order_id', $request->integer('order_id'));
        }

        return OrderDetailResource::collection($query->paginate($request->integer('per_page', 15)));
    }

    public function store(StoreOrderDetailRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $detail = DB::transaction(function () use ($validated): OrderDetail {
            $order = Order::query()->findOrFail($validated['order_id']);
            $product = Product::query()->lockForUpdate()->findOrFail($validated['product_id']);
            $quantity = (int) $validated['quantity'];

            if ($order->status !== 'cancelled') {
                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => ["Sản phẩm \"{$product->name}\" chỉ còn {$product->stock} đôi trong kho."],
                    ]);
                }
                $product->decrement('stock', $quantity);
            }

            $price = $product->finalPrice();

            $detail = $order->details()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'size' => $validated['size'] ?? null,
                'price' => $price,
                'quantity' => $quantity,
                'total' => $price * $quantity,
            ]);

            $this->recalculateOrderTotals($order);

            return $detail;
        });

        return (new OrderDetailResource($detail->load('product')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(OrderDetail $orderDetail): OrderDetailResource
    {
        return new OrderDetailResource($orderDetail->load('product'));
    }

    public function update(UpdateOrderDetailRequest $request, OrderDetail $orderDetail): OrderDetailResource
    {
        $validated = $request->validated();

        DB::transaction(function () use ($orderDetail, $validated): void {
            $order = $orderDetail->order;
            $price = array_key_exists('price', $validated) ? (float) $validated['price'] : (float) $orderDetail->price;
            $newQuantity = array_key_exists('quantity', $validated) ? (int) $validated['quantity'] : (int) $orderDetail->quantity;
            $diff = $newQuantity - (int) $orderDetail->quantity;

            if ($diff !== 0 && $order->status !== 'cancelled') {
                $product = Product::withTrashed()->lockForUpdate()->find($orderDetail->product_id);
                if ($product !== null) {
                    if ($diff > 0) {
                        if ($product->stock < $diff) {
                            throw ValidationException::withMessages([
                                'quantity' => ["Sản phẩm \"{$product->name}\" chỉ còn {$product->stock} đôi trong kho."],
                            ]);
                        }
                        $product->decrement('stock', $diff);
                    } else {
                        $product->increment('stock', abs($diff));
                    }
                }
            }

            $orderDetail->update([
                ...$validated,
                'price' => $price,
                'quantity' => $newQuantity,
                'total' => $price * $newQuantity,
            ]);

            $this->recalculateOrderTotals($order);
        });

        return new OrderDetailResource($orderDetail->fresh()->load('product'));
    }

    public function destroy(OrderDetail $orderDetail): JsonResponse
    {
        DB::transaction(function () use ($orderDetail): void {
            $order = $orderDetail->order;

            if ($order->status !== 'cancelled') {
                Product::withTrashed()
                    ->where('id', $orderDetail->product_id)
                    ->increment('stock', $orderDetail->quantity);
            }

            $orderDetail->delete();
            $this->recalculateOrderTotals($order);
        });

        return response()->json(['message' => 'Đã xóa chi tiết đơn hàng.']);
    }

    private function recalculateOrderTotals(Order $order): void
    {
        $subtotal = (float) $order->details()->sum('total');
        $total = max(0, $subtotal - (float) $order->discount + (float) $order->shipping_fee);

        $order->update([
            'subtotal' => $subtotal,
            'total' => $total,
        ]);
    }
}
