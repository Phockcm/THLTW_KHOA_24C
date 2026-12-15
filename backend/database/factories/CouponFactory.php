<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Coupon>
 */
class CouponFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper(Str::random(8)),
            'description' => 'Mã ưu đãi giảm giá trực tiếp khi thanh toán đơn hàng.',
            'type' => 'fixed',
            'value' => 50000,
            'min_order_amount' => 0,
            'max_discount' => null,
            'usage_limit' => 100,
            'used_count' => 0,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addMonth(),
            'status' => true,
        ];
    }

    public function percent(int $percent = 10, ?int $maxDiscount = null): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'percent',
            'value' => $percent,
            'max_discount' => $maxDiscount,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'starts_at' => now()->subMonths(2),
            'expires_at' => now()->subDay(),
        ]);
    }
}
