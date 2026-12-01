<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Mã đơn hàng, VD: SNK20261201XXXX
            // Không cho xoá khách hàng khi đã có đơn hàng (giữ lịch sử)
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            // Xoá coupon thì đơn hàng cũ vẫn giữ, chỉ set null
            $table->foreignId('coupon_id')->nullable()->constrained('coupons')->nullOnDelete();

            // Thông tin giao hàng (snapshot tại thời điểm đặt)
            $table->string('shipping_name');
            $table->string('shipping_phone', 20);
            $table->string('shipping_address');
            $table->text('note')->nullable();

            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('shipping_fee', 12, 2)->default(0);
            $table->decimal('total', 12, 2);

            $table->enum('payment_method', ['cod', 'bank_transfer', 'vnpay', 'momo'])->default('cod');
            $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])->default('unpaid');
            $table->enum('status', ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
