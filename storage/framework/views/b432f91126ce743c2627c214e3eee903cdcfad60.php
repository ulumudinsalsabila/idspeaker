<!-- Three CTA cards (editable via Dashboard > Options, supports en/id) -->
<?php
	$optLocale = in_array(app()->getLocale(), ['en', 'id']) ? app()->getLocale() : 'en';
	$card1Title = option('HomeCard1Title_' . $optLocale) ?? option('HomeCard1Title_en') ?? __('main.Event_Planning');
	$card1Desc  = option('HomeCard1Desc_' . $optLocale) ?? option('HomeCard1Desc_en') ?? __('main.Event_Planning_desc');
	$card1Img   = option('HomeCard1Image') ?: 'assets/images/speakers/speaker-2.jpg';
	$card2Title = option('HomeCard2Title_' . $optLocale) ?? option('HomeCard2Title_en') ?? __('main.Find_Mentor');
	$card2Desc  = option('HomeCard2Desc_' . $optLocale) ?? option('HomeCard2Desc_en') ?? __('main.Find_Mentor_desc');
	$card2Img   = option('HomeCard2Image') ?: 'assets/images/speakers/speaker-3.jpg';
	$card3Title = option('HomeCard3Title_' . $optLocale) ?? option('HomeCard3Title_en') ?? __('main.Find_Program_Package');
	$card3Desc  = option('HomeCard3Desc_' . $optLocale) ?? option('HomeCard3Desc_en') ?? __('main.Find_Program_Package_desc');
	$card3Img   = option('HomeCard3Image') ?: 'assets/images/speakers/speaker-4.jpg';
?>
<section class="options-section set-bg spad" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row justify-content-center desktop-margin">
			<div class="col-lg-4 col-md-8">
				<div class="price-item round-image">
					<div class="round-image">
						<img src="<?php echo e(asset($card1Img)); ?>" class="round-image" alt="<?php echo e($card1Title); ?>">
					</div>
					<div>
						<p class="price-desc"><?php echo e($card1Desc); ?></p>
					</div>
					<a href="<?php echo e(url('speakers')); ?>" class="price-btn"><?php echo e($card1Title); ?> <span class="arrow_right"></span></a>
				</div>
			</div>
			<div class="col-lg-4 col-md-8">
				<div class="price-item round-image">
					<div class="round-image">
						<img src="<?php echo e(asset($card2Img)); ?>" class="round-image" alt="<?php echo e($card2Title); ?>">
					</div>
					<div>
						<p class="price-desc"><?php echo e($card2Desc); ?></p>
					</div>
					<a href="<?php echo e(url('speakers')); ?>" class="price-btn"><?php echo e($card2Title); ?> <span class="arrow_right"></span></a>
				</div>
			</div>
			<div class="col-lg-4 col-md-8">
				<div class="price-item round-image">
					<div class="round-image">
						<img src="<?php echo e(asset($card3Img)); ?>" class="round-image" alt="<?php echo e($card3Title); ?>">
					</div>
					<div>
						<p class="price-desc"><?php echo e($card3Desc); ?></p>
					</div>
					<a href="<?php echo e(url('package-program')); ?>" class="price-btn"><?php echo e($card3Title); ?> <span class="arrow_right"></span></a>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Pricing Section End --><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/partials/options.blade.php ENDPATH**/ ?>