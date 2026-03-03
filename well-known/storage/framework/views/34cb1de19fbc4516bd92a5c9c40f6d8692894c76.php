<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Life Guru - Accelerate People Transformation</title>
	<!-- NEW TEMPLATE -->
	<meta charset="UTF-8">
	<meta name="description" content="Accelerate People Transformation">
	<meta name="title" content="Life Guru">

	<meta name="keywords" content="Lifeguru, unica, creative, html">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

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
	
	<!-- Include jQuery Timepicker CSS -->
	<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-ui-dist@1.12.1/jquery-ui.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
	
	<!-- AOS CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
	
	<!-- AOS JS -->
	<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
	<script src="<?php echo e(asset('assets/js/helper.js')); ?>"></script>

	<!-- Site Title -->
	<title><?php echo option('SiteTitle'); ?></title>
	
	<!-- Include css here -->
    <?php echo $__env->yieldContent('css'); ?>
</head>

<body>
	<!-- Page Preloder -->
	<div id="preloder">
		<div class="loader"></div>
	</div>

	<!-- Floating WhatsApp icon -->
	 
	<a href="https://wa.me/+62895411149046" class="whatsapp-float hidden" target="_blank" id="whatsappFloat" >
		<img src="<?php echo e(asset('assets/images/contact_whatsapp.png')); ?>" alt="WhatsApp" />
		<span class="whatsapp-text"><?php echo e(__('main.Contact_WhatsApp')); ?></span>
	</a>

	<div id="alert-container" class="position-fixed" style="top: 20px; right: 20px; z-index: 1051;">
	</div>

	<div id="unsaved-draft-btn" class="floating-btn"></div>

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
	<!-- <script src="<?php echo e(asset('assets/js/jquery-3.3.1.min.js')); ?>"></script> -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="<?php echo e(asset('assets/js/bootstrap.min.js')); ?>"></script>
	<script src="<?php echo e(asset('assets/js/jquery.magnific-popup.min.js')); ?>"></script>
	<script src="<?php echo e(asset('assets/js/jquery.countdown.min.js')); ?>"></script>
	<script src="<?php echo e(asset('assets/js/jquery.slicknav.js')); ?>"></script>
	<script src="<?php echo e(asset('assets/js/owl.carousel.min.js')); ?>"></script>
	<script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>
	<!-- ===========================================  content =================================== -->

    <!-- Include jQuery (required for Select2) -->
    <!-- Include Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Include Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Bootstrap JS (with Popper.js for modal functionality) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

	<!-- Include jQuery Timepicker JS -->
	<script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>

	<!-- Include jQuery Datepicker JS -->
	<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script> 
	<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jqueryui/1.7.2/i18n/jquery-ui-i18n.min.js"></script>

	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
	<script>


		const whatsappFloat = document.getElementById("whatsappFloat");

		window.addEventListener("scroll", function () {
			const scrollTop = window.scrollY || document.documentElement.scrollTop;
			const documentHeight = document.documentElement.scrollHeight;
			const windowHeight = window.innerHeight;
			const halfPage = (documentHeight - windowHeight) / 3;

			if (scrollTop >= halfPage) {
				whatsappFloat.classList.remove("hidden");
			} else {
				whatsappFloat.classList.add("hidden");
			}
		});
		

		var userLogin = <?php echo json_encode(auth()->user(), 15, 512) ?>;
		if (window.location.pathname === '/id' || window.location.pathname === '/' || window.location.pathname === '/en' ||

window.location.pathname === '/id/' || window.location.pathname === '/en/'

		) {
			// Ensure the code runs only on the specified home pages

			window.addEventListener('scroll', function() {
				const parallaxHeader = document.querySelector('.header-section');
				const triggerSection = document.querySelector('.header-trigger');
				const logoHeader = document.getElementById('logo-header'); // Select the logo element

				let offset = window.pageYOffset;

				// Parallax effect
				parallaxHeader.style.backgroundPositionY = offset * 0.5 + 'px';

				// Background change after passing the trigger section
				const triggerPoint = triggerSection.offsetTop;
				if (offset >= triggerPoint) {
					parallaxHeader.classList.add('sticky');
					logoHeader.src = "<?php echo e(asset('assets/images/logo.png')); ?>";

				} else {
					parallaxHeader.classList.remove('sticky');
					logoHeader.src = "<?php echo e(asset('assets/images/logo-white.png')); ?>";

				}
			});
		}else{
			const logoHeader = document.getElementById('logo-header'); // Select the logo element
			logoHeader.src = "<?php echo e(asset('assets/images/logo.png')); ?>";	
		}

		document.addEventListener('DOMContentLoaded', function() {
			const unsavedDraftBtn = document.getElementById('unsaved-draft-btn');
			const pathSegments = window.location.pathname.split('/');
			const lastSegment = pathSegments[pathSegments.length - 1];

			function updateButtonVisibility() {
				var draftEvent = JSON.parse(localStorage.getItem('event')) || {};
				var draftSpeaker = JSON.parse(localStorage.getItem('reservations')) || [];

				if ((!$.isEmptyObject(draftEvent) || draftSpeaker.length > 0) && lastSegment !== 'event-planner') {
					unsavedDraftBtn.style.display = 'flex';
				} else {
					unsavedDraftBtn.style.display = 'none';
				}
			}

			unsavedDraftBtn.addEventListener('click', function() {
				window.location.href = `<?php echo e(url('/event-planner')); ?>`;
			});

			function updateButtonText() {
				if (window.innerWidth <= 768) {
					unsavedDraftBtn.innerHTML = '<i class="fa fa-pencil-square-o" aria-hidden="true"></i> Draft';
				} else {
					unsavedDraftBtn.innerHTML = 'Draft Acara';
				}
			}
			
			updateButtonVisibility();
			updateButtonText();
			window.addEventListener('resize', updateButtonText);
			window.addEventListener('storage', updateButtonVisibility);
		});

        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "<?php echo e(__('main.Default_Select')); ?>",
                allowClear: true,
            });
        });


    </script>
	
	<!-- Include scripts here -->
    <?php echo $__env->yieldContent('scripts'); ?>
</body>

</html>
<?php /**PATH /Volumes/Data/Kerja/IDSpeakerNew/idspeakers/Evenio/resources/views/layouts/main.blade.php ENDPATH**/ ?>