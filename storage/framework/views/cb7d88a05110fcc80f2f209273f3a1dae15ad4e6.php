<?php $__env->startSection('Dashboard'); ?>
<!-- START PAGE CONTENT -->
<!-- ====================== links Roles Content Start =============================================== -->
  <?php if($message = Session::get('success')): ?>
  <div class="pgn-wrapper" data-position="top-right">
    <div class="pgn push-on-sidebar-open pgn-flip">
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="<?php echo e(__('Close')); ?>">
          <span aria-hidden="true">&times;</span>
        </button>
        <span><?php echo e($message); ?></span>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <?php if($message = Session::get('Delete')): ?>
  <div class="pgn-wrapper" data-position="bottom-right">
    <div class="pgn push-on-sidebar-open pgn-flip">
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="<?php echo e(__('Close')); ?>">
          <span aria-hidden="true">&times;</span>
        </button>
        <span><?php echo e($message); ?></span>
      </div>
    </div>
  </div>
  <?php endif; ?>
<!-- ====================== links Roles Content End =============================================== -->

<div class="content">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e(__('Speakers')); ?></li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fab fa-speaker-deck"></i> <?php echo e(__('Speakers')); ?>

                    <a href="<?php echo e(route('Clients.create')); ?>" class="btn btn-success btn-tag-rounded"><?php echo e(__('Add Speakers')); ?></a>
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
      <div class="card-header">
        <div class="card-title"><?php echo e(__('Table Speakers')); ?></div>
        <div class="float-right">
          <div class="col-xs-12">
            <input type="text" id="search-table" class="form-control" placeholder="<?php echo e(__('Search Speakers')); ?>">
          </div>
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="card-body">
        <table class="table table-hover table-responsive" id="tableWithSearch">
            <thead>
                <tr>
                    <th><?php echo e(__('Image')); ?></th>
                    <th><?php echo e(__('Name')); ?></th>
                    <th><?php echo e(__('Profession')); ?></th>
                    <th><?php echo e(__('Description')); ?></th>
                    <th><?php echo e(__('Instagram')); ?></th>
                    <th><?php echo e(__('Facebook')); ?></th>
                    <th><?php echo e(__('Twitter')); ?></th>
                    <th><?php echo e(__('LinkedIn')); ?></th>
                    <th><?php echo e(__('Tags')); ?></th>
                    <th class="text-right"><?php echo e(__('Edit')); ?></th>
                    <th class="text-right"><?php echo e(__('Delete')); ?></th>
                </tr>
            </thead>
            <tbody>
                <!-- ================================ Client Content Start ======================== -->
                <?php $__currentLoopData = $Clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="v-align-middle semi-bold">
                        <span class="thumbnail-wrapper d48 circul2 inline">
                        <?php if(isset($Client->ImageUpload->filename)): ?>
                            <img src="<?php echo e(asset($Client->ImageUpload->filename)); ?>" alt="<?php echo e($Client->Title_en); ?>" class="img-fluid" width="32" height="32">
                        <?php else: ?>
                            <img src="<?php echo e(asset('default-image.jpg')); ?>" alt="<?php echo e(__('No image available')); ?>" class="img-fluid" width="32" height="32">
                        <?php endif; ?>
                        </span>
                    </td>
                    <td class="v-align-middle semi-bold">
                        <p><?php echo e(Str::limit($Client->Title_en, 50)); ?></p>
                    </td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Client->body_en, 50)); ?></td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Client->description_en, 50)); ?></td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Client->instagram, 50)); ?></td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Client->facebook, 50)); ?></td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Client->twitter, 50)); ?></td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Client->linkedin, 50)); ?></td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Client->tag, 50)); ?></td>
                    <td class="v-align-middle text-right">
                        <a href="<?php echo e(route('Clients.edit', $Client->slug)); ?>" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit">
                            <span><?php echo e(__('Edit')); ?></span>
                        </a>
                    </td>
                    <td class="v-align-middle text-right">
                        <form action="<?php echo e(route('Clients.destroy', $Client->id)); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-cons btn-animated from-top fa fa-remove" onclick="return confirm('<?php echo e(__('Are you sure you want to delete this item?')); ?>');">
                                <span><?php echo e(__('Delete')); ?></span>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <!-- ================================ Clients Content End ======================== -->
            </tbody>
        </table>
        <div class="float-right">
          <!-- ====================== links Content Start ============================ -->
          <?php echo e($Clients->links()); ?>

          <!-- ====================== links Content End ============================ -->
        </div>
      </div>
    </div>
    <!-- END card -->
  </div>
  <!-- END CONTAINER FLUID -->
</div>
<!-- END PAGE CONTENT -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/muhajir/Documents/idspeakers/Evenio/resources/views/Dashboard/Clients/index.blade.php ENDPATH**/ ?>