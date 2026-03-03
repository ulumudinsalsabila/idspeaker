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
                    <a onclick="window.history.back();"><i class="fa fa-chevron-left"></i>&nbsp; Kembali</a>
                </div>
                <div class="update-form">
                    <form id="quotationForm" action="{{ route('payment.generate-quotation') }}" method="POST">
                        @csrf
                        <div class="book flex-fill">
                            <div class="wrapper-book flex-lg-1 box">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label required-symbol" for="client_name">
                                        Nama Klien / Organisasi
                                    </label>
                                    <div class="col-sm-9">
                                        <input type="hidden" name="event_id" value="{{ $eventId }}">
                                        <input type="text" id="client_name" name="client_name">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label required-symbol" for="client_address">
                                        Alamat Tujuan
                                    </label>
                                    <div class="col-sm-9">
                                        <textarea id="client_address" name="client_address" rows="4"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="row">
                    <div class="col-sm-8" style="text-align: left; padding-top: 5px;">
                    </div>
                    <div class="col-sm-4" style="text-align: right;">                
                        <button type="submit" class="btn btn-solid" id="btn-generate">Generate Quotation</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@section('scripts')
<script>
    var encryptedEventId = `{{ $encryptedEventId }}`;
</script>
<script src="{{ asset('assets/js/payment-quotation.js') }}"></script>
@endsection

@endsection
