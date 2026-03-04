/**
 * Layout scripts: WhatsApp float, header parallax, unsaved draft, Select2.
 * No inline scripts in blade - config via data attributes on body.
 */
(function () {
    'use strict';

    var body = document.body;
    var eventPlannerUrl = body.getAttribute('data-event-planner-url') || '/event-planner';
    var logoUrl = body.getAttribute('data-logo-url') || '';
    var logoWhiteUrl = body.getAttribute('data-logo-white-url') || '';
    var defaultSelectPlaceholder = body.getAttribute('data-select-placeholder') || 'Pilih...';

    // WhatsApp float visibility on scroll
    var whatsappFloat = document.getElementById('whatsappFloat');
    if (whatsappFloat) {
        window.addEventListener('scroll', function () {
            var scrollTop = window.scrollY || document.documentElement.scrollTop;
            var documentHeight = document.documentElement.scrollHeight;
            var windowHeight = window.innerHeight;
            var halfPage = (documentHeight - windowHeight) / 3;
            if (scrollTop >= halfPage) {
                whatsappFloat.classList.remove('hidden');
            } else {
                whatsappFloat.classList.add('hidden');
            }
        });
    }

    // Header parallax & logo switch on home; transparent + sticky on speakers
    var pathname = window.location.pathname.replace(/\/$/, '') || '/';
    var isHome = pathname === '/id' || pathname === '/' || pathname === '/en' || pathname === '/id/' || pathname === '/en/';
    var isSpeakersPage = body.classList.contains('page-speakers');
    var isPackageProgramPage = body.classList.contains('page-package-program');
    var isAboutUsPage = body.classList.contains('page-about-us');
    var parallaxHeader = document.querySelector('.header-section');
    var triggerSection = document.querySelector('.header-trigger');
    var speakersHero = document.querySelector('.speakers-hero');
    var logoHeader = document.getElementById('logo-header');

    if (isHome && parallaxHeader && triggerSection && logoHeader && logoUrl && logoWhiteUrl) {
        window.addEventListener('scroll', function () {
            var offset = window.pageYOffset;
            parallaxHeader.style.backgroundPositionY = offset * 0.5 + 'px';
            var triggerPoint = triggerSection.offsetTop;
            if (offset >= triggerPoint) {
                parallaxHeader.classList.add('sticky');
                logoHeader.src = logoUrl;
            } else {
                parallaxHeader.classList.remove('sticky');
                logoHeader.src = logoWhiteUrl;
            }
        });
    } else if ((isSpeakersPage || isPackageProgramPage || isAboutUsPage) && parallaxHeader && logoHeader && logoUrl && logoWhiteUrl) {
        var speakersTrigger = speakersHero ? speakersHero.offsetTop + 80 : 120;
        window.addEventListener('scroll', function () {
            var offset = window.pageYOffset;
            if (offset >= speakersTrigger) {
                parallaxHeader.classList.add('sticky');
                logoHeader.src = logoUrl;
            } else {
                parallaxHeader.classList.remove('sticky');
                logoHeader.src = logoWhiteUrl;
            }
        });
    } else if (logoHeader && logoUrl) {
        logoHeader.src = logoUrl;
    }

    // Unsaved draft floating button
    document.addEventListener('DOMContentLoaded', function () {
        var unsavedDraftBtn = document.getElementById('unsaved-draft-btn');
        if (!unsavedDraftBtn) return;

        var pathSegments = window.location.pathname.split('/');
        var lastSegment = pathSegments[pathSegments.length - 1] || pathSegments[pathSegments.length - 2];

        function updateButtonVisibility() {
            var draftEvent = {};
            var draftSpeaker = [];
            try {
                draftEvent = JSON.parse(localStorage.getItem('event')) || {};
                draftSpeaker = JSON.parse(localStorage.getItem('reservations')) || [];
            } catch (e) {}
            var hasDraft = (typeof jQuery !== 'undefined' && !jQuery.isEmptyObject(draftEvent)) || (draftSpeaker && draftSpeaker.length > 0);
            if (hasDraft && lastSegment !== 'event-planner') {
                unsavedDraftBtn.style.display = 'flex';
            } else {
                unsavedDraftBtn.style.display = 'none';
            }
        }

        unsavedDraftBtn.addEventListener('click', function () {
            window.location.href = eventPlannerUrl;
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

    // Select2 init (when jQuery and Select2 are available)
    function initSelect2() {
        if (typeof jQuery === 'undefined' || typeof jQuery.fn.select2 !== 'function') return;
        jQuery('.select2').select2({
            placeholder: defaultSelectPlaceholder,
            allowClear: true
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSelect2);
    } else {
        initSelect2();
    }

    // Copyright year (no inline script in footer)
    var yearEl = document.getElementById('copyright-year');
    if (yearEl) {
        yearEl.textContent = new Date().getFullYear();
    }

    // Logout link (no inline onclick)
    document.addEventListener('click', function (e) {
        var link = e.target.closest('[data-submit-logout]');
        if (link) {
            e.preventDefault();
            var form = document.getElementById('logout-form');
            if (form) form.submit();
        }
    });
})();
