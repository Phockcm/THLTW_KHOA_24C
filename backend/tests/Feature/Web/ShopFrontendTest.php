<?php

namespace Tests\Feature\Web;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopFrontendTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_storefront_pages_render_without_errors(): void
    {
        $category = Category::factory()->create(['name' => 'Giày chạy bộ', 'slug' => 'giay-chay-bo']);
        $brand = Brand::factory()->create(['name' => 'Nike', 'slug' => 'nike']);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Nike Pegasus 41',
            'slug' => 'nike-pegasus-41',
        ]);

        $this->get(route('home'))->assertOk()->assertSee('Sneaker Zone');
        $this->get(route('shop.index'))->assertOk()->assertSee('Nike Pegasus 41');
        $this->get(route('shop.index', ['category' => 'giay-chay-bo', 'brand' => 'nike']))->assertOk()->assertSee('Nike Pegasus 41');
        $this->get(route('shop.show', $product->slug))->assertOk()->assertSee('Nike Pegasus 41');
        $this->get(route('cart.index'))->assertOk();
        $this->get(route('contact'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_cart_rejects_unavailable_sizes_and_hidden_products(): void
    {
        $product = Product::factory()->create(['size' => '38, 39', 'stock' => 30]);
        $this->post(route('cart.add'), ['product_id' => $product->id, 'size' => '40'])
            ->assertSessionHasErrors(['size' => 'Size đã chọn không có trong danh sách của sản phẩm.'])
            ->assertSessionMissing('cart');

        $product->update(['status' => false]);
        $this->get(route('shop.show', $product->slug))->assertNotFound();
        $this->post(route('cart.add'), ['product_id' => $product->id, 'size' => '39'])
            ->assertNotFound()->assertSessionMissing('cart');
    }

    public function test_repeated_additions_cannot_exceed_the_per_item_limit(): void
    {
        $product = Product::factory()->create(['size' => '38, 39', 'stock' => 30]);
        $item = ['product_id' => $product->id, 'size' => '39'];
        $this->post(route('cart.add'), $item + ['quantity' => 20])->assertSessionHasNoErrors();
        $this->post(route('cart.add'), $item)->assertSessionHasErrors('quantity');
        $this->assertSame(20, collect(session('cart'))->sum('quantity'));
    }

    public function test_checkout_shows_only_configured_payment_methods(): void
    {
        $product = Product::factory()->create(['size' => '41', 'stock' => 2]);
        $this->post(route('cart.add'), ['product_id' => $product->id, 'size' => '41']);
        config(['services.storefront_bank_qr' => false]);
        $this->get(route('checkout.index'))->assertOk()->assertDontSee('bank_transfer')->assertDontSee('vnpay')->assertDontSee('momo');
        $this->post(route('checkout.store'), ['payment_method' => 'bank_transfer'])->assertSessionHasErrors('payment_method');
        config(['services.storefront_bank_qr' => true]);
        $this->get(route('checkout.index'))->assertOk()->assertSee('bank_transfer')->assertDontSee('vietcombank-qr.jpg');
    }

    public function test_cart_and_checkout_with_coupon_flow(): void
    {
        $product = Product::factory()->create(['price' => 1000000, 'sale_price' => null]);
        $coupon = Coupon::factory()->create(['code' => 'SALE50K', 'type' => 'fixed', 'value' => 50000]);

        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'size' => '41',
            'quantity' => 2,
        ])->assertRedirect();

        $this->get(route('cart.index'))->assertOk()->assertSee($product->name);
        $this->get(route('checkout.index'))->assertOk();

        $response = $this->post(route('checkout.store'), [
            'shipping_name' => 'Nguyễn Văn A',
            'shipping_phone' => '0901234567',
            'shipping_email' => 'a@example.com',
            'shipping_address' => '123 Lê Lợi',
            'city' => 'TP. Hồ Chí Minh',
            'coupon_code' => 'SALE50K',
            'payment_method' => 'cod',
        ]);

        $order = Order::query()->first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('checkout.success', $order->code));
        $this->assertSame('1950000.00', $order->total);
        $this->assertSame(1, $coupon->fresh()->used_count);
        $this->assertDatabaseCount('order_details', 1);

        $this->get(route('checkout.success', $order->code))->assertOk()->assertSee($order->code);
    }

    public function test_authenticated_user_can_comment_and_manage_account(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)
            ->post(route('shop.comments.store', $product->slug), [
                'rating' => 5,
                'content' => 'Giày đẹp, form chuẩn!',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 5,
        ]);

        $this->actingAs($user)->get(route('account.index'))->assertOk()->assertSee($user->name);

        $this->actingAs($user)
            ->patch(route('account.profile.update'), [
                'name' => 'Khách Hàng VIP',
                'email' => $user->email,
            ])
            ->assertRedirect();

        $this->assertSame('Khách Hàng VIP', $user->fresh()->name);
    }
}
