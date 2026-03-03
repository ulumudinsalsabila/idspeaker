@extends('layouts.main')

@section('content')
<!-- ============================================================= Content Start ============================================================= -->
<span class="display-zero" hidden>{{ $Locale = LaravelLocalization::getCurrentLocale() }}</span>
<!-- ===========================================  content =================================== -->
  <div class="uk-section uk-light uk-background-cover" style="background-image: url('{{ asset('assets/images/breadcrumbs-bg.jpg') }}')">
    <div class="uk-container uk-container-xlarge">
      <h2 class="uk-heading-small uk-heading-bullet">{!! $Category->{'Title_'.$Locale} !!}</h2> 
      <ul class="uk-breadcrumb">
        <li class="uk-button uk-button-text"><a href="{{ url('') }}">{{ __('main.Home')}}</a></li>
        <li><span>{!! $Category->{'Title_'.$Locale} !!}</span></li>
      </ul>          
    </div>
  </div> 
  <div class="uk-section uk-section-muted">
    <div class="uk-container uk-container-xlarge">
      <div data-uk-grid>
       <div class="uk-width-expand">
        <div class="uk-card uk-card-default uk-card-body uk-border-rounded">
          <div  uk-grid>
            <div class="uk-width-1-2">
              <h1 class="uk-heading-xsmall uk-margin-remove-top uk-heading-bullet">{!! $Category->{'Title_'.$Locale} !!} {{ __('main.Events')}}</h1>
            </div>
          </div>
          <div class="uk-child-width-1-2@m" uk-grid>
           @foreach($Freshevents as $FreshEvent)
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
              {!! substr($FreshEvent->{'body_'.$Locale}, 0, 90) !!}
              <ul class="uk-comment-meta uk-subnav uk-subnav-divider uk-margin-remove-top">
        <li><a href="{{ url('Events') }}/{{$FreshEvent->slug}}"><i class="fas fa-calendar-check uk-color"></i> {!! date('M j, Y', strtotime($FreshEvent->created_at)) !!}</a></li>
        <li><a href="{{ url('Events') }}/{{$FreshEvent->slug}}"><i class="far fa-money-bill-alt uk-color"></i> {!! $FreshEvent->price !!}</a></li>
        <li><a href="{{ url('Events') }}/{{$FreshEvent->slug}}"><i class="fas fa-ticket-alt uk-color"></i> {!! __('main.Ticket') !!}</a></li>
            </ul> 
              </div>
              </div>
            </div>
            @endforeach
          </div>
          <div class="uk-margin-top uk-text-small">
            <ul class="uk-pagination uk-flex-center uk-text-500 uk-margin-remove" data-uk-margin>
              {{ $Freshevents->links() }}
            </ul>
          </div>
        </div>
      </div>
      <div class="uk-width-1-3@m">
       <div class="uk-card uk-card-default uk-card-body uk-border-rounded">
        <div  uk-grid>
          <div class="uk-width-expand">
          <!-- ================================ Search form ================================================== -->
            <script>
              function searchForm() {
                var x = document.forms["myForm"]["search"].value;
                if (x == null || x == "" || x.length > 30 ) {
                 window.location.href = '{{ url('') }}';
                 return false;
               }
             }
           </script>
           <!-- ================================ Search form ================================================ -->
           <form class="uk-search uk-search-default uk-search-large" method="GET" action="{{ url('search') }}" role="search" 
                 name="myForm" onsubmit="return searchForm()">
                 {{ csrf_field() }}
             <a uk-search-icon></a>
             <input class="uk-search-input uk-text-emphasis uk-border-pill" type="search" placeholder="{{ __('main.Event_Search')}}" name="search">
           </form>
           <!-- ================================ Search form ================================================ -->
         </div>
      </div>
    </div>
    <div class="uk-card uk-card-default uk-card-body uk-border-rounded uk-margin-top">
     <div  uk-grid>
       <div class="uk-width-1-1">
        <h1 class="uk-heading-xsmall uk-margin-remove-top uk-heading-bullet">{{ __('main.Sponsors')}}</h1>
      </div>
      <div class="uk-width-expand">
        <ul class="uk-thumbnav">
          @foreach($Clients as $Client)
          <li>
            <a class="Sponsors uk-border-rounded">
              <img src="{{ asset($Client->ImageUpload->filename) }}" width="165" alt="{{ $Client->{'Title_'.$Locale} }}">
            </a>
          </li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</div>
</div>
<div class="uk-card uk-card-default uk-card-body uk-border-rounded uk-margin-top">
 <div class="uk-child-width-1-4@s" uk-grid>
  <div>
    <div class="uk-light uk-background-secondary uk-padding uk-card-i">
      <i class="fas fa-camera-retro"></i>
      <h3 class="uk-heading-small">{!! __('main.Photo_Booth') !!}</h3>
      <p>{!! __('main.Quisque_event') !!}</p>
      <a class="uk-button uk-button-secondary uk-button-small uk-margin-top content-font-weight" 
      href="{{ url('Contact_us') }}"> {{ __('main.Exclusive')}} 
    </a>
  </div>
</div>
<div>
  <div class="uk-light uk-background-secondary uk-padding uk-card-i">
    <i class="fas fa-gifts"></i>
    <h3 class="uk-heading-small">{!! __('main.After_Party') !!}</h3>
    <p>{!! __('main.Quisque_event') !!}</p>
    <a class="uk-button uk-button-secondary uk-button-small uk-margin-top content-font-weight" 
    href="{{ url('Contact_us') }}"> {{ __('main.Exclusive')}} 
  </a>
</div>
</div>
<div>
  <div class="uk-light uk-background-secondary uk-padding uk-card-i">
    <i class="fas fa-microphone"></i>
    <h3 class="uk-heading-small">{!! __('main.Speakers') !!}</h3>
    <p>{!! __('main.Quisque_event') !!}</p>
    <a class="uk-button uk-button-secondary uk-button-small uk-margin-top content-font-weight" 
    href="{{ url('Contact_us') }}"> {{ __('main.Exclusive')}} 
  </a>
</div>
</div>
<div>
  <div class="uk-light uk-background-secondary uk-padding uk-card-i">
    <i class="fas fa-ice-cream"></i>
    <h3 class="uk-heading-small">{!! __('main.Vouchers') !!}</h3>
    <p>{!! __('main.Quisque_event') !!}</p>
    <a class="uk-button uk-button-secondary uk-button-small uk-margin-top content-font-weight" 
    href="{{ url('Contact_us') }}"> {{ __('main.Exclusive')}} 
  </a>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- ============================================== Content end   ============================================================= -->
@endsection