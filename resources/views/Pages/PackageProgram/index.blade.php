@extends('layouts.main')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/speakers-index.css') }}" type="text/css">
<link rel="stylesheet" href="{{ asset('assets/css/package-program.css') }}" type="text/css">
@endsection

@section('body_class', 'page-package-program')

@section('content')
<span class="display-zero" hidden>{{ $Locale = LaravelLocalization::getCurrentLocale() }}</span>

<!-- Hero: sama seperti speakers (background merah) -->
<section class="speakers-hero">
    <div class="speakers-hero-container">
        <div class="speakers-hero-inner">
            <div class="speakers-hero-tag">
                <i class="fa fa-th-large" aria-hidden="true"></i>
                <span>Paket Program</span>
            </div>
            <h1 class="speakers-hero-title">Temukan <span class="speakers-hero-accent">Paket Program</span> Terbaik</h1>
            <p class="speakers-hero-sub">Workshop, seminar, training, dan webinar siap pakai dengan pembicara profesional untuk acara Anda.</p>
            <div class="speakers-hero-stats">
                <div class="speakers-hero-stat">
                    <span class="speakers-hero-stat-num">50+</span>
                    <span class="speakers-hero-stat-label">Paket Program</span>
                </div>
                <span class="speakers-hero-stat-divider" aria-hidden="true">|</span>
                <div class="speakers-hero-stat">
                    <span class="speakers-hero-stat-num">10+</span>
                    <span class="speakers-hero-stat-label">Kategori</span>
                </div>
                <span class="speakers-hero-stat-divider" aria-hidden="true">|</span>
                <div class="speakers-hero-stat">
                    <span class="speakers-hero-stat-num">98%</span>
                    <span class="speakers-hero-stat-label">Kepuasan</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search section: sama seperti speakers (card putih + chips) -->
<section class="speakers-search-section">
    <div class="speakers-search-bg"></div>
    <div class="speakers-search-container">
        <div class="home-search-card">
            <form id="searchForm" class="home-search-form">
                <input type="hidden" name="topic_category" id="categorySelect" value="{{ request('topic_category', 'all') }}">
                <input type="hidden" name="topic" id="topicHiddenInput" value="{{ request('topic', 'all') }}">
                <input type="hidden" name="searchby" value="{{ request('searchby', 'all') }}">
                <div class="home-search-row home-search-row-speakers">
                    <div class="home-search-input-wrap">
                        <span class="home-search-icon" aria-hidden="true"><i class="fa fa-search"></i></span>
                        <input type="text" id="keyword" name="keyword" value="{{ session()->pull('package_name') ?? request('keyword') }}" class="home-search-input" placeholder="Cari paket berdasarkan nama, topik, atau pembicara..." autocomplete="off">
                    </div>
                    <button type="submit" class="home-search-btn" data-url="{{ route('package-programs') }}">
                        <i class="fa fa-search"></i>
                        <span>Filter</span>
                    </button>
                </div>
                <div class="home-search-trending">
                    <!-- <span class="home-search-trending-label"><i class="fa fa-fire"></i> Kategori</span> -->
                    <div class="home-search-trending-tags home-search-trending-tags-speakers">
                        <button type="button" class="home-search-trending-tag home-search-trending-tag-package {{ !request('topic_category') || request('topic_category') == 'all' ? 'active' : '' }}" data-category="all">Semua</button>
                        @foreach($categories as $category)
                        <button type="button" class="home-search-trending-tag home-search-trending-tag-package {{ request('topic_category') == $category->category_name ? 'active' : '' }}" data-category="{{ $category->category_name }}" data-category-id="{{ $category->category_id }}">{{ $category->category_name }}</button>
                        @endforeach
                    </div>
                </div>
                <!-- Filter lainnya (collapse) -->
                <div class="package-additional-filters-wrap">

                    <!-- Toggle -->
                    <button type="button" class="toggle-filters-link" id="togglePackageFilters">
                        <i class="fa fa-chevron-down chevron-icon"></i>
                        <span>Filter lainnya</span>
                    </button>

                    <!-- Content -->
                    <div class="additional-filters" id="additional-filters">
                        <div class="filters-grid">

                            <!-- Topik -->
                            <div class="filter-item">
                                <label for="topicSelectDropdown">Topik</label>
                                <select class="select2" id="topicSelectDropdown" disabled>
                                    <option value="all">{{ __('main.Select_All') }}</option>
                                </select>
                            </div>

                            <!-- Tipe -->
                            <div class="filter-item">
                                <label for="typeSelect">Tipe</label>
                                <select class="select2" name="tipe_event" id="typeSelect">
                                    <option value="all">{{ __('main.Select_All') }}</option>
                                    <option value="hybrid" {{ request('tipe_event') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                    <option value="offline" {{ request('tipe_event') == 'offline' ? 'selected' : '' }}>Offline</option>
                                    <option value="online" {{ request('tipe_event') == 'online' ? 'selected' : '' }}>Online</option>
                                </select>
                            </div>

                            <!-- Jenis Acara -->
                            <div class="filter-item">
                                <label for="eventCategorySelect">Jenis Acara</label>
                                <select class="select2" name="event_category" id="eventCategorySelect">
                                    <option value="all">{{ __('main.Select_All') }}</option>
                                    @foreach($eventCategories as $eventCategory)
                                        <option value="{{ $eventCategory->event_category_name }}"
                                            {{ request('event_category') == $eventCategory->event_category_name ? 'selected' : '' }}>
                                            {{ $eventCategory->event_category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Harga -->
                            <div class="filter-item price">
                                <label>Harga</label>

                                <div class="range_container">

                                    <div class="sliders_control">
                                        <input id="fromSlider" type="range"
                                            value="{{ $minPrice }}"
                                            min="{{ $minPrice }}"
                                            max="{{ $maxPrice }}"
                                            step="50000"
                                            name="minPrice" />

                                        <input id="toSlider" type="range"
                                            value="{{ $maxPrice }}"
                                            min="{{ $minPrice }}"
                                            max="{{ $maxPrice }}"
                                            step="50000"
                                            name="maxPrice" />
                                    </div>

                                    <div class="price-inputs">
                                        <input type="text" id="fromInput"
                                            value="Rp {{ number_format($minPrice, 0, ',', '.') }}" />

                                        <span>-</span>

                                        <input type="text" id="toInput"
                                            value="Rp {{ number_format($maxPrice, 0, ',', '.') }}" />
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- List: background putih seperti speakers -->
<section class="speaker-section spad speakers-list-section">
    <div class="container">
        <h4 class="package-search-title">Paket terbaik berdasarkan pencarianmu</h4>
        <div class="row package-program-list" id="package-program-list">
            @php $counter = 0; @endphp
            @include('Pages.PackageProgram.paket-list', ['counter' => $counter])
        </div>
    </div>
    <div class="load-more text-center mt-5">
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
                <p class="mb-2">Anda memiliki draft acara yang belum tersimpan.</p>
                <p class="mb-0">Draft saat ini akan <strong>digantikan</strong> dengan data paket program yang dipilih. Lanjutkan?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-line" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-solid btn-confirm-package">Ya, ganti dengan paket ini</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/package-program.js') }}"></script>
@endsection
