// Presentation only: a native disclosure for the small-screen navigation.
(() => {
    const menu = document.querySelector('.menu-principal');
    if (!menu) return;
    const toggle = menu.querySelector('summary');
    const mobile = window.matchMedia('(max-width: 700px)');
    const sync = () => {
        menu.open = !mobile.matches;
        toggle.setAttribute('aria-expanded', String(menu.open));
    };
    sync();
    mobile.addEventListener('change', sync);
    menu.addEventListener('toggle', () => {
        toggle.setAttribute('aria-expanded', String(menu.open));
    });
    menu.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobile.matches && menu.open) {
            menu.open = false;
            toggle.focus();
        }
    });
})();
