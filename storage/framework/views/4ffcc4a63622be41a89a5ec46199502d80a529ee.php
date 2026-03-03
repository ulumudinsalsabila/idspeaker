<?php
    use Illuminate\Support\Facades\Crypt;
?>

<?php if($speakers->count()): ?>
    <?php $__currentLoopData = $speakers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $speaker): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-sm-6 col-lg-6 mb-4 speaker-item <?php echo e($index >= 6 ? 'hidden' : ''); ?>">
        <div class="speaker-item-inner">
            <div class="row">
                <div class="col-lg-6">
                    <div class="si-pic">
                        <img src="<?php echo e($speaker->img_speaker ? asset($speaker->img_speaker) : asset('images/6207bf1db095b5ed03009757b35.jpg')); ?>">
                        <div class="profession"><?php echo e($speaker->profession); ?></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="si-text">
                        <div class="si-title">
                            <h4><?php echo $speaker->speaker_name; ?></h4>
                            <span><?php if($speaker->role_name == 'Personal'): ?> Personal <?php else: ?> <?php echo e($speaker->under); ?> <?php endif; ?></span>
                        </div>
                        <div class="collection-list-12 w-dyn-items">
                            <div class="si-tag-wrapper">
                                <?php
                                    // Pisahkan string 'tag' menjadi array berdasarkan koma
                                    $tags = explode(',', $speaker->topic_names);
                                    // Hitung jumlah tag
                                    $totalTags = count($tags);
                                ?>

                                <?php if($totalTags > 0 && current($tags) != ''): ?>
                                    <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($key < 2): ?> <!-- Tampilkan hanya 2 tag pertama -->
                                            <div class="si-tag-2">
                                                <?php echo e(trim($tag)); ?> <!-- Tampilkan setiap tag, hapus spasi ekstra -->
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    <?php if($totalTags > 2): ?>
                                        <!-- Tampilkan badge jika ada lebih dari 2 tag -->
                                        <div class="si-tag-2">
                                            +<?php echo e($totalTags - 2); ?> topik lainnya
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="desc-speaker"><p><?php echo $speaker->description; ?></p></div>
                        <div class="btn-actions">
                            <?php 
                                $priority = request()->query('priority');
                                $session = request()->query('session');
                                $params = '';

                                if(!is_null($priority) && !is_null($session)) {
                                    $params = http_build_query([
                                        'priority' => $priority, 
                                        'session' => $session, 
                                        'update' => $eventId ?? 0
                                    ]);
                                }
                            ?>
                            <a class="btn btn-solid" href="<?php echo e(url('speakers', $speaker->slug) . '?' . $params); ?>">Lihat Profil</a>
                            <button class="btn btn-line reservasi-btn" 
                                data-target="<?php echo e($eventId > 0 ? route('user.update-reservation', ['eventId' => Crypt::Encrypt($eventId)]) : url('/event-planner')); ?>"
                                data-speaker-id="<?php echo e($speaker->speaker_id); ?>" 
                                data-speaker-name="<?php echo e($speaker->speaker_name); ?>" 
                                data-speaker-expertise="<?php echo e($speaker->topic_names); ?>" 
                                data-speaker-company="<?php echo e($speaker->under); ?>" 
                                data-speaker-price="<?php echo e($speaker->base_price); ?>">
                                Reservasi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php else: ?>
    <p class="text-center" style="margin-top: 2em;">Data pembicara tidak ditemukan</p>
<?php endif; ?><?php /**PATH /Volumes/Data/Kerja/IDSpeakerNew/idspeakers/Evenio/resources/views/Pages/Speakers/speaker-list.blade.php ENDPATH**/ ?>