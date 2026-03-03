<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/login-register.css')); ?>" type="text/css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- ========================= Content Start ================================================ -->
<span class="display-zero" hidden><?php echo e($Locale = LaravelLocalization::getCurrentLocale()); ?></span>
<!-- ===========================================  content =================================== -->

<section class="hero-section set-bg"
	data-setbg="<?php echo e(asset('assets/images/bg-home/5.jpg')); ?>"
	style="background-position-y: 38%; padding-bottom: 10px; margin-top: -140px;">

<div class="container d-flex justify-content-center" style="margin-top:5em; margin-bottom:3em;">
    <div class="row w-100">
        <!-- Bagian Kiri -->
        <div class="col-md-5 flex-column justify-content-center welcome-logo">
            <h4 class="title-left">Selamat datang di</h4>
            <div class="mb-4">
                <img src="<?php echo e(asset('assets/images/logo-white.png')); ?>" alt="Lifeguru" class="img-fluid" style="width: 300px;">
            </div>
        </div>

        <!-- Bagian Kanan -->
        <div class="col-md-7 d-flex flex-column justify-content-center">
            <!-- Membungkus seluruh bagian dengan card -->
            <div class="card p-4 shadow d-flex flex-grow-1 mb-5">
                <h5 class="d-flex justify-content-start mt-2 ml-3"><strong>Nikmati berbagai fitur lainnya dengan daftar sebagai</strong></h5>

                <!-- Tab here -->
                <div class="d-flex ml-3 tab-menu">
                    <ul>
                        <li><a href="#" class="tab-link active" data-tab="user-reservation">User</a></li>
                        <li><a href="#" class="tab-link" data-tab="speaker-agen">Speaker / Agen</a></li>
                    </ul>
                </div>

                <div class="col-sm-12 pl-0 mt-2 ml-3 tab-content" style="flex: 0;">
                    <!-- Register User Reservation -->
                    <div id="user-reservation" class="tab-pane mt-4 active">
                        <form id="register-form" action="<?php echo e(route('register.user.submit')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="role" id="role" value="speaker-agent">
                            <div class="form-group">
                                <label for="full_name">Nama lengkap</label>
                                <input type="text" class="form-control <?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="full_name" name="full_name" placeholder="Masukkan nama lengkap" required>
                                <?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback">
                                        <?php echo e($message); ?>

                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="form-group">
                                <label for="phone">No Handphone</label>
                                <input type="text" class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="phone" name="phone" placeholder="Masukkan nomor handphone" required>
                                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback">
                                        <?php echo e($message); ?>

                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="email" name="email" placeholder="Masukkan email anda" required>
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback">
                                        <?php echo e($message); ?>

                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="form-group">
                                <label for="password">Kata sandi</label>
                                <input type="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="password" name="password" placeholder="Masukkan kata sandi anda" required>
                                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback">
                                        <?php echo e($message); ?>

                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">Konfirmasi kata sandi</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Masukkan kembali kata sandi anda" required>
                            </div>

                            <!-- Tombol Daftar -->
                            <div class="col-sm-12 pl-0 pr-0 justify-content-center mt-4">
                                <button type="submit" class="primary-btn top-btn"
                                        style="padding: 8px 16px; font-size: 12px; border-radius: 5px; font-weight: bold; width: 100%; height: 50px; border: none;">
                                    Daftar
                                </button>
                            </div>

                            <!-- Pesan sukses setelah submit -->
                            <?php if(session('success')): ?>
                                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                                    <?php echo e(session('success')); ?>

                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                        
                    <!-- Register Speaker / Agen -->
                    <div id="speaker-agen" class="tab-pane mt-5" style="display: none;">
                        <form id="role-form" method="GET">
                            <input type="hidden" name="role" id="role" value="">

                            <div style="display: grid; grid-template-columns: 1fr 1fr; row-gap: 5em; column-gap: 20px; justify-items: center; align-items: center;">
                                <!-- Tombol Personal (Kiri Atas) -->
                                <button type="button" class="primary-btn top-btn role-btn" data-role="personal"
                                        style="padding: 8px 16px; font-size: 12px; font-weight: bold; width: 10em; height: 55px; border: none; grid-area: 1 / 1;">
                                    Personal
                                </button>

                                <!-- Tombol Agent (Kanan Atas) -->
                                <button type="button" class="primary-btn top-btn role-btn" data-role="agent"
                                        style="padding: 8px 16px; font-size: 12px; font-weight: bold; width: 10em; height: 55px; border: none; grid-area: 1 / 2;">
                                    Agent
                                </button>

                                <!-- Tombol Company (Kiri Bawah) -->
                                <button type="button" class="primary-btn top-btn role-btn" data-role="company"
                                        style="padding: 8px 16px; font-size: 12px; font-weight: bold; width: 10em; height: 55px; border: none; grid-area: 2 / 1;">
                                    Company
                                </button>

                                <!-- Tombol Admin (Kanan Bawah) -->
                                <button type="button" class="primary-btn top-btn role-btn" data-role="admin"
                                        style="padding: 8px 16px; font-size: 12px; font-weight: bold; width: 10em; height: 55px; border: none; grid-area: 2 / 2;">
                                    Admin
                                </button>
                            </div>

                            <!-- Tombol Lanjut -->
                            <div class="d-flex justify-content-center" style="margin-top: 6em;">
                                <button type="submit" id="submit-btn" class="primary-btn top-btn" disabled
                                        style="padding: 8px 16px; font-size: 12px; border-radius: 5px; font-weight: bold; width: 45em; height: 50px; opacity: 0.5; border: none;">
                                    Lanjut
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Link ke login -->
                <div class="text-center mt-4 mb-4 link-register">
                    <h6>Sudah memiliki akun? <a href="<?php echo e(route('login')); ?>">Masuk di sini</a></h6>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('assets/js/login-register.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mantradx/idspeaker.com/resources/views/Pages/Register/choose_role.blade.php ENDPATH**/ ?>