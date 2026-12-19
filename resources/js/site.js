/* BengTix buyer-surface interactions: nav hide/show, mobile menu, scroll
   reveals and count-up stats. Dependency-free; honours prefers-reduced-motion. */
(() => {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- mobile menu ---------- */
    const menuToggle = document.getElementById('bt-menu-toggle');
    const mobileMenu = document.getElementById('bt-mobile-menu');
    const nav = document.getElementById('bt-nav');

    const setMenu = (open) => {
        if (!menuToggle || !mobileMenu) return;
        mobileMenu.classList.toggle('is-open', open);
        menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        menuToggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        document.documentElement.classList.toggle('bt-menu-open', open);
        document.body.style.overflow = open ? 'hidden' : '';
        if (open) nav?.classList.remove('is-hidden');
    };

    menuToggle?.addEventListener('click', () => {
        const open = mobileMenu?.classList.contains('is-open');
        setMenu(!open);
    });

    mobileMenu?.addEventListener('click', (event) => {
        if (event.target.closest('a')) setMenu(false);
    });

    /* ---------- user dropdown ---------- */
    const userMenus = [...document.querySelectorAll('details.bt-user')];
    document.addEventListener('click', (event) => {
        userMenus.forEach((menu) => {
            if (menu.open && !menu.contains(event.target)) menu.open = false;
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        setMenu(false);
        userMenus.forEach((menu) => {
            menu.open = false;
        });
    });

    /* ---------- nav hide on scroll down, show on scroll up ---------- */
    let lastY = window.scrollY;
    let ticking = false;

    const onScroll = () => {
        ticking = false;
        if (!nav) return;
        const y = window.scrollY;
        const menuOpen = mobileMenu?.classList.contains('is-open');
        if (menuOpen || y <= 80) {
            nav.classList.remove('is-hidden');
        } else if (y > lastY + 4) {
            nav.classList.add('is-hidden');
        } else if (y < lastY - 4) {
            nav.classList.remove('is-hidden');
        }
        lastY = y;
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(onScroll);
            }
        },
        { passive: true }
    );

    /* ---------- toast auto dismiss ---------- */
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        window.setTimeout(() => {
            toast.classList.add('is-out');
            window.setTimeout(() => toast.remove(), 420);
        }, 4200);
    });

    /* ---------- auth helpers: password visibility + demo fill ---------- */
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.passwordToggle);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Sembunyikan' : 'Lihat';
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    document.querySelectorAll('[data-fill-email]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            if (email) email.value = btn.dataset.fillEmail || '';
            if (password) password.value = btn.dataset.fillPassword || '';
            email?.focus();
        });
    });

    if (reduceMotion) return;

    /* ---------- scroll reveal ---------- */
    const revealItems = [...document.querySelectorAll('[data-reveal]')];

    if ('IntersectionObserver' in window && revealItems.length) {
        document.documentElement.setAttribute('data-motion', 'on');

        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-in');
                    revealObserver.unobserve(entry.target);
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -6% 0px' }
        );

        revealItems.forEach((item) => revealObserver.observe(item));
    }

    /* ---------- count-up stats ---------- */
    const counters = [...document.querySelectorAll('[data-countup]')];
    const formatter = new Intl.NumberFormat('id-ID');

    const runCounter = (el) => {
        const target = Number(el.dataset.countup || 0);
        if (!Number.isFinite(target) || target <= 0) return;
        const duration = 900;
        const start = performance.now();
        const step = (now) => {
            const progress = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = formatter.format(Math.round(target * eased));
            if (progress < 1) window.requestAnimationFrame(step);
        };
        el.textContent = '0';
        window.requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window && counters.length) {
        const countObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    runCounter(entry.target);
                    countObserver.unobserve(entry.target);
                });
            },
            { threshold: 0.4 }
        );
        counters.forEach((el) => countObserver.observe(el));
    }
})();
