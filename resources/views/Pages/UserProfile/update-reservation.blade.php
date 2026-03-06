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

<!-- Modal Konfirmasi (sama seperti event-planner index) -->
<div class="modal fade" id="epConfirmModal" tabindex="-1" aria-labelledby="epConfirmModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title" id="epConfirmModalLabel">{{ __('main.EP_Confirm_Title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <p class="ep-confirm-message mb-0"></p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-line ep-confirm-cancel" data-bs-dismiss="modal">{{ __('main.EP_Cancel') }}</button>
                <button type="button" class="btn btn-solid ep-confirm-ok">{{ __('main.EP_Confirm') }}</button>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    var storageKey = '-' + {{ $events['event_id'] }};
    var stgEventKey = 'event' + storageKey;
    var stgReservationsKey = 'reservations' + storageKey;

    window.__eventPlannerLang = {
        confirmSaveChanges: @json(__('main.EP_Confirm_Save_Changes')),
        confirmRemoveSchedule: @json(__('main.EP_Confirm_Remove_Schedule')),
        confirmClearSpeaker: @json(__('main.EP_Confirm_Clear_Speaker')),
        confirmAddSchedule: @json(__('main.EP_Confirm_Add_Schedule')),
        draftSaving: @json(__('main.EP_Draft_Saving')),
        draftSaved: @json(__('main.EP_Draft_Saved')),
        leavePageUnsaved: @json(__('main.EP_Leave_Page_Unsaved')),
        speakerRemoved: @json(__('main.EP_Speaker_Removed')),
        searchSpeaker: @json(__('main.EP_Search_Speaker')),
        changeSpeaker: @json(__('main.EP_Change_Speaker')),
        clear: @json(__('main.EP_Clear')),
        timeEndError: @json(__('main.EP_Time_End_Error')),
        sessionOf: @json(__('main.EP_Session_Of')),
    };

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
