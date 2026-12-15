<!doctype html>
<html lang="vi">
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<title>@yield('title', 'Quản trị hệ thống — Sneaker Zone')</title>
		<link rel="icon" href="{{ asset('assets/frontend/favicon.svg') }}" type="image/svg+xml" />
		<link rel="preconnect" href="https://fonts.googleapis.com" />
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
		<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
		<link rel="stylesheet" href="{{ asset('assets/admin/admin.css') }}" />
		<script>
			(function () {
				var saved = localStorage.getItem('sz_theme');
				var theme = saved || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
				document.documentElement.setAttribute('data-theme', theme);
			})();
		</script>
	</head>
	<body>
		<div class="adm-shell">
			<aside class="adm-sidebar">
				<a href="{{ route('admin.dashboard') }}" class="adm-brand">
					<span class="adm-brand__mark">SZ</span>
					<div>
						<div style="font-weight:800; line-height:1.1;">Sneaker Zone</div>
						<div style="font-size:0.72rem; opacity:0.7;">Hệ thống quản trị</div>
					</div>
				</a>

				<div class="adm-nav-group">Bán hàng</div>
				<a href="{{ route('admin.dashboard') }}" class="adm-nav-link {{ request()->routeIs('admin.dashboard') ? 'adm-nav-link--active' : '' }}">Tổng quan</a>
				<a href="{{ route('admin.pos.index') }}" class="adm-nav-link {{ request()->routeIs('admin.pos.*') ? 'adm-nav-link--active' : '' }}">
					<span>Thanh toán tại quầy (POS)</span>
					<span style="font-size:0.7rem; padding:0.1rem 0.45rem; border-radius:999px; background:rgba(255,255,255,0.16);">Mới</span>
				</a>
				<a href="{{ route('admin.orders.index') }}" class="adm-nav-link {{ request()->routeIs('admin.orders.*') ? 'adm-nav-link--active' : '' }}">Quản lý đơn hàng</a>

				<div class="adm-nav-group">Kho hàng &amp; Danh mục</div>
				<a href="{{ route('admin.products.index') }}" class="adm-nav-link {{ request()->routeIs('admin.products.*') ? 'adm-nav-link--active' : '' }}">Sản phẩm</a>
				<a href="{{ route('admin.catalog.index') }}" class="adm-nav-link {{ request()->routeIs('admin.catalog.*') ? 'adm-nav-link--active' : '' }}">Danh mục · Hãng · Coupon</a>

				<div class="adm-nav-group">Khách hàng &amp; Hệ thống</div>
				<a href="{{ route('admin.customers.index') }}" class="adm-nav-link {{ request()->routeIs('admin.customers.*') ? 'adm-nav-link--active' : '' }}">Khách hàng</a>
				<a href="{{ route('admin.comments.index') }}" class="adm-nav-link {{ request()->routeIs('admin.comments.*') ? 'adm-nav-link--active' : '' }}">Bình luận &amp; Đánh giá</a>
				@if(auth()->user()?->isAdmin())
					<a href="{{ route('admin.users.index') }}" class="adm-nav-link {{ request()->routeIs('admin.users.*') ? 'adm-nav-link--active' : '' }}">Người dùng &amp; Phân quyền</a>
				@endif

				<div style="margin-top:auto; padding-top:1rem; border-top:1px solid rgba(255,255,255,0.1);">
					<a href="{{ route('home') }}" target="_blank" rel="noopener" class="adm-nav-link">Mở trang cửa hàng ↗</a>
				</div>
			</aside>

			<div class="adm-main">
				<header class="adm-topbar">
					<div>
						<strong>{{ auth()->user()?->name }}</strong>
						<span class="badge" style="margin-left:0.4rem;">{{ auth()->user()?->roleLabel() }}</span>
					</div>
					<div class="adm-topbar__actions">
						<button type="button" class="button button--outline button--sm" data-theme-toggle>
							<span data-theme-label>Chế độ Tối</span>
						</button>
						<form action="{{ route('logout') }}" method="POST" style="margin:0;">
							@csrf
							<button type="submit" class="button button--outline button--sm">Đăng xuất</button>
						</form>
					</div>
				</header>

				<main class="adm-content">
					@if(session('success'))
						<div class="flash-banner flash-banner--success" role="status">{{ session('success') }}</div>
					@endif
					@if(session('error'))
						<div class="flash-banner flash-banner--error" role="alert">{{ session('error') }}</div>
					@endif
					@if($errors->any())
						<div class="flash-banner flash-banner--error" role="alert">{{ $errors->first() }}</div>
					@endif

					@yield('content')
				</main>
			</div>
		</div>

		<script>
			document.addEventListener('DOMContentLoaded', function () {
				var root = document.documentElement;
				var btns = document.querySelectorAll('[data-theme-toggle]');
				function sync() {
					var isDark = root.getAttribute('data-theme') === 'dark';
					btns.forEach(function (b) {
						var l = b.querySelector('[data-theme-label]');
						if (l) l.textContent = isDark ? 'Chế độ Sáng' : 'Chế độ Tối';
					});
				}
				sync();
				btns.forEach(function (b) {
					b.addEventListener('click', function () {
						var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
						root.setAttribute('data-theme', next);
						localStorage.setItem('sz_theme', next);
						sync();
					});
				});
			});
		</script>
		@stack('scripts')
	</body>
</html>
