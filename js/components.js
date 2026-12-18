document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.getElementById('workspace-menu');
    const sidebar = document.getElementById('workspace-sidebar');
    const scrim = document.querySelector('.workspace-scrim');
    const workspace = document.querySelector('.page-main');

    if (menuButton && sidebar && scrim) {
        const mobile = window.matchMedia('(max-width: 767px)');

        function setMenu(open, returnFocus = false) {
            sidebar.hidden = mobile.matches && !open;
            scrim.hidden = !open;
            if (workspace) workspace.inert = open;
            menuButton.setAttribute('aria-expanded', String(open));
            menuButton.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');

            if (returnFocus) menuButton.focus();
        }

        sidebar.classList.add('workspace-drawer');
        menuButton.hidden = false;
        setMenu(false);
        menuButton.addEventListener('click', () => {
            const open = menuButton.getAttribute('aria-expanded') === 'false';
            setMenu(open);
            if (open) sidebar.querySelector('a').focus();
        });
        scrim.addEventListener('click', () => setMenu(false, true));
        sidebar.addEventListener('click', event => {
            if (mobile.matches && event.target.closest('a')) setMenu(false);
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') {
                setMenu(false, true);
            }
        });
        mobile.addEventListener('change', () => setMenu(false));
    }

    if (window.lucide) window.lucide.createIcons();
});
