const THEME_STORAGE_KEY = 'pokdakan-theme';

function getStoredTheme() {
    try {
        return localStorage.getItem(THEME_STORAGE_KEY) === 'dark' ? 'dark' : 'light';
    } catch {
        return 'light';
    }
}

function syncThemeUi(theme) {
    const isDark = theme === 'dark';
    document.documentElement.classList.toggle('dark', isDark);

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        btn.setAttribute('title', isDark ? 'Ganti ke Tema Terang' : 'Ganti ke Tema Gelap');

        const sun = btn.querySelector('[data-theme-icon="sun"]');
        const moon = btn.querySelector('[data-theme-icon="moon"]');
        if (sun) {
            sun.classList.toggle('hidden', !isDark);
        }
        if (moon) {
            moon.classList.toggle('hidden', isDark);
        }
    });
}

window.applyPokdakanTheme = function applyPokdakanTheme(theme) {
    const normalized = theme === 'dark' ? 'dark' : 'light';
    try {
        localStorage.setItem(THEME_STORAGE_KEY, normalized);
    } catch {
        // Ignore storage errors in private browsing contexts
    }
    syncThemeUi(normalized);
};

window.togglePokdakanTheme = function togglePokdakanTheme() {
    const nextTheme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
    window.applyPokdakanTheme(nextTheme);
};

window.togglePokdakanMobileNav = function togglePokdakanMobileNav(forceState) {
    const drawer = document.getElementById('mobile-nav-drawer');
    const openIcon = document.getElementById('mobile-nav-icon-open');
    const closeIcon = document.getElementById('mobile-nav-icon-close');
    if (!drawer) {
        return;
    }

    const shouldOpen = typeof forceState === 'boolean' ? forceState : drawer.classList.contains('hidden');
    drawer.classList.toggle('hidden', !shouldOpen);
    if (openIcon) {
        openIcon.classList.toggle('hidden', shouldOpen);
    }
    if (closeIcon) {
        closeIcon.classList.toggle('hidden', !shouldOpen);
    }
};

function initPokdakanTheme() {
    syncThemeUi(getStoredTheme());
}

document.addEventListener('DOMContentLoaded', initPokdakanTheme);
document.addEventListener('livewire:navigated', initPokdakanTheme);
window.addEventListener('storage', (event) => {
    if (event.key === THEME_STORAGE_KEY) {
        initPokdakanTheme();
    }
});

initPokdakanTheme();
