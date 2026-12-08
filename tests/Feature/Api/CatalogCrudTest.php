<?php

namespace Tests\Feature\Api;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CatalogCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_full_crud_and_restrict_delete(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $create = $this->postJson(route('api.v1.categories.store'), [
            'name' => 'Giày chạy bộ',
            'description' => 'Danh mục giày chạy',
        ])->assertCreated()->assertJsonPath('data.slug', 'giay-chay-bo');

        $categoryId = $create->json('data.id');

        $this->getJson(route('api.v1.categories.index'))->assertOk()->assertJsonCount(1, 'data');
        $this->getJson(route('api.v1.categories.show', $categoryId))->assertOk()->assertJsonPath('data.name', 'Giày chạy bộ');

        $this->putJson(route('api.v1.categories.update', $categoryId), [
            'name' => 'Giày chạy địa hình',
            'slug' => 'giay-chay-dia-hinh',
        ])->assertOk()->assertJsonPath('data.name', 'Giày chạy địa hình');

        $product = Product::factory()->create(['category_id' => $categoryId]);
        $this->deleteJson(route('api.v1.categories.destroy', $categoryId))->assertStatus(409);

        $product->forceDelete();
        $this->deleteJson(route('api.v1.categories.destroy', $categoryId))->assertOk();
        $this->assertDatabaseMissing('categories', ['id' => $categoryId]);
    }

    public function test_brand_full_crud_and_restrict_delete(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $create = $this->postJson(route('api.v1.brands.store'), [
            'name' => 'Nike',
            'country' => 'Mỹ',
        ])->assertCreated()->assertJsonPath('data.slug', 'nike');

        $brandId = $create->json('data.id');

        $this->getJson(route('api.v1.brands.index'))->assertOk()->assertJsonCount(1, 'data');
        $this->getJson(route('api.v1.brands.show', $brandId))->assertOk()->assertJsonPath('data.name', 'Nike');

        $this->patchJson(route('api.v1.brands.update', $brandId), [
            'country' => 'USA',
        ])->assertOk()->assertJsonPath('data.country', 'USA');

        $product = Product::factory()->create(['brand_id' => $brandId]);
        $this->deleteJson(route('api.v1.brands.destroy', $brandId))->assertStatus(409);

        $product->forceDelete();
        $this->deleteJson(route('api.v1.brands.destroy', $brandId))->assertOk();
        $this->assertDatabaseMissing('brands', ['id' => $brandId]);
    }

    public function test_product_full_crud_and_soft_delete(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $category = Category::factory()->create();
        $brand = Brand::factory()->create();

        $create = $this->postJson(route('api.v1.products.store'), [
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Nike Air Force 1',
            'sku' => 'AF1-001',
            'price' => 2500000,
            'sale_price' => 2200000,
            'stock' => 20,
            'size' => '39,40,41,42',
        ])->assertCreated()->assertJsonPath('data.slug', 'nike-air-force-1');

        $productId = $create->json('data.id');

        $this->getJson(route('api.v1.products.index', ['brand_id' => $brand->id]))
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson(route('api.v1.products.show', $productId))
            ->assertOk()
            ->assertJsonPath('data.sku', 'AF1-001');

        $this->putJson(route('api.v1.products.update', $productId), [
            'stock' => 15,
        ])->assertOk()->assertJsonPath('data.stock', 15);

        $this->deleteJson(route('api.v1.products.destroy', $productId))->assertOk();
        $this->assertSoftDeleted('products', ['id' => $productId]);
    }

    public function test_coupon_full_crud(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $create = $this->postJson(route('api.v1.coupons.store'), [
            'code' => 'sale20',
            'type' => 'percent',
            'value' => 20,
            'max_discount' => 300000,
        ])->assertCreated()->assertJsonPath('data.code', 'SALE20');

        $couponId = $create->json('data.id');

        $this->getJson(route('api.v1.coupons.index'))->assertOk()->assertJsonCount(1, 'data');
        $this->getJson(route('api.v1.coupons.show', $couponId))->assertOk()->assertJsonPath('data.code', 'SALE20');

        $this->patchJson(route('api.v1.coupons.update', $couponId), [
            'value' => 15,
        ])->assertOk()->assertJsonPath('data.value', '15.00');

        $this->deleteJson(route('api.v1.coupons.destroy', $couponId))->assertOk();
        $this->assertDatabaseMissing('coupons', ['id' => $couponId]);
    }

    public function test_comment_full_crud(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        Sanctum::actingAs($user);

        $create = $this->postJson(route('api.v1.comments.store'), [
            'product_id' => $product->id,
            'content' => 'Giày đi rất êm chân!',
            'rating' => 5,
        ])->assertCreated()->assertJsonPath('data.user_id', $user->id);

        $commentId = $create->json('data.id');

        $this->getJson(route('api.v1.comments.index', ['product_id' => $product->id]))
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson(route('api.v1.comments.show', $commentId))->assertOk();

        $this->patchJson(route('api.v1.comments.update', $commentId), [
            'content' => 'Giày cực kỳ êm!',
            'rating' => 4,
        ])->assertOk()->assertJsonPath('data.rating', 4);

        $this->deleteJson(route('api.v1.comments.destroy', $commentId))->assertOk();
        $this->assertDatabaseMissing('comments', ['id' => $commentId]);
    }

    public function test_guest_can_read_catalog_but_cannot_mutate(): void
    {
        Category::factory()->create();
        Brand::factory()->create();
        Product::factory()->create();
        Comment::factory()->create();

        $this->getJson(route('api.v1.categories.index'))->assertOk();
        $this->getJson(route('api.v1.brands.index'))->assertOk();
        $this->getJson(route('api.v1.products.index'))->assertOk();
        $this->getJson(route('api.v1.comments.index'))->assertOk();

        $this->postJson(route('api.v1.products.store'), [])->assertUnauthorized();
        $this->getJson(route('api.v1.coupons.index'))->assertUnauthorized();
    }
}
