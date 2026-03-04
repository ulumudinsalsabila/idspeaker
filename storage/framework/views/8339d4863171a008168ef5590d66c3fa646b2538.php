<?php
  $paginator = $paginator ?? null;
  $routeName = $routeName ?? null;
  $perPageOptions = $perPageOptions ?? [10, 25, 50, 100];
  $perPage = $perPage ?? 10;
?>
<?php if($paginator): ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
  <div class="d-flex align-items-center gap-2">
    <?php if($routeName): ?>
    <label class="mb-0 text-nowrap"><?php echo e(__('Per page')); ?>:</label>
    <form method="GET" action="<?php echo e(route($routeName)); ?>" class="d-inline" id="per-page-form">
      <?php $__currentLoopData = request()->except(['page', 'per_page']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(is_array($val)): ?>
          <?php $__currentLoopData = $val; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <input type="hidden" name="<?php echo e($key); ?>[]" value="<?php echo e($v); ?>">
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
          <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($val); ?>">
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <input type="hidden" name="page" value="1">
      <select name="per_page" class="form-control form-control-sm d-inline-block" style="width: auto;" onchange="this.form.submit()">
        <?php $__currentLoopData = $perPageOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($opt); ?>" <?php echo e($perPage == $opt ? 'selected' : ''); ?>><?php echo e($opt); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </form>
    <?php endif; ?>
    <span class="text-muted small">
      <?php echo e(__('Showing')); ?> <?php echo e($paginator->firstItem() ?? 0); ?>–<?php echo e($paginator->lastItem() ?? 0); ?> <?php echo e(__('of')); ?> <?php echo e($paginator->total()); ?>

    </span>
  </div>
  <div class="pagination-wrap">
    <?php echo e($paginator->withQueryString()->links('vendor.pagination.bootstrap-4')); ?>

  </div>
</div>
<?php endif; ?>
<?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/partials/pagination.blade.php ENDPATH**/ ?>