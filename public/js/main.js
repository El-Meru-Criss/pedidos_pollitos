
document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('ppSidebar');
    const main = document.getElementById('ppMain');
    const toggle = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (!sidebar || !main || !toggle || !backdrop) {
        return;
    }

    const esMovil = () => window.innerWidth <= 991.98;

    function actualizarEstado() {
        const abierto = esMovil()
            ? sidebar.classList.contains('show')
            : !sidebar.classList.contains('collapsed');

        toggle.setAttribute('aria-expanded', String(abierto));
    }

    function cerrarMenuMovil() {
        sidebar.classList.remove('show');
        backdrop.classList.remove('show');
        actualizarEstado();
    }

    toggle.addEventListener('click', function () {

        if (esMovil()) {

            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');

        } else {

            sidebar.classList.toggle('collapsed');
            main.classList.toggle('sidebar-collapsed');

        }

        actualizarEstado();

    });

    backdrop.addEventListener('click', cerrarMenuMovil);

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && esMovil()) {
            cerrarMenuMovil();
        }

    });

    window.addEventListener('resize', function () {

        if (!esMovil()) {
            cerrarMenuMovil();
        }

        actualizarEstado();

    });

    actualizarEstado();

});
