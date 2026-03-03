<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
	<meta name="description" content="IDSpeaker - <?php echo e(__('main.Sign_In')); ?>">

	<link rel="icon" type="image/png" sizes="192x192" href="<?php echo e(asset('assets/images/icon.png')); ?>">
	<link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('assets/images/icon.png')); ?>">

	<link href="https://fonts.googleapis.com/css?family=Work+Sans:400,500,600,700&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" type="text/css">
	<link rel="stylesheet" href="<?php echo e(asset('assets/css/font-awesome.min.css')); ?>" type="text/css">
	<link rel="stylesheet" href="<?php echo e(asset('assets/css/custom-global.css')); ?>" type="text/css">

	<title><?php echo option('SiteTitle', 'IDSpeaker'); ?> - <?php echo e(__('main.Sign_In')); ?></title>

	<?php echo $__env->yieldContent('css'); ?>
</head>
<body class="page-login <?php echo $__env->yieldContent('body_class'); ?>">
	<?php echo $__env->yieldContent('content'); ?>

	<script src="<?php echo e(asset('assets/js/jquery-3.3.1.min.js')); ?>"></script>
	<script src="<?php echo e(asset('assets/js/bootstrap.min.js')); ?>"></script>
	<?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/layouts/auth.blade.php ENDPATH**/ ?>