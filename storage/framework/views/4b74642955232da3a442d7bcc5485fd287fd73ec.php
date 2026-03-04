<!DOCTYPE html>
<html lang="en">
<head>
<!-- ===================================== Meta site ================================================ -->
<meta charset="utf-8">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no">
<!-- ====== Laravel description site edit delete from admin panel ================== -->
<meta name="description" content="<?php echo e(option('MetaDescription')); ?>">
<!-- ====== Laravel author site edit delete from admin panel ====================== -->
<meta name="author" content="<?php echo e(option('Metaauthor')); ?>">
<!-- ====== Laravel keywords site edit delete from admin panel ================== -->
<meta name="keywords" content="<?php echo e(option('MetaKeyWords')); ?>">
<!-- ====== Laravel robots site edit delete from admin panel ================== -->
<meta name="robots" content="<?php echo e(option('Metarobots')); ?>">
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
<meta name="theme-color" content="#ffffff">
<title><?php echo e(option('SiteTitle')); ?></title>
<!-- ====== Laravel favicon icon ================== -->
<link rel="apple-touch-icon" sizes="57x57" href="<?php echo e(asset('Dashboard/assets/img/Favicon/favicon.png')); ?>">
<link rel="apple-touch-icon" sizes="60x60" href="<?php echo e(asset('Dashboard/assets/img/Favicon/favicon.png')); ?>">
<link rel="apple-touch-icon" sizes="72x72" href="<?php echo e(asset('Dashboard/assets/img/Favicon/favicon.png')); ?>">
<link rel="apple-touch-icon" sizes="76x76" href="<?php echo e(asset('Dashboard/assets/img/Favicon/favicon.png')); ?>">
<link rel="apple-touch-icon" sizes="114x114" href="<?php echo e(asset('Dashboard/assets/img/Favicon/favicon.png')); ?>">
<link rel="apple-touch-icon" sizes="120x120" href="<?php echo e(asset('Dashboard/assets/img/Favicon/favicon.png')); ?>">
<link rel="apple-touch-icon" sizes="144x144" href="<?php echo e(asset('Dashboard/assets/img/Favicon/favicon.png')); ?>">
<link rel="apple-touch-icon" sizes="152x152" href="<?php echo e(asset('Dashboard/assets/img/Favicon/favicon.png')); ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?php echo e(asset('Dashboard/assets/img/Favicon/favicon.png')); ?>">
<link rel="icon" type="image/png" sizes="192x192"  href="<?php echo e(asset('Dashboard/assets/img/Favicon/favicon.png')); ?>">
<link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('Dashboard/assets/img/Favicon/favicon.png')); ?>">
<link rel="icon" type="image/png" sizes="96x96" href="<?php echo e(asset('Dashboard/assets/img/Favicon/favicon.png')); ?>">
<link rel="icon" type="image/png" sizes="16x16" href="<?php echo e(asset('Dashboard/assets/img/Favicon/favicon.png')); ?>">
<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700&display=swap" rel="stylesheet">
<link href="<?php echo e(asset('Dashboard/assets/plugins/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/font-awesome/css/font-awesome.css')); ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/jquery-scrollbar/jquery.scrollbar.css')); ?>" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/select2/css/select2.min.css')); ?>" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/switchery/css/switchery.min.css')); ?>" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/nvd3/nv.d3.min.css')); ?>" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/mapplic/css/mapplic.css')); ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/rickshaw/rickshaw.min.css')); ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/bootstrap-datepicker/css/datepicker3.css')); ?>" rel="stylesheet" type="text/css" media="screen">
<link href="<?php echo e(asset('Dashboard/assets/plugins/jquery-metrojs/MetroJs.css')); ?>" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/jquery-datatable/media/css/dataTables.bootstrap.min.css')); ?>" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/jquery-datatable/extensions/FixedColumns/css/dataTables.fixedColumns.min.css')); ?>" type="text/css"  />
<link href="<?php echo e(asset('Dashboard/assets/plugins/datatables-responsive/css/datatables.responsive.css')); ?>" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/bootstrap3-wysihtml5/bootstrap3-wysihtml5.min.css')); ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/dropzone/css/dropzone.css')); ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/codrops-dialogFx/dialog.css')); ?>" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/codrops-dialogFx/dialog-sandra.css')); ?>" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/owl-carousel/assets/owl.carousel.css')); ?>" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/jquery-nouislider/jquery.nouislider.css')); ?>" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/codrops-stepsform/css/component.css')); ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/bootstrap-tag/bootstrap-tagsinput.css')); ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/jquery-menuclipper/jquery.menuclipper.css')); ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo e(asset('Dashboard/assets/plugins/summernote/css/summernote.css')); ?>" rel="stylesheet" type="text/css" media="screen">
<link href="<?php echo e(asset('Dashboard/assets/plugins/bootstrap-daterangepicker/daterangepicker-bs3.css')); ?>" rel="stylesheet" type="text/css" media="screen">
<link href="<?php echo e(asset('Dashboard/assets/plugins/bootstrap-timepicker/bootstrap-timepicker.min.css')); ?>" rel="stylesheet" type="text/css" media="screen">
  <link href="<?php echo e(asset('Dashboard/assets/Fontawesome/css/all.css')); ?>" rel="stylesheet"> <!--load all styles -->
