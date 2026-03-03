<?php $__env->startSection('Dashboard'); ?>
<!-- START PAGE CONTENT -->
  <?php if($message = Session::get('success')): ?>
  <div class="container-fluid container-fixed-lg">
    <div class="alert alert-success alert-dismissible fade show text-center" role="alert" style="margin-top: 15px;">
      <button type="button" class="close" data-dismiss="alert" aria-label="<?php echo e(__('Close')); ?>">
        <span aria-hidden="true">&times;</span>
      </button>
      <span><?php echo e($message); ?></span>
    </div>
  </div>
  <?php endif; ?>

  <?php if($message = Session::get('Delete')): ?>
  <div class="container-fluid container-fixed-lg">
    <div class="alert alert-success alert-dismissible fade show text-center" role="alert" style="margin-top: 15px;">
      <button type="button" class="close" data-dismiss="alert" aria-label="<?php echo e(__('Close')); ?>">
        <span aria-hidden="true">&times;</span>
      </button>
      <span><?php echo e($message); ?></span>
    </div>
  </div>
  <?php endif; ?>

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
                <h3 class="d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-microphone"></i> <?php echo e(__('Speakers')); ?></span>
                    <a href="<?php echo e(route('SpeakerControllers.create')); ?>" class="btn btn-success btn-tag-rounded"><?php echo e(__('Add Speakers')); ?></a>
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
                    <th><?php echo e(__('Base Price')); ?></th>
                    <th class="text-right"><?php echo e(__('Edit')); ?></th>
                    <th class="text-right"><?php echo e(__('Delete')); ?></th>
                </tr>
            </thead>
            <tbody>
                <!-- ================================ Speaker Content Start ======================== -->
                <?php $__currentLoopData = $SpeakerControllers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Speaker): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="v-align-middle semi-bold">
                        <span class="thumbnail-wrapper d48 circul2 inline">
                        <?php if(isset($Speaker->img_speaker)): ?>
                            <img src="<?php echo e(asset($Speaker->img_speaker)); ?>" alt="<?php echo e($Speaker->speaker_name); ?>" class="img-fluid" width="32" height="32">
                        <?php else: ?>
                            <img src="<?php echo e(asset('default-image.jpg')); ?>" alt="<?php echo e(__('No image available')); ?>" class="img-fluid" width="32" height="32">
                        <?php endif; ?>
                        </span>
                    </td>
                    <td class="v-align-middle semi-bold">
                        <p><?php echo e(Str::limit($Speaker->speaker_name, 50)); ?></p>
                    </td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Speaker->profession, 50)); ?></td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Speaker->description, 50)); ?></td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Speaker->instagram, 50)); ?></td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Speaker->facebook, 50)); ?></td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Speaker->twitter, 50)); ?></td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Speaker->linkedin, 50)); ?></td>
                    <td class="v-align-middle"><?php echo e(Str::limit($Speaker->base_price, 50)); ?></td>
                    <td class="v-align-middle text-right">
                        <a href="<?php echo e(route('SpeakerControllers.edit', $Speaker->slug)); ?>" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit">
                            <span><?php echo e(__('Edit')); ?></span>
                        </a>
                    </td>
                    <td class="v-align-middle text-right">
                        <form action="<?php echo e(route('SpeakerControllers.destroy', $Speaker->speaker_id)); ?>" method="POST" class="d-inline" id="delete-form-<?php echo e($Speaker->speaker_id); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="button" class="btn btn-danger btn-cons btn-animated from-top fa fa-remove btn-delete-speaker"
                                    data-form-id="delete-form-<?php echo e($Speaker->speaker_id); ?>"
                                    data-speaker-name="<?php echo e(e($Speaker->speaker_name)); ?>"
                                    data-toggle="modal"
                                    data-target="#deleteSpeakerModal">
                                <span><?php echo e(__('Delete')); ?></span>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <!-- ================================ SpeakerControllers Content End ======================== -->
            </tbody>
        </table>
        <div class="float-right">
          <!-- ====================== links Content Start ============================ -->
          <?php echo e($SpeakerControllers->links()); ?>

          <!-- ====================== links Content End ============================ -->
        </div>
      </div>
    </div>
    <!-- END card -->
  </div>
  <!-- END CONTAINER FLUID -->
</div>
<!-- END PAGE CONTENT -->

<!-- Modal Konfirmasi Hapus Speaker (tengah layar) -->
<style>
#deleteSpeakerModal .modal-dialog { margin: 15% auto; }
</style>
<div class="modal fade" id="deleteSpeakerModal" tabindex="-1" role="dialog" aria-labelledby="deleteSpeakerModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteSpeakerModalLabel">
          <i class="fa fa-exclamation-triangle text-warning"></i> <?php echo e(__('Konfirmasi Hapus')); ?>

        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <p class="mb-0" id="deleteSpeakerModalBody"><?php echo e(__('Yakin ingin menghapus speaker ini?')); ?></p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo e(__('Batal')); ?></button>
        <button type="button" class="btn btn-danger" id="deleteSpeakerModalConfirm">
          <i class="fa fa-trash"></i> <?php echo e(__('Ya, Hapus')); ?>

        </button>
      </div>
    </div>
  </div>
</div>

<script>
jQuery(function($) {
  var formIdToSubmit = null;
  $('#deleteSpeakerModal').on('show.bs.modal', function(event) {
    var btn = $(event.relatedTarget);
    formIdToSubmit = btn.data('form-id');
    var name = btn.data('speaker-name') || '';
    var msg = '<?php echo e(__("Yakin ingin menghapus speaker")); ?>: <strong>' + name + '</strong>?';
    $('#deleteSpeakerModalBody').html(msg);
  });
  $('#deleteSpeakerModalConfirm').on('click', function() {
    if (formIdToSubmit && document.getElementById(formIdToSubmit)) {
      document.getElementById(formIdToSubmit).submit();
    }
    $('#deleteSpeakerModal').modal('hide');
  });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/SpeakerControllers/index.blade.php ENDPATH**/ ?>