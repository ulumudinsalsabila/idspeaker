 <?php $__env->startSection('content'); ?>

<!-- Hero Section Begin -->
<section class="hero-section set-bg"
	data-setbg="https://html.themegenix.com/evente/assets/img/hero/hero-3/slider-2.jpg"
	style="background-position-y: 38%; padding-bottom: 100px; margin-top: -90px;">
	<div class="container header-trigger">
		<div class="row">
			<div class="col-lg-10 d-flex align-items-center">
				<div class="hero-text" data-aos="fade-up" data-aos-delay="400" data-aos-duration="2000">
					<!-- <span>5 to 9 may 2019, mardavall hotel, New York</span> -->
					<h2 style="margin-top: 5%;"><?php echo e(__('main.Website_Caption')); ?></br>– Lifeguru.id</h2>
					<p style="color: white; font-size: 18px;">
						<?php echo e(__('main.Lifeguru_Welcome')); ?>

					</p>
					<a href="https://wa.me/+62895411149046" class="primary-btn" target="_blank" style="margin-top:1%"><?php echo e(__('main.Contact_WA')); ?></a>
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
	<div class="container">
		<div class="row">
			<div class="search-section-container">
				<div class="col-sm-4">
					<div>
						<h3 class="text-center"><?php echo e(__('main.Home_Quote')); ?></h3>
					</div>
				</div>

				<div class="col-sm-8">
					<form action="<?php echo e(route('speakers.search')); ?>" method="POST">
						<?php echo csrf_field(); ?>
						<div class="form-group row search-box">
							<!-- <div class="col-sm-12 start-search-text">
								<label for="search"><?php echo e(__('main.Start_Search')); ?></label>
							</div> -->
							<div class="col-sm-9">
								<input class="form-control home-search" type="text" id="keyword" name="keyword" placeholder="<?php echo e(__('main.Start_Search')); ?>">
							</div>
							<div class="col-sm-2 container-btn-search" >
								<button type="submit" class="primary-btn search-font"><?php echo e(__('main.Search')); ?></button>
							</div>
						</div>
					</form>
				</div>

			</div>
		</div>
	</div>
</section>
<!-- Search Section End -->

<?php echo $__env->make('partials.options', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Home About Section Begin -->
<section class="spad" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row">
			<div class="col-lg-6">
				<div class="ha-pic">
					<img src="<?php echo e(asset('assets/images/h-about.jpg')); ?>" alt>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="ha-text">
					<h2><?php echo e(__('main.About_Lifeguru')); ?></h2>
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
					<a href="#" class="btn primary-btn search-font"><?php echo e(__('main.Find_Now')); ?></a>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Home About Section End -->

<section class="schedule-section spad" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2><?php echo e(__('main.Popular_Program')); ?></h2>
					<p><?php echo e(__('main.Popular_Program_Description')); ?></p>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12">
				<div class="schedule-tab">
					<ul class="nav nav-tabs" role="tablist">
						<li class="nav-item">
							<a class="nav-link active" data-toggle="tab"
								href="#tabs-terbaru" role="tab">
								<h5><?php echo e(__('main.Latest')); ?></h5>
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" data-toggle="tab"
								href="#tabs-terpopuler" role="tab">
								<h5><?php echo e(__('main.Most_Popular')); ?></h5>
							</a>
						</li>
					</ul><!-- Tab panes -->
					<div class="tab-content">
						<?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<div class="tab-pane <?php if($event['category'] == 'terpopuler'): ?> active <?php else: ?> <?php endif; ?>"
							id="tabs-<?php echo e($event['category']); ?>"
							role="tabpanel">
							<?php $__currentLoopData = $event['data']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<a href="<?php echo e(route('package-program', ['slug' => $data['event_name']])); ?>" style="text-decoration: none; color: inherit;">
								<div class="st-content">
									<div class="container">
										<div class="row">
											<div class="col-lg-3">
												<div class="sc-pic">
													<img
														src="<?php echo e($data['event_poster'] ? asset('assets/images/event-poster/' . $data['event_poster']) : ''); ?>"
														alt="Preview Poster"
														style="display: 'inline-block';">
													<div id="placeholderText"
														class="placeholder-text"
														style="display: <?php echo e(isset($data['event_poster']) ? 'none' : 'flex'); ?>;">
														Belum ada poster acara
													</div>
												</div>
											</div>
											<div class="col-lg-5">
												<div class="sc-text">
													<h4><?php echo e($data['event_name']); ?></h4>
													<ul>
														<li><i class="fa fa-user"></i>
															<?php echo e($data['speakers']); ?>

														</li>
													</ul>
												</div>
											</div>
											<div class="col-lg-4">
												<ul class="sc-widget">
													<li><i class="fa fa-hourglass"></i>
														<?php echo e($data['summary_type']); ?> <i class="fa fa-circle dot-separator"></i>
														<?php echo e($data['summary_schedule']); ?> sesi <i class="fa fa-circle dot-separator"></i>
														<?php echo e($data['summary_days']); ?> hari
													</li>
													<?php if($data['is_offline'] && !empty($data['address'])): ?>
													<li><i class="fa fa-map-marker"></i>
														<?php echo e($data['address']); ?>

													</li>
													<?php endif; ?>
												</ul>
											</div>
										</div>
									</div>
								</div>
							</a>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</div>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php echo $__env->make('partials.teams', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Trending Topics Section Begin -->
<section class="latest-blog spad" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2><?php echo e(__('main.Trending_Topics')); ?></h2>
					<p><?php echo e(__('main.Follow_Trending_Topics')); ?></p>
				</div>
			</div>
		</div>
		<div class="row">
			<?php $__currentLoopData = $trendingTopics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
			<?php if($index == 0): ?>
			<div class="col-lg-6">
				<div class="latest-item set-bg large-item"
					data-setbg="<?php echo e(asset('assets/images/blog/' . ($topic->img_path ?: 'default.jpg'))); ?>">
					<div class="li-tag"><?php echo e($topic->topic_name); ?></div>
					<div class="li-text">
						<h4><a href="<?php echo e(route('trending-topic', ['slug' => $topic->trending_slug])); ?>"><?php echo e($topic->trending_title); ?></a></h4>
						<span><i class="fa fa-clock-o"></i> <?php echo e(\Carbon\Carbon::parse($topic->created_at)->locale('id')->isoFormat('D MMMM YYYY')); ?></span>
					</div>
				</div>
			</div>
			<?php endif; ?>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

			<?php if($trendingTopics->count() > 1): ?>
			<div class="col-lg-6">
				<?php $__currentLoopData = $trendingTopics->skip(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<div class="latest-item set-bg"
					data-setbg="<?php echo e(asset('assets/images/blog/' . ($topic->img_path ?: 'default.jpg'))); ?>">
					<div class="li-tag"><?php echo e($topic->topic_name); ?></div>
					<div class="li-text">
						<h5><a href="<?php echo e(route('trending-topic', ['slug' => $topic->trending_slug])); ?>"><?php echo e($topic->trending_title); ?></a></h5>
						<span><i class="fa fa-clock-o"></i> <?php echo e(\Carbon\Carbon::parse($topic->created_at)->locale('id')->isoFormat('D MMMM YYYY')); ?></span>
					</div>
				</div>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</div>
			<?php endif; ?>
		</div>
	</div>
</section>
<!-- latest BLog Section End -->
<script>
	AOS.init({
		duration: 3000, // Duration of the animation in milliseconds
	});
</script>

<?php echo $__env->make('partials.contact', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Data/Kerja/IDSpeakerNew/idspeakers/Evenio/resources/views/Pages/home.blade.php ENDPATH**/ ?>