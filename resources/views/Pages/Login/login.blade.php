@extends('layouts.auth')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/login-register.css') }}" type="text/css">
@endsection

@section('content')
<div class="auth-split min-vh-100 d-flex">
	{{-- Left: Form --}}
	<div class="auth-split__form">
		<div class="auth-split__form-inner">
			<a href="{{ url('/') }}" class="auth-split__back">{{ __('main.Auth_Back_To_Home') }}</a>
			<h1 class="auth-split__title">{{ __('main.Sign_in') }}</h1>
			<p class="auth-split__subtitle">{{ __('main.Sign_in_subtitle') }}</p>

			<div class="auth-split__social">
				<a href="#" class="btn auth-split__social-btn auth-split__social-btn--google" aria-label="Google">
					<i class="fa fa-google" aria-hidden="true"></i>{{ __('main.Continue_with_Google') }}
				</a>
				<a href="#" class="btn auth-split__social-btn auth-split__social-btn--x" aria-label="X">
					<svg class="auth-split__x-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
					{{ __('main.Continue_with_X') }}
				</a>
			</div>

			<div class="auth-split__divider">
				<span>{{ __('main.Or_with_email') }}</span>
			</div>

			<form method="POST" action="{{ route('login') }}">
				@csrf
				<input type="hidden" name="role" value="speaker-agent">

				<div class="form-group">
					<label for="email" class="auth-split__label">{{ __('main.Email') }} *</label>
					<input type="email" id="email" name="email" class="form-control auth-split__input @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="{{ __('main.Placeholder_Email') }}" required autofocus>
					@error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
				</div>

				<div class="form-group">
					<label for="password" class="auth-split__label">{{ __('main.Password') }} *</label>
					<div class="auth-split__password-wrap">
						<input type="password" id="password" name="password" class="form-control auth-split__input @error('password') is-invalid @enderror" placeholder="{{ __('main.Enter_Password') }}" required>
						<button type="button" class="auth-split__toggle-pwd" aria-label="Toggle password" data-target="#password">
							<i class="fa fa-eye" aria-hidden="true"></i>
						</button>
					</div>
					@error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
				</div>

				<div class="auth-split__row">
					<div class="custom-control custom-checkbox">
						<input type="checkbox" name="remember" id="remember" class="custom-control-input" {{ old('remember') ? 'checked' : '' }}>
						<label for="remember" class="custom-control-label">{{ __('main.Remember_Me') }}</label>
					</div>
					@if (Route::has('password.request'))
						<a href="{{ route('password.request') }}" class="auth-split__link">{{ __('main.Forgot_Password_Short') }}</a>
					@endif
				</div>

				<button type="submit" class="btn auth-split__btn-submit">{{ __('main.Sign_in') }}</button>
			</form>

			@if(session('success'))
				<div class="alert alert-success small mt-3 mb-0" role="alert">{{ session('success') }}</div>
			@endif

			<p class="auth-split__footer">
				{{ __('main.Dont_have_account_Register') }} <a href="{{ route('register') }}" class="auth-split__link">{{ __('main.Sign_Up') }}</a>
			</p>

			@if(\Illuminate\Support\Facades\Lang::has('main.By_logging_in_agree'))
			<p class="auth-split__terms small text-muted mt-3 mb-0">
				@php
					$terms = '<a href="#" class="auth-split__link">' . __('main.Terms_of_Service') . '</a>';
					$privacy = '<a href="#" class="auth-split__link">' . __('main.Privacy_Policy') . '</a>';
				@endphp
				{!! __('main.By_logging_in_agree', ['terms' => $terms, 'privacy' => $privacy]) !!}
			</p>
			@endif
		</div>
	</div>

	{{-- Right: Branding --}}
	<div class="auth-split__brand">
		<div class="auth-split__brand-pattern"></div>
		<div class="auth-split__brand-inner">
			<div class="auth-split__brand-logo">
				@if(file_exists(public_path('assets/images/logo-white.png')))
					<img src="{{ asset('assets/images/logo-white.png') }}" alt="{{ option('SiteTitle', 'IDSpeaker') }}" class="auth-split__brand-logo-img">
				@else
					<div class="auth-split__brand-logo-icon">
						<span></span><span></span><span></span>
					</div>
				@endif
				<h2 class="auth-split__brand-title">{{ option('SiteTitle', 'IDSpeaker') }}</h2>
			</div>
			<p class="auth-split__brand-tagline">{{ __('main.info_Contact') }}</p>
		</div>
		<div class="auth-split__brand-float">
			<a href="#" class="auth-split__brand-float-btn" aria-label="Settings"><i class="fa fa-cog"></i></a>
			<a href="#" class="auth-split__brand-float-btn" aria-label="Grid"><i class="fa fa-th"></i></a>
			<a href="#" class="auth-split__brand-float-btn" aria-label="User"><i class="fa fa-user"></i></a>
			<a href="#" class="auth-split__brand-float-btn" aria-label="Theme"><i class="fa fa-moon-o"></i></a>
		</div>
	</div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/login-register.js') }}"></script>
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
