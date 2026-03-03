<?php $__env->startSection('Dashboard'); ?>
<!-- START PAGE CONTENT -->
<div class="content">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item"><a href="<?php echo e(route('SpeakerControllers.index')); ?>"><?php echo e(__('Speakers')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e(__('Edit')); ?> <?php echo e($Speaker->speaker_name); ?></li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fab fa-speaker-deck"></i> <?php echo e(__('Edit')); ?> <?php echo e($Speaker->speaker_name); ?></h3>
              </div>
            </div>
            <!-- END card -->
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- END PAGE COVER -->

  <!-- START CONTAINER FLUID -->
  <div class="container-fluid container-fixed-lg">
    <!-- START card -->
    <div class="row">
      <div class="col-lg-6">
        <!-- START card -->
        <div class="card card-default">
          <div class="card-header">
            <div class="card-title">
             <?php echo e(__('Edit')); ?>  <?php echo e($Speaker->speaker_name); ?>

            </div>
          </div>

          <?php if($errors->any()): ?>
          <div class="pgn-wrapper top-inline" data-position="top">
            <div class="pgn push-on-sidebar-open pgn-bar">
              <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span><span class="sr-only"><?php echo e(__('Close')); ?></span></button>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo e($error); ?>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
            </div>
          </div>
          <?php endif; ?>

          <div class="card-body">
            <form action="<?php echo e(route('SpeakerControllers.update', $Speaker->slug)); ?>" method="POST" role="form" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
              <?php echo method_field('PATCH'); ?>

              <h5 class="text-muted mb-3"><?php echo e(__('Profil Dasar')); ?></h5>
              <div class="form-group form-group-default required">
                <label for="speaker_name"><?php echo e(__('Nama Speaker')); ?></label>
                <input type="text" class="form-control <?php $__errorArgs = ['speaker_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required placeholder="Contoh: Dr. John Doe" id="speaker_name" name="speaker_name" value="<?php echo e(old('speaker_name', $Speaker->speaker_name)); ?>">
                <?php $__errorArgs = ['speaker_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="form-group form-group-default">
                <label for="email"><?php echo e(__('Email')); ?></label>
                <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="email@contoh.com" id="email" name="email" value="<?php echo e(old('email', $Speaker->email)); ?>">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="form-group form-group-default">
                <label for="phone"><?php echo e(__('No. Telepon / WhatsApp')); ?></label>
                <input type="text" class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="08xxxxxxxxxx" id="phone" name="phone" value="<?php echo e(old('phone', $Speaker->phone)); ?>">
                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="form-group form-group-default required">
                <label for="profession"><?php echo e(__('Profesi')); ?></label>
                <input type="text" class="form-control <?php $__errorArgs = ['profession'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required placeholder="Contoh: Motivator, Coach, Trainer" id="profession" name="profession" value="<?php echo e(old('profession', $Speaker->profession)); ?>">
                <?php $__errorArgs = ['profession'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="form-group form-group-default">
                <label for="short_bio"><?php echo e(__('Tagline / Slogan')); ?></label>
                <input type="text" class="form-control <?php $__errorArgs = ['short_bio'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Satu kalimat singkat tentang speaker" id="short_bio" name="short_bio" value="<?php echo e(old('short_bio', $Speaker->short_bio)); ?>">
                <?php $__errorArgs = ['short_bio'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="location"><?php echo e(__('Kota / Domisili')); ?></label>
                    <input type="text" class="form-control" name="location" id="location" value="<?php echo e(old('location', $Speaker->location)); ?>">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="experience_years"><?php echo e(__('Pengalaman (tahun)')); ?></label>
                    <input type="text" class="form-control" name="experience_years" id="experience_years" value="<?php echo e(old('experience_years', $Speaker->experience_years)); ?>">
                  </div>
                </div>
              </div>
              <div class="form-group form-group-default">
                <label for="description"><?php echo e(__('Deskripsi / Bio Lengkap')); ?></label>
                <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="4" placeholder="Ceritakan pengalaman, keahlian, dan pencapaian speaker..." id="description" name="description"><?php echo e(old('description', $Speaker->description)); ?></textarea>
                <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>

              <h5 class="text-muted mb-3 mt-4"><?php echo e(__('Media Sosial & Web')); ?></h5>
              <div class="form-group form-group-default">
                <label for="instagram"><?php echo e(__('Instagram')); ?></label>
                <input type="text" class="form-control <?php $__errorArgs = ['instagram'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="username atau link" id="instagram" name="instagram" value="<?php echo e(old('instagram', $Speaker->instagram)); ?>">
                <?php $__errorArgs = ['instagram'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="form-group form-group-default">
                <label for="facebook"><?php echo e(__('Facebook')); ?></label>
                <input type="text" class="form-control <?php $__errorArgs = ['facebook'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="username atau link" id="facebook" name="facebook" value="<?php echo e(old('facebook', $Speaker->facebook)); ?>">
                <?php $__errorArgs = ['facebook'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="form-group form-group-default">
                <label for="twitter"><?php echo e(__('Twitter / X')); ?></label>
                <input type="text" class="form-control <?php $__errorArgs = ['twitter'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="username atau link" id="twitter" name="twitter" value="<?php echo e(old('twitter', $Speaker->twitter)); ?>">
                <?php $__errorArgs = ['twitter'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="form-group form-group-default">
                <label for="linkedin"><?php echo e(__('LinkedIn')); ?></label>
                <input type="text" class="form-control <?php $__errorArgs = ['linkedin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="username atau link" id="linkedin" name="linkedin" value="<?php echo e(old('linkedin', $Speaker->linkedin)); ?>">
                <?php $__errorArgs = ['linkedin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="form-group form-group-default">
                <label for="website"><?php echo e(__('Website')); ?></label>
                <input type="url" class="form-control <?php $__errorArgs = ['website'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="https://..." id="website" name="website" value="<?php echo e(old('website', $Speaker->website)); ?>">
                <?php $__errorArgs = ['website'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>

              <h5 class="text-muted mb-3 mt-4"><?php echo e(__('Topik / Bidang Keahlian')); ?></h5>
              <p class="text-muted small mb-2"><?php echo e(__('Pilih topik yang sesuai. Satu speaker bisa memiliki banyak topik.')); ?></p>
              <?php if(isset($topics) && $topics->isNotEmpty()): ?>
                <?php $selectedTopicIds = old('topic_ids', $Speaker->topics->pluck('topic_id')->toArray()); ?>
                <?php $__currentLoopData = $topics->groupBy('category_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryId => $categoryTopics): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php $categoryName = $categoryTopics->first()->category->category_name ?? __('Lainnya'); ?>
                  <div class="mb-3">
                    <strong class="d-block text-muted mb-2"><?php echo e($categoryName); ?></strong>
                    <div class="row">
                      <?php $__currentLoopData = $categoryTopics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-6 col-lg-4">
                          <label class="checkbox-inline checkbox-styled mt-1">
                            <input type="checkbox" name="topic_ids[]" value="<?php echo e($topic->topic_id); ?>" <?php echo e(in_array($topic->topic_id, $selectedTopicIds) ? 'checked' : ''); ?>>
                            <span><?php echo e($topic->topic_name); ?></span>
                          </label>
                        </div>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                  </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <?php else: ?>
                <p class="text-muted mb-0"><?php echo e(__('Belum ada topik.')); ?> <a href="<?php echo e(route('TopicControllers.index')); ?>"><?php echo e(__('Tambah topik di menu Topic.')); ?></a></p>
              <?php endif; ?>

              <h5 class="text-muted mb-3 mt-4"><?php echo e(__('Harga & Lainnya')); ?></h5>
              <div class="form-group form-group-default">
                <label for="base_price"><?php echo e(__('Harga Dasar (Fee)')); ?></label>
                <input type="text" class="form-control <?php $__errorArgs = ['base_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Contoh: 5000000" id="base_price" name="base_price" value="<?php echo e(old('base_price', $Speaker->base_price)); ?>">
                <?php $__errorArgs = ['base_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>

              <div class="form-group form-group-default">
                <label for="img_speaker"><?php echo e(__('Ganti foto (opsional)')); ?></label>
                <input type="file" class="form-control" id="img_speaker" name="img_speaker" accept=".jpeg,.jpg,.png,.gif">
                <small class="text-muted"><?php echo e(__('Kosongkan jika tidak ingin mengubah foto.')); ?></small>
                <?php $__errorArgs = ['img_speaker'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="alert alert-danger mt-2"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="form-group form-group-default">
                <label for="cv_file"><?php echo e(__('Ganti CV (opsional)')); ?></label>
                <?php if($Speaker->cv_path): ?>
                  <p class="small text-muted mb-1">CV saat ini: <a href="<?php echo e(asset($Speaker->cv_path)); ?>" target="_blank"><?php echo e(basename($Speaker->cv_path)); ?></a></p>
                <?php endif; ?>
                <input type="file" class="form-control" id="cv_file" name="cv_file" accept=".pdf,.doc,.docx">
                <?php $__errorArgs = ['cv_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>

              <button class="btn btn-success btn-cons btn-animated from-left fa fa-save pull-right mb-3" type="submit">
                <span><?php echo e(__('Save Speaker')); ?></span>
              </button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card card-default">
          <div class="card-header">
            <div class="card-title"><?php echo e(__('Foto Speaker')); ?></div>
          </div>
          <div class="card-body">
            <?php if($Speaker->img_speaker): ?>
              <p class="text-muted small"><?php echo e(__('Foto saat ini:')); ?></p>
              <img src="<?php echo e(asset($Speaker->img_speaker)); ?>" alt="<?php echo e($Speaker->speaker_name); ?>" class="img-fluid rounded" style="max-height: 180px;">
            <?php else: ?>
              <p class="text-muted small"><?php echo e(__('Belum ada foto.')); ?></p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <!-- END card -->
  </div>
  <!-- END CONTAINER FLUID -->
</div>
<!-- END PAGE CONTENT -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/SpeakerControllers/edit.blade.php ENDPATH**/ ?>