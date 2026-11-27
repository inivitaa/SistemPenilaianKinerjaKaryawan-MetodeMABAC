// Menu hamburger untuk tampilan HP
document.addEventListener('DOMContentLoaded', function () {
    const hamburgerButton = document.getElementById('hamburgerButton');
    const sidebarNav = document.getElementById('sidebarNav');

    if (!hamburgerButton || !sidebarNav) {
        return;
    }

    hamburgerButton.addEventListener('click', function () {
        const isOpen = sidebarNav.classList.toggle('menu-open');

        hamburgerButton.setAttribute('aria-expanded', isOpen);
        hamburgerButton.setAttribute(
            'aria-label',
            isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'
        );
    });
});
