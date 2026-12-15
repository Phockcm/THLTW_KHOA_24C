@extends('layouts.app')

@section('title', 'Đăng nhập — Sneaker Zone')

@section('content')
	<div class="shell sz-auth-wrap">
		<div class="sz-panel">
			<span class="label">TÀI KHOẢN</span>
			<h1 style="margin:0.35rem 0 1.5rem;">Đăng nhập</h1>

			<form action="{{ route('login.store') }}" method="POST">
				@csrf
				<div class="sz-form-group">
					<label for="email">Email</label>
					<input id="email" type="email" name="email" class="sz-input" required autofocus value="{{ old('email') }}" placeholder="admin@sneakerzone.test" />
					@error('email') <p class="sz-error">{{ $message }}</p> @enderror
				</div>

				<div class="sz-form-group">
					<label for="password">Mật khẩu</label>
					<input id="password" type="password" name="password" class="sz-input" required />
					@error('password') <p class="sz-error">{{ $message }}</p> @enderror
				</div>

				<div class="sz-form-group" style="display:flex; align-items:center; gap:0.5rem;">
					<input id="remember" type="checkbox" name="remember" value="1" />
					<label for="remember" style="margin:0; font-weight:400;">Ghi nhớ đăng nhập</label>
				</div>

				<button type="submit" class="button button--primary button--md" style="width:100%; justify-content:center;">
					Đăng nhập
				</button>
			</form>

			<div style="margin-top:1.75rem; padding-top:1.25rem; border-top:1px solid rgba(22,41,33,0.12);">
				<p class="label" style="text-align:center;">Hoặc đăng nhập nhanh với Socialite</p>
				<div class="sz-social-grid">
					<a href="{{ route('socialite.redirect', 'google') }}" class="button button--outline button--md" style="justify-content:center;">Google</a>
					<a href="{{ route('socialite.redirect', 'facebook') }}" class="button button--outline button--md" style="justify-content:center;">Facebook</a>
					<a href="{{ route('socialite.redirect', 'github') }}" class="button button--outline button--md" style="justify-content:center;">GitHub</a>
				</div>
			</div>

			<p style="text-align:center; margin:1.5rem 0 0; font-size:0.92rem; color:#5a6560;">
				Chưa có tài khoản? <a href="{{ route('register') }}" class="link-rule">Đăng ký ngay</a>
			</p>
		</div>
	</div>
@endsection
