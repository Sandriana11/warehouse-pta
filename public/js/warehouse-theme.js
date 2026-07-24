(function () {
    'use strict';

    const storageKey = 'warehouse_theme';
    const lightTheme = 'light';
    const darkTheme = 'dark-logistics';
    const allowedThemes = [lightTheme, darkTheme];

    function normalizeTheme(theme) {
        return allowedThemes.includes(theme) ? theme : lightTheme;
    }

    function getSavedTheme() {
        try {
            return normalizeTheme(localStorage.getItem(storageKey) || lightTheme);
        } catch (error) {
            return lightTheme;
        }
    }

    function updateThemeButton(theme) {
        const button = document.getElementById('themeToggle');
        if (!button) return;

        const darkActive = theme === darkTheme;
        const label = darkActive ? 'Switch to Light Mode' : 'Switch to Dark Logistics Mode';
        const icon = button.querySelector('i');

        button.setAttribute('aria-label', label);
        button.setAttribute('aria-pressed', String(darkActive));
        button.setAttribute('title', label);
        if (icon) icon.className = darkActive ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
    }

    function applyTheme(theme, persist) {
        const selectedTheme = normalizeTheme(theme);
        const root = document.documentElement;

        root.dataset.theme = selectedTheme;
        root.classList.toggle('warehouse-theme', selectedTheme === darkTheme);
        root.classList.toggle('warehouse-auth-theme', selectedTheme === darkTheme);
        root.classList.toggle('warehouse-public-theme', selectedTheme === darkTheme);

        if (persist) {
            try { localStorage.setItem(storageKey, selectedTheme); } catch (error) {}
        }

        updateThemeButton(selectedTheme);
        window.dispatchEvent(new CustomEvent('warehouse:theme-changed', {
            detail: { theme: selectedTheme }
        }));
    }

    function toggleTheme() {
        applyTheme(document.documentElement.dataset.theme === darkTheme ? lightTheme : darkTheme, true);
    }

    function initializeTheme() {
        applyTheme(getSavedTheme(), false);
        document.getElementById('themeToggle')?.addEventListener('click', toggleTheme);
    }

    window.WarehouseTheme = { getSavedTheme, applyTheme, toggleTheme, initializeTheme };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeTheme, { once: true });
    } else {
        initializeTheme();
    }
})();
