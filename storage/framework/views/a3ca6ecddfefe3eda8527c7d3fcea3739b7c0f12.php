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
            <div class="card p-4 shadow d-flex flex-grow-1 mb-5" style="max-height: 52em;">
                <h5 class="d-flex justify-content-start mt-2 ml-3"><strong>Nikmati berbagai fitur lainnya dengan login sebagai</strong></h5>

                <div class="d-flex ml-3">
                    <!-- Register User Reservation -->
                    <div id="user-login" class="col-sm-12 pl-0 mt-3">
                        <form role="form" method="POST" action="<?php echo e(route('login')); ?>">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="role" id="role" value="speaker-agent">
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

                            <div class="form-group mb-5">
                                <input type="checkbox" name="remember" class="checkbox-remember" id="checkbox1" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                                <label for="checkbox1" class="label-remember"> &nbsp;<?php echo e(__('main.Remember_Me')); ?></label>
                                <div class="login-remember">
                                    <a href="<?php echo e(route('password.request')); ?>"><?php echo e(__('main.Forgot_Password')); ?></a>
                                </div>
                            </div>
                            
                            <div class="col-sm-12 pl-0 pr-0 mt-4 mb-4">
                                <button type="submit" class="primary-btn top-btn"
                                        style="padding: 8px 16px; font-size: 12px; border-radius: 5px; font-weight: bold; width: 100%; height: 50px; border: none;">
                                    Masuk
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
                </div>

                <!-- Link ke login -->
                <div class="text-center mb-4 link-register">
                    <h6>Belum memiliki akun? <a href="<?php echo e(route('register')); ?>">Daftar di sini</a></h6>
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

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Pages/Login/login.blade.php ENDPATH**/ ?>