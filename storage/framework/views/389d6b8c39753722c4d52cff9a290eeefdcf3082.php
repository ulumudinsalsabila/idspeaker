<?php $__env->startSection('Dashboard'); ?>
<!-- ====================== links Roles Content Start =============================================== -->
  <?php if($message = Session::get('success')): ?>
  <div class="pgn-wrapper" data-position="top-right">
    <div class="pgn push-on-sidebar-open pgn-flip">
      <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert">
          <span aria-hidden="true">×</span>
          <span class="sr-only"><?php echo e(__('Close')); ?></span>
        </button><span><?php echo e($message); ?></span>
      </div>
    </div>
  </div>
  <?php endif; ?> 
  <!-- ====================== links Roles Content Start =============================================== -->
  <?php if($message = Session::get('Delete')): ?>
  <div class="pgn-wrapper" data-position="bottom-right">
    <div class="pgn push-on-sidebar-open pgn-flip">
      <div class="alert alert-danger">
        <button type="button" class="close" data-dismiss="alert">
          <span aria-hidden="true">×</span>
          <span class="sr-only"><?php echo e(__('Close')); ?></span>
        </button><span><?php echo e($message); ?></span>
      </div>
    </div>
  </div>
  <?php endif; ?>
  <!-- ====================== links Roles Content Start =============================================== -->
<!-- START PAGE CONTENT -->
<div class="content ">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class=" container-fluid  container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e(__('Users')); ?></li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fa fa-user"></i> <?php echo e(__('Users')); ?> <a href="<?php echo e(route('Users.create')); ?>" class="btn btn-tag btn-success btn-tag-rounded"><?php echo e(__('Add User')); ?></a></h3>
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
  <div class=" container-fluid   container-fixed-lg bg-white">
    <!-- START card -->
    <div class="card card-transparent">
      <div class="card-header ">
        <div class="card-title"><?php echo e(__('Table Users')); ?>

        </div>
        <div class="pull-right">
          <div class="col-xs-12">
            <input type="text" id="search-table" class="form-control pull-right" placeholder="Search">
          </div>
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="card-body">
        <table class="table table-hover demo-table-search table-responsive-block" id="tableWithSearch">
          <thead>
            <tr>
              <th><?php echo e(__('No.')); ?></th>
              <th><?php echo e(__('Avatar')); ?></th>
              <th><?php echo e(__('Name')); ?></th>
              <th><?php echo e(__('Role')); ?></th>
              <th><?php echo e(__('Email')); ?></th>
              <th><?php echo e(__('Edit')); ?></th>
              <th class="text-right"><?php echo e(__('DELETE')); ?></th>
            </tr>
          </thead>
          <tbody>
            <!-- ================================ Users Content Start ======================== -->
            <?php $__currentLoopData = $Users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $User): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td class="v-align-middle"><?php echo e($Users->firstItem() + $loop->index); ?></td>
              <td class="v-align-middle semi-bold">
                <span class="thumbnail-wrapper d48 circul2 inline">
                <?php if(!empty($User->user_img)): ?>
                 <img src="<?php echo e(asset($User->user_img)); ?>" data-src="<?php echo e(asset($User->user_img)); ?>" width="32" height="32" alt="">
                 <?php endif; ?>
                </span>
              </td>
              <td class="v-align-middle semi-bold">
                <p><?php echo e($User->name); ?></p>
              </td>
               <td class="v-align-middle semi-bold">
                <p><?php echo e($User->roles()->pluck('name')->implode(' ')); ?></p>
              </td>
              <td class="v-align-middle semi-bold">
                <p><?php echo e($User->email); ?></p>
              </td>
              <td class="v-align-middle text-right">
                <a href="<?php echo e(route('Users.edit', ['User' => $User->user_id])); ?>" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit"><span><?php echo e(__('Edit')); ?></span></a>
              </td> 
              <td class="v-align-middle text-right">
                <p>
                  <form action="<?php echo e(route('Users.destroy', $User->user_id)); ?>" method="POST" role="form">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button type="submit" class="btn btn-danger btn-cons btn-animated from-top fa  fa-remove">
                    <span><?php echo e(__('Delete')); ?></span>
                  </button>
                  </form>
                  </p>
              </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <!-- ================================ Users Content Start ======================== -->
          </tbody>
        </table>
        <?php echo $__env->make('Dashboard.partials.pagination', [
          'paginator' => $Users,
          'routeName' => 'Users.index',
          'perPageOptions' => $perPageOptions ?? [10, 25, 50, 100],
          'perPage' => $perPage ?? 10,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
    <!-- END card -->
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/Users/index.blade.php ENDPATH**/ ?>