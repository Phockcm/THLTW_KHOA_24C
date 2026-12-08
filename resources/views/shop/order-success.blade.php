@extends('layouts.shop')

@section('title', 'Äáº·t hÃ ng thÃ nh cÃ´ng â€” Sneaker Zone')

@section('content')
	<div class="shell" style="padding:3.5rem 0 5rem; max-width:760px;">
		<div class="sz-panel">
			<span class="badge">Äáº¶T HÃ€NG THÃ€NH CÃ”NG</span>
			<h1 style="margin:0.75rem 0 0.5rem;">Cáº£m Æ¡n báº¡n Ä‘Ã£ Ä‘áº·t hÃ ng!</h1>
			<p style="color:#5a6560; margin-bottom:1.75rem;">
				MÃ£ Ä‘Æ¡n hÃ ng: <strong>{{ $order->code }}</strong> â€¢ Tráº¡ng thÃ¡i: <strong>{{ strtoupper($order->status) }}</strong>
			</p>

			<div style="background:#f5f2eb; border-radius:8px; padding:1.25rem; margin-bottom:1.5rem;">
				<p style="margin:0 0 0.35rem;"><strong>NgÆ°á»i nháº­n:</strong> {{ $order->shipping_name }} â€” {{ $order->shipping_phone }}</p>
				<p style="margin:0 0 0.35rem;"><strong>Äá»‹a chá»‰:</strong> {{ $order->shipping_address }}</p>
				<p style="margin:0;"><strong>Thanh toÃ¡n:</strong> {{ strtoupper($order->payment_method) }}</p>
			</div>

			<table class="sz-table" style="margin-bottom:1.5rem;">
				<thead>
					<tr>
						<th>Sáº£n pháº©m</th>
						<th>Size</th>
						<th>SL</th>
						<th>ThÃ nh tiá»n</th>
					</tr>
				</thead>
				<tbody>
					@foreach($order->details as $detail)
						<tr>
							<td>{{ $detail->product_name }}</td>
							<td>{{ $detail->size ?? '-' }}</td>
							<td>{{ $detail->quantity }}</td>
							<td>{{ number_format((float) $detail->total, 0, ',', '.') }}Ä‘</td>
						</tr>
					@endforeach
				</tbody>
			</table>

			<div style="display:flex; flex-direction:column; gap:0.4rem; margin-bottom:1.75rem;">
				<div style="display:flex; justify-content:space-between;"><span>Táº¡m tÃ­nh:</span><span>{{ number_format((float) $order->subtotal, 0, ',', '.') }}Ä‘</span></div>
				<div style="display:flex; justify-content:space-between;"><span>Giáº£m giÃ¡:</span><span>-{{ number_format((float) $order->discount, 0, ',', '.') }}Ä‘</span></div>
				<div style="display:flex; justify-content:space-between;"><span>PhÃ­ váº­n chuyá»ƒn:</span><span>{{ number_format((float) $order->shipping_fee, 0, ',', '.') }}Ä‘</span></div>
				<div style="display:flex; justify-content:space-between; font-size:1.15rem; font-weight:800; color:#1c4032; padding-top:0.5rem; border-top:1px solid rgba(22,41,33,0.12);">
					<span>Tá»•ng cá»™ng:</span>
					<span>{{ number_format((float) $order->total, 0, ',', '.') }}Ä‘</span>
				</div>
			</div>

			<div style="display:flex; gap:1rem; flex-wrap:wrap;">
				<a href="{{ route('shop.index') }}" class="button button--primary button--md">Tiáº¿p tá»¥c mua sáº¯m</a>
				@auth
					<a href="{{ route('account.index') }}" class="button button--outline button--md">Xem lá»‹ch sá»­ Ä‘Æ¡n hÃ ng</a>
				@endauth
			</div>
		</div>
	</div>
@endsection
