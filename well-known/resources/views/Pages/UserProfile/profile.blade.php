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
                    <li class="active"><a href="{{ route('user.profile') }}">Profil</a></li>
                    <li><a href="{{ route('user.reservation') }}">Reservasi Saya</a></li>
                    <li><a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a></li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="display-zero">
                        @csrf
                    </form>
                </ul>
            </div>
            <div class="content">
                <form id="photo-form" action="{{ route('user.update-photo') }}" method="POST">
                    @csrf
                    <div class="profile-picture">
                        <div class="edit-photo-overlay" id="edit-photo-overlay">
                            <span>Edit Photo</span>
                        </div>
                        <img id="profile-image" src="@if($user->user_img) {{ asset('assets/images/' . $user->user_id . '/photos/' . $user->user_img) }} 
                                            @else {{ asset('assets/images/avatar.png') }} @endif" alt="User Profile Picture">
                    </div>
                    <input type="file" id="photo-upload-input" name="user_img" accept="image/*" style="display: none;">
                </form>

                <form id="profile-form" action="{{ route('user.update-profile') }}" method="POST">
                    @csrf
                    <div class="profile-details">
                        <table>
                            <tr>
                                <th>Nama Lengkap</th>
                                <td>&emsp;</td>
                                <td>
                                    <span id="fullname-text">{{ $user->fullname }}</span>
                                    <input type="text" name="fullname" id="fullname-input" class="form-control profile-input display-zero" value="{{ $user->fullname }}" placeholder="Masukkan nama lengkap">
                                    @error('fullname')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>&emsp;</td>
                                <td>
                                    <span id="email-text">{{ $user->email }}</span>
                                    <input type="email" name="email" id="email-input" class="form-control profile-input display-zero" value="{{ $user->email }}" placeholder="Masukkan email anda">
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </td>
                            </tr>
                            <tr>
                                <th>No Handphone</th>
                                <td>&emsp;</td>
                                <td>
                                    <span id="phone-text">{{ $user->phone_number }}</span>
                                    <input type="text" name="phone_number" id="phone-input" class="form-control profile-input display-zero" value="{{ $user->phone_number }}" placeholder="Masukkan no handphone anda">
                                    @error('phone_number')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </td>
                            </tr>
                            <tr class="link-update-password">
                                <th>Password</th>
                                <td>&emsp;</td>
                                <td>
                                    <a href="javascript:void(0);" id="update-password-link">Update Password</a>
                                </td>
                            </tr>
                            <tr id="current-password-form-row" class="display-zero">
                                <th>Password Saat Ini</th>
                                <td>&emsp;</td>
                                <td>
                                    <input type="password" name="current_password" id="current-password-input" class="form-control profile-input" placeholder="Masukkan password saat ini">
                                    @error('current_password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </td>
                            </tr>
                            <tr id="password-form-row" class="display-zero">
                                <th>Password Baru</th>
                                <td>&emsp;</td>
                                <td>
                                    <input type="password" name="new_password" id="new-password-input" class="form-control profile-input" placeholder="Masukkan password baru">
                                    @error('new_password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </td>
                            </tr>
                            <tr id="confirm-password-row" class="display-zero">
                                <th>Konfirmasi Password Baru</th>
                                <td>&emsp;</td>
                                <td>
                                    <input type="password" name="new_password_confirmation" id="confirm-password-input" class="form-control profile-input" placeholder="Konfirmasi password baru">
                                    @error('new_password_confirmation')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" class="col-button-edit">
                                    <button id="edit-profile-button" class="edit-profile-button" data-url="{{ route('user.update-profile') }}">Ubah Profil</button>
                                </td>
                            </tr>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Confirmation Modal -->
<div id="confirmModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Perubahan Email</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Anda telah meminta untuk mengubah alamat email Anda. Setelah perubahan ini, semua notifikasi dan informasi reservasi akan dikirim ke alamat email baru Anda. 
                    <br><br>Apakah Anda yakin ingin melanjutkan perubahan ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-line" data-bs-dismiss="modal">Tidak</button>
                <button type="button" id="confirmSaveButton" class="btn btn-solid">Ya, Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>


@section('scripts')
<script src="{{ asset('assets/js/user-profile.js') }}"></script>
@endsection

@endsection
