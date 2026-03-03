@extends('layouts.main')

@section('content')
<!-- Hero Section Begin -->
<section class="hero-section set-bg hero-home"
	data-setbg="{{ option('HeroImage', 'https://html.themegenix.com/evente/assets/img/hero/hero-3/slider-2.jpg') }}">
	<div class="container header-trigger">
		<div class="row align-items-center">
			<div class="col-10">
				<div class="hero-text" data-aos="fade-up" data-aos-delay="400" data-aos-duration="2000">
					<h2 class="hero-title">{{ __('main.Website_Caption')}}</h2>
					<p class="hero-subtitle">{{ __('main.Lifeguru_Welcome') }}</p>
					<a href="{{ option('WhatsApp', 'https://wa.me/62895411149046') }}" class="primary-btn hero-cta" target="_blank">{{ __('main.Contact_WA') }}</a>
				</div>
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
						<h3 class="text-center">{{ __('main.Home_Quote') }}</h3>
					</div>
				</div>

				<div class="col-sm-8">
					<form action="{{ route('speakers.search') }}" method="POST" class="margin-8px">
						@csrf
						<div class="form-group row search-box">
							<div class="col-sm-12 col-md-9">
								<input class="home-search home-search-input" type="text" id="keyword" name="keyword" placeholder="{{ __('main.Start_Search') }}">
							</div>
							<div class="col-sm-2 col-md-2 container-btn-search" >
								<button type="submit" class="primary-btn search-font primary-btn-new" >{{ __('main.Search') }}</button>
							</div>
						</div>
					</form>
				</div>

			</div>
		</div>
	</div>
</section>
<!-- Search Section End -->

@include('partials.options')

<!-- Home About Section Begin -->
<section class="spad" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row">
			<div class="col-lg-6">
				<div class="ha-pic">
					<img src="{{ asset(option('AboutImage', 'assets/images/h-about.jpg')) }}" alt>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="ha-text">
					<h2>{{ __('main.About_Lifeguru') }}</h2>
					<p class="about-desc">{{ __('main.Description_About') }}</p>					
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
				<div class="section-title">
					<h2>{{ __('main.Popular_Program')}}</h2>
					<p>{{ __('main.Popular_Program_Description')}}</p>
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
								<h5>{{ __('main.Latest')}}</h5>
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" data-toggle="tab"
								href="#tabs-terpopuler" role="tab">
								<h5>{{ __('main.Most_Popular')}}</h5>
							</a>
						</li>
					</ul><!-- Tab panes -->
					<div class="tab-content">
						@foreach ($events as $event)
						<div class="tab-pane @if($event['category'] == 'terpopuler') active @else @endif"
							id="tabs-{{ $event['category'] }}"
							role="tabpanel">
							@foreach ($event['data'] as $data)
							<a href="{{ route('package-program', ['slug' => $data['event_name']]) }}" class="st-content-link">
								<div class="st-content">
									<div class="container">
										<div class="row">
											<div class="col-lg-3">
												<div class="sc-pic">
													<img
														src="{{ $data['event_poster'] ? asset('assets/images/event-poster/' . $data['event_poster']) : '' }}"
														alt="Preview Poster">
													<div class="placeholder-text {{ $data['event_poster'] ? 'has-poster' : '' }}">
														{{ __('main.No_Event_Poster') }}
													</div>
												</div>
											</div>
											<div class="col-lg-5">
												<div class="sc-text">
													<h4>{{ $data['event_name'] }}</h4>
													<ul>
														<li><i class="fa fa-user"></i>
															{{ $data['speakers'] }}
														</li>
													</ul>
												</div>
											</div>
											<div class="col-lg-4">
												<ul class="sc-widget">
													<li><i class="fa fa-hourglass"></i>
														{{ $data['summary_type'] }} <i class="fa fa-circle dot-separator"></i>
														{{ $data['summary_schedule'] }} sesi <i class="fa fa-circle dot-separator"></i>
														{{ $data['summary_days'] }} hari
													</li>
													@if($data['is_offline'] && !empty($data['address']))
													<li><i class="fa fa-map-marker"></i>
														{{ $data['address'] }}
													</li>
													@endif
												</ul>
											</div>
										</div>
									</div>
								</div>
							</a>
							@endforeach
						</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

@include('partials.teams')

<!-- Trending Topics Section Begin -->
<section class="latest-blog spad" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2>{{ __('main.Trending_Topics') }}</h2>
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