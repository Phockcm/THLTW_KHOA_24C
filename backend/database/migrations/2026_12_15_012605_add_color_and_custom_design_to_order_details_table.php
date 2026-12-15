<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_details', function (Blueprint $table): void {
            $table->string('color', 60)->nullable()->after('size');
            $table->string('custom_design', 255)->nullable()->after('color');
            // Đảm bảo order_id có index riêng trước khi gỡ unique cũ để hỗ trợ nhiều màu / thiết kế riêng
            $table->index('order_id', 'order_details_order_id_idx');
            $table->dropUnique(['order_id', 'product_id', 'size']);
        });
    }

    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table): void {
            $table->unique(['order_id', 'product_id', 'size']);
            $table->dropIndex('order_details_order_id_idx');
            $table->dropColumn(['color', 'custom_design']);
        });
    }
};
