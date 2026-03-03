<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/event-planner.css')); ?>" type="text/css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section" style="background-color: #f9f9f9;">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="breadcrumb-text">
					<h2><?php echo e(__('main.Event_Planner')); ?></h2>
					<div class="bt-option">						
						<span><?php echo e(__('main.Homepage')); ?> | </span>                        
						<span><?php echo e(__('main.Event_Planner')); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Breadcrumb Section End -->

<section class="book-section">
    <div class="container-sm">
        <div class="d-flex flex-column justify-content-center">
            <?php echo $__env->make('Pages.EventPlanner.forms', ['eventId' => null, 'uploadedFileUrl' => null], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>
</section>

<div class="info-saving-draft">
    <span id="text-draft"></span>
</div>

<div id="overlay">
    <div class="cv-spinner">
        <span class="spinner"></span>
        <p>Mohon tunggu</p>
    </div>
</div>

<!-- Modal Reservation Form -->
<div class="modal fade" id="guestFormModal" tabindex="-1" aria-labelledby="guestFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="guestFormModalLabel">Lengkapi Data Diri Anda</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa fa-times" style="font-size: 13pt;"></i></button>
        </div>
        <div class="modal-body">
            <p>
                Untuk melanjutkan reservasi, silakan isi data diri pada form berikut. Jika sudah memiliki akun, Anda dapat <a href="#">login di sini</a>. 
            </p>
            <form id="guestForm" data-url="<?php echo e(route('event-planner.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label required-symbol" for="fullname">Nama Lengkap</label>
                    <div class="col-sm-9">
                        <input type="text" id="fullname" name="fullname" style="width: 100%;">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label required-symbol" for="email">Email</label>
                    <div class="col-sm-9">
                        <input type="text" id="email" name="email" style="width: 100%;">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label required-symbol" for="phone_number">No Handphone</label>
                    <div class="col-sm-9">
                        <input type="text" id="phone_number" name="phone_number" style="width: 100%;">
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" id="submit-reservation" class="btn btn-solid btn-submit">Reservasi</button>
        </div>
        </div>
    </div>
</div>

<!-- Modal Reservation Success -->
<div class="modal fade" id="reservationSuccessModal" tabindex="-1" aria-labelledby="reservationSuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reservationSuccessModalLabel">Reservasi Berhasil</h5>
                <button type="button" class="btn-close" id="close-confirm" data-bs-dismiss="modal" data-target="<?php echo e(url('/')); ?>" aria-label="Close"><i class="fa fa-times" style="font-size: 13pt;"></i></button>
            </div>
            <div class="modal-body">
                <p>
                    Kami akan mengirimkan update terkait reservasi Anda melalui email Anda. Mohon untuk cek email Anda secara berkala. 
                </p>
            </div>
            <div class="modal-footer">
                <?php if(auth()->check()): ?>
                <a href="<?php echo e(url('/my-reservation')); ?>" class="link">Lihat reservasi saya</a>
                <?php else: ?>
                <a href="<?php echo e(url('/')); ?>" class="link">Kembali ke halaman utama</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    var stgEventKey = 'event';
    var stgReservationsKey = 'reservations';

    var priceFormula = <?php echo json_encode(config('system.status.price_formula'), 15, 512) ?>;
    var priceVariables = {
        'ppn': <?php echo json_encode(config('system.status.ppn') / 100 ?? 0, 15, 512) ?>,
        'margin': <?php echo json_encode(config('system.status.margin') / 100 ?? 0, 15, 512) ?>,
        'additional_cost': <?php echo json_encode(config('system.status.additional_cost') ?? 0, 15, 512) ?>,
        'discount': <?php echo json_encode(config('system.status.discount') / 100 ?? 0, 15, 512) ?>,
    };
</script>
<script src="<?php echo e(asset('assets/js/event-planner.js')); ?>"></script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mantradx/life-coach.id/resources/views/Pages/EventPlanner/index.blade.php ENDPATH**/ ?>