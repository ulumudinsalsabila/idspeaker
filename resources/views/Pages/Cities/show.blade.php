@extends('layouts.main')

@section('content')
<!-- ============================================================= Content Start ============================================================= -->
<span class="display-zero" hidden>{{ $Locale = LaravelLocalization::getCurrentLocale() }}</span>
<!-- ===========================================  content =================================== -->
<div class="uk-section uk-light uk-background-cover" style="background-image: url('{{ asset('assets/images/breadcrumbs-bg.jpg') }}')">
    <div class="uk-container uk-container-xlarge">
      <h2 class="uk-heading-small uk-heading-bullet">{!! $City->{'Title_'.$Locale} !!}</h2> 
      <ul class="uk-breadcrumb">
        <li class="uk-button uk-button-text content-font-weight"><a href="{{ url('') }}">{{ __('main.Home')}}</a></li>
        <li class="content-font-weight"><span>{!! $City->{'Title_'.$Locale} !!}</span></li>
      </ul>          
    </div> 
</div>
<!-- ===========================================  content =================================== -->
<div class="uk-section uk-section-muted">
<div class="uk-container uk-container-xlarge">
  @if(COUNT($Events) == NULL)
<div>
<div class="uk-alert-primary" uk-alert>
    <a class="uk-alert-close" uk-close></a>
    <p class="content-font-weight">{{ __('main.No_Events')}}</p>
</div>
</div>
@else
@endif
<div class="uk-child-width-1-4@m" uk-grid>
 @foreach($Events as $Event)
 <div>
  <div class="uk-card uk-card-default uk-border-10 toggle">
    <div class="uk-card-media-top">
      <a href="{{ url('Events') }}/{{$Event->slug}}">
      <img src="{{ asset($Event->ImageUpload->filename) }}" alt="{{ $Event->meta_description }}" class="uk-card-border">
      </a>
    </div>
  <div class="uk-card-body content-font-weight">
    @if(isset($Event->Category->{'Title_'.$Locale}))
     <div class="uk-card-badge uk-label uk-label-success">{{ $Event->Category->{'Title_'.$Locale} }}</div>
    @else
    @endif
  <h3 class="uk-card-title uk-card-title-city">
    <a href="{{ url('Events') }}/{{$Event->slug}}" class="uk-link-heading">{{ $Event->{'Title_'.$Locale} }}</a>
  </h3>
  {!! substr($Event->{'body_'.$Locale}, 0, 90) !!}
  </div>
  </div>
</div>
@endforeach
</div>
</div>
</div>
<div class="uk-section uk-section-muted uk-padding-remove-top">
<div class="uk-container uk-container-xlarge">
<div  uk-grid> 
  <div class="uk-width-1-1">
    <h1 class="uk-heading-xsmall uk-margin-remove-top uk-heading-bullet">{{ __('main.Categories')}}</h1>
    @foreach($Categories as $Category)
  <a class="btn btn-outline-primary rounded iq-col-masonry-block uk-margin-top" href="{{ url('Cat') }}/{{ $Category->slug }}"> {{ $Category->{'Title_'.$Locale} }}
  </a>
    @endforeach
  </div>
</div>
</div>
</div>
<!-- ======================================== Content end   ========================================= -->
@endsection