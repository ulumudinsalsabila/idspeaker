<?php $__env->startSection('Dashboard'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    $(document).ready(function() {
        $('.btn-review').on('click', function() {
            // Ambil data dari row terpilih
            var row = $(this).closest('tr');
            var eventName = row.find('td:nth-child(1)').text();
            var category = row.find('td:nth-child(2)').text();
            var description = row.find('td:nth-child(3)').text();
            var price = row.find('td:nth-child(4)').text();
            var status = row.find('td:nth-child(6)').text();

            // Set data ke dalam modal
            $('#eventName').text(eventName);
            $('#category').text(category);
            $('#description').text(description);
            $('#price').text(price);

            // Atur status
            $('#statusButton').text(status); // Mengisi teks tombol dengan status

            // Cek status untuk mengatur warna
            var statusColor;

            if (status.trim() === 'completed') {
                statusColor = '#4CAF50'; // Hijau
            } else if (status.trim() === 'cancelled') {
                statusColor = '#f44336'; // Merah
            } else if (status.trim() === 'waiting_for_payment') {
                statusColor = '#2196F3'; // Biru
            } else if (status.trim() === 'paid') {
                statusColor = '#0D47A1'; // Biru gelap
            } else if (status.trim() === 'transfered') {
                statusColor = '#FF5722'; // Oranye
            } else if (status.trim() === 'on_process') {
                statusColor = '#FBC02D'; // Kuning
            } else if (status.trim() === 'payment_deadline') {
                statusColor = '#800080'; // Kuning
            } else if (status.trim() === 'requested') {
                statusColor = '#cccccc'; // Abu-abu
            } else {
                statusColor = '#000000'; // Hitam
            }

            // Ubah warna tombol status
            $('#statusButton').css('background-color', statusColor);
            $('#statusButton').css('color', 'white'); // Warna teks putih untuk kontras

            // Tampilkan modal
            $('#historyDetailModal').modal('show');
        });
    });
</script>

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
          <li class="breadcrumb-item active"><?php echo e(__('Histories')); ?></li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3>
                    <i class="fas fa-book"></i> <?php echo e(__('Histories')); ?>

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
        <div class="card-title"><?php echo e(__('Table History')); ?></div>
        <div class="float-right">
          <div class="col-xs-12">
            <input type="text" id="search-table" class="form-control" placeholder="<?php echo e(__('Search Histories')); ?>">
          </div>
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="card-body">
        <table class="table table-hover table-responsive" id="tableWithSearch">
            <thead>
                <tr>
                    <th><?php echo e(__('Event Name')); ?></th>
                    <th><?php echo e(__('Category')); ?></th>
                    <th><?php echo e(__('Description')); ?></th>
                    <th><?php echo e(__('Price')); ?></th>
                    <th><?php echo e(__('Poster')); ?></th>
                    <th class="text-center"><?php echo e(__('Status')); ?></th>
                    <th class="text-center"><?php echo e(__('Action')); ?></th>
                </tr>
            </thead>
            <tbody>
                <!-- ================================ History Content Start ======================== -->
                    <?php $__currentLoopData = $HistoryControllers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td class="v-align-middle semi-bold"><?php echo e(Str::limit($Event->event_name, 50)); ?></td>
                      <td class="v-align-middle"><?php echo e(Str::limit($Event->eventCategory->event_category_name ?? '', 50)); ?></td>
                      <td class="v-align-middle"><?php echo e(Str::limit($Event->description, 50)); ?></td>
                      <td class="v-align-middle"><?php echo e(Str::limit($Event->price, 50)); ?></td>
                      <td class="v-align-middle semi-bold">
                        <span class="thumbnail-wrapper d48 circul2 inline">
                        <?php if(isset($Event->event_poster)): ?>
                            <img src="<?php echo e(asset($Event->event_poster)); ?>" alt="<?php echo e($Event->event_name); ?>" class="img-fluid" width="32" height="32">
                        <?php else: ?>
                            <img src="<?php echo e(asset('default-image.jpg')); ?>" alt="<?php echo e(__('No image available')); ?>" class="img-fluid" width="32" height="32">
                        <?php endif; ?>
                        </span>
                    </td>
                    <td class="v-align-middle">
                        <?php
                            $statusName = $Event->status?->status_name;
                        ?>

                        <?php if($statusName == 'completed'): ?>
                            <button style="background-color: #4CAF50; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                <?php echo e(Str::limit($statusName, 50)); ?>

                            </button>
                        <?php elseif($statusName == 'cancelled'): ?>
                            <button style="background-color: #f44336; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                <?php echo e(Str::limit($statusName, 50)); ?>

                            </button>
                        <?php elseif($statusName == 'waiting_for_payment'): ?>
                            <button style="background-color: #2196F3; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                <?php echo e(Str::limit($statusName, 50)); ?>

                            </button>
                        <?php elseif($statusName == 'paid'): ?>
                            <button style="background-color: #0D47A1; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                <?php echo e(Str::limit($statusName, 50)); ?>

                            </button>
                        <?php elseif($statusName == 'transfered'): ?>
                            <button style="background-color: #FF5722; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                <?php echo e(Str::limit($statusName, 50)); ?>

                            </button>
                        <?php elseif($statusName == 'on_process'): ?>
                            <button style="background-color: #FBC02D; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                <?php echo e(Str::limit($statusName, 50)); ?>

                            </button>
                        <?php elseif($statusName == 'payment_deadline'): ?>
                            <button style="background-color: #800080; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                <?php echo e(Str::limit($statusName, 50)); ?>

                            </button>
                        <?php elseif($statusName == 'requested'): ?>
                            <button style="background-color: #cccccc; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                <?php echo e(Str::limit($statusName, 50)); ?>

                            </button>
                        <?php else: ?>
                            <button style="background-color: black; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                <?php echo e(__('Status Not Available')); ?>

                            </button>
                        <?php endif; ?>
                    </td>
                    <td class="v-align-middle text-center">
                        <div class="d-flex justify-content-center">
                          <a href="#" class="btn btn-complete btn-cons btn-animated btn-review from-left fa fa-eye mx-2">
                            <span><?php echo e(__('Review')); ?></span>
                          </a>
                        </div>
                      </td>
                        
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <!-- ================================ Historys Content End ======================== -->
            </tbody>
        </table>
        <div class="float-right">
          <!-- ====================== links Content Start ============================ -->
          <?php echo e($HistoryControllers->links()); ?>

          <!-- ====================== links Content End ============================ -->
        </div>
      </div>
    </div>
    <!-- END card -->
  </div>
  <!-- END CONTAINER FLUID -->
</div>
<!-- END PAGE CONTENT -->

<!-- Modal -->
<div class="modal fade" id="historyDetailModal" tabindex="-1" role="dialog" aria-labelledby="historyDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 20px rgba(0, 0, 0, 0.25);">
            <div class="modal-header" style="background-color: #0056b3; color: white; padding: 25px;">
                <h5 class="modal-title" id="historyDetailModalLabel" style="font-size: 1.75rem; font-weight: 700;">
                    <?php echo e(__('History Detail')); ?>

                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; font-size: 1.25rem;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 35px; background-color: #fafafa;">
                <table class="table table-borderless" style="font-size: 1rem; line-height: 1.8;">
                    <tbody>
                        <tr>
                            <th style="color: #0056b3; width: 30%; text-align: left; font-weight: 600;"><?php echo e(__('Event Name')); ?></th>
                            <td id="eventName" style="color: #444; font-weight: 500;"></td>
                        </tr>
                        <tr>
                            <th style="color: #0056b3; font-weight: 600;"><?php echo e(__('Category')); ?></th>
                            <td id="category" style="color: #444; font-weight: 500;"></td>
                        </tr>
                        <tr>
                            <th style="color: #0056b3; font-weight: 600;"><?php echo e(__('Description')); ?></th>
                            <td id="description" style="color: #444; font-weight: 500;"></td>
                        </tr>
                        <tr>
                            <th style="color: #0056b3; font-weight: 600;"><?php echo e(__('Price')); ?></th>
                            <td id="price" style="color: #444; font-weight: 500;"></td>
                        </tr>
                        <tr>
                            <th style="color: #0056b3; font-weight: 600;"><?php echo e(__('Poster')); ?></th>
                            <td class="v-align-middle semi-bold">
                                <span class="thumbnail-wrapper d48 circul2 inline">
                                    <?php if(isset($Event->img_poster)): ?>
                                        <img src="<?php echo e(asset($Event->img_poster)); ?>"
                                             alt="<?php echo e($Event->event_name); ?>"
                                             class="img-fluid image-preview"
                                             style="max-width: 150px; max-height: 200px; object-fit: cover; cursor: pointer;"
                                             data-bs-toggle="modal"
                                             data-bs-target="#imageModal"
                                             data-image="<?php echo e(asset($Event->img_poster)); ?>">
                                    <?php else: ?>
                                        <img src="<?php echo e(asset('default-image.jpg')); ?>"
                                             alt="<?php echo e(__('No image available')); ?>"
                                             class="img-fluid image-preview"
                                             style="max-width: 150px; max-height: 200px; object-fit: cover; cursor: pointer;"
                                             data-bs-toggle="modal"
                                             data-bs-target="#imageModal"
                                             data-image="<?php echo e(asset('default-image.jpg')); ?>">
                                    <?php endif; ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th style="color: #0056b3; font-weight: 600;"><?php echo e(__('Status')); ?></th>
                            <td>
                                <button id="statusButton" style="padding: 8px 15px; border: none; border-radius: 8px; font-size: 0.95rem; font-weight: bold; text-transform: uppercase; background-color: #28a745; color: white; transition: all 0.3s ease;">
                                    <?php echo e(__('Status Text')); ?>

                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer" style="background-color: #e9ecef; padding: 20px;">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; padding: 10px 20px; font-size: 1rem;"><?php echo e(__('Close')); ?></button>
            </div>
        </div>
    </div>
</div>



<?php $__env->stopSection(); ?>

<?php echo $__env->make('Dashboard.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mantradx/life-coach.id/resources/views/Dashboard/HistoryControllers/index.blade.php ENDPATH**/ ?>