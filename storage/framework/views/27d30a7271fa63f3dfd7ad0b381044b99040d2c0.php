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
                                    <option value="agen" <?php echo e(request('searchby') == 'agen' ? 'selected' : ''); ?>>Agen</option>
                                    <option value="company" <?php echo e(request('searchby') == 'company' ? 'selected' : ''); ?>>Company</option>
                                    <option value="event" <?php echo e(request('searchby') == 'event' ? 'selected' : ''); ?>>Nama Event</option>
                                    <option value="pembicara" <?php echo e((session()->pull('search_type') || request('searchby')) == 'pembicara' ? 'selected' : ''); ?>>Pembicara</option>
                                </select>
                            </div>

                            <div class="filter-item">
                                <label for="keyword">Kata kunci pencarian</label>
                                <input type="text" id="keyword" name="keyword" value="<?php echo e(session()->pull('package_name') ?? request('keyword')); ?>" placeholder="Masukkan kata kunci pencarian">
                            </div>
                        </div>

                        <div class="filter-buttons">
                            <button class="btn search-btn primary-btn" type="submit" data-url="<?php echo e(route('package-programs')); ?>">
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
                                    <option value="all"><?php echo e(__('main.Select_All')); ?></option>
                                    <option value="hybrid" <?php echo e(request('tipe_event') == 'hybrid' ? 'selected' : ''); ?>>Hybrid</option>
                                    <option value="offline" <?php echo e(request('tipe_event') == 'offline' ? 'selected' : ''); ?>>Offline</option>
                                    <option value="online" <?php echo e(request('tipe_event') == 'online' ? 'selected' : ''); ?>>Online</option>
                                </select>

                            </div>

                            <div class="filter-item">
                                <label for="eventCategorySelect">Jenis Acara</label>
                                <select class="select2" name="event_category" id="eventCategorySelect">
                                    <option value="all"><?php echo e(__('main.Select_All')); ?></option>
                                    <?php $__currentLoopData = $eventCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eventCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option data-id="<?php echo e($eventCategory->event_category_id); ?>" value="<?php echo e($eventCategory->event_category_name); ?>" <?php echo e(request('event_category') == $eventCategory->event_category_name ? 'selected' : ''); ?>>
                                        <?php echo e($eventCategory->event_category_name); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="filter-item price">
                                <label for="priceRange">Harga</label>
                                <div class="range_container">
                                    <div class="sliders_control">
                                        <input id="fromSlider" type="range" value="<?php echo e($minPrice); ?>" min="<?php echo e($minPrice); ?>" max="<?php echo e($maxPrice); ?>" step="50000" name="minPrice" />
                                        <input id="toSlider" type="range" value="<?php echo e($maxPrice); ?>" min="<?php echo e($minPrice); ?>" max="<?php echo e($maxPrice); ?>" step="50000" name="maxPrice" />
                                    </div>
                                    <div class="form_control">
                                        <div class="form_control_container">
                                            <input class="minmax" type="text" id="fromInput" value="Rp <?php echo e(number_format($minPrice, 0, ',', '.')); ?>" />
                                        </div>
                                        <div class="form_control_container">
                                            <input class="minmax" type="text" id="toInput" value="Rp <?php echo e(number_format($maxPrice, 0, ',', '.')); ?>" />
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

<div class="modal fade" id="confirmAddPackage" tabindex="-1" aria-labelledby="confirmAddPackageLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmAddPackageLabel">Konfirmasi Pilih Paket Program</h5>
                <button type="button" class="btn-close" id="close-confirm" data-bs-dismiss="modal" data-target="<?php echo e(url('/')); ?>" aria-label="Close"><i class="fa fa-times" style="font-size: 13pt;"></i></button>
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

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('assets/js/package-program.js')); ?>"></script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Pages/PackageProgram/index.blade.php ENDPATH**/ ?>