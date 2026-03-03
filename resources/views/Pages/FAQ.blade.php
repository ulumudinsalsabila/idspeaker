@extends('layouts.main')

@section('content')
<!--********************* SITE CONTENT *********************-->
<!--********************************************************-->
<span class="display-zero" hidden>{{ $Locale = LaravelLocalization::getCurrentLocale() }}</span>
<!-- ===========================================  content =================================== -->
  <div class="uk-section uk-light uk-background-cover" style="background-image: url('{{ asset('assets/images/breadcrumbs-bg.jpg') }}')">
    <div class="uk-container uk-container-xlarge content-font-weight">
      <h2 class="uk-heading-small uk-heading-bullet">{{ __('main.FAQ')}}</h2> 
      <ul class="uk-breadcrumb">
        <li class="uk-button uk-button-text"><a href="{{ url('') }}">{{ __('main.Home')}}</a></li>
        <li><span>{{ __('main.FAQ')}}</span></li>
      </ul>          
    </div>
  </div>
  <div class="uk-section uk-section-muted">
    <div class="uk-container uk-container-xlarge">
      <div class="uk-child-width-expand" uk-grid>
        <div class="uk-width-1-1">
          <div class="uk-child-width-1-1@s" uk-grid>
          <div>
              <div uk-grid>
                  <div class="uk-width-auto@m">
                      <ul class="uk-tab-left content-font-weight" uk-tab="connect: #component-tab-left; animation: uk-animation-fade">
                          <li><a href="#">{{ __('main.How_organizer')}}</a></li>
                          <li><a href="#">{{ __('main.How_editor')}}</a></li>
                      </ul>
                  </div>
                  <div class="uk-width-expand@m">
                      <ul id="component-tab-left" class="uk-switcher content-font-weight">
                          <li>
                           <p class="uk-text-lead">{{ __('main.info_Contact')}}</p>
                           <p>{{ __('main.Get_started')}}</p>
                           <hr class="uk-divider-icon">
                          </li>
                          <li>
                           <p class="uk-text-lead">{{ __('main.info_Contact')}}</p>
                           <p>{{ __('main.Get_started')}}</p>
                           <hr class="uk-divider-icon">
                          </li>
                      </ul>
                   </div>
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
<!-- ===========================================  Content =================================== -->
@endsection
