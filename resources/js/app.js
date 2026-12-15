const themeStorageKey = 'theme';

const healthProtocolIconPaths = {
    shield: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 3v5c0 5-3.4 8.5-8 10-4.6-1.5-8-5-8-10V6l8-3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>',
    medical: '<circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m-4-4h8"/>',
    alert: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3L2.8 19h18.4L12 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 3h.01"/>',
    fire: '<path stroke-linecap="round" stroke-linejoin="round" d="M17.7 18.7A8 8 0 016.3 7.3S7 9 9 10c0-2 .5-5 3-7 2 2 4.1 2.8 5.7 4.3A8 8 0 0117.7 18.7z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.9 16.1A3 3 0 1012 11l-1 3H9c0 .8.3 1.5.9 2.1z"/>',
    earthquake: '<path stroke-linecap="round" stroke-linejoin="round" d="M3 7c2 0 2 2 4 2s2-2 4-2 2 2 4 2 2-2 4-2M3 12c2 0 2 2 4 2s2-2 4-2 2 2 4 2 2-2 4-2M3 17c2 0 2 2 4 2s2-2 4-2 2 2 4 2 2-2 4-2"/>',
    weather: '<path stroke-linecap="round" stroke-linejoin="round" d="M4 16a4 4 0 013.2-3.9A5 5 0 0117 10a4 4 0 010 8H8a4 4 0 01-4-2z"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 21l1-2m4 2l1-2m4 2l1-2"/>',
};

window.healthProtocolIconMarkup = function (icon) {
    const iconPath = Object.prototype.hasOwnProperty.call(healthProtocolIconPaths, icon)
        ? healthProtocolIconPaths[icon]
        : healthProtocolIconPaths.shield;

    return `<svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">${iconPath}</svg>`;
};

function getStoredTheme() {
    try {
        const theme = localStorage.getItem(themeStorageKey);

        return theme === 'dark' || theme === 'light' ? theme : null;
    } catch {
        return null;
    }
}

function getInitialTheme() {
    return getStoredTheme()
        ?? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
}

function updateThemeControls(theme) {
    const isDark = theme === 'dark';

    document.querySelectorAll('[data-theme-toggle]').forEach((control) => {
        control.setAttribute('aria-pressed', String(isDark));
        control.setAttribute('aria-label', `Switch to ${isDark ? 'light' : 'dark'} mode`);
        control.setAttribute('title', `Switch to ${isDark ? 'light' : 'dark'} mode`);
        control.querySelector('[data-theme-icon="light"]')?.toggleAttribute('hidden', isDark);
        control.querySelector('[data-theme-icon="dark"]')?.toggleAttribute('hidden', !isDark);
    });
}

function setTheme(theme, persist = true) {
    const isDark = theme === 'dark';

    document.documentElement.classList.toggle('dark', isDark);
    document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';

    if (persist) {
        try {
            localStorage.setItem(themeStorageKey, theme);
        } catch {
            // The selected theme remains active for this page when storage is unavailable.
        }
    }

    updateThemeControls(theme);
}

window.toggleTheme = function () {
    const isDark = document.documentElement.classList.contains('dark');

    setTheme(isDark ? 'light' : 'dark');
};

setTheme(getInitialTheme(), false);
