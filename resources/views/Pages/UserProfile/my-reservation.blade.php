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
                <div class="my-reservation">
                    <div class="reservation-summary">
                        <div class="summary-box white-box simple-onprogress">
                            <div>
                                <p>Reservasi Berlangsung</p>
                            </div>
                            <div class="d-flex flex-row">
                                <h2 class="mr-auto">{{ $ongoingCount }}</h2>
                            </div>
                        </div>
                        <div class="summary-box white-box simple-done">
                            <div>
                                <p>Reservasi Selesai</p>
                            </div>
                            <div class="d-flex flex-row">
                                <h2 class="mr-auto">{{ $completedCount }}</h2>
                            </div>
                        </div>
                        <div class="summary-box white-box simple-cancelled">
                            <p>Reservasi Tidak Berhasil</p>
                            <div class="d-flex flex-row">
                                <h2 class="mr-auto">{{ $cancelledCount }}</h2>
                            </div>
                        </div>
                        <div class="summary-box white-box simple-invest">
                            <p>Total Investasi</p>
                            <div class="d-flex flex-row">
                                <h2 class="mr-auto">Rp{{ number_format($totalInvestment, 0, ',', '.') }}</h2>
                            </div>
                        </div>
                    </div>

                    <div class="title-my-reservation">Reservasi Saya</div>

                    <div class="reservation-flow-hint">
                        <strong>Alur reservasi:</strong> Rancang acara (Event Planner atau Pilih Paket) → Submit → Admin tinjau → Menunggu pembayaran → Upload bukti / bayar → Selesai.
                    </div>

                    <div class="reservation-filter">
                        <form id="filterForm">
                            @csrf
                            <div>
                                <input type="text" name="keywords" class="filter-keywords col-sm-3 col-6" placeholder="Cari reservasi disini">
                                <select class="select2" name="event_category" class="filter-event-category col-sm-3 col-6" id="eventCategorySelect">
                                    <option value="all">{{ __('main.Select_All') }}</option>
                                    @foreach($eventCategories as $eventCategory)
                                    <option data-id="{{ $eventCategory->event_category_id }}" value="{{ $eventCategory->event_category_name }}" {{ request('event_category') == $eventCategory->event_category_name ? 'selected' : '' }}>
                                        {{ $eventCategory->event_category_name }}
                                    </option>
                                    @endforeach
                                </select>
                                <input type="text" name="daterange" class="datepicker filter-tanggal col-sm-3 col-6" placeholder="Pilih tanggal reservasi" value="" autocomplete="off">
                            </div>
                            <div class="status-filters d-flex justify-content-between mt-3">
                                <div>
                                    <strong style="color: #333; font-size: 11pt;" class="mr-3">Status</strong>
                                    <button type="button" data-status="all" class="status-button active">Semua</button>
                                    <button type="button" data-status="ongoing" class="status-button">Berlangsung</button>
                                    <button type="button" data-status="successful" class="status-button">Berhasil</button>
                                    <button type="button" data-status="unsuccessful" class="status-button">Tidak Berhasil</button>
                                </div>
                                <div>
                                    <button type="reset" class="reset-filter">Reset filter</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="reservation-list" id="reservation-list">
                        @include('Pages.UserProfile.reservation-item')
                    </div>

                    <div class="load-more text-center mt-6">
                        @if ($myReservations->hasMorePages())
                        <a href="#" id="loadMore" class="btn btn-load-more">Lihat lebih banyak &nbsp;<i class="fa fa-chevron-down"></i></a>
                        @endif
                        <div class="loader-data" id="loader-data"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script src="{{ asset('assets/js/my-reservation.js') }}"></script>
@endsection
