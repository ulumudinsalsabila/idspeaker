<?php $__env->startSection('Dashboard'); ?>
<?php if($message = Session::get('success')): ?>
<div class="pgn-wrapper" data-position="top-right">
  <div class="alert alert-success">
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    <span><?php echo e($message); ?></span>
  </div>
</div>
<?php endif; ?>

<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e(__('About Us')); ?></li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
                <h3><i class="fas fa-info-circle"></i> <?php echo e(__('Manage About Us Page')); ?></h3>
                <a href="<?php echo e(url('/about-us')); ?>" target="_blank" class="btn btn-default"><?php echo e(__('View page')); ?> <i class="fa fa-external-link"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid bg-white px-4 pb-4">
    
    <div class="card card-transparent m-b-20">
      <div class="card-header"><h5><?php echo e(__('Main content')); ?></h5></div>
      <div class="card-body">
        <form action="<?php echo e(route('About.updateMain')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PUT'); ?>
          <div class="row">
            <div class="col-md-12 form-group">
              <label><?php echo e(__('Breadcrumb title')); ?></label>
              <input type="text" name="breadcrumb_title" class="form-control" value="<?php echo e(old('breadcrumb_title', $main->breadcrumb_title)); ?>">
            </div>
            <div class="col-md-12 form-group">
              <label><?php echo e(__('Section title')); ?></label>
              <input type="text" name="section_title" class="form-control" value="<?php echo e(old('section_title', $main->section_title)); ?>">
            </div>
            <div class="col-md-12 form-group">
              <label><?php echo e(__('Section content')); ?></label>
              <textarea name="section_content" class="form-control" rows="5"><?php echo e(old('section_content', $main->section_content)); ?></textarea>
            </div>
            <div class="col-md-12 form-group">
              <label><?php echo e(__('Story section title')); ?></label>
              <input type="text" name="story_title" class="form-control" value="<?php echo e(old('story_title', $main->story_title)); ?>">
            </div>
            <div class="col-md-12 form-group">
              <label><?php echo e(__('Story section subtitle')); ?></label>
              <textarea name="story_subtitle" class="form-control" rows="2"><?php echo e(old('story_subtitle', $main->story_subtitle)); ?></textarea>
            </div>
            <div class="col-md-12 form-group">
              <label><?php echo e(__('Testimonial section title')); ?></label>
              <input type="text" name="testimonial_title" class="form-control" value="<?php echo e(old('testimonial_title', $main->testimonial_title)); ?>">
            </div>
            <div class="col-md-12 form-group">
              <label><?php echo e(__('Testimonial section subtitle')); ?></label>
              <textarea name="testimonial_subtitle" class="form-control" rows="2"><?php echo e(old('testimonial_subtitle', $main->testimonial_subtitle)); ?></textarea>
            </div>
            <div class="col-md-12">
              <button type="submit" class="btn btn-success"><?php echo e(__('Save main content')); ?></button>
            </div>
          </div>
        </form>
      </div>
    </div>

    
    <div class="card card-transparent m-b-20">
      <div class="card-header"><h5><?php echo e(__('Story / Timeline items')); ?></h5></div>
      <div class="card-body">
        <table class="table table-bordered table-hover">
          <thead>
            <tr>
              <th><?php echo e(__('Year')); ?></th>
              <th><?php echo e(__('Title')); ?></th>
              <th><?php echo e(__('Description')); ?></th>
              <th style="width:120px"><?php echo e(__('Action')); ?></th>
            </tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td><?php echo e($s->year); ?></td>
              <td><?php echo e(Str::limit($s->title, 40)); ?></td>
              <td><?php echo e(Str::limit($s->description, 60)); ?></td>
              <td>
                <a href="<?php echo e(route('About.editStory', $s->id)); ?>" class="btn btn-sm btn-primary"><?php echo e(__('Edit')); ?></a>
                <form action="<?php echo e(route('About.destroyStory', $s->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('<?php echo e(__('Delete this item?')); ?>');">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button type="submit" class="btn btn-sm btn-danger"><?php echo e(__('Delete')); ?></button>
                </form>
              </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" class="text-muted"><?php echo e(__('No story items yet.')); ?></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
        <form action="<?php echo e(route('About.storeStory')); ?>" method="POST" class="form-inline m-t-15">
          <?php echo csrf_field(); ?>
          <input type="text" name="year" class="form-control m-r-10" placeholder="<?php echo e(__('Year')); ?>" style="width:80px">
          <input type="text" name="title" class="form-control m-r-10" placeholder="<?php echo e(__('Title')); ?>" style="min-width:180px">
          <input type="text" name="description" class="form-control m-r-10" placeholder="<?php echo e(__('Description')); ?>" style="min-width:220px">
          <button type="submit" class="btn btn-success"><?php echo e(__('Add story')); ?></button>
        </form>
      </div>
    </div>

    
    <div class="card card-transparent m-b-20">
      <div class="card-header"><h5><?php echo e(__('Testimonials')); ?></h5></div>
      <div class="card-body">
        <table class="table table-bordered table-hover">
          <thead>
            <tr>
              <th><?php echo e(__('Name')); ?></th>
              <th><?php echo e(__('Role')); ?></th>
              <th><?php echo e(__('Quote')); ?></th>
              <th style="width:120px"><?php echo e(__('Action')); ?></th>
            </tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td><?php echo e($t->name); ?></td>
              <td><?php echo e($t->role); ?></td>
              <td><?php echo e(Str::limit($t->quote, 50)); ?></td>
              <td>
                <a href="<?php echo e(route('About.editTestimonial', $t->id)); ?>" class="btn btn-sm btn-primary"><?php echo e(__('Edit')); ?></a>
                <form action="<?php echo e(route('About.destroyTestimonial', $t->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('<?php echo e(__('Delete this item?')); ?>');">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button type="submit" class="btn btn-sm btn-danger"><?php echo e(__('Delete')); ?></button>
                </form>
              </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" class="text-muted"><?php echo e(__('No testimonials yet.')); ?></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
        <form action="<?php echo e(route('About.storeTestimonial')); ?>" method="POST" class="m-t-15">
          <?php echo csrf_field(); ?>
          <div class="row">
            <div class="col-md-3 form-group">
              <input type="text" name="name" class="form-control" placeholder="<?php echo e(__('Name')); ?>">
            </div>
            <div class="col-md-2 form-group">
              <input type="text" name="role" class="form-control" placeholder="<?php echo e(__('Role')); ?>">
            </div>
            <div class="col-md-3 form-group">
              <input type="text" name="image" class="form-control" placeholder="<?php echo e(__('Image path')); ?>">
            </div>
            <div class="col-md-3 form-group">
              <input type="text" name="quote" class="form-control" placeholder="<?php echo e(__('Quote')); ?>">
            </div>
            <div class="col-md-1 form-group">
              <button type="submit" class="btn btn-success"><?php echo e(__('Add')); ?></button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/About/edit.blade.php ENDPATH**/ ?>