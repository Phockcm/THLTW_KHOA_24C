<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'category_id', 'brand_id', 'name', 'slug', 'sku', 'thumbnail', 'short_description', 'description',
    'price', 'sale_price', 'stock', 'gender', 'color', 'size', 'views', 'is_featured', 'status',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'is_featured' => 'boolean',
            'status' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<Brand, $this>
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * @return HasMany<Comment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * @return HasMany<OrderDetail, $this>
     */
    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    /** @return list<string> */
    public function availableSizes(): array
    {
        return array_values(array_unique(array_filter(array_map('trim', explode(',', (string) $this->size)))));
    }

    /**
     * Giá bán thực tế (ưu tiên giá khuyến mãi nếu có).
     */
    public function finalPrice(): float
    {
        return (float) ($this->sale_price ?? $this->price);
    }

    /**
     * Đường dẫn ảnh đại diện sản phẩm (fallback về bộ ảnh studio sneaker).
     */
    public function imageUrl(): string
    {
        if (! empty($this->thumbnail)) {
            if (str_starts_with($this->thumbnail, 'http')) {
                return $this->thumbnail;
            }

            if (str_starts_with($this->thumbnail, 'storage/') || str_starts_with($this->thumbnail, 'assets/')) {
                return asset($this->thumbnail);
            }

            return asset('storage/'.ltrim($this->thumbnail, '/'));
        }

        $slot = (($this->id ?? 1) % 2) + 1;

        return asset("assets/frontend/images/sneaker-{$slot}.jpg");
    }
}
