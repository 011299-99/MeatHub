
/*
|--------------------------------------------------------------------------
| MEATPOINT NAVBAR V50
| Carnicería 7 Hermanos
|--------------------------------------------------------------------------
| Mejora la barra superior original de AdminLTE.
| No reemplaza la navegación ni modifica las funciones del sistema.
*/

(() => {
    'use strict';

    function iniciar() {

        // Solo aplicar cuando AdminLTE utiliza navegación superior.
        if (!document.body.classList.contains('layout-top-nav')) {
            return;
        }

        // Buscar la barra de navegación original.
        const barra = document.querySelector(
            '.wrapper > .main-header.navbar'
        );

        // Evitar ejecutar el diseño dos veces.
        if (!barra || barra.dataset.mpNavbar === '1') {
            return;
        }

        barra.dataset.mpNavbar = '1';

        /*
        |--------------------------------------------------------------------------
        | IDENTIFICAR EL MÓDULO ACTIVO
        |--------------------------------------------------------------------------
        */

        const actual = location.pathname.replace(/\/+$/, '') || '/';

        barra.querySelectorAll(
            '.navbar-nav > .nav-item > a.nav-link[href]'
        ).forEach(enlace => {

            try {

                const url = new URL(enlace.href, location.origin);

                if (
                    url.origin !== location.origin ||
                    !url.pathname ||
                    url.pathname === '/'
                ) {
                    return;
                }

                const ruta = url.pathname.replace(/\/+$/, '') || '/';

                if (
                    actual === ruta ||
                    actual.startsWith(ruta + '/')
                ) {

                    enlace.classList.add('mp-nav-active');

                    enlace.setAttribute(
                        'aria-current',
                        'page'
                    );
                }

            } catch (_) {

                // Ignorar enlaces no válidos.

            }

        });

        /*
        |--------------------------------------------------------------------------
        | PERSONALIZAR PERFIL DE USUARIO
        |--------------------------------------------------------------------------
        */

        const enlaceUsuario = barra.querySelector(
            '.user-menu > a.nav-link'
        );

        if (
            enlaceUsuario &&
            !enlaceUsuario.querySelector('.mp-user-avatar')
        ) {

            const avatar = document.createElement('span');

            avatar.className = 'mp-user-avatar';

            avatar.setAttribute('aria-hidden', 'true');

            avatar.innerHTML = '<i class="fas fa-user"></i>';

            enlaceUsuario.prepend(avatar);
        }

        /*
        |--------------------------------------------------------------------------
        | EFECTO AL DESPLAZARSE
        |--------------------------------------------------------------------------
        */

        function actualizarBarra() {

            barra.classList.toggle(
                'mp-navbar-scrolled',
                window.scrollY > 12
            );
        }

        actualizarBarra();

        window.addEventListener(
            'scroll',
            actualizarBarra,
            { passive: true }
        );

    }

    /*
    |--------------------------------------------------------------------------
    | INICIAR CUANDO CARGUE LA PÁGINA
    |--------------------------------------------------------------------------
    */

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            iniciar
        );

    } else {

        iniciar();

    }

})();
