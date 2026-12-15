const themeStorageKey = 'theme';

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
