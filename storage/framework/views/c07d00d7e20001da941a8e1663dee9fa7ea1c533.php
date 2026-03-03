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

  <div class="container-fluid container-fixed-lg bg-white">
    <div class="card card-transparent">
      <div class="card-header">
        <div class="card-title"><?php echo e(__('Table Reservations')); ?></div>
        <div class="pull-right">
          <input type="text" id="search-table" class="form-control pull-right" placeholder="Search">
        </div>
        <div class="clearfix"></div>
      </div>

      <div class="card-body">
        <table class="table table-hover demo-table-search table-responsive-block" id="tableWithSearch">
          <thead>
            <tr>
              <th><?php echo e(__('Event Name')); ?></th>
              <th><?php echo e(__('Category')); ?></th>
              <th><?php echo e(__('Description')); ?></th>
              <th><?php echo e(__('Status')); ?></th>
              <th class="text-center"><?php echo e(__('Action')); ?></th>
            </tr>
          </thead>
          <tbody>
            <?php $__currentLoopData = $Reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td class="v-align-middle semi-bold">
                <p><?php echo e($Reservation->event_name); ?></p>
              </td>
              <td class="v-align-middle semi-bold">
                <p><?php echo e($Reservation->eventCategory->event_category_name); ?></p>
              </td>
              <td class="v-align-middle semi-bold">
                <p><?php echo e(Str::limit($Reservation->description, 50)); ?></p>
              </td>
              <td class="v-align-middle">
                <?php if($Reservation->status->status_name == 'Complate'): ?>
                    <button style="background-color: #4CAF50; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($Reservation->status->status_name, 50)); ?>

                    </button>
                <?php elseif($Reservation->status->status_name == 'Cancelled'): ?>
                    <button style="background-color: #f44336; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($Reservation->status->status_name, 50)); ?>

                    </button>
                <?php elseif($Reservation->status->status_name == 'Soon'): ?>
                    <button style="background-color: #2196F3; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($Reservation->status->status_name, 50)); ?>

                    </button>
                    <?php elseif($Reservation->status->status_name == 'Paid'): ?>
                    <button style="background-color: #0D47A1; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($Reservation->status->status_name, 50)); ?>

                    </button>
                    <?php elseif($Reservation->status->status_name == 'Transfered'): ?>
                    <button style="background-color: #FF5722; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($Reservation->status->status_name, 50)); ?>

                    </button>
                    <?php elseif($Reservation->status->status_name == 'On Progress'): ?>
                    <button style="background-color: #FBC02D; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($Reservation->status->status_name, 50)); ?>

                    </button>
                <?php else: ?>
                    <button style="background-color: #cccccc; color: white; padding: 5px 10px; border: none; border-radius: 5px;">
                        <?php echo e(Str::limit($Reservation->status->status_name, 50)); ?>

                    </button>
                <?php endif; ?>
             </td>
              <td class="v-align-middle text-center">
                <div class="d-flex justify-content-center">
                    <a href="<?php echo e(route('Reservations.edit', $Reservation->slug)); ?>" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit mx-2">
                        <span><?php echo e(__('View')); ?></span>
                    </a>
                    <form action="<?php echo e(route('Reservations.destroy', $Reservation->event_id)); ?>" method="POST" class="d-inline mx-2">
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
        <div class="pull-right">
          <?php echo e($Reservations->links()); ?>

        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/Reservations/index.blade.php ENDPATH**/ ?>