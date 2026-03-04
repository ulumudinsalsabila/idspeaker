<?php $__env->startSection('Dashboard'); ?>
<?php
  $isEdit = isset($Speaker) && $Speaker;
  $speaker = $Speaker ?? null;
?>
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item"><a href="<?php echo e(route('SpeakerControllers.index')); ?>"><?php echo e(__('Speakers')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e($isEdit ? __('Edit') . ': ' . $speaker->speaker_name : __('Tambah Speaker')); ?></li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fab fa-speaker-deck"></i> <?php echo e($isEdit ? __('Edit Speaker') : __('Tambah Speaker Baru')); ?></h3>
                <p class="text-muted mb-0"><?php echo e($isEdit ? __('Perbarui data speaker di bawah.') : __('Isi data di bawah. Field bertanda * wajib diisi.')); ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid container-fixed-lg">
    <?php if($errors->any()): ?>
    <div class="alert alert-danger alert-dismissible fade show">
      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span></button>
      <ul class="mb-0">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li><?php echo e($error); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
    </div>
    <?php endif; ?>

    <form action="<?php echo e($isEdit ? route('SpeakerControllers.update', $speaker->slug) : route('SpeakerControllers.store')); ?>" method="POST" enctype="multipart/form-data" id="speaker-form">
      <?php echo csrf_field(); ?>
      <?php if($isEdit): ?> <?php echo method_field('PATCH'); ?> <?php endif; ?>
      <input type="hidden" name="user_id" value="<?php echo e(Auth::user()->user_id); ?>">

      <div class="row">
        <!-- Kolom kiri: Foto & CV -->
        <div class="col-lg-4 col-md-12">
          <div class="card card-default mb-3">
            <div class="card-header">
              <div class="card-title"><?php echo e(__('Foto & Dokumen')); ?></div>
            </div>
            <div class="card-body">
              <?php if($isEdit && $speaker->img_speaker): ?>
                <p class="text-muted small mb-2"><?php echo e(__('Foto saat ini:')); ?></p>
                <img src="<?php echo e(asset($speaker->img_speaker)); ?>" alt="<?php echo e($speaker->speaker_name); ?>" class="img-fluid rounded mb-3" style="max-height: 140px;">
              <?php endif; ?>
              <div class="form-group">
                <label for="img_speaker"><?php echo e($isEdit ? __('Ganti foto') : __('Foto Profil')); ?> <small class="text-muted">(opsional)</small></label>
                <input type="file" class="form-control" id="img_speaker" name="img_speaker" accept=".jpeg,.jpg,.png,.gif">
                <small class="text-muted">JPG, PNG atau GIF. <?php echo e($isEdit ? __('Kosongkan jika tidak mengubah.') : 'Max 5MB.'); ?></small>
                <?php $__errorArgs = ['img_speaker'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <hr>
              <?php if($isEdit && $speaker->cv_path): ?>
                <p class="small text-muted mb-1"><?php echo e(__('CV saat ini:')); ?> <a href="<?php echo e(asset($speaker->cv_path)); ?>" target="_blank"><?php echo e(basename($speaker->cv_path)); ?></a></p>
              <?php endif; ?>
              <div class="form-group mb-0">
                <label for="cv_file"><?php echo e($isEdit ? __('Ganti CV') : __('Upload CV / Resume')); ?> <small class="text-muted">(opsional)</small></label>
                <input type="file" class="form-control" id="cv_file" name="cv_file" accept=".pdf,.doc,.docx">
                <small class="text-muted">PDF, DOC atau DOCX.</small>
                <?php $__errorArgs = ['cv_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Kolom kanan: Form utama -->
        <div class="col-lg-8 col-md-12">
          <!-- Profil Dasar -->
          <div class="card card-default mb-3">
            <div class="card-header">
              <div class="card-title"><?php echo e(__('Profil Dasar')); ?></div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group form-group-default required">
                    <label for="speaker_name"><?php echo e(__('Nama Lengkap')); ?> *</label>
                    <input type="text" class="form-control <?php $__errorArgs = ['speaker_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required name="speaker_name" id="speaker_name" placeholder="Contoh: Dr. John Doe" value="<?php echo e(old('speaker_name', $speaker->speaker_name ?? '')); ?>">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default required">
                    <label for="profession"><?php echo e(__('Profesi')); ?> *</label>
                    <input type="text" class="form-control <?php $__errorArgs = ['profession'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required name="profession" id="profession" placeholder="Contoh: Motivator, Coach" value="<?php echo e(old('profession', $speaker->profession ?? '')); ?>">
                  </div>
                </div>
              </div>
              <div class="form-group form-group-default">
                <label for="short_bio"><?php echo e(__('Tagline / Slogan')); ?></label>
                <input type="text" class="form-control" name="short_bio" id="short_bio" placeholder="Satu kalimat singkat tentang speaker" value="<?php echo e(old('short_bio', $speaker->short_bio ?? '')); ?>">
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="location"><?php echo e(__('Kota / Domisili')); ?></label>
                    <input type="text" class="form-control" name="location" id="location" placeholder="Contoh: Jakarta" value="<?php echo e(old('location', $speaker->location ?? '')); ?>">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="experience_years"><?php echo e(__('Pengalaman (tahun)')); ?></label>
                    <input type="text" class="form-control" name="experience_years" id="experience_years" placeholder="Contoh: 10+ atau 5 tahun" value="<?php echo e(old('experience_years', $speaker->experience_years ?? '')); ?>">
                  </div>
                </div>
              </div>
              <div class="form-group form-group-default">
                <label for="description"><?php echo e(__('Bio / Deskripsi Lengkap')); ?></label>
                <textarea class="form-control" name="description" id="description" rows="4" placeholder="Pengalaman, keahlian, pencapaian..."><?php echo e(old('description', $speaker->description ?? '')); ?></textarea>
              </div>
            </div>
          </div>

          <!-- Kontak -->
          <div class="card card-default mb-3">
            <div class="card-header">
              <div class="card-title"><?php echo e(__('Kontak')); ?></div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group form-group-default">
                    <label for="email"><?php echo e(__('Email')); ?></label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="email@contoh.com" value="<?php echo e(old('email', $speaker->email ?? '')); ?>">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group form-group-default">
                    <label for="phone"><?php echo e(__('Telepon / WA')); ?></label>
                    <input type="text" class="form-control" name="phone" id="phone" placeholder="08xxxxxxxxxx" value="<?php echo e(old('phone', $speaker->phone ?? '')); ?>">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group form-group-default">
                    <label for="website"><?php echo e(__('Website')); ?></label>
                    <input type="url" class="form-control" name="website" id="website" placeholder="https://..." value="<?php echo e(old('website', $speaker->website ?? '')); ?>">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Media Sosial -->
          <div class="card card-default mb-3">
            <div class="card-header">
              <div class="card-title"><?php echo e(__('Media Sosial')); ?></div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="instagram"><?php echo e(__('Instagram')); ?></label>
                    <input type="text" class="form-control" name="instagram" id="instagram" placeholder="username atau link" value="<?php echo e(old('instagram', $speaker->instagram ?? '')); ?>">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="facebook"><?php echo e(__('Facebook')); ?></label>
                    <input type="text" class="form-control" name="facebook" id="facebook" placeholder="username atau link" value="<?php echo e(old('facebook', $speaker->facebook ?? '')); ?>">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="twitter"><?php echo e(__('Twitter / X')); ?></label>
                    <input type="text" class="form-control" name="twitter" id="twitter" placeholder="username atau link" value="<?php echo e(old('twitter', $speaker->twitter ?? '')); ?>">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="linkedin"><?php echo e(__('LinkedIn')); ?></label>
                    <input type="text" class="form-control" name="linkedin" id="linkedin" placeholder="username atau link" value="<?php echo e(old('linkedin', $speaker->linkedin ?? '')); ?>">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="youtube"><?php echo e(__('YouTube')); ?></label>
                    <input type="text" class="form-control" name="youtube" id="youtube" placeholder="channel atau link" value="<?php echo e(old('youtube', $speaker->youtube ?? '')); ?>">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Topik / Bidang Keahlian -->
          <div class="card card-default mb-3">
            <div class="card-header">
              <div class="card-title"><?php echo e(__('Topik / Bidang Keahlian')); ?></div>
            </div>
            <div class="card-body">
              <p class="text-muted small mb-3"><?php echo e(__('Pilih topik yang sesuai dengan keahlian speaker. Satu speaker bisa memiliki banyak topik.')); ?></p>
              <?php if(isset($topics) && $topics->isNotEmpty()): ?>
                <?php $selectedTopicIds = old('topic_ids', $speaker ? $speaker->topics->pluck('topic_id')->toArray() : []); ?>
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
            </div>
          </div>

          <!-- Harga -->
          <div class="card card-default mb-3">
            <div class="card-header">
              <div class="card-title"><?php echo e(__('Harga & Fee')); ?></div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="base_price"><?php echo e(__('Harga Dasar (Fee)')); ?></label>
                    <?php
                      $basePriceRaw = old('base_price', $speaker->base_price ?? '');
                      $basePriceFormatted = $basePriceRaw !== '' && $basePriceRaw !== null ? 'Rp ' . number_format((int) preg_replace('/\D/', '', $basePriceRaw), 0, ',', '.') : '';
                    ?>
                    <input type="text" class="form-control input-nominal" name="base_price" id="base_price" placeholder="Contoh: 5.000.000" value="<?php echo e($basePriceFormatted); ?>" autocomplete="off">
                    <small class="text-muted"><?php echo e(__('Format: Rp 5.000.000')); ?></small>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="mb-4">
            <button type="submit" class="btn btn-success btn-lg">
              <i class="fa fa-save"></i> <?php echo e($isEdit ? __('Perbarui Speaker') : __('Simpan Speaker')); ?>

            </button>
            <a href="<?php echo e(route('SpeakerControllers.index')); ?>" class="btn btn-default btn-lg"><?php echo e(__('Batal')); ?></a>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
<script>
(function() {
  function initBasePriceFormat() {
    var el = document.getElementById('base_price');
    if (!el) return;
    function formatNominal() {
      var v = el.value.replace(/\D/g, '');
      if (v === '') { el.value = ''; return; }
      var n = parseInt(v, 10);
      if (isNaN(n)) { el.value = ''; return; }
      el.value = 'Rp ' + n.toLocaleString('id-ID');
    }
    el.addEventListener('blur', formatNominal);
    el.addEventListener('keyup', function() {
      var v = el.value;
      if (v === '' || /^[\d\s.,Rp]+$/.test(v)) return;
      el.value = v.replace(/\D/g, '');
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initBasePriceFormat);
  } else {
    initBasePriceFormat();
  }
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/SpeakerControllers/form.blade.php ENDPATH**/ ?>