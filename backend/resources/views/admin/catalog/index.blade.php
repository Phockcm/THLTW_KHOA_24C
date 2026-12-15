@extends('layouts.admin')

@section('title', 'Danh mục, Hãng & Coupon — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		@include('admin.partials.nav', ['heading' => $showTrashed ? 'Danh mục · Hãng · Coupon đã xóa tạm' : 'Danh mục · Thương hiệu · Mã giảm giá'])

		<div style="display:flex; gap:0.5rem; margin-bottom:1.5rem;">
			<a href="{{ route('admin.catalog.index') }}" class="button {{ !$showTrashed ? 'button--primary' : 'button--outline' }} button--sm">Đang hoạt động</a>
			<a href="{{ route('admin.catalog.index', ['trashed' => 1]) }}" class="button {{ $showTrashed ? 'button--primary' : 'button--outline' }} button--sm">
				Đã xóa tạm ({{ $trashedCount }})
			</a>
		</div>

		<div class="sz-grid sz-grid--3" style="align-items:start;">
			<!-- Danh mục -->
			<div class="sz-panel">
				<h2 style="margin-top:0; font-size:1.15rem;">Danh mục ({{ $categories->count() }})</h2>
				@if(!$showTrashed)
					<form action="{{ route('admin.catalog.categories.store') }}" method="POST" style="display:flex; gap:0.5rem; margin-bottom:1rem;">
						@csrf
						<input type="text" name="name" class="sz-input" required placeholder="Tên danh mục mới..." />
						<button type="submit" class="button button--primary button--sm">Thêm</button>
					</form>
				@endif
				@forelse($categories as $cat)
					<div style="padding:0.65rem 0; border-bottom:1px solid rgba(22,41,33,0.08);">
						@if($showTrashed)
							<div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem;">
								<span>{{ $cat->name }}</span>
								<div style="display:flex; gap:0.35rem;">
									<form action="{{ route('admin.catalog.categories.restore', $cat->id) }}" method="POST">@csrf @method('PATCH')<button class="button button--primary button--sm">Khôi phục</button></form>
									<form action="{{ route('admin.catalog.categories.force-delete', $cat->id) }}" method="POST">@csrf @method('DELETE')<button class="button button--ghost button--sm" style="color:#b42318;">Xóa hẳn</button></form>
								</div>
							</div>
						@else
							<div style="display:flex; gap:0.4rem; align-items:center;">
								<form action="{{ route('admin.catalog.categories.update', $cat) }}" method="POST" style="display:flex; gap:0.35rem; flex:1;">
									@csrf @method('PATCH')
									<input type="text" name="name" value="{{ $cat->name }}" class="sz-input" style="padding:0.35rem 0.5rem; font-size:0.88rem;" required />
									<button type="submit" class="button button--outline button--sm">Lưu</button>
								</form>
								<form action="{{ route('admin.catalog.categories.destroy', $cat) }}" method="POST">
									@csrf @method('DELETE')
									<button type="submit" class="button button--ghost button--sm" style="color:#b42318;">Xóa</button>
								</form>
							</div>
						@endif
					</div>
				@empty
					<p class="data">Trống.</p>
				@endforelse
			</div>

			<!-- Thương hiệu -->
			<div class="sz-panel">
				<h2 style="margin-top:0; font-size:1.15rem;">Thương hiệu ({{ $brands->count() }})</h2>
				@if(!$showTrashed)
					<form action="{{ route('admin.catalog.brands.store') }}" method="POST" style="display:flex; gap:0.5rem; margin-bottom:1rem;">
						@csrf
						<input type="text" name="name" class="sz-input" required placeholder="Tên hãng mới..." />
						<button type="submit" class="button button--primary button--sm">Thêm</button>
					</form>
				@endif
				@forelse($brands as $brand)
					<div style="padding:0.65rem 0; border-bottom:1px solid rgba(22,41,33,0.08);">
						@if($showTrashed)
							<div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem;">
								<span>{{ $brand->name }}</span>
								<div style="display:flex; gap:0.35rem;">
									<form action="{{ route('admin.catalog.brands.restore', $brand->id) }}" method="POST">@csrf @method('PATCH')<button class="button button--primary button--sm">Khôi phục</button></form>
									<form action="{{ route('admin.catalog.brands.force-delete', $brand->id) }}" method="POST">@csrf @method('DELETE')<button class="button button--ghost button--sm" style="color:#b42318;">Xóa hẳn</button></form>
								</div>
							</div>
						@else
							<div style="display:flex; gap:0.4rem; align-items:center;">
								<form action="{{ route('admin.catalog.brands.update', $brand) }}" method="POST" style="display:flex; gap:0.35rem; flex:1;">
									@csrf @method('PATCH')
									<input type="text" name="name" value="{{ $brand->name }}" class="sz-input" style="padding:0.35rem 0.5rem; font-size:0.88rem;" required />
									<button type="submit" class="button button--outline button--sm">Lưu</button>
								</form>
								<form action="{{ route('admin.catalog.brands.destroy', $brand) }}" method="POST">
									@csrf @method('DELETE')
									<button type="submit" class="button button--ghost button--sm" style="color:#b42318;">Xóa</button>
								</form>
							</div>
						@endif
					</div>
				@empty
					<p class="data">Trống.</p>
				@endforelse
			</div>

			<!-- Mã giảm giá -->
			<div class="sz-panel">
				<h2 style="margin-top:0; font-size:1.15rem;">Mã giảm giá ({{ $coupons->count() }})</h2>
				@if(!$showTrashed)
					<form action="{{ route('admin.catalog.coupons.store') }}" method="POST" style="display:flex; flex-direction:column; gap:0.5rem; margin-bottom:1rem;">
						@csrf
						<input type="text" name="code" class="sz-input" required placeholder="Mã (VD: TET2026)" />
						<div style="display:flex; gap:0.5rem;">
							<select name="type" class="sz-select">
								<option value="fixed">Giảm VNĐ</option>
								<option value="percent">Giảm %</option>
							</select>
							<input type="number" name="value" class="sz-input" required min="1" placeholder="Giá trị" />
						</div>
						<button type="submit" class="button button--primary button--sm">Tạo mã</button>
					</form>
				@endif
				@forelse($coupons as $coupon)
					<div style="padding:0.65rem 0; border-bottom:1px solid rgba(22,41,33,0.08);">
						@if($showTrashed)
							<div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem;">
								<strong>{{ $coupon->code }}</strong>
								<div style="display:flex; gap:0.35rem;">
									<form action="{{ route('admin.catalog.coupons.restore', $coupon->id) }}" method="POST">@csrf @method('PATCH')<button class="button button--primary button--sm">Khôi phục</button></form>
									<form action="{{ route('admin.catalog.coupons.force-delete', $coupon->id) }}" method="POST">@csrf @method('DELETE')<button class="button button--ghost button--sm" style="color:#b42318;">Xóa hẳn</button></form>
								</div>
							</div>
						@else
							<form action="{{ route('admin.catalog.coupons.update', $coupon) }}" method="POST" style="display:flex; gap:0.35rem; align-items:center; flex-wrap:wrap;">
								@csrf @method('PATCH')
								<input type="text" name="code" value="{{ $coupon->code }}" class="sz-input" style="width:95px; padding:0.35rem 0.5rem; font-size:0.85rem;" required />
								<select name="type" class="sz-select" style="width:70px; padding:0.35rem;">
									<option value="fixed" @selected($coupon->type === 'fixed')>đ</option>
									<option value="percent" @selected($coupon->type === 'percent')>%</option>
								</select>
								<input type="number" name="value" value="{{ (int) $coupon->value }}" class="sz-input" style="width:80px; padding:0.35rem 0.5rem; font-size:0.85rem;" required />
								<button type="submit" class="button button--outline button--sm">Lưu</button>
							</form>
							<form action="{{ route('admin.catalog.coupons.destroy', $coupon) }}" method="POST" style="margin-top:0.35rem;">
								@csrf @method('DELETE')
								<button type="submit" class="button button--ghost button--sm" style="color:#b42318; padding:0;">Xóa tạm</button>
							</form>
						@endif
					</div>
				@empty
					<p class="data">Trống.</p>
				@endforelse
			</div>
		</div>
	</div>
@endsection
