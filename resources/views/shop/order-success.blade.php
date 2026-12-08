@extends('layouts.shop')

@section('title', 'Đặt hàng thành công — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:3.5rem 0 5rem; max-width:760px;">
		<div class="sz-panel">
			<span class="badge">ĐẶT HÀNG THÀNH CÔNG</span>
			<h1 style="margin:0.75rem 0 0.5rem;">Cảm ơn bạn đã đặt hàng!</h1>
			<p style="color:#5a6560; margin-bottom:1.75rem;">
				Mã đơn hàng: <strong>{{ $order->code }}</strong> • Trạng thái: <strong>{{ strtoupper($order->status) }}</strong>
			</p>

			<div style="background:#f5f2eb; border-radius:8px; padding:1.25rem; margin-bottom:1.5rem;">
				<p style="margin:0 0 0.35rem;"><strong>Người nhận:</strong> {{ $order->shipping_name }} — {{ $order->shipping_phone }}</p>
				<p style="margin:0 0 0.35rem;"><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
				<p style="margin:0;"><strong>Thanh toán:</strong> {{ strtoupper($order->payment_method) }}</p>
			</div>

			<table class="sz-table" style="margin-bottom:1.5rem;">
				<thead>
					<tr>
						<th>Sản phẩm</th>
						<th>Size</th>
						<th>SL</th>
						<th>Thành tiền</th>
					</tr>
				</thead>
				<tbody>
					@foreach($order->details as $detail)
						<tr>
							<td>{{ $detail->product_name }}</td>
							<td>{{ $detail->size ?? '-' }}</td>
							<td>{{ $detail->quantity }}</td>
							<td>{{ number_format((float) $detail->total, 0, ',', '.') }}đ</td>
						</tr>
					@endforeach
				</tbody>
			</table>

			<div style="display:flex; flex-direction:column; gap:0.4rem; margin-bottom:1.75rem;">
				<div style="display:flex; justify-content:space-between;"><span>Tạm tính:</span><span>{{ number_format((float) $order->subtotal, 0, ',', '.') }}đ</span></div>
				<div style="display:flex; justify-content:space-between;"><span>Giảm giá:</span><span>-{{ number_format((float) $order->discount, 0, ',', '.') }}đ</span></div>
				<div style="display:flex; justify-content:space-between;"><span>Phí vận chuyển:</span><span>{{ number_format((float) $order->shipping_fee, 0, ',', '.') }}đ</span></div>
				<div style="display:flex; justify-content:space-between; font-size:1.15rem; font-weight:800; color:#1c4032; padding-top:0.5rem; border-top:1px solid rgba(22,41,33,0.12);">
					<span>Tổng cộng:</span>
					<span>{{ number_format((float) $order->total, 0, ',', '.') }}đ</span>
				</div>
			</div>

			<div style="display:flex; gap:1rem; flex-wrap:wrap;">
				<a href="{{ route('shop.index') }}" class="btn btn--primary">Tiếp tục mua sắm</a>
				@auth
					<a href="{{ route('account.index') }}" class="btn btn--secondary">Xem lịch sử đơn hàng</a>
				@endauth
			</div>
		</div>
	</div>
@endsection
