<?php $__env->startSection('Dashboard'); ?>
<?php
  $displayValue = is_string($Option->value) ? $Option->value : json_encode($Option->value);
  $isImageOption = \Illuminate\Support\Str::endsWith($Option->key, 'Image') || in_array($Option->key, ['logo', 'SiteLogoWhite', 'Favicon', 'coverSettings', 'coversettings', 'coveruser', 'covernew', 'covermessage', 'coveradvertisement', 'coverinstagram'], true);
  $currentImageUrl = $isImageOption && is_string($Option->value) && (\Illuminate\Support\Str::startsWith($Option->value, 'http') || \Illuminate\Support\Str::startsWith($Option->value, 'uploads/') || \Illuminate\Support\Str::startsWith($Option->value, 'assets/') || \Illuminate\Support\Str::startsWith($Option->value, 'images/')) ? asset($Option->value) : null;
?>
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item"><a href="<?php echo e(route('Settings.index')); ?>"><?php echo e(__('Options')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e(__('Edit')); ?> <?php echo e($Option->key); ?></li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fas fa-edit"></i> <?php echo e(__('Edit Option')); ?>: <?php echo e($Option->key); ?></h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid bg-white px-4 pb-4">
    <div class="card card-transparent">
      <div class="card-body">
        <p class="hint-text mb-4"><?php echo e(__('Use option(\'key\') in views to get the value. For image options, upload a file or paste URL/path.')); ?></p>
        <form action="<?php echo e(route('Settings.update', $Option->id)); ?>" method="POST" role="form" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PATCH'); ?>
          <div class="form-group">
            <label for="key"><?php echo e(__('Key')); ?> <span class="text-danger">*</span></label>
            <input type="text" class="form-control <?php $__errorArgs = ['key'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="key" name="key" value="<?php echo e(old('key', $Option->key)); ?>" required>
            <?php $__errorArgs = ['key'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="invalid-feedback"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>
          <?php if($isImageOption): ?>
          <div class="form-group">
            <label><?php echo e(__('Upload image')); ?></label>
            <input type="file" class="form-control-file" name="image_upload" accept="image/*">
            <small class="form-text text-muted"><?php echo e(__('Leave empty to keep current value. Uploaded file will replace the value with its URL path.')); ?></small>
            <?php if($currentImageUrl): ?>
            <div class="mt-2">
              <span class="d-block small text-muted mb-1"><?php echo e(__('Current image')); ?>:</span>
              <img src="<?php echo e($currentImageUrl); ?>" alt="" class="img-thumbnail" style="max-height: 120px;" onerror="this.style.display='none'">
            </div>
            <?php endif; ?>
          </div>
          <?php endif; ?>
          <div class="form-group">
            <label for="value"><?php echo e(__('Value')); ?> <span class="text-danger">*</span></label>
            <textarea class="form-control <?php $__errorArgs = ['value'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="value" name="value" rows="4" required><?php echo e(old('value', $displayValue)); ?></textarea>
            <small class="form-text text-muted"><?php if($isImageOption): ?><?php echo e(__('URL or path of image. Filled automatically if you upload a file above.')); ?><?php else: ?><?php echo e(__('Text, URL, or JSON.')); ?><?php endif; ?></small>
            <?php $__errorArgs = ['value'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="invalid-feedback"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>
          <div class="form-group">
            <button type="submit" class="btn btn-success btn-tag-rounded"><?php echo e(__('Update')); ?></button>
            <a href="<?php echo e(route('Settings.index')); ?>" class="btn btn-default btn-tag-rounded"><?php echo e(__('Cancel')); ?></a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/Settings/edit.blade.php ENDPATH**/ ?>