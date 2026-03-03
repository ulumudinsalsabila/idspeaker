@extends('layouts.main')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/login-register.css') }}" type="text/css">
@endsection

@section('content')
<!-- ========================= Content Start ================================================ -->
<span class="display-zero" hidden>{{ $Locale = LaravelLocalization::getCurrentLocale() }}</span>
<!-- ===========================================  content =================================== -->


<section class="hero-section set-bg"
	data-setbg="{{ asset('assets/images/bg-home/5.jpg') }}"
	style="background-position-y: 38%; padding-bottom: 10px; margin-top: -140px;">

<div class="container d-flex justify-content-center" style="margin-top:5em; margin-bottom:3em;">
    <div class="row w-100">
        <!-- Bagian Kiri -->
        <div class="col-md-5 d-flex flex-column justify-content-center">
            <h4 class="title-left">Selamat datang di</h4>
            <div class="mb-4">
                <img src="{{ asset('assets/images/logo-white.png') }}" alt="Lifeguru" class="img-fluid" style="width: 300px;">
            </div>
        </div>

        <!-- Bagian Kanan -->
        <div class="col-md-7 d-flex flex-column justify-content-center">
            <!-- Membungkus seluruh bagian dengan card -->
            <div class="card p-4 shadow d-flex flex-grow-1 mb-5" style="max-height: 52em;">
                <h5 class="d-flex justify-content-start mt-2 ml-3"><strong>Nikmati berbagai fitur lainnya dengan login sebagai</strong></h5>

                <div class="d-flex ml-3">
                    <!-- Register User Reservation -->
                    <div class="mt-3 font-11">
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" placeholder="Masukkan email anda" readonly>
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="password">Kata sandi</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Masukkan kata sandi baru" required autocomplete="new-password" autofocus>
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">Konfirmasi kata sandi</label>                                
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="Masukkan kembali kata sandi baru anda" required autocomplete="new-password">
                            </div>

                            <div class="d-flex justify-content-center mt-4 mb-4">
                                <button type="submit" class="primary-btn top-btn"
                                        style="padding: 8px 16px; font-size: 12px; border-radius: 5px; font-weight: bold; width: 45em; height: 50px; border: none;">
                                    Reset Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

@section('scripts')
<script src="{{ asset('assets/js/login-register.js') }}"></script>
@endsection

@endsection
