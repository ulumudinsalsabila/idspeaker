@extends('layouts.main')

@section('content')
<!-- ===================================== Content Start =========================================== -->
<span class="display-zero" hidden>{{ $Locale = LaravelLocalization::getCurrentLocale() }}</span>
<!-- ========================================= content ================================================= -->
<div class="uk-section uk-light uk-background-cover" style="background-image: url('{{ asset('assets/images/breadcrumbs-bg.jpg') }}')">
  <div class="uk-container uk-container-xlarge">
    <h2 class="uk-heading-small uk-heading-bullet">{{ $Event->{'Title_'.$Locale} }}</h2> 
    <ul class="uk-breadcrumb content-font-weight">
      <li class="uk-button uk-button-text"><a href="{{ url('') }}">{{ __('main.Home') }}</a></li>
      <li><span>{{ $Event->{'Title_'.$Locale} }}</span></li>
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
            <article class="uk-article">
              <ul uk-accordion>
                <li class="uk-open">
                  <a class="uk-accordion-title content-font-weight" href="#"><i class="far fa-image"></i>
                  {!! __('main.Event-image') !!}</a>
                    <div class="uk-accordion-content">
                        @if(isset($Event->ImageUpload->filename))
                        <img class="uk-border-rounded" data-src="{{ asset($Event->ImageUpload->filename) }}" width="1800" height="1200" 
                        alt="{{ $Event->meta_description }}" uk-img>
                        @else
                        @endif
                    </div>
                </li>
                <li>
                    <a class="uk-accordion-title content-font-weight" href="#"><i class="fas fa-video"></i> {!! __('main.Event-video') !!}</a>
                    <div class="uk-accordion-content">
                        <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" src="{!! $Event->video !!}" width="100%" height="400"></iframe>
                        </div>
                    </div>
                </li>
            </ul>
              <p class="uk-article-meta content-font-weight">
               <a> <i class="far fa-user"></i>
                @if(isset($Event->User->name))
                <a> {{ $Event->User->name }} </a>
                @else
                @endif
              </a>
              <span uk-icon="icon: calendar"></span> {{ date('M j, Y', strtotime($Event->created_at)) }}
            </p>
            {!! $Event->{'body_'.$Locale} !!}
            <div class="uk-grid-small uk-child-width-auto uk-margin-small-top" uk-grid>
              <div>
                <h3>{{ __('main.Share_Event')}}</h3>
              </div>
              <div>
                <a href="http://www.facebook.com/sharer.php?u={{ url('') }}" class="uk-icon-button" uk-icon="facebook" target="_blank"></a>
                <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{ url('') }}" class="uk-icon-button" uk-icon="linkedin"></a>
                <a href="http://reddit.com/submit?url={{ url('') }}&amp;title=Share" class="uk-icon-button" uk-icon="reddit" target="_blank"></a>
              </div>
            </div>
          </article>
        </div>
        <div class="uk-width-expand@m">
          <div class="uk-article">
            <hr>
            @if(isset($Event->Comments)) 
            <h3><span class="uk-margin-small-right" uk-icon="commenting"></span> {{ count($Event->Comments) }} {{ __('main.Comments')}}</h3>
            @else
            <h3><span class="uk-margin-small-right" uk-icon="commenting"></span> 0 {{ __('main.Comments')}}</h3>
            @endif
            <a class="uk-button uk-button-small uk-button-primary uk-margin-right content-font-weight" href="#modal-example" uk-toggle>{{ __('main.Reply')}}</a>
            <!--   ================  Messagge ================  -->
            @if(session('Messagge'))
            <div class="uk-alert-success" uk-alert>
              <a class="uk-alert-close" uk-close></a>
              <p>{{ __('main.Congratulations')}}</p>
            </div>
            @endif
            <!--   ================  Messagge ================  -->
            <!--   ================  Messagge ================  -->
            @if(session('Delete'))
            <div class="uk-alert-danger" uk-alert>
              <a class="uk-alert-close" uk-close></a>
              <p>{{ __('main.Comment_deleted')}}</p>
            </div>
            @endif
            <!--   ================  Messagge ================  -->
            @if ($errors->any())    
            <div class="pgn-wrapper top-inline" data-position="top">
              <div class="pgn push-on-sidebar-open pgn-bar">
                <div class="uk-alert-warning" uk-alert>
                  <a class="uk-alert-close" uk-close></a>
                  <p>@foreach ($errors->all() as $error) {{ $error }} @endforeach</p>
                </div>
              </div>
            </div>
            @endif
            <!--   ================  Messagge ================  -->
            <ul class="uk-comment-list">
             <!-- =============================== Comments Posts ======================================== -->
             @foreach($Comments as $comment) 
             <li>
              <article class="uk-comment uk-comment-primary uk-visible-toggle uk-border-rounded" tabindex="-1">
                <header class="uk-comment-header uk-position-relative">
                  <div class="uk-grid-medium uk-flex-middle" data-uk-grid>
                    <div class="uk-width-auto">
                      @if(isset($comment->User->ImageUpload->filename))
                  <img class="uk-comment-avatar uk-border-circle" src="{{ asset($comment->User->ImageUpload->filename) }}" 
                      width="50" height="50" alt="{{ $comment->User->name }}">
                      @else
                      @endif
                    </div>
                    <div class="uk-width-expand">
                      <h4 class="uk-comment-title uk-margin-remove">
                        @if(isset($comment->User->name))
                        <a class="uk-link-reset">{{ $comment->User->name }}</a>
                        @else
                        @endif
                      </h4>
                      <p class="uk-comment-meta uk-margin-remove-top content-font-weight"><a class="uk-link-reset">
                        <span class="uk-margin-small-right" uk-icon="calendar"></span>{{ date('M j, Y', strtotime($comment->created_at)) }}</a></p>
                      </div>
                    </div>
                    <div class="uk-position-top-right uk-position-small uk-hidden-hover">
                      <a class="uk-button uk-button-small uk-button-primary uk-margin-right content-font-weight" href="#modal-example" uk-toggle>{{ __('main.Reply')}}</a>
                      <form class="display-inline" action="{{ route('Comments.destroy',$comment->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <p class="uk-margin-remove"><button class="uk-button uk-button-small content-font-weight uk-button-danger" type="submit">{{ __('Delete')}}</button></p>
                      </form>
                    </div>
                  </header>
                  <div class="uk-comment-body">
                    <p>{!! $comment->Comment !!}</p>
                  </div>
                </article>
              </li>
              @endforeach
              <!-- =============================== Comments Posts ======================================== -->
            </ul>
            <!-- -------------------------- This is the modal --------------------------------- -->
            <div id="modal-example" uk-modal>
              <div class="uk-modal-dialog uk-modal-body">
                <h2 class="uk-modal-title">{{ __('main.Reply')}}</h2>
                <form  method="post" action="{{ route('Comments.store')}}">
                  {{ csrf_field() }}
                  <input type="text" name="Post_id" hidden="" value="{{ $Event->id }}">
                  <div class="uk-margin">
              <textarea  type="text" class="uk-textarea @error('Comment') is-invalid @enderror content-font-weight" name="Comment" rows="5" 
                          placeholder="{{ __('main.Write_Comment')}}"></textarea>
                    @error('Comment')
                    <div class="uk-alert-warning" uk-alert>
                      <a class="uk-alert-close" uk-close></a>
                      <p>{{ $message }}</p>
                    </div>
                    @enderror 
                  </div>
                  <p class="uk-text-right">
                    <button class="uk-button uk-button-default uk-modal-close content-font-weight" type="button">{{ __('main.Cancel')}}</button>
                    <button class="uk-button uk-button-primary content-font-weight" type="submit">{{ __('main.Reply')}}</button>
                  </p>
                </form>
              </div>
            </div>
            <!-- -------------------------- This is the modal --------------------------------- -->
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="uk-width-1-3@m">
<div class="uk-card uk-card-default uk-card-body uk-border-rounded">
  <div  uk-grid>
    <!-- ================================ Search form ================================ -->
    <script>
      function validateForm() {
        var x = document.forms["myForm"]["search"].value;
        if (x == null || x == "" || x.length > 30 ) {
         window.location.href = '{{ url('') }}';
         return false;
       }
     }
   </script>
   <!-- ================================ Search form ================================ -->
   <div class="uk-width-expand">
    <form class="uk-search uk-search-default uk-search-large" method="GET" action="{{ url('search') }}" role="search" name="myForm" onsubmit="return validateForm()">
      {{ csrf_field() }}
      <a uk-search-icon></a>
      <input class="uk-search-input uk-text-emphasis uk-border-pill content-font-weight" type="search" placeholder="{{ __('main.Event_Search')}}" name="search">
    </form>
  </div>
  </div> 
