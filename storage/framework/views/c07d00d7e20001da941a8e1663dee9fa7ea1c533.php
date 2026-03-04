<?php $__env->startSection('Dashboard'); ?>

<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery/jquery-3.2.1.min.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/bootstrap/js/bootstrap.min.js')); ?>"></script>
<script>
    $(document).ready(function() {
        $('.btn-review').on('click', function() {
            // Ambil data dari row terpilih
            var row = $(this).closest('tr');
            var eventName = row.find('td:nth-child(1)').text();
            var speaker = row.find('td:nth-child(2)').text();
            var replacementSpeakers = row.find('td:nth-child(3)').text();
            var topic = row.find('td:nth-child(4)').text();
            var description = row.find('td:nth-child(5)').text();
            var category = row.find('td:nth-child(6)').text();
            var type = row.find('td:nth-child(7)').text();
            var date = row.find('td:nth-child(8)').text();
            var time = row.find('td:nth-child(9)').text();
            var address = row.find('td:nth-child(10)').text();
            var status = row.find('td:nth-child(11)').text();

            // Set data ke dalam modal
            $('#eventName').text(eventName);
            $('#speakerName').text(speaker);
            $('#replacementSpeakers').text(replacementSpeakers);
            $('#topic').text(topic);
            $('#description').text(description);
            $('#category').text(category);
            $('#type').text(type);
            $('#date').text(date);
            $('#time').text(time);
            $('#address').text(address);

            // Atur status
            $('#statusButton').text(status); // Mengisi teks tombol dengan status

            // Cek status untuk mengatur warna
            var statusColor;
            console.log("Status: ", status); // Debugging log

            if (status.trim() === 'Complate') {
                statusColor = '#4CAF50'; // Hijau
            } else if (status.trim() === 'Cancelled') {
                statusColor = '#f44336'; // Merah
            } else if (status.trim() === 'Soon') {
                statusColor = '#2196F3'; // Biru
              } else if (status.trim() === 'Paid') {
                statusColor = '#0D47A1';
            } else if (status.trim() === 'Transfered') {
                statusColor = '#FF5722';
            } else if (status.trim() === 'On Progress') {
                statusColor = '#FBC02D';
            } else {
                statusColor = '#cccccc'; // Abu-abu
            }

            // Ubah warna tombol status
            $('#statusButton').css('background-color', statusColor);
            $('#statusButton').css('color', 'white'); // Warna teks putih untuk kontras

            // Tampilkan modal
            $('#historyDetailModal').modal('show');
        });
    });
</script>

