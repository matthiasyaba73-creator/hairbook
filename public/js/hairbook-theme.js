(function () {
    const root = document.documentElement;
    const button = document.querySelector('[data-theme-toggle]');
    const storageKey = 'hairbook-theme';

    function setTheme(theme, persist = true) {
        const next = theme === 'dark' ? 'dark' : 'light';
        root.dataset.theme = next;
        if (button) {
            const darkMode = next === 'dark';
            button.setAttribute('aria-pressed', String(darkMode));
            button.setAttribute('aria-label', darkMode ? 'Activer le mode clair' : 'Activer le mode sombre');
            button.innerHTML = '<span class="theme-toggle-icon" aria-hidden="true">' + (darkMode ? '☼' : '☾') + '</span><span class="d-none d-lg-inline">' + (darkMode ? 'Mode clair' : 'Mode sombre') + '</span>';
        }
        if (persist) {
            try { localStorage.setItem(storageKey, next); } catch (error) { /* Storage may be disabled. */ }
        }
    }

    if (button) {
        setTheme(root.dataset.theme || 'light', false);
        button.addEventListener('click', function () {
            setTheme(root.dataset.theme === 'dark' ? 'light' : 'dark');
        });
    }
})();