<link href="<?php echo e(asset('Dashboard/assets/css/icons.css')); ?>" rel="stylesheet" type="text/css" class="main-stylesheet"/>
<link href="<?php echo e(asset('Dashboard/assets/css/style.css')); ?>" rel="stylesheet" type="text/css" class="main-stylesheet"/>
</head>
<body class="fixed-header dashboard">
<!-- BEGIN SIDEBPANEL-->
<nav class="page-sidebar" data-pages="sidebar">
<!-- BEGIN SIDEBAR MENU HEADER-->
<div class="sidebar-header">
<img src="<?php echo e(asset(option('logo', 'images/logo-idspeaker.png'))); ?>" class="brand width-60" data-src="<?php echo e(asset(option('logo', 'images/logo-idspeaker.png'))); ?>" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%2240%22%3E%3Crect fill=%22%23f0f0f0%22 width=%22120%22 height=%2240%22/%3E%3Ctext fill=%22%23999%22 x=%2260%22 y=%2225%22 text-anchor=%22middle%22 font-size=%2212%22%3ELogo%3C/text%3E%3C/svg%3E';" alt="Logo">
<div class="sidebar-header-controls">
</div>
</div>
<!-- END SIDEBAR MENU HEADER-->
<!-- START SIDEBAR MENU -->
<div class="sidebar-menu">
<!-- BEGIN SIDEBAR MENU ITEMS-->
<ul class="menu-items">
<li class="m-t-30 ">
<a href="<?php echo e(url('admin')); ?>" class="detailed">
<span class="title"><?php echo e(__('Dashboard')); ?></span>
<span class="details"><?php echo e(__(auth()->user()->role->role_name . ' Dashboard')); ?></span>
</a>
<span class="bg-primary icon-thumbnail"  data-toggle-pin="sidebar"></span>
</li>

