<?php $__env->startSection('Dashboard'); ?>
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item"><a href="<?php echo e(route('Settings.index')); ?>"><?php echo e(__('Options')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e(__('Add Option')); ?></li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fas fa-plus"></i> <?php echo e(__('Add Option')); ?></h3>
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
        <p class="hint-text mb-4"><?php echo e(__('Use option(\'key\') in views to get the value. Key must be unique. For image options (e.g. key ending with "Image"), you can upload a file—value will be the image URL.')); ?></p>
        <form action="<?php echo e(route('Settings.store')); ?>" method="POST" role="form" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
          <div class="form-group">
            <label for="key"><?php echo e(__('Key')); ?> <span class="text-danger">*</span></label>
            <input type="text" class="form-control <?php $__errorArgs = ['key'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="key" name="key" value="<?php echo e(old('key')); ?>" required placeholder="e.g. HeroImage, WhatsApp">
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
          <div class="form-group">
            <label><?php echo e(__('Or upload image')); ?></label>
            <input type="file" class="form-control-file" name="image_upload" accept="image/*">
            <small class="form-text text-muted"><?php echo e(__('If you upload an image, the value will be set to the uploaded file path (e.g. for image-type keys).')); ?></small>
          </div>
          <div class="form-group">
            <label for="value"><?php echo e(__('Value')); ?> <span class="text-danger">*</span></label>
            <textarea class="form-control <?php $__errorArgs = ['value'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="value" name="value" rows="4" placeholder="URL, text, or JSON. Leave empty if uploading image above."><?php echo e(old('value')); ?></textarea>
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
            <button type="submit" class="btn btn-success btn-tag-rounded"><?php echo e(__('Create')); ?></button>
            <a href="<?php echo e(route('Settings.index')); ?>" class="btn btn-default btn-tag-rounded"><?php echo e(__('Cancel')); ?></a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/Settings/create.blade.php ENDPATH**/ ?>