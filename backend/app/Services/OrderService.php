<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Tạo đơn hàng mới trong transaction: khóa kho, kiểm tra & trừ tồn kho, áp mã giảm giá.
     *
     * @param  array<string, mixed>  $orderData
     * @param  array<int, array{product_id: int, size?: string|null, quantity: int}>  $items
     */
    public function createOrder(array $orderData, array $items, ?string $couponCode = null, ?int $couponId = null): Order
    {
        return DB::transaction(function () use ($orderData, $items, $couponCode, $couponId): Order {
            $productIds = collect($items)->pluck('product_id')->unique()->all();
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $requestedTotals = [];
            foreach ($items as $item) {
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
                        'items' => ["Sản phẩm \"{$name}\" chỉ còn {$available} đôi trong kho."],
                    ]);
                }
            }

            $subtotal = 0.0;
            $detailPayloads = [];

            foreach ($items as $item) {
                /** @var Product $product */
                $product = $products->get($item['product_id']);
                if (! $product->status || (isset($item['size']) && ! in_array($item['size'], $product->availableSizes(), true))) {
                    throw ValidationException::withMessages(['items' => 'Sản phẩm hoặc size đã chọn không còn được bán.']);
                }
                $price = $product->finalPrice();
                $quantity = (int) $item['quantity'];
                $lineTotal = $price * $quantity;
                $subtotal += $lineTotal;

                $detailPayloads[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'size' => $item['size'] ?? null,
                    'color' => $item['color'] ?? null,
                    'custom_design' => $item['custom_design'] ?? null,
                    'price' => $price,
                    'quantity' => $quantity,
                    'total' => $lineTotal,
                ];
            }

            $coupon = null;
            if ($couponId !== null) {
                $coupon = Coupon::query()->lockForUpdate()->find($couponId);
            } elseif (! empty($couponCode)) {
                $coupon = Coupon::query()->lockForUpdate()->where('code', strtoupper(trim($couponCode)))->first();
            }

            $discount = 0.0;
            if ($coupon !== null) {
                if (! $coupon->isUsable($subtotal)) {
                    throw ValidationException::withMessages([
                        'coupon_code' => ['Mã giảm giá không hợp lệ, đã hết hạn hoặc chưa đủ giá trị đơn hàng tối thiểu.'],
                    ]);
                }

                $discount = $coupon->calculateDiscount($subtotal);
                $coupon->increment('used_count');
            } elseif (! empty($couponCode)) {
                throw ValidationException::withMessages([
                    'coupon_code' => ['Mã giảm giá không tồn tại.'],
                ]);
            }

            foreach ($requestedTotals as $pid => $totalQty) {
                /** @var Product $product */
                $product = $products->get($pid);
                $product->decrement('stock', $totalQty);
            }

            $shippingFee = ($orderData['storefront'] ?? false)
                ? ($subtotal >= 1500000 ? 0.0 : 30000.0)
                : (float) ($orderData['shipping_fee'] ?? 0);
            $total = max(0, $subtotal - $discount + $shippingFee);

            $order = Order::create([
                'code' => 'SNK'.now()->format('Ymd').strtoupper(Str::random(6)),
                'customer_id' => $orderData['customer_id'],
                'coupon_id' => $coupon?->id,
                'shipping_name' => $orderData['shipping_name'],
                'shipping_phone' => $orderData['shipping_phone'],
                'shipping_address' => $orderData['shipping_address'],
                'note' => $orderData['note'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'payment_method' => $orderData['payment_method'] ?? 'cod',
                'payment_status' => $orderData['payment_status'] ?? 'unpaid',
                'status' => $orderData['status'] ?? 'pending',
            ]);

            $order->details()->createMany($detailPayloads);

            return $order;
        });
    }

    /**
     * Hoàn lại tồn kho sản phẩm và lượt sử dụng coupon khi đơn hàng bị hủy hoặc xóa.
     */
    public function restoreInventoryAndCoupon(Order $order): void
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
