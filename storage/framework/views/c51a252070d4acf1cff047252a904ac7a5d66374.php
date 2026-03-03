<!DOCTYPE html>
<html lang="zxx">

<head>
	<!-- NEW TEMPLATE -->
	<meta charset="UTF-8">
	<meta name="description" content="IDSpeaker - Best Platform Find Speakers">
	<meta name="keywords" content="IDSpeaker, unica, creative, html">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">

	<link rel="icon" type="image/png" sizes="192x192"  href="<?php echo e(asset('assets/images/icon.png')); ?>">
	<link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('assets/images/icon.png')); ?>">
	<link rel="icon" type="image/png" sizes="96x96" href="<?php echo e(asset('assets/images/icon.png')); ?>">
	<link rel="icon" type="image/png" sizes="16x16" href="<?php echo e(asset('assets/images/icon.png')); ?>">

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css?family=Work+Sans:400,500,600,700,800,900&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">

	<!-- Css Styles  -->
	<link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" type="text/css">
	<link rel="stylesheet" href="<?php echo e(asset('assets/css/font-awesome.min.css')); ?>" type="text/css">
	<link rel="stylesheet" href="<?php echo e(asset('assets/css/elegant-icons.css')); ?>" type="text/css">
	<link rel="stylesheet" href="<?php echo e(asset('assets/css/owl.carousel.min.css')); ?>" type="text/css">
	<link rel="stylesheet" href="<?php echo e(asset('assets/css/magnific-popup.css')); ?>" type="text/css">
	<link rel="stylesheet" href="<?php echo e(asset('assets/css/slicknav.min.css')); ?>" type="text/css">
	<link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>" type="text/css">
	<link rel="stylesheet" href="<?php echo e(asset('assets/css/custom-global.css')); ?>" type="text/css">

	<!-- Site Title -->
	<title><?php echo option('SiteTitle'); ?></title>
</head>

<body>
	<!-- Page Preloder -->
	<div id="preloder">
		<div class="loader"></div>
	</div>

	<!-- Floating WhatsApp icon -->
	<a href="https://wa.me/+62895411149046" class="whatsapp-float" target="_blank">
		<img src="<?php echo e(asset('assets/images/contact_whatsapp.png')); ?>" alt="WhatsApp" />
		<span class="whatsapp-text"><?php echo e(__('main.Contact_WhatsApp')); ?></span>
	</a>

	<?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

	<!--********************************************************-->
	<!--********************** SITE Content *********************-->
	<!--********************************************************-->
	<?php echo $__env->yieldContent('content'); ?>
	<!--********************************************************-->
	<!--********************** SITE Content *********************-->
	<!--********************************************************-->

	<?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

	<!-- Js Plugins -->
	<script src="<?php echo e(asset('assets/js/jquery-3.3.1.min.js')); ?>"></script>
	<script src="<?php echo e(asset('assets/js/bootstrap.min.js')); ?>"></script>
	<script src="<?php echo e(asset('assets/js/jquery.magnific-popup.min.js')); ?>"></script>
	<script src="<?php echo e(asset('assets/js/jquery.countdown.min.js')); ?>"></script>
	<script src="<?php echo e(asset('assets/js/jquery.slicknav.js')); ?>"></script>
	<script src="<?php echo e(asset('assets/js/owl.carousel.min.js')); ?>"></script>
	<script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>
	<!-- ===========================================  content =================================== -->

    <!-- Include jQuery (required for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Include Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Include Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Bootstrap JS (with Popper.js for modal functionality) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <script>
		window.addEventListener('scroll', function() {
			const parallaxHeader = document.querySelector('.header-section');
			const triggerSection = document.querySelector('.header-trigger');
			let offset = window.pageYOffset;

			// Parallax effect
			parallaxHeader.style.backgroundPositionY = offset * 0.5 + 'px';

			// Background change after passing the trigger section
			const triggerPoint = triggerSection.offsetTop;
			if (offset >= triggerPoint) {
				parallaxHeader.classList.add('sticky');
			} else {
				parallaxHeader.classList.remove('sticky');
			}
		});

        $(document).ready(function() {
			function formatSpeaker (value) {
				if (!value.id) {
					return value.text;
				}

				var $value = $(
					`<span style="font-size: 14px;"><strong>${value.text}</strong></span><br>
					<span class="topic-badge-select2">Topic A</span>
					<span class="topic-badge-select2">Topic B</span>`
				);
				return $value;
			}

            $('.new-schedule').click(function() {
                // Clone the set-schedule div and append it to the wrapper-book
                var newSchedule = $('.set-schedule').first().clone();
                newSchedule.find('input').val(''); // Clear input fields
                newSchedule.find('select').val(''); // Clear select fields
                $('.clone').append(newSchedule);

                // bugs
                // $('.topic').select2({
                //     placeholder: "Select topic", // Optional placeholder
                //     allowClear: true,
                // });

                // $('.speakers').select2({
                //     placeholder: "Select main speaker", // Optional placeholder
                //     allowClear: true,
                // });

                // $('.backup-speaker').select2({
                //     placeholder: "Select backup speakers", // Optional placeholder
                //     allowClear: true,
                // });
            });

            $('.category').select2({
                placeholder: "<?php echo e(__('main.Select_Category')); ?>",
                allowClear: true,
            });

			$('.topic').select2({
				placeholder: "<?php echo e(__('main.Select_Topic')); ?>",
				allowClear: true,
			});

            $('.speakers').select2({
                placeholder: "<?php echo e(__('main.Select_Main_Speaker')); ?>",
                allowClear: true,
				templateResult: formatSpeaker
            });

            $('.backup-speaker').select2({
                placeholder: "<?php echo e(__('main.Select_Backup_Speaker')); ?>",
                allowClear: true,
				templateResult: formatSpeaker
            });

            $('.btn-book').click(function() {
                $('#bookingModal').modal('show');
            });

			$('.btn-toggle').click(function() {
				$(this).find('.btn').toggleClass('active');

				if ($(this).find('.btn-primary').length>0) {
					$(this).find('.btn').toggleClass('btn-primary');
				}

				$(this).find('.btn').toggleClass('btn-default');
			});

			$('#btn-online').on('click', function() {
				$('#address-group').hide();
			});

			$('#btn-offline').on('click', function() {
				$('#address-group').show();
			});
        });
    </script>
</body>

</html>
<?php /**PATH /home/muhajir/Documents/idspeakers/Evenio/resources/views/layouts/main.blade.php ENDPATH**/ ?>