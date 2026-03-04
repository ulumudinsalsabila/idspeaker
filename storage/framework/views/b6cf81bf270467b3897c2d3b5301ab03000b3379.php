<?php $__env->startSection('Dashboard'); ?>
<?php
  $isEdit = isset($Event) && $Event;
  $event = $Event ?? null;
?>
<!-- START PAGE CONTENT -->
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item"><a href="<?php echo e(route('EventControllers.index')); ?>"><?php echo e(__('Package Program')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e($isEdit ? __('Edit Package') : __('Create Package')); ?></li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="far fa-calendar-alt"></i> <?php echo e($isEdit ? __('Edit Package') . ': ' . $event->event_name : __('Create Package Program')); ?></h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid container-fixed-lg bg-white">
    <?php if($errors->any()): ?>
    <div class="alert alert-danger alert-dismissible fade show">
      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span></button>
      <ul class="mb-0">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li><?php echo e($error); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
    </div>
    <?php endif; ?>

    <form action="<?php echo e($isEdit ? route('EventControllers.update', $event->slug) : route('EventControllers.store')); ?>" method="POST" enctype="multipart/form-data" id="package-form">
      <?php echo csrf_field(); ?>
      <?php if($isEdit): ?> <?php echo method_field('PATCH'); ?> <?php endif; ?>

      <div class="card card-transparent">
        <div class="card-header">
          <ul class="nav nav-tabs nav-tabs-simple card-header-tabs" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" data-toggle="tab" href="#tab-general" role="tab"><?php echo e(__('General')); ?></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-toggle="tab" href="#tab-detail-items" role="tab"><?php echo e(__('Detail Items')); ?></a>
            </li>
          </ul>
        </div>
        <div class="card-body tab-content">
          <div class="tab-pane fade show active" id="tab-general" role="tabpanel">
      <div class="card card-transparent card-header-transparent">
        <div class="card-header">
          <h5 class="card-title"><?php echo e(__('Basic Information')); ?></h5>
          <p class="text-muted small mb-0"><?php echo e(__('Name, category, and description of your package program.')); ?></p>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-8">
              <div class="form-group">
                <label for="event_name"><?php echo e(__('Package Name')); ?> <span class="text-danger">*</span></label>
                <input type="text" class="form-control <?php $__errorArgs = ['event_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="event_name" name="event_name" required
                  placeholder="<?php echo e(__('e.g. Leadership Workshop 2025, Digital Marketing Masterclass')); ?>"
                  value="<?php echo e(old('event_name', $event->event_name ?? '')); ?>">
                <?php $__errorArgs = ['event_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="form-group">
                <label for="event_category_id"><?php echo e(__('Category')); ?> <span class="text-danger">*</span></label>
                <select class="form-control <?php $__errorArgs = ['event_category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="event_category_id" name="event_category_id" required>
                  <option value=""><?php echo e(__('Choose category')); ?></option>
                  <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->event_category_id); ?>" <?php echo e(old('event_category_id', $event->event_category_id ?? '') == $cat->event_category_id ? 'selected' : ''); ?>>
                      <?php echo e($cat->event_category_name); ?>

                    </option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['event_category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div class="form-group">
                <label for="short_description"><?php echo e(__('Short Description / Tagline')); ?></label>
                <input type="text" class="form-control <?php $__errorArgs = ['short_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="short_description" name="short_description" maxlength="500"
                  placeholder="<?php echo e(__('One sentence summary for cards and listings (e.g. 2-day leadership bootcamp with top speakers)')); ?>"
                  value="<?php echo e(old('short_description', $event->short_description ?? '')); ?>">
                <?php $__errorArgs = ['short_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <small class="text-muted"><?php echo e(__('Optional. Shown in search results and package cards.')); ?></small>
              </div>
              <div class="form-group">
                <label for="summernote"><?php echo e(__('Full Description')); ?> <span class="text-danger">*</span></label>
                <div class="summernote-wrapper">
                  <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="summernote" name="description"
                    placeholder="<?php echo e(__('Describe what this package includes: topics, duration, who it is for, and what participants will get.')); ?>"><?php echo e(old('description', $event->description ?? '')); ?></textarea>
                </div>
                <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback d-block"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <small class="text-muted"><?php echo e(__('You can use bold, lists, and links. Content is stored as rich text.')); ?></small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card card-transparent">
        <div class="card-header">
          <h5 class="card-title"><?php echo e(__('Duration & Location')); ?></h5>
          <p class="text-muted small mb-0"><?php echo e(__('Helps clients quickly see how long the package runs and whether it is online or in-person.')); ?></p>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label for="location_type"><?php echo e(__('Location Type')); ?></label>
                <select class="form-control <?php $__errorArgs = ['location_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="location_type" name="location_type">
                  <option value=""><?php echo e(__('Select...')); ?></option>
                  <option value="online" <?php echo e(old('location_type', $event->location_type ?? '') == 'online' ? 'selected' : ''); ?>><?php echo e(__('Online')); ?></option>
                  <option value="offline" <?php echo e(old('location_type', $event->location_type ?? '') == 'offline' ? 'selected' : ''); ?>><?php echo e(__('Offline / In-person')); ?></option>
                  <option value="hybrid" <?php echo e(old('location_type', $event->location_type ?? '') == 'hybrid' ? 'selected' : ''); ?>><?php echo e(__('Hybrid')); ?></option>
                </select>
                <?php $__errorArgs = ['location_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label for="duration_days"><?php echo e(__('Duration (days)')); ?></label>
                <input type="number" class="form-control <?php $__errorArgs = ['duration_days'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="duration_days" name="duration_days" min="0" max="365" step="1"
                  placeholder="<?php echo e(__('e.g. 2')); ?>"
                  value="<?php echo e(old('duration_days', $event->duration_days ?? '')); ?>">
                <?php $__errorArgs = ['duration_days'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <small class="text-muted"><?php echo e(__('Optional. Number of days.')); ?></small>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label for="duration_sessions"><?php echo e(__('Number of sessions')); ?></label>
                <input type="number" class="form-control <?php $__errorArgs = ['duration_sessions'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="duration_sessions" name="duration_sessions" min="0" max="99" step="1"
                  placeholder="<?php echo e(__('e.g. 3')); ?>"
                  value="<?php echo e(old('duration_sessions', $event->duration_sessions ?? '')); ?>">
                <?php $__errorArgs = ['duration_sessions'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <small class="text-muted"><?php echo e(__('Optional. Total sessions.')); ?></small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card card-transparent">
        <div class="card-header">
          <h5 class="card-title"><?php echo e(__('Price')); ?></h5>
          <p class="text-muted small mb-0"><?php echo e(__('Package price in IDR. Enter numbers only or with formatting.')); ?></p>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="price"><?php echo e(__('Price (IDR)')); ?> <span class="text-danger">*</span></label>
                <input type="text" class="form-control <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="price" name="price" required
                  placeholder="<?php echo e(__('e.g. 5.000.000 or 5000000')); ?>"
                  value="<?php echo e(old('price', $event && $event->price ? number_format((int) preg_replace('/\D/', '', $event->price), 0, ',', '.') : '')); ?>">
                <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card card-transparent card-header-transparent">
        <div class="card-header">
          <h5 class="card-title"><?php echo e(__('Cover Image (Poster)')); ?></h5>
          <p class="text-muted small mb-0"><?php echo e(__('Optional. Image that represents your package (e.g. for listing and sharing).')); ?></p>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <?php if($isEdit && $event->event_poster): ?>
              <div class="mb-3">
                <p class="small text-muted"><?php echo e(__('Current poster')); ?>:</p>
                <img src="<?php echo e(asset($event->event_poster)); ?>" alt="" class="img-thumbnail" style="max-height: 120px;" onerror="this.style.display='none'">
              </div>
              <?php endif; ?>
              <div class="form-group">
                <label for="event_poster"><?php echo e($isEdit ? __('Replace poster (optional)') : __('Upload poster (optional)')); ?></label>
                <input type="file" class="form-control-file" id="event_poster" name="event_poster" accept="image/jpeg,image/png,image/jpg">
              </div>
            </div>
          </div>
        </div>
      </div>
          </div>
          <!-- Tab Detail Items -->
          <div class="tab-pane fade" id="tab-detail-items" role="tabpanel">
            <div class="card card-transparent card-header-transparent">
              <div class="card-header">
                <h5 class="card-title"><?php echo e(__('Detail Items')); ?></h5>
                <p class="text-muted small mb-0"><?php echo e(__('Optional. Add a list of items (e.g. agenda points, inclusions). Each item has a name and description.')); ?></p>
              </div>
              <div class="card-body">
                <div id="detail-items-container">
                  <?php
                    $detailItems = old('detail_items', $event && $event->detailItems ? $event->detailItems->map(fn($i) => ['item_name' => $i->item_name, 'description' => $i->description])->toArray() : []);
                    if (empty($detailItems)) $detailItems = [['item_name' => '', 'description' => '']];
                  ?>
                  <?php $__currentLoopData = $detailItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="detail-item-row card card-default m-b-2" data-index="<?php echo e($idx); ?>">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="small"><?php echo e(__('Item name')); ?></label>
                            <input type="text" class="form-control form-control-sm" name="detail_items[<?php echo e($idx); ?>][item_name]" placeholder="<?php echo e(__('e.g. Session 1: Introduction')); ?>" value="<?php echo e($item['item_name'] ?? ''); ?>">
                          </div>
                        </div>
                        <div class="col-md-7">
                          <div class="form-group">
                            <label class="small"><?php echo e(__('Description')); ?></label>
                            <textarea class="form-control form-control-sm" name="detail_items[<?php echo e($idx); ?>][description]" rows="2" placeholder="<?php echo e(__('Short description for this item')); ?>"><?php echo e($item['description'] ?? ''); ?></textarea>
                          </div>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                          <button type="button" class="btn btn-danger btn-sm btn-remove-detail-item" title="<?php echo e(__('Remove')); ?>"><i class="fa fa-trash"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" id="btn-add-detail-item"><i class="fa fa-plus"></i> <?php echo e(__('Add item')); ?></button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <script type="text/template" id="detail-item-row-tpl">
        <div class="detail-item-row card card-default m-b-2" data-index="__INDEX__">
          <div class="card-body">
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label class="small"><?php echo e(__('Item name')); ?></label>
                  <input type="text" class="form-control form-control-sm" name="detail_items[__INDEX__][item_name]" placeholder="<?php echo e(__('e.g. Session 1: Introduction')); ?>" value="">
                </div>
              </div>
              <div class="col-md-7">
                <div class="form-group">
                  <label class="small"><?php echo e(__('Description')); ?></label>
                  <textarea class="form-control form-control-sm" name="detail_items[__INDEX__][description]" rows="2" placeholder="<?php echo e(__('Short description for this item')); ?>"></textarea>
                </div>
              </div>
              <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm btn-remove-detail-item" title="<?php echo e(__('Remove')); ?>"><i class="fa fa-trash"></i></button>
              </div>
            </div>
          </div>
        </div>
      </script>

      <div class="card card-transparent">
        <div class="card-body">
          <button type="submit" class="btn btn-success btn-cons">
            <i class="fa fa-save"></i> <?php echo e($isEdit ? __('Update Package') : __('Create Package')); ?>

          </button>
          <a href="<?php echo e(route('EventControllers.index')); ?>" class="btn btn-default btn-cons"><?php echo e(__('Cancel')); ?></a>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
(function() {
  function initPriceFormat() {
    var el = document.getElementById('price');
    if (!el) return;
    function format(v) {
      var n = (v || '').replace(/\D/g, '');
      if (n.length === 0) return '';
      return n.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
    el.addEventListener('input', function() {
      var start = this.selectionStart, prev = this.value, len = prev.length;
      this.value = format(this.value);
      this.setSelectionRange(start + (this.value.length - len), start + (this.value.length - len));
    });
  }

  function initDetailItems() {
    var container = document.getElementById('detail-items-container');
    var tpl = document.getElementById('detail-item-row-tpl');
    var addBtn = document.getElementById('btn-add-detail-item');
    if (!container || !tpl || !addBtn) return;

    function getNextIndex() {
      var rows = container.querySelectorAll('.detail-item-row');
      var max = -1;
      rows.forEach(function(r) {
        var idx = parseInt(r.getAttribute('data-index'), 10);
        if (!isNaN(idx) && idx > max) max = idx;
      });
      return max + 1;
    }

    function addRow() {
      var idx = getNextIndex();
      var html = tpl.innerHTML.replace(/__INDEX__/g, idx);
      container.insertAdjacentHTML('beforeend', html);
    }

    container.addEventListener('click', function(e) {
      var btn = e.target.closest('.btn-remove-detail-item');
      if (btn) {
        e.preventDefault();
        var row = btn.closest('.detail-item-row');
        if (row) row.remove();
      }
    });

    addBtn.addEventListener('click', function(e) {
      e.preventDefault();
      addRow();
    });
  }

  function run() {
    initPriceFormat();
    initDetailItems();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run);
  else run();
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/EventControllers/form.blade.php ENDPATH**/ ?>