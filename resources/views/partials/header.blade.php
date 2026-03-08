@php
    $isHeroPage = request()->is('/') || request()->is('id') || request()->is('en') || request()->is('speakers') || request()->is('id/speakers') || request()->is('en/speakers') || request()->is('package-program') || request()->is('id/package-program') || request()->is('en/package-program') || request()->is('about-us') || request()->is('id/about-us') || request()->is('en/about-us');
@endphp
<!-- Header Section Begin -->
<header class="header-section {{ $isHeroPage ? '' : (last(request()->segments()) != LaravelLocalization::setLocale() ? 'header-normal' : '') }}">
    <div class="container">
        <div class="logo">
            <a href="{{ url('/') }}">
                @if($isHeroPage)
                    <img src="{{ asset(option('SiteLogoWhite', 'assets/images/logo-white.png')) }}" alt="{{ option('SiteTitle', '') }}" id="logo-header">
                @else
                    <img src="{{ asset(option('logo', 'assets/images/logo.png')) }}" alt="{{ option('SiteTitle', '') }}" id="logo-header">
                @endif
            </a>
        </div>
        <div class="nav-menu">
            <nav class="mainmenu mobile-menu">
                <ul>
                    <li class="@if(last(request()->segments()) == LaravelLocalization::setLocale()) active @else @endif"><a href="{{ url('/') }}">{{ __('main.Homepage') }}</a></li>
                    <li class="@if(last(request()->segments()) == 'about-us') active @else @endif"><a href="{{ url('/about-us') }}">{{ __('main.About') }}</a></li>
                    <li class="@if(last(request()->segments()) == 'speakers') active @else @endif"><a href="{{ url('/speakers') }}">{{ __('main.Speaker') }}</a>
                    </li>
                    <li class="@if(last(request()->segments()) == 'package-program') active @else @endif">
                        <a href="{{ url('/package-program') }}">{{ __('main.Package') }}</a>
                    </li>
                    <?php 
                        $path = request()->segments();
                        $firstSegment = $path[0] ?? null;
                        $lastSegment = $path[1] ?? null;
                    ?>
                    <li class="language-switcher">
                        <a href="#" class="text-uppercase"><i class="fa fa-globe"></i>@if($isHeroPage)<span class="nav-lang-dot" aria-hidden="true"></span>@endif {{ $firstSegment }}</a>
                        <ul class="dropdown">
                            <li><a href="/id/{{ $lastSegment }}">Bahasa Indonesia</a></li>
                            <li><a href="/en/{{ $lastSegment }}">English</a></li>
                        </ul>
                    </li>
                    @if (auth()->check())
                    <li class="language-switcher">
                        <a href="#">
                            <span>{{\Illuminate\Support\Str::before(auth()->user()->fullname, ' ')}} &nbsp;<i class="fa fa-caret-down"></i></span>
                        </a>
                        <ul class="dropdown">
                            <li><a href="{{ (auth()->user()->role->role_name ?? '') === 'Admin' ? url('/admin') : url('/profile') }}">Profil</a></li>
                            @if((auth()->user()->role->role_name ?? '') !== 'Admin')
                            <li><a href="{{ route('user.reservation') }}">Reservasi Saya</a></li>
                            @endif
                            <li><a href="{{ route('logout') }}" data-submit-logout>Logout</a></li>
                        </ul>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="display-zero">
                        @csrf
                        </form>
                    </li>
                    @else
                    <li class="@if(last(request()->segments()) == 'speakers') active @else @endif"><a href="{{ route('login') }}">{{ __('main.Login') }}</a>
                    <!-- <a class="primary-btn top-btn top-btn-login" href="{{ route('login') }}">{{ __('main.Login') }}</a> -->
                    @endif
                </ul>
            </nav>
        </div>
        <div id="mobile-menu-wrap"></div>
    </div>
</header>
<!-- Header End -->