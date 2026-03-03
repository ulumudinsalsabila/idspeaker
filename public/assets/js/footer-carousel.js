/**
 * Footer partner carousel - Splide.
 * No inline script in footer partial.
 */
(function () {
    'use strict';

    function initSplide() {
        var el = document.querySelector('.splide');
        if (!el || typeof Splide === 'undefined') return;

        var splide = new Splide('.splide', {
            type: 'loop',
            drag: 'free',
            focus: 'center',
            perPage: 4,
            autoplay: true,
            interval: 2000,
            height: '40px',
            arrows: false,
            pagination: false,
            gap: '30px',
            autoScroll: {
                speed: 1
            }
        });
        splide.mount();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSplide);
    } else {
        initSplide();
    }
})();
