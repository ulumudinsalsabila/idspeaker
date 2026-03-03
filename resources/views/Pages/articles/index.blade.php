@extends('layouts.main')

@section('content')
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="breadcrumb-text">
					<h2>{{ __('Articles') }}</h2>
					<div class="bt-option">
						<span>{{ __('main.Home') ?? 'Home' }} | </span>
						<span>{{ __('Articles') }}</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Breadcrumb Section End -->

<!-- Articles List Section Begin -->
<section class="about-section spad">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2>{{ __('Articles & News') }}</h2>
					<p>{{ __('Latest articles and updates.') }}</p>
				</div>
			</div>
		</div>
		<div class="row">
			@forelse($articles as $article)
			<div class="col-lg-4 col-md-6 mb-4">
				<div class="blog-item card h-100 border-0 shadow-sm">
					@if($article->image)
					<a href="{{ route('articles.show', $article->slug) }}">
						<img src="{{ asset($article->image) }}" class="card-img-top" alt="{{ $article->title }}" style="height:200px;object-fit:cover" onerror="this.style.display='none'">
					</a>
					@endif
					<div class="card-body">
						<small class="text-muted">{{ $article->published_at ? $article->published_at->format('d M Y') : '' }}</small>
						<h5 class="card-title mt-1"><a href="{{ route('articles.show', $article->slug) }}" class="text-dark">{{ $article->title }}</a></h5>
						<p class="card-text">{{ Str::limit($article->excerpt ?? strip_tags($article->body), 120) }}</p>
						<a href="{{ route('articles.show', $article->slug) }}" class="btn btn-primary btn-sm">{{ __('Read more') }}</a>
					</div>
				</div>
			</div>
			@empty
			<div class="col-12">
				<p class="text-muted text-center py-5">{{ __('No articles yet.') }}</p>
			</div>
			@endforelse
		</div>
		@if($articles->hasPages())
		<div class="row">
			<div class="col-12 d-flex justify-content-center">
				{{ $articles->links() }}
			</div>
		</div>
		@endif
	</div>
</section>
<!-- Articles List Section End -->
@endsection
