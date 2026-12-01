<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            // Xoá đơn hàng thì xoá luôn chi tiết
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            // Không cho xoá cứng sản phẩm đã từng bán (products dùng soft delete)
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            // Snapshot tên / giá tại thời điểm mua, tránh sai lệch khi sản phẩm đổi giá
            $table->string('product_name');
            $table->string('size')->nullable();
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('total', 12, 2);
            $table->timestamps();

            $table->unique(['order_id', 'product_id', 'size']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
