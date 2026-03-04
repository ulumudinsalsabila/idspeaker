<?php $__env->startSection('Dashboard'); ?>
<div class="content ">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class=" container-fluid  container-fixed-lg">
      <div class="inner">
        <!-- ============= START BREADCRUMB ============= -->
        <ol class="breadcrumb">  
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"> <?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item"><a href="<?php echo e(route('Users.index')); ?>"> <?php echo e(__('Users')); ?></a></li>
          <li class="breadcrumb-item active"> <?php echo e(__('Edit')); ?> <?php echo e($User->name); ?></li>
        </ol>
        <!--  ============= START BREADCRUMB ============= -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fa fa-user"></i> <?php echo e(__('edit')); ?>  <?php echo e($User->name); ?></h3>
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
  <div class=" container-fluid container-fixed-lg">
    <!-- START card -->
    <div class="row">
      <div class="col-lg-6">
        <!-- START card -->
        <div class="card card-default">
          <div class="card-header">
            <div class="card-title">
               <?php echo e(__('Edit Your')); ?>  <?php echo e($User->name); ?>

            </div>
          </div>
          <?php if($errors->any()): ?>    
          <div class="pgn-wrapper top-inline" data-position="top">
            <div class="pgn push-on-sidebar-open pgn-bar">
              <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span>
                 <span class="sr-only"><?php echo e(__('Close')); ?></span>
                </button>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo e($error); ?>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
            </div>
          </div>
          <?php endif; ?>
          <div class="card-body">
  <!-- ======================== links Content Start Setting ====================================== -->
  <form action="<?php echo e(route('Users.update', ['User' => $User->user_id])); ?>" method="POST" role="form" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
              <input name="name" value="<?php echo e($User->fullname ?? $User->user_name); ?>" required="" class="form-control" type="hidden" placeholder="ex: example muhannad Meteors">
               <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="alert alert-danger"><?php echo e($message); ?></div>
               <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <div class='form-group'>
              <?php $__currentLoopData = $Roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php echo e(Form::checkbox('roles[]', $role->id, in_array($role->id, $User->roles->pluck('id')->toArray()))); ?>

                  <?php echo e(Form::label($role->name, ucfirst($role->name))); ?><br>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="form-group form-group-default required">
                <label for="Phone"><?php echo e(__('Phone')); ?></label>
                <input value="<?php echo e($User->phone_number); ?>" type="text" class="form-control <?php $__errorArgs = ['Phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="Phone" name="Phone" required="" placeholder="ex:(002) 020"> 
                <?php $__errorArgs = ['Phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="form-group form-group-default required">
                <label for="password"><?php echo e(__('Password')); ?></label>
                <input type="password" placeholder="ex: example muhannad Meteors" class="form-control" id="password" name="password">
              </div>
              <div class="form-group form-group-default required">
                <label for="password_confirmation"><?php echo e(__('Password confirmation')); ?></label>
                <input type="password" placeholder="ex: example muhannad Meteors" class="form-control" id="password_confirmation" name="password_confirmation">
              </div>
              <div class="form-group form-group-default required">
                <label for="email"><?php echo e(__('email')); ?></label>
                <input value="<?php echo e($User->email); ?>" type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="ex: some@example.com" required="" id="email" name="email">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="alert alert-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <?php if($User->user_img): ?>
              <div class="form-group">
                <label><?php echo e(__('Current avatar')); ?></label>
                <img src="<?php echo e(asset($User->user_img)); ?>" alt="" width="42" height="42" class="d-block">
              </div>
              <?php endif; ?>
               <input type="hidden" name="user_img" value="<?php echo e($User->user_img); ?>">
               <button class="btn btn-success btn-cons btn-animated from-left fa fa-save pull-right" type="submit">
                <span><?php echo e(__('save')); ?></span>
               </button>
            </form>
          </div>
        </div>
        <!-- END card -->
      </div>
      <div class="col-lg-6">
        <!-- START card -->
        <div class="card card-default">
          <div class="card-header">
            <div class="card-title">
             <?php echo e(__('Drag and drop Avatar Here')); ?>  
            </div>
          </div> 
          <div class="card-body no-scroll no-padding">
          <form method="post" action="<?php echo e(url('Dashboard/image/upload/store')); ?>" enctype="multipart/form-data" class="dropzone" id="dropzone">
            <span class="thumbnail-wrapper d48 circul2 inline">
            <?php if(!empty($User->user_img)): ?>
             <img src="<?php echo e(asset($User->user_img)); ?>" alt="Your Image" data-src="<?php echo e(asset($User->user_img)); ?>" width="42" height="42">
             <?php else: ?>
             <img alt="Image" width="42" height="42">
             <?php endif; ?>
            </span>
           <?php echo csrf_field(); ?>
          </form>
        </div>
      </div>
      <!-- END card -->
    </div>
  </div>
  <!-- END card -->
</div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/Users/edit.blade.php ENDPATH**/ ?>