<!-- START MENUS UTAMA -->

    <?php if(auth()->check()): ?>
        
        <?php if(auth()->user()->role->role_name == 'Admin'): ?>
        <li>
            <a href="<?php echo e(route('Reservations.index')); ?>"><span class="title"><?php echo e(__('Reservations')); ?></span>
            <?php if(isset($dashboardPendingReservations) && $dashboardPendingReservations > 0): ?>
            <span class="badge badge-danger pull-right"><?php echo e($dashboardPendingReservations); ?></span>
            <?php endif; ?>
            </a>
            <span class="bg-complete icon-thumbnail"><i class="far fa-calendar-alt"></i></span>
        </li>
        
        <li>
            <a href="javascript:;"><span class="title"><?php echo e(__('Site Content')); ?></span>
            <span class="arrow"></span></a>
            <span class="bg-complete icon-thumbnail"><i class="fas fa-globe"></i></span>
            <ul class="sub-menu">
                <li>
                    <a href="<?php echo e(url('Dashboard/Settings')); ?>"><?php echo e(__('Site Options')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-list"></i></span>
                </li>
                <li>
                    <a href="<?php echo e(url('Dashboard/Settings/create')); ?>"><?php echo e(__('Add Option')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-plus"></i></span>
                </li>
                <li>
                    <a href="<?php echo e(route('About.edit')); ?>"><?php echo e(__('About Us')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-info-circle"></i></span>
                </li>
                <li>
                    <a href="<?php echo e(route('Messages.index')); ?>"><?php echo e(__('Messages')); ?></a>
                    <?php if(isset($dashboardMessagesCount) && $dashboardMessagesCount > 0): ?>
                    <span class="badge badge-danger"><?php echo e($dashboardMessagesCount); ?></span>
                    <?php endif; ?>
                    <span class="icon-thumbnail"><i class="fas fa-envelope"></i></span>
                </li>
                <li>
                    <a href="<?php echo e(route('AdSense.index')); ?>"><?php echo e(__('AdSense')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-ad"></i></span>
                </li>
                <li>
                    <a href="<?php echo e(route('Instagrams.index')); ?>"><?php echo e(__('Instagram')); ?></a>
                    <span class="icon-thumbnail"><i class="fab fa-instagram"></i></span>
                </li>
            </ul>
        </li>
        <li>
            <a href="javascript:;"><span class="title"><?php echo e(__('Testimonials')); ?></span>
            <span class="arrow"></span></a>
            <span class="bg-complete icon-thumbnail"><i class="fas fa-quote-right"></i></span>
            <ul class="sub-menu">
                <li>
                    <a href="<?php echo e(route('Testimonials.index')); ?>"><?php echo e(__('List Testimonials')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-list"></i></span>
                </li>
                <li>
                    <a href="<?php echo e(route('Testimonials.create')); ?>"><?php echo e(__('Add Testimonial')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-plus"></i></span>
                </li>
            </ul>
        </li>
        <li>
            <a href="javascript:;"><span class="title"><?php echo e(__('Articles')); ?></span>
            <span class="arrow"></span></a>
            <span class="bg-complete icon-thumbnail"><i class="fas fa-newspaper"></i></span>
            <ul class="sub-menu">
                <li>
                    <a href="<?php echo e(route('Articles.index')); ?>"><?php echo e(__('List Articles')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-list"></i></span>
                </li>
                <li>
                    <a href="<?php echo e(route('Articles.create')); ?>"><?php echo e(__('Add Article')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-plus"></i></span>
                </li>
            </ul>
        </li>
        <li>
            <a href="javascript:;"><span class="title"><?php echo e(__('Users')); ?></span>
            <span class="arrow"></span></a>
            <span class="bg-complete icon-thumbnail"><i class="fa fa-users"></i></span>
            <ul class="sub-menu">
                <li>
                    <a href="<?php echo e(route('Users.index')); ?>"><?php echo e(__('List Users')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-list"></i></span>
                </li>
                <li>
                    <a href="<?php echo e(route('Users.create')); ?>"><?php echo e(__('Add User')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-plus"></i></span>
                </li>
            </ul>
        </li>
        <?php endif; ?>

        
        <?php if(in_array(auth()->user()->role->role_name, ['Admin', 'Agent', 'Company'])): ?>
        <li>
            <a href="javascript:;"><span class="title"><?php echo e(__('Speakers')); ?></span>
            <span class="arrow"></span></a>
            <span class="bg-complete icon-thumbnail"><i class="fas fa-microphone"></i></span>
            <ul class="sub-menu">
                <li>
                    <a href="<?php echo e(url('Dashboard/SpeakerControllers')); ?>"><?php echo e(__('Speakers')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-file-alt"></i></span>
                </li>
                <li>
                    <a href="<?php echo e(url('Dashboard/SpeakerControllers/create')); ?>"><?php echo e(__('Add Speakers')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-pencil-alt"></i></span>
                </li>
            </ul>
        </li>
        <?php endif; ?>

        
        <?php if(in_array(auth()->user()->role->role_name, ['Personal', 'Agent', 'Company', 'Admin'])): ?>
        <li>
            <a href="javascript:;"><span class="title"><?php echo e(__('Package Program')); ?></span>
            <span class="arrow"></span></a>
            <span class="bg-complete icon-thumbnail"><i class="fas fa-archive"></i></span>
            <ul class="sub-menu">
                <li>
                    <a href="<?php echo e(url('Dashboard/EventControllers')); ?>"><?php echo e(__('Packages')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-file-alt"></i></span>
                </li>
                <li>
                    <a href="<?php echo e(url('Dashboard/EventControllers/create')); ?>"><?php echo e(__('Create Packages')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-pencil-alt"></i></span>
                </li>
            </ul>
        </li>
        <?php endif; ?>

        
        <?php if(in_array(auth()->user()->role->role_name, ['Personal', 'Agent', 'Company', 'Admin'])): ?>
        <li>
            <a href="javascript:;"><span class="title"><?php echo e(__('Categories')); ?></span>
            <span class="arrow"></span></a>
            <span class="bg-complete icon-thumbnail"><i class="fas fa-hashtag"></i></span>
            <ul class="sub-menu">
                <li>
                    <a href="<?php echo e(url('Dashboard/CategoryControllers')); ?>"><?php echo e(__('Categories')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-file-alt"></i></span>
                </li>
                <li>
                    <a href="<?php echo e(url('Dashboard/CategoryControllers/create')); ?>"><?php echo e(__('Create Category')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-pencil-alt"></i></span>
                </li>
            </ul>
        </li>
        <?php endif; ?>

        
        <?php if(in_array(auth()->user()->role->role_name, ['Personal', 'Agent', 'Company', 'Admin'])): ?>
        <li>
            <a href="javascript:;"><span class="title"><?php echo e(__('Topics')); ?></span>
            <span class="arrow"></span></a>
            <span class="bg-complete icon-thumbnail"><i class="fas fa-stream"></i></span>
            <ul class="sub-menu">
                <li>
                    <a href="<?php echo e(url('Dashboard/TopicControllers')); ?>"><?php echo e(__('Topics')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-file-alt"></i></span>
                </li>
                <li>
                    <a href="<?php echo e(url('Dashboard/TopicControllers/create')); ?>"><?php echo e(__('Create Topics')); ?></a>
                    <span class="icon-thumbnail"><i class="fas fa-pencil-alt"></i></span>
                </li>
            </ul>
        </li>
        <?php endif; ?>

        
        <?php if(in_array(auth()->user()->role->role_name, ['Personal', 'Agent', 'Company', 'Admin'])): ?>
        <li>
            <a href="<?php echo e(url('Dashboard/HistoryControllers')); ?>"><span class="title"><?php echo e(__('Histories')); ?></span>
            <span class=""></span></a>
            <span class="bg-complete icon-thumbnail"><i class="fas fa-book"></i></span>
        </li>
        <?php endif; ?>
    <?php endif; ?>

<!-- END MENUS UTAMA -->

</ul>
<div class="clearfix"></div>
</div>
<!-- END SIDEBAR MENU -->
</nav>
<!-- END SIDEBAR -->
<!-- END SIDEBPANEL-->
<!-- START PAGE-CONTAINER -->
<div class="page-container ">
<!-- START HEADER -->
<div class="header ">
<!-- START MOBILE SIDEBAR TOGGLE -->
<a href="#" class="btn-link toggle-sidebar d-lg-none pg pg-menu" data-toggle="sidebar">
</a>
<!-- END MOBILE SIDEBAR TOGGLE -->
<div class="">
<div class="brand inline">
<img >
</div>
</div>
<div class="d-flex align-items-center">

<!-- START User Info-->
<div class="pull-left p-r-10 fs-16 font-heading d-lg-block d-none">
    <?php if(isset(Auth::user()->name)): ?>
    <span class="semi-bold"><?php echo e(Auth::user()->name); ?></span>
    <?php else: ?>
    <?php endif; ?>
    </div>
    <div class="dropdown pull-right d-lg-block d-none">
    <button class="profile-dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    <span class="thumbnail-wrapper d32 border-5  inline">

    <?php if(isset(Auth::user()->user_img)): ?>
    <img src="<?php echo e(asset('images/' . Auth::user()->user_img)); ?>" data-src="<?php echo e(asset('images/' . Auth::user()->user_img)); ?>" width="32" height="32">
<?php else: ?>
    <img src="<?php echo e(asset('images/default-avatar.png')); ?>" width="32" height="32" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2232%22 height=%2232%22%3E%3Ccircle cx=%2216%22 cy=%2216%22 r=%2216%22 fill=%22%23ddd%22/%3E%3Ctext x=%2216%22 y=%2220%22 text-anchor=%22middle%22 font-size=%2214%22 fill=%22%23999%22%3E%3F%3C/text%3E%3C/svg%3E';" alt="Avatar">
<?php endif; ?>

    </span>
    </button>
    <div class="dropdown-menu dropdown-menu-right profile-dropdown" role="menu">
    <a href="<?php echo e(url('Dashboard/Statuses/ID-Speaker/edit')); ?>" class="dropdown-item"><i class="pg-settings_small"></i><?php echo e(__('Settings')); ?> </a>
    <?php if(auth()->guard()->check()): ?>
    <a href="<?php echo e(route('Users.edit', ['User' => Auth::user()->user_id ?? Auth::user()->id])); ?>" class="dropdown-item"><i class="pg-outdent"></i><?php echo e(__('Edit Profile')); ?> </a>
    <?php endif; ?>
    <a href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault();document.getElementById('logout-form').submit();" class="clearfix bg-master-lighter dropdown-item">
        <span class="pull-left"><?php echo e(__('Logout')); ?></span>
        <span class="pull-right"><i class="pg-power"></i></span>
    </a>
    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="display-zero">
    <?php echo csrf_field(); ?>
    </form>
    </div>
    </div>
    <!-- END User Info-->

</div>
</div>
<!-- END HEADER -->
<!-- START PAGE CONTENT WRAPPER -->
<div class="page-content-wrapper">
<?php echo $__env->yieldContent('Dashboard'); ?>
<!-- END PAGE CONTENT -->
<!-- START COPYRIGHT -->
<!-- START CONTAINER FLUID -->
<!-- START CONTAINER FLUID -->
<div class=" container-fluid  container-fixed-lg footer">
<div class="copyright sm-text-center">
<p class="small no-margin pull-left sm-pull-reset">
<span class="hint-text"><?php echo e(__('Copyright')); ?> &copy; 2022 </span>.
<span class="hint-text"><?php echo e(__('All rights reserved.')); ?> </span>
<span class="sm-block"><a href="<?php echo e(url('')); ?>" class="m-l-10 m-r-10"><?php echo e(option('SiteTitle')); ?></a> <span class="muted">|
</p>
<p class="small no-margin pull-right sm-pull-reset"> <?php echo e(__('Made with Love')); ?>  <i class="fas fa-meteor"></i>
 <span class="hint-text">&amp; <?php echo e(option('SiteTitle')); ?></span>
</p>
<div class="clearfix"></div>
</div>
</div>
<!-- END COPYRIGHT -->
</div>
<!-- END PAGE CONTENT WRAPPER -->
</div>
<!-- BEGIN VENDOR JS -->
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery/jquery-3.2.1.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/modernizr.custom.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-ui/jquery-ui.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/popper/umd/popper.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/bootstrap/js/bootstrap.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery/jquery-easy.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-unveil/jquery.unveil.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-ios-list/jquery.ioslist.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-actual/jquery.actual.min.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-scrollbar/jquery.scrollbar.min.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/select2/js/select2.full.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/classie/classie.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/switchery/js/switchery.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/nvd3/lib/d3.v3.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/nvd3/nv.d3.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/nvd3/src/utils.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/nvd3/src/tooltip.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/nvd3/src/interactiveLayer.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/nvd3/src/models/axis.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/nvd3/src/models/line.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/nvd3/src/models/lineWithFocusChart.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/mapplic/js/hammer.min.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/mapplic/js/jquery.mousewheel.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/mapplic/js/mapplic.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/bootstrap3-wysihtml5/bootstrap3-wysihtml5.all.min.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-autonumeric/autoNumeric.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/dropzone/dropzone.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/bootstrap-tag/bootstrap-tagsinput.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-inputmask/jquery.inputmask.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/bootstrap-form-wizard/js/jquery.bootstrap.wizard.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-validation/js/jquery.validate.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/rickshaw/rickshaw.min.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-metrojs/MetroJs.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/imagesloaded/imagesloaded.pkgd.min.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-isotope/isotope.pkgd.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/codrops-dialogFx/dialogFx.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/owl-carousel/owl.carousel.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-nouislider/jquery.nouislider.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-nouislider/jquery.liblink.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-sparkline/jquery.sparkline.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/skycons/skycons.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/summernote/js/summernote.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/moment/moment.min.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/bootstrap-daterangepicker/daterangepicker.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/bootstrap-timepicker/bootstrap-timepicker.min.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/bootstrap-typehead/typeahead.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/bootstrap-typehead/typeahead.jquery.min.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/handlebars/handlebars-v4.0.5.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-datatable/media/js/jquery.dataTables.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-datatable/extensions/TableTools/js/dataTables.tableTools.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-datatable/media/js/dataTables.bootstrap.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/jquery-datatable/extensions/Bootstrap/jquery-datatable-bootstrap.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/datatables-responsive/js/datatables.responsive.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/js/dashboard.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/js/gallery.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/plugins/datatables-responsive/js/lodash.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/js/main.js')); ?>"></script>
<script src="<?php echo e(asset('Dashboard/assets/js/scripts.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/js/datatables.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/js/form_elements.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/js/notifications.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/js/demo.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('Dashboard/assets/js/scripts.js')); ?>" type="text/javascript"></script>

</body>
</html>
<?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/Dashboard/main.blade.php ENDPATH**/ ?>