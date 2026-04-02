import './bootstrap';

let enhancementsModulePromise = null;
function loadEnhancementsModule() {
    if (!enhancementsModulePromise) {
        enhancementsModulePromise = import('./enhancements');
    }
    return enhancementsModulePromise;
}

function scheduleEnhancementsInit() {
    const run = () => {
        loadEnhancementsModule()
            .then((m) => m.initClientEnhancements())
            .catch(() => {});
    };

    if (typeof window !== 'undefined' && 'requestIdleCallback' in window) {
        window.requestIdleCallback(run, { timeout: 1500 });
        return;
    }

    setTimeout(run, 0);
}

function getMobileMenuElements() {
    return {
        menu: document.querySelector('[data-mobile-menu]'),
        button: document.querySelector('[data-mobile-menu-button]'),
    };
}

function setMobileMenuOpen(nextOpen) {
    const { menu, button } = getMobileMenuElements();
    if (!menu || !button) return;
    menu.classList.toggle('hidden', !nextOpen);
    button.setAttribute('aria-expanded', nextOpen ? 'true' : 'false');
}

document.addEventListener('click', (event) => {
    const target = event.target;
    if (!(target instanceof Element)) return;
    const { menu, button } = getMobileMenuElements();
    if (!menu || !button) return;

    const clickedToggle = Boolean(target.closest('[data-mobile-menu-button]'));
    if (clickedToggle) {
        setMobileMenuOpen(menu.classList.contains('hidden'));
        return;
    }

    if (menu.classList.contains('hidden')) return;
    if (menu.contains(target) || button.contains(target)) return;
    setMobileMenuOpen(false);
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    setMobileMenuOpen(false);
});

document.addEventListener('livewire:navigating', () => {
    document.documentElement.dataset.navigating = 'true';
    setMobileMenuOpen(false);
});

document.addEventListener('livewire:navigated', () => {
    delete document.documentElement.dataset.navigating;
    window.scrollTo({ top: 0, left: 0, behavior: 'auto' });
    scheduleEnhancementsInit();
});

scheduleEnhancementsInit();
