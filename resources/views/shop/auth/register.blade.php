@extends('layouts.shop')

@section('title', 'ÄÄƒng kÃ½ â€” Sneaker Zone')

@section('content')
	<div class="shell sz-auth-wrap">
		<div class="sz-panel">
			<span class="label">TÃ€I KHOáº¢N Má»šI</span>
			<h1 style="margin:0.35rem 0 1.5rem;">ÄÄƒng kÃ½ thÃ nh viÃªn</h1>

			<form action="{{ route('register.store') }}" method="POST">
				@csrf
				<div class="sz-form-group">
					<label for="name">Há» vÃ  tÃªn</label>
					<input id="name" type="text" name="name" class="sz-input" required autofocus value="{{ old('name') }}" />
					@error('name') <p class="sz-error">{{ $message }}</p> @enderror
				</div>

				<div class="sz-form-group">
					<label for="email">Email</label>
					<input id="email" type="email" name="email" class="sz-input" required value="{{ old('email') }}" />
					@error('email') <p class="sz-error">{{ $message }}</p> @enderror
				</div>

				<div class="sz-form-group">
					<label for="password">Máº­t kháº©u</label>
					<input id="password" type="password" name="password" class="sz-input" required />
					@error('password') <p class="sz-error">{{ $message }}</p> @enderror
				</div>

				<div class="sz-form-group">
					<label for="password_confirmation">Nháº­p láº¡i máº­t kháº©u</label>
					<input id="password_confirmation" type="password" name="password_confirmation" class="sz-input" required />
				</div>

				<button type="submit" class="button button--primary button--md" style="width:100%; justify-content:center;">
					Táº¡o tÃ i khoáº£n
				</button>
			</form>

			<p style="text-align:center; margin:1.5rem 0 0; font-size:0.92rem; color:#5a6560;">
				ÄÃ£ cÃ³ tÃ i khoáº£n? <a href="{{ route('login') }}" class="link-rule">ÄÄƒng nháº­p</a>
			</p>
		</div>
	</div>
@endsection
