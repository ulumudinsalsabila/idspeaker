<!-- Team Member Section: card style sama seperti halaman Speakers -->
<section class="team-member-section spad home-experts-section" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row section-title-row">
			<div class="col-12">
				<div class="section-title text-center">
					<!-- <span class="section-eyebrow section-eyebrow--experts">{{ __('main.Section_Label_Experts') }}</span> -->
					<h2>{{ __('main.Explore_Title_Before') }}<span class="section-title-accent">{{ __('main.Explore_Title_Accent') }}</span>{{ __('main.Explore_Title_After') }}</h2>
					<p>{{ __('main.Explore_Inspiration_Desc') }}</p>
				</div>
			</div>
		</div>
		<div class="row home-speakers-grid">
			@forelse($speakers as $speaker)
			<div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-4">
				<article class="home-speaker-card">
					<a href="{{ !empty($speaker['slug']) ? route('speakers.show', $speaker['slug']) : url('/speakers') }}" class="home-speaker-card__photo">
						<img src="{{ asset($speaker['image'] ?? 'assets/images/placeholder-speaker.jpg') }}" alt="{{ $speaker['name'] ?? 'Speaker' }}" loading="lazy">
						<!-- <span class="home-speaker-card__badge"><i class="fa fa-certificate" aria-hidden="true"></i> Expert</span> -->
					</a>
					<div class="home-speaker-card__body">
						<h3 class="home-speaker-card__name">
							@if(!empty($speaker['slug']))
								<a href="{{ route('speakers.show', $speaker['slug']) }}">{{ $speaker['name'] ?? 'Speaker' }}</a>
							@else
								{{ $speaker['name'] ?? 'Speaker' }}
							@endif
						</h3>
						<p class="home-speaker-card__role">{{ $speaker['role'] ?? 'Speaker' }}</p>
						<a href="{{ !empty($speaker['slug']) ? route('speakers.show', $speaker['slug']) : url('/speakers') }}" class="home-speaker-card__link">
								{{ __('main.View_Detail') }}
							 <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
					</div>
				</article>
			</div>
			@empty
			<div class="col-12 text-center py-5 text-muted">{{ __('main.No_Speakers_Yet') ?? 'No speakers yet. Add speakers in Dashboard.' }}</div>
			@endforelse
		</div>
		<div class="row mt-4">
			<div class="col-12 text-center">
				<a href="{{ url('/speakers') }}" class="btn primary-btn">{{ __('main.Discover_All') }}</a>
			</div>
		</div>
	</div>
</section>
