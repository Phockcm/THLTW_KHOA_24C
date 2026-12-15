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
     * @var array<int, string>
     */
    private static array $models = [
        'Giày chạy bộ Air Zoom Pegasus',
        'Giày chạy bộ Ultraboost Light',
        'Giày chạy bộ Velocity Nitro',
        'Giày thể thao Fresh Foam 1080',
        'Giày chạy bộ Gel-Kayano',
        'Giày bóng rổ Court Vision Pro',
        'Giày bóng rổ Harden Stepback',
        'Giày bóng đá Predator Edge',
        'Giày bóng đá Mercurial Vapor',
        'Giày sneaker Air Force 1 Classic',
        'Giày sneaker Samba OG',
        'Giày sneaker New Balance 574',
        'Giày sneaker Chuck 70 Cổ Thấp',
        'Giày sneaker Old Skool Đường Phố',
        'Giày thể thao Hunter X LiteDash',
        'Giày tennis Court FF Tốc Độ',
        'Giày chạy địa hình Trail Grip',
        'Giày tập gym Metcon Ổn Định',
        'Giày sneaker Retro Suede',
        'Dép thể thao Slide Đệm Êm',
    ];

    /**
     * @var array<int, string>
     */
    private static array $editions = [
        'Bản Tiêu Chuẩn',
        'Bản Pro',
        'Bản Lite',
        'Bản 2026',
        'Bản Đặc Biệt',
        'Bản Đế Carbon',
        'Bản Thoáng Khí',
        'Bản Chống Trượt',
    ];

    /**
     * @var array<int, string>
     */
    private static array $shortDescriptions = [
        'Đệm đế đàn hồi êm ái, thân giày lưới thoáng khí, phù hợp chạy bộ và mang hằng ngày.',
        'Thiết kế thể thao năng động, form ôm chân chắc chắn, đế cao su bám sàn vượt trội.',
        'Trọng lượng siêu nhẹ giúp bứt tốc linh hoạt, hạn chế mỏi gót khi vận động cường độ cao.',
        'Phong cách hiện đại dễ phối đồ đi học, đi làm và tập luyện thể thao.',
        'Chất liệu bền bỉ, đường may tỉ mỉ chuẩn chính hãng, đi êm ngay từ lần mang đầu tiên.',
    ];

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $counter = 1;
        $baseName = self::$models[($counter - 1) % count(self::$models)];
        $edition = self::$editions[(int) floor(($counter - 1) / count(self::$models)) % count(self::$editions)];
        $name = "{$baseName} {$edition} #{$counter}";
        $counter++;

        $price = fake()->numberBetween(9, 45) * 100000;

        return [
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'sku' => 'SZ-'.strtoupper(Str::random(6)),
            'short_description' => fake()->randomElement(self::$shortDescriptions),
            'description' => "Đặc điểm nổi bật:\n- Thân giày làm từ vải lưới kỹ thuật kết hợp da tổng hợp cao cấp, thoáng khí suốt cả ngày.\n- Bộ đệm giữa đàn hồi tốt, hấp thụ xung lực hiệu quả khi chạy bộ hoặc di chuyển nhiều.\n- Đế ngoài cao su nguyên khối chống mài mòn và bám đường ổn định trên nhiều bề mặt.\n\nHướng dẫn bảo quản: Vệ sinh bằng khăn ẩm mềm, tránh phơi trực tiếp dưới nắng gắt.",
            'price' => $price,
            'sale_price' => fake()->boolean(35) ? round($price * 0.85, -4) : null,
            'stock' => fake()->numberBetween(8, 60),
            'gender' => fake()->randomElement(['nam', 'nữ', 'unisex']),
            'color' => fake()->randomElement(['Đen', 'Trắng', 'Xám', 'Đỏ', 'Xanh rêu', 'Xanh navy']),
            'size' => '38,39,40,41,42,43',
            'is_featured' => fake()->boolean(25),
            'status' => true,
        ];
    }
}
