@extends('layouts.shop')

@section('title', 'Cửa hàng — Sneaker Zone')

@section('content')
	<section style="background:#f5f2eb; padding:2.5rem 0; border-bottom:1px solid rgba(22,41,33,0.08);">
		<div class="shell" style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:1rem;">
			<div>
				<span class="label">CỬA HÀNG SNEAKER ZONE</span>
				<h1 style="margin:0.35rem 0 0;">Tất cả giày thể thao</h1>
			</div>
			<form action="{{ route('shop.index') }}" method="GET" style="display:flex; gap:0.65rem; flex-wrap:wrap; align-items:center;">
				@if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}" /> @endif
				@if(request('brand')) <input type="hidden" name="brand" value="{{ request('brand') }}" /> @endif
				@if(request('gender')) <input type="hidden" name="gender" value="{{ request('gender') }}" /> @endif
				<input type="search" name="search" value="{{ request('search') }}" placeholder="Tìm tên giày, SKU..." class="sz-input" style="width:220px;" />
				<select name="sort" class="sz-select" style="width:190px;" onchange="this.form.submit()">
					<option value="latest" @selected($sort === 'latest')>Mới nhất</option>
					<option value="popular" @selected($sort === 'popular')>Xem nhiều nhất</option>
					<option value="price_asc" @selected($sort === 'price_asc')>Giá thấp → cao</option>
					<option value="price_desc" @selected($sort === 'price_desc')>Giá cao → thấp</option>
				</select>
				<button type="submit" class="btn btn--primary">Lọc</button>
			</form>
		</div>
	</section>

	<div class="shell sz-shop-layout">
		<aside>
			<div class="sz-filter-card">
				<p class="label">Danh mục</p>
				<ul class="sz-filter-list">
					<li>
						<a href="{{ route('shop.index', request()->except(['category', 'page'])) }}" class="sz-filter-link @if(!request('category')) sz-filter-link--active @endif">
							<span>Tất cả</span>
						</a>
					</li>
					@foreach($categories as $cat)
						<li>
							<a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}" class="sz-filter-link @if(request('category') === $cat->slug) sz-filter-link--active @endif">
								<span>{{ $cat->name }}</span>
								<small>{{ $cat->products_count }}</small>
							</a>
						</li>
					@endforeach
				</ul>

				<p class="label">Thương hiệu</p>
				<ul class="sz-filter-list">
					<li>
						<a href="{{ route('shop.index', request()->except(['brand', 'page'])) }}" class="sz-filter-link @if(!request('brand')) sz-filter-link--active @endif">
							<span>Tất cả</span>
						</a>
					</li>
					@foreach($brands as $brand)
						<li>
							<a href="{{ route('shop.index', array_merge(request()->except('page'), ['brand' => $brand->slug])) }}" class="sz-filter-link @if(request('brand') === $brand->slug) sz-filter-link--active @endif">
								<span>{{ $brand->name }}</span>
								<small>{{ $brand->products_count }}</small>
							</a>
						</li>
					@endforeach
				</ul>

				<p class="label">Giới tính</p>
				<ul class="sz-filter-list" style="margin-bottom:0;">
					@foreach(['' => 'Tất cả', 'nam' => 'Nam', 'nữ' => 'Nữ', 'unisex' => 'Unisex'] as $value => $label)
						<li>
							<a href="{{ route('shop.index', $value === '' ? request()->except(['gender', 'page']) : array_merge(request()->except('page'), ['gender' => $value])) }}" class="sz-filter-link @if(request('gender', '') === $value) sz-filter-link--active @endif">
								<span>{{ $label }}</span>
							</a>
						</li>
					@endforeach
				</ul>
			</div>
		</aside>

		<div>
			<p style="margin:0 0 1.25rem; color:#5a6560; font-size:0.92rem;">
				Hiển thị <strong>{{ $products->count() }}</strong> / {{ $products->total() }} sản phẩm
				@if(request()->anyFilled(['search', 'category', 'brand', 'gender']))
					— <a href="{{ route('shop.index') }}" class="link-rule">Xóa bộ lọc</a>
				@endif
			</p>

			<div class="sz-grid sz-grid--3">
				@forelse($products as $product)
					@include('shop.partials.product-card', ['product' => $product])
				@empty
					<div class="sz-panel" style="grid-column:1 / -1; text-align:center; padding:3rem;">
						<p style="margin-bottom:1rem;">Không tìm thấy sản phẩm phù hợp với bộ lọc hiện tại.</p>
						<a href="{{ route('shop.index') }}" class="btn btn--primary">Xem tất cả sản phẩm</a>
					</div>
				@endforelse
			</div>

			@if($products->hasPages())
				<div class="sz-pagination">
					@if($products->onFirstPage())
						<span class="btn btn--secondary" style="opacity:0.45;">← Trước</span>
					@else
						<a href="{{ $products->previousPageUrl() }}" class="btn btn--secondary">← Trước</a>
					@endif

					<span class="btn btn--ghost">Trang {{ $products->currentPage() }} / {{ $products->lastPage() }}</span>

					@if($products->hasMorePages())
						<a href="{{ $products->nextPageUrl() }}" class="btn btn--secondary">Sau →</a>
					@else
						<span class="btn btn--secondary" style="opacity:0.45;">Sau →</span>
					@endif
				</div>
			@endif
		</div>
	</div>
@endsection
