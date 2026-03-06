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

<section class="search-speaker-section">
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
                <div class="reservation-header description">
                    <p>
                        Lakukan pembayaran sebelum tanggal 
                        <strong>{{ Carbon::parse($event['created_at'])->addDays(config('system.status.payment_deadline'))->translatedFormat('d F Y') }} </strong> 
                        dengan melakukan transfer ke rekening berikut.
                    </p>
                    <h4>
                        {{ option('BankAccountNumber', '') }}
                        <button class="btn btn-copy" onclick="copyToClipboard(`{{ option('BankAccountNumber', '') }}`)" title="Copy to Clipboard">
                            <i class="fa fa-copy"></i> 
                        </button>
                    </h4>
                    <h5>{{ option('BankName', 'BCA a/n Lifeguru') }}</h5>
                    <p>Setelah melakukan transfer, harap upload bukti pembayaran Anda.</p>
                    
                    <form id="uploadForm" action="{{ route('payment.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf <!-- CSRF Token -->

                        <div class="form-group">
                            <input type="file" class="form-control-file" id="paymentProof" style="display: none;" name="paymentProof" accept="image/*" onchange="displayFileName()">
                            <label for="paymentProof" class="btn btn-line btn-upload">Upload File</label>
                            <span id="fileName" style="margin-left: 10px; vertical-align: text-bottom">Belum ada file yang dipilih</span>
                            <input type="hidden" name="eventId" value="{{ $eventId }}">
                        </div>

                        <div class="preview-container mb-3" id="previewContainer">
                            <!-- Jika sudah ada file yang diunggah sebelumnya -->
                            <img id="previewImage" 
                                src="{{ $uploadedFileUrl ? asset('assets/images/payment-proof/' . $uploadedFileUrl) : '' }}" 
                                alt="Preview Bukti Pembayaran" 
                                class="preview-image" 
                                style="display: {{ isset($uploadedFileUrl) ? 'block' : 'none' }}">
                        </div>

                        <button type="submit" class="btn btn-solid" id="submit-upload" disabled>Unggah</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@section('scripts')
<script src="{{ asset('assets/js/payment-transfer.js') }}"></script>
@endsection

@endsection
