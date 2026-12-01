<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(10, 80) * 100000;
        $shippingFee = 30000;

        return [
            'code' => 'SNK'.now()->format('Ymd').strtoupper(Str::random(6)),
            'customer_id' => Customer::factory(),
            'coupon_id' => null,
            'shipping_name' => fake()->name(),
            'shipping_phone' => fake()->numerify('09########'),
            'shipping_address' => fake()->address(),
            'note' => null,
            'subtotal' => $subtotal,
            'discount' => 0,
            'shipping_fee' => $shippingFee,
            'total' => $subtotal + $shippingFee,
            'payment_method' => fake()->randomElement(['cod', 'bank_transfer', 'vnpay', 'momo']),
            'payment_status' => 'unpaid',
            'status' => fake()->randomElement(['pending', 'confirmed', 'shipping', 'completed', 'cancelled']),
        ];
    }
}
