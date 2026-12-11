/* Tailwind configuration (Play CDN).
   darkMode: 'class' makes every `dark:` utility react to the .dark class on <html>. */
tailwind.config = {
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                'primary-accent': '#10b981', /* Emerald Green */
                'primary-dark': '#059669',
                'secondary-dark': '#1e293b', /* Slate-800 */
            },
            borderRadius: {
                'xl': '0.75rem',
            }
        }
    }
}

/* Dark / light theme handling (runs in <head>, before paint, to avoid a flash). */
(function () {
    'use strict';
    var KEY = 'nvti-admin-theme';
    var root = document.documentElement;

    function preferred() {
        try {
            var saved = localStorage.getItem(KEY);
            if (saved === 'dark' || saved === 'light') { return saved; }
        } catch (e) { /* ignore */ }
        return (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
    }

    function apply(mode) {
        root.classList.toggle('dark', mode === 'dark');
        root.setAttribute('data-theme', mode);
    }

    apply(preferred());

    function init() {
        function sync() {
            var dark = root.classList.contains('dark');
            document.querySelectorAll('[data-admin-theme-toggle]').forEach(function (btn) {
                btn.setAttribute('aria-pressed', dark ? 'true' : 'false');
                btn.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
            });
        }
        document.querySelectorAll('[data-admin-theme-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var next = root.classList.contains('dark') ? 'light' : 'dark';
                apply(next);
                try { localStorage.setItem(KEY, next); } catch (e) { /* ignore */ }
                sync();
            });
        });
        sync();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
