@extends('layouts.main')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/speakers-index.css') }}" type="text/css">
@endsection

@section('body_class', 'page-speakers')

@section('content')
<span class="display-zero" hidden>{{ $Locale = LaravelLocalization::getCurrentLocale() }}</span>

<!-- Hero: background color red -->
<section class="speakers-hero">
    <div class="speakers-hero-container">
        <div class="speakers-hero-inner">
            <div class="speakers-hero-tag">
                <i class="fa fa-microphone" aria-hidden="true"></i>
                <span>500+ Expert Speaker</span>
            </div>
            <h1 class="speakers-hero-title">Temukan Pembicara <span class="speakers-hero-accent">Profesional Terbaik</span></h1>
            <p class="speakers-hero-sub">Dari business leader hingga technology expert, semua ada di sini untuk membuat acara Anda luar biasa!</p>
            <div class="speakers-hero-stats">
                <div class="speakers-hero-stat">
                    <span class="speakers-hero-stat-num">500+</span>
                    <span class="speakers-hero-stat-label">Speaker Expert</span>
                </div>
                <span class="speakers-hero-stat-divider" aria-hidden="true">|</span>
                <div class="speakers-hero-stat">
                    <span class="speakers-hero-stat-num">50+</span>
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

<!-- Search section: sama seperti home (home-search-card, home-search-form, dll.) -->
<section class="speakers-search-section">
    <div class="speakers-search-bg"></div>
    <div class="speakers-search-container">
        <div class="home-search-card">
            <form id="searchForm" class="home-search-form">
                <input type="hidden" name="category" id="categorySelect" value="{{ request('category', 'all') }}">
                <input type="hidden" name="topic" id="topicSelect" value="all">
                <input type="hidden" name="searchby" value="all">
                <div class="home-search-row home-search-row-speakers">
                    <div class="home-search-input-wrap">
                        <span class="home-search-icon" aria-hidden="true"><i class="fa fa-search"></i></span>
                        <input type="text" id="keyword" name="keyword" value="{{ session()->pull('keyword') ?? request('keyword') }}" class="home-search-input" placeholder="Cari pembicara berdasarkan nama, topik, atau keahlian..." autocomplete="off">
                    </div>
                    <button type="submit" class="home-search-btn">
                        <i class="fa fa-search"></i>
                        <span>Filter</span>
                    </button>
                </div>
                <div class="home-search-trending">
                    <!-- <span class="home-search-trending-label"><i class="fa fa-fire"></i> Kategori</span> -->
                    <div class="home-search-trending-tags home-search-trending-tags-speakers">
                        <button type="button" class="home-search-trending-tag {{ !request('category') || request('category') == 'all' ? 'active' : '' }}" data-category="all">Semua</button>
                        @foreach($categories as $category)
                        <button type="button" class="home-search-trending-tag {{ request('category') == $category->category_name ? 'active' : '' }}" data-category="{{ $category->category_name }}">{{ $category->category_name }}</button>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Speaker grid -->
<section class="speaker-section spad speakers-list-section">
    <div class="container">
        <div class="row" id="speakers-list">
            @include('Pages.Speakers.speaker-list', ['speakers' => $speakers, 'eventId' => $eventId])
        </div>
    </div>
    <div class="load-more text-center mt-5">
        @if ($speakers->hasMorePages())
            <a href="#" id="loadMore" class="primary-btn">Lihat Lebih Banyak</a>
        @endif
        <div class="loader-data" id="loader-data"></div>
    </div>
</section>

@include('Pages.Speakers.modal-speaker-session')
@endsection

@section('scripts')
    <script>
        var priceFormula = @json(config('system.status.price_formula'));
        var priceVariables = {
            'ppn': @json(config('system.status.ppn') / 100 ?? 0),
            'margin': @json(config('system.status.margin') / 100 ?? 0),
            'additional_cost': @json(config('system.status.additional_cost') ?? 0),
            'discount': @json(config('system.status.discount') / 100 ?? 0),
        };
        
        $(document).ready(function() {
            var page = 2; // Start with page 2 since page 1 is already loaded

            function fetchData(page, filters = {}) {
                // Show loader and hide load more button while fetching data
                $('#loadMore').hide();
                $('#loader-data').show();

                // Make the AJAX request
                $.ajax({
                    url: '{{ route("speakers") }}',
                    type: 'GET',
                    data: { page: page, ...filters }, // Merge page number and filters
                    success: function (data) {
                        // For Load More, append data; for Search/Reset, replace the content
                        if (page === 1) {
                            $('#speakers-list').html(data.html); // Replace the content
                        } else {
                            $('#speakers-list').append(data.html); // Append for Load More
                        }

                        // Manage pagination
                        if (data.nextPage <= data.lastPage) {
                            $('#loadMore').show(); // Show the load more button if more pages exist
                        } else {
                            $('#loadMore').hide(); // Hide if no more pages
                        }

                        $('#loader-data').hide(); // Hide the loader            
                        initReservationButton();
                    },
                    error: function (xhr, status, error) {
                        console.log("Error: ", error);
                        $('#loader-data').hide(); // Hide loader on error
                    }
                });
            }

            function getFilters() {
                var o = {};
                $('#searchForm').find('input, select').each(function() {
                    if (this.name && this.name !== '') o[this.name] = $(this).val();
                });
                return o;
            }

            function bindChipClick() {
                $('.home-search-trending-tag').off('click').on('click', function(e) {
                    e.preventDefault();
                    var cat = $(this).data('category');
                    if (cat === undefined) return;
                    $('#categorySelect').val(cat);
                    $('.home-search-trending-tag').removeClass('active');
                    $(this).addClass('active');
                    page = 2;
                    fetchData(1, getFilters());
                });
            }

            $('#searchForm').on('submit', function (e) {
                e.preventDefault();
                page = 2;
                fetchData(1, getFilters());
            });

            $('#loadMore').on('click', function (e) {
                e.preventDefault();
                fetchData(page, getFilters());
                page++;
            });

            bindChipClick();
            initReservationButton();
        });
    </script>
@endsection