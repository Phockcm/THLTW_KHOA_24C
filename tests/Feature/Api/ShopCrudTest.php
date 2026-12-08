<?php

namespace Tests\Feature\Api;

use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ShopCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_full_crud_and_restrict_delete(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $create = $this->postJson(route('api.v1.customers.store'), [
            'full_name' => 'Trần Văn B',
            'email' => 'b@example.com',
            'phone' => '0901234567',
            'address' => '123 Lê Lợi',
            'city' => 'TP. Hồ Chí Minh',
        ])->assertCreated()->assertJsonPath('data.full_name', 'Trần Văn B');

        $customerId = $create->json('data.id');

        $this->getJson(route('api.v1.customers.index'))->assertOk()->assertJsonCount(1, 'data');
        $this->getJson(route('api.v1.customers.show', $customerId))->assertOk();

        $this->patchJson(route('api.v1.customers.update', $customerId), [
            'phone' => '0987654321',
        ])->assertOk()->assertJsonPath('data.phone', '0987654321');

        $order = Order::factory()->create(['customer_id' => $customerId]);
        $this->deleteJson(route('api.v1.customers.destroy', $customerId))->assertStatus(409);

        $order->delete();
        $this->deleteJson(route('api.v1.customers.destroy', $customerId))->assertOk();
        $this->assertDatabaseMissing('customers', ['id' => $customerId]);
    }

    public function test_order_full_crud_with_coupon_and_details(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['price' => 1000000, 'sale_price' => null]);
        $coupon = Coupon::factory()->create(['code' => 'GIAM100K', 'type' => 'fixed', 'value' => 100000]);

        $create = $this->postJson(route('api.v1.orders.store'), [
            'customer_id' => $customer->id,
            'coupon_code' => 'GIAM100K',
            'shipping_name' => $customer->full_name,
            'shipping_phone' => $customer->phone,
            'shipping_address' => $customer->address,
            'shipping_fee' => 30000,
            'payment_method' => 'cod',
            'items' => [
                ['product_id' => $product->id, 'size' => '41', 'quantity' => 2],
            ],
        ])->assertCreated()
            ->assertJsonPath('data.subtotal', '2000000.00')
            ->assertJsonPath('data.discount', '100000.00')
            ->assertJsonPath('data.total', '1930000.00');

        $orderId = $create->json('data.id');
        $this->assertSame(1, $coupon->fresh()->used_count);

        $this->getJson(route('api.v1.orders.index'))->assertOk()->assertJsonCount(1, 'data');
        $this->getJson(route('api.v1.orders.show', $orderId))->assertOk()->assertJsonCount(1, 'data.details');

        $this->patchJson(route('api.v1.orders.update', $orderId), [
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ])->assertOk()->assertJsonPath('data.status', 'confirmed');

        $this->deleteJson(route('api.v1.orders.destroy', $orderId))->assertOk();
        $this->assertDatabaseMissing('orders', ['id' => $orderId]);
        $this->assertDatabaseCount('order_details', 0);
    }

    public function test_order_detail_full_crud_recalculates_order_totals(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $order = Order::factory()->create([
            'subtotal' => 0,
            'discount' => 0,
            'shipping_fee' => 30000,
            'total' => 30000,
        ]);
        $product = Product::factory()->create(['price' => 500000, 'sale_price' => null]);

        $create = $this->postJson(route('api.v1.order-details.store'), [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'size' => '42',
            'quantity' => 2,
        ])->assertCreated()->assertJsonPath('data.total', '1000000.00');

        $detailId = $create->json('data.id');
        $this->assertSame('1030000.00', $order->fresh()->total);

        $this->getJson(route('api.v1.order-details.index', ['order_id' => $order->id]))
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson(route('api.v1.order-details.show', $detailId))->assertOk();

        $this->patchJson(route('api.v1.order-details.update', $detailId), [
            'quantity' => 3,
        ])->assertOk()->assertJsonPath('data.total', '1500000.00');
        $this->assertSame('1530000.00', $order->fresh()->total);

        $this->deleteJson(route('api.v1.order-details.destroy', $detailId))->assertOk();
        $this->assertSame('30000.00', $order->fresh()->total);
    }

    public function test_user_full_crud_and_prevent_self_delete(): void
    {
        $admin = User::factory()->admin()->create();
        Sanctum::actingAs($admin);

        $create = $this->postJson(route('api.v1.users.store'), [
            'name' => 'Nhân viên 1',
            'email' => 'staff@sneakerzone.test',
            'password' => 'password123',
            'role' => 'staff',
        ])->assertCreated()->assertJsonPath('data.role', 'staff');

        $userId = $create->json('data.id');

        $this->getJson(route('api.v1.users.index'))->assertOk()->assertJsonCount(2, 'data');
        $this->getJson(route('api.v1.users.show', $userId))->assertOk();

        $this->patchJson(route('api.v1.users.update', $userId), [
            'name' => 'Nhân viên kho',
            'is_active' => false,
        ])->assertOk()->assertJsonPath('data.is_active', false);

        $this->deleteJson(route('api.v1.users.destroy', $admin->id))->assertStatus(409);

        $this->deleteJson(route('api.v1.users.destroy', $userId))->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }
}
