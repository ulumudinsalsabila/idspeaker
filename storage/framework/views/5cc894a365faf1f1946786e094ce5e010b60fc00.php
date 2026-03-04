<?php $__env->startSection('Dashboard'); ?>
<?php if($message = Session::get('success')): ?>
<div class="pgn-wrapper" data-position="top-right">
  <div class="pgn push-on-sidebar-open pgn-flip">
    <div class="alert alert-success">
      <button type="button" class="close" data-dismiss="alert">
        <span aria-hidden="true">&times;</span>
        <span class="sr-only"><?php echo e(__('Close')); ?></span>
      </button>
      <span><?php echo e($message); ?></span>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if($message = Session::get('Delete')): ?>
<div class="pgn-wrapper" data-position="bottom-right">
  <div class="pgn push-on-sidebar-open pgn-flip">
    <div class="alert alert-danger">
      <button type="button" class="close" data-dismiss="alert">
        <span aria-hidden="true">&times;</span>
        <span class="sr-only"><?php echo e(__('Close')); ?></span>
      </button>
      <span><?php echo e($message); ?></span>
    </div>
  </div>
</div>
<?php endif; ?>

<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e(__('Options')); ?></li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3 class="d-flex justify-content-between align-items-center">
                  <span><i class="fas fa-cog"></i> <?php echo e(__('Site Options')); ?></span>
                  <a href="<?php echo e(route('Settings.create')); ?>" class="btn btn-success btn-tag-rounded"><?php echo e(__('Add Option')); ?></a>
                </h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid bg-white px-4 pb-4">
    <div class="card card-transparent">
      <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <h5 class="card-title mb-0"><?php echo e(__('Table Options')); ?></h5>
        <div style="min-width: 220px; max-width: 320px;">
          <input type="text" id="search-table" class="form-control" placeholder="<?php echo e(__('Search options')); ?>">
        </div>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0 w-100" id="tableWithSearch" style="table-layout: auto; width: 100%;">
            <thead>
              <tr>
                <th><?php echo e(__('No.')); ?></th>
                <th><?php echo e(__('Key')); ?></th>
                <th><?php echo e(__('Value')); ?></th>
                <th class="text-center" style="width: 1%; white-space: nowrap;"><?php echo e(__('Action')); ?></th>
              </tr>
            </thead>
            <tbody>
              <?php $__currentLoopData = $Settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Setting): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <tr>
                <td class="v-align-middle"><?php echo e($Settings->firstItem() ? $Settings->firstItem() + $loop->index : $loop->iteration); ?></td>
                <td class="v-align-middle semi-bold"><?php echo e($Setting->key); ?></td>
                <td class="v-align-middle">
                  <?php if(is_string($Setting->value)): ?>
                    <?php echo e(Str::limit($Setting->value, 80)); ?>

                  <?php else: ?>
                    <code><?php echo e(Str::limit(json_encode($Setting->value), 80)); ?></code>
                  <?php endif; ?>
                </td>
                <td class="v-align-middle text-center">
                  <div class="d-flex justify-content-center flex-nowrap align-items-center gap-2">
                    <a href="<?php echo e(route('Settings.edit', $Setting->id)); ?>" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit">
                      <span><?php echo e(__('Edit')); ?></span>
                    </a>
                    <form action="<?php echo e(route('Settings.destroy', $Setting->id)); ?>" method="POST" class="d-inline">
                      <?php echo csrf_field(); ?>
                      <?php echo method_field('DELETE'); ?>
                      <button type="submit" class="btn btn-danger btn-cons btn-animated from-top fa fa-remove" onclick="return confirm('<?php echo e(__('Are you sure you want to delete this item?')); ?>');">
                        <span><?php echo e(__('Delete')); ?></span>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
          </table>
        </div>
        <?php echo $__env->make('Dashboard.partials.pagination', [
          'paginator' => $Settings,
          'routeName' => 'Settings.index',
          'perPageOptions' => $perPageOptions ?? [10, 25, 50, 100],
          'perPage' => $perPage ?? 10,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/Settings/index.blade.php ENDPATH**/ ?>