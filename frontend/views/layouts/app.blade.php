<!doctype html>
<html lang="vi">
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<title>@yield('title', 'Sneaker Zone — Shop Giày Thể Thao Chính Hãng')</title>
		<meta name="description" content="Sneaker Zone — Cửa hàng giày thể thao chính hãng Nike, Adidas, Puma, New Balance, Converse, Asics, Vans, Biti's." />
		<meta name="theme-color" content="#1c4032" />
		<link rel="icon" href="{{ asset('assets/frontend/favicon.svg') }}" type="image/svg+xml" />

		<link rel="preconnect" href="https://fonts.googleapis.com" />
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
		<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

		<link rel="stylesheet" href="{{ asset('assets/frontend/css/main.css') }}" />
		@stack('styles')
		<link rel="stylesheet" href="{{ asset('assets/frontend/css/sneaker-theme.css') }}" />
		<script>
			(function () {
				var saved = localStorage.getItem('sz_theme');
				var theme = saved || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
				document.documentElement.setAttribute('data-theme', theme);
			})();
		</script>
	</head>

	<body @if(!empty($fullBleed)) data-full-bleed @endif>
		<div class="page">
			<a href="#main" class="skip-link visually-hidden-focusable">Chuyển tới nội dung chính</a>

			<header class="site-header @if(!empty($fullBleed)) site-header--over-media @endif" data-site-header>
				<nav class="site-header__inner" aria-label="Điều hướng chính">
					<div class="site-header__bar">
						<a href="{{ route('home') }}" aria-label="Sneaker Zone — Trang chủ" data-nav-plain>
							<span class="logo">
								<span class="logo__mark" aria-hidden="true">SZ</span>
								<span class="logo__name">Sneaker Zone</span>
							</span>
						</a>

						<ul class="primary-nav">
							<li>
								<a href="{{ route('home') }}" class="nav-link" @if(request()->routeIs('home')) aria-current="page" @endif data-nav-plain>Trang chủ</a>
							</li>
							<li>
								<a href="{{ route('shop.index') }}" class="nav-link" data-mega-trigger="shop" aria-expanded="false" aria-controls="mega-shop" @if(request()->routeIs('shop.*')) aria-current="page" @endif>Sản phẩm</a>
							</li>
							<li>
								<a href="{{ route('shop.index', ['sort' => 'popular']) }}" class="nav-link" data-nav-plain>Bán chạy</a>
							</li>
							<li>
								<a href="{{ route('contact') }}" class="nav-link" @if(request()->routeIs('contact')) aria-current="page" @endif data-nav-plain>Liên hệ</a>
							</li>
						</ul>

						<div class="header-tools">
							<button
								type="button"
								class="nav-link sz-theme-toggle"
								data-theme-toggle
								aria-label="Chuyển đổi giao diện Sáng / Tối"
								title="Chuyển chế độ Sáng / Tối"
							>
								<svg class="nav-link__icon sz-icon-moon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M16.5 11.8A6.8 6.8 0 018.2 3.5a6.8 6.8 0 108.3 8.3z" stroke-linejoin="round" /></svg>
								<svg class="nav-link__icon sz-icon-sun" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="10" cy="10" r="3.5" /><path d="M10 2.5v2M10 15.5v2M2.5 10h2M15.5 10h2M4.7 4.7l1.4 1.4M13.9 13.9l1.4 1.4M15.3 4.7l-1.4 1.4M6.1 13.9l-1.4 1.4" stroke-linecap="round" /></svg>
								<span data-theme-label>Tối</span>
							</button>

							<button
								type="button"
								class="nav-link header-tools__optional"
								data-overlay-open="search"
								aria-expanded="false"
								aria-controls="site-search-overlay"
							>
								<svg class="nav-link__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="9" cy="9" r="6" /><path d="M13.5 13.5L17 17" stroke-linecap="round" /></svg>
								Tìm kiếm
							</button>

							@auth
								<a href="{{ route('account.index') }}" class="nav-link header-tools__optional" data-nav-plain>
									<svg class="nav-link__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="10" cy="7" r="3.25" /><path d="M3.75 17c0-3.2 2.8-5.25 6.25-5.25S16.25 13.8 16.25 17" stroke-linecap="round" /></svg>
									{{ auth()->user()->name }}
								</a>
							@else
								<a href="{{ route('login') }}" class="nav-link header-tools__optional" data-nav-plain>
									<svg class="nav-link__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="10" cy="7" r="3.25" /><path d="M3.75 17c0-3.2 2.8-5.25 6.25-5.25S16.25 13.8 16.25 17" stroke-linecap="round" /></svg>
									Đăng nhập
								</a>
							@endauth

							<a href="{{ route('cart.index') }}" class="nav-link nav-link--emphasis" data-nav-plain>
								<svg class="nav-link__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M4.5 6.5h11l-1 9.5h-9z" stroke-linejoin="round" /><path d="M7.5 6.5V5a2.5 2.5 0 015 0v1.5" stroke-linecap="round" /></svg>
								Giỏ hàng
								@if($cartCount > 0)
									<span class="sz-badge-count">{{ $cartCount }}</span>
								@endif
							</a>

							<button
								type="button"
								class="menu-toggle"
								data-overlay-open="mobile-nav"
								aria-expanded="false"
								aria-controls="mobile-nav-overlay"
								aria-label="Mở menu"
							>
								<span class="menu-toggle__bar"></span>
								<span class="menu-toggle__bar"></span>
							</button>
						</div>
					</div>
				</nav>

				<div class="mega-panel" id="mega-shop" data-mega-panel="shop" role="region" aria-label="Danh mục sản phẩm">
					<div class="mega-panel__inner">
						<p class="label mega-panel__heading">Danh mục giày</p>

						<ul class="mega-index">
							@foreach($navCategories as $index => $cat)
								<li class="mega-index__item">
									<a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="mega-index__link">
										<span class="index-no">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
										<span class="mega-index__name">{{ $cat->name }}</span>
									</a>
								</li>
							@endforeach
						</ul>

						<div class="mega-featured">
							<p class="label">Thương hiệu nổi bật</p>
							<div style="display:flex; flex-wrap:wrap; gap:0.5rem; margin-top:0.75rem;">
								@foreach($navBrands as $brand)
									<a href="{{ route('shop.index', ['brand' => $brand->slug]) }}" class="chip">{{ $brand->name }}</a>
								@endforeach
							</div>
						</div>
					</div>
				</div>
			</header>

			<!-- Mobile menu -->
			<div class="overlay overlay--nav" id="mobile-nav-overlay" data-overlay="mobile-nav" hidden>
				<button type="button" class="overlay__scrim" data-overlay-close tabindex="-1" aria-label="Đóng menu"></button>
				<div class="overlay__panel" data-overlay-panel role="dialog" aria-modal="true" aria-label="Menu">
					<nav class="shell" aria-label="Di động">
						<ul>
							<li><a href="{{ route('home') }}" class="mobile-nav__link" style="--row-index: 0">Trang chủ</a></li>
							<li><a href="{{ route('shop.index') }}" class="mobile-nav__link" style="--row-index: 1">Sản phẩm</a></li>
							<li><a href="{{ route('cart.index') }}" class="mobile-nav__link" style="--row-index: 2">Giỏ hàng ({{ $cartCount }})</a></li>
							<li><a href="{{ auth()->check() ? route('account.index') : route('login') }}" class="mobile-nav__link" style="--row-index: 3">{{ auth()->check() ? 'Tài khoản' : 'Đăng nhập' }}</a></li>
							<li><a href="{{ route('contact') }}" class="mobile-nav__link" style="--row-index: 4">Liên hệ</a></li>
						</ul>
					</nav>
				</div>
			</div>

			<!-- Search overlay -->
			<div class="overlay overlay--search" id="site-search-overlay" data-overlay="search" hidden>
				<button type="button" class="overlay__scrim" data-overlay-close tabindex="-1" aria-label="Đóng tìm kiếm"></button>
				<div class="overlay__panel" data-overlay-panel role="dialog" aria-modal="true" aria-label="Tìm kiếm">
					<div class="shell">
						<form role="search" action="{{ route('shop.index') }}" method="GET">
							<label for="site-search" class="label">Tìm kiếm giày thể thao</label>
							<div class="search-field">
								<svg class="search-field__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
									<circle cx="9" cy="9" r="6" />
									<path d="M13.5 13.5L17 17" stroke-linecap="round" />
								</svg>
								<input
									id="site-search"
									name="search"
									type="search"
									value="{{ request('search') }}"
									class="search-field__input"
									placeholder="Nhập tên giày hoặc mã SKU..."
									autocomplete="off"
									data-overlay-autofocus
								/>
								<button type="button" class="search-field__close" data-overlay-close aria-label="Đóng">
									<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" style="width:1.25rem;height:1.25rem">
										<path d="M5 5l10 10M15 5L5 15" stroke-linecap="round" />
									</svg>
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>

			<main class="page__main" id="main">
				@if(session('success') || session('error') || $errors->any())
					<div class="shell" style="@if(!empty($fullBleed)) position:relative; z-index:5; margin-top:5rem; @endif">
						@if(session('success'))
							<div class="flash-banner flash-banner--success" role="status">
								<span>{{ session('success') }}</span>
							</div>
						@endif
						@if(session('error') || $errors->any())
							<div class="flash-banner flash-banner--error" role="alert">
								<span>{{ session('error') ?? $errors->first() }}</span>
							</div>
						@endif
					</div>
				@endif

				@yield('content')
			</main>

			<footer class="site-footer" data-surface="dark">
				<div class="shell site-footer__inner">
					<div class="footer-columns">
						<div class="footer-columns__identity">
							<span class="logo logo--light">
								<span class="logo__mark" aria-hidden="true">SZ</span>
								<span class="logo__name">Sneaker Zone</span>
							</span>
							<p class="footer-columns__description">
								Cửa hàng giày thể thao chính hãng — tuyển chọn những đôi giày chạy bộ, bóng rổ, bóng đá và sneaker lifestyle tốt nhất từ các thương hiệu hàng đầu.
							</p>
							<address class="footer-columns__address">
								<p>128 Nguyễn Huệ, Quận 1</p>
								<p>TP. Hồ Chí Minh</p>
							</address>
							<div class="footer-columns__contact">
								<a href="tel:0901234567" class="link-rule">0901 234 567</a>
								<a href="mailto:support@sneakerzone.test" class="link-rule">support@sneakerzone.test</a>
							</div>
						</div>

						<div>
							<h3 class="footer-column__heading">Danh mục</h3>
							<ul class="footer-column__list">
								<li><a href="{{ route('shop.index') }}" class="footer-column__link">Tất cả sản phẩm</a></li>
								@foreach($navCategories->take(5) as $cat)
									<li><a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="footer-column__link">{{ $cat->name }}</a></li>
								@endforeach
							</ul>
						</div>

						<div>
							<h3 class="footer-column__heading">Thương hiệu</h3>
							<ul class="footer-column__list">
								@foreach($navBrands->take(5) as $brand)
									<li><a href="{{ route('shop.index', ['brand' => $brand->slug]) }}" class="footer-column__link">{{ $brand->name }}</a></li>
								@endforeach
							</ul>
						</div>

						<div>
							<h3 class="footer-column__heading">Tài khoản</h3>
							<ul class="footer-column__list">
								<li><a href="{{ route('cart.index') }}" class="footer-column__link">Giỏ hàng</a></li>
								@auth
									<li><a href="{{ route('account.index') }}" class="footer-column__link">Hồ sơ &amp; Đơn hàng</a></li>
								@else
									<li><a href="{{ route('login') }}" class="footer-column__link">Đăng nhập</a></li>
									<li><a href="{{ route('register') }}" class="footer-column__link">Đăng ký</a></li>
								@endauth
								<li><a href="{{ route('contact') }}" class="footer-column__link">Liên hệ hỗ trợ</a></li>
							</ul>
						</div>
					</div>

					<div class="footer-hours">
						<div class="footer-hours__slot">
							<p class="footer-hours__days">Thứ 2 – Thứ 6</p>
							<p class="footer-hours__time" data-numeric>08:30 – 21:00</p>
						</div>
						<div class="footer-hours__slot">
							<p class="footer-hours__days">Thứ 7 – Chủ nhật</p>
							<p class="footer-hours__time" data-numeric>09:00 – 21:30</p>
						</div>
						<div class="footer-hours__slot">
							<p class="footer-hours__days">Miễn phí vận chuyển</p>
							<p class="footer-hours__time" data-numeric>Đơn từ 1.500.000đ</p>
						</div>
						<div class="footer-hours__slot">
							<p class="footer-hours__days">Đổi trả dễ dàng</p>
							<p class="footer-hours__time" data-numeric>Trong 7 ngày</p>
						</div>
					</div>

					<div class="footer-legal">
						<div class="footer-legal__meta">
							<p class="footer-legal__copyright">© {{ date('Y') }} Sneaker Zone — Đồ án Web Laravel 13.</p>
							<div class="footer-legal__links">
								<a href="{{ route('shop.index') }}" class="footer-legal__link">Cửa hàng</a>
								<a href="{{ route('contact') }}" class="footer-legal__link">Liên hệ</a>
							</div>
						</div>
					</div>
				</div>
			</footer>

			<div class="toast-region" data-toast-region role="status" aria-live="polite"></div>
		</div>

		<script src="{{ asset('assets/frontend/js/toasts.js') }}" defer></script>
		<script src="{{ asset('assets/frontend/js/header.js') }}" defer></script>
		<script src="{{ asset('assets/frontend/js/overlays.js') }}" defer></script>
		<script src="{{ asset('assets/frontend/js/reveal.js') }}" defer></script>
		<script>
			document.addEventListener('DOMContentLoaded', function () {
				var root = document.documentElement;
				var btns = document.querySelectorAll('[data-theme-toggle]');
				function syncLabels() {
					var isDark = root.getAttribute('data-theme') === 'dark';
					btns.forEach(function (btn) {
						var label = btn.querySelector('[data-theme-label]');
						if (label) {
							label.textContent = isDark ? 'Sáng' : 'Tối';
						}
						btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
					});
				}
				syncLabels();
				btns.forEach(function (btn) {
					btn.addEventListener('click', function () {
						var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
						root.setAttribute('data-theme', next);
						localStorage.setItem('sz_theme', next);
						syncLabels();
					});
				});
			});
		</script>
		@stack('scripts')
	</body>
</html>
