@extends('layouts.shop')

@section('title', 'Quản trị — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		@include('admin.partials.nav', ['heading' => 'Bảng điều khiển'])

		<div class="sz-grid sz-grid--4" style="margin-bottom:2.5rem;">
			<div class="sz-panel">
				<span class="label">Sản phẩm</span>
				<p class="text-d3" style="margin:0.4rem 0 0; color:#1c4032;">{{ $stats['products'] }}</p>
			</div>
			<div class="sz-panel">
				<span class="label">Đơn hàng</span>
				<p class="text-d3" style="margin:0.4rem 0 0; color:#1c4032;">{{ $stats['orders'] }}</p>
			</div>
			<div class="sz-panel">
				<span class="label">Khách hàng</span>
				<p class="text-d3" style="margin:0.4rem 0 0; color:#1c4032;">{{ $stats['customers'] }}</p>
			</div>
			<div class="sz-panel">
				<span class="label">Doanh thu hoàn thành</span>
				<p class="text-d3" style="margin:0.4rem 0 0; font-size:1.5rem; color:#1c4032;">{{ number_format($stats['revenue'], 0, ',', '.') }}đ</p>
			</div>
		</div>

		<div class="sz-grid sz-grid--2" style="align-items:start;">
			<div class="sz-panel">
				<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
					<h2 style="margin:0; font-size:1.2rem;">Đơn hàng mới nhất</h2>
					<a href="{{ route('admin.orders.index') }}" class="link-rule">Xem tất cả</a>
				</div>
				<table class="sz-table">
					<thead>
						<tr>
							<th>Mã đơn</th>
							<th>Khách hàng</th>
							<th>Tổng</th>
							<th>Trạng thái</th>
						</tr>
					</thead>
					<tbody>
						@forelse($recentOrders as $order)
							<tr>
								<td><strong>{{ $order->code }}</strong></td>
								<td>{{ $order->shipping_name }}</td>
								<td>{{ number_format((float) $order->total, 0, ',', '.') }}đ</td>
								<td><span class="badge">{{ strtoupper($order->status) }}</span></td>
							</tr>
						@empty
							<tr><td colspan="4">Chưa có đơn hàng nào.</td></tr>
						@endforelse
					</tbody>
				</table>
			</div>

			<div class="sz-panel">
				<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
					<h2 style="margin:0; font-size:1.2rem;">Sản phẩm sắp hết hàng (≤ 5)</h2>
					<a href="{{ route('admin.products.index') }}" class="link-rule">Quản lý kho</a>
				</div>
				<table class="sz-table">
					<thead>
						<tr>
							<th>Sản phẩm</th>
							<th>SKU</th>
							<th>Tồn kho</th>
						</tr>
					</thead>
					<tbody>
						@forelse($lowStockProducts as $item)
							<tr>
								<td><a href="{{ route('admin.products.edit', $item) }}" class="link-rule">{{ $item->name }}</a></td>
								<td>{{ $item->sku }}</td>
								<td><strong style="color:#b42318;">{{ $item->stock }}</strong></td>
							</tr>
						@empty
							<tr><td colspan="3">Tất cả sản phẩm đều còn đủ hàng.</td></tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
@endsection