</div>
 <div class="uk-card uk-card-default uk-card-body uk-border-rounded uk-margin-top">
   <div  uk-grid>
     <div class="uk-width-1-1">
      <h1 class="uk-heading-xsmall uk-margin-remove-top uk-heading-bullet">{{ __('main.Event_Details')}}</h1>
    </div>
    <div class="uk-width-expand">
      <div class="uk-grid-medium uk-flex-middle" data-uk-grid>
        <div class="uk-width-auto">
          <span uk-icon="icon: history; ratio: 2"></span>
        </div>
        <div class="uk-width-expand">
          <h4 class="uk-comment-title uk-margin-remove"><a class="uk-link-reset">{{ __('main.Start_Date')}}</a></h4>
          <p class="uk-comment-meta uk-margin-remove-top"><a class="uk-button-text">{{ $Event->start }}</a></p>
        </div>
      </div>
      <div class="uk-grid-medium uk-flex-middle" data-uk-grid>
        <div class="uk-width-auto uk-card-i">
          <i class="fas fa-money-check-alt "></i>
        </div>
        <div class="uk-width-expand">
          <h4 class="uk-comment-title uk-margin-remove"><a class="uk-link-reset">{{ __('main.price')}}</a></h4>
          <p class="uk-comment-meta uk-margin-remove-top"><a class="uk-button-text">{!! $Event->price !!}</a></p>
        </div>
      </div>
       <div class="uk-grid-medium uk-flex-middle" data-uk-grid>
        <div class="uk-width-auto uk-card-i">
          <i class="far fa-map"></i>
        </div>
        <div class="uk-width-expand">
          <h4 class="uk-comment-title uk-margin-remove"><a class="uk-link-reset">{{ __('main.adress')}}</a></h4>
          <p class="uk-comment-meta uk-margin-remove-top"><a class="uk-button-text">{!! $Event->adress !!}</a></p>
        </div>
      </div>
      <div class="uk-grid-medium uk-flex-middle" data-uk-grid>
        <div class="uk-width-auto uk-card-i">
          <i class="fas fa-phone-square-alt"></i>
        </div>
        <div class="uk-width-expand">
          <h4 class="uk-comment-title uk-margin-remove"><a class="uk-link-reset">{{ __('main.phone')}}</a></h4>
          <p class="uk-comment-meta uk-margin-remove-top"><a class="uk-button-text">{!! $Event->phone !!}</a></p>
        </div>
      </div>
      <div class="uk-grid-medium uk-flex-middle" data-uk-grid>
        <div class="uk-width-auto uk-card-i">
          <i class="fas fa-barcode"></i>
        </div>
        <div class="uk-width-expand">
          <h4 class="uk-comment-title uk-margin-remove"><a class="uk-link-reset">{{ __('main.qr')}}</a></h4>
          <p class="uk-comment-meta uk-margin-remove-top"><a class="uk-button-text">{!! $Event->qr !!}</a></p>
        </div>
      </div>
      <div class="uk-grid-medium uk-flex-middle" data-uk-grid>
        <div class="uk-width-auto">
          <span uk-icon="icon: future; ratio: 2"></span>
        </div>
        <div class="uk-width-expand">
          <h4 class="uk-comment-title uk-margin-remove"><a class="uk-link-reset">{{ __('main.End_Date')}}</a></h4>
          <p class="uk-comment-meta uk-margin-remove-top"><a class="uk-color-list uk-button-text">{{ $Event->end }}</a></p>
        </div>
      </div>
      <div class="uk-grid-medium uk-flex-middle" data-uk-grid>
        <div class="uk-width-auto">
          <span uk-icon="icon: check; ratio: 2"></span>
        </div>
        <div class="uk-width-expand">
          <h4 class="uk-comment-title uk-margin-remove"><a class="uk-link-reset">{{ __('main.Status')}}</a></h4>
          <p class="uk-comment-meta uk-margin-remove-top">
            @if($Event->featured != null)
             <a class="uk-color-list uk-button-text">{{ __('main.Showing')}}</a>
            @else
             <a class="uk-color-list uk-button-text">{{ __('main.no_Showing')}}</a>
            @endif
          </p>
        </div>
      </div>
      <div class="uk-grid-medium uk-flex-middle" data-uk-grid>
        <div class="uk-width-auto">
          <span uk-icon="icon: location; ratio: 2"></span>
        </div>
        <div class="uk-width-expand">
          <h4 class="uk-comment-title uk-margin-remove"><a class="uk-link-reset">{{ __('main.Location')}}</a></h4>
          @if(isset($Event->Instagram->{'Title_'.$Locale}))
            <p class="uk-comment-meta uk-margin-remove-top"><a class="uk-button-text uk-color-list">{{ $Event->Instagram->{'Title_'.$Locale} }}</a></p>
          @else
          @endif
        </div>
      </div>
      <div class="uk-grid-medium uk-flex-middle" data-uk-grid>
        <div class="uk-width-auto">
          <span uk-icon="icon: user; ratio: 2"></span>
        </div>
        <div class="uk-width-expand">
          <h4 class="uk-comment-title uk-margin-remove"><a class="uk-link-reset">{{ __('main.Organizer')}}</a></h4>
          @if(isset($Event->User->name))
           <p class="uk-comment-meta uk-margin-remove-top"><a class="uk-button-text uk-color-list">{{ $Event->User->name }}</a></p>
          @else
          @endif
        </div>
      </div>
      <div class="uk-grid-medium uk-flex-middle" data-uk-grid>
        <div class="uk-width-auto">
          <span uk-icon="icon: folder; ratio: 2"></span>
        </div>
        <div class="uk-width-expand">
          <h4 class="uk-comment-title uk-margin-remove"><a class="uk-link-reset">{{ __('main.Category')}}</a></h4>
          @if(isset($Event->Category->{'Title_'.$Locale}))
           <p class="uk-comment-meta uk-margin-remove-top"><a class="uk-button-text uk-color-list">{{ $Event->Category->{'Title_'.$Locale} }}</a></p>
          @else
          @endif
        </div>
      </div>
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
<div class="uk-card uk-card-default uk-card-body uk-border-10 uk-margin">
        <div  uk-grid>
          <div class="uk-width-1-1">
           <div class="uk-card uk-card-default-dark uk-card-body uk-border-rounded uk-margin-top">
            <div class="uk-padding-left uk-dark">
              <h1 class="uk-heading-small uk-margin-remove-top uk-animation-slide-left-small">
                <i class="fab fa-cc-paypal"></i> 
              <span class="uk-Montserrat ">{!! __('main.payment-title') !!}</span> </h1>
              <p class="uk-margin-medium-top"><span class="uk-Montserrat content-font-weight"> {!! __('main.payment') !!}</span></p>
              <form  method="GET" id="payment-form" action="{!! URL::to('paypal') !!}">
                {{ csrf_field() }}
                <input type="hidden" name="_token" value="ug6eemUCaFgFpEhMsNXGItcSnp67y91yci5xvp3J">
                <div>
                  <div class="uk-inline"> 
                    <input id="amount" type="text" name="amount" placeholder="{!! __('main.pay_number') !!}" class="uk-border-rounded uk-input content-font-weight">
                  </div>
                </div>
                <button type="submit" class="uk-button content-font-weight uk-button-secondary uk-border-rounded uk-animation-slide-left-small uk-margin-top">{!! __('main.payment-title') !!}
                 <span uk-icon="icon: triangle-right"></span>
               </button>
             </form>
           </div>
         </div>
          </div>
        </div>
      </div>
</div>
</div>
<!-- ========================== Content ================================================= -->
@endsection