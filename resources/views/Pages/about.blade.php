@extends('layouts.main')

@section('content')
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="breadcrumb-text">
					<h2>{{ $main->breadcrumb_title ?? __('main.About_Us') }}</h2>
					<div class="bt-option">
					    <span>{{ __('main.Home') }} | </span>
						<span>{{ $main->breadcrumb_title ?? __('main.About_Us') }}</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Breadcrumb Section End -->

<!-- About Section Begin -->
<section class="about-section spad">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2>{{ $main->section_title ?? 'Semuanya Tentang Kami' }}</h2>
					@if(!empty($main->section_content))
						@foreach(explode("\n\n", $main->section_content) as $para)
						<p class="{{ $loop->first ? 'f-para' : '' }}">{!! nl2br(e(trim($para))) !!}</p>
						@endforeach
					@else
					<p class="f-para">{{ __('main.Description_About') }}</p>
					@endif
				</div>
			</div>
		</div>
	</div>
</section>
<!-- About Section End -->

<!-- Story Section Begin -->
@if(isset($stories) && $stories->isNotEmpty())
<section class="story-section ">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2>{{ $main->story_title ?? 'Tentang Kami' }}</h2>
					@if(!empty($main->story_subtitle))
					<p>{!! nl2br(e($main->story_subtitle)) !!}</p>
					@endif
				</div>
			</div>
		</div>
		<div class="row">
			@php $half = (int) ceil($stories->count() / 2); $left = $stories->take($half); $right = $stories->skip($half); @endphp
			<div class="col-lg-6">
				<div class="story-left">
					@foreach($left as $s)
					<div class="story-item">
						<h2>{{ $s->year }}</h2>
						<div class="si-text">
							<h4>{{ $s->title }}</h4>
							<p>{!! nl2br(e($s->description)) !!}</p>
						</div>
					</div>
					@endforeach
				</div>
			</div>
			<div class="col-lg-6">
				<div class="story-right">
					@foreach($right as $s)
					<div class="story-item">
						<h2>{{ $s->year }}</h2>
						<div class="si-text">
							<h4>{{ $s->title }}</h4>
							<p>{!! nl2br(e($s->description)) !!}</p>
						</div>
					</div>
					@endforeach
				</div>
			</div>
		</div>
	</div>
</section>
@endif
<!-- Story Section End -->


<!-- Testimonial Section Begin -->
@if(isset($testimonials) && $testimonials->isNotEmpty())
<section class="testimonial-section spad">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2>{{ $main->testimonial_title ?? 'Testimoni' }}</h2>
					@if(!empty($main->testimonial_subtitle))
					<p>{!! nl2br(e($main->testimonial_subtitle)) !!}</p>
					@endif
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12">
				<div class="row">
					<div class="testimonial-slider owl-carousel">
						@foreach($testimonials as $t)
						<div class="col-lg-6">
							<div class="testimonial-item">
								<div class="ti-author">
									<div class="quote-pic">
										<img src="{{ asset('assets/images/quote.png') }}" alt="Quote Icon">
									</div>
									<div class="ta-pic">
										<img src="{{ $t->image ? asset($t->image) : asset('assets/images/default-avatar.png') }}" alt="{{ $t->name }}">
									</div>
									<div class="ta-text">
										<h5>{{ $t->name }}</h5>
										<span>{{ $t->role }}</span>
									</div>
								</div>
								<p>"{!! nl2br(e($t->quote)) !!}"</p>
							</div>
						</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endif
<!-- Testimonial Section End -->

@include('partials.contact')

<!-- Contact Form Section Begin -->
<section class="contact-from-section spad">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2>Contact Us By Email!</h2>
					<p>Fill out the form below to recieve a free and confidential intial consultation.</p>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12">
				<form action="#" class="comment-form contact-form">
					<div class="row">
						<div class="col-lg-4">
							<input type="text" placeholder="Name">
						</div>
						<div class="col-lg-4">
							<input type="text" placeholder="Email">
						</div>
						<div class="col-lg-4">
							<input type="text" placeholder="Phone">
						</div>
						<div class="col-lg-12 text-center">
							<textarea placeholder="Messages"></textarea>
							<button type="submit" class="site-btn">Send Message</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>

@endsection
