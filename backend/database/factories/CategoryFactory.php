<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Danh mục '.fake()->unique()->numberBetween(100, 9999);

        return [
            'parent_id' => null,
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => 'Bộ sưu tập giày thể thao chính hãng đa dạng mẫu mã và kích cỡ.',
            'sort_order' => 0,
            'status' => true,
        ];
    }
}
