// ============================================================
// RuangHadir — Global UI: top loading bar + admin mobile drawer
// ============================================================

function initLoader() {
    const loader = document.getElementById('app-loader');
    if (!loader) return;

    let hideTimer = null;
    const show = () => {
        if (hideTimer) clearTimeout(hideTimer);
        loader.classList.add('is-active');
    };
    const hide = () => {
        if (hideTimer) clearTimeout(hideTimer);
        hideTimer = setTimeout(() => loader.classList.remove('is-active'), 160);
    };

    // Show on internal link navigation and form submits.
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a');
        if (!link) return;
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || link.target === '_blank' || link.hasAttribute('data-no-loader')) return;
        // Only same-origin navigations.
        if (link.origin && link.origin !== window.location.origin) return;
        show();
    });
    document.addEventListener('submit', () => show());

    // Hide once the page is ready.
    window.addEventListener('load', hide);
    if (document.readyState === 'complete') hide();
    // Safety net so the bar never sticks.
    setTimeout(hide, 9000);
}

function initDrawer() {
    const sidebar = document.getElementById('admin-sidebar');
    const openBtn = document.getElementById('admin-menu-btn');
    if (!sidebar || !openBtn) return;

    const closeBtn = document.getElementById('admin-close-btn');
    const overlay = document.getElementById('admin-overlay');

    const open = () => {
        sidebar.classList.add('is-open');
        if (overlay) overlay.classList.add('is-open');
        openBtn.setAttribute('aria-expanded', 'true');
    };
    const close = () => {
        sidebar.classList.remove('is-open');
        if (overlay) overlay.classList.remove('is-open');
        openBtn.setAttribute('aria-expanded', 'false');
    };

    openBtn.addEventListener('click', open);
    if (closeBtn) closeBtn.addEventListener('click', close);
    if (overlay) overlay.addEventListener('click', close);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
    });
}

function initUi() {
    initLoader();
    initDrawer();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initUi);
} else {
    initUi();
}