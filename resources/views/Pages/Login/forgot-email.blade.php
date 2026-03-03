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
			<h1 class="auth-split__title">{{ __('main.Forgot_Password_Title') }}</h1>
			<p class="auth-split__subtitle">{{ __('main.Forgot_Password_Subtitle') }}</p>

			@if (session('status'))
				<div class="alert alert-success small mb-3" role="alert">{{ session('status') }}</div>
			@endif
			@if ($errors->has('email'))
				<div class="alert alert-danger small mb-3" role="alert">{{ $errors->first('email') }}</div>
			@endif

			<form method="POST" action="{{ route('password.email') }}">
				@csrf
				<div class="form-group">
					<label for="email" class="auth-split__label">{{ __('main.Email') }} *</label>
					<input type="email" id="email" name="email" class="form-control auth-split__input @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="{{ __('main.Placeholder_Email') }}" required autofocus autocomplete="email">
					@error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
				</div>
				<button type="submit" class="btn auth-split__btn-submit">{{ __('main.Send_Reset_Link') }}</button>
			</form>

			<p class="auth-split__footer mt-4 mb-0">
				<a href="{{ route('login') }}" class="auth-split__link">{{ __('main.Sign_in') }}</a>
			</p>
		</div>
	</div>

	@include('partials.auth-brand')
</div>
@endsection
