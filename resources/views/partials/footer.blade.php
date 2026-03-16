<!-- CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>


<!-- Footer Section Begin -->
<footer class="footer-section">
    <div class="container">
<!-- Partner / Dipercaya oleh -->
<p class="footer-partner-label">Dipercaya oleh</p>
<div id="partner-carousel" class="splide">
  <div class="splide__track">
    <ul class="splide__list">
      <li class="splide__slide">
        <img src="{{ asset('assets/images/partner-logo/logo-1.png') }}" alt="Logo 1">
      </li>
      <li class="splide__slide">
        <img src="{{ asset('assets/images/partner-logo/logo-2.png') }}" alt="Logo 2">
      </li>
      <li class="splide__slide">
        <img src="{{ asset('assets/images/partner-logo/logo-3.png') }}" alt="Logo 3">
      </li>
      <li class="splide__slide">
        <img src="{{ asset('assets/images/partner-logo/logo-4.png') }}" alt="Logo 4">
      </li>
      <li class="splide__slide">
        <img src="{{ asset('assets/images/partner-logo/logo-5.png') }}" alt="Logo 5">
      </li>
      <li class="splide__slide">
        <img src="{{ asset('assets/images/partner-logo/logo-6.png') }}" alt="Logo 6">
      </li>
    </ul>
  </div>
</div>
        <div class="row">
            <div class="col-lg-12">
                <div class="footer-text">
                    <div class="ft-logo">
                        <a href="{{ url('/') }}" class="footer-logo"><img src="{{ asset(option('SiteLogoWhite', 'assets/images/logo-white.png')) }}" alt="{{ option('SiteTitle', '') }}"></a>
                    </div>
                    <ul>

                        <li class="@if(last(request()->segments()) == LaravelLocalization::setLocale()) active @else @endif"><a href="{{ url('/') }}">{{ __('main.Homepage') }}</a></li>
                        <li class="@if(last(request()->segments()) == 'about-us') active @else @endif"><a href="{{ url('/about-us') }}">{{ __('main.About') }}</a></li>
                        <li class="@if(last(request()->segments()) == 'speakers') active @else @endif"><a href="{{ url('/speakers') }}">{{ __('main.Speaker') }}</a>
                        </li>
                        <li class="@if(last(request()->segments()) == 'package-program') active @else @endif">
                            <a href="{{ url('/package-program') }}">{{ __('main.Package') }}</a>
                        </li>
                    </ul>
                    <div class="copyright-text">
                        <div>&copy; <span id="copyright-year"></span> {{ __('main.All_reserved') }}
                            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        </div>
                    </div>
                    <div class="ft-social">
                        <a href="#"><i class="fa fa-facebook"></i></a>
                        <a href="#"><i class="fa fa-twitter"></i></a>
                        <a href="#"><i class="fa fa-linkedin"></i></a>
                        <a href="#"><i class="fa fa-instagram"></i></a>
                        <a href="#"><i class="fa fa-youtube-play"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- Footer Section End -->
