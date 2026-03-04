<?php $__env->startSection('Dashboard'); ?>
<?php if($message = Session::get('success')): ?>
<div class="pgn-wrapper" data-position="top-right">
  <div class="alert alert-success">
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    <span><?php echo e($message); ?></span>
  </div>
</div>
<?php endif; ?>
<?php if($message = Session::get('Delete')): ?>
<div class="pgn-wrapper" data-position="bottom-right">
  <div class="alert alert-danger">
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    <span><?php echo e($message); ?></span>
  </div>
</div>
<?php endif; ?>

<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e(__('Testimonials')); ?></li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fas fa-quote-right"></i> <?php echo e(__('Testimonials')); ?> <a href="<?php echo e(route('Testimonials.create')); ?>" class="btn btn-tag btn-success btn-tag-rounded"><?php echo e(__('Add Testimonial')); ?></a></h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid container-fixed-lg bg-white">
    <div class="card card-transparent">
      <div class="card-header">
        <div class="card-title"><?php echo e(__('Table Testimonials')); ?></div>
        <div class="pull-right">
          <input type="text" id="search-table" class="form-control pull-right" placeholder="Search">
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="card-body">
        <table class="table table-hover demo-table-search table-responsive-block" id="tableWithSearch">
          <thead>
            <tr>
              <th><?php echo e(__('No.')); ?></th>
              <th><?php echo e(__('Photo')); ?></th>
              <th><?php echo e(__('Name')); ?></th>
              <th><?php echo e(__('Role')); ?></th>
              <th><?php echo e(__('Quote')); ?></th>
              <th class="text-right"><?php echo e(__('Edit')); ?></th>
              <th class="text-right"><?php echo e(__('Delete')); ?></th>
            </tr>
          </thead>
          <tbody>
            <?php $__currentLoopData = $Testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td class="v-align-middle"><?php echo e($Testimonials->firstItem() + $loop->index); ?></td>
              <td class="v-align-middle">
                <?php if($t->image): ?>
                <img src="<?php echo e(asset($t->image)); ?>" alt="" width="40" height="40" class="img-thumbnail" onerror="this.style.display='none'">
                <?php else: ?>
                <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td class="v-align-middle semi-bold"><?php echo e($t->name); ?></td>
              <td class="v-align-middle"><?php echo e($t->role); ?></td>
              <td class="v-align-middle"><?php echo e(Str::limit($t->quote, 50)); ?></td>
              <td class="v-align-middle text-right">
                <a href="<?php echo e(route('Testimonials.edit', $t->id)); ?>" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit"><span><?php echo e(__('Edit')); ?></span></a>
              </td>
              <td class="v-align-middle text-right">
                <form action="<?php echo e(route('Testimonials.destroy', $t->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('<?php echo e(__('Delete this testimonial?')); ?>');">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button type="submit" class="btn btn-danger btn-cons btn-animated from-top fa fa-remove"><span><?php echo e(__('Delete')); ?></span></button>
                </form>
              </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
        </table>
        <?php echo $__env->make('Dashboard.partials.pagination', [
          'paginator' => $Testimonials,
          'routeName' => 'Testimonials.index',
          'perPageOptions' => $perPageOptions ?? [10, 25, 50, 100],
          'perPage' => $perPage ?? 10,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/Testimonials/index.blade.php ENDPATH**/ ?>