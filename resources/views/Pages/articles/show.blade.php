@extends('layouts.main')

@section('content')
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="breadcrumb-text">
					<h2>{{ Str::limit($article->title, 50) }}</h2>
					<div class="bt-option">
						<span>{{ __('main.Home') ?? 'Home' }} | </span>
						<a href="{{ route('articles.index') }}">{{ __('Articles') }}</a>
						<span> | {{ Str::limit($article->title, 30) }}</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Breadcrumb Section End -->

<!-- Article Detail Section Begin -->
<section class="about-section spad">
	<div class="container">
		<article class="article-single">
			@if($article->image)
			<div class="mb-4">
				<img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="img-fluid rounded w-100" style="max-height:400px;object-fit:cover" onerror="this.style.display='none'">
			</div>
			@endif
			<div class="section-title text-left">
				<small class="text-muted">{{ $article->published_at ? $article->published_at->format('d F Y') : '' }} @if($article->author) &middot; {{ $article->author->fullname ?? $article->author->user_name ?? '' }} @endif</small>
				<h2 class="mt-2">{{ $article->title }}</h2>
				@if($article->excerpt)
				<p class="lead">{{ $article->excerpt }}</p>
				@endif
			</div>
			<div class="article-body">
				{!! $article->body !!}
			</div>
			<div class="mt-4 pt-3 border-top">
				<a href="{{ route('articles.index') }}" class="btn btn-outline-primary">&larr; {{ __('Back to Articles') }}</a>
			</div>
		</article>
	</div>
</section>
<!-- Article Detail Section End -->
@endsection
