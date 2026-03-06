@extends('layouts.main')

@section('content')
<!-- Hero Section (original) -->
<section class="hero-section set-bg hero-home" data-setbg="{{ option('HeroImage', 'https://html.themegenix.com/evente/assets/img/hero/hero-3/slider-2.jpg') }}">
	<div class="container header-trigger">
		<div class="row align-items-center">
			<div class="col-10">
				<div class="hero-text" data-aos="fade-up" data-aos-delay="400" data-aos-duration="2000">
					<h2 class="hero-title">{{ __('main.Website_Caption') }}</h2>
					<p class="hero-subtitle">{{ __('main.Lifeguru_Welcome') }}</p>
					<a href="{{ option('WhatsApp', 'https://wa.me/62895411149046') }}" class="primary-btn hero-cta" target="_blank" rel="noopener">{{ __('main.Contact_WA') }}</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Search Section (current) -->
<section class="home-hero-search">
	<div class="home-hero-search-bg"></div>
	<div class="container home-hero-search-container">
		<div class="home-hero-search-grid">
			<div class="home-hero-search-content">
				<h1 class="home-hero-headline" data-aos="fade-up" data-aos-duration="700" data-aos-easing="ease-out" data-aos-offset="80">{{ __('main.Hero_Headline_Before') }}<span class="home-hero-headline-accent">{{ __('main.Hero_Headline_Accent') }}</span>{{ __('main.Hero_Headline_After') }}</h1>
				<p class="home-hero-subheadline" data-aos="fade-up" data-aos-duration="700" data-aos-easing="ease-out" data-aos-delay="100" data-aos-offset="80">{{ __('main.Hero_Subheadline') }}</p>
				<div class="home-search-card" data-aos="fade-up" data-aos-duration="700" data-aos-easing="ease-out" data-aos-delay="200" data-aos-offset="80">
					<form action="{{ route('speakers') }}" method="GET" id="home-search-form" class="home-search-form">
						<div class="home-search-row">
							<div class="home-search-input-wrap">
								<span class="home-search-icon" aria-hidden="true"><i class="fa fa-search"></i></span>
								<input type="text" id="keyword" name="keyword" value="{{ request('keyword') }}" class="home-search-input" placeholder="{{ __('main.Search_Placeholder_Home') }}" autocomplete="off">
							</div>
							<div class="home-search-filter-wrap">
								<label for="home-category" class="home-search-label"><i class="fa fa-folder-open-o" aria-hidden="true"></i> {{ __('main.Filter_Category') }}</label>
								<select name="category" id="home-category" class="home-search-filter">
									<option value="all">{{ __('main.Filter_All_Categories') }}</option>
									@isset($categories)
										@foreach($categories as $cat)
											<option value="{{ $cat->category_name }}" {{ request('category') == $cat->category_name ? 'selected' : '' }}>{{ $cat->category_name }}</option>
										@endforeach
									@endisset
								</select>
							</div>
						</div>
						<button type="submit" class="home-search-btn">
							<i class="fa fa-search"></i>
							<span>{{ __('main.CTA_Search_Button') }}</span>
						</button>
						<p class="home-search-cta-micro">{{ __('main.CTA_Micro_Copy') }}</p>
						<div class="home-search-trending">
							<span class="home-search-trending-label"><i class="fa fa-fire"></i> {{ __('main.Trending_Section_Title') }}</span>
							<div class="home-search-trending-tags">
								@php
									$searchTrendingTags = isset($popularTopics) ? $popularTopics->pluck('topic_name')->take(5)->toArray() : [];
									if (empty($searchTrendingTags)) {
										$searchTrendingTags = ['AI & Technology', 'Leadership', 'Digital Marketing', 'Startup'];
									}
								@endphp
								@foreach($searchTrendingTags as $tag)
									<button type="button" class="home-search-trending-tag" data-keyword="{{ $tag }}">{{ $tag }}</button>
								@endforeach
							</div>
						</div>
					</form>
				</div>
			</div>
			<div class="home-hero-search-visual">
				<div class="home-hero-visual-frame" data-aos="fade-left" data-aos-duration="700" data-aos-easing="ease-out" data-aos-delay="250" data-aos-offset="80">
					@if(!empty($speakers) && count($speakers) >= 2)
						<div class="home-hero-speaker-collage">
							@foreach(array_slice($speakers, 0, 4) as $s)
								<a href="{{ route('speakers.show', ['slug' => $s['slug']]) }}" class="home-hero-collage-item" aria-label="{{ $s['name'] }}">
									<img src="{{ asset($s['image']) }}" alt="{{ $s['name'] }}" loading="lazy">
								</a>
							@endforeach
						</div>
					@else
						<div class="home-hero-visual-placeholder"></div>
					@endif
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Trust signals -->
<section class="home-trust-signals">
	<div class="container">
		<div class="home-trust-grid">
			<div class="home-trust-item" data-aos="fade-up" data-aos-duration="600" data-aos-easing="ease-out" data-aos-delay="0" data-aos-offset="60">
				<span class="home-trust-icon"><i class="fa fa-users"></i></span>
				<span class="home-trust-text"><span class="home-trust-number">{{ __('main.Trust_500_Number') }}</span> <span class="home-trust-label">{{ __('main.Trust_500_Label') }}</span></span>
			</div>
			<div class="home-trust-item" data-aos="fade-up" data-aos-duration="600" data-aos-easing="ease-out" data-aos-delay="100" data-aos-offset="60">
				<span class="home-trust-icon"><i class="fa fa-calendar"></i></span>
				<span class="home-trust-text"><span class="home-trust-number">{{ __('main.Trust_300_Number') }}</span> <span class="home-trust-label">{{ __('main.Trust_300_Label') }}</span></span>
			</div>
			<div class="home-trust-item" data-aos="fade-up" data-aos-duration="600" data-aos-easing="ease-out" data-aos-delay="200" data-aos-offset="60">
				<span class="home-trust-icon"><i class="fa fa-building"></i></span>
				<span class="home-trust-text"><span class="home-trust-label">{{ __('main.Trust_Corporate') }}</span></span>
			</div>
		</div>
	</div>
