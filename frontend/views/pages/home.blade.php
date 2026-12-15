@extends('layouts.app', ['fullBleed' => true])

@section('title', 'Sneaker Zone — Shop Giày Thể Thao Chính Hãng')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/frontend/css/pages/hero.css') }}" />
	<link rel="stylesheet" href="{{ asset('assets/frontend/css/pages/home.css') }}" />
@endpush

@section('content')
	<h1 class="visually-hidden">Sneaker Zone — Shop Giày Thể Thao Chính Hãng</h1>

	@php
		$heroSlides = $featuredProducts->take(4)->values();
	@endphp

	@if($heroSlides->isNotEmpty())
		<section
			class="hero"
			data-surface="dark"
			data-hero-carousel
			data-interval="7000"
			aria-roledescription="carousel"
			aria-label="Sản phẩm nổi bật"
		>
			<div class="hero__backdrop" aria-hidden="true">
				<div class="hero__texture">
					<img src="{{ asset('assets/frontend/images/hero-store.jpg') }}" alt="" width="1400" height="900" />
				</div>

				@foreach($heroSlides as $index => $slide)
					<div class="hero-bloom" data-hero-bloom data-slide-index="{{ $index }}" @if($index === 0) data-active @endif>
						<img src="{{ $slide->imageUrl() }}" alt="" width="1100" height="1100" loading="lazy" />
					</div>
				@endforeach

				<div class="hero__wash"></div>
				<div class="hero__wash hero__wash--foot"></div>
				<div class="hero__guides"></div>
			</div>

			<span class="hero__catalogue-number" data-hero-catalogue-number aria-hidden="true">
				{{ str_pad((string) $heroSlides->first()->id, 3, '0', STR_PAD_LEFT) }}
			</span>

			<p class="hero__vertical-rail" aria-hidden="true">
				Sneaker Zone · Chính Hãng 100% · Bộ Sưu Tập 2026
			</p>

			<div class="shell hero__inner">
				<div class="hero__slides">
					@foreach($heroSlides as $index => $slide)
						<div
							class="hero-slide"
							data-hero-slide
							data-slide-index="{{ $index }}"
							@if($index === 0) data-active @else aria-hidden="true" @endif
							role="group"
							aria-roledescription="slide"
							aria-label="{{ $index + 1 }} / {{ $heroSlides->count() }}: {{ $slide->name }}"
						>
							<div class="hero-slide__grid">
								<div class="hero-slide__detail">
									<p class="label label--accent hero-slide__eyebrow">
										Nổi bật · {{ $slide->category?->name ?? 'Sneaker' }}
									</p>

									<h2 class="text-d2 hero-slide__title">{{ $slide->name }}</h2>

									<dl class="hero-spec">
										<div class="hero-spec__cell">
											<dt class="hero-spec__term">Thương hiệu</dt>
											<dd class="hero-spec__value">{{ $slide->brand?->name ?? 'Sneaker Zone' }}</dd>
										</div>
										<div class="hero-spec__cell">
											<dt class="hero-spec__term">Màu sắc</dt>
											<dd class="hero-spec__value">{{ $slide->color ?? 'Tiêu chuẩn' }}</dd>
										</div>
										<div class="hero-spec__cell">
											<dt class="hero-spec__term">Giới tính</dt>
											<dd class="hero-spec__value">{{ $slide->gender ? ucfirst($slide->gender) : 'Unisex' }}</dd>
										</div>
										<div class="hero-spec__cell">
											<dt class="hero-spec__term">Tồn kho</dt>
											<dd class="hero-spec__value">{{ $slide->stock }} đôi</dd>
										</div>
									</dl>

									<p class="hero-slide__summary">
										{{ $slide->short_description ?? 'Thiết kế chuẩn thể thao, đệm êm tối ưu, chính hãng đầy đủ hộp và tem.' }}
									</p>

									<div class="hero-slide__actions">
										<div class="hero-slide__price">
											<span class="label label--light">Giá bán</span>
											<p class="hero-slide__price-row">
												<span class="hero-slide__price-value">{{ number_format($slide->finalPrice(), 0, ',', '.') }}đ</span>
											</p>
										</div>

										<div class="button-row">
											<form action="{{ route('cart.add') }}" method="POST" style="margin:0;">
												@csrf
												<input type="hidden" name="product_id" value="{{ $slide->id }}" />
												<input type="hidden" name="size" value="40" />
												<input type="hidden" name="quantity" value="1" />
												<button type="submit" class="button button--accent button--md">
													<span class="button__label">Thêm vào giỏ</span>
												</button>
											</form>

											<a href="{{ route('shop.show', $slide->slug) }}" class="button button--outline-light button--md">
												Xem chi tiết
											</a>
										</div>
									</div>
								</div>

								<div class="hero-slide__packshot">
									<div class="hero-plate">
										<span class="hero-plate__mark hero-plate__mark--tl" aria-hidden="true"></span>
										<span class="hero-plate__mark hero-plate__mark--tr" aria-hidden="true"></span>
										<span class="hero-plate__mark hero-plate__mark--bl" aria-hidden="true"></span>
										<span class="hero-plate__mark hero-plate__mark--br" aria-hidden="true"></span>

										<div class="hero-plate__image">
											<img
												src="{{ $slide->imageUrl() }}"
												alt="{{ $slide->name }}"
												width="1100"
												height="1100"
												loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
												@if($index === 0) fetchpriority="high" @endif
											/>
										</div>

										<div class="hero-plate__tag" aria-hidden="true">
											<p class="hero-plate__tag-text">Mẫu {{ str_pad((string) $slide->id, 3, '0', STR_PAD_LEFT) }}</p>
										</div>

										@if($slide->sale_price)
											<span class="hero-plate__advice" aria-hidden="true">Ưu đãi đặc biệt</span>
										@endif
									</div>
								</div>
							</div>
						</div>
					@endforeach
				</div>

				<div class="hero-rail">
					<div class="hero-rail__row">
						<span class="label label--accent hero-rail__counter" data-numeric>
							<span data-hero-position>01</span> / {{ str_pad((string) $heroSlides->count(), 2, '0', STR_PAD_LEFT) }}
						</span>

						<ul class="hero-rail__list">
							@foreach($heroSlides as $index => $slide)
								<li class="hero-rail__item">
									<button
										type="button"
										class="hero-rail__button"
										data-hero-thumbnail
										data-slide-index="{{ $index }}"
										aria-label="Xem {{ $slide->name }}"
										@if($index === 0) aria-current="true" @endif
									>
										<span class="hero-rail__track">
											<span class="hero-rail__progress"></span>
										</span>
										<span class="hero-rail__name">{{ $slide->name }}</span>
									</button>
								</li>
							@endforeach
						</ul>

						<div class="hero-rail__controls">
							<button type="button" class="hero-rail__control" data-hero-pause aria-pressed="false" aria-label="Tạm dừng tự động chuyển">
								<svg class="hero-rail__icon" data-hero-icon-pause viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
									<rect x="4.5" y="3.5" width="2.5" height="9" />
									<rect x="9" y="3.5" width="2.5" height="9" />
								</svg>
								<svg class="hero-rail__icon" data-hero-icon-play viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" hidden>
									<path d="M5 3.5l8 4.5-8 4.5z" />
								</svg>
							</button>
							<button type="button" class="hero-rail__control" data-hero-previous aria-label="Sản phẩm trước">
								<svg class="hero-rail__icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
									<path d="M10 3L5 8l5 5" stroke-linecap="round" stroke-linejoin="round" />
								</svg>
							</button>
							<button type="button" class="hero-rail__control" data-hero-next aria-label="Sản phẩm tiếp theo">
								<svg class="hero-rail__icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
									<path d="M6 3l5 5-5 5" stroke-linecap="round" stroke-linejoin="round" />
								</svg>
							</button>
						</div>
					</div>
				</div>
			</div>
		</section>
	@endif

	<!-- Sản phẩm nổi bật -->
	<section class="shell section">
		<div class="section-heading section-heading--split">
			<div class="section-heading__main">
				<p class="label label--mark">Bộ sưu tập</p>
				<h2 class="text-d3 section-heading__title">Tuyển chọn giày thể thao mới nhất</h2>
			</div>
			<p class="section-heading__aside">
				Chính hãng 100% từ Nike, Adidas, Puma, New Balance, Converse, Asics, Vans và Biti's — giao nhanh toàn quốc, đổi size miễn phí trong 7 ngày.
			</p>
		</div>

		<div
			class="product-grid product-grid--four home-range__grid"
			data-reveal-on-scroll
			data-reveal-stagger="60"
			data-reveal-threshold="0.03"
		>
			@forelse($featuredProducts as $product)
				@include('partials.product-card', ['product' => $product])
			@empty
				<p>Chưa có sản phẩm nào. Hãy chạy <code>php artisan migrate:fresh --seed</code> để nạp dữ liệu mẫu.</p>
			@endforelse
		</div>

		<div style="margin-top:2.5rem; display:flex; justify-content:center;">
			<a href="{{ route('shop.index') }}" class="button button--primary button--lg">
				<span class="button__label">Xem toàn bộ cửa hàng</span>
			</a>
		</div>
	</section>

	<!-- Danh mục & Mã giảm giá -->
	<section class="shell section" style="border-top:1px solid var(--color-rule);">
		<div class="section-heading section-heading--split">
			<div class="section-heading__main">
				<p class="label label--mark">Danh mục &amp; Ưu đãi</p>
				<h2 class="text-d3 section-heading__title">Khám phá theo bộ môn</h2>
			</div>
			<p class="section-heading__aside">
				Chọn đúng đôi giày cho từng mục đích tập luyện và phong cách hằng ngày của bạn.
			</p>
		</div>

		<div class="sz-grid sz-grid--3" style="margin-bottom:3rem;">
			@foreach($categories as $index => $category)
				<a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="sz-panel" style="text-decoration:none; color:inherit; display:flex; justify-content:space-between; align-items:center;">
					<div>
						<span class="index-no">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
						<h3 style="margin:0.4rem 0 0.25rem; font-size:1.2rem;">{{ $category->name }}</h3>
						<p class="data" style="margin:0; opacity:0.7;">{{ $category->products_count }} sản phẩm</p>
					</div>
					<span aria-hidden="true" style="font-size:1.3rem;">→</span>
				</a>
			@endforeach
		</div>

		@if($activeCoupons->isNotEmpty())
			<div class="sz-grid sz-grid--3">
				@foreach($activeCoupons as $coupon)
					<div class="notice" style="margin:0;">
						<p class="label label--mark label--signal">Mã giảm giá · {{ $coupon->type === 'percent' ? '-'.(int) $coupon->value.'%' : '-'.number_format((float) $coupon->value, 0, ',', '.').'đ' }}</p>
						<p class="notice__body notice__body--lead" style="font-weight:700; margin-top:0.4rem;">{{ $coupon->code }}</p>
						<p class="data" style="margin-top:0.25rem;">{{ $coupon->description ?? 'Nhập mã tại bước thanh toán để nhận ưu đãi.' }}</p>
					</div>
				@endforeach
			</div>
		@endif
	</section>
@endsection

@push('scripts')
	<script src="{{ asset('assets/frontend/js/slider.js') }}" defer></script>
@endpush
