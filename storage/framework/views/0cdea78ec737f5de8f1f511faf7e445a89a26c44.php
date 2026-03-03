<?php $__env->startSection('Dashboard'); ?>
<!-- START PAGE CONTENT -->
<div class="content">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item"><a href="<?php echo e(route('Clients.index')); ?>"><?php echo e(__('Speakers')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e(__('Edit')); ?> <?php echo e($Client->Title_en); ?></li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fab fa-speaker-deck"></i> <?php echo e(__('Edit')); ?> <?php echo e($Client->Title_en); ?></h3>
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
  <div class="container-fluid container-fixed-lg">
    <!-- START card -->
    <div class="row">
      <div class="col-lg-6">
        <!-- START card -->
        <div class="card card-default">
          <div class="card-header">
            <div class="card-title">
             <?php echo e(__('Edit')); ?>  <?php echo e($Client->Title_en); ?>

            </div>
          </div>

          <?php if($errors->any()): ?>
          <div class="pgn-wrapper top-inline" data-position="top">
            <div class="pgn push-on-sidebar-open pgn-bar">
              <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span><span class="sr-only"><?php echo e(__('Close')); ?></span></button>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo e($error); ?>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
            </div>
          </div>
          <?php endif; ?>

          <div class="card-body">
            <!-- ========================== links Content Start Setting ============================================= -->
            <form action="<?php echo e(route('Clients.update', $Client->slug)); ?>" method="POST" role="form" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
              <?php echo method_field('PATCH'); ?>
              <div class="form-group form-group-default required">
                <label for="Title_en"><?php echo e(__('Speakers Name English')); ?></label>
                <input type="text" class="form-control <?php $__errorArgs = ['Title_en'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required="" placeholder="ex: Name Speaker English" id="Title_en" name="Title_en" value="<?php echo $Client->Title_en; ?>">
                <?php $__errorArgs = ['Title_en'];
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
                <label for="body_en"><?php echo e(__('Speakers Profession English')); ?></label>
                <input type="text" class="form-control <?php $__errorArgs = ['body_en'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required="" placeholder="ex: Profesion Speaker English" id="body_en" name="body_en" value="<?php echo $Client->body_en; ?>">
                <?php $__errorArgs = ['body_en'];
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
                  <label for=" description_en"><?php echo e(__('Speakers Description English')); ?></label>
                  <input type="text" class="form-control <?php $__errorArgs = ['description_en'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required="" placeholder="ex: Description Speaker English" id="description_en" name="description_en"value="<?php echo $Client->description_en; ?>">
                  <?php $__errorArgs = ['description_en'];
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
                  <label for="instagram"><?php echo e(__('Instagram')); ?></label>
                  <input type="text" class="form-control <?php $__errorArgs = ['instagram'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required="" placeholder="ex: Instagram" id="instagram" name="instagram" value="<?php echo $Client->instagram; ?>">
                  <?php $__errorArgs = ['instagram'];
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
                  <label for="facebook"><?php echo e(__('Facebook')); ?></label>
                  <input type="text" class="form-control <?php $__errorArgs = ['facebook'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required="" placeholder="ex: Facebook" id="facebook" name="facebook" value="<?php echo $Client->facebook; ?>">
                  <?php $__errorArgs = ['facebook'];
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
                  <label for="twitter"><?php echo e(__('Twitter')); ?></label>
                  <input type="text" class="form-control <?php $__errorArgs = ['twitter'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required="" placeholder="ex: Twitter" id="Twitter" name="twitter" value="<?php echo $Client->twitter; ?>">
                  <?php $__errorArgs = ['twitter'];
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
                  <label for="linkedin"><?php echo e(__('Linkedin')); ?></label>
                  <input type="text" class="form-control <?php $__errorArgs = ['linkedin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required="" placeholder="ex: Linkedin" id="linkedin" name="linkedin" value="<?php echo $Client->linkedin; ?>">
                  <?php $__errorArgs = ['linkedin'];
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
                  <label for="tag"><?php echo e(__('Tags')); ?></label>
                  <input type="text" class="form-control <?php $__errorArgs = ['tag'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required="" placeholder="ex: Tag" id="tag" name="tag" value="<?php echo $Client->tag; ?>">
                  <?php $__errorArgs = ['tag'];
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
              <div class="row">
                <div class="col-lg-6">
                  <div class="sm-m-l-5 sm-m-r-5">
                    <div class="card-group horizontal" id="accordion" role="tablist" aria-multiselectable="true">
                      <div class="card card-default m-b-0">
                        <div class="card-header lang-title" role="tab" id="headingTwo">
                          <div class="card-title">
                            <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                              <button class="btn btn-primary btn-sm btn-rounded m-r-10"><?php echo e(__('French language')); ?></button>
                            </a>
                          </div>
                        </div>
                        <div id="collapseTwo" class="collapse" role="tabcard" aria-labelledby="headingTwo">
                          <div class="card-body">
                            <div class="tab-content bg-white col-xl-12">
                              <div class="tab-pane active" id="Turkey">
                                <div class="form-group form-group-default">
                                    <label><?php echo e(__('Speakers Name French')); ?></label>
                                    <input type="text" name="Title_fr" class="form-control" placeholder="ex: Name Speaker French" value="<?php echo $Client->Title_fr; ?>">
                                  </div>
                                  <div class="form-group form-group-default">
                                      <label><?php echo e(__('Speakers Profession French')); ?></label>
                                      <input type="text" name="body_fr" class="form-control" placeholder="ex: Profession Speaker French" value="<?php echo $Client->body_fr; ?>">
                                  </div>
                                  <div class="form-group">
                                        <textarea class="form-control" name="description_fr" placeholder="ex: Speakers Description French" rows="10"><?php echo $Client->description_en; ?></textarea>
                                  </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="sm-m-l-5 sm-m-r-5">
                    <div class="card-group horizontal" id="accordion" role="tablist" aria-multiselectable="true">
                      <div class="card card-default m-b-0">
                        <div class="card-header lang-title" role="tab" id="headingThree">
                          <div class="card-title">
                            <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                              <button class="btn btn-primary btn-sm btn-rounded m-r-10"><?php echo e(__('Indonesian language')); ?></button>
                            </a>
                          </div>
                        </div>
                        <div id="collapseThree" class="collapse" role="tabcard" aria-labelledby="headingThree">
                          <div class="card-body">
                            <div class="tab-pane" id="Indonesia">
                                <div class="form-group form-group-default">
                                    <label><?php echo e(__('Speakers Name Indonesian')); ?></label>
                                    <input type="text" name="Title_in" class="form-control" placeholder="ex: Name Speaker Indonesian" value="<?php echo $Client->Title_id; ?>">
                                  </div>
                                  <div class="form-group form-group-default">
                                      <label><?php echo e(__('Speakers Profession Indonesian')); ?></label>
                                      <input type="text" name="body_in" class="form-control" placeholder="ex: Profession Speaker Indonesian" value="<?php echo $Client->body_id; ?>">
                                  </div>
                                  <div class="form-group">
                                        <textarea class="form-control" name="description_in" placeholder="ex: Speakers Description Indonesian" rows="10"><?php echo $Client->description_id; ?></textarea>
                                  </div>
                              <!-- START card -->
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <span>Don't Change Image Speaker</span>
                <input type="checkbox" id="button" onclick="myFunction()">
                <script>
                function myFunction() {
                  var myobj = document.getElementById("demo");
                  myobj.remove();
                }
                </script>
                <input type="hidden" name="ImageUpload_id" value="<?php echo e($Client->ImageUpload_id); ?>">
                <input type="hidden" name="ImageUpload_id" value="<?php echo e($ImageUpload); ?>" id="demo">
              </div>

              <button class="btn btn-success btn-cons btn-animated from-left fa fa-save pull-right" type="submit">
                <span><?php echo e(__('Save Speakers')); ?></span>
              </button>
            </form>
            <!-- END card -->
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <!-- START card -->
        <div class="card card-default">
          <div class="card-header">
            <div class="card-title">
             <?php echo __('Drag and drop Image Speaker Here'); ?>

            </div>
          </div>
          <div class="card-body no-scroll no-padding">
            <form method="post" action="<?php echo e(url('Dashboard/image/upload/store')); ?>" enctype="multipart/form-data" class="dropzone" id="dropzone">
              
              <?php echo csrf_field(); ?>
            </form>
          </div>
        </div>
        <!-- END card -->
      </div>
    </div>
    <!-- END card -->
  </div>
  <!-- END CONTAINER FLUID -->
</div>
<!-- END PAGE CONTENT -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/muhajir/Documents/idspeakers/Evenio/resources/views/Dashboard/Clients/edit.blade.php ENDPATH**/ ?>