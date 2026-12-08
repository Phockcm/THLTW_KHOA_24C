@extends('layouts.shop')

@section('title', 'Liên hệ — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:3rem 0 4.5rem;">
		<span class="label">HỖ TRỢ KHÁCH HÀNG</span>
		<h1 style="margin:0.35rem 0 2rem;">Liên hệ Sneaker Zone</h1>

		<div class="sz-grid sz-grid--2" style="gap:2.5rem; align-items:start;">
			<div class="sz-panel">
				<h2 style="margin-top:0; font-size:1.25rem;">Thông tin cửa hàng</h2>
				<p style="color:#434e49; line-height:1.7;">
					Ghé trực tiếp showroom để thử size giày hoặc liên hệ hotline để được tư vấn chọn size chuẩn nhất cho từng dòng Nike, Adidas, Puma, New Balance, Asics.
				</p>
				<ul style="list-style:none; padding:0; margin:1.5rem 0 0; display:flex; flex-direction:column; gap:0.75rem;">
					<li><strong>Địa chỉ:</strong> 128 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh</li>
					<li><strong>Hotline:</strong> 0901 234 567</li>
					<li><strong>Email:</strong> support@sneakerzone.test</li>
					<li><strong>Giờ mở cửa:</strong> 08:30 – 21:30 (Tất cả các ngày trong tuần)</li>
				</ul>
			</div>

			<div class="sz-panel">
				<h2 style="margin-top:0; font-size:1.25rem;">Chính sách mua sắm</h2>
				<ul style="padding-left:1.2rem; color:#434e49; line-height:1.85; margin:0;">
					<li>Cam kết 100% giày thể thao chính hãng, đầy đủ hộp và tem.</li>
					<li>Miễn phí giao hàng toàn quốc cho đơn hàng từ 1.500.000đ.</li>
					<li>Hỗ trợ đổi size miễn phí trong vòng 7 ngày kể từ khi nhận hàng.</li>
					<li>Kiểm tra hàng trước khi thanh toán (COD, Chuyển khoản, VNPay, MoMo).</li>
				</ul>
			</div>
		</div>
	</div>
@endsection
