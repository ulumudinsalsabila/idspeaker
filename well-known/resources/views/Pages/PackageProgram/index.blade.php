@extends('layouts.main')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/package-program.css') }}" type="text/css">
@endsection

@section('content')
<!-- ========================= Content Start ================================================ -->
<span class="display-zero" hidden>{{ $Locale = LaravelLocalization::getCurrentLocale() }}</span>
<!-- ===========================================  content =================================== -->

<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text">
                    <h2>Paket Program</h2>
                    <div class="bt-option">
                        <span>Halaman Utama |</span> 
                        <span>Paket Program</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<section class="filter-speaker">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <form id="searchForm">
                    <div class="filter-container">
                        <div class="filter-default">
                            <div class="filter-item">
                                <label for="categorySelect">Kategori</label>
                                <select class="select2" name="topic_category" id="categorySelect">
                                    <option value='all'>{{ __('main.Select_All') }}</option>
                                    @foreach($categories as $category)
                                    <option data-id="{{ $category->category_id }}" value="{{ $category->category_name }}" {{ request('category') == $category->category_name ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="filter-item">
                                <label for="topicSelect">Topik</label>
                                <select class="select2" name="topic" id="topicSelect" disabled>
                                    <option value='all'>{{ __('main.Select_All') }}</option>
                                </select>
                            </div>

                            <div class="filter-item">
                                <label for="searchbySelect">Cari berdasarkan</label>
                                <select class="select2" name="searchby" id="searchbySelect">
                                    <option value="all">{{ __('main.Select_All') }}</option>
                                    <option value="agen" {{ request('searchby') == 'agen' ? 'selected' : '' }}>Agen</option>
                                    <option value="company" {{ request('searchby') == 'company' ? 'selected' : '' }}>Company</option>
                                    <option value="event" {{ request('searchby') == 'event' ? 'selected' : '' }}>Nama Event</option>
                                    <option value="pembicara" {{ (session()->pull('search_type') || request('searchby')) == 'pembicara' ? 'selected' : '' }}>Pembicara</option>
                                </select>
                            </div>

                            <div class="filter-item">
                                <label for="keyword">Kata kunci pencarian</label>
                                <input type="text" id="keyword" name="keyword" value="{{ session()->pull('package_name') ?? request('keyword') }}" placeholder="Masukkan kata kunci pencarian">
                            </div>
                        </div>

                        <div class="filter-buttons">
                            <button class="btn search-btn primary-btn" type="submit" data-url="{{ route('package-programs') }}">
                                <i class="fa fa-search"></i> Cari
                            </button>
                            <button type="button" class="btn reset-btn primary-btn">
                                <i class="fa fa-undo"></i> Reset
                            </button>
                        </div>

                        <!-- Hidden Additional Filters (Initially Hidden) -->
                        <div class="additional-filters" id="additional-filters" style="display: none;">
                            <div class="filter-item">
                                <label for="typeSelect">Tipe</label>
                                <select class="select2" name="tipe_event" id="typeSelect">
                                    <option value="all">{{ __('main.Select_All') }}</option>
                                    <option value="hybrid" {{ request('tipe_event') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                    <option value="offline" {{ request('tipe_event') == 'offline' ? 'selected' : '' }}>Offline</option>
                                    <option value="online" {{ request('tipe_event') == 'online' ? 'selected' : '' }}>Online</option>
                                </select>

                            </div>

                            <div class="filter-item">
                                <label for="eventCategorySelect">Jenis Acara</label>
                                <select class="select2" name="event_category" id="eventCategorySelect">
                                    <option value="all">{{ __('main.Select_All') }}</option>
                                    @foreach($eventCategories as $eventCategory)
                                    <option data-id="{{ $eventCategory->event_category_id }}" value="{{ $eventCategory->event_category_name }}" {{ request('event_category') == $eventCategory->event_category_name ? 'selected' : '' }}>
                                        {{ $eventCategory->event_category_name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="filter-item price">
                                <label for="priceRange">Harga</label>
                                <div class="range_container">
                                    <div class="sliders_control">
                                        <input id="fromSlider" type="range" value="{{ $minPrice }}" min="{{ $minPrice }}" max="{{ $maxPrice }}" step="50000" name="minPrice" />
                                        <input id="toSlider" type="range" value="{{ $maxPrice }}" min="{{ $minPrice }}" max="{{ $maxPrice }}" step="50000" name="maxPrice" />
                                    </div>
                                    <div class="form_control">
                                        <div class="form_control_container">
                                            <input class="minmax" type="text" id="fromInput" value="Rp {{ number_format($minPrice, 0, ',', '.') }}" />
                                        </div>
                                        <div class="form_control_container">
                                            <input class="minmax" type="text" id="toInput" value="Rp {{ number_format($maxPrice, 0, ',', '.') }}" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="filter-others">
                            <a href="#" class="toggle-filters-link" onclick="toggleFilters(event)">
                                Filter lainnya &nbsp; <i class="fa fa-chevron-down chevron-icon"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="speaker-section spad">
    <div class="container">
        <h4 class="search-title">Paket terbaik berdasarkan pencarianmu</h4>
        <div class="row package-program-list" id="package-program-list">
            @php $counter = 0; @endphp
            @include('Pages.PackageProgram.paket-list', ['counter' => $counter])
        </div>
    </div>

    <div class="load-more text-center mt-6">
        @if ($programPackages->hasMorePages())
        <a href="#" id="loadMore" class="primary-btn">Lihat Lebih Banyak</a>
        @endif
        <div class="loader-data" id="loader-data"></div>
    </div>
</section>

<div class="modal fade" id="confirmAddPackage" tabindex="-1" aria-labelledby="confirmAddPackageLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmAddPackageLabel">Konfirmasi Pilih Paket Program</h5>
                <button type="button" class="btn-close" id="close-confirm" data-bs-dismiss="modal" data-target="{{ url('/') }}" aria-label="Close"><i class="fa fa-times" style="font-size: 13pt;"></i></button>
            </div>
            <div class="modal-body">
                <p>
                Anda memiliki draft acara yang belum tersimpan. Apakah Anda ingin menghapus draft saat ini dan menggantinya dengan paket program yang baru dipilih?
                </p>
            </div>
            <div class="modal-footer">            
                <button type="button" class="btn btn-line" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-solid btn-confirm-package">Konfirmasi</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="{{ asset('assets/js/package-program.js') }}"></script>
@endsection