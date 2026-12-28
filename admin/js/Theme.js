/* SACTD Archival Workspace Theme Controller
   Runs in <head> before paint to prevent theme flash.
   Persists data-theme="light" | "dark" in localStorage; defaults to prefers-color-scheme. */
(function () {
    'use strict';

    var STORAGE_KEY = 'sactd-admin-theme';
    var root = document.documentElement;

    function getPreferredTheme() {
        try {
            var saved = localStorage.getItem(STORAGE_KEY);
            if (saved === 'dark' || saved === 'light') {
                return saved;
            }
        } catch (e) { /* ignore storage errors */ }
        return (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)
            ? 'dark'
            : 'light';
    }

    function applyTheme(mode) {
        var isDark = mode === 'dark';
        root.setAttribute('data-theme', isDark ? 'dark' : 'light');
        root.classList.toggle('dark', isDark);
        document.dispatchEvent(new CustomEvent('aw:theme-change', { detail: { theme: isDark ? 'dark' : 'light' } }));
    }

    applyTheme(getPreferredTheme());

    function bindToggles() {
        var buttons = document.querySelectorAll('[data-admin-theme-toggle]');

        function syncButtons() {
            var isDark = root.getAttribute('data-theme') === 'dark';
            buttons.forEach(function (btn) {
                btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                btn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
                var label = btn.querySelector('[data-theme-label]');
                if (label) {
                    label.textContent = isDark ? 'Light' : 'Dark';
                }
            });
        }

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                applyTheme(next);
                try {
                    localStorage.setItem(STORAGE_KEY, next);
                } catch (e) { /* ignore */ }
                syncButtons();
            });
        });

        syncButtons();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindToggles);
    } else {
        bindToggles();
    }
})();