</section>

@include('partials.options')

<!-- Home About Section Begin (Tentang IDSpeaker - editable via Dashboard > Options) -->
@php
	$aboutLocale = in_array(app()->getLocale(), ['en', 'id']) ? app()->getLocale() : 'en';
	$aboutTitle = option('AboutTitle_' . $aboutLocale) ?? option('AboutTitle_en') ?? __('main.About_Lifeguru');
	$aboutDesc  = option('AboutDescription_' . $aboutLocale) ?? option('AboutDescription_en') ?? __('main.Description_About');
@endphp
<section class="spad home-about-section" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row">
			<div class="col-lg-6">
				<div class="ha-pic">
					<img src="{{ asset(option('AboutImage', 'assets/images/h-about.jpg')) }}" alt="{{ $aboutTitle }}">
				</div>
			</div>
			<div class="col-lg-6">
				<div class="ha-text">
					<span class="section-eyebrow section-eyebrow--about">{{ __('main.Section_Label_About') }}</span>
					<h2>{{ $aboutTitle }}</h2>
					<p class="about-desc">{{ $aboutDesc }}</p>					
					<!--<ul>-->
					<!--	<li><span class="icon_check"></span> {{ __('main.Seminar_Workshop') }}</li>-->
					<!--	<li><span class="icon_check"></span> {{ __('main.Training_Workshop') }}</li>-->
					<!--	<li><span class="icon_check"></span> {{ __('main.Webinar_Online') }}</li>-->
					<!--	<li><span class="icon_check"></span> {{ __('main.Talkshow_Discussion') }}</li>-->
					<!--	<li><span class="icon_check"></span> {{ __('main.Motivational_Speaking') }}</li>-->
					<!--	<li><span class="icon_check"></span> {{ __('main.Skill_Development') }}</li>-->
					<!--	<li><span class="icon_check"></span> {{ __('main.Consult_Mentoring') }}</li>-->
					<!--</ul>-->
					<a href="#" class="btn primary-btn search-font">{{ __('main.Find_Now') }}</a>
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
				<div class="section-title schedule-section-title">
					<span class="section-eyebrow section-eyebrow--schedule">{{ __('main.Section_Label_Schedule') }}</span>
					<h2>{{ __('main.Popular_Program_Before') }}<span class="schedule-section-title-accent">{{ __('main.Popular_Program_Accent') }}</span>{{ __('main.Popular_Program_After') }}</h2>
					<p>{{ __('main.Popular_Program_Description')}}</p>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12">
				<div class="schedule-tab">
					<div class="schedule-tab__toggle-wrap">
						<ul class="nav nav-tabs" role="tablist">
							<li class="nav-item">
								<a class="nav-link" data-toggle="tab"
									href="#tabs-terbaru" role="tab">
									<h5>{{ __('main.Latest') }}</h5>
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link active" data-toggle="tab"
									href="#tabs-terpopuler" role="tab">
									<h5>{{ __('main.Most_Popular') }}</h5>
								</a>
							</li>
						</ul>
					</div>
					<div class="tab-content">
						@foreach ($events as $event)
						<div class="tab-pane @if($event['category'] == 'terpopuler') active @endif"
							id="tabs-{{ $event['category'] }}"
							role="tabpanel">
							<div class="schedule-program-grid">
								@foreach ($event['data'] as $data)
								<a href="{{ route('package-program', ['slug' => $data['event_name']]) }}" class="schedule-program-card schedule-program-card--link">
									<div class="schedule-program-card__thumb">
										@if($data['event_poster'])
										<img src="{{ str_starts_with($data['event_poster'], 'storage/') ? asset($data['event_poster']) : asset('assets/images/event-poster/' . $data['event_poster']) }}" alt="{{ $data['event_name'] }}" loading="lazy">
										@else
										<div class="schedule-program-card__thumb-placeholder">
											<i class="fa fa-image" aria-hidden="true"></i>
											<span>{{ __('main.No_Event_Poster') }}</span>
										</div>
										@endif
										<span class="schedule-program-card__badge schedule-program-card__badge--{{ $event['category'] }}">
											{{ $event['category'] === 'terpopuler' ? __('main.Badge_Bestseller') : __('main.Latest') }}
										</span>
									</div>
									<div class="schedule-program-card__body">
										<h3 class="schedule-program-card__title">{{ $data['event_name'] }}</h3>
										<p class="schedule-program-card__instructor">
											<i class="fa fa-user" aria-hidden="true"></i>
											<span>{{ $data['speakers'] }}</span>
										</p>
										<div class="schedule-program-card__meta">
											<span class="schedule-program-card__meta-item" title="{{ __('main.Duration') }}">
												<i class="fa fa-clock-o" aria-hidden="true"></i>
												{{ $data['summary_schedule'] }} {{ __('main.Session_Count') }} · {{ $data['summary_days'] }} {{ __('main.Days_Count') }}
											</span>
											@if(!empty($data['address']))
											<span class="schedule-program-card__meta-item" title="{{ __('main.Location') }}">
												<i class="fa fa-map-marker" aria-hidden="true"></i>
												{{ Str::limit($data['address'], 30) }}
											</span>
											@endif
											<span class="schedule-program-card__mode schedule-program-card__mode--{{ $data['is_offline'] ? 'offline' : 'online' }}">
												{{ $data['is_offline'] ? __('main.Mode_Offline') : __('main.Mode_Online') }}
											</span>
										</div>
										<span class="schedule-program-card__cta btn primary-btn">
											{{ __('main.View_Detail') }}
											<i class="fa fa-arrow-right" aria-hidden="true"></i>
										</span>
									</div>
								</a>
								@endforeach
							</div>
						</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

