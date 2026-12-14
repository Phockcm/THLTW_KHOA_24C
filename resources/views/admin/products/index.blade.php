@extends('layouts.shop')

@section('title', 'Quản lý sản phẩm — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		@include('admin.partials.nav', ['heading' => 'Quản lý sản phẩm'])

		<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
			<form action="{{ route('admin.products.index') }}" method="GET" style="display:flex; gap:0.5rem;">
				<input type="search" name="search" value="{{ request('search') }}" class="sz-input" style="width:260px;" placeholder="Tìm tên hoặc SKU..." />
				<button type="submit" class="button button--outline button--md">Tìm</button>
			</form>
			<a href="{{ route('admin.products.create') }}" class="button button--primary button--md">+ Thêm sản phẩm</a>
		</div>

		<div class="sz-panel" style="overflow-x:auto;">
			<table class="sz-table">
				<thead>
					<tr>
						<th>Ảnh</th>
						<th>Sản phẩm</th>
						<th>Danh mục / Hãng</th>
						<th>Giá bán</th>
						<th>Tồn kho</th>
						<th>Thao tác</th>
					</tr>
				</thead>
				<tbody>
					@forelse($products as $product)
						<tr>
							<td>
								<img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" style="width:52px; height:52px; object-fit:cover; border-radius:6px;" />
							</td>
							<td>
								<strong>{{ $product->name }}</strong>
								<div class="data" style="font-size:0.8rem; opacity:0.7;">SKU: {{ $product->sku }}</div>
							</td>
							<td>{{ $product->category?->name }} · {{ $product->brand?->name }}</td>
							<td>
								<strong>{{ number_format($product->finalPrice(), 0, ',', '.') }}đ</strong>
								@if($product->sale_price)
									<div class="data" style="text-decoration:line-through; font-size:0.8rem; opacity:0.6;">{{ number_format((float) $product->price, 0, ',', '.') }}đ</div>
								@endif
							</td>
							<td>{{ $product->stock }}</td>
							<td>
								<div style="display:flex; gap:0.5rem; align-items:center;">
									<a href="{{ route('admin.products.edit', $product) }}" class="button button--outline button--sm">Sửa</a>
									<form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Xóa sản phẩm này?');">
										@csrf
										@method('DELETE')
										<button type="submit" class="button button--ghost button--sm" style="color:#b42318;">Xóa</button>
									</form>
								</div>
							</td>
						</tr>
					@empty
						<tr><td colspan="6">Chưa có sản phẩm nào.</td></tr>
					@endforelse
				</tbody>
			</table>
		</div>

		@if($products->hasPages())
			<div class="sz-pagination" style="margin-top:1.75rem;">
				@if(!$products->onFirstPage())
					<a href="{{ $products->previousPageUrl() }}" class="button button--outline button--sm">← Trước</a>
				@endif
				<span class="data" style="padding:0.4rem 0.8rem;">Trang {{ $products->currentPage() }} / {{ $products->lastPage() }}</span>
				@if($products->hasMorePages())
					<a href="{{ $products->nextPageUrl() }}" class="button button--outline button--sm">Sau →</a>
				@endif
			</div>
		@endif
	</div>
@endsection
