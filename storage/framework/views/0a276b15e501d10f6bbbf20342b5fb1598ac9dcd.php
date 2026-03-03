<?php $__env->startSection('content'); ?>
<!-- ===================================== Content Start =========================================== -->
<span class="display-zero" hidden><?php echo e($Locale = LaravelLocalization::getCurrentLocale()); ?></span>
<!-- ========================================= content ================================================= -->




<div class="container">
    <!-- Back Button -->
    <div class="back-button">
        <a href="<?php echo e(url()->previous()); ?>">
            <!-- <i class="fas fa-arrow-left"></i> Back -->
        </a>
    </div>


    <div class="row">
        <div class="col-12">
            <div class="card profile-card" style="background: url('https://cdn.prod.website-files.com/6350fb37e2d185647cd723a2/64a18415a9833a36d27f63e7_sh-img%20default.png') no-repeat center top/100% 50%; position: relative; padding-top: 100px;">
                <img src="<?php echo e($Speaker->ImageUpload ? asset($Speaker->ImageUpload->filename) : asset('path/to/default/image.png')); ?>" alt="<?php echo e($Speaker->{'Title_'.$Locale}); ?>" class="profile-img" style="position: absolute; top: 50%; left: 20px; transform: translateY(-50%); z-index: 2; border-radius: 50%; width: 150px; height: 150px; object-fit: cover; border: 5px solid white;">
                <h2 style="margin-left: 180px; margin-top: 120px;"><?php echo $Speaker->{'Title_'.$Locale}; ?></h2>
                <p style="margin-left: 180px;"><?php echo e($Speaker->{'body_'.$Locale}); ?></p>
                <div class="si-social" style="margin-top: 30px;">
                    <a href="#"><i class="fa fa-instagram"></i></a>
                    <a href="#"><i class="fa fa-facebook"></i></a>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                    <a href="#"><i class="fa fa-linkedin"></i></a>
                    <button href="#" class="site-btn speaker1">Hire me</button>

                </div>
            </div>
        </div>
    </div>


    <!-- Full-width Profile Card -->
    <!-- <div class="row">
        <div class="col-12">
            <div class="card profile-card">
                <img src="<?php echo e($Speaker->ImageUpload ? asset($Speaker->ImageUpload->filename) : asset('path/to/default/image.png')); ?>" alt="<?php echo e($Speaker->{'Title_'.$Locale}); ?>" class="profile-img">
                <h2><?php echo $Speaker->{'Title_'.$Locale}; ?></h2>
                <p><?php echo e($Speaker->{'body_'.$Locale}); ?></p>
                <div class="col-lg-12 text-center">
                    <button type="submit" class="site-btn speaker1">Hire me</button>
                </div>
                <div class="si-social">
                    <a href="#"><i class="fa fa-instagram"></i></a>
                    <a href="#"><i class="fa fa-facebook"></i></a>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                    <a href="#"><i class="fa fa-linkedin"></i></a>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Main Content -->


    


    <div class="row">
        <!-- Left Side (Main Cards) -->
        <div class="col-md-9">
            <!-- Topic Card -->
            <div class="card mb-4">
            <div class="card-body">

            <h2 class="card-title">Topik</h2>
                <div class="tags">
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

            <!-- Bio Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title">Bio</h2>
                    <p><?php echo $Speaker->{'description_'.$Locale}; ?></p>
                </div>
            </div>

            <!-- Event Image Card -->

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title">Poster Acara</h2>
                    <img src="https://via.placeholder.com/300" alt="Event Image" class="event-img">
                </div>
            </div>
        </div>

        <!-- Right Side (Small Cards) -->
        <div class="col-md-3">
            <h5>Rekomendasi Lainnya</h5>
            <div class="recommendations">
                <?php for($i = 0; $i < 4; $i++): ?>
                    <div class="small-card">
                        <img src="<?php echo e($Speaker->ImageUpload ? asset($Speaker->ImageUpload->filename) : asset('path/to/default/image.png')); ?>" alt="<?php echo e($Speaker->{'Title_'.$Locale}); ?>" class="profile-img">
                        <h2><?php echo $Speaker->{'Title_'.$Locale}; ?></h2>
                        <p><?php echo e($Speaker->{'body_'.$Locale}); ?></p>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Data/Kerja/IDSpeakerNew/idspeakers/Evenio/resources/views/Pages/Speakers/show.blade.php ENDPATH**/ ?>