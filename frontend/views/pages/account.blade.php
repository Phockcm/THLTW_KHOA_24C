@extends('layouts.app')

@section('title', 'Tài khoản của tôi — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem; flex-wrap:wrap; gap:1rem;">
			<div>
				<span class="label">TÀI KHOẢN CỦA TÔI</span>
				<h1 style="margin:0.3rem 0 0;">Xin chào, {{ $user->name }}</h1>
			</div>
			<form action="{{ route('logout') }}" method="POST">
				@csrf
				<button type="submit" class="button button--outline button--md">Đăng xuất</button>
			</form>
		</div>

		<div class="sz-grid sz-grid--2" style="align-items:start; gap:2rem;">
			<div class="sz-panel">
				<h2 style="margin-top:0; font-size:1.25rem;">Thông tin cá nhân</h2>
				<form action="{{ route('account.profile.update') }}" method="POST">
					@csrf
					@method('PATCH')
					<div class="sz-form-group">
						<label for="acc-name">Họ và tên</label>
						<input id="acc-name" type="text" name="name" class="sz-input" required value="{{ old('name', $user->name) }}" />
						@error('name') <p class="sz-error">{{ $message }}</p> @enderror
					</div>
					<div class="sz-form-group">
						<label for="acc-email">Email</label>
						<input id="acc-email" type="email" name="email" class="sz-input" required value="{{ old('email', $user->email) }}" />
						@error('email') <p class="sz-error">{{ $message }}</p> @enderror
					</div>
					<p style="font-size:0.86rem; color:#5a6560; margin-bottom:1.25rem;">
						Vai trò: <strong>{{ $user->roleLabel() }}</strong>
						@if($user->provider) • Liên kết: <strong>{{ ucfirst($user->provider) }}</strong> @endif
					</p>
					<button type="submit" class="button button--primary button--md">Lưu thay đổi</button>
				</form>
			</div>

			<div class="sz-panel">
				<h2 style="margin-top:0; font-size:1.25rem;">Lịch sử đơn hàng ({{ $orders->count() }})</h2>
				@forelse($orders as $order)
					<div style="padding:1rem 0; border-bottom:1px solid rgba(22,41,33,0.1);">
						<div style="display:flex; justify-content:space-between; align-items:center;">
							<strong>{{ $order->code }}</strong>
							<span class="badge">{{ $order->statusLabel() }}</span>
						</div>
						<p style="margin:0.35rem 0; font-size:0.9rem; color:#5a6560;">
							{{ $order->created_at?->format('d/m/Y H:i') }} • {{ $order->details->count() }} sản phẩm
						</p>
						<div style="display:flex; justify-content:space-between; align-items:center;">
							<strong style="color:#1c4032;">{{ number_format((float) $order->total, 0, ',', '.') }}đ</strong>
							<a href="{{ route('checkout.success', $order->code) }}" class="link-rule" style="font-size:0.88rem;">Xem chi tiết</a>
						</div>
					</div>
				@empty
					<p style="color:#5a6560;">Bạn chưa có đơn hàng nào. <a href="{{ route('shop.index') }}" class="link-rule">Mua sắm ngay</a>.</p>
				@endforelse
			</div>
		</div>
	</div>
@endsection
