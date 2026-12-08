<article class="sz-card">
	<a href="{{ route('shop.show', $product->slug) }}" style="text-decoration:none; color:inherit;">
		<div class="sneaker-visual">
			<div style="display:flex; justify-content:space-between; align-items:center;">
				<span class="sneaker-visual__sku">{{ $product->sku }}</span>
				@if($product->sale_price)
					<span class="badge badge--accent">Giảm giá</span>
				@elseif($product->is_featured)
					<span class="badge">Nổi bật</span>
				@endif
			</div>

			<svg class="sneaker-visual__art" viewBox="0 0 180 96" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
				<path d="M18 66C18 52 29 44 42 40L64 20C68 17 74 18 77 23C84 35 98 42 114 43L150 48C160 50 166 57 166 66V72C166 76 163 79 159 79H24C20 79 18 76 18 72V66Z" fill="#1c4032" fill-opacity="0.14" stroke="#1c4032" stroke-width="2.5" stroke-linejoin="round"/>
				<path d="M22 72H162" stroke="#1c4032" stroke-width="2" stroke-linecap="round"/>
				<path d="M72 31L86 38M82 26L96 34" stroke="#1c4032" stroke-width="2" stroke-linecap="round"/>
			</svg>

			<div class="sneaker-visual__foot">
				<span>{{ $product->brand?->name ?? 'Sneaker' }}</span>
				<span>{{ $product->color ?? 'Đa sắc' }}</span>
			</div>
		</div>
	</a>

	<div style="display:flex; flex-direction:column; gap:0.35rem; flex:1;">
		<span class="label" style="font-size:0.72rem;">{{ $product->category?->name }}</span>
		<h3 style="font-size:1rem; line-height:1.35; margin:0;">
			<a href="{{ route('shop.show', $product->slug) }}" style="text-decoration:none; color:inherit;">
				{{ $product->name }}
			</a>
		</h3>
		<div class="sz-price-row">
			<span class="sz-price">{{ number_format($product->finalPrice(), 0, ',', '.') }}đ</span>
			@if($product->sale_price)
				<span class="sz-price--old">{{ number_format((float) $product->price, 0, ',', '.') }}đ</span>
			@endif
		</div>
	</div>

	<form action="{{ route('cart.add') }}" method="POST" style="margin-top:auto;">
		@csrf
		<input type="hidden" name="product_id" value="{{ $product->id }}" />
		<input type="hidden" name="size" value="40" />
		<input type="hidden" name="quantity" value="1" />
		<button type="submit" class="btn btn--primary" style="width:100%; justify-content:center;">
			Thêm vào giỏ
		</button>
	</form>
</article>
