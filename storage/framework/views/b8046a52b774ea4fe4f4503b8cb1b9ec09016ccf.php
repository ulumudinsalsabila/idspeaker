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
                <img src="<?php echo e($speaker->img_speaker ? asset($speaker->img_speaker) : asset('images/6207bf1db095b5ed03009757b35.jpg')); ?>" alt="" class="profile-img" style="position: absolute; top: 50%; left: 20px; transform: translateY(-50%); z-index: 2; border-radius: 50%; width: 150px; height: 150px; object-fit: cover; border: 5px solid white;">
                <h2 class="detail-speaker-name"><?php echo $speaker->speaker_name; ?></h2>
                <p class="detail-profession"><?php echo e($speaker->profession); ?></p>
                <div class="row">
                    <div class="si-social col-sm-8">
                        <a href="https://<?php echo e($speaker->instagram); ?>" target="_blank"><i class="fa fa-instagram"></i></a>
                        <a href="https://<?php echo e($speaker->facebook); ?>" target="_blank"><i class="fa fa-facebook"></i></a>
                        <a href="https://<?php echo e($speaker->twitter); ?>" target="_blank"><i class="fa fa-twitter"></i></a>
                        <a href="https://<?php echo e($speaker->linkedin); ?>" target="_blank"><i class="fa fa-linkedin"></i></a>
                    </div>
                    <div class="si-reserve col-sm-4">
                        <button class="btn primary-btn reservasi-btn"
                            data-target="<?php echo e($eventId > 0 ? route('user.update-reservation', ['eventId' => Crypt::Encrypt($eventId)]) : url('/event-planner')); ?>"
                            data-speaker-id="<?php echo e($speaker->speaker_id); ?>" 
                            data-speaker-name="<?php echo e($speaker->speaker_name); ?>" 
                            data-speaker-expertise="<?php echo e($speaker->topic_names); ?>" 
                            data-speaker-company="<?php echo e($speaker->under); ?>" 
                            data-speaker-price="950000">Reservasi</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Left Side (Main Cards) -->
        <div class="col-md-9">
            <!-- Topic Card -->
            <div class="card mb-4">
            <div class="card-body">

            <h4 class="card-title">Topik Keahlian</h4>
                <div class="tags">
                    <div class="si-tag-wrapper">
                        <?php
                            // Pisahkan string 'tag' menjadi array berdasarkan koma
                            $tags = explode(',', $speaker->topic_names);
                            // Hitung jumlah tag
                            $totalTags = count($tags);
                        ?>

                        <?php if($totalTags > 0 && current($tags) != ''): ?>
                            <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="si-tag-profile">
                                    <?php echo e(trim($tag)); ?> <!-- Tampilkan setiap tag, hapus spasi ekstra -->
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?> 
                            <p>Belum ada topik keahlian</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            </div>

            <!-- Bio Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title">Tentang</h4>
                    <p><?php echo $speaker->description; ?></p>
                </div>
            </div>

            <!-- Bio Card -->
            <div class="card profile-package-program">
                <div class="card-body">
                    <h4 class="card-title">Paket Program</h4>
                    <?php
                        $packageTotal = count($packagePrograms);
                        $index = 1;
                    ?>
                    
                    <?php if(count($packagePrograms) > 0): ?>
                        <?php $__currentLoopData = $packagePrograms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $packageProgram): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($index >= $limitPackage+1): ?>
                                <?php break; ?>
                            <?php endif; ?>
                            <a href="<?php echo e(route('package-program', ['slug' => $packageProgram->event_name], false)); ?>" class="package-link">
                                <div class="preview-container-poster mr-4" id="previewContainer"> <!-- 120x140 smallest -->
                                    <img id="previewImagePoster" 
                                        src="<?php echo e($packageProgram->event_poster ? asset('assets/images/event-poster/' . $packageProgram->event_poster) : ''); ?>" 
                                        alt="Preview Poster" 
                                        class="preview-image-poster" 
                                        style="display: <?php echo e(isset($packageProgram->event_poster) ? 'block' : 'none'); ?>;">
                                    <div id="placeholderText" 
                                        class="placeholder-text" 
                                        style="display: <?php echo e(isset($packageProgram->event_poster) ? 'none' : 'flex'); ?>;">
                                        Belum ada poster acara
                                    </div>
                                </div>
                                <div class="package-item">
                                    <h5 class="package-title"><?php echo e($packageProgram->event_name); ?></h5>
                                    <p class="separator">
                                        <?php echo e($packageProgram->event_category_name); ?>

                                        <i class="fa fa-circle dot-separator"></i>
                                        <?php echo e($packageProgram->summary_type); ?>

                                        <i class="fa fa-circle dot-separator"></i>
                                        <?php echo e($packageProgram->summary_days); ?> hari
                                        <i class="fa fa-circle dot-separator"></i>
                                        <?php echo e($packageProgram->summary_schedule); ?> sesi
                                    </p>
                                    <p class="package-description">
                                        <?php echo e($packageProgram->description); ?>   
                                    </p>
                                </div>
                            </a>
                            <?php if($index < $packageTotal): ?> <hr> <?php else: ?> <?php endif; ?>
                            <?php $index++ ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <?php if($packageTotal > $limitPackage): ?> 
                            <div class="text-center">
                                <a href="<?php echo e(route('package-program.speaker', ['speakerName' => $speaker->speaker_name], false)); ?>" class="btn btn-other-package">Tampilkan semua <?php echo e($packageTotal); ?> paket program &nbsp; <i class="fa fa-chevron-right"></i></a> 
                            </div>
                        <?php endif; ?>
                    <?php else: ?> 
                        <p>Pembicara tidak memiliki paket program</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Event Image Card -->

            <!-- <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title">Poster Acara</h2>
                    <img src="https://via.placeholder.com/300" alt="Event Image" class="event-img">
                </div>
            </div> -->
        </div>

        <!-- Right Side (Small Cards) -->
        <div class="col-md-3" style="text-align: center;">
            <h5>Rekomendasi Lainnya</h5>
            <div class="recommendations">
                <?php $__currentLoopData = $randomSpeakers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $randSpeaker): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('speakers.show', ['slug' => $randSpeaker->slug])); ?>">
                        <div class="small-card">
                            <img src="<?php echo e($randSpeaker->img_speaker ? asset($randSpeaker->img_speaker) : asset('images/6207bf1db095b5ed03009757b35.jpg')); ?>" alt="" class="profile-img">
                            <h2><?php echo $randSpeaker->speaker_name; ?></h2>
                            <p><?php echo e($randSpeaker->profession); ?></p>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>

<?php echo $__env->make('Pages.Speakers.modal-speaker-session', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <script>
        $(document).ready(function() {
            initReservationButton();
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mantradx/idspeaker.com/resources/views/Pages/Speakers/show.blade.php ENDPATH**/ ?>