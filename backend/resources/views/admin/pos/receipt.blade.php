@extends('layouts.admin')

@section('title', 'Hóa đơn bán hàng '.$order->code.' — Sneaker Zone')

@section('content')
	<div style="max-width:680px; margin:0 auto;">
		<div class="sz-panel">
			<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:1.25rem; border-bottom:1px solid var(--adm-border); padding-bottom:1rem;">
				<div>
					<p class="label">HÓA ĐƠN BÁN HÀNG TẠI QUẦY</p>
					<h1 class="text-d3" style="margin-top:0.2rem;">Sneaker Zone</h1>
					<p class="data" style="margin:0.2rem 0 0;">128 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh · Hotline: 0901 234 567</p>
				</div>
				<div style="text-align:right;">
					<strong>{{ $order->code }}</strong>
					<div class="data">{{ $order->created_at?->format('d/m/Y H:i') }}</div>
					<span class="badge">Đã thanh toán</span>
				</div>
			</div>

			<div style="margin-bottom:1rem; font-size:0.92rem;">
				<div><strong>Khách hàng:</strong> {{ $order->shipping_name }} — {{ $order->shipping_phone }}</div>
				<div><strong>Thanh toán:</strong> {{ $order->paymentMethodLabel() }}</div>
				@if($order->note)
					<div class="data"><strong>Ghi chú:</strong> {{ $order->note }}</div>
				@endif
			</div>

			<table class="sz-table" style="margin-bottom:1.25rem;">
				<thead>
					<tr>
						<th>Sản phẩm</th>
						<th>Phân loại</th>
						<th>SL</th>
						<th>Thành tiền</th>
					</tr>
				</thead>
				<tbody>
					@foreach($order->details as $d)
						<tr>
							<td><strong>{{ $d->product_name }}</strong></td>
							<td>
								Size {{ $d->size ?? '-' }}
								@if($d->color) · {{ $d->color }} @endif
								@if($d->custom_design) <div class="data" style="font-size:0.78rem;">{{ $d->custom_design }}</div> @endif
							</td>
							<td>{{ $d->quantity }}</td>
							<td>{{ number_format((float) $d->total, 0, ',', '.') }}đ</td>
						</tr>
					@endforeach
				</tbody>
			</table>

			<div style="display:flex; flex-direction:column; gap:0.35rem; margin-bottom:1.5rem;">
				<div style="display:flex; justify-content:space-between;"><span>Tạm tính:</span><span>{{ number_format((float) $order->subtotal, 0, ',', '.') }}đ</span></div>
				<div style="display:flex; justify-content:space-between;"><span>Giảm giá:</span><span>-{{ number_format((float) $order->discount, 0, ',', '.') }}đ</span></div>
				<div style="display:flex; justify-content:space-between; font-size:1.2rem; font-weight:800; color:var(--adm-primary); padding-top:0.5rem; border-top:1px solid var(--adm-border);">
					<span>Tổng thanh toán:</span>
					<span>{{ number_format((float) $order->total, 0, ',', '.') }}đ</span>
				</div>
			</div>

			<div class="no-print" style="display:flex; gap:0.75rem; flex-wrap:wrap;">
				<button type="button" class="button button--primary button--md" onclick="window.print()">In hóa đơn</button>
				<a href="{{ route('admin.pos.index') }}" class="button button--outline button--md">+ Tạo hóa đơn mới</a>
				<a href="{{ route('admin.orders.index') }}" class="button button--outline button--md">Danh sách đơn hàng</a>
			</div>
		</div>
	</div>
@endsection
