@extends('layouts.app')

@section('title', $product->name.' — Sneaker Zone')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/frontend/css/pages/product.css') }}" />
@endpush

@section('content')
	@php
		$colorPalette = [
			'Đen' => '#141716',
			'Trắng' => '#f7f8f6',
			'Xanh rêu' => '#0c3b2a',
			'Xám' => '#7a827e',
			'Đỏ' => '#c8321a',
			'Xanh navy' => '#1b3556',
			'Kem' => '#e8dfd1',
		];
		$availableColors = array_values(array_filter(array_map('trim', explode(',', (string) $product->color))));
		$availableColors = $availableColors ?: ['Tiêu chuẩn'];
	@endphp

	<div class="shell product-page">
		<nav class="breadcrumb data" aria-label="Breadcrumb">
			<ol class="breadcrumb__list">
				<li><a href="{{ route('home') }}" class="link-rule">Trang chủ</a></li>
				<li aria-hidden="true">/</li>
				<li><a href="{{ route('shop.index') }}" class="link-rule">Cửa hàng</a></li>
				@if($product->category)
					<li aria-hidden="true">/</li>
					<li><a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="link-rule">{{ $product->category->name }}</a></li>
				@endif
				<li aria-hidden="true">/</li>
				<li><span class="breadcrumb__current" aria-current="page">{{ $product->name }}</span></li>
			</ol>
		</nav>

		<div class="product-page__grid">
			<div class="product-gallery" data-gallery>
				<div class="plate plate--lit" style="--plate-ratio: 1 / 1">
					<img
						src="{{ $product->imageUrl() }}"
						alt="{{ $product->name }}"
						width="1100"
						height="1100"
						fetchpriority="high"
						data-gallery-main
					/>
				</div>
				@if(! $product->thumbnail)
					<p class="data" style="margin-top: .75rem; text-align: center;">Ảnh minh họa · Chưa có ảnh riêng của sản phẩm</p>
				@elseif(str_starts_with($product->thumbnail, 'assets/frontend/images/products/'))
					<p class="data" style="margin-top: .75rem; text-align: center;">Ảnh tham khảo · Màu sắc và chi tiết có thể khác theo phiên bản.</p>
				@endif
			</div>

			<div class="product-buy">
				<div class="product-buy__tags">
					<span class="index-no">{{ str_pad((string) $product->id, 3, '0', STR_PAD_LEFT) }}</span>
					<span class="flag flag--outline">{{ $product->brand?->name ?? 'Chính hãng' }}</span>
					@if($product->sale_price)
						<span class="flag">Đang giảm giá</span>
					@endif
				</div>

				<h1 class="text-d3 product-buy__name">{{ $product->name }}</h1>
				<p class="data product-buy__ingredient">
					{{ $product->category?->name }} · SKU {{ $product->sku }}
				</p>

				@if($product->short_description)
					<p class="product-buy__description">{{ $product->short_description }}</p>
				@endif

				<div class="product-buy__price-row">
					<span class="product-buy__price">{{ number_format($product->finalPrice(), 0, ',', '.') }}đ</span>
					@if($product->sale_price)
						<span class="data" style="text-decoration:line-through; opacity:0.6;">{{ number_format((float) $product->price, 0, ',', '.') }}đ</span>
					@endif
					<span class="data product-buy__stock">
						{{ $product->stock > 0 ? "Còn {$product->stock} đôi" : 'Tạm hết hàng' }}
					</span>
				</div>

				<form action="{{ route('cart.add') }}" method="POST" id="product-config-form">
					@csrf
					<input type="hidden" name="product_id" value="{{ $product->id }}" />

					<!-- 1. Chọn Size -->
					<p class="label" style="margin-bottom:0.4rem;">1. Chọn size giày</p>
					<div class="sz-size-group">
						@foreach($sizes as $index => $size)
							<label class="sz-size-option">
								<input type="radio" name="size" value="{{ $size }}" @checked($index === 0) />
								<span>{{ $size }}</span>
							</label>
						@endforeach
					</div>

					<!-- 2. Chọn Màu sắc -->
					<p class="label" style="margin-bottom:0.4rem;">2. Chọn màu sắc</p>
					<div class="sz-size-group">
						@foreach($availableColors as $index => $colorName)
							@php $hex = $colorPalette[$colorName] ?? '#2f453c'; @endphp
							<label class="sz-size-option">
								<input type="radio" name="color" value="{{ $colorName }}" @checked($index === 0) />
								<span style="gap:0.45rem; padding:0 0.85rem;">
									<i style="display:inline-block; width:13px; height:13px; border-radius:999px; background:{{ $hex }}; border:1px solid rgba(0,0,0,0.25);"></i>
									{{ $colorName }}
								</span>
							</label>
						@endforeach
					</div>

					<!-- 3. Tùy chọn Thiết kế riêng (Custom Sneaker) -->
					<div class="sz-panel" style="padding:1.15rem; margin:1.25rem 0;">
						<p class="label" style="margin:0 0 0.75rem; color:var(--color-signal);">3. Tùy chọn thiết kế riêng (Miễn phí)</p>
						<div class="sz-grid sz-grid--2" style="gap:0.85rem;">
							<div class="sz-form-group" style="margin-bottom:0;">
								<label for="custom_laces">Màu dây giày</label>
								<select id="custom_laces" name="custom_laces" class="sz-select">
									<option value="Mặc định">Mặc định theo giày</option>
									<option value="Trắng tinh">Trắng tinh</option>
									<option value="Đen carbon">Đen carbon</option>
									<option value="Xanh Volt">Xanh neon Volt</option>
									<option value="Đỏ thể thao">Đỏ thể thao</option>
								</select>
							</div>
							<div class="sz-form-group" style="margin-bottom:0;">
								<label for="custom_insole">Lót giày thể thao</label>
								<select id="custom_insole" name="custom_insole" class="sz-select">
									<option value="Tiêu chuẩn">Tiêu chuẩn</option>
									<option value="Lót êm Air Foam">Lót êm Air Foam</option>
									<option value="Lót chống trượt">Lót chống trượt</option>
								</select>
							</div>
						</div>
						<div class="sz-form-group" style="margin:0.85rem 0 0;">
							<label for="custom_text">Thêu tên hoặc số riêng lên gót giày (tùy chọn, tối đa 12 ký tự)</label>
							<input id="custom_text" type="text" name="custom_text" maxlength="12" class="sz-input" placeholder="VD: KHOA 07" />
						</div>
						<p class="data" id="custom-preview" style="margin:0.75rem 0 0; font-size:0.84rem;">
							Cấu hình đã chọn: <strong>Size {{ $sizes[0] ?? 'Chưa có size' }} · Màu {{ $availableColors[0] ?? 'Đen' }}</strong>
						</p>
					</div>

					<div class="product-buy__actions">
						<div class="quantity">
							<input type="number" name="quantity" value="1" min="1" max="{{ max(1, min(20, $product->stock)) }}" class="sz-input" style="width:82px; text-align:center;" aria-label="Số lượng" />
						</div>

						<button type="submit" class="button button--primary button--lg product-buy__add" @disabled($product->stock <= 0 || ! $sizes)>
							<span class="button__label">{{ $product->stock > 0 && $sizes ? 'Thêm vào giỏ hàng' : 'Tạm hết hàng' }}</span>
						</button>
					</div>
				</form>

				<aside class="notice product-buy__note" aria-label="Cam kết từ Sneaker Zone">
					<p class="label label--mark label--signal">Cam kết Sneaker Zone</p>
					<p class="notice__body notice__body--lead">
						100% chính hãng, đầy đủ hộp &amp; tem. Miễn phí vận chuyển cho đơn từ 1.500.000đ và hỗ trợ đổi size trong 7 ngày.
					</p>
				</aside>

				@if($product->description)
					<div class="product-buy__detail">
						<details class="accordion" open>
							<summary class="accordion__summary">
								<span class="accordion__title">Mô tả chi tiết</span>
							</summary>
							<div class="accordion__body" style="white-space:pre-line;">{{ $product->description }}</div>
						</details>
					</div>
				@endif
			</div>
		</div>

		<section class="section" style="border-top:1px solid var(--color-rule);">
			<div class="section-heading">
				<p class="label label--mark">Đánh giá khách hàng</p>
				<h2 class="text-d3 section-heading__title">Bình luận &amp; Đánh giá ({{ $comments->count() }})</h2>
			</div>

			<div class="sz-grid sz-grid--2" style="align-items:start;">
				<div style="display:flex; flex-direction:column; gap:1rem;">
					@forelse($comments as $comment)
						<div class="sz-panel" style="padding:1.25rem;">
							<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
								<strong>{{ $comment->user?->name ?? 'Khách hàng' }}</strong>
								<span style="color:#b57900; font-weight:700;">
									@if($comment->rating) {{ str_repeat('★', $comment->rating) }}{{ str_repeat('☆', 5 - $comment->rating) }} @endif
								</span>
							</div>
							<p style="margin:0 0 0.5rem; line-height:1.6;">{{ $comment->content }}</p>
							<small class="data" style="opacity:0.65;">{{ $comment->created_at?->format('d/m/Y H:i') }}</small>
						</div>
					@empty
						<p class="data">Chưa có đánh giá nào cho sản phẩm này. Hãy là người đầu tiên chia sẻ cảm nhận!</p>
					@endforelse
				</div>

				<div class="sz-panel">
					<h3 style="margin-top:0;">Viết đánh giá của bạn</h3>
					@auth
						<form action="{{ route('shop.comments.store', $product->slug) }}" method="POST">
							@csrf
							<div class="sz-form-group">
								<label for="rating">Số sao</label>
								<select id="rating" name="rating" class="sz-select">
									<option value="5">5 sao — Rất hài lòng</option>
									<option value="4">4 sao — Hài lòng</option>
									<option value="3">3 sao — Bình thường</option>
									<option value="2">2 sao — Chưa tốt</option>
									<option value="1">1 sao — Rất tệ</option>
								</select>
							</div>
							<div class="sz-form-group">
								<label for="comment-content">Nội dung đánh giá</label>
								<textarea id="comment-content" name="content" rows="4" class="sz-textarea" required placeholder="Chia sẻ cảm nhận về form giày, chất liệu...">{{ old('content') }}</textarea>
								@error('content') <p class="sz-error">{{ $message }}</p> @enderror
							</div>
							<button type="submit" class="button button--primary button--md">
								<span class="button__label">Gửi đánh giá</span>
							</button>
						</form>
					@else
						<p>Vui lòng <a href="{{ route('login') }}" class="link-rule">đăng nhập</a> để gửi đánh giá cho sản phẩm này.</p>
					@endauth
				</div>
			</div>
		</section>

		@if($relatedProducts->isNotEmpty())
			<section class="section" style="border-top:1px solid var(--color-rule);">
				<div class="section-heading">
					<p class="label label--mark">Gợi ý thêm</p>
					<h2 class="text-d3 section-heading__title">Sản phẩm tương tự</h2>
				</div>
				<div class="product-grid product-grid--four">
					@foreach($relatedProducts as $related)
						@include('partials.product-card', ['product' => $related])
					@endforeach
				</div>
			</section>
		@endif
	</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
	var form = document.getElementById('product-config-form');
	var preview = document.getElementById('custom-preview');
	if (!form || !preview) return;
	function updatePreview() {
		var size = (form.querySelector('input[name="size"]:checked') || {}).value || 'Chưa có size';
		var color = (form.querySelector('input[name="color"]:checked') || {}).value || 'Tiêu chuẩn';
		var laces = form.querySelector('#custom_laces').value;
		var insole = form.querySelector('#custom_insole').value;
		var text = form.querySelector('#custom_text').value.trim();
		var parts = ['Size ' + size, 'Màu ' + color];
		if (laces !== 'Mặc định') parts.push('Dây: ' + laces);
		if (insole !== 'Tiêu chuẩn') parts.push('Lót: ' + insole);
		if (text) parts.push('Thêu: ' + text);
		preview.innerHTML = 'Cấu hình đã chọn: <strong>' + parts.join(' · ') + '</strong>';
	}
	form.addEventListener('change', updatePreview);
	form.addEventListener('input', updatePreview);
});
</script>
@endpush
