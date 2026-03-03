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
  <div class="social-wrapper">
    <div class="social " data-pages="social">
      <!-- START JUMBOTRON -->
      <div class="jumbotron" data-social="cover" data-pages="parallax">
        <div class="cover-photo">
          <img alt="Cover photo" src="<?php echo asset(option('coversettings')); ?>" />
        </div>
        <div class=" container-fluid   container-fixed-lg sm-p-l-0 sm-p-r-0">
          <div class="inner">
            <div class="pull-bottom bottom-left m-b-40 sm-p-l-15">
              <h5 class="text-white no-margin"><?php echo e(__('Our Messages')); ?></h5>
              <h1 class="text-white no-margin"><span class="semi-bold"><?php echo e(option('SiteTitle')); ?></span><?php echo e(__('Messages')); ?> </h1>
            </div>
          </div> 
        </div>
      </div>
      <!-- END JUMBOTRON -->
      <div class=" container-fluid container-fixed-lg sm-p-l-0 sm-p-r-0">
        <div class="feed">
          <!-- START DAY -->
          <div class="day" data-social="day">
            <!-- END ITEM -->
            <!-- ================================ Message Content Start ======================== -->
            <?php $__currentLoopData = $Messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <!-- START ITEM -->
            <div class="card social-card share col2 m-t-30 m-b-30 m-r-30" data-social="item">
              <div class="circle" data-toggle="tooltip" title="Label" data-container="body"></div>
              <div class="card-header clearfix">
                <div class="user-pic">
                  <?php if(isset($Message->User->ImageUpload->filename)): ?>
                  <img width="33" height="33" 
                  data-src-retina="<?php echo e(asset($Message->User->ImageUpload->filename)); ?>" 
                  data-src="<?php echo e(asset($Message->User->ImageUpload->filename)); ?>" 
                  src="<?php echo e(asset($Message->User->ImageUpload->filename)); ?>">
                  <?php else: ?>
                  <?php endif; ?> 
                </div>
                <h5><?php echo e($Message->name); ?></h5>
                <h6>Subject <?php echo e($Message->Subject); ?> 
                  <span class="location semi-bold"><i class="fa fa-mail"></i> <?php echo e($Message->mail); ?></span>
                  </h6>
                </div>
                <div class="card-description">
                  <p><?php echo e($Message->Message); ?></p>
                  <div class="via"><?php echo e(date('M j, Y', strtotime($Message->created_at))); ?></div>
                  <form action="<?php echo e(route('Messages.destroy',$Message->id)); ?>" method="POST" class="displayinline-block">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button class="btn btn-tag  btn-tag-danger float-right-zero" type="submit"><?php echo e(__('Remove')); ?></button>
                  </form>
                </div>
              </div>
              <!-- END ITEM -->
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <!-- ================================ Message Content Start ======================== -->
            </div>
            <!-- END DAY -->
          </div>
          <!-- END FEED -->
        </div>
        <!-- END CONTAINER FLUID -->
      </div>
      <!-- /container -->
    </div>
  </div>
  <!-- END PAGE CONTENT -->
  <?php $__env->stopSection(); ?>
<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/muhajir/Documents/idspeakers/Evenio/resources/views/Dashboard/Messages/index.blade.php ENDPATH**/ ?>