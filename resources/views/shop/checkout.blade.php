@extends('layouts.shop')

@section('title', 'Thanh toán — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		<span class="label">THANH TOÁN ĐƠN HÀNG</span>
		<h1 style="margin:0.3rem 0 2rem;">Thông tin giao hàng</h1>

		<div class="sz-grid sz-grid--2" style="align-items:start; gap:2.5rem;">
			<form action="{{ route('checkout.store') }}" method="POST" class="sz-panel">
				@csrf
				<div class="sz-form-group">
					<label for="shipping_name">Họ và tên người nhận *</label>
					<input id="shipping_name" type="text" name="shipping_name" class="sz-input" required value="{{ old('shipping_name', $customer?->full_name ?? auth()->user()?->name) }}" />
					@error('shipping_name') <p class="sz-error">{{ $message }}</p> @enderror
				</div>

				<div class="sz-grid sz-grid--2" style="gap:1rem;">
					<div class="sz-form-group">
						<label for="shipping_phone">Số điện thoại *</label>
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
					<label for="shipping_address">Địa chỉ nhận hàng *</label>
					<input id="shipping_address" type="text" name="shipping_address" class="sz-input" required value="{{ old('shipping_address', $customer?->address) }}" placeholder="Số nhà, tên đường, phường/xã..." />
					@error('shipping_address') <p class="sz-error">{{ $message }}</p> @enderror
				</div>

				<div class="sz-form-group">
					<label for="city">Tỉnh / Thành phố</label>
					<input id="city" type="text" name="city" class="sz-input" value="{{ old('city', $customer?->city) }}" placeholder="VD: TP. Hồ Chí Minh" />
				</div>

				<div class="sz-grid sz-grid--2" style="gap:1rem;">
					<div class="sz-form-group">
						<label for="payment_method">Phương thức thanh toán</label>
						<select id="payment_method" name="payment_method" class="sz-select">
							<option value="cod" @selected(old('payment_method') === 'cod')>Thanh toán khi nhận hàng (COD)</option>
							<option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Chuyển khoản ngân hàng</option>
							<option value="vnpay" @selected(old('payment_method') === 'vnpay')>VNPay</option>
							<option value="momo" @selected(old('payment_method') === 'momo')>Ví MoMo</option>
						</select>
					</div>
					<div class="sz-form-group">
						<label for="coupon_code">Mã giảm giá (nếu có)</label>
						<input id="coupon_code" type="text" name="coupon_code" class="sz-input" value="{{ old('coupon_code') }}" placeholder="VD: WELCOME50K, SALE10" />
						@error('coupon_code') <p class="sz-error">{{ $message }}</p> @enderror
					</div>
				</div>

				<div class="sz-form-group">
					<label for="note">Ghi chú giao hàng</label>
					<textarea id="note" name="note" rows="3" class="sz-textarea" placeholder="Ghi chú giờ giao hàng hoặc yêu cầu đặc biệt...">{{ old('note') }}</textarea>
				</div>

				<button type="submit" class="btn btn--primary" style="width:100%; justify-content:center;">
					Xác nhận đặt hàng
				</button>
			</form>

			<div class="sz-panel">
				<h2 style="margin-top:0; font-size:1.25rem;">Tóm tắt đơn hàng</h2>
				<div style="display:flex; flex-direction:column; gap:0.85rem; margin:1.25rem 0; border-bottom:1px solid rgba(22,41,33,0.1); padding-bottom:1.25rem;">
					@foreach($cart as $item)
						<div style="display:flex; justify-content:space-between; gap:1rem;">
							<div>
								<strong>{{ $item['name'] }}</strong>
								<div style="font-size:0.85rem; color:#5a6560;">Size {{ $item['size'] }} × {{ $item['quantity'] }}</div>
							</div>
							<strong>{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ</strong>
						</div>
					@endforeach
				</div>

				<div style="display:flex; justify-content:space-between; margin-bottom:0.5rem;">
					<span>Tạm tính</span>
					<span>{{ number_format((float) $subtotal, 0, ',', '.') }}đ</span>
				</div>
				<div style="display:flex; justify-content:space-between; margin-bottom:0.75rem;">
					<span>Phí vận chuyển</span>
					<span>{{ $shippingFee == 0 ? 'Miễn phí' : number_format((float) $shippingFee, 0, ',', '.').'đ' }}</span>
				</div>
				<div style="display:flex; justify-content:space-between; font-size:1.15rem; font-weight:800; color:#1c4032; padding-top:0.75rem; border-top:1px solid rgba(22,41,33,0.12);">
					<span>Tổng thanh toán (tạm tính)</span>
					<span>{{ number_format((float) ($subtotal + $shippingFee), 0, ',', '.') }}đ</span>
				</div>
				<p style="font-size:0.82rem; color:#5a6560; margin-top:0.75rem;">
					* Nếu nhập mã giảm giá hợp lệ, hệ thống sẽ tự động trừ chiết khấu khi xác nhận đơn.
				</p>
			</div>
		</div>
	</div>
@endsection
