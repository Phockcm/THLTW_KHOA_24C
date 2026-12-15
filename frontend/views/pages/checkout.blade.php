@extends('layouts.app')

@section('title', 'Thanh toán — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:1.5rem 0 2.5rem;">
		<div style="display:flex; justify-content:space-between; align-items:baseline; margin-bottom:1rem; flex-wrap:wrap; gap:0.5rem;">
			<div>
				<span class="label">THANH TOÁN ĐƠN HÀNG</span>
				<h1 style="margin:0.15rem 0 0; font-size:1.65rem;">Thông tin giao hàng &amp; Thanh toán</h1>
			</div>
			<a href="{{ route('cart.index') }}" class="link-rule" style="font-size:0.9rem;">← Quay lại giỏ hàng</a>
		</div>

		<div class="sz-grid sz-grid--2" style="align-items:start; gap:1.5rem;">
			<form action="{{ route('checkout.store') }}" method="POST" class="sz-panel" style="padding:1.25rem;">
				@csrf
				<div class="sz-grid sz-grid--2" style="gap:0.75rem;">
					<div class="sz-form-group" style="margin-bottom:0.75rem;">
						<label for="shipping_name">Họ và tên người nhận *</label>
						<input id="shipping_name" type="text" name="shipping_name" class="sz-input" style="padding:0.55rem 0.8rem;" required value="{{ old('shipping_name', $customer?->full_name ?? auth()->user()?->name) }}" />
						@error('shipping_name') <p class="sz-error">{{ $message }}</p> @enderror
					</div>
					<div class="sz-form-group" style="margin-bottom:0.75rem;">
						<label for="shipping_phone">Số điện thoại *</label>
						<input id="shipping_phone" type="text" name="shipping_phone" class="sz-input" style="padding:0.55rem 0.8rem;" required value="{{ old('shipping_phone', $customer?->phone) }}" />
						@error('shipping_phone') <p class="sz-error">{{ $message }}</p> @enderror
					</div>
				</div>

				<div class="sz-grid sz-grid--2" style="gap:0.75rem;">
					<div class="sz-form-group" style="margin-bottom:0.75rem;">
						<label for="shipping_email">Email</label>
						<input id="shipping_email" type="email" name="shipping_email" class="sz-input" style="padding:0.55rem 0.8rem;" value="{{ old('shipping_email', $customer?->email ?? auth()->user()?->email) }}" />
						@error('shipping_email') <p class="sz-error">{{ $message }}</p> @enderror
					</div>
					<div class="sz-form-group" style="margin-bottom:0.75rem;">
						<label for="city">Tỉnh / Thành phố</label>
						<input id="city" type="text" name="city" class="sz-input" style="padding:0.55rem 0.8rem;" value="{{ old('city', $customer?->city) }}" placeholder="VD: TP. Hồ Chí Minh" />
					</div>
				</div>

				<div class="sz-form-group" style="margin-bottom:0.75rem;">
					<label for="shipping_address">Địa chỉ nhận hàng *</label>
					<input id="shipping_address" type="text" name="shipping_address" class="sz-input" style="padding:0.55rem 0.8rem;" required value="{{ old('shipping_address', $customer?->address) }}" placeholder="Số nhà, tên đường, phường/xã..." />
					@error('shipping_address') <p class="sz-error">{{ $message }}</p> @enderror
				</div>

				<div class="sz-grid sz-grid--2" style="gap:0.75rem;">
					<div class="sz-form-group" style="margin-bottom:0.75rem;">
						<label for="payment_method">Phương thức thanh toán</label>
						<select id="payment_method" name="payment_method" class="sz-select" style="padding:0.55rem 0.8rem;">
							<option value="cod" @selected(old('payment_method') === 'cod')>Thanh toán khi nhận hàng (COD)</option>
							<option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Chuyển khoản ngân hàng (QR)</option>
							<option value="vnpay" @selected(old('payment_method') === 'vnpay')>VNPay</option>
							<option value="momo" @selected(old('payment_method') === 'momo')>Ví MoMo</option>
						</select>
					</div>
					<div class="sz-form-group" style="margin-bottom:0.75rem;">
						<label for="coupon_code">Mã giảm giá (nếu có)</label>
						<input id="coupon_code" type="text" name="coupon_code" class="sz-input" style="padding:0.55rem 0.8rem;" value="{{ old('coupon_code') }}" placeholder="VD: WELCOME50K, SALE10" />
						@error('coupon_code') <p class="sz-error">{{ $message }}</p> @enderror
					</div>
				</div>

				<div class="sz-form-group" style="margin-bottom:0.9rem;">
					<label for="note">Ghi chú giao hàng</label>
					<input id="note" type="text" name="note" class="sz-input" style="padding:0.55rem 0.8rem;" value="{{ old('note') }}" placeholder="Ghi chú giờ giao hàng hoặc yêu cầu đặc biệt..." />
				</div>

				<button type="submit" class="button button--primary button--md" style="width:100%; justify-content:center;">
					Xác nhận đặt hàng
				</button>
			</form>

			<!-- Cột phải: Tóm tắt đơn hàng + Mã QR chuyển khoản gọn gàng không cần cuộn -->
			<div class="sz-panel" style="padding:1.25rem;">
				<h2 style="margin:0 0 0.75rem; font-size:1.15rem;">Tóm tắt đơn hàng</h2>

				<div style="max-height:185px; overflow-y:auto; display:flex; flex-direction:column; gap:0.65rem; margin-bottom:0.9rem; border-bottom:1px solid var(--color-line); padding-bottom:0.85rem;">
					@foreach($cart as $item)
						<div style="display:flex; justify-content:space-between; gap:0.75rem; font-size:0.9rem;">
							<div>
								<strong>{{ $item['name'] }}</strong>
								<div class="data" style="font-size:0.8rem;">
									Size {{ $item['size'] }}@if(!empty($item['color'])) · {{ $item['color'] }}@endif × {{ $item['quantity'] }}
									@if(!empty($item['custom_design']))<br /><em>{{ $item['custom_design'] }}</em>@endif
								</div>
							</div>
							<strong>{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ</strong>
						</div>
					@endforeach
				</div>

				<div id="bank-qr-box" style="display:none; margin-bottom:0.9rem; padding:0.75rem; border-radius:10px; border:1.5px solid #166549; background:var(--color-signal-tint, #e6f6ee); align-items:center; gap:0.85rem;">
					<img src="{{ asset('assets/frontend/images/vietcombank-qr.jpg') }}" alt="Mã QR chuyển khoản ngân hàng" style="width:115px; height:115px; object-fit:contain; border-radius:8px; background:#fff;" />
					<div style="font-size:0.83rem; line-height:1.45;">
						<p class="label" style="margin:0 0 0.25rem;">QUÉT MÃ QR CHUYỂN KHOẢN</p>
						<div>Số tiền: <strong>{{ number_format((float) ($subtotal + $shippingFee), 0, ',', '.') }}đ</strong></div>
						<div class="data" style="font-size:0.78rem;">Nội dung: SĐT đặt hàng hoặc mã đơn sau khi xác nhận.</div>
					</div>
				</div>

				<div style="display:flex; justify-content:space-between; margin-bottom:0.35rem; font-size:0.92rem;">
					<span>Tạm tính</span>
					<span>{{ number_format((float) $subtotal, 0, ',', '.') }}đ</span>
				</div>
				<div style="display:flex; justify-content:space-between; margin-bottom:0.55rem; font-size:0.92rem;">
					<span>Phí vận chuyển</span>
					<span>{{ $shippingFee == 0 ? 'Miễn phí' : number_format((float) $shippingFee, 0, ',', '.').'đ' }}</span>
				</div>
				<div style="display:flex; justify-content:space-between; font-size:1.15rem; font-weight:800; padding-top:0.6rem; border-top:1px solid var(--color-line);">
					<span>Tổng thanh toán</span>
					<span>{{ number_format((float) ($subtotal + $shippingFee), 0, ',', '.') }}đ</span>
				</div>
			</div>
		</div>
	</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
	var sel = document.getElementById('payment_method');
	var box = document.getElementById('bank-qr-box');
	if (!sel || !box) return;
	function toggleQr() {
		box.style.display = sel.value === 'bank_transfer' ? 'flex' : 'none';
	}
	toggleQr();
	sel.addEventListener('change', toggleQr);
});
</script>
@endpush
