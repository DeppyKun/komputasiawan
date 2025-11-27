/* script.js - Versi diperbaiki dan terintegrasi
   Fitur:
   - Profile tabs
   - Modal layanan (index.html)
   - Smooth scrolling
   - Animate on scroll (IntersectionObserver)
   - Counter animation
   - Highlight nav saat scroll
   - Sticky header
   - Hover enhancements
   - Loading fade-in
   - Mobile menu toggle (hamburger + overlay) dengan defensive checks
*/

/* ===============================
   Helper: safe query & exists
   =============================== */
function $q(sel, root = document) { return root.querySelector(sel); }
function $qa(sel, root = document) { return Array.from(root.querySelectorAll(sel)); }

/* ===============================
   PROFILE TABS
   =============================== */
(function initProfileTabs() {
    const tabButtons = $qa('.tab-btn');
    const tabPanels = $qa('.tab-panel');
    if (!tabButtons.length || !tabPanels.length) return;

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const targetTab = button.getAttribute('data-tab');
            if (!targetTab) return;
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabPanels.forEach(panel => panel.classList.remove('active'));

            button.classList.add('active');
            const panel = document.getElementById(targetTab);
            if (panel) panel.classList.add('active');
        });
    });
})();

/* ===============================
   SERVICE MODAL (index.html)
   =============================== */
(function initServiceModal() {
    const modal = $q('#serviceModal');
    const serviceCards = $qa('.service-card');
    const modalTitle = $q('#modalTitle');
    const modalDescription = $q('#modalDescription');
    const closeModal = $q('.close-btn');
    const serviceForm = $q('#serviceForm');
    const formSuccess = $q('#formSuccess');
    const successService = $q('#successService');

    if (!modal || !serviceForm || !modalTitle || !modalDescription) return;

    // attach click to each service card (if any)
    serviceCards.forEach(card => {
        card.addEventListener('click', () => {
            const serviceName = card.getAttribute('data-service') || 'Layanan';
            const serviceDesc = (card.querySelector('p') && card.querySelector('p').textContent) || '';
            modalTitle.textContent = `Permintaan Informasi: ${serviceName}`;
            modalDescription.textContent = `Silakan isi formulir di bawah untuk mendapatkan akses atau informasi lebih lanjut mengenai layanan ${serviceName}: ${serviceDesc}`;

            // reset UI
            serviceForm.style.display = 'block';
            if (formSuccess) formSuccess.style.display = 'none';
            if (serviceForm.reset) serviceForm.reset();

            // hidden field
            let hiddenInput = document.getElementById('hiddenService');
            if (!hiddenInput) {
                hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.id = 'hiddenService';
                hiddenInput.name = 'layanan_diminta';
                serviceForm.appendChild(hiddenInput);
            }
            hiddenInput.value = serviceName;

            modal.style.display = 'block';
        });
    });

    // close handlers
    if (closeModal) {
        closeModal.addEventListener('click', () => { modal.style.display = 'none'; });
    }
    window.addEventListener('click', (event) => {
        if (event.target === modal) modal.style.display = 'none';
    });

    // simple simulated submit (ke depan bisa diarahkan ke API)
    serviceForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const hidden = document.getElementById('hiddenService');
        const serviceName = hidden ? hidden.value : 'Layanan';
        serviceForm.style.display = 'none';
        if (successService) successService.textContent = serviceName;
        if (formSuccess) formSuccess.style.display = 'block';
        console.log(`Simulasi: Data untuk layanan ${serviceName} telah dikirim!`);
    });
})();

/* ===============================
   SMOOTH SCROLL (single implementation)
   =============================== */
(function initSmoothScroll() {
    const anchors = $qa('a[href^="#"]');
    anchors.forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (!href || href === '#') return;
            const target = document.querySelector(href);
            if (!target) return;
            e.preventDefault();

            // header offset logic (if header sticky)
            const headerOffset = 100;
            const elementPosition = target.getBoundingClientRect().top;
            const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

            window.scrollTo({ top: offsetPosition, behavior: 'smooth' });
        });
    });
})();

/* ===============================
   ANIMATE ON SCROLL (IntersectionObserver)
   =============================== */
(function initObserver() {
    const observerOptions = { threshold: 0.2, rootMargin: '0px 0px -50px 0px' };
    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            // init state for animation
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            setTimeout(() => {
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }, 100);
            obs.unobserve(el);
        });
    }, observerOptions);

    const targets = $qa('.stat-item, .service-card, .news-card, .struktur-card, .fasilitas-item');
    targets.forEach(t => observer.observe(t));
})();

/* ===============================
   COUNTER ANIMATION (stats)
   =============================== */
