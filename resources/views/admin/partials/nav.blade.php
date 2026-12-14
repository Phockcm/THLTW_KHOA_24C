<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:2rem; padding-bottom:1.25rem; border-bottom:1px solid var(--color-rule);">
	<div>
		<p class="label label--mark">Khu vực quản trị</p>
		<h1 class="text-d3" style="margin:0.25rem 0 0;">{{ $heading }}</h1>
	</div>
	<div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
		<a href="{{ route('admin.dashboard') }}" class="button {{ request()->routeIs('admin.dashboard') ? 'button--primary' : 'button--outline' }} button--sm">Tổng quan</a>
		<a href="{{ route('admin.products.index') }}" class="button {{ request()->routeIs('admin.products.*') ? 'button--primary' : 'button--outline' }} button--sm">Sản phẩm</a>
		<a href="{{ route('admin.orders.index') }}" class="button {{ request()->routeIs('admin.orders.*') ? 'button--primary' : 'button--outline' }} button--sm">Đơn hàng</a>
		<a href="{{ route('admin.catalog.index') }}" class="button {{ request()->routeIs('admin.catalog.*') ? 'button--primary' : 'button--outline' }} button--sm">Danh mục · Hãng · Coupon</a>
	</div>
</div>
