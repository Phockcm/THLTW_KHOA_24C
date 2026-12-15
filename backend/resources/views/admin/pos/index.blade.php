@extends('layouts.admin')

@section('title', 'Thanh toán tại quầy (POS) — Quản trị Sneaker Zone')

@section('content')
	<div class="pos-grid" style="height:calc(100dvh - 115px); min-height:560px;">
		<!-- Cột trái: Danh sách sản phẩm chọn nhanh (cuộn nội bộ) -->
		<div class="sz-panel" style="display:flex; flex-direction:column; height:100%; overflow:hidden; padding:1rem;">
			<div style="display:flex; justify-content:space-between; align-items:center; gap:0.75rem; margin-bottom:0.85rem; flex-wrap:wrap;">
				<h2 style="margin:0; font-size:1.05rem;">Chọn sản phẩm ({{ $products->count() }})</h2>
				<input id="pos-search" type="search" class="sz-input" style="max-width:240px; padding:0.45rem 0.75rem;" placeholder="Tìm tên giày hoặc SKU..." />
			</div>

			<div class="pos-products" id="pos-product-list" style="flex:1; max-height:none;">
				@foreach($products as $product)
					@php
						$sizes = $product->size ? array_values(array_filter(array_map('trim', explode(',', $product->size)))) : ['39', '40', '41', '42'];
					@endphp
					<div class="pos-item" data-search="{{ mb_strtolower($product->name.' '.$product->sku.' '.$product->brand?->name) }}">
						<img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" />
						<div style="font-weight:700; font-size:0.86rem; line-height:1.25;">{{ $product->name }}</div>
						<div class="data" style="font-size:0.75rem;">{{ $product->sku }} · Kho: <strong>{{ $product->stock }}</strong></div>
						<div style="font-weight:800; color:var(--adm-primary); font-size:0.9rem;">{{ number_format($product->finalPrice(), 0, ',', '.') }}đ</div>

						<div style="display:flex; gap:0.3rem;">
							<select class="sz-select pos-size" style="padding:0.25rem 0.35rem; font-size:0.78rem;">
								@foreach($sizes as $sz)
									<option value="{{ $sz }}">Size {{ $sz }}</option>
								@endforeach
							</select>
							<select class="sz-select pos-color" style="padding:0.25rem 0.35rem; font-size:0.78rem;">
								@foreach(array_unique(array_filter([$product->color, 'Đen', 'Trắng', 'Xám', 'Xanh rêu'])) as $cl)
									<option value="{{ $cl }}">{{ $cl }}</option>
								@endforeach
							</select>
						</div>

						<button
							type="button"
							class="button button--primary button--sm"
							style="width:100%; padding:0.35rem 0.6rem;"
							data-pos-add
							data-id="{{ $product->id }}"
							data-name="{{ $product->name }}"
							data-price="{{ $product->finalPrice() }}"
							data-stock="{{ $product->stock }}"
						>+ Thêm</button>
					</div>
				@endforeach
			</div>
		</div>

		<!-- Cột phải: Phiếu thanh toán gọn trong 1 màn hình -->
		<form action="{{ route('admin.pos.store') }}" method="POST" class="sz-panel" id="pos-form" style="display:flex; flex-direction:column; height:100%; overflow:hidden; padding:1rem;">
			@csrf
			<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.6rem;">
				<h2 style="margin:0; font-size:1.05rem;">Hóa đơn tại quầy</h2>
				<select id="pos-customer-select" name="customer_id" class="sz-select" style="width:auto; max-width:210px; padding:0.35rem 0.6rem; font-size:0.82rem;">
					<option value="">-- Khách tại quầy --</option>
					@foreach($customers as $c)
						<option value="{{ $c->id }}">{{ $c->full_name }} ({{ $c->phone }})</option>
					@endforeach
				</select>
			</div>

			<div class="sz-grid sz-grid--2" style="gap:0.55rem; margin-bottom:0.6rem;" id="pos-guest-fields">
				<div>
					<input id="customer_name" type="text" name="customer_name" class="sz-input" style="padding:0.45rem 0.65rem; font-size:0.86rem;" value="{{ old('customer_name', 'Khách hàng') }}" placeholder="Tên khách hàng" />
				</div>
				<div>
					<input id="customer_phone" type="text" name="customer_phone" class="sz-input" style="padding:0.45rem 0.65rem; font-size:0.86rem;" value="{{ old('customer_phone', '') }}" placeholder="Số điện thoại (để trống nếu không có)" />
				</div>
			</div>

			<!-- Danh sách món cuộn nội bộ -->
			<div style="flex:1; overflow-y:auto; border-top:1px solid var(--adm-border); border-bottom:1px solid var(--adm-border); padding:0.35rem 0; margin-bottom:0.6rem; min-height:110px;">
				<table class="sz-table" style="font-size:0.82rem;">
					<thead>
						<tr>
							<th style="padding:0.4rem;">Sản phẩm</th>
							<th style="padding:0.4rem;">SL</th>
							<th style="padding:0.4rem;">Tiền</th>
							<th style="padding:0.4rem;"></th>
						</tr>
					</thead>
					<tbody id="pos-cart-body">
						<tr><td colspan="4" class="data" style="text-align:center; padding:1.25rem 0;">Chưa có sản phẩm trong hóa đơn.</td></tr>
					</tbody>
				</table>
			</div>

			<div id="pos-hidden-inputs"></div>

			<div class="sz-grid sz-grid--2" style="gap:0.55rem; margin-bottom:0.55rem;">
				<select id="pos-coupon" name="coupon_code" class="sz-select" style="padding:0.45rem 0.65rem; font-size:0.84rem;">
					<option value="">Mã giảm giá: Không</option>
					@foreach($coupons as $cp)
						<option value="{{ $cp->code }}" data-type="{{ $cp->type }}" data-value="{{ $cp->value }}" data-min="{{ $cp->min_order_amount }}" data-max="{{ $cp->max_discount }}">
							{{ $cp->code }} ({{ $cp->type === 'percent' ? '-'.(int)$cp->value.'%' : '-'.number_format((float)$cp->value, 0, ',', '.').'đ' }})
						</option>
					@endforeach
				</select>
				<select id="pos-payment" name="payment_method" class="sz-select" style="padding:0.45rem 0.65rem; font-size:0.84rem;">
					<option value="cod">Tiền mặt tại quầy</option>
					<option value="bank_transfer">Chuyển khoản ngân hàng (QR)</option>
					<option value="vnpay">VNPay QR</option>
					<option value="momo">Ví MoMo</option>
				</select>
			</div>

			<!-- Khung QR gọn nằm ngang khi chọn Chuyển khoản ngân hàng -->
			<div id="pos-bank-qr" style="display:none; margin-bottom:0.55rem; padding:0.55rem 0.75rem; border-radius:9px; border:1.5px solid #166549; background:rgba(22,101,73,0.08); align-items:center; gap:0.75rem;">
				<img src="{{ asset('assets/frontend/images/vietcombank-qr.jpg') }}" alt="Mã QR chuyển khoản ngân hàng" style="width:92px; height:92px; object-fit:contain; border-radius:6px; background:#fff;" />
				<div style="font-size:0.8rem;">
					<div style="font-weight:700;">Quét mã QR chuyển khoản ngân hàng</div>
					<div class="data" style="font-size:0.76rem;">Khách quét mã thanh toán xong, nhân viên xác nhận và xuất hóa đơn.</div>
				</div>
			</div>

			<div class="sz-grid sz-grid--3" style="gap:0.5rem; margin-bottom:0.6rem;">
				<input id="pos-received" type="number" min="0" step="10000" class="sz-input" style="padding:0.45rem 0.6rem; font-size:0.84rem;" placeholder="Khách đưa (VNĐ)" />
				<div id="pos-change" class="sz-input" style="padding:0.45rem 0.6rem; font-size:0.84rem; font-weight:700;" title="Tiền thối lại">Thối: 0đ</div>
				<input id="pos-note" type="text" name="note" class="sz-input" style="padding:0.45rem 0.6rem; font-size:0.84rem;" placeholder="Ghi chú..." />
			</div>

			<div style="display:flex; justify-content:space-between; align-items:center; gap:0.75rem; padding-top:0.55rem; border-top:1px solid var(--adm-border);">
				<div style="font-size:0.82rem; line-height:1.35;">
					<div>Tạm tính: <strong id="pos-subtotal">0đ</strong> · Giảm: <strong id="pos-discount">0đ</strong></div>
					<div style="font-size:1.15rem; font-weight:800; color:var(--adm-primary);">Tổng: <span id="pos-total">0đ</span></div>
				</div>
				<button type="submit" id="pos-submit" class="button button--primary button--md" disabled>
					Thanh toán &amp; In bill
				</button>
			</div>
		</form>
	</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
	var items = [];
	var tbody = document.getElementById('pos-cart-body');
	var hiddenWrap = document.getElementById('pos-hidden-inputs');
	var subtotalEl = document.getElementById('pos-subtotal');
	var discountEl = document.getElementById('pos-discount');
	var totalEl = document.getElementById('pos-total');
	var couponSel = document.getElementById('pos-coupon');
	var paymentSel = document.getElementById('pos-payment');
	var bankQrBox = document.getElementById('pos-bank-qr');
	var receivedInput = document.getElementById('pos-received');
	var changeEl = document.getElementById('pos-change');
	var submitBtn = document.getElementById('pos-submit');
	var searchInput = document.getElementById('pos-search');
	var customerSel = document.getElementById('pos-customer-select');
	var guestFields = document.getElementById('pos-guest-fields');

	function fmt(n) { return new Intl.NumberFormat('vi-VN').format(Math.round(n)) + 'đ'; }

	customerSel.addEventListener('change', function () {
		guestFields.style.display = this.value ? 'none' : 'grid';
	});

	searchInput.addEventListener('input', function () {
		var q = this.value.trim().toLowerCase();
		document.querySelectorAll('#pos-product-list .pos-item').forEach(function (card) {
			card.style.display = card.dataset.search.indexOf(q) !== -1 ? 'flex' : 'none';
		});
	});

	function render() {
		if (!items.length) {
			tbody.innerHTML = '<tr><td colspan="4" class="data" style="text-align:center; padding:1.25rem 0;">Chưa có sản phẩm trong hóa đơn.</td></tr>';
			hiddenWrap.innerHTML = '';
			submitBtn.disabled = true;
		} else {
			tbody.innerHTML = items.map(function (it, idx) {
				return '<tr>' +
					'<td style="padding:0.4rem;"><strong>' + it.name + '</strong><div class="data" style="font-size:0.74rem;">Size ' + it.size + ' · ' + it.color + '</div></td>' +
					'<td style="padding:0.4rem;"><input type="number" min="1" max="' + it.stock + '" value="' + it.quantity + '" data-qty-idx="' + idx + '" class="sz-input" style="width:54px; padding:0.2rem 0.35rem;" /></td>' +
					'<td style="padding:0.4rem;"><strong>' + fmt(it.price * it.quantity) + '</strong></td>' +
					'<td style="padding:0.4rem;"><button type="button" class="button button--ghost button--sm" style="color:#c8321a; padding:0.15rem 0.4rem;" data-del-idx="' + idx + '">✕</button></td>' +
					'</tr>';
			}).join('');

			hiddenWrap.innerHTML = items.map(function (it, idx) {
				return '<input type="hidden" name="items[' + idx + '][product_id]" value="' + it.product_id + '">' +
					'<input type="hidden" name="items[' + idx + '][size]" value="' + it.size + '">' +
					'<input type="hidden" name="items[' + idx + '][color]" value="' + it.color + '">' +
					'<input type="hidden" name="items[' + idx + '][quantity]" value="' + it.quantity + '">';
			}).join('');
			submitBtn.disabled = false;
		}

		var subtotal = items.reduce(function (s, it) { return s + it.price * it.quantity; }, 0);
		var discount = 0;
		var opt = couponSel.options[couponSel.selectedIndex];
		if (opt && opt.value) {
			var minAmt = parseFloat(opt.dataset.min || 0);
			if (subtotal >= minAmt) {
				discount = opt.dataset.type === 'percent' ? subtotal * parseFloat(opt.dataset.value) / 100 : parseFloat(opt.dataset.value);
				if (opt.dataset.max) discount = Math.min(discount, parseFloat(opt.dataset.max));
				discount = Math.min(discount, subtotal);
			}
		}
		var total = Math.max(0, subtotal - discount);
		subtotalEl.textContent = fmt(subtotal);
		discountEl.textContent = '-' + fmt(discount);
		totalEl.textContent = fmt(total);

		var received = parseFloat(receivedInput.value || 0);
		changeEl.textContent = received > 0 ? (received >= total ? 'Thối: ' + fmt(received - total) : 'Thiếu tiền') : 'Thối: 0đ';
	}

	document.querySelectorAll('[data-pos-add]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var card = btn.closest('.pos-item');
			var size = card.querySelector('.pos-size').value;
			var color = card.querySelector('.pos-color').value;
			var pid = parseInt(btn.dataset.id, 10);
			var existing = items.find(function (i) { return i.product_id === pid && i.size === size && i.color === color; });
			if (existing) {
				if (existing.quantity < parseInt(btn.dataset.stock, 10)) existing.quantity += 1;
			} else {
				items.push({
					product_id: pid,
					name: btn.dataset.name,
					price: parseFloat(btn.dataset.price),
					stock: parseInt(btn.dataset.stock, 10),
					size: size,
					color: color,
					quantity: 1
				});
			}
			render();
		});
	});

	tbody.addEventListener('change', function (e) {
		if (e.target.dataset.qtyIdx !== undefined) {
			var idx = parseInt(e.target.dataset.qtyIdx, 10);
			items[idx].quantity = Math.max(1, parseInt(e.target.value, 10) || 1);
			render();
		}
	});

	tbody.addEventListener('click', function (e) {
		if (e.target.dataset.delIdx !== undefined) {
			items.splice(parseInt(e.target.dataset.delIdx, 10), 1);
			render();
		}
	});

	couponSel.addEventListener('change', render);
	receivedInput.addEventListener('input', render);
	paymentSel.addEventListener('change', function () {
		bankQrBox.style.display = this.value === 'bank_transfer' ? 'flex' : 'none';
	});
});
</script>
@endpush
