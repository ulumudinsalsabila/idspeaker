<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/login-register.css')); ?>" type="text/css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-split min-vh-100 d-flex">
	
	<div class="auth-split__form">
		<div class="auth-split__form-inner">
			<a href="<?php echo e(url('/')); ?>" class="auth-split__back"><?php echo e(__('main.Auth_Back_To_Home')); ?></a>
			<h1 class="auth-split__title"><?php echo e(__('main.Register')); ?></h1>
			<p class="auth-split__subtitle"><?php echo e(__('main.Register_subtitle')); ?></p>

			<div class="auth-split-register-card">
				<h5 class="auth-split-register-card__heading"><?php echo e(__('main.Register_choose_heading')); ?></h5>

				<div class="tab-menu auth-split-register-tabs">
					<ul>
						<li><a href="#" class="tab-link active" data-tab="user-reservation">User</a></li>
						<li><a href="#" class="tab-link" data-tab="speaker-agen">Speaker / Agen</a></li>
					</ul>
				</div>

				<div class="tab-content auth-split-register-content">
					
					<div id="user-reservation" class="tab-pane active">
						<form id="register-form" action="<?php echo e(route('register.user.submit')); ?>" method="POST">
							<?php echo csrf_field(); ?>
							<input type="hidden" name="role" id="role" value="speaker-agent">
							<div class="form-group">
								<label for="full_name" class="auth-split__label">Nama lengkap</label>
								<input type="text" class="form-control auth-split__input <?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="full_name" name="full_name" placeholder="Masukkan nama lengkap" value="<?php echo e(old('full_name')); ?>" required>
								<?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
							</div>
							<div class="form-group">
								<label for="phone" class="auth-split__label">No Handphone</label>
								<input type="text" class="form-control auth-split__input <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="phone" name="phone" placeholder="Masukkan nomor handphone" value="<?php echo e(old('phone')); ?>" required>
								<?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
							</div>
							<div class="form-group">
								<label for="email" class="auth-split__label">Email</label>
								<input type="email" class="form-control auth-split__input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="email" name="email" placeholder="Masukkan email anda" value="<?php echo e(old('email')); ?>" required>
								<?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
							</div>
							<div class="form-group">
								<label for="password" class="auth-split__label">Kata sandi</label>
								<input type="password" class="form-control auth-split__input <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="password" name="password" placeholder="Masukkan kata sandi anda" required>
								<?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
							</div>
							<div class="form-group">
								<label for="password_confirmation" class="auth-split__label">Konfirmasi kata sandi</label>
								<input type="password" class="form-control auth-split__input" id="password_confirmation" name="password_confirmation" placeholder="Masukkan kembali kata sandi anda" required>
							</div>
							<button type="submit" class="btn auth-split__btn-submit">Daftar</button>
							<?php if(session('success')): ?>
								<div class="alert alert-success alert-dismissible fade show mt-3 small" role="alert">
									<?php echo e(session('success')); ?>

									<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
								</div>
							<?php endif; ?>
						</form>
					</div>

					
					<div id="speaker-agen" class="tab-pane" style="display: none;">
						<form id="role-form" method="GET" action="<?php echo e(url('/register')); ?>">
							<input type="hidden" name="role" id="role-speaker" value="">
							<div class="auth-split-role-grid">
								<button type="button" class="btn auth-split__social-btn auth-split-role-btn role-btn" data-role="personal">Personal</button>
								<button type="button" class="btn auth-split__social-btn auth-split-role-btn role-btn" data-role="agent">Agent</button>
								<button type="button" class="btn auth-split__social-btn auth-split-role-btn role-btn" data-role="company">Company</button>
								<button type="button" class="btn auth-split__social-btn auth-split-role-btn role-btn" data-role="admin">Admin</button>
							</div>
							<button type="submit" id="submit-btn" class="btn auth-split__btn-submit mt-4" disabled>Lanjut</button>
						</form>
					</div>
				</div>

				<p class="auth-split__footer mt-3 mb-0">
					Sudah memiliki akun? <a href="<?php echo e(route('login')); ?>" class="auth-split__link">Masuk di sini</a>
				</p>
			</div>
		</div>
	</div>

	
	<div class="auth-split__brand">
		<div class="auth-split__brand-pattern"></div>
		<div class="auth-split__brand-inner">
			<div class="auth-split__brand-logo">
				<?php if(file_exists(public_path('assets/images/logo-white.png'))): ?>
					<img src="<?php echo e(asset('assets/images/logo-white.png')); ?>" alt="<?php echo e(option('SiteTitle', 'IDSpeaker')); ?>" class="auth-split__brand-logo-img">
				<?php else: ?>
					<div class="auth-split__brand-logo-icon">
						<span></span><span></span><span></span>
					</div>
				<?php endif; ?>
				<h2 class="auth-split__brand-title"><?php echo e(option('SiteTitle', 'IDSpeaker')); ?></h2>
			</div>
			<p class="auth-split__brand-tagline"><?php echo e(__('main.info_Contact')); ?></p>
		</div>
		<div class="auth-split__brand-float">
			<a href="#" class="auth-split__brand-float-btn" aria-label="Settings"><i class="fa fa-cog"></i></a>
			<a href="#" class="auth-split__brand-float-btn" aria-label="Grid"><i class="fa fa-th"></i></a>
			<a href="#" class="auth-split__brand-float-btn" aria-label="User"><i class="fa fa-user"></i></a>
			<a href="#" class="auth-split__brand-float-btn" aria-label="Theme"><i class="fa fa-moon-o"></i></a>
		</div>
	</div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('assets/js/login-register.js')); ?>"></script>
<script>
(function() {
	var tabLinks = document.querySelectorAll('.auth-split-register-tabs .tab-link');
	var panes = document.querySelectorAll('.auth-split-register-content .tab-pane');
	var roleForm = document.getElementById('role-form');
	var roleInput = document.getElementById('role-speaker');
	var submitBtn = document.getElementById('submit-btn');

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
			});
		});
	}

	var roleBtns = document.querySelectorAll('.role-btn[data-role]');
	if (roleBtns.length && roleInput && submitBtn) {
		roleBtns.forEach(function(btn) {
			btn.addEventListener('click', function() {
				var role = this.getAttribute('data-role');
				roleBtns.forEach(function(b) { b.classList.remove('auth-split-role-btn--active'); });
				this.classList.add('auth-split-role-btn--active');
				roleInput.value = role;
				submitBtn.disabled = false;
				submitBtn.style.opacity = '1';
			});
		});
	}

	if (roleForm && roleInput) {
		roleForm.addEventListener('submit', function(e) {
			var role = roleInput.value;
			if (role === 'personal') window.location.href = '<?php echo e(route("register.personal")); ?>';
			else if (role === 'agent') window.location.href = '<?php echo e(route("register.agent")); ?>';
			else if (role === 'company') window.location.href = '<?php echo e(route("register.company")); ?>';
			else if (role === 'admin') window.location.href = '<?php echo e(route("register.admin")); ?>';
			else return;
			e.preventDefault();
		});
	}
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Pages/Register/choose_role.blade.php ENDPATH**/ ?>