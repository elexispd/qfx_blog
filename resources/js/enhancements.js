const ACCENT_VARIANT_STORAGE_KEY = 'qfs_accent_variant';

function setAccentVariant(variant) {
    document.documentElement.dataset.accent = variant;
}

function initAccentVariant() {
    const params = new URLSearchParams(window.location.search);
    const forced = params.get('accent');
    const abMode = params.get('ab');

    if (forced === 'a' || forced === 'b') {
        try {
            localStorage.setItem(ACCENT_VARIANT_STORAGE_KEY, forced);
        } catch {
        }
        setAccentVariant(forced);
        return;
    }

    if (abMode === '1') {
        let stored = null;
        try {
            stored = localStorage.getItem(ACCENT_VARIANT_STORAGE_KEY);
        } catch {
            stored = null;
        }

        const chosen = stored === 'a' || stored === 'b' ? stored : Math.random() < 0.5 ? 'a' : 'b';
        if (!stored) {
            try {
                localStorage.setItem(ACCENT_VARIANT_STORAGE_KEY, chosen);
            } catch {
            }
        }
        setAccentVariant(chosen);
        return;
    }

    setAccentVariant('b');
}

let lazyBgObserver = null;
function initLazyBackgrounds() {
    if (lazyBgObserver) lazyBgObserver.disconnect();

    const candidates = Array.from(document.querySelectorAll('[data-bg]'));
    if (candidates.length === 0) return;

    const load = (el) => {
        const url = el.getAttribute('data-bg');
        if (!url) return;
        el.style.setProperty('--bg-image', `url("${url}")`);
        el.classList.add('is-bg-loaded');
        el.removeAttribute('data-bg');
    };

    candidates.filter((el) => el.getAttribute('data-bg-eager') === 'true').forEach(load);

    const remaining = candidates.filter((el) => el.hasAttribute('data-bg'));
    if (remaining.length === 0) return;

    lazyBgObserver = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                load(entry.target);
                lazyBgObserver.unobserve(entry.target);
            }
        },
        { root: null, rootMargin: '200px 0px', threshold: 0.01 },
    );

    remaining.forEach((el) => lazyBgObserver.observe(el));
}

let revealObserver = null;
function initScrollReveals() {
    if (revealObserver) revealObserver.disconnect();

    const revealables = Array.from(document.querySelectorAll('.scroll-fade-up, .scroll-scale-in'));
    if (revealables.length === 0) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    
    const animateCounter = (el) => {
        if (el.dataset.counted === 'true') return;
        const rawTarget = el.getAttribute('data-target');
        if (!rawTarget) return;

        const target = Number(rawTarget);
        if (!Number.isFinite(target)) return;

        el.dataset.counted = 'true';

        if (prefersReducedMotion) {
            el.textContent = String(target);
            return;
        }

        const durationMs = 900;
        const start = performance.now();

        const tick = (now) => {
            const progress = Math.min(1, (now - start) / durationMs);
            const value = Math.round(target * progress);
            el.textContent = String(value);
            if (progress < 1) requestAnimationFrame(tick);
        };

        requestAnimationFrame(tick);
    };

    revealObserver = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                entry.target.classList.add('active');
                entry.target.querySelectorAll('.counter[data-target]').forEach(animateCounter);
                revealObserver.unobserve(entry.target);
            }
        },
        { root: null, rootMargin: '80px 0px', threshold: 0.05 },
    );

    revealables.forEach((el) => revealObserver.observe(el));
}

export function initClientEnhancements() {
    initAccentVariant();
    initLazyBackgrounds();
    initScrollReveals();
}

