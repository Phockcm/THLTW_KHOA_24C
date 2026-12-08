@extends('layouts.shop')

@section('title', 'Cửa hàng — Sneaker Zone')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/shop/css/pages/shop.css') }}" />
@endpush

@section('content')
	<section class="shop-masthead">
		<div class="shell">
			<nav class="breadcrumb data" aria-label="Breadcrumb">
				<ol class="breadcrumb__list">
					<li><a href="{{ route('home') }}" class="link-rule">Trang chủ</a></li>
					<li aria-hidden="true">/</li>
					<li><span class="breadcrumb__current" aria-current="page">Cửa hàng</span></li>
				</ol>
			</nav>

			<h1 class="text-d2 shop-masthead__title">Tất cả sản phẩm</h1>
			<p class="text-lead shop-masthead__lede">
				Khám phá toàn bộ bộ sưu tập giày chạy bộ, bóng rổ, bóng đá và sneaker lifestyle chính hãng tại Sneaker Zone.
			</p>
		</div>
	</section>

	<div class="shell shop-layout">
		<aside class="shop-filters">
			<div class="filter-panel" id="shop-filter-panel">
				<form action="{{ route('shop.index') }}" method="GET" class="filter-group">
					@if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}" /> @endif
					@if(request('brand')) <input type="hidden" name="brand" value="{{ request('brand') }}" /> @endif
					@if(request('gender')) <input type="hidden" name="gender" value="{{ request('gender') }}" /> @endif
					@if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}" /> @endif

					<label for="shop-search" class="label">Tìm kiếm</label>
					<div class="filter-search">
						<input
							id="shop-search"
							name="search"
							type="search"
							value="{{ request('search') }}"
							class="filter-search__input"
							placeholder="Tên giày, mã SKU..."
						/>
						<svg class="filter-search__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
							<circle cx="9" cy="9" r="6" />
							<path d="M13.5 13.5L17 17" stroke-linecap="round" />
						</svg>
					</div>
				</form>

				<fieldset class="filter-group">
					<legend class="label">Danh mục</legend>
					<ul class="filter-options">
						<li>
							<a href="{{ route('shop.index', request()->except(['category', 'page'])) }}" class="filter-option" aria-pressed="{{ !request('category') ? 'true' : 'false' }}" style="text-decoration:none;">
								<span>Tất cả sản phẩm</span>
							</a>
						</li>
						@foreach($categories as $cat)
							<li>
								<a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}" class="filter-option" aria-pressed="{{ request('category') === $cat->slug ? 'true' : 'false' }}" style="text-decoration:none;">
									<span>{{ $cat->name }}</span>
									<span class="filter-option__count" data-numeric>{{ $cat->products_count }}</span>
								</a>
							</li>
						@endforeach
					</ul>
				</fieldset>

				<fieldset class="filter-group">
					<legend class="label">Thương hiệu</legend>
					<ul class="filter-options">
						<li>
							<a href="{{ route('shop.index', request()->except(['brand', 'page'])) }}" class="filter-option" aria-pressed="{{ !request('brand') ? 'true' : 'false' }}" style="text-decoration:none;">
								<span>Tất cả thương hiệu</span>
							</a>
						</li>
						@foreach($brands as $brand)
							<li>
								<a href="{{ route('shop.index', array_merge(request()->except('page'), ['brand' => $brand->slug])) }}" class="filter-option" aria-pressed="{{ request('brand') === $brand->slug ? 'true' : 'false' }}" style="text-decoration:none;">
									<span>{{ $brand->name }}</span>
									<span class="filter-option__count" data-numeric>{{ $brand->products_count }}</span>
								</a>
							</li>
						@endforeach
					</ul>
				</fieldset>

				<fieldset class="filter-group">
					<legend class="label">Giới tính</legend>
					<ul class="filter-options">
						@foreach(['' => 'Tất cả', 'nam' => 'Nam', 'nữ' => 'Nữ', 'unisex' => 'Unisex'] as $value => $label)
							<li>
								<a href="{{ route('shop.index', $value === '' ? request()->except(['gender', 'page']) : array_merge(request()->except('page'), ['gender' => $value])) }}" class="filter-option" aria-pressed="{{ request('gender', '') === $value ? 'true' : 'false' }}" style="text-decoration:none;">
									<span>{{ $label }}</span>
								</a>
							</li>
						@endforeach
					</ul>
				</fieldset>
			</div>
		</aside>

		<div class="shop-results">
			<div class="shop-toolbar" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
				<p class="data" style="margin:0;">
					Hiển thị <strong>{{ $products->count() }}</strong> / {{ $products->total() }} sản phẩm
					@if(request()->anyFilled(['search', 'category', 'brand', 'gender']))
						· <a href="{{ route('shop.index') }}" class="link-rule">Xóa bộ lọc</a>
					@endif
				</p>

				<form action="{{ route('shop.index') }}" method="GET" style="display:flex; align-items:center; gap:0.5rem;">
					@foreach(request()->except(['sort', 'page']) as $k => $v)
						<input type="hidden" name="{{ $k }}" value="{{ $v }}" />
					@endforeach
					<label for="shop-sort" class="label" style="margin:0;">Sắp xếp</label>
					<select id="shop-sort" name="sort" class="sz-select" style="width:auto; padding:0.45rem 0.75rem;" onchange="this.form.submit()">
						<option value="latest" @selected($sort === 'latest')>Mới nhất</option>
						<option value="popular" @selected($sort === 'popular')>Xem nhiều nhất</option>
						<option value="price_asc" @selected($sort === 'price_asc')>Giá thấp → cao</option>
						<option value="price_desc" @selected($sort === 'price_desc')>Giá cao → thấp</option>
					</select>
				</form>
			</div>

			<div class="product-grid product-grid--three">
				@forelse($products as $product)
					@include('shop.partials.product-card', ['product' => $product])
				@empty
					<div class="sz-panel" style="grid-column:1 / -1; text-align:center; padding:3rem;">
						<p style="margin-bottom:1rem;">Không tìm thấy sản phẩm phù hợp với bộ lọc hiện tại.</p>
						<a href="{{ route('shop.index') }}" class="button button--primary button--md">
							<span class="button__label">Xem tất cả sản phẩm</span>
						</a>
					</div>
				@endforelse
			</div>

			@if($products->hasPages())
				<div class="sz-pagination" style="margin-top:2.5rem;">
					@if($products->onFirstPage())
						<span class="button button--outline button--md" style="opacity:0.4;">← Trước</span>
					@else
						<a href="{{ $products->previousPageUrl() }}" class="button button--outline button--md">← Trước</a>
					@endif

					<span class="data" style="display:inline-flex; align-items:center; padding:0 1rem;">
						Trang {{ $products->currentPage() }} / {{ $products->lastPage() }}
					</span>

					@if($products->hasMorePages())
						<a href="{{ $products->nextPageUrl() }}" class="button button--outline button--md">Sau →</a>
					@else
						<span class="button button--outline button--md" style="opacity:0.4;">Sau →</span>
					@endif
				</div>
			@endif
		</div>
	</div>
@endsection