(function initCounter() {
    function animateCounter(element, target, duration = 2000) {
        let current = 0;
        const increment = target / (duration / 16);
        const isNumber = !isNaN(target);
        function update() {
            current += increment;
            if (current < target) {
                if (isNumber) element.textContent = Math.floor(current) + '+';
                requestAnimationFrame(update);
            } else {
                if (isNumber) element.textContent = target + '+';
                else element.textContent = target;
            }
        }
        if (isNumber) update();
    }

    const statsSection = document.querySelector('.stats');
    if (!statsSection) return;

    const statsObserver = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const statNumbers = entry.target.querySelectorAll('.stat-number');
            statNumbers.forEach(stat => {
                const text = stat.textContent || '';
                const number = parseInt(text.replace('+', ''), 10);
                if (!isNaN(number)) {
                    stat.textContent = '0+';
                    animateCounter(stat, number);
                }
            });
            obs.unobserve(entry.target);
        });
    }, { threshold: 0.5 });

    statsObserver.observe(statsSection);
})();

/* ===============================
   HIGHLIGHT NAV BASED ON SCROLL
   =============================== */
(function initNavHighlight() {
    const sections = $qa('section[id]');
    const navLinks = $qa('.nav-links a');

    function onScroll() {
        let current = '';
        sections.forEach(section => {
            const top = section.offsetTop;
            const height = section.clientHeight;
            if (window.scrollY >= (top - 200)) {
                current = section.getAttribute('id');
            }
        });
        navLinks.forEach(link => {
            link.classList.remove('active');
            const href = link.getAttribute('href') || '';
            if (href.slice(1) === current) link.classList.add('active');
        });
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    // initial run
    onScroll();
})();

/* ===============================
   STICKY HEADER SHADOW
   =============================== */
(function initHeaderShadow() {
    const header = document.querySelector('header');
    if (!header) return;
    window.addEventListener('scroll', () => {
        if (window.scrollY > 100) header.style.boxShadow = '0 4px 20px rgba(0,0,0,0.15)';
        else header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
    }, { passive: true });
})();

/* ===============================
   HOVER ENHANCEMENTS (cards)
   =============================== */
(function initHoverEffects() {
    const cards = $qa('.struktur-card, .fasilitas-item');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function () {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        card.addEventListener('mouseleave', function () {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
})();

/* ===============================
   LOADING FADE-IN
   =============================== */
window.addEventListener('load', () => {
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 0.5s ease';
        document.body.style.opacity = '1';
    }, 100);
});

/* ===============================
   MOBILE TOGGLE MENU (hamburger + overlay)
   =============================== */
(function initMobileMenu() {
    const menuToggle = $q('#menuToggle');
    const navLinks = $q('#navLinks');
    const menuOverlay = $q('#menuOverlay');
    const body = document.body;

    if (!menuToggle || !navLinks || !menuOverlay) {
        console.warn('Toggle menu elements not found. Required: #menuToggle, #navLinks, #menuOverlay');
        return;
    }

    function openMenu() {
        menuToggle.classList.add('active');
        navLinks.classList.add('active');
        menuOverlay.classList.add('active');
        body.classList.add('menu-open');
    }
    function closeMenu() {
        menuToggle.classList.remove('active');
        navLinks.classList.remove('active');
        menuOverlay.classList.remove('active');
        body.classList.remove('menu-open');
    }

    menuToggle.addEventListener('click', function (e) {
        e.stopPropagation();
        if (navLinks.classList.contains('active')) closeMenu();
        else openMenu();
    });

    menuOverlay.addEventListener('click', closeMenu);

    // close on link click (mobile)
    Array.from(navLinks.querySelectorAll('a')).forEach(link => {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 768) closeMenu();
        });
    });

    // close on resize to desktop
    let resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            if (window.innerWidth > 768) closeMenu();
        }, 250);
    });

    // escape to close
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && navLinks.classList.contains('active')) closeMenu();
    });

    // prevent body scroll on touchmove when open (best-effort)
    navLinks.addEventListener('touchmove', function (e) {
        if (navLinks.classList.contains('active')) e.stopPropagation();
    }, { passive: false });

    // Highlight active menu item based on current page (runs once)
    (function setActiveMenu() {
        const currentPage = window.location.pathname.split('/').pop() || 'index.html';
        const menuItems = document.querySelectorAll('.nav-links a');
        menuItems.forEach(item => {
            const href = item.getAttribute('href') || '';
            if (href === currentPage ||
                (currentPage === '' && href === 'index.html') ||
                (currentPage === 'index.html' && href.includes('#'))
            ) item.classList.add('active');
            else item.classList.remove('active');
        });
    })();
})();

console.log('script.js initialized — Madrasah Raudhatul Ulum UI ready.');
