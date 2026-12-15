(() => {
    'use strict';
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const btn = document.getElementById('menuBtn');

    const toggle = open => {
        sidebar.classList.toggle('open', open);
        overlay.classList.toggle('show', open);
    };
    btn?.addEventListener('click', () => toggle(!sidebar.classList.contains('open')));
    overlay?.addEventListener('click', () => toggle(false));

    // Auto-hide flash messages
    document.querySelectorAll('.auto-hide').forEach(el => {
        setTimeout(() => { el.style.opacity = '0'; setTimeout(() => el.remove(), 500); }, 4000);
    });
})();
