/* BengTix admin panel helpers: mobile drawer, user menu, conflict-free modals. */
(() => {
    const drawer = document.getElementById('adm-drawer');
    const sidebar = document.getElementById('adm-sidebar');

    const closeDrawer = () => {
        if (drawer) drawer.checked = false;
    };

    sidebar?.addEventListener('click', (event) => {
        if (event.target.closest('a')) closeDrawer();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeDrawer();
    });

    // Close any open <dialog> when clicking on its backdrop
    document.querySelectorAll('dialog.bt-modal, dialog.adm-dialog').forEach((dialog) => {
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });
    });

    // Auto-dismiss flash toasts
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        window.setTimeout(() => {
            toast.classList.add('is-out');
            window.setTimeout(() => toast.remove(), 420);
        }, 4200);
    });

    // Prevent double submit on admin forms
    document.querySelectorAll('form[data-once]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (!btn) return;
            window.setTimeout(() => {
                btn.disabled = true;
                btn.classList.add('is-loading');
            }, 0);
        });
    });
})();
