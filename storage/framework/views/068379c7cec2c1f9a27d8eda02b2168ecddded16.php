<?php
    use Carbon\Carbon;
?>
<?php if($programPackages->count()): ?>
    <?php $__currentLoopData = $programPackages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $programPackage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="paket-box">
            <div class="paket-content">
                <div class="preview-container-poster mr-4 mb-3" id="previewContainer">
                    <img id="previewImagePoster" 
                        src="<?php echo e($programPackage['event_poster'] ? asset('assets/images/event-poster/' . $programPackage['event_poster']) : ''); ?>" 
                        alt="Preview Poster" 
                        class="preview-image-poster" 
                        style="display: <?php echo e(isset($programPackage['event_poster']) ? 'block' : 'none'); ?>;">
                    <div id="placeholderText" 
                        class="placeholder-text" 
                        style="display: <?php echo e(isset($programPackage['event_poster']) ? 'none' : 'flex'); ?>;">
                        Belum ada poster acara
                    </div>
                </div>
                
                <div class="paket-header">
                    <h3><?php echo e($programPackage['event_name']); ?></h3>
                    <h5 class="company"><?php echo e($programPackage['organizer']); ?></h5>
                    <p class="summary">
                        <?php echo e($programPackage['event_category_name']); ?>

                        <i class="fa fa-circle dot-separator"></i>
                        <?php echo e($programPackage['summary_schedule']); ?> sesi
                        <i class="fa fa-circle dot-separator"></i>
                        <?php echo e($programPackage['summary_days']); ?> hari
                        <i class="fa fa-circle dot-separator"></i>
                        <?php echo e($programPackage['summary_type']); ?>

                    </p>
                    <p class="package-desc"><?php echo e($programPackage['description']); ?></p>
                </div>

                <div class="price-box">
                    <h3>Rp <?php echo e(number_format($programPackage['price'], 0, ',', '.')); ?>,-</h3>
                </div>
            </div>

            <div class="tab-menu">
                <ul>
                    <li><a href="#" class="tab-link" data-tab="jadwal-<?php echo e($counter); ?>">Jadwal</a></li>
                    <li><a href="#" class="tab-link" data-tab="ketentuan-<?php echo e($counter); ?>">Ketentuan</a></li>
                    <li>
                        <button type="button" class="btn btn-solid choose-package" 
                            data-event-id="<?php echo e($programPackage['event_id']); ?>"
                            data-url-draft="<?php echo e(route('event-planner.index')); ?>">Pilih Paket</button>
                    </li>
                </ul>
            </div>

            <div class="tab-content">
                <!-- Jadwal Tab -->
                <div id="jadwal-<?php echo e($counter); ?>" class="tab-pane" style="display: none;">
                    <div class="timeline">
                    <?php if(!empty($programPackage['schedules'])): ?>
                        <?php $__currentLoopData = $programPackage['schedules']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $indexSchedule => $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="timeline-session">
                            <h5>Sesi <?php echo e($indexSchedule+1); ?></h5>
                        </div>
                        <div class="timeline-middle <?php echo e($indexSchedule+1 < count($programPackage['schedules']) ? '' : 'last'); ?>">
                            <div class="timeline-circle"></div>
                        </div>
                        <div class="timeline-component timeline-content">
                            <div class="detail-event">
                                <p><i class="fa fa-comment" title="Nama Sesi"></i> &nbsp; <?php echo e($schedule['session_name']); ?></p>
                                <p>
                                    <i class="fa fa-hourglass" title="Lama Sesi"></i> &nbsp; 
                                    <?php
                                        $startTime = Carbon::parse($schedule['time_start']);
                                        $endTime = Carbon::parse($schedule['time_end']);

                                        $diff = $endTime->diff($startTime);
                                        $hours = $diff->h; 
                                        $minutes = $diff->i;
                                    ?>
                                    <?php echo e($hours); ?> jam <?php if($minutes > 0): ?> <?php echo e($minutes); ?> menit <?php endif; ?> 
                                    (<?php echo e($schedule['is_offline'] == true ? 'Offline' : 'Online'); ?>)
                                </p>
                                <?php if($schedule['is_offline']): ?> <p><i class="fa fa-map-marker" aria-hidden="true" title="Lokasi"></i> &nbsp; <?php echo e($schedule['address']); ?></p> <?php endif; ?>
                            </div>

                            <div class="speaker">                    
                                <p><i class="fa fa-user" title="Pembicara Utama"></i> &nbsp; <?php echo e($schedule['main_speaker']); ?></p>
                                <p><i class="fa fa-refresh" title="Pembicara Pengganti"></i> &nbsp; 
                                    <?php if(!empty($schedule['other_speakers'])): ?>
                                        <?php echo e($schedule['other_speakers']); ?>

                                    <?php else: ?> 
                                        -
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Ketentuan Paket Tab -->
            <div id="ketentuan-<?php echo e($counter); ?>" class="tab-pane" style="display: none;">
                <p>Dengan memesan paket ini, Anda dapat:</p>
                    
                <ul>
                    <li>menentukan tanggal dan waktu acara</li>
                    <li>mengubah lokasi acara dengan persetujuan pihak penyelenggara</li>
                </ul>
                </br>
                <p>
                    Harga paket program tertera hanya berlaku untuk biaya pembicara. Tidak termasuk biaya pelaksanaan acara 
                    (sewa lokasi, konsumsi acara, dll)
                    </br>
                    Setelah melakukan reservasi paket, pihak penyelenggara akan mereview reservasi Anda. Kami akan mengirimkan 
                    email pembayaran setelah pihak penyelenggara menyetujui reservasi Anda.
                </p>
            </div>
        </div>
        <?php $counter++ ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php else: ?>
    <p class="text-center" style="margin-top: 2em;">Data paket program tidak ditemukan</p>
<?php endif; ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Pages/PackageProgram/paket-list.blade.php ENDPATH**/ ?>