@extends('layouts.shop')

@section('title', $product->name.' — Sneaker Zone')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/shop/css/pages/product.css') }}" />
@endpush

@section('content')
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

				<p class="data product-buy__specification">
					Màu: {{ $product->color ?? 'Tiêu chuẩn' }} · Giới tính: {{ $product->gender ? ucfirst($product->gender) : 'Unisex' }}
				</p>

				<form action="{{ route('cart.add') }}" method="POST">
					@csrf
					<input type="hidden" name="product_id" value="{{ $product->id }}" />

					<p class="label" style="margin-bottom:0.4rem;">Chọn size giày</p>
					<div class="sz-size-group">
						@foreach($sizes as $index => $size)
							<label class="sz-size-option">
								<input type="radio" name="size" value="{{ $size }}" @checked($index === 0) />
								<span>{{ $size }}</span>
							</label>
						@endforeach
					</div>

					<div class="product-buy__actions">
						<div class="quantity">
							<input type="number" name="quantity" value="1" min="1" max="20" class="sz-input" style="width:82px; text-align:center;" aria-label="Số lượng" />
						</div>

						<button type="submit" class="button button--primary button--lg product-buy__add">
							<span class="button__label">Thêm vào giỏ hàng</span>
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
						@include('shop.partials.product-card', ['product' => $related])
					@endforeach
				</div>
			</section>
		@endif
	</div>
@endsection
