<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>IDSpeaker - Accelerate People Transformation</title>
	<!-- NEW TEMPLATE -->
	<meta charset="UTF-8">
	<meta name="description" content="Accelerate People Transformation">
	<meta name="title" content="IDSpeaker">

	<meta name="keywords" content="IDSpeaker, unica, creative, html">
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
	<link rel="stylesheet" href="<?php echo e(asset('assets/css/home.css')); ?>" type="text/css">
	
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

<body class="<?php echo e((request()->is('/') || request()->is('id') || request()->is('en')) ? 'page-home' : ''); ?> <?php echo $__env->yieldContent('body_class'); ?>" data-event-planner-url="<?php echo e(url('/event-planner')); ?>"
	data-logo-url="<?php echo e(asset('assets/images/logo.png')); ?>"
	data-logo-white-url="<?php echo e(asset('assets/images/logo-white.png')); ?>"
	data-select-placeholder="<?php echo e(__('main.Default_Select')); ?>">
	<!-- Page Preloder -->
	<div id="preloder">
		<div class="loader"></div>
	</div>

	<!-- Floating WhatsApp icon -->
	 
	<a href="<?php echo e(option('WhatsApp', 'https://wa.me/62895411149046')); ?>" class="whatsapp-float hidden" target="_blank" id="whatsappFloat" rel="noopener">
		<img src="<?php echo e(asset('assets/images/contact_whatsapp.png')); ?>" alt="WhatsApp" />
		<span class="whatsapp-text"><?php echo e(__('main.Contact_WhatsApp')); ?></span>
	</a>

	<div id="alert-container" class="position-fixed"></div>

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

	<!-- Select2 -->
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

	<!-- Bootstrap 5 (Popper + JS) -->
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

	<script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/i18n/jquery-ui-i18n.min.js"></script>
	<script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

	<script src="<?php echo e(asset('assets/js/layout.js')); ?>"></script>
	<script src="<?php echo e(asset('assets/js/footer-carousel.js')); ?>"></script>

	<?php echo $__env->yieldContent('scripts'); ?>
</body>

</html>
<?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/layouts/main.blade.php ENDPATH**/ ?>