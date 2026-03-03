<?php $__env->startSection('content'); ?>
<!-- ========================= Content Start ================================================ -->
<!-- ===========================================  content =================================== -->
<section class="hero-section set-bg"
	data-setbg="<?php echo e(asset('assets/images/bg-home/5.jpg')); ?>"
	style="background-position-y: 38%; padding-bottom: 10px; margin-top: -140px;">

<div class="container d-flex align-items-center justify-content-center" style="margin-top:5em; margin-bottom:3em;">
    <div class="row w-100">
        <!-- Bagian Kiri -->
        <div class="col-md-5 d-flex flex-column align-items-center justify-content-center text-center">
            <h4>Selamat datang di</h4>
            <div class="mb-4">
                <img src="<?php echo e(asset('assets/images/logo.png')); ?>" alt="Lifeguru" class="img-fluid" style="width: 300px;">
            </div>
        </div>

        <!-- Bagian Kanan -->
        <div class="col-md-7 d-flex flex-column justify-content-center">
            <!-- Membungkus seluruh bagian dengan card -->
            <div class="card p-4 shadow d-flex flex-grow-1 mb-5" style="height: 65em;">
                <h5 class="d-flex justify-content-start mt-2 ml-3">
                    <strong>Nikmati berbagai fitur lainnya dengan login sebagai</strong>
                </h5>

                <!-- Pilihan Event Planner dan Speaker Agent -->
                <div class="d-flex justify-content-start ml-2 mb-4">
                    <button type="button" class="btn-link custom-link text-dark" data-role="event-planner"
                        style="border: none; background: none; font-size: 16px; margin-right: 1em;">
                        Event Planner
                    </button>
                    <button type="button" class="btn-link custom-link text-primary" data-role="speaker-agent"
                        style="text-decoration: underline; border: none; background: none; font-size: 16px; font-weight: 500;">
                        Speaker Agent
                    </button>
                </div>

                <form action="<?php echo e(route('register.personal.submit')); ?>" method="POST">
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
                        <label for="address">Alamat</label>
                        <input type="text" class="form-control <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="address" name="address" placeholder="Masukkan alamat anda" required>
                        <?php $__errorArgs = ['address'];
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
                        <label for="profession">Profesi</label>
                        <input type="text" class="form-control <?php $__errorArgs = ['profession'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="profession" name="profession" placeholder="Masukkan profesi anda" required>
                        <?php $__errorArgs = ['profession'];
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
                        <label for="phone">Telepon</label>
                        <input type="text" class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="phone" name="phone" placeholder="Masukkan nomor telepon" required>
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
                    <div class="d-flex justify-content-center mt-5">
                        <button type="submit" class="primary-btn top-btn"
                                style="padding: 8px 16px; font-size: 12px; border-radius: 5px; font-weight: bold; width: 45em; height: 50px; border: none;">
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

                <!-- Link ke login -->
                <div class="text-center mt-5">
                    <h6>Sudah memiliki akun? <a href="<?php echo e(route('login')); ?>">Masuk di sini</a></h6>
                </div>
            </div>
        </div>
    </div>
</div>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Pages/Register/personal_register.blade.php ENDPATH**/ ?>