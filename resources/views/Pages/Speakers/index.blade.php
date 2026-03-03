@extends('layouts.main')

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
                    <h2>Pembicara Unggulan</h2>
                    <div class="bt-option">
                        <span>Halaman Utama | </span>
                        <span>Pembicara Kami</span>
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
                        <div class="filter-item">
                            <label for="category">Kategori</label>
                            <select class="select2" name="category" id="categorySelect">
                                <option value='all'>{{ __('main.Select_All') }}</option>
                                @foreach($categories as $category)
                                    <option data-id="{{ $category->category_id }}" value="{{ $category->category_name }}" {{ request('category') == $category->category_name ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-item">
                            <label for="topic">Topik</label>
                            <select class="select2" name="topic" id="topicSelect" disabled>
                                <option value='all'>{{ __('main.Select_All') }}</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label for="searchby">Cari berdasarkan</label>
                            <select class="select2" name="searchby">
                                <option value="all">{{ __('main.Select_All') }}</option>
                                <option value="agen" {{ request('searchby') == 'agen' ? 'selected' : '' }}>Agen</option>
                                <option value="company" {{ request('searchby') == 'company' ? 'selected' : '' }}>Company</option>
                                <option value="pembicara" {{ request('searchby') == 'pembicara' ? 'selected' : '' }}>Pembicara</option>
                            </select>
                        </div>

                        <div class="filter-item">
                            <label for="keyword">Kata kunci pencarian</label>
                            <input type="text" id="keyword" name="keyword" value="{{ session()->pull('keyword') ?? request('keyword') }}" placeholder="Masukkan kata kunci pencarian">
                        </div>

                        <div class="filter-buttons">
                            <button class="btn search-btn primary-btn" type="submit">
                                <i class="fa fa-search"></i> Cari
                            </button>
                            <button type="button" class="btn reset-btn primary-btn">
                                <i class="fa fa-undo"></i> Reset
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Speaker Section Begin -->
<section class="speaker-section spad">
    <div class="container">
        <div class="row" id="speakers-list">
            @include('Pages.Speakers.speaker-list', ['speakers' => $speakers, 'eventId' => $eventId])
        </div>
    </div>
    
    <div class="load-more text-center mt-6">
        @if ($speakers->hasMorePages())
        <a href="#" id="loadMore" class="primary-btn">Lihat Lebih Banyak</a>
        @endif
        <div class="loader-data" id="loader-data"></div>
    </div>
</section>
<!-- Speaker Section End -->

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

            function serializeArrayToObject(formArray) {
                var formObject = {};
                $.each(formArray, function(i, field) {
                    formObject[field.name] = field.value;
                });
                return formObject;
            }

            $('.reset-btn').on('click', function(e) {
                e.preventDefault();
                $('#searchForm').trigger("reset");
                $('.select2').val('all').trigger('change');
                $('#keyword').val('');
                $('#topicSelect').empty()
                    .append('<option value="all">{{ __("main.Select_All") }}</option>')
                    .attr('disabled', true);
            
                page = 2;
                fetchData(1);
            });

            $('#searchForm').on('submit', function (e) {
                e.preventDefault(); // Prevent form submission
                
                var filters = serializeArrayToObject($('#searchForm').serializeArray());
                page = 2;

                // Fetch filtered data, starting from page 1
                fetchData(1, filters);
            });

            $('#loadMore').on('click', function (e) {
                e.preventDefault(); // Prevent the default link behavior
                
                var filters = serializeArrayToObject($('#searchForm').serializeArray());

                // Fetch the next page of data
                fetchData(page, filters);
                
                // Increment the page number for the next load more request
                page++;
            });

            $('#categorySelect').change(function() {
                var selectedOption = $(this).find('option:selected');
                var categoryId = selectedOption.data('id');

                $('#topicSelect').attr('disabled', true);
                if ($(this).val() === 'all') {
                    $(this).find('option').prop('selected', false);
                    $(this).val('all');
                } else {
                    // Clear the topics select
                    $('#topicSelect').empty().append('<option>Loading...</option>');

                    if (categoryId) {
                        $.ajax({
                            url: '/topics-by-category/' + categoryId,
                            type: 'GET',
                            success: function(data) {
                                $('#topicSelect').attr('disabled', false);
                                $('#topicSelect').empty(); 
                                $('#topicSelect').append('<option value="all">{{ __("main.Select_All") }}</option>'); 

                                // Populate the topics select with the returned data
                                $.each(data, function(index, topic) {
                                    $('#topicSelect').append('<option value="' + topic.topic_name + '">' + topic.topic_name + '</option>');
                                });
                            },
                            error: function(xhr) {
                                console.log(xhr.responseText);
                            }
                        });
                    }
                }
            });

            $('#topicSelect').on('change', function() {
                if ($(this).val() === 'all') {
                    $(this).find('option').prop('selected', false);
                    $(this).val('all'); 
                }
            });

            initReservationButton();
        });
    </script>
@endsection