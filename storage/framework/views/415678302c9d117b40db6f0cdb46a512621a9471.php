<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil - IDSpeaker</title>
</head>

<body style="font-family: Arial, sans-serif; color: #333; background-color: #f2f2f2; margin: 0; padding: 0;">
    <div>
        <!-- Header -->
        <div class="content" style="padding: 0;">
            <div class="header" style="text-align: center; padding: 1.5em;">
                <img src="https://idspeaker.com/assets/images/logo.png" alt="IDSpeaker Logo" style="max-width: 170px;">
            </div>
        </div>

        <!-- Content -->
        <div class="content" style="padding: 0;">
            <div class="container" style="max-width: 45%; margin: 0 auto; background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); margin-bottom: 20px;">
                <div class="booking-content" style="padding: 1.5em; border-radius: 3px; box-shadow: inset 0px 7px 0px 0px #f76363; font-size: 11pt; color: #555; line-height: 1.6; text-align: center;">
                    <h2 style="margin: 0; color: #f76363; margin-bottom: 1em; text-align: center;">Pendaftaran Berhasil!</h2>
                    <p style="padding: 0; margin: 0 0 0.5em 0;">Halo <strong><?php echo e($user->fullname); ?></strong>,</p>
                    <p style="padding: 0; margin: 0 0 0.5em 0;">Selamat datang di platform kami! Akun Anda telah berhasil dibuat. Sebelum dapat menggunakan semua fitur kami, silakan lakukan verifikasi email Anda terlebih dahulu.</p>
                    <p style="padding: 0; margin: 0 0 1em 0;">Klik tautan di bawah ini untuk memverifikasi email Anda:</p>
                    <p style="padding: 0; margin: 0 0 1em 0;">
                        <a href="http://127.0.0.1:8000/id/Dashboard/Reservations" class="button" style="display: inline-block; padding: 10px 20px; background-color: #f76363; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold;">Verifikasi Email</a>
                    </p>
                    <p style="padding: 0; margin: 0 0 0.5em 0;">Jika Anda tidak mendaftar, abaikan email ini.</p>
                    <p style="padding: 0;">Salam,</p>
                    <p><strong>IDspeaker</strong></p>
                </div>
            </div>

            <div class="footer" style="text-align: center; padding: 15px; font-size: 12px; color: #666;">
                <p style="padding: 0; margin: 0 0 0.5em 0;">&copy; 2024 IDSpeaker. Hak cipta dilindungi.</p>
            </div>
        </div>
    </body>
</html>
<?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/emails/welcome.blade.php ENDPATH**/ ?>