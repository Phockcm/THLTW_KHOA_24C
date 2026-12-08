@extends('layouts.shop')

@section('title', $product->name.' — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2rem 0 4.5rem;">
		<nav aria-label="Breadcrumb" style="margin-bottom:1.75rem; font-size:0.9rem; color:#5a6560;">
			<a href="{{ route('home') }}" class="link-rule">Trang chủ</a> /
			<a href="{{ route('shop.index') }}" class="link-rule">Sản phẩm</a> /
			@if($product->category)
				<a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="link-rule">{{ $product->category->name }}</a> /
			@endif
			<span>{{ $product->name }}</span>
		</nav>

		<div class="sz-grid sz-grid--2" style="gap:3rem; align-items:start;">
			<div class="sneaker-visual" style="aspect-ratio:1 / 1; padding:2rem;">
				<div style="display:flex; justify-content:space-between; align-items:center;">
					<span class="sneaker-visual__sku">SKU: {{ $product->sku }}</span>
					@if($product->stock > 0)
						<span class="badge">Còn {{ $product->stock }} đôi</span>
					@else
						<span class="badge badge--accent">Hết hàng</span>
					@endif
				</div>
				<svg class="sneaker-visual__art" style="max-width:300px;" viewBox="0 0 180 96" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
					<path d="M18 66C18 52 29 44 42 40L64 20C68 17 74 18 77 23C84 35 98 42 114 43L150 48C160 50 166 57 166 66V72C166 76 163 79 159 79H24C20 79 18 76 18 72V66Z" fill="#1c4032" fill-opacity="0.16" stroke="#1c4032" stroke-width="2.5" stroke-linejoin="round"/>
					<path d="M22 72H162" stroke="#1c4032" stroke-width="2" stroke-linecap="round"/>
				</svg>
				<div class="sneaker-visual__foot">
					<span>{{ $product->brand?->name }}</span>
					<span>{{ $product->gender ? ucfirst($product->gender) : 'Unisex' }} • {{ $product->color ?? 'Tiêu chuẩn' }}</span>
				</div>
			</div>

			<div>
				<span class="label">{{ $product->brand?->name }} • {{ $product->category?->name }}</span>
				<h1 style="margin:0.4rem 0 1rem;">{{ $product->name }}</h1>

				<div class="sz-price-row" style="margin-bottom:1.25rem;">
					<span class="sz-price" style="font-size:1.75rem;">{{ number_format($product->finalPrice(), 0, ',', '.') }}đ</span>
					@if($product->sale_price)
						<span class="sz-price--old" style="font-size:1.1rem;">{{ number_format((float) $product->price, 0, ',', '.') }}đ</span>
					@endif
				</div>

				@if($product->short_description)
					<p style="color:#434e49; line-height:1.65; margin-bottom:1.5rem;">{{ $product->short_description }}</p>
				@endif

				<form action="{{ route('cart.add') }}" method="POST" class="sz-panel" style="margin-bottom:1.75rem;">
					@csrf
					<input type="hidden" name="product_id" value="{{ $product->id }}" />

					<label class="label" style="display:block;">Chọn size giày</label>
					<div class="sz-size-group">
						@foreach($sizes as $index => $size)
							<label class="sz-size-option">
								<input type="radio" name="size" value="{{ $size }}" @checked($index === 0) />
								<span>{{ $size }}</span>
							</label>
						@endforeach
					</div>

					<div style="display:flex; gap:1rem; align-items:center; flex-wrap:wrap;">
						<div style="width:110px;">
							<label for="qty" class="label" style="display:block; margin-bottom:0.3rem;">Số lượng</label>
							<input id="qty" type="number" name="quantity" value="1" min="1" max="20" class="sz-input" />
						</div>
						<button type="submit" class="btn btn--primary" style="flex:1; justify-content:center; margin-top:1.3rem;">
							Thêm vào giỏ hàng
						</button>
					</div>
				</form>

				@if($product->description)
					<div>
						<h2 style="font-size:1.1rem; margin-bottom:0.65rem;">Mô tả chi tiết</h2>
						<div style="color:#434e49; line-height:1.75; white-space:pre-line;">{{ $product->description }}</div>
					</div>
				@endif
			</div>
		</div>

		<!-- Reviews & Comments -->
		<section style="margin-top:4rem; padding-top:3rem; border-top:1px solid rgba(22,41,33,0.12);">
			<h2 style="margin-bottom:1.5rem;">Đánh giá &amp; Bình luận ({{ $comments->count() }})</h2>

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
							<p style="margin:0 0 0.5rem; color:#333d38; line-height:1.6;">{{ $comment->content }}</p>
							<small style="color:#7b8580;">{{ $comment->created_at?->format('d/m/Y H:i') }}</small>
						</div>
					@empty
						<p style="color:#5a6560;">Chưa có đánh giá nào cho sản phẩm này. Hãy là người đầu tiên đánh giá!</p>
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
							<button type="submit" class="btn btn--primary">Gửi đánh giá</button>
						</form>
					@else
						<p style="color:#5a6560;">Vui lòng <a href="{{ route('login') }}" class="link-rule">đăng nhập</a> để gửi đánh giá cho sản phẩm này.</p>
					@endauth
				</div>
			</div>
		</section>

		@if($relatedProducts->isNotEmpty())
			<section style="margin-top:4rem;">
				<h2 style="margin-bottom:1.5rem;">Sản phẩm tương tự</h2>
				<div class="sz-grid sz-grid--4">
					@foreach($relatedProducts as $related)
						@include('shop.partials.product-card', ['product' => $related])
					@endforeach
				</div>
			</section>
		@endif
	</div>
@endsection
