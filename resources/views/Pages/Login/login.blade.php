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
        <div class="col-md-5 flex-column justify-content-center welcome-logo">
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
                    <div id="user-login" class="col-sm-12 pl-0 mt-3">
                        <form role="form" method="POST" action="{{ route('login') }}">
                            @csrf
                            <input type="hidden" name="role" id="role" value="speaker-agent">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Masukkan email anda" required>
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password">Kata sandi</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan kata sandi anda" required>
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-5">
                                <input type="checkbox" name="remember" class="checkbox-remember" id="checkbox1" {{ old('remember') ? 'checked' : '' }}>
                                <label for="checkbox1" class="label-remember"> &nbsp;{{ __('main.Remember_Me')}}</label>
                                <div class="login-remember">
                                    <a href="{{ route('password.request') }}">{{ __('main.Forgot_Password') }}</a>
                                </div>
                            </div>
                            
                            <div class="col-sm-12 pl-0 pr-0 mt-4 mb-4">
                                <button type="submit" class="primary-btn top-btn"
                                        style="padding: 8px 16px; font-size: 12px; border-radius: 5px; font-weight: bold; width: 100%; height: 50px; border: none;">
                                    Masuk
                                </button>
                            </div>

                            <!-- Pesan sukses setelah submit -->
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>

                <!-- Link ke login -->
                <div class="text-center mb-4 link-register">
                    <h6>Belum memiliki akun? <a href="{{ route('register') }}">Daftar di sini</a></h6>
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
