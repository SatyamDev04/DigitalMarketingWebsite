const onReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
        return;
    }

    callback();
};

onReady(() => {
    if (window.AOS) {
        window.AOS.init({
            duration: 700,
            once: true,
            offset: 40,
        });
    }

    const header = document.getElementById('siteHeader');
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');
    const backToTop = document.getElementById('backToTop');

    const setHeaderState = () => {
        if (!header) {
            return;
        }

        header.classList.toggle('is-scrolled', window.scrollY > 16);
    };

    const closeMobileMenu = () => {
        if (!hamburger || !mobileMenu) {
            return;
        }

        hamburger.setAttribute('aria-expanded', 'false');
        mobileMenu.classList.remove('is-open');
        mobileMenu.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('menu-open');
    };

    if (hamburger && mobileMenu) {
        hamburger.addEventListener('click', () => {
            const isOpen = mobileMenu.classList.toggle('is-open');
            hamburger.setAttribute('aria-expanded', String(isOpen));
            mobileMenu.setAttribute('aria-hidden', String(!isOpen));
            document.body.classList.toggle('menu-open', isOpen);
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeMobileMenu);
        });
    }

    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    const cookieBanner = document.getElementById('cookieBanner');
    const cookieAccept = document.getElementById('cookieAccept');
    const cookieReject = document.getElementById('cookieReject');
    const cookieKey = 'nexusgrow_cookie_choice';
    const gaMeasurementId = window.GA_MEASUREMENT_ID;

    const loadGoogleAnalytics = () => {
        if (!gaMeasurementId) {
            return;
        }

        if (window.__nexusgrowGaLoaded) {
            return;
        }

        window.__nexusgrowGaLoaded = true;

        window.dataLayer = window.dataLayer || [];
        window.gtag = window.gtag || function gtag() { window.dataLayer.push(arguments); };

        const script = document.createElement('script');
        script.async = true;
        script.src = `https://www.googletagmanager.com/gtag/js?id=${gaMeasurementId}`;
        document.head.appendChild(script);

        // These calls are queued into `dataLayer` until the gtag library is ready.
        window.gtag('js', new Date());
        window.gtag('config', gaMeasurementId);
    };

    const hideCookieBanner = () => {
        if (cookieBanner) {
            cookieBanner.classList.add('is-hidden');
        }
    };

    // If a user previously allowed analytics, load GA immediately (even if the banner is absent).
    let existingChoice = null;
    try {
        existingChoice = window.localStorage.getItem(cookieKey);
    } catch (e) {
        existingChoice = null;
    }

    if (existingChoice === 'all') {
        loadGoogleAnalytics();
    }

    if (cookieBanner) {
        if (existingChoice) {
            hideCookieBanner();
        }

        cookieAccept?.addEventListener('click', () => {
            window.localStorage.setItem(cookieKey, 'all');
            hideCookieBanner();
            loadGoogleAnalytics();
        });

        cookieReject?.addEventListener('click', () => {
            window.localStorage.setItem(cookieKey, 'essential');
            hideCookieBanner();
        });
    }

    document.querySelectorAll('.faq-item').forEach((item) => {
        const button = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');

        if (!button || !answer) {
            return;
        }

        button.addEventListener('click', () => {
            const isOpen = item.classList.toggle('is-open');
            button.setAttribute('aria-expanded', String(isOpen));
            answer.hidden = !isOpen;
        });
    });

    const syncScrollState = () => {
        setHeaderState();
        if (backToTop) {
            backToTop.classList.toggle('is-visible', window.scrollY > 320);
        }
    };

    syncScrollState();
    window.addEventListener('scroll', syncScrollState, { passive: true });
    window.addEventListener('resize', () => {
        if (window.innerWidth > 960) {
            closeMobileMenu();
        }
    });
});
