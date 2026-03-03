@extends('layouts.auth')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/login-register.css') }}" type="text/css">
@endsection

@section('content')
<div class="auth-split min-vh-100 d-flex">
	{{-- Left: Form --}}
	<div class="auth-split__form">
		<div class="auth-split__form-inner">
			<a href="{{ route('login') }}" class="auth-split__back">{{ __('main.Auth_Back_To_Login') }}</a>
			<h1 class="auth-split__title">{{ __('main.Reset_Password_Title') }}</h1>
			<p class="auth-split__subtitle">{{ __('main.Reset_Password_Subtitle') }}</p>

			<form method="POST" action="{{ route('password.update') }}">
				@csrf
				<input type="hidden" name="token" value="{{ $token }}">

				<div class="form-group">
					<label for="email" class="auth-split__label">{{ __('main.Email') }} *</label>
					<input type="email" id="email" name="email" class="form-control auth-split__input @error('email') is-invalid @enderror" value="{{ $email ?? old('email') }}" required autocomplete="email" readonly>
					@error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
				</div>

				<div class="form-group">
					<label for="password" class="auth-split__label">{{ __('main.Password') }} *</label>
					<div class="auth-split__password-wrap">
						<input type="password" id="password" name="password" class="form-control auth-split__input @error('password') is-invalid @enderror" placeholder="{{ __('main.Enter_Password') }}" required autocomplete="new-password" autofocus>
						<button type="button" class="auth-split__toggle-pwd" aria-label="Toggle password" data-target="#password">
							<i class="fa fa-eye" aria-hidden="true"></i>
						</button>
					</div>
					@error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
				</div>

				<div class="form-group">
					<label for="password-confirm" class="auth-split__label">{{ __('main.Confirm_Password') }} *</label>
					<input type="password" id="password-confirm" name="password_confirmation" class="form-control auth-split__input" placeholder="{{ __('main.Confirm_Password') }}" required autocomplete="new-password">
				</div>

				<button type="submit" class="btn auth-split__btn-submit">{{ __('main.Reset_Password_Button') }}</button>
			</form>

			<p class="auth-split__footer mt-4 mb-0">
				<a href="{{ route('login') }}" class="auth-split__link">{{ __('main.Sign_in') }}</a>
			</p>
		</div>
	</div>

	@include('partials.auth-brand')
</div>
@endsection

@section('scripts')
<script>
(function() {
	var toggle = document.querySelector('.auth-split__toggle-pwd');
	if (toggle) {
		toggle.addEventListener('click', function() {
			var id = this.getAttribute('data-target');
			var el = id ? document.querySelector(id) : null;
			if (!el) return;
			var type = el.getAttribute('type');
			var icon = this.querySelector('i');
			if (type === 'password') {
				el.setAttribute('type', 'text');
				if (icon) { icon.classList.remove('fa-eye'); icon.classList.add('fa-eye-slash'); }
			} else {
				el.setAttribute('type', 'password');
				if (icon) { icon.classList.remove('fa-eye-slash'); icon.classList.add('fa-eye'); }
			}
		});
	}
})();
</script>
@endsection
