/* SACTD Archival Workspace Sidebar Drawer Controller (mobile <= 768px) */
(function () {
    'use strict';

    function initSidebar() {
        var sidebar = document.getElementById('aw-sidebar');
        var backdrop = document.getElementById('aw-backdrop');
        var openBtn = document.getElementById('aw-menu-open');
        var closeBtn = document.getElementById('aw-menu-close');

        if (!sidebar) return;

        function setOpen(open) {
            sidebar.classList.toggle('is-open', open);
            if (backdrop) {
                backdrop.classList.toggle('is-open', open);
            }
            if (openBtn) {
                openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            document.body.style.overflow = open ? 'hidden' : '';
        }

        if (openBtn) {
            openBtn.addEventListener('click', function () {
                setOpen(!sidebar.classList.contains('is-open'));
            });
        }
        if (closeBtn) {
            closeBtn.addEventListener('click', function () { setOpen(false); });
        }
        if (backdrop) {
            backdrop.addEventListener('click', function () { setOpen(false); });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
                setOpen(false);
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 768 && sidebar.classList.contains('is-open')) {
                setOpen(false);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSidebar);
    } else {
        initSidebar();
    }
})();
