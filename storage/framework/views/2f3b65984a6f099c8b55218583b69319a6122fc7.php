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
                    <th><?php echo e(__('No.')); ?></th>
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
                    <td class="v-align-middle"><?php echo e($SpeakerControllers->firstItem() + $loop->index); ?></td>
                    <td class="v-align-middle semi-bold">
                        <span class="thumbnail-wrapper d48 circul2 inline">
                        <?php if(isset($Speaker->img_speaker)): ?>
                            <img src="<?php echo e(asset($Speaker->img_speaker)); ?>" alt="<?php echo e($Speaker->speaker_name); ?>" class="img-fluid" width="32" height="32">
                        <?php else: ?>
                            <img src="<?php echo e(asset('images/default-avatar.png')); ?>" alt="<?php echo e(__('No image available')); ?>" class="img-fluid" width="32" height="32" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2232%22 height=%2232%22%3E%3Crect fill=%22%23eee%22 width=%2232%22 height=%2232%22/%3E%3Ctext x=%2216%22 y=%2220%22 text-anchor=%22middle%22 font-size=%2210%22 fill=%22%23999%22%3E%3F%3C/text%3E%3C/svg%3E';">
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
                    <td class="v-align-middle"><?php echo e($Speaker->base_price ? 'Rp ' . number_format((int) preg_replace('/\D/', '', $Speaker->base_price), 0, ',', '.') : '-'); ?></td>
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
                                    data-speaker-name="<?php echo e(e($Speaker->speaker_name)); ?>">
                                <span><?php echo e(__('Delete')); ?></span>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <!-- ================================ SpeakerControllers Content End ======================== -->
            </tbody>
        </table>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
          <div class="d-flex align-items-center gap-2">
            <label class="mb-0 text-nowrap"><?php echo e(__('Per page')); ?>:</label>
            <form method="GET" action="<?php echo e(route('SpeakerControllers.index')); ?>" class="d-inline" id="per-page-form">
              <?php if(request('page')): ?>
                <input type="hidden" name="page" value="1">
              <?php endif; ?>
              <select name="per_page" class="form-control form-control-sm d-inline-block" style="width: auto;" onchange="this.form.submit()">
                <?php $__currentLoopData = $perPageOptions ?? [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($opt); ?>" <?php echo e(($perPage ?? 10) == $opt ? 'selected' : ''); ?>><?php echo e($opt); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </form>
            <span class="text-muted small">
              <?php echo e(__('Showing')); ?> <?php echo e($SpeakerControllers->firstItem() ?? 0); ?>–<?php echo e($SpeakerControllers->lastItem() ?? 0); ?> <?php echo e(__('of')); ?> <?php echo e($SpeakerControllers->total()); ?>

            </span>
          </div>
          <div class="pagination-wrap">
            <?php echo e($SpeakerControllers->withQueryString()->links('pagination::bootstrap-4')); ?>

          </div>
        </div>
      </div>
    </div>
    <!-- END card -->
  </div>
  <!-- END CONTAINER FLUID -->
</div>
<!-- END PAGE CONTENT -->

<!-- Delete confirmation modal (centered, English) -->
<style>
#deleteSpeakerModal .modal-dialog { margin: 15% auto; }
</style>
<div class="modal fade" id="deleteSpeakerModal" tabindex="-1" role="dialog" aria-labelledby="deleteSpeakerModalLabel" aria-hidden="true" data-form-id="">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteSpeakerModalLabel">
          <i class="fa fa-exclamation-triangle text-warning"></i> Confirm Delete
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <p class="mb-0" id="deleteSpeakerModalBody">Are you sure you want to delete this speaker?</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="deleteSpeakerModalConfirm">
          <i class="fa fa-trash"></i> Yes, Delete
        </button>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  function initDeleteModal() {
    var modal = document.getElementById('deleteSpeakerModal');
    var bodyEl = document.getElementById('deleteSpeakerModalBody');
    var confirmBtn = document.getElementById('deleteSpeakerModalConfirm');
    var backdrop = null;
    if (!modal || !bodyEl || !confirmBtn) return;

    function showModal(formId, speakerName) {
      modal.setAttribute('data-form-id', formId || '');
      bodyEl.innerHTML = 'Are you sure you want to delete <strong>' + (speakerName || 'this speaker') + '</strong>?';
      modal.classList.add('in');
      modal.style.display = 'block';
      modal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('modal-open');
      if (!backdrop) {
        backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop fade in';
        backdrop.style.position = 'fixed';
        backdrop.style.top = backdrop.style.left = backdrop.style.right = backdrop.style.bottom = '0';
        backdrop.style.zIndex = '1040';
        backdrop.style.backgroundColor = '#000';
        backdrop.style.opacity = '0.5';
        document.body.appendChild(backdrop);
      }
    }

    function hideModal() {
      modal.classList.remove('in');
      modal.style.display = 'none';
      modal.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('modal-open');
      if (backdrop && backdrop.parentNode) backdrop.parentNode.removeChild(backdrop);
    }

    document.addEventListener('click', function(e) {
      var btn = e.target.closest('.btn-delete-speaker');
      if (btn) {
        e.preventDefault();
        e.stopPropagation();
        showModal(btn.getAttribute('data-form-id'), btn.getAttribute('data-speaker-name'));
        return;
      }
      if (e.target === confirmBtn || e.target.closest('#deleteSpeakerModalConfirm')) {
        var formId = modal.getAttribute('data-form-id');
        hideModal();
        if (formId) {
          var form = document.getElementById(formId);
          if (form) form.submit();
        }
        return;
      }
      if (e.target === modal || e.target.classList.contains('close') || e.target.closest('[data-dismiss="modal"]')) {
        hideModal();
      }
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDeleteModal);
  } else {
    initDeleteModal();
  }
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/SpeakerControllers/index.blade.php ENDPATH**/ ?>