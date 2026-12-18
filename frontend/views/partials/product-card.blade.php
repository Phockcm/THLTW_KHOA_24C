<article class="product-card" data-product>
	<a href="{{ route('shop.show', $product->slug) }}" class="product-card__link">
		<div class="product-card__header">
			<span class="index-no">{{ str_pad((string) $product->id, 3, '0', STR_PAD_LEFT) }}</span>
			<span class="product-card__classification">{{ $product->brand?->name ?? 'SNEAKER' }}</span>
		</div>

		<div class="product-card__plate">
			<div class="plate plate--lit" style="--plate-ratio: 1 / 1">
				<img
					src="{{ $product->imageUrl() }}"
					alt="{{ $product->name }}"
					width="1100"
					height="1100"
					loading="lazy"
					decoding="async"
					class="product-card__image"
				/>
			</div>

			@if($product->sale_price)
				<span class="product-card__advice" title="Đang giảm giá">Giảm giá</span>
			@elseif($product->is_featured)
				<span class="product-card__advice" title="Sản phẩm nổi bật">Nổi bật</span>
			@endif
		</div>

		<div class="product-card__body">
			<h3 class="product-card__name">{{ $product->name }}</h3>
			<p class="data product-card__ingredient">{{ $product->category?->name ?? 'Giày thể thao' }}{{ $product->thumbnail ? '' : ' · Ảnh minh họa' }}</p>
			<p class="data product-card__specification">
				{{ $product->color ?? 'Tiêu chuẩn' }} · {{ $product->gender ? ucfirst($product->gender) : 'Unisex' }} · Kho {{ $product->stock }}
			</p>

			<div class="product-card__price-row">
				<span class="product-card__price">{{ number_format($product->finalPrice(), 0, ',', '.') }}đ</span>
				@if($product->sale_price)
					<span class="data" style="text-decoration:line-through; opacity:0.6;">{{ number_format((float) $product->price, 0, ',', '.') }}đ</span>
				@else
					<span class="data">SKU {{ $product->sku }}</span>
				@endif
			</div>
		</div>
	</a>

	@if($product->stock > 0 && $product->availableSizes())
		<a href="{{ route('shop.show', $product->slug) }}#product-config-form" class="product-card__add">Chọn size</a>
	@else
		<span class="product-card__add" aria-disabled="true">Tạm hết hàng</span>
	@endif
</article>
