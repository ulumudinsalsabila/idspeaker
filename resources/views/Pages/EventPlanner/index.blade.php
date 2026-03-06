@extends('layouts.main')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/event-planner.css') }}" type="text/css">
@endsection

@section('content')
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section event-planner-breadcrumb">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="breadcrumb-text">
					<h2>{{ __('main.Event_Planner') }}</h2>
					<div class="bt-option">
						<a href="{{ url('/') }}">{{ __('main.Homepage') }}</a>
						<span> | </span>
						<span>{{ __('main.Event_Planner') }}</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Breadcrumb Section End -->

<section class="book-section">
    <div class="container event-planner-container">
        <div class="ep-stepper" role="navigation" aria-label="Langkah reservasi">
            <div class="ep-stepper__item ep-stepper__item--active" aria-current="step">
                <span class="ep-stepper__num">1</span>
                <span class="ep-stepper__label">{{ __('main.EP_Step1_Label') }}</span>
            </div>
            <div class="ep-stepper__line ep-stepper__line--inactive" aria-hidden="true"></div>
            <div class="ep-stepper__item ep-stepper__item--disabled" aria-disabled="true">
                <span class="ep-stepper__num">2</span>
                <span class="ep-stepper__label">{{ __('main.EP_Step2_Label') }}</span>
            </div>
            <div class="ep-stepper__line ep-stepper__line--inactive" aria-hidden="true"></div>
            <div class="ep-stepper__item ep-stepper__item--disabled" aria-disabled="true">
                <span class="ep-stepper__num">3</span>
                <span class="ep-stepper__label">{{ __('main.EP_Step3_Label') }}</span>
            </div>
        </div>
        <div class="event-planner-form-wrap">
            @include('Pages.EventPlanner.forms', ['eventId' => null, 'uploadedFileUrl' => null])
        </div>
    </div>
</section>

<div class="info-saving-draft">
    <span id="text-draft"></span>
</div>

<div id="overlay">
    <div class="cv-spinner">
        <span class="spinner"></span>
        <p>{{ __('main.EP_Please_Wait') }}</p>
    </div>
</div>

<!-- Modal Konfirmasi (ganti alert/confirm) -->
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

<!-- Modal Reservation Form -->
<div class="modal fade" id="guestFormModal" tabindex="-1" aria-labelledby="guestFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="guestFormModalLabel">{{ __('main.EP_Complete_Your_Data') }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa fa-times" style="font-size: 13pt;"></i></button>
        </div>
        <div class="modal-body">
            <p>
                {{ __('main.EP_To_continue_reservation') }} <a href="{{ route('login') }}">{{ __('main.EP_Login_here') }}</a>.
            </p>
            <form id="guestForm" data-url="{{ route('event-planner.store') }}">
                @csrf
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label required-symbol" for="fullname">{{ __('main.EP_Full_Name') }}</label>
                    <div class="col-sm-9">
                        <input type="text" id="fullname" name="fullname" style="width: 100%;">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label required-symbol" for="email">{{ __('main.EP_Email') }}</label>
                    <div class="col-sm-9">
                        <input type="text" id="email" name="email" style="width: 100%;">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label required-symbol" for="phone_number">{{ __('main.EP_Phone') }}</label>
                    <div class="col-sm-9">
                        <input type="text" id="phone_number" name="phone_number" style="width: 100%;">
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" id="submit-reservation" class="btn btn-solid btn-submit">{{ __('main.EP_Modal_Submit_Button') }}</button>
        </div>
        </div>
    </div>
</div>

<!-- Modal Reservation Success -->
<div class="modal fade" id="reservationSuccessModal" tabindex="-1" aria-labelledby="reservationSuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reservationSuccessModalLabel">{{ __('main.EP_Reservation_Success') }}</h5>
                <button type="button" class="btn-close" id="close-confirm" data-bs-dismiss="modal" data-target="{{ url('/') }}" aria-label="Close"><i class="fa fa-times" style="font-size: 13pt;"></i></button>
            </div>
            <div class="modal-body">
                <p>{{ __('main.EP_Reservation_Success_Message') }}</p>
            </div>
            <div class="modal-footer">
                @if(auth()->check())
                <a href="{{ route('user.reservation') }}" class="btn btn-solid">{{ __('main.EP_View_My_Reservations') }}</a>
                @else
                <a href="{{ url('/') }}" class="btn btn-line">{{ __('main.EP_Back_To_Home') }}</a>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    var stgEventKey = 'event';
    var stgReservationsKey = 'reservations';
    var userLogin = @json(auth()->user());

    var priceFormula = @json(config('system.status.price_formula'));
    var priceVariables = {
        'ppn': @json(config('system.status.ppn') / 100 ?? 0),
        'margin': @json(config('system.status.margin') / 100 ?? 0),
        'additional_cost': @json(config('system.status.additional_cost') ?? 0),
        'discount': @json(config('system.status.discount') / 100 ?? 0),
    };

    window.__eventPlannerLang = {
        confirmReservation: @json(__('main.EP_Confirm_Reservation')),
        confirmSaveChanges: @json(__('main.EP_Confirm_Save_Changes')),
        confirmAddSchedule: @json(__('main.EP_Confirm_Add_Schedule')),
        confirmRemoveSchedule: @json(__('main.EP_Confirm_Remove_Schedule')),
        confirmClearSpeaker: @json(__('main.EP_Confirm_Clear_Speaker')),
        draftSaving: @json(__('main.EP_Draft_Saving')),
        draftSaved: @json(__('main.EP_Draft_Saved')),
        leavePageUnsaved: @json(__('main.EP_Leave_Page_Unsaved')),
        speakerRemoved: @json(__('main.EP_Speaker_Removed')),
        searchSpeaker: @json(__('main.EP_Search_Speaker')),
        changeSpeaker: @json(__('main.EP_Change_Speaker')),
        clear: @json(__('main.EP_Clear')),
        noFileChosen: @json(__('main.EP_No_File_Chosen')),
        sessionCount: @json(__('main.Session_Count')),
        sessionOf: @json(__('main.EP_Session_Of')),
        timeEndError: @json(__('main.EP_Time_End_Error')),
        submitLoading: @json(__('main.EP_Submit_Loading')),
        submitLabel: @json(__('main.EP_Submit_Label')),
        addBackupShort: @json(__('main.EP_Add_Backup_Short')),
    };
</script>
<script src="{{ asset('assets/js/event-planner.js') }}"></script>
@endsection