@include('partials.teams')

<!-- Topik Populer Section Begin -->
<section class="spad home-popular-topics" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2>Topik Populer</h2>
					<p>Ikuti terus topik terpopuler mengenai acara kami</p>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12">
				<div class="home-popular-topics-tags">
					@php
						$topicsForHome = isset($popularTopics) ? $popularTopics : collect();
					@endphp
					@forelse($topicsForHome as $topic)
						<a class="home-search-trending-tag" href="{{ route('speakers', array_filter(['keyword' => $topic->topic_name])) }}">
							{{ $topic->topic_name }}
						</a>
					@empty
						<span class="home-popular-topics-empty">Topik akan segera tersedia.</span>
					@endforelse
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Topik Populer Section End -->

<!-- Trending Topics Section Begin -->
<section class="latest-blog spad" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2>{{ __('main.Trending_Title_Before') }}<span class="section-title-accent">{{ __('main.Trending_Title_Accent') }}</span>{{ __('main.Trending_Title_After') }}</h2>
					<p>{{ __('main.Follow_Trending_Topics') }}</p>
				</div>
			</div>
		</div>
		<div class="row">
			@foreach($trendingTopics as $index => $topic)
			@if($index == 0)
			<div class="col-lg-6">
				<div class="latest-item set-bg large-item"
					data-setbg="{{ asset('assets/images/blog/' . ($topic->img_path ?: 'default.jpg')) }}">
					<div class="li-tag">{{ $topic->topic_name }}</div>
					<div class="li-text">
						<h4><a href="{{ route('trending-topic', ['slug' => $topic->trending_slug]) }}">{{ $topic->trending_title }}</a></h4>
						<span><i class="fa fa-clock-o"></i> {{ \Carbon\Carbon::parse($topic->created_at)->locale('id')->isoFormat('D MMMM YYYY') }}</span>
					</div>
				</div>
			</div>
			@endif
			@endforeach

			@if($trendingTopics->count() > 1)
			<div class="col-lg-6">
				@foreach($trendingTopics->skip(1) as $topic)
				<div class="latest-item set-bg"
					data-setbg="{{ asset('assets/images/blog/' . ($topic->img_path ?: 'default.jpg')) }}">
					<div class="li-tag">{{ $topic->topic_name }}</div>
					<div class="li-text">
						<h5><a href="{{ route('trending-topic', ['slug' => $topic->trending_slug]) }}">{{ $topic->trending_title }}</a></h5>
						<span><i class="fa fa-clock-o"></i> {{ \Carbon\Carbon::parse($topic->created_at)->locale('id')->isoFormat('D MMMM YYYY') }}</span>
					</div>
				</div>
				@endforeach
			</div>
			@endif
		</div>
	</div>
</section>
<!-- latest BLog Section End -->

@include('partials.contact')

@endsection

@section('scripts')
<script src="{{ asset('assets/js/home.js') }}"></script>
@endsection