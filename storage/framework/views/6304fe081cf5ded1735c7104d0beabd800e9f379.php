 <?php $__env->startSection('content'); ?>
<!-- Hero Section Begin -->
<section class="hero-section set-bg"
	data-setbg="<?php echo e(asset('assets/images/bg-home/5.jpg')); ?>"
	style="background-position-y: 38%; padding-bottom: 100px; margin-top: -90px;">
	<div class="container header-trigger">
		<div class="row">
			<div class="col-lg-9 d-flex align-items-center">
				<div class="hero-text">
					<!-- <span>5 to 9 may 2019, mardavall hotel, New York</span> -->
					<h2 style="margin-top: 5%;"><?php echo e(__('main.Website_Caption')); ?></h2>
					<p style="color: white; font-size: 18px;">
						<?php echo e(__('main.IDSpeaker_Welcome')); ?>

					</p>
					<a href="<?php echo e(url('/book-speaker')); ?>" class="primary-btn"><?php echo e(__('main.Book_Speaker')); ?></a>
				</div>
			</div>
			<div class="col-lg-4">

			</div>
		</div>
	</div>
</section>
<!-- Hero Section End -->

<!-- Search Section -->
<section class="search-section">
	<div class="container search-section-container">
		<div class="row">
			<div class="col-sm-4">
				<div>
					<h3>&#10077;<?php echo e(__('main.Home_Quote')); ?>&#10078;</h3>
				</div>
			</div>

			<div class="col-sm-8">
				<form action="<?php echo e(route('speakers')); ?>" method="GET">
					<?php echo csrf_field(); ?>
					<div class="form-group row search-box">
						<div class="col-sm-12 text-left">
							<label for="search"><?php echo e(__('main.Start_Search')); ?></label>
						</div>
						<div class="col-sm-10" style="padding-right: 10px;">
							<input class="form-control home-search" type="text" id="search" name="search" placeholder="<?php echo e(__('main.Search_Placeholder')); ?>">
						</div>
						<div class="col-sm-2 container-btn-search">
							<button type="submit"><?php echo e(__('main.Search')); ?></button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>
<!-- Search Section End -->

<?php echo $__env->make('partials.options', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Counter Section Begin -->
<!-- <section class="counter-section bg-gradient">
	<div class="container">
		<div class="row">
			<div class="col-lg-4">
				<div class="counter-text">
					<span><?php echo e(__('main.Dont_Miss_Out')); ?></span>
					<h3><?php echo e(__('main.Countdown_Text')); ?></h3>
				</div>
			</div>

			<div class="col-lg-8">
				<div class="cd-timer" id="countdown">
					<div class="cd-item">
						<span>40</span>
						<p><?php echo e(__('main.Days')); ?></p>
					</div>
					<div class="cd-item">
						<span>18</span>
						<p><?php echo e(__('main.Hours')); ?></p>
					</div>
					<div class="cd-item">
						<span>46</span>
						<p><?php echo e(__('main.Minutes')); ?></p>
					</div>
					<div class="cd-item">
						<span>32</span>
						<p><?php echo e(__('main.Seconds')); ?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section> -->
<!-- Counter Section End -->

<!-- Home About Section Begin -->
<section class="home-about-section spad">
	<div class="container">
		<div class="row">
			<div class="col-lg-6">
				<div class="ha-pic">
					<img src="<?php echo e(asset('assets/images/h-about.jpg')); ?>" alt>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="ha-text">
					<h2><?php echo e(__('main.About_IDSpeaker')); ?></h2>
					<p><?php echo e(__('main.Description_About')); ?></p>
					<ul>
						<li><span class="icon_check"></span> <?php echo e(__('main.Seminar_Workshop')); ?></li>
						<li><span class="icon_check"></span> <?php echo e(__('main.Training_Workshop')); ?></li>
						<li><span class="icon_check"></span> <?php echo e(__('main.Webinar_Online')); ?></li>
						<li><span class="icon_check"></span> <?php echo e(__('main.Talkshow_Discussion')); ?></li>
						<li><span class="icon_check"></span> <?php echo e(__('main.Motivational_Speaking')); ?></li>
						<li><span class="icon_check"></span> <?php echo e(__('main.Skill_Development')); ?></li>
						<li><span class="icon_check"></span> <?php echo e(__('main.Consult_Mentoring')); ?></li>
					</ul>
					<a href="#" class="btn primary-btn"><?php echo e(__('main.Find_Now')); ?></a>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Home About Section End -->

<?php echo $__env->make('partials.teams', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- latest BLog Section Begin -->
<section class="latest-blog spad">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2><?php echo e(__('main.Latest_News')); ?></h2>
					<p><?php echo e(__('main.Follow_Latest_News')); ?></p>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-6">
				<div class="latest-item set-bg large-item"
					data-setbg="<?php echo e(asset('assets/images/blog/latest-b/latest-1.jpg')); ?>">
					<div class="li-tag"><?php echo e(__('main.Marketing')); ?></div>
					<div class="li-text">
						<h4><a href="./blog-details.html"><?php echo e(__('main.Title_News_1')); ?></a></h4>
						<span><i class="fa fa-clock-o"></i> <?php echo e(__('main.Date_News_1')); ?></span>
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="latest-item set-bg"
					data-setbg="<?php echo e(asset('assets/images/blog/latest-b/latest-2.jpg')); ?>">
					<div class="li-tag"><?php echo e(__('main.Experience')); ?></div>
					<div class="li-text">
						<h5><a href="./blog-details.html"><?php echo e(__('main.Title_News_2')); ?></a></h5>
						<span><i class="fa fa-clock-o"></i> <?php echo e(__('main.Date_News_2')); ?></span>
					</div>
				</div>
				<div class="latest-item set-bg"
					data-setbg="<?php echo e(asset('assets/images/blog/latest-b/latest-3.jpg')); ?>">
					<div class="li-tag"><?php echo e(__('main.Marketing')); ?></div>
					<div class="li-text">
						<h5><a href="./blog-details.html"><?php echo e(__('main.Title_News_3')); ?></a></h5>
						<span><i class="fa fa-clock-o"></i> <?php echo e(__('main.Date_News_3')); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- latest BLog Section End -->

<?php echo $__env->make('partials.contact', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/muhajir/Documents/idspeakers/Evenio/resources/views/Pages/home.blade.php ENDPATH**/ ?>