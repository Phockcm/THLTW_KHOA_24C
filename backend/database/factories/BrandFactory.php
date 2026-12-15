<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Brand>
 */
class BrandFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Thương hiệu '.fake()->unique()->numberBetween(100, 9999);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'country' => fake()->randomElement(['Mỹ', 'Đức', 'Nhật Bản', 'Việt Nam', 'Anh']),
            'description' => 'Thương hiệu giày thể thao chính hãng được ưa chuộng toàn cầu.',
            'status' => true,
        ];
    }
}
