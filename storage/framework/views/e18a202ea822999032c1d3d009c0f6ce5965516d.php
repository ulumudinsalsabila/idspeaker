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
            <div class="card p-4 shadow d-flex flex-grow-1 mb-5" style="height: 60em;">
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

                <form action="<?php echo e(route('register.agent.submit')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="role" id="role" value="speaker-agent">

                    <div class="form-group">
                        <label for="full_name">Nama Agent</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="form-group">
                        <label for="address">Alamat</label>
                        <input type="text" class="form-control" id="address" name="address" placeholder="Masukkan alamat anda" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Telepon</label>
                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Masukkan nomor telepon" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email anda" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Kata sandi</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi anda" required>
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

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Pages/Register/agent_register.blade.php ENDPATH**/ ?>