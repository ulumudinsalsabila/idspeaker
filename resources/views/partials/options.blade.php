<!-- Three CTA cards – professional event platform (editable via Dashboard > Options, supports en/id) -->
@php
	$optLocale = in_array(app()->getLocale(), ['en', 'id']) ? app()->getLocale() : 'en';
	$card1Title = option('HomeCard1Title_' . $optLocale) ?? option('HomeCard1Title_en') ?? __('main.Event_Planning');
	$card1Desc  = option('HomeCard1Desc_' . $optLocale) ?? option('HomeCard1Desc_en') ?? __('main.Event_Planning_desc');
	$card1Cta  = option('HomeCard1CTA_' . $optLocale) ?? option('HomeCard1CTA_en') ?? __('main.HomeCard1_CTA');
	$card1Img  = 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=600'; // Rencanakan Acara
	$card2Title = option('HomeCard2Title_' . $optLocale) ?? option('HomeCard2Title_en') ?? __('main.Find_Mentor');
	$card2Desc  = option('HomeCard2Desc_' . $optLocale) ?? option('HomeCard2Desc_en') ?? __('main.Find_Mentor_desc');
	$card2Cta  = option('HomeCard2CTA_' . $optLocale) ?? option('HomeCard2CTA_en') ?? __('main.HomeCard2_CTA');
	$card2Img  = 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=600'; // Cari Speaker
	$card3Title = option('HomeCard3Title_' . $optLocale) ?? option('HomeCard3Title_en') ?? __('main.Find_Program_Package');
	$card3Desc  = option('HomeCard3Desc_' . $optLocale) ?? option('HomeCard3Desc_en') ?? __('main.Find_Program_Package_desc');
	$card3Cta  = option('HomeCard3CTA_' . $optLocale) ?? option('HomeCard3CTA_en') ?? __('main.HomeCard3_CTA');
	$card3Img  = 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=600'; // Paket Program
@endphp
<section class="options-section set-bg spad aos-init aos-animate" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="options-section-header">
					<h2 class="options-section-headline">{{ __('main.OptionsSection_Title_Before') }}<span class="options-section-headline-accent">{{ __('main.OptionsSection_Title_Accent') }}</span>{{ __('main.OptionsSection_Title_After') }}</h2>
					<p class="options-section-subheadline">{{ __('main.OptionsSection_Description') }}</p>
				</div>
			</div>
		</div>
		<div class="row justify-content-center options-cards-row">
			<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
				<a href="{{ url('speakers') }}" class="options-card options-card-link">
					<div class="options-card-image-wrap">
						<img src="{{ str_starts_with($card1Img, 'http') ? $card1Img : asset($card1Img) }}" class="options-card-image" alt="{{ $card1Title }}" loading="lazy">
						<div class="options-card-overlay" aria-hidden="true"></div>
					</div>
					<div class="options-card-body">
						<h3 class="options-card-title">{{ $card1Title }}</h3>
						<p class="options-card-desc">{{ $card1Desc }}</p>
						<span class="options-card-cta">{{ $card1Cta }} <span class="arrow_right"></span></span>
					</div>
				</a>
			</div>
			<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
				<a href="{{ url('speakers') }}" class="options-card options-card-link">
					<div class="options-card-image-wrap">
						<img src="{{ str_starts_with($card2Img, 'http') ? $card2Img : asset($card2Img) }}" class="options-card-image" alt="{{ $card2Title }}" loading="lazy">
						<div class="options-card-overlay" aria-hidden="true"></div>
					</div>
					<div class="options-card-body">
						<h3 class="options-card-title">{{ $card2Title }}</h3>
						<p class="options-card-desc">{{ $card2Desc }}</p>
						<span class="options-card-cta">{{ $card2Cta }} <span class="arrow_right"></span></span>
					</div>
				</a>
			</div>
			<div class="col-lg-4 col-md-6">
				<a href="{{ url('package-program') }}" class="options-card options-card-link">
					<div class="options-card-image-wrap">
						<img src="{{ str_starts_with($card3Img, 'http') ? $card3Img : asset($card3Img) }}" class="options-card-image" alt="{{ $card3Title }}" loading="lazy">
						<div class="options-card-overlay" aria-hidden="true"></div>
					</div>
					<div class="options-card-body">
						<h3 class="options-card-title">{{ $card3Title }}</h3>
						<p class="options-card-desc">{{ $card3Desc }}</p>
						<span class="options-card-cta">{{ $card3Cta }} <span class="arrow_right"></span></span>
					</div>
				</a>
			</div>
		</div>
	</div>
</section>
