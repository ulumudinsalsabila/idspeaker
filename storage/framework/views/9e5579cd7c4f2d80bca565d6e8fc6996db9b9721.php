<!-- Team Member Section Begin -->
<section class="team-member-section spad" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row section-title-row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2><?php echo e(__('main.Explore_Inspiration_Expert')); ?></h2>
					<p><?php echo e(__('main.Explore_Inspiration_Desc')); ?></p>
				</div>
			</div>
		</div>
	</div>
	<div class="container">
		<div class="row member-row">
			<?php $__empty_1 = true; $__currentLoopData = $speakers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $speaker): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
			<div class="member-item set-bg"
				data-setbg="<?php echo e(asset($speaker['image'])); ?>">
				<div class="mi-social">
					<div class="mi-social-inner bg-gradient">
						<a href="<?php echo e($speaker['facebook'] ?? '#'); ?>" target="_blank" rel="noopener"><i class="fa fa-facebook"></i></a>
						<a href="<?php echo e($speaker['instagram'] ?? '#'); ?>" target="_blank" rel="noopener"><i class="fa fa-instagram"></i></a>
						<a href="<?php echo e($speaker['twitter'] ?? '#'); ?>" target="_blank" rel="noopener"><i class="fa fa-twitter"></i></a>
						<a href="<?php echo e($speaker['linkedin'] ?? '#'); ?>" target="_blank" rel="noopener"><i class="fa fa-linkedin"></i></a>
					</div>
				</div>
				<div class="mi-text">
					<?php if(!empty($speaker['slug'])): ?>
						<h5><a href="<?php echo e(route('speakers.show', $speaker['slug'])); ?>" class="text-white"><?php echo e($speaker['name']); ?></a></h5>
					<?php else: ?>
						<h5><?php echo e($speaker['name']); ?></h5>
					<?php endif; ?>
					<span><?php echo e($speaker['role'] ?? 'Speaker'); ?></span>
				</div>
			</div>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
			<div class="col-12 text-center py-4 text-muted"><?php echo e(__('main.No_Speakers_Yet') ?? 'No speakers yet. Add speakers in Dashboard.'); ?></div>
			<?php endif; ?>
		</div>
	</div>
	<div class="row mt-4">
		<div class="col text-center">
			<a href="/speakers" class="btn primary-btn">
				<?php echo e(__('main.Discover_All')); ?>

			</a>
		</div>
	</div>

</section>
<!-- Team Member Section End --><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/partials/teams.blade.php ENDPATH**/ ?>