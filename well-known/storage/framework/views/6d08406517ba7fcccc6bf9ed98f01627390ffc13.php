<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/package-program.css')); ?>" type="text/css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- ========================= Content Start ================================================ -->
<span class="display-zero" hidden><?php echo e($Locale = LaravelLocalization::getCurrentLocale()); ?></span>
<!-- ===========================================  content =================================== -->

    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text">
                        <h2>Paket Program</h2>
                        <div class="bt-option">
                            <a href="<?php echo e(url('/')); ?>">Halaman Utama</a>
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
                                    <select class="select2" name="category" id="categorySelect">
                                        <option value='all'><?php echo e(__('main.Select_All')); ?></option>
                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option data-id="<?php echo e($category->category_id); ?>" value="<?php echo e($category->category_name); ?>" <?php echo e(request('category') == $category->category_name ? 'selected' : ''); ?>>
                                                <?php echo e($category->category_name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="filter-item">
                                    <label for="topicSelect">Topik</label>
                                    <select class="select2" name="topic" id="topicSelect" disabled>
                                        <option value='all'><?php echo e(__('main.Select_All')); ?></option>
                                    </select>
                                </div>

                                <div class="filter-item">
                                    <label for="searchbySelect">Cari berdasarkan</label>
                                    <select class="select2" name="searchby" id="searchbySelect">
                                        <option value="all"><?php echo e(__('main.Select_All')); ?></option>
                                        <option value="pembicara" <?php echo e(request('searchby') == 'pembicara' ? 'selected' : ''); ?>>Pembicara</option>
                                        <option value="agen" <?php echo e(request('searchby') == 'agen' ? 'selected' : ''); ?>>Agen</option>
                                        <option value="company" <?php echo e(request('searchby') == 'company' ? 'selected' : ''); ?>>Company</option>
                                    </select>
                                </div>

                                <div class="filter-item">
                                    <label for="keyword">Kata kunci pencarian</label>
                                    <input type="text" id="keyword" name="keyword" value="<?php echo e(request('keyword')); ?>" placeholder="Masukkan kata kunci pencarian">
                                </div>
                            </div>

                            <div class="filter-buttons">
                                <button class="btn search-btn primary-btn" type="submit">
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
                                    <select class="select2" name="type" id="typeSelect">
                                        <option value="all"><?php echo e(__('main.Select_All')); ?></option>
                                        <option value="online" <?php echo e(request('type') == 'online' ? 'selected' : ''); ?>>Online</option>
                                        <option value="offline" <?php echo e(request('type') == 'offline' ? 'selected' : ''); ?>>Offline</option>
                                        <option value="hybrid" <?php echo e(request('type') == 'hybrid' ? 'selected' : ''); ?>>Hybrid</option>
                                    </select>

                                </div>

                                <div class="filter-item">
                                    <label for="eventCategorySelect">Jenis Acara</label>
                                    <select class="select2" name="event" id="eventCategorySelect">
                                        <option value="all"><?php echo e(__('main.Select_All')); ?></option>
                                        <?php $__currentLoopData = $eventCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eventCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option data-id="<?php echo e($eventCategory->event_category_id); ?>" value="<?php echo e($eventCategory->event_category_name); ?>" <?php echo e(request('event_category') == $eventCategory->event_category_name ? 'selected' : ''); ?>>
                                                <?php echo e($eventCategory->event_category_name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="filter-item">
                                    <label for="price">Harga</label>
                                    <input type="range" id="priceRange" name="price" min="1050000" max="13350000">
                                    <p id="priceValue">Rp 1.050.000 - Rp 13.350.000</p>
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
                <?php $counter = 0; ?>
                <?php echo $__env->make('Pages.PackageProgram.paket-list', ['counter' => $counter], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
        
        <div class="load-more text-center mt-6">        
            <?php if($programPackages->hasMorePages()): ?>
            <a href="#" id="loadMore" class="primary-btn">Lihat Lebih Banyak</a>
            <?php endif; ?>
            <div class="loader-data" id="loader-data"></div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <script>
        function toggleFilters(event) {
            event.preventDefault();

            var additionalFilters = $('#additional-filters');
            var chevronIcon = $(event.target).find('.chevron-icon');

            // Check if the additional filters are currently visible
            var isVisible = additionalFilters.is(':visible');

            // Rotate chevron immediately when clicked, without waiting for the sliding animation
            chevronIcon.css({ 
                transform: 'rotate(' + (isVisible ? 0 : 180) + 'deg)',
                'vertical-align': isVisible ? 'text-top' : 'middle'
            });

            additionalFilters.stop().slideToggle(300);
        }

        $(document).ready(function() {
            var page = 2; 
            var counter = $('.paket-box').length;

            function fetchData(page, filters = {}) {
                $('#loadMore').hide();
                $('#loader-data').show();

                $.ajax({
                    url: '<?php echo e(route("package-programs")); ?>',
                    type: 'GET',
                    data: { page: page, ...filters, counter: counter },
                    beforeSend: function() {
                        $('#loader-data').show(); 
                    },
                    success: function (data) {
                        // For Load More, append data; for Search/Reset, replace the content
                        if (page === 1) {
                            $('#package-program-list').html(data.html); // Replace the content
                        } else {
                            $('#package-program-list').append(data.html); // Append for Load More
                        }

                        if (data.nextPage <= data.lastPage) {
                            $('#loadMore').show();
                        } else {
                            $('#loadMore').hide();
                        }

                        $('#loader-data').hide();
                        counter += $(data.html).find('.paket-box').length;
                        initializeTabs();
                    },
                    error: function (xhr, status, error) {
                        console.log("Error: ", error);
                        $('#loader-data').hide();
                    }
                });
            }
            
            function initializeTabs() {
                $(document).off('click', '.tab-link');
                
                $(document).on('click', '.tab-link', function(e) {
                    e.preventDefault();
                    var tabID = $(this).data('tab');

                    if ($(this).hasClass('active')) {
                        $('#' + tabID).slideToggle(300);
                        $('.tab-link').removeClass('active');
                    } else {
                        $('.tab-link').removeClass('active');
                        $(this).addClass('active');
                        $('.tab-pane').slideUp(300);
                        $('#' + tabID).delay(300).slideDown(300);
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

            initializeTabs();

            $('.reset-btn').on('click', function(e) {
                e.preventDefault();
                $('#searchForm').trigger("reset");
                $('.select2').val('all').trigger('change');
                $('#keyword').val('');
                $('#topicSelect').empty()
                    .append('<option value="all"><?php echo e(__("main.Select_All")); ?></option>')
                    .attr('disabled', true);
            
                page = 2;
                fetchData(1);
            });

            $('#searchForm').on('submit', function (e) {
                e.preventDefault();
                var filters = serializeArrayToObject($('#searchForm').serializeArray());
                page = 2;
                fetchData(1, filters);
            });

            $('#loadMore').on('click', function (e) {
                e.preventDefault();
                var filters = serializeArrayToObject($('#searchForm').serializeArray());
                fetchData(page, filters);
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
                                $('#topicSelect').append('<option value="all"><?php echo e(__("main.Select_All")); ?></option>'); 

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
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Data/Kerja/IDSpeakerNew/idspeakers/Evenio/resources/views/Pages/PackageProgram/index.blade.php ENDPATH**/ ?>