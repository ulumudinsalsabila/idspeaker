<!-- Team Member Section Begin -->
<section class="team-member-section spad" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row" style="margin-left:5px;margin-right:2%">
			<div class="col-lg-12">
				<div class="section-title">
					<h2><?php echo e(__('main.Explore_Inspiration_Expert')); ?></h2>
					<p><?php echo e(__('main.Explore_Inspiration_Desc')); ?></p>
				</div>
			</div>
		</div>
	</div>
	<div class="container">
		<div class="row" style="margin-left:5px;margin-right:2%">
			<?php $__currentLoopData = $speakers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $speaker): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
			<div class="member-item set-bg"
				data-setbg="<?php echo e(asset('assets/images/'. $speaker['image'] .'')); ?>">
				<div class="mi-social">
					<div class="mi-social-inner bg-gradient">
						<a href="<?php echo e($speaker['facebook']); ?>"><i class="fa fa-facebook"></i></a>
						<a href="<?php echo e($speaker['instagram']); ?>"><i class="fa fa-instagram"></i></a>
						<a href="<?php echo e($speaker['twitter']); ?>"><i class="fa fa-twitter"></i></a>
						<a href="<?php echo e($speaker['linkedin']); ?>"><i class="fa fa-linkedin"></i></a>
					</div>
				</div>
				<div class="mi-text">
					<h5><?php echo e($speaker['name']); ?></h5>
					<span><?php echo e($speaker['role']); ?></span>
				</div>
			</div>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<!-- Team Member Section End --><?php /**PATH /home/mantradx/idspeaker.com/resources/views/partials/teams.blade.php ENDPATH**/ ?>