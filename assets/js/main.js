/* SACTD site - interactive behaviour (vanilla JS, no dependencies) */
(function () {
    'use strict';

    /* ---------- Theme (light / dark) ---------- */
    var root = document.documentElement;
    try {
        var saved = localStorage.getItem('sactd-theme');
        if (saved !== 'dark' && saved !== 'light') {
            saved = (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
        }
        root.setAttribute('data-theme', saved);
    } catch (e) { /* ignore */ }

    function syncSwitch() {
        var dark = root.getAttribute('data-theme') === 'dark';
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            btn.setAttribute('aria-pressed', dark ? 'true' : 'false');
            btn.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
        });
    }
    document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var dark = root.getAttribute('data-theme') === 'dark';
            var next = dark ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            try { localStorage.setItem('sactd-theme', next); } catch (e) { /* ignore */ }
            syncSwitch();
        });
    });
    syncSwitch();

    /* ---------- Mobile navigation ---------- */
    var navToggle = document.querySelector('[data-nav-toggle]');
    var navMenu = document.getElementById('primary-menu');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function () {
            var open = navMenu.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* ---------- Hero carousel ---------- */
    (function () {
        var carousel = document.querySelector('[data-carousel]');
        if (!carousel) { return; }
        var slides = Array.prototype.slice.call(carousel.querySelectorAll('[data-slide]'));
        if (slides.length <= 1) { return; }
        var dots = Array.prototype.slice.call(carousel.querySelectorAll('[data-dot]'));
        var prev = carousel.querySelector('[data-prev]');
        var next = carousel.querySelector('[data-next]');
        var current = 0;
        var timer = null;

        function goTo(index) {
            var target = (index + slides.length) % slides.length;
            if (target === current) { return; }
            slides[current].classList.remove('active');
            slides[current].setAttribute('aria-hidden', 'true');
            if (dots[current]) { dots[current].classList.remove('active'); }
            current = target;
            slides[current].classList.add('active');
            slides[current].setAttribute('aria-hidden', 'false');
            if (dots[current]) { dots[current].classList.add('active'); }
        }
        function stop() { if (timer) { clearInterval(timer); timer = null; } }
        function start() { stop(); if (!document.hidden) { timer = setInterval(function () { goTo(current + 1); }, 5000); } }

        if (prev) { prev.addEventListener('click', function () { goTo(current - 1); start(); }); }
        if (next) { next.addEventListener('click', function () { goTo(current + 1); start(); }); }
        dots.forEach(function (dot, i) { dot.addEventListener('click', function () { goTo(i); start(); }); });
        carousel.addEventListener('pointerenter', stop);
        carousel.addEventListener('pointerleave', start);
        document.addEventListener('visibilitychange', function () { document.hidden ? stop() : start(); });
        start();
    })();

    /* ---------- Client-side course filter (catalogue page) ---------- */
    (function () {
        var form = document.querySelector('[data-course-filter]');
        if (!form) { return; }
        var search = form.querySelector('[data-filter-search]');
        var dept = form.querySelector('[data-filter-dept]');
        var level = form.querySelector('[data-filter-level]');
        var cards = Array.prototype.slice.call(document.querySelectorAll('[data-course-item]'));
        var countEl = document.querySelector('[data-result-count]');
        var emptyEl = document.querySelector('[data-empty]');

        function apply() {
            var q = (search ? search.value : '').trim().toLowerCase();
            var d = dept ? dept.value : '';
            var l = level ? level.value : '';
            var visible = 0;
            cards.forEach(function (card) {
                var hay = card.getAttribute('data-search') || '';
                var match = (!q || hay.indexOf(q) !== -1)
                    && (!d || card.getAttribute('data-dept') === d)
                    && (!l || card.getAttribute('data-level') === l);
                card.style.display = match ? '' : 'none';
                if (match) { visible++; }
            });
            if (countEl) { countEl.textContent = visible + (visible === 1 ? ' programme' : ' programmes'); }
            if (emptyEl) { emptyEl.style.display = visible === 0 ? 'block' : 'none'; }
            var params = [];
            if (q) { params.push('q=' + encodeURIComponent(q)); }
            if (d) { params.push('dept=' + encodeURIComponent(d)); }
            history.replaceState(null, '', location.pathname + (params.length ? '?' + params.join('&') : ''));
        }
        [search, dept, level].forEach(function (el) { if (el) { el.addEventListener('input', apply); el.addEventListener('change', apply); } });
        apply();
    })();

    /* ---------- Feedback dialog ---------- */
    (function () {
        var dialog = document.getElementById('feedbackModal');
        var openBtn = document.querySelector('[data-feedback-open]');
        if (!dialog || !openBtn) { return; }
        openBtn.addEventListener('click', function () { dialog.showModal(); });
        dialog.addEventListener('click', function (event) {
            var b = dialog.getBoundingClientRect();
            if (event.clientX < b.left || event.clientX > b.right || event.clientY < b.top || event.clientY > b.bottom) { dialog.close(); }
        });
    })();

    /* ---------- Prefill apply form from ?course= ---------- */
    (function () {
        var select = document.querySelector('[data-prefill-course]');
        if (!select) { return; }
        var params = new URLSearchParams(location.search);
        var value = params.get('course');
        if (value) {
            Array.prototype.forEach.call(select.options, function (opt) {
                if (opt.value === value) { select.value = value; }
            });
        }
    })();
})();
