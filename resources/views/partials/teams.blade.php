<!-- Team Member Section Begin -->
<section class="team-member-section spad" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row section-title-row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2>{{ __('main.Explore_Inspiration_Expert') }}</h2>
					<p>{{ __('main.Explore_Inspiration_Desc') }}</p>
				</div>
			</div>
		</div>
	</div>
	<div class="container">
		<div class="row member-row">
			@forelse($speakers as $speaker)
			<div class="member-item set-bg"
				data-setbg="{{ asset($speaker['image']) }}">
				<div class="mi-social">
					<div class="mi-social-inner bg-gradient">
						<a href="{{ $speaker['facebook'] ?? '#' }}" target="_blank" rel="noopener"><i class="fa fa-facebook"></i></a>
						<a href="{{ $speaker['instagram'] ?? '#' }}" target="_blank" rel="noopener"><i class="fa fa-instagram"></i></a>
						<a href="{{ $speaker['twitter'] ?? '#' }}" target="_blank" rel="noopener"><i class="fa fa-twitter"></i></a>
						<a href="{{ $speaker['linkedin'] ?? '#' }}" target="_blank" rel="noopener"><i class="fa fa-linkedin"></i></a>
					</div>
				</div>
				<div class="mi-text">
					@if(!empty($speaker['slug']))
						<h5><a href="{{ route('speakers.show', $speaker['slug']) }}" class="text-white">{{ $speaker['name'] }}</a></h5>
					@else
						<h5>{{ $speaker['name'] }}</h5>
					@endif
					<span>{{ $speaker['role'] ?? 'Speaker' }}</span>
				</div>
			</div>
			@empty
			<div class="col-12 text-center py-4 text-muted">{{ __('main.No_Speakers_Yet') ?? 'No speakers yet. Add speakers in Dashboard.' }}</div>
			@endforelse
		</div>
	</div>
	<div class="row mt-4">
		<div class="col text-center">
			<a href="/speakers" class="btn primary-btn">
				{{ __('main.Discover_All') }}
			</a>
		</div>
	</div>

</section>
<!-- Team Member Section End -->