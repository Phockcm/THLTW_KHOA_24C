@extends('layouts.app')

@section('title', 'Giỏ hàng — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem; flex-wrap:wrap; gap:1rem;">
			<div>
				<span class="label">GIỎ HÀNG CỦA BẠN</span>
				<h1 style="margin:0.3rem 0 0;">Kiểm tra đơn hàng</h1>
			</div>
			@if(!empty($cart))
				<form action="{{ route('cart.clear') }}" method="POST">
					@csrf
					@method('DELETE')
					<button type="submit" class="button button--outline button--md">Xóa toàn bộ giỏ</button>
				</form>
			@endif
		</div>

		@if(empty($cart))
			<div class="sz-panel" style="text-align:center; padding:3.5rem;">
				<p style="font-size:1.1rem; margin-bottom:1.25rem;">Giỏ hàng của bạn đang trống.</p>
				<a href="{{ route('shop.index') }}" class="button button--primary button--md">Tiếp tục mua sắm</a>
			</div>
		@else
			<div class="sz-panel" style="overflow-x:auto; margin-bottom:2rem;">
				<table class="sz-table cart-lines">
					<thead>
						<tr>
							<th>Sản phẩm</th>
							<th>Size</th>
							<th>Đơn giá</th>
							<th>Số lượng</th>
							<th>Thành tiền</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						@foreach($cart as $key => $item)
							<tr>
								<td>
									<a href="{{ route('shop.show', $item['slug']) }}" style="font-weight:700; text-decoration:none; color:inherit;">
										{{ $item['name'] }}
									</a>
									@if(!empty($item['brand']))
										<div style="font-size:0.82rem; color:#5a6560;">{{ $item['brand'] }}</div>
									@endif
								</td>
								<td>
									<strong>{{ $item['size'] }}</strong>
									@if(!empty($item['color'])) · {{ $item['color'] }} @endif
									@if(!empty($item['custom_design']))
										<div class="data" style="font-size:0.78rem;">{{ $item['custom_design'] }}</div>
									@endif
								</td>
								<td>{{ number_format((float) $item['price'], 0, ',', '.') }}đ</td>
								<td>
									<form action="{{ route('cart.update', $key) }}" method="POST" style="display:flex; gap:0.4rem; align-items:center;">
										@csrf
										@method('PATCH')
										<input type="number" aria-label="Số lượng" name="quantity" value="{{ $item['quantity'] }}" min="1" max="20" class="sz-input" style="width:74px; padding:0.4rem 0.6rem;" />
										<button type="submit" class="button button--outline button--md" style="padding:0.45rem 0.75rem;">Lưu</button>
									</form>
								</td>
								<td><strong>{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ</strong></td>
								<td>
									<form action="{{ route('cart.remove', $key) }}" method="POST">
										@csrf
										@method('DELETE')
										<button type="submit" class="button button--ghost button--sm" style="color:#b42318;">Xóa</button>
									</form>
								</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>

			<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1.5rem;">
				<a href="{{ route('shop.index') }}" class="link-rule">← Tiếp tục chọn sản phẩm</a>

				<div class="sz-panel" style="width:min(100%, 340px);">
					<div style="display:flex; justify-content:space-between; margin-bottom:0.65rem;">
						<span>Tạm tính:</span>
						<strong>{{ number_format((float) $subtotal, 0, ',', '.') }}đ</strong>
					</div>
					<div style="display:flex; justify-content:space-between; margin-bottom:1.25rem; color:#5a6560; font-size:0.9rem;">
						<span>Phí vận chuyển:</span>
						<span>{{ $subtotal >= 1500000 ? 'Miễn phí' : '30.000đ' }}</span>
					</div>
					<a href="{{ route('checkout.index') }}" class="button button--primary button--md" style="width:100%; justify-content:center;">
						Tiến hành thanh toán
					</a>
				</div>
			</div>
		@endif
	</div>
@endsection
