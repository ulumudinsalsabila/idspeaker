@php
    use Carbon\Carbon;
    Carbon::setLocale('id');
@endphp

@extends('layouts.main')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/user-profile.css') }}" type="text/css">
@endsection

@section('content')
<!-- ========================= Content Start ================================================ -->
<span class="display-zero" hidden>{{ $Locale = LaravelLocalization::getCurrentLocale() }}</span>
<!-- ===========================================  content =================================== -->

<section class="update-reservation-section">
    <div class="container">
        <div class="c-2panel">
            <div class="menu">
                <ul>
                    <li><a href="{{ route('user.profile') }}">Profil</a></li>
                    <li class="active"><a href="{{ route('user.reservation') }}">Reservasi Saya</a></li>
                    <li><a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a></li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="display-zero">
                        @csrf
                    </form>
                </ul>
            </div>
            <div class="my-reservation-content">
                <div class="back-link">
                    <a onclick="window.history.back();">
                        <i class="fa fa-chevron-left"></i>&nbsp; Kembali
                    </a>
                </div>
                <div class="update-form">
                    @include('Pages.EventPlanner.forms', ['eventId' => $events['event_id'], 'uploadedFileUrl' => $events['event_poster']])
                </div>
            </div>
        </div>
    </div>
</section>

<div id="overlay">
    <div class="cv-spinner">
        <span class="spinner"></span>
        <p>Mohon tunggu</p>
    </div>
</div>

@section('scripts')
<script>
    var storageKey = '-' + {{ $events['event_id'] }};
    var stgEventKey = 'event' + storageKey;
    var stgReservationsKey = 'reservations' + storageKey;
    
    localStorage.setItem(stgEventKey, JSON.stringify(@json($events)));    
    localStorage.setItem(stgReservationsKey, JSON.stringify(@json($speakersEvent)));

    var priceFormula = @json(config('system.status.price_formula'));
    var priceVariables = {
        'ppn': @json(config('system.status.ppn') / 100 ?? 0),
        'margin': @json(config('system.status.margin') / 100 ?? 0),
        'additional_cost': @json(config('system.status.additional_cost') ?? 0),
        'discount': @json(config('system.status.discount') / 100 ?? 0),
    };
</script>
<script src="{{ asset('assets/js/event-planner.js') }}"></script>
@endsection

@endsection
