<?php $__env->startSection('content'); ?>
<!-- Hero Section Begin -->
<section class="hero-section set-bg hero-home"
	data-setbg="<?php echo e(option('HeroImage', 'https://html.themegenix.com/evente/assets/img/hero/hero-3/slider-2.jpg')); ?>">
	<div class="container header-trigger">
		<div class="row align-items-center">
			<div class="col-10">
				<div class="hero-text" data-aos="fade-up" data-aos-delay="400" data-aos-duration="2000">
					<h2 class="hero-title"><?php echo e(__('main.Website_Caption')); ?></h2>
					<p class="hero-subtitle"><?php echo e(__('main.Lifeguru_Welcome')); ?></p>
					<a href="<?php echo e(option('WhatsApp', 'https://wa.me/62895411149046')); ?>" class="primary-btn hero-cta" target="_blank"><?php echo e(__('main.Contact_WA')); ?></a>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Hero Section End -->

<!-- Search Section -->
<section class="search-section">
	<div class="container-fluid px-3 px-md-4">
		<div class="row">
			<div class="col-12">
				<h2 class="home-search-section-title"><?php echo e(__('main.Search_Section_Title')); ?></h2>
				<p class="home-search-section-subtitle"><?php echo e(__('main.Search_Section_Subtitle')); ?></p>
				<div class="home-search-box">
					<form action="<?php echo e(route('speakers.search')); ?>" method="POST" id="home-search-form">
						<?php echo csrf_field(); ?>
						<div class="home-search-input-wrap">
							<span class="home-search-icon" aria-hidden="true"><i class="fa fa-search"></i></span>
							<input type="text" id="keyword" name="keyword" class="home-search-input" placeholder="<?php echo e(__('main.Search_Placeholder_Home')); ?>" autocomplete="off">
						</div>
						<button type="submit" class="home-search-btn">
							<i class="fa fa-search"></i>
							<span><?php echo e(__('main.Find_Speakers_Now')); ?></span>
						</button>
						<div class="home-search-trending">
							<span class="home-search-trending-label"><i class="fa fa-fire"></i> <?php echo e(__('main.Trending_Label')); ?></span>
							<div class="home-search-trending-tags">
								<?php
									$searchTrendingTags = $trendingTopics->pluck('topic_name')->take(5)->toArray();
									if (empty($searchTrendingTags)) {
										$searchTrendingTags = ['AI & Technology', 'Leadership', 'Digital Marketing', 'Startup'];
									}
								?>
								<?php $__currentLoopData = $searchTrendingTags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<button type="button" class="home-search-trending-tag" data-keyword="<?php echo e($tag); ?>"><?php echo e($tag); ?></button>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

<!-- Home About Section Begin (Tentang IDSpeaker - editable via Dashboard > Options) -->
<?php
	$aboutLocale = in_array(app()->getLocale(), ['en', 'id']) ? app()->getLocale() : 'en';
	$aboutTitle = option('AboutTitle_' . $aboutLocale) ?? option('AboutTitle_en') ?? __('main.About_Lifeguru');
	$aboutDesc  = option('AboutDescription_' . $aboutLocale) ?? option('AboutDescription_en') ?? __('main.Description_About');
?>
<section class="spad" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row">
			<div class="col-lg-6">
				<div class="ha-pic">
					<img src="<?php echo e(asset(option('AboutImage', 'assets/images/h-about.jpg'))); ?>" alt="<?php echo e($aboutTitle); ?>">
				</div>
			</div>
			<div class="col-lg-6">
				<div class="ha-text">
					<h2><?php echo e($aboutTitle); ?></h2>
					<p class="about-desc"><?php echo e($aboutDesc); ?></p>					
					<!--<ul>-->
					<!--	<li><span class="icon_check"></span> <?php echo e(__('main.Seminar_Workshop')); ?></li>-->
					<!--	<li><span class="icon_check"></span> <?php echo e(__('main.Training_Workshop')); ?></li>-->
					<!--	<li><span class="icon_check"></span> <?php echo e(__('main.Webinar_Online')); ?></li>-->
					<!--	<li><span class="icon_check"></span> <?php echo e(__('main.Talkshow_Discussion')); ?></li>-->
					<!--	<li><span class="icon_check"></span> <?php echo e(__('main.Motivational_Speaking')); ?></li>-->
					<!--	<li><span class="icon_check"></span> <?php echo e(__('main.Skill_Development')); ?></li>-->
					<!--	<li><span class="icon_check"></span> <?php echo e(__('main.Consult_Mentoring')); ?></li>-->
					<!--</ul>-->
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
							<a href="<?php echo e(route('package-program', ['slug' => $data['event_name']])); ?>" class="st-content-link">
								<div class="st-content">
									<div class="container">
										<div class="row">
											<div class="col-lg-3">
												<div class="sc-pic">
													<img
														src="<?php echo e($data['event_poster'] ? asset('assets/images/event-poster/' . $data['event_poster']) : ''); ?>"
														alt="Preview Poster">
													<div class="placeholder-text <?php echo e($data['event_poster'] ? 'has-poster' : ''); ?>">
														<?php echo e(__('main.No_Event_Poster')); ?>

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

<?php echo $__env->make('partials.contact', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('assets/js/home.js')); ?>"></script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Pages/home.blade.php ENDPATH**/ ?>