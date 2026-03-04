<?php $__env->startSection('Dashboard'); ?>
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item"><a href="<?php echo e(route('Testimonials.index')); ?>"><?php echo e(__('Testimonials')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e(__('Add Testimonial')); ?></li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fas fa-quote-right"></i> <?php echo e(__('Add Testimonial')); ?></h3>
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
        <?php if($errors->any()): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </div>
        <?php endif; ?>
        <form action="<?php echo e(route('Testimonials.store')); ?>" method="POST" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
          <div class="form-group">
            <label><?php echo e(__('Name')); ?> <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="<?php echo e(old('name')); ?>" required>
          </div>
          <div class="form-group">
            <label><?php echo e(__('Role')); ?></label>
            <input type="text" name="role" class="form-control" value="<?php echo e(old('role')); ?>" placeholder="<?php echo e(__('e.g. Pembicara')); ?>">
          </div>
          <div class="form-group">
            <label><?php echo e(__('Photo')); ?></label>
            <input type="file" name="photo" class="form-control-file" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
            <small class="form-text text-muted"><?php echo e(__('Optional. JPG, PNG, GIF or WebP, max 2 MB.')); ?></small>
            <?php $__errorArgs = ['photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback d-block"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>
          <div class="form-group">
            <label><?php echo e(__('Quote')); ?> <span class="text-danger">*</span></label>
            <textarea name="quote" class="form-control" rows="4" required><?php echo e(old('quote')); ?></textarea>
          </div>
          <button type="submit" class="btn btn-success"><?php echo e(__('Save')); ?></button>
          <a href="<?php echo e(route('Testimonials.index')); ?>" class="btn btn-default"><?php echo e(__('Cancel')); ?></a>
        </form>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/Testimonials/create.blade.php ENDPATH**/ ?>