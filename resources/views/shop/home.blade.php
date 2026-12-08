@extends('layouts.shop', ['fullBleed' => true])

@section('title', 'Sneaker Zone — Shop Giày Thể Thao Chính Hãng')

@section('content')
	<section class="sz-hero" data-surface="dark">
		<div class="shell sz-hero__grid">
			<div>
				<span class="label" style="color:#a7d7c2;">BỘ SƯU TẬP 2026 • CHÍNH HÃNG 100%</span>
				<h1 class="sz-hero__title">Bước chạy bứt phá cùng Sneaker Zone</h1>
				<p class="sz-hero__lead">
					Tuyển chọn những mẫu giày chạy bộ, bóng rổ, bóng đá và sneaker lifestyle mới nhất từ Nike, Adidas, Puma, New Balance, Asics và Biti's. Miễn phí vận chuyển cho đơn từ 1.500.000đ.
				</p>
				<div class="sz-hero__actions">
					<a href="{{ route('shop.index') }}" class="btn btn--primary">Khám phá cửa hàng</a>
					<a href="{{ route('shop.index', ['sort' => 'popular']) }}" class="btn btn--ghost" style="color:#fff; border-color:rgba(255,255,255,0.35);">Xem mẫu bán chạy</a>
				</div>
			</div>

			@if($featuredProducts->isNotEmpty())
				@php $heroProduct = $featuredProducts->first(); @endphp
				<div class="sz-hero__card">
					<div class="sneaker-visual sneaker-visual--dark" style="aspect-ratio: 4 / 3;">
						<div style="display:flex; justify-content:space-between; align-items:center;">
							<span class="sneaker-visual__sku">NỔI BẬT • {{ $heroProduct->sku }}</span>
							<span class="badge">Mới về</span>
						</div>
						<svg class="sneaker-visual__art" viewBox="0 0 180 96" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<path d="M18 66C18 52 29 44 42 40L64 20C68 17 74 18 77 23C84 35 98 42 114 43L150 48C160 50 166 57 166 66V72C166 76 163 79 159 79H24C20 79 18 76 18 72V66Z" fill="#f5f2eb" fill-opacity="0.16" stroke="#f5f2eb" stroke-width="2.5" stroke-linejoin="round"/>
							<path d="M22 72H162" stroke="#f5f2eb" stroke-width="2" stroke-linecap="round"/>
						</svg>
						<div class="sneaker-visual__foot">
							<span>{{ $heroProduct->brand?->name }}</span>
							<span>{{ number_format($heroProduct->finalPrice(), 0, ',', '.') }}đ</span>
						</div>
					</div>
					<div style="margin-top:1.1rem; display:flex; justify-content:space-between; align-items:center; gap:1rem;">
						<div>
							<p style="font-weight:700; margin:0;">{{ $heroProduct->name }}</p>
							<p style="font-size:0.85rem; opacity:0.75; margin:0.2rem 0 0;">{{ $heroProduct->category?->name }}</p>
						</div>
						<a href="{{ route('shop.show', $heroProduct->slug) }}" class="btn btn--secondary">Xem ngay</a>
					</div>
				</div>
			@endif
		</div>
	</section>

	@if($activeCoupons->isNotEmpty())
		<section style="background:#f5f2eb; padding:1.75rem 0; border-bottom:1px solid rgba(22,41,33,0.08);">
			<div class="shell">
				<div class="sz-grid sz-grid--3">
					@foreach($activeCoupons as $coupon)
						<div class="sz-panel" style="padding:1rem 1.25rem; display:flex; justify-content:space-between; align-items:center; gap:1rem;">
							<div>
								<span class="label" style="color:#1c4032;">MÃ GIẢM GIÁ</span>
								<p style="font-weight:800; font-size:1.1rem; margin:0.15rem 0;">{{ $coupon->code }}</p>
								<p style="font-size:0.85rem; color:#55615c; margin:0;">{{ $coupon->description ?? 'Áp dụng trực tiếp khi thanh toán' }}</p>
							</div>
							<span class="badge">
								{{ $coupon->type === 'percent' ? '-'.(int) $coupon->value.'%' : '-'.number_format((float) $coupon->value, 0, ',', '.').'đ' }}
							</span>
						</div>
					@endforeach
				</div>
			</div>
		</section>
	@endif

	<section style="padding:4rem 0;">
		<div class="shell">
			<div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:2rem; flex-wrap:wrap; gap:1rem;">
				<div>
					<span class="label">DANH MỤC</span>
					<h2 style="margin:0.35rem 0 0;">Chọn theo phong cách của bạn</h2>
				</div>
				<a href="{{ route('shop.index') }}" class="link-rule">Xem toàn bộ sản phẩm</a>
			</div>

			<div class="sz-grid sz-grid--3">
				@foreach($categories as $index => $category)
					<a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="sz-panel" style="text-decoration:none; color:inherit; display:flex; justify-content:space-between; align-items:center;">
						<div>
							<span class="index-no">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
							<h3 style="margin:0.35rem 0 0.25rem; font-size:1.15rem;">{{ $category->name }}</h3>
							<p style="margin:0; font-size:0.88rem; color:#5a6560;">{{ $category->products_count }} sản phẩm</p>
						</div>
						<span aria-hidden="true" style="font-size:1.25rem;">→</span>
					</a>
				@endforeach
			</div>
		</div>
	</section>

	<section style="padding:1rem 0 4.5rem;">
		<div class="shell">
			<div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:2rem; flex-wrap:wrap; gap:1rem;">
				<div>
					<span class="label">NỔI BẬT</span>
					<h2 style="margin:0.35rem 0 0;">Sản phẩm được yêu thích</h2>
				</div>
				<a href="{{ route('shop.index') }}" class="btn btn--secondary">Xem tất cả</a>
			</div>

			<div class="sz-grid sz-grid--4">
				@forelse($featuredProducts as $product)
					@include('shop.partials.product-card', ['product' => $product])
				@empty
					<p>Chưa có sản phẩm nào. Hãy chạy <code>php artisan migrate:fresh --seed</code> để nạp dữ liệu mẫu.</p>
				@endforelse
			</div>
		</div>
	</section>

	@if($brands->isNotEmpty())
		<section style="background:#f5f2eb; padding:3rem 0;">
			<div class="shell">
				<span class="label">THƯƠNG HIỆU CHÍNH HÃNG</span>
				<div style="display:flex; flex-wrap:wrap; gap:0.75rem; margin-top:1.25rem;">
					@foreach($brands as $brand)
						<a href="{{ route('shop.index', ['brand' => $brand->slug]) }}" class="chip" style="padding:0.55rem 1.1rem; font-weight:600;">
							{{ $brand->name }} ({{ $brand->products_count }})
						</a>
					@endforeach
				</div>
			</div>
		</section>
	@endif
@endsection
