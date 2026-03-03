<?php $__env->startSection('content'); ?>
<!-- ========================= Content Start ================================================ -->
<span class="display-zero"><?php echo e($Locale = LaravelLocalization::getCurrentLocale()); ?></span>
<!-- ===========================================  content =================================== -->

    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text">
                        <h2>Pembicara Unggulan</h2>
                        <div class="bt-option">
                            <a href="#">Halaman Utama</a>
                            <span>Pembicara Kami</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Speaker Section Begin -->
    <section class="speaker-section spad">
        <div class="container">
            <div class="row">
                <!-- Loop through Speakers dynamically -->
                <?php $__empty_1 = true; $__currentLoopData = $Speakers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $Speaker): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-sm-6 col-lg-6 mb-4 speaker-item <?php echo e($index >= 6 ? 'hidden' : ''); ?>">
                        <div class="speaker-item-inner">
                            <a href="<?php echo e(url('speakers', $Speaker->slug)); ?>" class="stretched-link"></a>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="si-pic">
                                        <img src="<?php echo e($Speaker->ImageUpload ? asset($Speaker->ImageUpload->filename) : asset('path/to/default/image.png')); ?>" alt="<?php echo e($Speaker->{'Title_'.$Locale}); ?>">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="si-text">
                                        <div class="si-title">
                                            <h4><?php echo $Speaker->{'Title_'.$Locale}; ?></h4>
                                            <span><?php echo e($Speaker->{'body_'.$Locale}); ?></span>
                                        </div>
                                        <div class="si-social">
                                            <a href="#"><i class="fa fa-instagram"></i></a>
                                            <a href="#"><i class="fa fa-facebook"></i></a>
                                            <a href="#"><i class="fa fa-twitter"></i></a>
                                            <a href="#"><i class="fa fa-linkedin"></i></a>
                                        </div>
                                        <p><?php echo $Speaker->{'description_'.$Locale}; ?></p>
                                        <div class="collection-list-12 w-dyn-items">
                                            <div class="si-tag-wrapper">
                                                <?php
                                                    // Pisahkan string 'tag' menjadi array berdasarkan koma
                                                    $tags = explode(',', $Speaker->tag);
                                                ?>
                                                <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="si-tag-2">
                                                        <?php echo e(trim($tag)); ?> <!-- Tampilkan setiap tag, hapus spasi ekstra -->
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p>Tidak ada data pembicara.</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="load-more text-center mt-6">
            <a href="#" id="loadMore" class="primary-btn">Lihat Lebih Banyak</a>
        </div>
    </section>
    <!-- Speaker Section End -->


    <?php echo $__env->make('partials.newsletter', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.contact', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/muhajir/Documents/idspeakers/Evenio/resources/views/Pages/Speakers/index.blade.php ENDPATH**/ ?>