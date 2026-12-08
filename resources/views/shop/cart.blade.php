@extends('layouts.shop')

@section('title', 'Giá» hÃ ng â€” Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem; flex-wrap:wrap; gap:1rem;">
			<div>
				<span class="label">GIá»Ž HÃ€NG Cá»¦A Báº N</span>
				<h1 style="margin:0.3rem 0 0;">Kiá»ƒm tra Ä‘Æ¡n hÃ ng</h1>
			</div>
			@if(!empty($cart))
				<form action="{{ route('cart.clear') }}" method="POST">
					@csrf
					@method('DELETE')
					<button type="submit" class="button button--outline button--md">XÃ³a toÃ n bá»™ giá»</button>
				</form>
			@endif
		</div>

		@if(empty($cart))
			<div class="sz-panel" style="text-align:center; padding:3.5rem;">
				<p style="font-size:1.1rem; margin-bottom:1.25rem;">Giá» hÃ ng cá»§a báº¡n Ä‘ang trá»‘ng.</p>
				<a href="{{ route('shop.index') }}" class="button button--primary button--md">Tiáº¿p tá»¥c mua sáº¯m</a>
			</div>
		@else
			<div class="sz-panel" style="overflow-x:auto; margin-bottom:2rem;">
				<table class="sz-table">
					<thead>
						<tr>
							<th>Sáº£n pháº©m</th>
							<th>Size</th>
							<th>ÄÆ¡n giÃ¡</th>
							<th>Sá»‘ lÆ°á»£ng</th>
							<th>ThÃ nh tiá»n</th>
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
								<td><strong>{{ $item['size'] }}</strong></td>
								<td>{{ number_format((float) $item['price'], 0, ',', '.') }}Ä‘</td>
								<td>
									<form action="{{ route('cart.update', $key) }}" method="POST" style="display:flex; gap:0.4rem; align-items:center;">
										@csrf
										@method('PATCH')
										<input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="20" class="sz-input" style="width:74px; padding:0.4rem 0.6rem;" />
										<button type="submit" class="button button--outline button--md" style="padding:0.45rem 0.75rem;">LÆ°u</button>
									</form>
								</td>
								<td><strong>{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}Ä‘</strong></td>
								<td>
									<form action="{{ route('cart.remove', $key) }}" method="POST">
										@csrf
										@method('DELETE')
										<button type="submit" class="button button--ghost button--sm" style="color:#b42318;">XÃ³a</button>
									</form>
								</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>

			<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1.5rem;">
				<a href="{{ route('shop.index') }}" class="link-rule">â† Tiáº¿p tá»¥c chá»n sáº£n pháº©m</a>

				<div class="sz-panel" style="min-width:320px;">
					<div style="display:flex; justify-content:space-between; margin-bottom:0.65rem;">
						<span>Táº¡m tÃ­nh:</span>
						<strong>{{ number_format((float) $subtotal, 0, ',', '.') }}Ä‘</strong>
					</div>
					<div style="display:flex; justify-content:space-between; margin-bottom:1.25rem; color:#5a6560; font-size:0.9rem;">
						<span>PhÃ­ váº­n chuyá»ƒn:</span>
						<span>{{ $subtotal >= 1500000 ? 'Miá»…n phÃ­' : '30.000Ä‘' }}</span>
					</div>
					<a href="{{ route('checkout.index') }}" class="button button--primary button--md" style="width:100%; justify-content:center;">
						Tiáº¿n hÃ nh thanh toÃ¡n
					</a>
				</div>
			</div>
		@endif
	</div>
@endsection
