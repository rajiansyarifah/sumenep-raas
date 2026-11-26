
document.addEventListener('DOMContentLoaded', function () {

    // MENU NAVIGASI HP
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    if (menuToggle && navLinks) {

        menuToggle.addEventListener('click', function () {

            const isOpen = navLinks.classList.toggle('active');

            menuToggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

            menuToggle.setAttribute(
                'aria-label',
                isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'
            );

            menuToggle.textContent = isOpen ? '✕' : '☰';
        });

        // TUTUP MENU SETELAH LINK DIPILIH
        navLinks.querySelectorAll('a').forEach(function (link) {

            link.addEventListener('click', function () {

                navLinks.classList.remove('active');

                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.setAttribute('aria-label', 'Buka menu navigasi');

                menuToggle.textContent = '☰';
            });

        });
    }

    // TAHUN OTOMATIS DI FOOTER
    const currentYear = document.getElementById('currentYear');

    if (currentYear) {
        currentYear.textContent = new Date().getFullYear();
    }

});
