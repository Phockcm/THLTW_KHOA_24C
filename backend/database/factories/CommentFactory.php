<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * @var array<int, string>
     */
    private array $vietnameseReviews = [
        'Giày đi rất êm chân, form chuẩn size, giao hàng nhanh!',
        'Chất liệu vải và đế rất chắc chắn, mang chạy bộ cực kỳ thoải mái.',
        'Màu bên ngoài đẹp hơn ảnh, đóng gói hộp cẩn thận, rất đáng tiền.',
        'Đế bám sân tốt, đi cả ngày không bị đau gót chân.',
        'Shop tư vấn chọn size rất nhiệt tình, sẽ ủng hộ thêm lần sau.',
        'Thiết kế trẻ trung năng động, phối đồ đi học hay đi chơi đều hợp.',
        'Giày nhẹ bất ngờ, thoáng khí, chạy 5km thấy cực kỳ ổn.',
        'Đường may tỉ mỉ, không có keo thừa, chuẩn hàng chính hãng.',
        'Giao hàng đúng hẹn, kiểm tra hàng kỹ trước khi thanh toán rất yên tâm.',
        'Form giày ôm chân vừa vặn, đệm lót mềm, mang rất thích.',
    ];

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'user_id' => User::factory(),
            'parent_id' => null,
            'content' => fake()->randomElement($this->vietnameseReviews),
            'rating' => fake()->numberBetween(4, 5),
            'status' => true,
        ];
    }
}
