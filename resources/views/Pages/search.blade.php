@extends('layouts.main')

@section('content')
<!-- ========================= Content Start ============================================================= -->
<span class="display-zero" hidden>{{ $Locale = LaravelLocalization::getCurrentLocale() }}</span>
<!-- ===========================  content =================================== -->
<div class="uk-section uk-light uk-background-cover" style="background-image: url('{{ asset('assets/images/breadcrumbs-bg.jpg') }}')">
  <div class="uk-container uk-container-xlarge">
    <h2 class="uk-heading-small uk-heading-bullet">{{ __('main.Search')}}</h2> 
    <ul class="uk-breadcrumb">
      <li class="uk-button uk-button-text"><a href="{{ url('') }}">{{ __('main.Home')}}</a></li>
      <li><span>{{ __('main.Search')}}</span></li>
    </ul>          
  </div> 
</div>
<div class="uk-section uk-section-muted">
  <div class="uk-container uk-container-xlarge">
    <div data-uk-grid>
     <div class="uk-width-expand">
      <div class="uk-card uk-card-default uk-card-body uk-border-rounded">
        <div  uk-grid>
          <div class="uk-width-1-1">
            @if(COUNT($FreshEvents) == NULL)
            <h1 class="uk-heading-xsmall uk-margin-remove-top uk-heading-bullet">{{ __('main.No_Events')}}</h1>
            @else
            <h1 class="uk-heading-xsmall uk-margin-remove-top uk-heading-bullet">{{ __('main.Search_library')}} {{ COUNT($FreshEvents) }}</h1>
            @endif
            <!-- ================================ Search form ================================================== -->
            <script>
              function validateForm() {
                var x = document.forms["myForm"]["search"].value;
                if (x == null || x == "" || x.length > 30 ) {
                 window.location.href = '{{ url('') }}';
                 return false;
               }
             }
           </script>
           <!-- ================================ Search form ===================================================== -->
           <form class="uk-search uk-search-default uk-search-large uk-margin-top-10 uk-width" method="GET" action="{{ url('search') }}" role="search" 
           name="myForm" onsubmit="return validateForm()">
           {{ csrf_field() }}
           <a uk-search-icon></a>
           <input class="uk-search-input uk-text-emphasis uk-border-pill" type="search" placeholder="{{ __('main.More_Search')}}" name="search">
         </form>
         <!-- ================================ Search form ===================================================== -->
       </div>
     </div>
     <div class="uk-child-width-1-4@m" uk-grid>
      @foreach($FreshEvents as $FreshEvent)  
      <div>
        <div class="uk-card uk-card-default uk-border-10 toggle">
          <div class="uk-card-media-top">
            <a href="{{ url('Events') }}/{{$FreshEvent->slug}}">
              <img src="{{ asset($FreshEvent->ImageUpload->filename) }}" alt="{{ $FreshEvent->meta_description }}" class="uk-card-border">
            </a>
          </div>
          <div class="uk-card-body">
            @if(isset($FreshEvent->Category->{'Title_'.$Locale}))
            <div class="uk-card-badge uk-label uk-label-success">{{ $FreshEvent->Category->{'Title_'.$Locale} }}</div>
            @else
            @endif
            <h3 class="uk-card-title">
             <a href="{{ url('Events') }}/{{$FreshEvent->slug}}" class="uk-link-heading">{{ $FreshEvent->{'Title_'.$Locale} }}</a>
           </h3>
           <p>{!! substr($FreshEvent->{'body_'.$Locale}, 0, 90) !!}</p>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
</div>
</div>
</div>
</div>
<!-- ===================================== Content end   ============================================================ -->
@endsection
