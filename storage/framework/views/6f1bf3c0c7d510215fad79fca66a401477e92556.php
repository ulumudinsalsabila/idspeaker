<?php $__env->startSection('Dashboard'); ?>
<!-- ====================== links Roles Content Start =============================================== -->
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
          <li class="breadcrumb-item active"><?php echo e(__('Package Program')); ?></li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3 class="d-flex justify-content-between align-items-center">
                  <span><i class="fas fa-box-open"></i> <?php echo e(__('Package Program')); ?></span>
                  <a href="<?php echo e(route('EventControllers.create')); ?>" class="btn btn-success btn-tag-rounded"><?php echo e(__('Add Package')); ?></a>
                </h3>
                <p class="text-muted mb-0 small"><?php echo e(__('Create and manage your package programs. These are the offerings that clients can view and book.')); ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid container-fixed-lg bg-white">
    <div class="card card-transparent">
      <div class="card-header d-flex justify-content-between flex-wrap">
        <div class="card-title"><?php echo e(__('My Package Programs')); ?></div>
        <div class="col-xs-12 col-md-4 px-0">
          <input type="text" id="search-table" class="form-control" placeholder="<?php echo e(__('Search by name or category...')); ?>">
        </div>
      </div>
      <div class="card-body">
        <table class="table table-hover table-responsive" id="tableWithSearch">
          <thead>
            <tr>
              <th><?php echo e(__('No.')); ?></th>
              <th><?php echo e(__('Package Name')); ?></th>
              <th><?php echo e(__('Category')); ?></th>
              <th><?php echo e(__('Description')); ?></th>
              <th><?php echo e(__('Location')); ?></th>
              <th><?php echo e(__('Duration')); ?></th>
              <th><?php echo e(__('Price')); ?></th>
              <th><?php echo e(__('Poster')); ?></th>
              <th class="text-center"><?php echo e(__('Action')); ?></th>
            </tr>
          </thead>
          <tbody>
            <?php $__currentLoopData = $EventControllers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td class="v-align-middle"><?php echo e($EventControllers->firstItem() + $loop->index); ?></td>
              <td class="v-align-middle semi-bold"><?php echo e(Str::limit($Event->event_name, 40)); ?></td>
              <td class="v-align-middle"><?php echo e(Str::limit($Event->eventCategory->event_category_name ?? '-', 25)); ?></td>
              <td class="v-align-middle"><?php echo e(Str::limit(strip_tags($Event->description ?? ''), 50) ?: '-'); ?></td>
              <td class="v-align-middle">
                <?php if($Event->location_type): ?>
                  <span class="badge badge-default"><?php echo e(ucfirst($Event->location_type)); ?></span>
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
              <td class="v-align-middle">
                <?php if($Event->duration_days || $Event->duration_sessions): ?>
                  <?php if($Event->duration_days): ?> <?php echo e($Event->duration_days); ?> <?php echo e(__('days')); ?> <?php endif; ?>
                  <?php if($Event->duration_days && $Event->duration_sessions): ?> · <?php endif; ?>
                  <?php if($Event->duration_sessions): ?> <?php echo e($Event->duration_sessions); ?> <?php echo e(__('sessions')); ?> <?php endif; ?>
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
              <td class="v-align-middle"><?php echo e($Event->price ? 'Rp ' . number_format((int) preg_replace('/\D/', '', $Event->price), 0, ',', '.') : '-'); ?></td>
              <td class="v-align-middle semi-bold">
                <span class="thumbnail-wrapper d48 circul2 inline">
                <?php if($Event->event_poster): ?>
                    <img src="<?php echo e(asset($Event->event_poster)); ?>" alt="<?php echo e($Event->event_name); ?>" class="img-fluid" width="32" height="32" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2232%22 height=%2232%22%3E%3Crect fill=%22%23eee%22 width=%2232%22 height=%2232%22/%3E%3Ctext x=%2216%22 y=%2220%22 text-anchor=%22middle%22 font-size=%2210%22 fill=%22%23999%22%3E?%3C/text%3E%3C/svg%3E';">
                <?php else: ?>
                    <span class="text-muted small">-</span>
                <?php endif; ?>
                </span>
            </td>
              <td class="v-align-middle text-center">
                <div class="d-flex justify-content-center">
                  <a href="<?php echo e(route('EventControllers.edit', $Event->slug)); ?>" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit mx-2">
                    <span><?php echo e(__('Edit')); ?></span>
                  </a>
                  <form action="<?php echo e(route('EventControllers.destroy', $Event->event_id)); ?>" method="POST" class="d-inline mx-2">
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
        <?php echo $__env->make('Dashboard.partials.pagination', [
          'paginator' => $EventControllers,
          'routeName' => 'EventControllers.index',
          'perPageOptions' => $perPageOptions ?? [10, 25, 50, 100],
          'perPage' => $perPage ?? 10,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/EventControllers/index.blade.php ENDPATH**/ ?>