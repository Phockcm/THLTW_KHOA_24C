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
			<p class="data product-card__ingredient">{{ $product->category?->name ?? 'Giày thể thao' }}</p>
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

	<form action="{{ route('cart.add') }}" method="POST" style="margin:0;">
		@csrf
		<input type="hidden" name="product_id" value="{{ $product->id }}" />
		<input type="hidden" name="size" value="40" />
		<input type="hidden" name="quantity" value="1" />
		<button type="submit" class="product-card__add" style="width:100%;">
			Thêm vào giỏ
		</button>
	</form>
</article>
