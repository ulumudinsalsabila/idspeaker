<?php $__env->startSection('Dashboard'); ?>
<!-- START PAGE CONTENT -->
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
<div class="content ">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class=" container-fluid  container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e(__('Roles')); ?></li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="pg-lock"></i><?php echo e(__('Roles')); ?> <a href="<?php echo e(route('Roles.create')); ?>" class="btn btn-tag btn-success btn-tag-rounded"><?php echo e(__('Add Role')); ?></a></h3>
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
        <div class="card-title"><?php echo e(__('Table Roles')); ?>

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
              <th><?php echo e(__('Name')); ?></th>
              <th><?php echo e(__('Display Name')); ?></th>
              <th><?php echo e(__('Created at')); ?></th>
              <th class="text-right"><?php echo e(__('Actions')); ?></th>
            </tr>
          </thead>
          <tbody>
            <!-- ================================ Roles Content Start ======================== -->
            <?php $__currentLoopData = $Roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td class="v-align-middle semi-bold">
                <p><?php echo e($Role->name); ?></p>
              </td>
              <td class="v-align-middle"><a class="btn btn-tag"><?php echo e($Role->guard_name); ?></a></td>
              <td class="v-align-middle"><a class="btn btn-tag"><?php echo e(date('M j, Y', strtotime($Role->created_at))); ?></a></td>
              <td class="v-align-middle text-right">
                <p>
                  <!-- ================================ delete advertisers Content Start ======================== -->
                  <form action="<?php echo e(route('Roles.destroy',$Role->id)); ?>" method="POST" class="displayinline-block">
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
            <!-- ================================ Roles Content Start ======================== -->
          </tbody>
        </table>
        <!-- ====================== links Galleres Content Start =============================================== -->
         <?php echo e($Roles->links()); ?>

        <!-- ====================== links Galleres Content Start =============================================== -->
      </div>
    </div>
    <!-- END card -->
  </div>
</div>
<!-- END PAGE CONTENT -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/muhajir/Documents/idspeakers/Evenio/resources/views/Dashboard/Roles/index.blade.php ENDPATH**/ ?>