<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShopSeeder extends Seeder
{
    /**
     * Seed dữ liệu mẫu cho shop giày thể thao.
     */
    public function run(): void
    {
        $categories = collect([
            'Giày chạy bộ', 'Giày bóng rổ', 'Giày bóng đá', 'Sneaker lifestyle', 'Giày tennis', 'Dép & sandal', 'Giày tập gym',
        ])->map(fn (string $name, int $index) => Category::create([
            'name' => $name,
            'slug' => Str::slug($name),
            'sort_order' => $index,
        ]));

        $brands = collect([
            ['Nike', 'Mỹ'], ['Adidas', 'Đức'], ['Puma', 'Đức'], ['New Balance', 'Mỹ'],
            ['Converse', 'Mỹ'], ['Asics', 'Nhật Bản'], ['Vans', 'Mỹ'], ['Biti\'s', 'Việt Nam'],
        ])->map(fn (array $brand) => Brand::create([
            'name' => $brand[0],
            'slug' => Str::slug($brand[0]),
            'country' => $brand[1],
        ]));

        $catalog = json_decode(file_get_contents(database_path('seeders/products.json')), true, flags: JSON_THROW_ON_ERROR);
        $categoryIds = $categories->pluck('id', 'slug');
        $brandIds = $brands->pluck('id', 'slug');

        foreach ($catalog as &$item) {
            $item['category_id'] = $categoryIds[$item['category']];
            $item['brand_id'] = $brandIds[$item['brand']];
            unset($item['category'], $item['brand']);
        }
        unset($item);

        $products = Product::factory()->forEachSequence(...$catalog)->create();

        Coupon::factory()->create(['code' => 'WELCOME50K', 'description' => 'Giảm 50.000đ cho đơn hàng đầu tiên']);
        Coupon::factory()->percent(10, 200000)->create(['code' => 'SALE10', 'description' => 'Giảm 10% (tối đa 200.000đ) cho đơn từ 1.000.000đ', 'min_order_amount' => 1000000]);
        Coupon::factory()->expired()->create(['code' => 'BLACKFRIDAY', 'description' => 'Chương trình ưu đãi Black Friday (đã hết hạn)']);

        $customers = Customer::factory(10)->create();
        Customer::factory(3)->guest()->create();

        Comment::factory(60)
            ->recycle($products)
            ->recycle($customers->pluck('user'))
            ->create();

        Order::factory(15)
            ->recycle($customers)
            ->create()
            ->each(function (Order $order) use ($products): void {
                $subtotal = 0;

                foreach ($products->random(fake()->numberBetween(1, 3)) as $product) {
                    $quantity = fake()->numberBetween(1, 2);
                    $price = $product->finalPrice();
                    $subtotal += $price * $quantity;

                    $order->details()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'size' => (string) fake()->numberBetween(38, 43),
                        'price' => $price,
                        'quantity' => $quantity,
                        'total' => $price * $quantity,
                    ]);
                }

                $order->update([
                    'subtotal' => $subtotal,
                    'total' => $subtotal + $order->shipping_fee - $order->discount,
                ]);
            });
    }
}
