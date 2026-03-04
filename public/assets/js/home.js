/**
 * Home page scripts - e.g. AOS init.
 */
(function () {
    'use strict';

    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-out',
            offset: 60,
            once: true
        });
    }

    // Home search: trending tag click sets keyword and submits form (GET to /speakers)
    var form = document.getElementById('home-search-form');
    if (form) {
        var input = form.querySelector('#keyword');
        form.querySelectorAll('.home-search-trending-tag').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var keyword = this.getAttribute('data-keyword');
                if (keyword && input) {
                    input.value = keyword;
                    form.submit();
                }
            });
        });
    }
})();
