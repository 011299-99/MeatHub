/* ==========================================================
   MEATPOINT REBORN V20
   CARNICERÍA 7 HERMANOS
   NAVEGACIÓN GLOBAL
   ========================================================== */

(function () {
    'use strict';

    const MODULOS = [
        {
            titulo: 'Operaciones',
            icono: 'fas fa-cash-register',
            items: [
                {
                    nombre: 'Punto de venta',
                    ruta: '/ventas',
                    icono: 'fas fa-cash-register'
                },
                {
                    nombre: 'Pedidos app',
                    ruta: '/pedidos-app',
                    icono: 'fas fa-mobile-alt'
                },
                {
                    nombre: 'Inventario',
                    ruta: '/productos',
                    icono: 'fas fa-boxes'
                }
            ]
        },
        {
            titulo: 'Catálogos',
            icono: 'fas fa-layer-group',
            items: [
                {
                    nombre: 'Categorías',
                    ruta: '/categorias',
                    icono: 'fas fa-tags'
                },
                {
                    nombre: 'Proveedores',
                    ruta: '/proveedores',
                    icono: 'fas fa-truck'
                }
            ]
        },
        {
            titulo: 'Contenido',
            icono: 'fas fa-images',
            items: [
                {
                    nombre: 'Carrusel',
                    ruta: '/carrusel',
                    icono: 'fas fa-images'
                },
                {
                    nombre: 'Archivos',
                    ruta: '/asset',
                    icono: 'fas fa-folder-open'
                }
            ]
        }
    ];

    function iniciarMeatPoint() {

        const barraOriginal =
            document.querySelector('.main-header');

        const sidebarOriginal =
            document.querySelector('.main-sidebar');

        const wrapper =
            document.querySelector('.wrapper');

        if (!barraOriginal || !sidebarOriginal || !wrapper) {
            console.warn('MeatPoint: No se encontró la estructura AdminLTE.');
            return;
        }

        if (document.getElementById('mp-new-shell')) {
            return;
        }

        const rutaActual =
            window.location.pathname.replace(/\/+$/, '') || '/';

        function estaActivo(ruta) {
            return rutaActual === ruta ||
                rutaActual.startsWith(ruta + '/');
        }

        const navInicio = `
            <a href="/home"
               class="mpn-nav-link ${estaActivo('/home') ? 'active' : ''}">
                <i class="fas fa-th-large"></i>
                <span>Tablero</span>
            </a>
        `;

        const navGrupos = MODULOS.map(function (grupo) {

            const actual = grupo.items.some(function (item) {
                return estaActivo(item.ruta);
            });

            const enlaces = grupo.items.map(function (item) {

                return `
                    <a href="${item.ruta}"
                       class="mpn-dropdown-link ${estaActivo(item.ruta) ? 'active' : ''}">

                        <span class="mpn-dropdown-icon">
                            <i class="${item.icono}"></i>
                        </span>

                        <span>${item.nombre}</span>

                        <i class="fas fa-arrow-right mpn-link-arrow"></i>
                    </a>
                `;
            }).join('');

            return `
                <details class="mpn-nav-group ${actual ? 'current' : ''}">

                    <summary class="mpn-nav-link">
                        <i class="${grupo.icono}"></i>
                        <span>${grupo.titulo}</span>
                        <i class="fas fa-chevron-down mpn-chevron"></i>
                    </summary>

                    <div class="mpn-dropdown">
                        <div class="mpn-dropdown-heading">
                            ${grupo.titulo}
                        </div>
                        ${enlaces}
                    </div>

                </details>
            `;
        }).join('');

        const shell = document.createElement('div');

        shell.id = 'mp-new-shell';
        shell.className = 'mpn-shell';

        shell.innerHTML = `
            <header class="mpn-header">

                <div class="mpn-header-inner">

                    <a href="/home" class="mpn-brand">

                        <span class="mpn-brand-image">
                            <img
                                src="/img/logo-7h-bull.png"
                                alt="Carnicería 7 Hermanos">
                        </span>

                        <span class="mpn-brand-text">
                            <strong>7 HERMANOS</strong>
                            <small>MEATPOINT / ADMIN</small>
                        </span>

                    </a>

                    <div class="mpn-header-right">

                        <span class="mpn-system-label">
                            <span class="mpn-live-dot"></span>
                            Panel administrativo
                        </span>

                        <div class="mpn-account">

                            <button
                                class="mpn-account-trigger"
                                id="mp-account-toggle"
                                type="button"
                                aria-expanded="false"
                                aria-controls="mp-account-panel">

                                <span class="mpn-avatar">
                                    <i class="fas fa-user"></i>
                                </span>

                                <span class="mpn-user-name">
                                    Mi cuenta
                                </span>

                                <i class="fas fa-chevron-down"></i>

                            </button>

                            <div
                                class="mpn-account-panel"
                                id="mp-account-panel"
                                hidden>

                                <button
                                    type="button"
                                    id="mp-logout-button">

                                    <i class="fas fa-sign-out-alt"></i>
                                    Cerrar sesión

                                </button>

                            </div>

                        </div>

                        <button
                            class="mpn-mobile-button"
                            id="mp-mobile-toggle"
                            type="button"
                            aria-label="Abrir navegación"
                            aria-controls="mp-navigation"
                            aria-expanded="false">

                            <i class="fas fa-bars"></i>

                        </button>

                    </div>

                </div>

            </header>

            <div class="mpn-navigation" id="mp-navigation">

                <div class="mpn-navigation-inner">

                    <nav class="mpn-menu" aria-label="Navegación principal">
                        ${navInicio}
                        ${navGrupos}
                    </nav>

                    <a href="/ventas/create"
                       class="mpn-new-sale">
                        <i class="fas fa-plus"></i>
                        Nueva venta
                    </a>

                </div>

            </div>

            <div
                class="mpn-mobile-backdrop"
                id="mp-mobile-backdrop">
            </div>
        `;

        wrapper.insertBefore(shell, wrapper.firstChild);

        // Recuperar nombre de usuario desde AdminLTE.
        const usuarioOriginal = barraOriginal.querySelector(
            '.user-menu .dropdown-toggle, .user-menu > a'
        );

        if (usuarioOriginal) {
            const nombre = usuarioOriginal.textContent.trim();

            if (nombre) {
                shell.querySelector('.mpn-user-name').textContent =
                    nombre;
            }
        }

        // ================================================
        // CERRAR SESIÓN
        // ================================================

        const botonSalir =
            document.getElementById('mp-logout-button');

        botonSalir.addEventListener('click', function () {

            const formularioExistente = document.querySelector(
                'form[action$="/logout"]'
            );

            if (formularioExistente) {
                if (formularioExistente.requestSubmit) {
                    formularioExistente.requestSubmit();
                } else {
                    formularioExistente.submit();
                }
                return;
            }

            const csrf = document.querySelector(
                'meta[name="csrf-token"]'
            )?.content || document.querySelector(
                'input[name="_token"]'
            )?.value;

            if (!csrf) {
                alert(
                    'No se encontró el token de seguridad. ' +
                    'Actualiza la página y vuelve a intentarlo.'
                );
                return;
            }

            const formulario = document.createElement('form');

            formulario.method = 'POST';
            formulario.action = '/logout';
            formulario.style.display = 'none';

            const token = document.createElement('input');

            token.type = 'hidden';
            token.name = '_token';
            token.value = csrf;

            formulario.appendChild(token);
            document.body.appendChild(formulario);

            formulario.submit();
        });

        // ================================================
        // MENÚ DE USUARIO
        // ================================================

        const cuenta =
            document.getElementById('mp-account-toggle');

        const panelCuenta =
            document.getElementById('mp-account-panel');

        cuenta.addEventListener('click', function () {

            const abierto = !panelCuenta.hidden;

            panelCuenta.hidden = abierto;

            cuenta.setAttribute(
                'aria-expanded',
                String(!abierto)
            );
        });

        // ================================================
        // NAVEGACIÓN MÓVIL
        // ================================================

        const botonMovil =
            document.getElementById('mp-mobile-toggle');

        const navegacion =
            document.getElementById('mp-navigation');

        const fondoMovil =
            document.getElementById('mp-mobile-backdrop');

        function cerrarMovil() {

            navegacion.classList.remove('mobile-open');

            fondoMovil.classList.remove('visible');

            document.body.classList.remove('mpn-menu-open');

            botonMovil.setAttribute('aria-expanded', 'false');

            botonMovil.querySelector('i').className =
                'fas fa-bars';
        }

        botonMovil.addEventListener('click', function () {

            const abierto =
                navegacion.classList.toggle('mobile-open');

            fondoMovil.classList.toggle('visible', abierto);

            document.body.classList.toggle(
                'mpn-menu-open',
                abierto
            );

            botonMovil.setAttribute(
                'aria-expanded',
                String(abierto)
            );

            botonMovil.querySelector('i').className =
                abierto ? 'fas fa-times' : 'fas fa-bars';
        });

        fondoMovil.addEventListener('click', cerrarMovil);

        // ================================================
        // DESPLEGABLES
        // ================================================

        shell.querySelectorAll('.mpn-nav-group').forEach(
            function (grupo) {

                grupo.addEventListener('toggle', function () {

                    if (!grupo.open) return;

                    shell.querySelectorAll('.mpn-nav-group').forEach(
                        function (otro) {

                            if (otro !== grupo) {
                                otro.open = false;
                            }

                        }
                    );
                });
            }
        );

        // Cerrar al hacer clic fuera.
        document.addEventListener('click', function (event) {

            if (!event.target.closest('.mpn-nav-group')) {

                shell.querySelectorAll(
                    '.mpn-nav-group[open]'
                ).forEach(function (grupo) {
                    grupo.open = false;
                });
            }

            if (!event.target.closest('.mpn-account')) {

                panelCuenta.hidden = true;

                cuenta.setAttribute(
                    'aria-expanded',
                    'false'
                );
            }
        });

        // Cerrar con Escape.
        document.addEventListener('keydown', function (event) {

            if (event.key !== 'Escape') return;

            cerrarMovil();

            panelCuenta.hidden = true;

            cuenta.setAttribute('aria-expanded', 'false');

            shell.querySelectorAll(
                '.mpn-nav-group[open]'
            ).forEach(function (grupo) {
                grupo.open = false;
            });
        });

        // ================================================
        // ACTIVACIÓN DEL DISEÑO
        // ================================================

        document.body.classList.add('mpn-ready');

        requestAnimationFrame(function () {
            shell.classList.add('mpn-loaded');
        });

        console.info(
            'MeatPoint Reborn V20: navegación activada.'
        );
    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            iniciarMeatPoint
        );

    } else {

        iniciarMeatPoint();

    }

})();