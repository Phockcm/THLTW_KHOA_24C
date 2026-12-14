<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SecurityInventoryAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_is_forbidden_from_admin_api_and_web_routes(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        Sanctum::actingAs($customer);

        $this->postJson(route('api.v1.categories.store'), ['name' => 'Test'])->assertForbidden();
        $this->getJson(route('api.v1.users.index'))->assertForbidden();
        $this->getJson(route('api.v1.orders.index'))->assertForbidden();

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_comment_ownership_is_enforced(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $comment = Comment::factory()->create(['user_id' => $owner->id]);

        Sanctum::actingAs($otherUser);
        $this->patchJson(route('api.v1.comments.update', $comment), ['content' => 'Hack'])->assertForbidden();
        $this->deleteJson(route('api.v1.comments.destroy', $comment))->assertForbidden();

        Sanctum::actingAs($owner);
        $this->patchJson(route('api.v1.comments.update', $comment), ['content' => 'Đã chỉnh sửa'])->assertOk();

        Sanctum::actingAs($admin);
        $this->deleteJson(route('api.v1.comments.destroy', $comment))->assertOk();
    }

    public function test_api_get_by_slug_and_code_and_my_orders(): void
    {
        $category = Category::factory()->create(['slug' => 'giay-chay-bo']);
        $brand = Brand::factory()->create(['slug' => 'nike']);
        $product = Product::factory()->create(['slug' => 'nike-zoom-x', 'category_id' => $category->id, 'brand_id' => $brand->id]);
        $coupon = Coupon::factory()->create(['code' => 'VIP2026']);

        $this->getJson(route('api.v1.categories.show-by-slug', 'giay-chay-bo'))->assertOk()->assertJsonPath('data.id', $category->id);
        $this->getJson(route('api.v1.brands.show-by-slug', 'nike'))->assertOk()->assertJsonPath('data.id', $brand->id);
        $this->getJson(route('api.v1.products.show-by-slug', 'nike-zoom-x'))->assertOk()->assertJsonPath('data.id', $product->id);

        $user = User::factory()->create();
        $customer = Customer::factory()->create(['user_id' => $user->id]);
        $order = Order::factory()->create(['customer_id' => $customer->id, 'code' => 'SNK2026TEST01']);

        Sanctum::actingAs($user);
        $this->getJson(route('api.v1.coupons.show-by-code', 'VIP2026'))->assertOk()->assertJsonPath('data.id', $coupon->id);
        $this->getJson(route('api.v1.orders.mine'))->assertOk()->assertJsonCount(1, 'data');

        Sanctum::actingAs(User::factory()->admin()->create());
        $this->getJson(route('api.v1.orders.show-by-code', 'SNK2026TEST01'))->assertOk()->assertJsonPath('data.id', $order->id);
    }

    public function test_order_deducts_stock_blocks_oversell_and_restores_on_cancel(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['price' => 1000000, 'sale_price' => null, 'stock' => 5]);
        $coupon = Coupon::factory()->create(['code' => 'SAVE50', 'type' => 'fixed', 'value' => 50000, 'used_count' => 0]);

        // Oversell blocked
        $this->postJson(route('api.v1.orders.store'), [
            'customer_id' => $customer->id,
            'shipping_name' => 'A',
            'shipping_phone' => '0901234567',
            'shipping_address' => 'HCM',
            'items' => [['product_id' => $product->id, 'quantity' => 6]],
        ])->assertUnprocessable()->assertJsonValidationErrors('items');

        $this->assertSame(5, $product->fresh()->stock);

        // Valid order deducts stock and increments coupon
        $create = $this->postJson(route('api.v1.orders.store'), [
            'customer_id' => $customer->id,
            'coupon_code' => 'SAVE50',
            'shipping_name' => 'A',
            'shipping_phone' => '0901234567',
            'shipping_address' => 'HCM',
            'items' => [['product_id' => $product->id, 'size' => '41', 'quantity' => 2]],
        ])->assertCreated();

        $orderId = $create->json('data.id');
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertSame(1, $coupon->fresh()->used_count);

        // Cancel order restores stock and decrements coupon used_count
        $this->patchJson(route('api.v1.orders.update', $orderId), [
            'status' => 'cancelled',
        ])->assertOk();

        $this->assertSame(5, $product->fresh()->stock);
        $this->assertSame(0, $coupon->fresh()->used_count);
    }

    public function test_admin_panel_product_upload_and_order_cancel_restore_stock(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $brand = Brand::factory()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.products.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.catalog.index'))->assertOk();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Adidas Ultraboost 5',
            'sku' => 'UB5-001',
            'price' => 3500000,
            'stock' => 10,
            'status' => 1,
            'thumbnail_file' => UploadedFile::fake()->image('ub5.jpg', 600, 600),
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('sku', 'UB5-001')->firstOrFail();
        $this->assertNotNull($product->thumbnail);
        Storage::disk('public')->assertExists($product->thumbnail);

        // Create an order with 2 items and cancel via admin panel
        $order = Order::factory()->create(['status' => 'pending', 'payment_status' => 'unpaid']);
        $order->details()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'size' => '42',
            'price' => 3500000,
            'quantity' => 2,
            'total' => 7000000,
        ]);
        $product->decrement('stock', 2);
        $this->assertSame(8, $product->fresh()->stock);

        $this->actingAs($admin)->patch(route('admin.orders.status', $order), [
            'status' => 'cancelled',
            'payment_status' => 'refunded',
        ])->assertRedirect();

        $this->assertSame(10, $product->fresh()->stock);
    }
}
