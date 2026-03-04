<?php $__env->startSection('content'); ?>
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="breadcrumb-text">
					<h2><?php echo e($main->breadcrumb_title ?? __('main.About_Us')); ?></h2>
					<div class="bt-option">
					    <span><?php echo e(__('main.Home')); ?> | </span>
						<span><?php echo e($main->breadcrumb_title ?? __('main.About_Us')); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Breadcrumb Section End -->

<!-- About Section Begin -->
<section class="about-section spad">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2><?php echo e($main->section_title ?? 'Semuanya Tentang Kami'); ?></h2>
					<?php if(!empty($main->section_content)): ?>
						<?php $__currentLoopData = explode("\n\n", $main->section_content); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $para): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<p class="<?php echo e($loop->first ? 'f-para' : ''); ?>"><?php echo nl2br(e(trim($para))); ?></p>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					<?php else: ?>
					<p class="f-para"><?php echo e(__('main.Description_About')); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- About Section End -->

<!-- Story Section Begin -->
<?php if(isset($stories) && $stories->isNotEmpty()): ?>
<section class="story-section ">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2><?php echo e($main->story_title ?? 'Tentang Kami'); ?></h2>
					<?php if(!empty($main->story_subtitle)): ?>
					<p><?php echo nl2br(e($main->story_subtitle)); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<div class="row">
			<?php $half = (int) ceil($stories->count() / 2); $left = $stories->take($half); $right = $stories->skip($half); ?>
			<div class="col-lg-6">
				<div class="story-left">
					<?php $__currentLoopData = $left; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<div class="story-item">
						<h2><?php echo e($s->year); ?></h2>
						<div class="si-text">
							<h4><?php echo e($s->title); ?></h4>
							<p><?php echo nl2br(e($s->description)); ?></p>
						</div>
					</div>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="story-right">
					<?php $__currentLoopData = $right; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<div class="story-item">
						<h2><?php echo e($s->year); ?></h2>
						<div class="si-text">
							<h4><?php echo e($s->title); ?></h4>
							<p><?php echo nl2br(e($s->description)); ?></p>
						</div>
					</div>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				</div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>
<!-- Story Section End -->


<!-- Testimonial Section Begin -->
<?php if(isset($testimonials) && $testimonials->isNotEmpty()): ?>
<section class="testimonial-section spad">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2><?php echo e($main->testimonial_title ?? 'Testimoni'); ?></h2>
					<?php if(!empty($main->testimonial_subtitle)): ?>
					<p><?php echo nl2br(e($main->testimonial_subtitle)); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12">
				<div class="row">
					<div class="testimonial-slider owl-carousel">
						<?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<div class="col-lg-6">
							<div class="testimonial-item">
								<div class="ti-author">
									<div class="quote-pic">
										<img src="<?php echo e(asset('assets/images/quote.png')); ?>" alt="Quote Icon">
									</div>
									<div class="ta-pic">
										<img src="<?php echo e($t->image ? asset($t->image) : asset('assets/images/default-avatar.png')); ?>" alt="<?php echo e($t->name); ?>">
									</div>
									<div class="ta-text">
										<h5><?php echo e($t->name); ?></h5>
										<span><?php echo e($t->role); ?></span>
									</div>
								</div>
								<p>"<?php echo nl2br(e($t->quote)); ?>"</p>
							</div>
						</div>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>
<!-- Testimonial Section End -->

<?php echo $__env->make('partials.contact', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Contact Form Section Begin -->
<section class="contact-from-section spad">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2>Contact Us By Email!</h2>
					<p>Fill out the form below to recieve a free and confidential intial consultation.</p>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12">
				<form action="#" class="comment-form contact-form">
					<div class="row">
						<div class="col-lg-4">
							<input type="text" placeholder="Name">
						</div>
						<div class="col-lg-4">
							<input type="text" placeholder="Email">
						</div>
						<div class="col-lg-4">
							<input type="text" placeholder="Phone">
						</div>
						<div class="col-lg-12 text-center">
							<textarea placeholder="Messages"></textarea>
							<button type="submit" class="site-btn">Send Message</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Pages/about.blade.php ENDPATH**/ ?>