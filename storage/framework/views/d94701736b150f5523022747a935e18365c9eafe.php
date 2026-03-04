
<div class="auth-split__brand">
	<div class="auth-split__brand-pattern"></div>
	<div class="auth-split__brand-inner">
		<div class="auth-split__brand-logo">
			<?php
				$authLogoAlt = 'IDSpeaker';
				try { $authLogoAlt = option('SiteTitle', 'IDSpeaker'); } catch (\Throwable $e) {}
			?>
			<?php if(option('SiteLogoWhite') && file_exists(public_path(option('SiteLogoWhite')))): ?>
				<img src="<?php echo e(asset(option('SiteLogoWhite'))); ?>" alt="<?php echo e($authLogoAlt); ?>" class="auth-split__brand-logo-img">
			<?php elseif(file_exists(public_path('assets/images/logo-white.png'))): ?>
				<img src="<?php echo e(asset('assets/images/logo-white.png')); ?>" alt="<?php echo e($authLogoAlt); ?>" class="auth-split__brand-logo-img">
			<?php else: ?>
				<div class="auth-split__brand-logo-icon">
					<span></span><span></span><span></span>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<div class="auth-split__brand-float">
		<a href="#" class="auth-split__brand-float-btn" aria-label="Settings"><i class="fa fa-cog"></i></a>
		<a href="#" class="auth-split__brand-float-btn" aria-label="Grid"><i class="fa fa-th"></i></a>
		<a href="#" class="auth-split__brand-float-btn" aria-label="User"><i class="fa fa-user"></i></a>
		<a href="#" class="auth-split__brand-float-btn" aria-label="Theme"><i class="fa fa-moon-o"></i></a>
	</div>
</div>
<?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/partials/auth-brand.blade.php ENDPATH**/ ?>