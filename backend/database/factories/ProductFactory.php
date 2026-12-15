<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Giày '.Str::title(fake()->unique()->words(3, true));
        $price = fake()->numberBetween(8, 60) * 100000;

        return [
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'sku' => strtoupper(Str::random(8)),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraphs(3, true),
            'price' => $price,
            'sale_price' => fake()->boolean(30) ? $price * 0.85 : null,
            'stock' => fake()->numberBetween(0, 100),
            'gender' => fake()->randomElement(['nam', 'nữ', 'unisex']),
            'color' => fake()->randomElement(['Đen', 'Trắng', 'Xám', 'Đỏ', 'Xanh navy']),
            'size' => '38,39,40,41,42,43',
            'is_featured' => fake()->boolean(20),
            'status' => true,
        ];
    }
}
