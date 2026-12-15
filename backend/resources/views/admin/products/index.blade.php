@extends('layouts.admin')

@section('title', 'Quản lý sản phẩm — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		@include('admin.partials.nav', ['heading' => $showTrashed ? 'Sản phẩm đã xóa tạm' : 'Quản lý sản phẩm'])

		<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
			<div style="display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center;">
				<a href="{{ route('admin.products.index') }}" class="button {{ !$showTrashed ? 'button--primary' : 'button--outline' }} button--sm">Đang hoạt động</a>
				<a href="{{ route('admin.products.index', ['trashed' => 1]) }}" class="button {{ $showTrashed ? 'button--primary' : 'button--outline' }} button--sm">
					Đã xóa tạm ({{ $trashedCount }})
				</a>
				<form action="{{ route('admin.products.index') }}" method="GET" style="display:flex; gap:0.4rem; margin-left:0.5rem;">
					@if($showTrashed) <input type="hidden" name="trashed" value="1" /> @endif
					<input type="search" name="search" value="{{ request('search') }}" class="sz-input" style="width:220px; padding:0.45rem 0.75rem;" placeholder="Tìm tên hoặc SKU..." />
					<button type="submit" class="button button--outline button--sm">Tìm</button>
				</form>
			</div>
			@if(!$showTrashed)
				<a href="{{ route('admin.products.create') }}" class="button button--primary button--md">+ Thêm sản phẩm</a>
			@endif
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
								<div class="data" style="font-size:0.8rem; opacity:0.7;">
									SKU: {{ $product->sku }}
									@if($showTrashed) · Đã xóa lúc {{ $product->deleted_at?->format('d/m/Y H:i') }} @endif
								</div>
							</td>
							<td>{{ $product->category?->name }} · {{ $product->brand?->name }}</td>
							<td><strong>{{ number_format($product->finalPrice(), 0, ',', '.') }}đ</strong></td>
							<td>{{ $product->stock }}</td>
							<td>
								<div style="display:flex; gap:0.5rem; align-items:center;">
									@if($showTrashed)
										<form action="{{ route('admin.products.restore', $product->id) }}" method="POST">
											@csrf
											@method('PATCH')
											<button type="submit" class="button button--primary button--sm">Khôi phục</button>
										</form>
										<form action="{{ route('admin.products.force-delete', $product->id) }}" method="POST" onsubmit="return confirm('Xóa vĩnh viễn sản phẩm này?');">
											@csrf
											@method('DELETE')
											<button type="submit" class="button button--ghost button--sm" style="color:#b42318;">Xóa vĩnh viễn</button>
										</form>
									@else
										<a href="{{ route('admin.products.edit', $product) }}" class="button button--outline button--sm">Sửa</a>
										<form action="{{ route('admin.products.destroy', $product) }}" method="POST">
											@csrf
											@method('DELETE')
											<button type="submit" class="button button--ghost button--sm" style="color:#b42318;">Xóa tạm</button>
										</form>
									@endif
								</div>
							</td>
						</tr>
					@empty
						<tr><td colspan="6">{{ $showTrashed ? 'Không có mục nào đã xóa tạm.' : 'Chưa có sản phẩm nào.' }}</td></tr>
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
