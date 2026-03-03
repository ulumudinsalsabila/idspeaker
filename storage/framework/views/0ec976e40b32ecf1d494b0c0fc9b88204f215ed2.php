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
<div class="content ">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class=" container-fluid  container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB --> 
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e(__('Events')); ?></li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="far fa-calendar-alt"></i> <?php echo e(__('Events')); ?> 
                  <a href="<?php echo e(route('Posts.create')); ?>" class="btn btn-tag btn-success btn-tag-rounded"> 
                   <?php echo e(__('Add Events')); ?>

                  </a>
                </h3>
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
  <div class="container-fluid container-fixed-lg bg-white">
    <!-- START card -->
    <div class="card card-transparent">
      <div class="card-header ">
        <div class="card-title"><?php echo e(__('Table Events')); ?>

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
              <th><?php echo e(__('Events Image')); ?></th>
              <th><?php echo e(__('Title')); ?></th>
              <th><?php echo e(__('Category')); ?></th>
              <th><?php echo e(__('Availability')); ?></th>
              <th><?php echo e(__('Edit')); ?></th>
              <th class="text-right"><?php echo e(__('DELETE')); ?></th>
            </tr>
          </thead>
          <tbody>
            <!-- ================================ Posts Content Start ======================== -->
            <?php $__currentLoopData = $Posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td class="v-align-middle semi-bold">
                <span class="thumbnail-wrapper d48 circul2 inline">
                <?php if(isset($Post->ImageUpload->filename)): ?>
                 <img src="<?php echo e(asset($Post->ImageUpload->filename)); ?>" data-src="<?php echo e(asset($Post->ImageUpload->filename)); ?>" width="32" height="32">
                 <?php else: ?>
                 <img src="<?php echo e(asset('Dashboard/assets/img/Favicon/apple-icon-57x57.png')); ?>" data-src="<?php echo e(asset('Dashboard/assets/img/Favicon/apple-icon-57x57.png')); ?>" width="32" height="32">
                 <?php endif; ?>
                </span>
              </td>
              <td class="v-align-middle semi-bold">
                <p><?php echo e($Post->Title_en); ?></p>
              </td>
              <?php if(isset($Post->Category->Title_en)): ?>
               <td class="v-align-middle"><a class="btn btn-tag"><?php echo e($Post->Category->Title_en); ?></a></td>
              <?php else: ?>
               <td class="v-align-middle"><a class="btn btn-tag"><?php echo e(__('Category')); ?></a></td>
              <?php endif; ?> 
              <td class="v-align-middle semi-bold">
                <p><?php echo e($Post->featured); ?></p>
              </td>
              <td class="v-align-middle text-right">
                <a href="<?php echo e(route('Posts.edit',$Post->slug)); ?>" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit"><span><?php echo e(__('Edit')); ?></span></a>
              </td> 
               <td class="v-align-middle text-right">
                <form action="<?php echo e(route('Posts.destroy',$Post->id)); ?>" method="POST" class="displayinline-block">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-danger btn-cons btn-animated from-top fa  fa-remove">
                <span><?php echo e(__('Delete')); ?></span>
                </button>
                </form>
              </td>
            </tr>
             <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <!-- ================================ Posts Content Start ======================== -->
          </tbody>
        </table>
        <div class="pull-right">
           <!-- ====================== links Posts Content Start =============================================== -->
            <?php echo e($Posts->links()); ?>

           <!-- ====================== links Posts Content Start =============================================== -->
        </div>
      </div>
    </div>
    <!-- END card -->
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/muhajir/Documents/idspeakers/Evenio/resources/views/Dashboard/Posts/index.blade.php ENDPATH**/ ?>