<!-- CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>


<!-- Footer Section Begin -->
<footer class="footer-section">
    <div class="container">
<!-- Splide Container -->
<div id="partner-carousel" class="splide">
  <div class="splide__track">
    <ul class="splide__list">
      <li class="splide__slide">
        <img src="<?php echo e(asset('assets/images/partner-logo/logo-1.png')); ?>" alt="Logo 1">
      </li>
      <li class="splide__slide">
        <img src="<?php echo e(asset('assets/images/partner-logo/logo-2.png')); ?>" alt="Logo 2">
      </li>
      <li class="splide__slide">
        <img src="<?php echo e(asset('assets/images/partner-logo/logo-3.png')); ?>" alt="Logo 3">
      </li>
      <li class="splide__slide">
        <img src="<?php echo e(asset('assets/images/partner-logo/logo-4.png')); ?>" alt="Logo 4">
      </li>
      <li class="splide__slide">
        <img src="<?php echo e(asset('assets/images/partner-logo/logo-5.png')); ?>" alt="Logo 5">
      </li>
      <li class="splide__slide">
        <img src="<?php echo e(asset('assets/images/partner-logo/logo-6.png')); ?>" alt="Logo 6">
      </li>
    </ul>
  </div>
</div>
        <div class="row">
            <div class="col-lg-12">
                <div class="footer-text">
                    <div class="ft-logo">
                        <a href="#" class="footer-logo"><img src="<?php echo e(asset('assets/images/logo-white.png')); ?>" alt style="width:250px;"></a>
                    </div>
                    <ul>

                        <li class="<?php if(last(request()->segments()) == LaravelLocalization::setLocale()): ?> active <?php else: ?> <?php endif; ?>"><a href="<?php echo e(url('/')); ?>"><?php echo e(__('main.Homepage')); ?></a></li>
                        <li class="<?php if(last(request()->segments()) == 'about-us'): ?> active <?php else: ?> <?php endif; ?>"><a href="<?php echo e(url('/about-us')); ?>"><?php echo e(__('main.About')); ?></a></li>
                        <li class="<?php if(last(request()->segments()) == 'speakers'): ?> active <?php else: ?> <?php endif; ?>"><a href="<?php echo e(url('/speakers')); ?>"><?php echo e(__('main.Speaker')); ?></a>
                        </li>
                        <li class="<?php if(last(request()->segments()) == 'package-program'): ?> active <?php else: ?> <?php endif; ?>">
                            <a href="<?php echo e(url('/package-program')); ?>"><?php echo e(__('main.Package')); ?></a>
                        </li>
                    </ul>
                    <div class="copyright-text">
                        <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                            &copy; 
                            <script>
                                document.write(new Date().getFullYear());
                            </script>
                            <?php echo e(__('main.All_reserved')); ?>

                            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        </p>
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

<script>

const splide = new Splide( '.splide', {
  type   : 'loop',
  drag   : 'free',
  focus  : 'center',
  perPage: 4,
  autoplay: true,
  interval: 2000,
  height: '40px',
  arrows: false,
  pagination: false,
  gap: '30px', // Jarak antar logo
  autoScroll: {
    speed: 1,
  },
} );

splide.mount();

//   document.addEventListener('DOMContentLoaded', function () {
//     new Splide('#partner-carousel', {
//       type: 'loop',
//       perPage: 3, // 3 logo tampil sekaligus
//       direction: 'ttb', // Vertical direction
//       height: '100px', // Tinggi container carousel
//       gap: '20px', // Jarak antar logo
//       autoplay: true,
//       interval: 1000,
//       arrows: false,
//       pagination: false,
//       drag: true,
//       breakpoints: {
//         768: {
//           perPage: 2,
//           height: '300px',
//         },
//         480: {
//           perPage: 1,
//           height: '200px',
//         }
//       }
//     }).mount();
//   });
</script>
<?php /**PATH /Volumes/Data/Kerja/IDSpeakerNew/idspeakers/Evenio/resources/views/partials/footer.blade.php ENDPATH**/ ?>