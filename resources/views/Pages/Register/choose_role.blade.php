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
			<h1 class="auth-split__title">{{ __('main.Register') }}</h1>
			<p class="auth-split__subtitle">{{ __('main.Register_subtitle') }}</p>

			<div class="auth-split-register-card">
				<h5 class="auth-split-register-card__heading">{{ __('main.Register_choose_heading') }}</h5>

				<div class="tab-menu auth-split-register-tabs">
					<ul>
						<li><a href="#" class="tab-link active" data-tab="user-reservation">User</a></li>
						<li><a href="#" class="tab-link" data-tab="speaker-agen">Speaker / Agen</a></li>
					</ul>
				</div>

				<div class="tab-content auth-split-register-content">
					{{-- Register User --}}
					<div id="user-reservation" class="tab-pane active">
						<form id="register-form" action="{{ route('register.user.submit') }}" method="POST">
							@csrf
							<input type="hidden" name="role" id="role" value="speaker-agent">
							<div class="form-group">
								<label for="full_name" class="auth-split__label">Nama lengkap</label>
								<input type="text" class="form-control auth-split__input @error('full_name') is-invalid @enderror" id="full_name" name="full_name" placeholder="Masukkan nama lengkap" value="{{ old('full_name') }}" required>
								@error('full_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
							</div>
							<div class="form-group">
								<label for="phone" class="auth-split__label">No Handphone</label>
								<input type="text" class="form-control auth-split__input @error('phone') is-invalid @enderror" id="phone" name="phone" placeholder="Masukkan nomor handphone" value="{{ old('phone') }}" required>
								@error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
							</div>
							<div class="form-group">
								<label for="email" class="auth-split__label">Email</label>
								<input type="email" class="form-control auth-split__input @error('email') is-invalid @enderror" id="email" name="email" placeholder="Masukkan email anda" value="{{ old('email') }}" required>
								@error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
							</div>
							<div class="form-group">
								<label for="password" class="auth-split__label">Kata sandi</label>
								<input type="password" class="form-control auth-split__input @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan kata sandi anda" required>
								@error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
							</div>
							<div class="form-group">
								<label for="password_confirmation" class="auth-split__label">Konfirmasi kata sandi</label>
								<input type="password" class="form-control auth-split__input" id="password_confirmation" name="password_confirmation" placeholder="Masukkan kembali kata sandi anda" required>
							</div>
							<button type="submit" class="btn auth-split__btn-submit">Daftar</button>
							@if(session('success'))
								<div class="alert alert-success alert-dismissible fade show mt-3 small" role="alert">
									{{ session('success') }}
									<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
								</div>
							@endif
						</form>
					</div>

					{{-- Register Speaker / Agen: step 1 pilih role --}}
					<div id="speaker-agen" class="tab-pane" style="display: none;">
						<div id="register-speaker-step1">
							<div class="auth-split-role-grid">
								<button type="button" class="btn auth-split__social-btn auth-split-role-btn role-btn" data-role="personal">Personal</button>
								<button type="button" class="btn auth-split__social-btn auth-split-role-btn role-btn" data-role="agent">Agent</button>
								<button type="button" class="btn auth-split__social-btn auth-split-role-btn role-btn" data-role="company">Company</button>
								<button type="button" class="btn auth-split__social-btn auth-split-role-btn role-btn" data-role="admin">Admin</button>
							</div>
							<button type="button" id="submit-btn" class="btn auth-split__btn-submit mt-4" disabled>Lanjut</button>
						</div>
						{{-- Step 2: form per role (muncul di halaman yang sama) --}}
						<div id="register-speaker-step2" class="register-step2-wrap" style="display: none;">
							<button type="button" class="auth-split__back-btn mb-3 register-step2-back">← Kembali</button>
							<div id="register-step2-personal" class="register-step2-pane" style="display: none;">
								<form action="{{ route('register.personal.submit') }}" method="POST" class="register-step2-form">
									@csrf
									<input type="hidden" name="role" value="speaker-agent">
									<div class="form-group"><label class="auth-split__label">Nama lengkap</label><input type="text" name="full_name" class="form-control auth-split__input" placeholder="Masukkan nama lengkap" value="{{ old('full_name') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Alamat</label><input type="text" name="address" class="form-control auth-split__input" placeholder="Masukkan alamat" value="{{ old('address') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Profesi</label><input type="text" name="profession" class="form-control auth-split__input" placeholder="Masukkan profesi" value="{{ old('profession') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Telepon</label><input type="text" name="phone" class="form-control auth-split__input" placeholder="Masukkan nomor telepon" value="{{ old('phone') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Email</label><input type="email" name="email" class="form-control auth-split__input" placeholder="Masukkan email" value="{{ old('email') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Kata sandi</label><input type="password" name="password" class="form-control auth-split__input" placeholder="Masukkan kata sandi" required></div>
									<div class="form-group"><label class="auth-split__label">Konfirmasi kata sandi</label><input type="password" name="password_confirmation" class="form-control auth-split__input" placeholder="Masukkan kembali kata sandi" required></div>
									<button type="submit" class="btn auth-split__btn-submit">Daftar</button>
								</form>
							</div>
							<div id="register-step2-agent" class="register-step2-pane" style="display: none;">
								<form action="{{ route('register.agent.submit') }}" method="POST" class="register-step2-form">
									@csrf
									<input type="hidden" name="role" value="speaker-agent">
									<div class="form-group"><label class="auth-split__label">Nama Agent</label><input type="text" name="full_name" class="form-control auth-split__input" placeholder="Masukkan nama lengkap" value="{{ old('full_name') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Alamat</label><input type="text" name="address" class="form-control auth-split__input" placeholder="Masukkan alamat" value="{{ old('address') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Telepon</label><input type="text" name="phone" class="form-control auth-split__input" placeholder="Masukkan nomor telepon" value="{{ old('phone') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Email</label><input type="email" name="email" class="form-control auth-split__input" placeholder="Masukkan email" value="{{ old('email') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Kata sandi</label><input type="password" name="password" class="form-control auth-split__input" placeholder="Masukkan kata sandi" required></div>
									<div class="form-group"><label class="auth-split__label">Konfirmasi kata sandi</label><input type="password" name="password_confirmation" class="form-control auth-split__input" placeholder="Masukkan kembali kata sandi" required></div>
									<button type="submit" class="btn auth-split__btn-submit">Daftar</button>
								</form>
							</div>
							<div id="register-step2-company" class="register-step2-pane" style="display: none;">
								<form action="{{ route('register.company.submit') }}" method="POST" class="register-step2-form">
									@csrf
									<input type="hidden" name="role" value="speaker-agent">
									<div class="form-group"><label class="auth-split__label">Nama Perusahaan</label><input type="text" name="full_name" class="form-control auth-split__input" placeholder="Masukkan nama perusahaan" value="{{ old('full_name') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Alamat</label><input type="text" name="address" class="form-control auth-split__input" placeholder="Masukkan alamat" value="{{ old('address') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Telepon</label><input type="text" name="phone" class="form-control auth-split__input" placeholder="Masukkan nomor telepon" value="{{ old('phone') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Email</label><input type="email" name="email" class="form-control auth-split__input" placeholder="Masukkan email" value="{{ old('email') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Kata sandi</label><input type="password" name="password" class="form-control auth-split__input" placeholder="Masukkan kata sandi" required></div>
									<div class="form-group"><label class="auth-split__label">Konfirmasi kata sandi</label><input type="password" name="password_confirmation" class="form-control auth-split__input" placeholder="Masukkan kembali kata sandi" required></div>
									<button type="submit" class="btn auth-split__btn-submit">Daftar</button>
								</form>
							</div>
							<div id="register-step2-admin" class="register-step2-pane" style="display: none;">
								<form action="{{ route('register.admin.submit') }}" method="POST" class="register-step2-form">
									@csrf
									<input type="hidden" name="role" value="admin">
									<div class="form-group"><label class="auth-split__label">Nama Admin</label><input type="text" name="full_name" class="form-control auth-split__input" placeholder="Masukkan nama lengkap" value="{{ old('full_name') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Alamat</label><input type="text" name="address" class="form-control auth-split__input" placeholder="Masukkan alamat" value="{{ old('address') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Telepon</label><input type="text" name="phone" class="form-control auth-split__input" placeholder="Masukkan nomor telepon" value="{{ old('phone') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Email</label><input type="email" name="email" class="form-control auth-split__input" placeholder="Masukkan email" value="{{ old('email') }}" required></div>
									<div class="form-group"><label class="auth-split__label">Kata sandi</label><input type="password" name="password" class="form-control auth-split__input" placeholder="Masukkan kata sandi" required></div>
									<div class="form-group"><label class="auth-split__label">Konfirmasi kata sandi</label><input type="password" name="password_confirmation" class="form-control auth-split__input" placeholder="Masukkan kembali kata sandi" required></div>
									<button type="submit" class="btn auth-split__btn-submit">Daftar</button>
								</form>
							</div>
						</div>
					</div>
				</div>

				<p class="auth-split__footer mt-3 mb-0">
					Sudah memiliki akun? <a href="{{ route('login') }}" class="auth-split__link">Masuk di sini</a>
				</p>
			</div>
		</div>
	</div>

	{{-- Right: Branding (same as login) --}}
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
			</div>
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
	var tabLinks = document.querySelectorAll('.auth-split-register-tabs .tab-link');
	var panes = document.querySelectorAll('.auth-split-register-content .tab-pane');
	var step1 = document.getElementById('register-speaker-step1');
	var step2 = document.getElementById('register-speaker-step2');
	var submitBtn = document.getElementById('submit-btn');
	var step2Panes = document.querySelectorAll('.register-step2-pane');
	var backBtn = document.querySelector('.register-step2-back');

	if (tabLinks.length) {
		tabLinks.forEach(function(link) {
			link.addEventListener('click', function(e) {
				e.preventDefault();
				var tab = this.getAttribute('data-tab');
				tabLinks.forEach(function(l) { l.classList.remove('active'); });
				panes.forEach(function(p) { p.style.display = 'none'; });
				this.classList.add('active');
				var pane = document.getElementById(tab);
				if (pane) { pane.style.display = 'block'; pane.classList.add('active'); }
				if (tab === 'speaker-agen' && step1 && step2) {
					step2.style.display = 'none';
					step1.style.display = 'block';
				}
			});
		});
	}

	var selectedRole = '';
	var roleBtns = document.querySelectorAll('#register-speaker-step1 .role-btn[data-role]');
	if (roleBtns.length && submitBtn) {
		roleBtns.forEach(function(btn) {
			btn.addEventListener('click', function() {
				var role = this.getAttribute('data-role');
				roleBtns.forEach(function(b) { b.classList.remove('auth-split-role-btn--active'); });
				this.classList.add('auth-split-role-btn--active');
				selectedRole = role;
				submitBtn.disabled = false;
				submitBtn.style.opacity = '1';
			});
		});
	}

	if (submitBtn && step1 && step2 && step2Panes.length) {
		submitBtn.addEventListener('click', function() {
			if (!selectedRole) return;
			step1.style.display = 'none';
			step2.style.display = 'block';
			step2Panes.forEach(function(p) { p.style.display = 'none'; });
			var target = document.getElementById('register-step2-' + selectedRole);
			if (target) target.style.display = 'block';
		});
	}

	if (backBtn && step1 && step2) {
		backBtn.addEventListener('click', function() {
			step2.style.display = 'none';
			step1.style.display = 'block';
			step2Panes.forEach(function(p) { p.style.display = 'none'; });
			selectedRole = '';
			if (submitBtn) { submitBtn.disabled = true; submitBtn.style.opacity = '0.5'; }
			roleBtns.forEach(function(b) { b.classList.remove('auth-split-role-btn--active'); });
		});
	}
})();
</script>
@endsection