<div class="content">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?php echo e(url('admin')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
          <li class="breadcrumb-item active"><?php echo e(__('Reservations')); ?></li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="far fa-calendar-alt"></i> <?php echo e(__('Reservations')); ?>

                  <a href="<?php echo e(route('Reservations.create')); ?>" class="btn btn-tag btn-success btn-tag-rounded"><?php echo e(__('Add Reservation')); ?></a>
                </h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- END PAGE COVER -->

  <div class="container-fluid bg-white px-4 pb-4">
    <form method="GET" action="<?php echo e(route('Reservations.index')); ?>" class="m-b-15">
      <div class="row align-items-end">
        <div class="col-md-2 col-sm-4 m-b-10">
          <label class="control-label"><?php echo e(__('Status')); ?></label>
          <select name="status_id" class="form-control">
            <option value=""><?php echo e(__('All')); ?></option>
            <?php if(isset($Statuses)): ?>
            <?php $__currentLoopData = $Statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s->status_id); ?>" <?php echo e(request('status_id') == $s->status_id ? 'selected' : ''); ?>><?php echo e($s->status_name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
          </select>
        </div>
        <div class="col-md-2 col-sm-4 m-b-10">
          <label class="control-label"><?php echo e(__('From date')); ?></label>
          <input type="date" name="date_from" class="form-control" value="<?php echo e(request('date_from')); ?>">
        </div>
        <div class="col-md-2 col-sm-4 m-b-10">
          <label class="control-label"><?php echo e(__('To date')); ?></label>
          <input type="date" name="date_to" class="form-control" value="<?php echo e(request('date_to')); ?>">
        </div>
        <div class="col-md-2 col-sm-4 m-b-10">
          <button type="submit" class="btn btn-primary"><?php echo e(__('Filter')); ?></button>
          <a href="<?php echo e(route('Reservations.index')); ?>" class="btn btn-default"><?php echo e(__('Reset')); ?></a>
        </div>
        <div class="col-md-2 col-sm-4 m-b-10">
          <a href="<?php echo e(route('Reservations.index', array_merge(request()->only(['status_id','date_from','date_to','per_page']), ['export' => 'csv']))); ?>" class="btn btn-success"><?php echo e(__('Export CSV')); ?></a>
        </div>
      </div>
    </form>
    <div class="card card-transparent">
      <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <h5 class="card-title mb-0"><?php echo e(__('Table Reservations')); ?></h5>
        <div style="min-width: 220px; max-width: 320px;">
          <input type="text" id="search-table" class="form-control" placeholder="Search">
        </div>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover demo-table-search mb-0 w-100" id="tableWithSearch" style="table-layout: auto; width: 100%;">
            <thead>
              <tr>
                <th><?php echo e(__('No.')); ?></th>
                <th><?php echo e(__('Event Name')); ?></th>
                <th><?php echo e(__('Category')); ?></th>
                <th><?php echo e(__('Description')); ?></th>
                <th><?php echo e(__('Status')); ?></th>
                <th class="text-center" style="width: 1%; white-space: nowrap;"><?php echo e(__('Action')); ?></th>
              </tr>
            </thead>
            <tbody>
            <?php $__currentLoopData = $Reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td class="v-align-middle"><?php echo e($Reservations->firstItem() + $loop->index); ?></td>
              <td class="v-align-middle semi-bold">
                <p><?php echo e($Reservation->event_name); ?></p>
              </td>
              <td class="v-align-middle semi-bold">
                <p><?php echo e($Reservation->eventCategory?->event_category_name ?? '-'); ?></p>
              </td>
              <td class="v-align-middle semi-bold">
                <p><?php echo e(Str::limit($Reservation->description, 50)); ?></p>
              </td>
              <td class="v-align-middle">
                <?php
                  $statusName = $Reservation->status?->status_name ?? '-';
                ?>
                <?php if($statusName == 'Complate'): ?>
                    <button style="background-color: #4CAF50; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($statusName, 50)); ?>

                    </button>
                <?php elseif($statusName == 'Cancelled'): ?>
                    <button style="background-color: #f44336; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($statusName, 50)); ?>

                    </button>
                <?php elseif($statusName == 'Soon'): ?>
                    <button style="background-color: #2196F3; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($statusName, 50)); ?>

                    </button>
                <?php elseif($statusName == 'Paid'): ?>
                    <button style="background-color: #0D47A1; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($statusName, 50)); ?>

                    </button>
                <?php elseif($statusName == 'Transfered'): ?>
                    <button style="background-color: #FF5722; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($statusName, 50)); ?>

                    </button>
                <?php elseif($statusName == 'On Progress'): ?>
                    <button style="background-color: #FBC02D; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($statusName, 50)); ?>

                    </button>
                <?php else: ?>
                    <button style="background-color: #cccccc; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($statusName, 50)); ?>

                    </button>
                <?php endif; ?>
             </td>
              <td class="v-align-middle text-center">
                <div class="d-flex justify-content-center flex-nowrap align-items-center gap-2">
                    <a href="<?php echo e(route('Reservations.edit', $Reservation->slug)); ?>" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit">
                        <span><?php echo e(__('View')); ?></span>
                    </a>
                    <form action="<?php echo e(route('Reservations.destroy', $Reservation->event_id)); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-cons btn-animated from-top fa fa-remove" onclick="return confirm('<?php echo e(__('Are you sure you want to delete this item?')); ?>');">
                            <span><?php echo e(__('Reject')); ?></span>
                        </button>
                    </form>
                </div>
            </td>
              
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
        </table>
        </div>
        <?php echo $__env->make('Dashboard.partials.pagination', [
          'paginator' => $Reservations,
          'routeName' => 'Reservations.index',
          'perPageOptions' => $perPageOptions ?? [10, 25, 50, 100],
          'perPage' => $perPage ?? 10,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/Reservations/index.blade.php ENDPATH**/ ?>