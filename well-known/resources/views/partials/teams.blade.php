<!-- Team Member Section Begin -->
<section class="team-member-section spad" data-aos="fade-up" data-aos-delay="200" data-aos-duration="2000">
	<div class="container">
		<div class="row" style="margin-left:5px;margin-right:2%">
			<div class="col-lg-12">
				<div class="section-title">
					<h2>{{ __('main.Explore_Inspiration_Expert') }}</h2>
					<p>{{ __('main.Explore_Inspiration_Desc') }}</p>
				</div>
			</div>
		</div>
	</div>
	<div class="container">
		<div class="row" style="margin-left:5px;margin-right:2%">
			@foreach($speakers as $speaker)
			<div class="member-item set-bg"
				data-setbg="{{ asset('assets/images/'. $speaker['image'] .'') }}">
				<div class="mi-social">
					<div class="mi-social-inner bg-gradient">
						<a href="{{ $speaker['facebook'] }}"><i class="fa fa-facebook"></i></a>
						<a href="{{ $speaker['instagram'] }}"><i class="fa fa-instagram"></i></a>
						<a href="{{ $speaker['twitter'] }}"><i class="fa fa-twitter"></i></a>
						<a href="{{ $speaker['linkedin'] }}"><i class="fa fa-linkedin"></i></a>
					</div>
				</div>
				<div class="mi-text">
					<h5>{{ $speaker['name'] }}</h5>
					<span>{{ $speaker['role'] }}</span>
				</div>
			</div>
			@endforeach
		</div>
	</div>
	<div class="row mt-4">
		<div class="col text-center">
			<a href="/speakers" class="btn primary-btn">
				{{ __('main.Find_All') }}
			</a>
		</div>
	</div>

</section>
<!-- Team Member Section End -->