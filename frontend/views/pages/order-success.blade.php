@extends('layouts.app')

@section('title', 'Hóa đơn đơn hàng '.$order->code.' — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:3rem 0 5rem; max-width:780px;">
		<div class="sz-panel" id="order-bill">
			<div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1rem; padding-bottom:1.25rem; margin-bottom:1.25rem; border-bottom:1px solid var(--color-line);">
				<div>
					<span class="badge">HÓA ĐƠN ĐẶT HÀNG · SNEAKER ZONE</span>
					<h1 style="margin:0.65rem 0 0.25rem; font-size:1.65rem;">Cảm ơn bạn đã đặt hàng!</h1>
					<p class="data" style="margin:0;">128 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh · Hotline: 0901 234 567</p>
				</div>
				<div style="text-align:right;">
					<div style="font-weight:800; font-size:1.05rem;">{{ $order->code }}</div>
					<div class="data">{{ $order->created_at?->format('d/m/Y H:i') }}</div>
					<span class="badge" style="margin-top:0.35rem;">{{ $order->statusLabel() }}</span>
				</div>
			</div>

			<div style="background:var(--color-canvas-2); border-radius:10px; padding:1.15rem; margin-bottom:1.5rem;">
				<p style="margin:0 0 0.35rem;"><strong>Người nhận:</strong> {{ $order->shipping_name }} — {{ $order->shipping_phone }}</p>
				<p style="margin:0 0 0.35rem;"><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
				<p style="margin:0;"><strong>Phương thức thanh toán:</strong> {{ $order->paymentMethodLabel() }}</p>
				@if($order->note)
					<p class="data" style="margin:0.35rem 0 0;"><strong>Ghi chú:</strong> {{ $order->note }}</p>
				@endif
			</div>

			@if(config('services.storefront_bank_qr') && $order->payment_method === 'bank_transfer' && $order->payment_status === 'unpaid' && $order->status !== 'cancelled')
				<div style="margin-bottom:1.5rem; padding:1.25rem; border-radius:12px; border:1.5px solid #166549; background:var(--color-signal-tint, #e6f6ee); display:flex; gap:1.25rem; align-items:center; flex-wrap:wrap;">
					<img src="{{ asset('assets/frontend/images/vietcombank-qr.jpg') }}" alt="Mã QR chuyển khoản ngân hàng" style="width:160px; border-radius:10px; box-shadow:0 6px 16px rgba(0,0,0,0.12);" />
					<div style="flex:1; min-width:220px;">
						<p class="label" style="margin:0 0 0.35rem;">THANH TOÁN CHUYỂN KHOẢN NGÂN HÀNG</p>
						<p style="margin:0 0 0.35rem;">Quét mã <strong>QR</strong> bên cạnh để thanh toán nhanh:</p>
						<p style="margin:0 0 0.25rem;"><strong>Số tiền:</strong> {{ number_format((float) $order->total, 0, ',', '.') }}đ</p>
						<p style="margin:0;"><strong>Nội dung chuyển khoản:</strong> <code>{{ $order->code }}</code></p>
					</div>
				</div>
			@endif

			<table class="sz-table" style="margin-bottom:1.5rem;">
				<thead>
					<tr>
						<th>Sản phẩm</th>
						<th>Phân loại</th>
						<th>SL</th>
						<th>Thành tiền</th>
					</tr>
				</thead>
				<tbody>
					@foreach($order->details as $detail)
						<tr>
							<td><strong>{{ $detail->product_name }}</strong></td>
							<td>
								Size {{ $detail->size ?? '-' }}
								@if($detail->color) · {{ $detail->color }} @endif
								@if($detail->custom_design) <div class="data" style="font-size:0.78rem;">{{ $detail->custom_design }}</div> @endif
							</td>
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
				<div style="display:flex; justify-content:space-between; font-size:1.2rem; font-weight:800; padding-top:0.6rem; border-top:1px solid var(--color-line);">
					<span>Tổng cộng:</span>
					<span>{{ number_format((float) $order->total, 0, ',', '.') }}đ</span>
				</div>
			</div>

			<div class="no-print" style="display:flex; gap:0.85rem; flex-wrap:wrap;">
				<button type="button" class="button button--primary button--md" onclick="window.print()">In hóa đơn (Bill)</button>
				<a href="{{ route('shop.index') }}" class="button button--outline button--md">Tiếp tục mua sắm</a>
				@auth
					<a href="{{ route('account.index') }}" class="button button--outline button--md">Lịch sử đơn hàng</a>
				@endauth
			</div>
		</div>
	</div>
@endsection
