
// preloader
$(window).load(function () {
    $('.preloader').fadeOut(1000); // set duration in brackets    
});

/* HTML document is loaded. DOM is ready. 
-------------------------------------------*/
$(function () {

    /* ════════════════════════════════════════
         HAMBURGER MENU
      ════════════════════════════════════════ */
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');
    const menuOverlay = document.getElementById('menuOverlay');
    const mobileClose = document.getElementById('mobileClose');

    function openMenu() {
        mobileMenu.classList.add('open');
        // menuOverlay.classList.add('open');
        hamburger.classList.add('open');
        hamburger.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        mobileMenu.classList.remove('open');
        // menuOverlay.classList.remove('open');
        hamburger.classList.remove('open');
        hamburger.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    hamburger.addEventListener('click', () => {
        mobileMenu.classList.contains('open') ? closeMenu() : openMenu();
    });
    mobileClose.addEventListener('click', closeMenu);
    // menuOverlay.addEventListener('click', closeMenu);

    // Close on Escape key
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeMenu();



    });

    /* ════════════════════════════════════════
       ACTIVE LINK — desktop + mobile in sync
    ════════════════════════════════════════ */
    /* ════════════════════════════════════════
     ACTIVE LINK — desktop + mobile in sync
  ════════════════════════════════════════ */
    const desktopLinks = document.querySelectorAll('.nav-links a');
    const mobileLinks = document.querySelectorAll('#mobileNavLinks a');

    function setActive(page) {

        desktopLinks.forEach(a => {
            a.classList.toggle(
                'active',
                a.dataset.page === page
            );
        });

        mobileLinks.forEach(a => {
            a.classList.toggle(
                'active',
                a.dataset.page === page
            );
        });
    }

    /* Desktop Click */
    desktopLinks.forEach(a => {
        a.addEventListener('click', () => {
            setActive(a.dataset.page);
        });
    });

    /* Mobile Click */
    mobileLinks.forEach(a => {
        a.addEventListener('click', () => {

            setActive(a.dataset.page);

            setTimeout(() => {
                closeMenu();
            }, 220);

        });
    });


    function scrollToHashTarget() {
        if (!window.location.hash) return;

        const id = window.location.hash.substring(1); // "about", "gallery", "contact"
        const target = document.getElementById(id);

        if (target) {
            // slight delay lets layout/images settle first
            setTimeout(() => {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 150);

            setActive(id);
        }
    }

    window.addEventListener('load', scrollToHashTarget);

    desktopLinks.forEach(a => {
        a.addEventListener('click', () => {
            setActive(a.dataset.page);
        });
    });

    mobileLinks.forEach(a => {
        a.addEventListener('click', () => {
            setActive(a.dataset.page);
            setTimeout(() => { closeMenu(); }, 220);
        });
    });
    //   // ------- WOW ANIMATED ------ //
    wow = new WOW(
        {
            mobile: false
        });
    wow.init();

    // ------- JQUERY PARALLAX ---- //
    function initParallax() {
        $('#home').parallax("100%", 0.1);
        $('#gallery').parallax("100%", 0.3);
        $('#menu').parallax("100%", 0.2);
        $('#team').parallax("100%", 0.3);
        $('#contact').parallax("100%", 0.1);

    }
    initParallax();

    // HIDE MOBILE MENU AFTER CLIKING ON A LINK
    $('.navbar-collapse a').click(function () {
        $(".navbar-collapse").collapse('hide');
    });

    // NIVO LIGHTBOX
    $('#gallery a').nivoLightbox({
        effect: 'fadeScale',
    });


    // Simple carousel logic
    const track = document.querySelector('.dishes-track');

    const prevBtn =
        document.querySelector('.nav-btn[aria-label="Previous"]');

    const nextBtn =
        document.querySelector('.nav-btn[aria-label="Next"]');

    if (track && prevBtn && nextBtn) {

        function getScrollAmount() {

            const card =
                track.querySelector('.dish-card');

            if (!card) return 300;

            return card.offsetWidth + 16; // card width + gap
        }

        nextBtn.addEventListener('click', () => {

            track.scrollBy({
                left: getScrollAmount(),
                behavior: 'smooth'
            });

        });

        prevBtn.addEventListener('click', () => {

            track.scrollBy({
                left: -getScrollAmount(),
                behavior: 'smooth'
            });

        });

    }
    // Testimonials carousel
    const tTrack = document.getElementById('tTrack');

    const tPrev =
        document.getElementById('tPrev');

    const tNext =
        document.getElementById('tNext');

    if (tTrack && tPrev && tNext) {

        function getCardWidth() {

            const card =
                tTrack.querySelector('.testimonial-card');

            if (!card) return 300;

            return card.offsetWidth + 16; // gap
        }

        tNext.addEventListener('click', () => {

            tTrack.scrollBy({
                left: getCardWidth(),
                behavior: 'smooth'
            });

        });

        tPrev.addEventListener('click', () => {

            tTrack.scrollBy({
                left: -getCardWidth(),
                behavior: 'smooth'
            });

        });

    }


    /* ── MENU TABS ── */
    document.querySelectorAll('.menu-tab').forEach(btn => {
        const tabs = document.querySelectorAll('.menu-tab');
        const panels = document.querySelectorAll('.menu-panel');

        tabs.forEach(btn => {
            btn.addEventListener('click', () => {

                const target = btn.dataset.tab; // category id

                // remove active
                tabs.forEach(b => b.classList.remove('active'));
                panels.forEach(p => p.classList.remove('active'));

                // activate tab
                btn.classList.add('active');

                const panel = document.getElementById('tab-' + target);
                if (panel) {
                    panel.classList.add('active');
                }
            });
        });

    });



});

