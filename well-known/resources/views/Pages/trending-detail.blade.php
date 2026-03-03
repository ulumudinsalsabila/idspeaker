@extends('layouts.main')

@section('content')
<section class="trending-title">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="trending-title-text">
					<h2>{{ $detail->trending_title }}</h2>
                    <div class="bt-option">
                        <i class="fa fa-clock-o"></i> <span>
                            {{ \Carbon\Carbon::parse($detail->created_at)->locale('id')->isoFormat('D MMMM YYYY') }} | 
                            {{ $detail->topic_name }}
                        </span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="trending-detail-section spad">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title trending-description">
                <img src="{{ asset('assets/images/blog/' . ($detail->img_path ?: 'default.jpg')) }}">
					<p>{!! nl2br(e($detail->description)) !!}</p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="trending-detail-section spad mb-3">
	<div class="container">
		<div class="row">
            <div class="col-md-12">
                <h5 class="title-related-speaker">Pembicara Terkait</h5>
                <div class="related-speaker">
                    @foreach($relatedSpeakers as $speaker)
                        <a href="{{ route('speakers.show', ['slug' => $speaker->slug]) }}">
                            <div class="related-card">
                                <img src="{{ $speaker->img_speaker ? asset($speaker->img_speaker) : asset('images/6207bf1db095b5ed03009757b35.jpg') }}" alt="" class="profile-img">
                                <h2>{!! $speaker->speaker_name !!}</h2>
                                <p>{{ $speaker->profession }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
		</div>
	</div>
</section>

@endsection