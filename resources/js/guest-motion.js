function initNavbarAndScrollspy() {
    const navbar = document.getElementById('siteNavbar') || document.querySelector('.sg-navbar');
    if (!navbar) return;

    const mobileBtn = document.getElementById('mobileMenuButton') || document.getElementById('mobileMenuBtn');
    const mobileNav = document.getElementById('mobileNav');
    const iconOpen = document.getElementById('iconMenuOpen');
    const iconClose = document.getElementById('iconMenuClose');

    const setDrawer = (open) => {
        if (!mobileNav || !mobileBtn) return;
        mobileNav.classList.toggle('hidden', !open);
        mobileBtn.setAttribute('aria-expanded', String(open));
        iconOpen?.classList.toggle('hidden', open);
        iconClose?.classList.toggle('hidden', !open);
    };

    if (mobileBtn && mobileNav) {
        mobileBtn.addEventListener('click', () => {
            setDrawer(mobileNav.classList.contains('hidden'));
        });

        mobileNav.querySelectorAll('a, button').forEach((el) => {
            el.addEventListener('click', () => setDrawer(false));
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !mobileNav.classList.contains('hidden')) {
                setDrawer(false);
                mobileBtn.focus();
            }
        });
    }

    const sectionIds = ['beranda', 'kalkulator-widget', 'resep-mpasi', 'informasi-kesehatan'];
    const sectionsPresent = sectionIds
        .map((id) => document.getElementById(id))
        .filter(Boolean);
    const navLinks = document.querySelectorAll('[data-guest-section]');

    let ticking = false;
    const onScroll = () => {
        ticking = false;
        const y = window.scrollY;
        navbar.classList.toggle('is-scrolled', y > 36);

        // Hanya jalankan scrollspy jika halaman ini memiliki section beranda
        if (sectionsPresent.length > 0 && navLinks.length > 0) {
            let current = sectionsPresent[0].id;
            for (const sec of sectionsPresent) {
                if (sec.offsetTop <= y + 140) {
                    current = sec.id;
                }
            }
            navLinks.forEach((link) => {
                if (link.dataset.guestSection === current) {
                    link.setAttribute('aria-current', 'page');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
        }
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(onScroll);
        }
    }, { passive: true });

    onScroll();
}

function initScrollReveal(prefersReduced) {
    const revealTargets = Array.from(document.querySelectorAll('[data-reveal]'));
    if (prefersReduced || !('IntersectionObserver' in window) || revealTargets.length === 0) {
        return;
    }

    document.documentElement.classList.add('sg-js');
    const isMobile = window.innerWidth < 768;

    const revealEl = (el) => {
        const delay = Number(el.dataset.delay || 0);
        el.style.setProperty('--sg-delay', `${isMobile ? Math.min(delay, 120) : delay}ms`);
        el.classList.add('is-visible');
    };

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            revealEl(entry.target);
            obs.unobserve(entry.target);
        });
    }, { threshold: 0.05, rootMargin: '0px 0px -24px 0px' });

    revealTargets.forEach((el) => {
        if (el.getBoundingClientRect().top < window.innerHeight * 0.96) {
            revealEl(el);
        } else {
            observer.observe(el);
        }
    });
}

function initStatsCountUp(prefersReduced) {
    const statsBox = document.querySelector('.sg-stats');
    const statNumbers = Array.from(document.querySelectorAll('.sg-stats strong[data-count]'));
    if (prefersReduced || !statsBox || statNumbers.length === 0 || !('IntersectionObserver' in window)) {
        return;
    }

    const fmt = new Intl.NumberFormat('id-ID');
    const observer = new IntersectionObserver((entries, obs) => {
        if (!entries[0].isIntersecting) return;

        statNumbers.forEach((el) => {
            const target = Number(el.dataset.count || 0);
            if (!Number.isFinite(target) || target <= 1) return;

            const start = performance.now();
            const step = (now) => {
                const progress = Math.min((now - start) / 540, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = fmt.format(Math.round(target * eased));
                if (progress < 1) {
                    requestAnimationFrame(step);
                }
            };
            requestAnimationFrame(step);
        });

        obs.disconnect();
    }, { threshold: 0.2 });

    observer.observe(statsBox);
}

function bootGuestMotion() {
    if (!document.body.classList.contains('sg-guest')) return;
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    initNavbarAndScrollspy();
    initScrollReveal(prefersReduced);
    initStatsCountUp(prefersReduced);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootGuestMotion);
} else {
    bootGuestMotion();
}