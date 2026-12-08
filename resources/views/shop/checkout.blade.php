@extends('layouts.shop')

@section('title', 'Thanh toÃ¡n â€” Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		<span class="label">THANH TOÃN ÄÆ N HÃ€NG</span>
		<h1 style="margin:0.3rem 0 2rem;">ThÃ´ng tin giao hÃ ng</h1>

		<div class="sz-grid sz-grid--2" style="align-items:start; gap:2.5rem;">
			<form action="{{ route('checkout.store') }}" method="POST" class="sz-panel">
				@csrf
				<div class="sz-form-group">
					<label for="shipping_name">Há» vÃ  tÃªn ngÆ°á»i nháº­n *</label>
					<input id="shipping_name" type="text" name="shipping_name" class="sz-input" required value="{{ old('shipping_name', $customer?->full_name ?? auth()->user()?->name) }}" />
					@error('shipping_name') <p class="sz-error">{{ $message }}</p> @enderror
				</div>

				<div class="sz-grid sz-grid--2" style="gap:1rem;">
					<div class="sz-form-group">
						<label for="shipping_phone">Sá»‘ Ä‘iá»‡n thoáº¡i *</label>
						<input id="shipping_phone" type="text" name="shipping_phone" class="sz-input" required value="{{ old('shipping_phone', $customer?->phone) }}" />
						@error('shipping_phone') <p class="sz-error">{{ $message }}</p> @enderror
					</div>
					<div class="sz-form-group">
						<label for="shipping_email">Email</label>
						<input id="shipping_email" type="email" name="shipping_email" class="sz-input" value="{{ old('shipping_email', $customer?->email ?? auth()->user()?->email) }}" />
						@error('shipping_email') <p class="sz-error">{{ $message }}</p> @enderror
					</div>
				</div>

				<div class="sz-form-group">
					<label for="shipping_address">Äá»‹a chá»‰ nháº­n hÃ ng *</label>
					<input id="shipping_address" type="text" name="shipping_address" class="sz-input" required value="{{ old('shipping_address', $customer?->address) }}" placeholder="Sá»‘ nhÃ , tÃªn Ä‘Æ°á»ng, phÆ°á»ng/xÃ£..." />
					@error('shipping_address') <p class="sz-error">{{ $message }}</p> @enderror
				</div>

				<div class="sz-form-group">
					<label for="city">Tá»‰nh / ThÃ nh phá»‘</label>
					<input id="city" type="text" name="city" class="sz-input" value="{{ old('city', $customer?->city) }}" placeholder="VD: TP. Há»“ ChÃ­ Minh" />
				</div>

				<div class="sz-grid sz-grid--2" style="gap:1rem;">
					<div class="sz-form-group">
						<label for="payment_method">PhÆ°Æ¡ng thá»©c thanh toÃ¡n</label>
						<select id="payment_method" name="payment_method" class="sz-select">
							<option value="cod" @selected(old('payment_method') === 'cod')>Thanh toÃ¡n khi nháº­n hÃ ng (COD)</option>
							<option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Chuyá»ƒn khoáº£n ngÃ¢n hÃ ng</option>
							<option value="vnpay" @selected(old('payment_method') === 'vnpay')>VNPay</option>
							<option value="momo" @selected(old('payment_method') === 'momo')>VÃ­ MoMo</option>
						</select>
					</div>
					<div class="sz-form-group">
						<label for="coupon_code">MÃ£ giáº£m giÃ¡ (náº¿u cÃ³)</label>
						<input id="coupon_code" type="text" name="coupon_code" class="sz-input" value="{{ old('coupon_code') }}" placeholder="VD: WELCOME50K, SALE10" />
						@error('coupon_code') <p class="sz-error">{{ $message }}</p> @enderror
					</div>
				</div>

				<div class="sz-form-group">
					<label for="note">Ghi chÃº giao hÃ ng</label>
					<textarea id="note" name="note" rows="3" class="sz-textarea" placeholder="Ghi chÃº giá» giao hÃ ng hoáº·c yÃªu cáº§u Ä‘áº·c biá»‡t...">{{ old('note') }}</textarea>
				</div>

				<button type="submit" class="button button--primary button--md" style="width:100%; justify-content:center;">
					XÃ¡c nháº­n Ä‘áº·t hÃ ng
				</button>
			</form>

			<div class="sz-panel">
				<h2 style="margin-top:0; font-size:1.25rem;">TÃ³m táº¯t Ä‘Æ¡n hÃ ng</h2>
				<div style="display:flex; flex-direction:column; gap:0.85rem; margin:1.25rem 0; border-bottom:1px solid rgba(22,41,33,0.1); padding-bottom:1.25rem;">
					@foreach($cart as $item)
						<div style="display:flex; justify-content:space-between; gap:1rem;">
							<div>
								<strong>{{ $item['name'] }}</strong>
								<div style="font-size:0.85rem; color:#5a6560;">Size {{ $item['size'] }} Ã— {{ $item['quantity'] }}</div>
							</div>
							<strong>{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}Ä‘</strong>
						</div>
					@endforeach
				</div>

				<div style="display:flex; justify-content:space-between; margin-bottom:0.5rem;">
					<span>Táº¡m tÃ­nh</span>
					<span>{{ number_format((float) $subtotal, 0, ',', '.') }}Ä‘</span>
				</div>
				<div style="display:flex; justify-content:space-between; margin-bottom:0.75rem;">
					<span>PhÃ­ váº­n chuyá»ƒn</span>
					<span>{{ $shippingFee == 0 ? 'Miá»…n phÃ­' : number_format((float) $shippingFee, 0, ',', '.').'Ä‘' }}</span>
				</div>
				<div style="display:flex; justify-content:space-between; font-size:1.15rem; font-weight:800; color:#1c4032; padding-top:0.75rem; border-top:1px solid rgba(22,41,33,0.12);">
					<span>Tá»•ng thanh toÃ¡n (táº¡m tÃ­nh)</span>
					<span>{{ number_format((float) ($subtotal + $shippingFee), 0, ',', '.') }}Ä‘</span>
				</div>
				<p style="font-size:0.82rem; color:#5a6560; margin-top:0.75rem;">
					* Náº¿u nháº­p mÃ£ giáº£m giÃ¡ há»£p lá»‡, há»‡ thá»‘ng sáº½ tá»± Ä‘á»™ng trá»« chiáº¿t kháº¥u khi xÃ¡c nháº­n Ä‘Æ¡n.
				</p>
			</div>
		</div>
	</div>
@endsection
