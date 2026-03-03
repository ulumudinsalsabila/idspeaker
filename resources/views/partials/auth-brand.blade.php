{{-- Panel branding kanan (login, register, password reset) --}}
<div class="auth-split__brand">
	<div class="auth-split__brand-pattern"></div>
	<div class="auth-split__brand-inner">
		<div class="auth-split__brand-logo">
			@php
				$authLogoAlt = 'IDSpeaker';
				try { $authLogoAlt = option('SiteTitle', 'IDSpeaker'); } catch (\Throwable $e) {}
			@endphp
			@if(option('SiteLogoWhite') && file_exists(public_path(option('SiteLogoWhite'))))
				<img src="{{ asset(option('SiteLogoWhite')) }}" alt="{{ $authLogoAlt }}" class="auth-split__brand-logo-img">
			@elseif(file_exists(public_path('assets/images/logo-white.png')))
				<img src="{{ asset('assets/images/logo-white.png') }}" alt="{{ $authLogoAlt }}" class="auth-split__brand-logo-img">
			@else
				<div class="auth-split__brand-logo-icon">
					<span></span><span></span><span></span>
				</div>
			@endif
		</div>
	</div>
	<div class="auth-split__brand-float">
		<a href="#" class="auth-split__brand-float-btn" aria-label="Settings"><i class="fa fa-cog"></i></a>
		<a href="#" class="auth-split__brand-float-btn" aria-label="Grid"><i class="fa fa-th"></i></a>
		<a href="#" class="auth-split__brand-float-btn" aria-label="User"><i class="fa fa-user"></i></a>
		<a href="#" class="auth-split__brand-float-btn" aria-label="Theme"><i class="fa fa-moon-o"></i></a>
	</div>
</div>
