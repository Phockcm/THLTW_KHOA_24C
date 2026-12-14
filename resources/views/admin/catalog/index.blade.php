@extends('layouts.shop')

@section('title', 'Danh mục, Hãng & Coupon — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		@include('admin.partials.nav', ['heading' => 'Danh mục · Thương hiệu · Mã giảm giá'])

		<div class="sz-grid sz-grid--3" style="align-items:start;">
			<div class="sz-panel">
				<h2 style="margin-top:0; font-size:1.15rem;">Danh mục ({{ $categories->count() }})</h2>
				<form action="{{ route('admin.catalog.categories.store') }}" method="POST" style="display:flex; gap:0.5rem; margin-bottom:1rem;">
					@csrf
					<input type="text" name="name" class="sz-input" required placeholder="Tên danh mục..." />
					<button type="submit" class="button button--primary button--sm">Thêm</button>
				</form>
				@foreach($categories as $cat)
					<div style="display:flex; justify-content:space-between; align-items:center; padding:0.5rem 0; border-bottom:1px solid rgba(22,41,33,0.08);">
						<span>{{ $cat->name }} <small class="data">({{ $cat->products_count }})</small></span>
						<form action="{{ route('admin.catalog.categories.destroy', $cat) }}" method="POST">
							@csrf
							@method('DELETE')
							<button type="submit" class="button button--ghost button--sm" style="color:#b42318;">Xóa</button>
						</form>
					</div>
				@endforeach
			</div>

			<div class="sz-panel">
				<h2 style="margin-top:0; font-size:1.15rem;">Thương hiệu ({{ $brands->count() }})</h2>
				<form action="{{ route('admin.catalog.brands.store') }}" method="POST" style="display:flex; gap:0.5rem; margin-bottom:1rem;">
					@csrf
					<input type="text" name="name" class="sz-input" required placeholder="Tên hãng..." />
					<button type="submit" class="button button--primary button--sm">Thêm</button>
				</form>
				@foreach($brands as $brand)
					<div style="display:flex; justify-content:space-between; align-items:center; padding:0.5rem 0; border-bottom:1px solid rgba(22,41,33,0.08);">
						<span>{{ $brand->name }} <small class="data">({{ $brand->products_count }})</small></span>
						<form action="{{ route('admin.catalog.brands.destroy', $brand) }}" method="POST">
							@csrf
							@method('DELETE')
							<button type="submit" class="button button--ghost button--sm" style="color:#b42318;">Xóa</button>
						</form>
					</div>
				@endforeach
			</div>

			<div class="sz-panel">
				<h2 style="margin-top:0; font-size:1.15rem;">Mã giảm giá ({{ $coupons->count() }})</h2>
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
				@foreach($coupons as $coupon)
					<div style="display:flex; justify-content:space-between; align-items:center; padding:0.5rem 0; border-bottom:1px solid rgba(22,41,33,0.08);">
						<span><strong>{{ $coupon->code }}</strong> <small class="data">({{ $coupon->type === 'percent' ? $coupon->value.'%' : number_format((float) $coupon->value, 0, ',', '.').'đ' }})</small></span>
						<form action="{{ route('admin.catalog.coupons.destroy', $coupon) }}" method="POST">
							@csrf
							@method('DELETE')
							<button type="submit" class="button button--ghost button--sm" style="color:#b42318;">Xóa</button>
						</form>
					</div>
				@endforeach
			</div>
		</div>
	</div>
@endsection
