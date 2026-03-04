<!-- Header Section Begin -->
<header class="header-section <?php if(last(request()->segments()) != LaravelLocalization::setLocale()): ?> header-normal <?php else: ?> <?php endif; ?>">
    <div class="container">
        <div class="logo">
            <a href="<?php echo e(url('/')); ?>">
                <img src="<?php echo e(asset(option('SiteLogoWhite', 'assets/images/logo-white.png'))); ?>" alt="<?php echo e(option('SiteTitle', '')); ?>" id="logo-header">
            </a>
        </div>
        <div class="nav-menu">
            <nav class="mainmenu mobile-menu">
                <ul>
                    <li class="<?php if(last(request()->segments()) == LaravelLocalization::setLocale()): ?> active <?php else: ?> <?php endif; ?>"><a href="<?php echo e(url('/')); ?>"><?php echo e(__('main.Homepage')); ?></a></li>
                    <li class="<?php if(last(request()->segments()) == 'about-us'): ?> active <?php else: ?> <?php endif; ?>"><a href="<?php echo e(url('/about-us')); ?>"><?php echo e(__('main.About')); ?></a></li>
                    <li class="<?php if(last(request()->segments()) == 'speakers'): ?> active <?php else: ?> <?php endif; ?>"><a href="<?php echo e(url('/speakers')); ?>"><?php echo e(__('main.Speaker')); ?></a>
                    </li>
                    <li class="<?php if(last(request()->segments()) == 'package-program'): ?> active <?php else: ?> <?php endif; ?>">
                        <a href="<?php echo e(url('/package-program')); ?>"><?php echo e(__('main.Package')); ?></a>
                    </li>
                    <?php 
                        $path = request()->segments();
                        $firstSegment = $path[0] ?? null;
                        $lastSegment = $path[1] ?? null;
                    ?>
                    <li class="language-switcher">
                        <a href="#" class="text-uppercase"><i class="fa fa-globe"></i> <?php echo e($firstSegment); ?></a>
                        <ul class="dropdown">
                            <li><a href="/id/<?php echo e($lastSegment); ?>">Bahasa Indonesia</a></li>
                            <li><a href="/en/<?php echo e($lastSegment); ?>">English</a></li>
                        </ul>
                    </li>
                    <?php if(auth()->check()): ?>
                    <li class="language-switcher">
                        <a href="#">
                            <span><?php echo e(\Illuminate\Support\Str::before(auth()->user()->fullname, ' ')); ?> &nbsp;<i class="fa fa-caret-down"></i></span>
                        </a>
                        <ul class="dropdown">
                            <li><a href="<?php echo e((auth()->user()->role->role_name ?? '') === 'Admin' ? url('/admin') : url('/profile')); ?>">Profil</a></li>
                            <?php if((auth()->user()->role->role_name ?? '') !== 'Admin'): ?>
                            <li><a href="<?php echo e(route('user.reservation')); ?>">Reservasi Saya</a></li>
                            <?php endif; ?>
                            <li><a href="<?php echo e(route('logout')); ?>" data-submit-logout>Logout</a></li>
                        </ul>
                        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="display-zero">
                        <?php echo csrf_field(); ?>
                        </form>
                    </li>
                    <?php else: ?>
                    <a class="primary-btn top-btn top-btn-login" href="<?php echo e(route('login')); ?>"><?php echo e(__('main.Login')); ?></a>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        <div id="mobile-menu-wrap"></div>
    </div>
</header>
<!-- Header End --><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/partials/header.blade.php ENDPATH**/ ?>