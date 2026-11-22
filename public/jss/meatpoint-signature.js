
/**
 * MEATPOINT SIGNATURE V45
 * Carnicería 7 Hermanos
 * Navegación global personalizada
 */

(() => {
    'use strict';

    const $ = (selector, root = document) =>
        root.querySelector(selector);

    const $$ = (selector, root = document) =>
        Array.from(root.querySelectorAll(selector));

    const modulos = [
        {
            nombre: 'Operaciones',
            icono: 'fa-cash-register',
            items: [
                {
                    nombre: 'Punto de venta',
                    descripcion: 'Ventas del negocio',
                    ruta: '/ventas',
                    icono: 'fa-cash-register'
                },
                {
                    nombre: 'Pedidos app',
                    descripcion: 'Pedidos de clientes',
                    ruta: '/pedidos-app',
                    icono: 'fa-mobile-alt'
                },
                {
                    nombre: 'Inventario',
                    descripcion: 'Productos y existencias',
                    ruta: '/productos',
                    icono: 'fa-boxes'
                }
            ]
        },
        {
            nombre: 'Catálogos',
            icono: 'fa-layer-group',
            items: [
                {
                    nombre: 'Categorías',
                    descripcion: 'Organizar productos',
                    ruta: '/categorias',
                    icono: 'fa-tags'
                },
                {
                    nombre: 'Proveedores',
                    descripcion: 'Abastecimiento',
                    ruta: '/proveedores',
                    icono: 'fa-truck'
                }
            ]
        },
        {
            nombre: 'Contenido',
            icono: 'fa-images',
            items: [
                {
                    nombre: 'Carrusel',
                    descripcion: 'Imágenes destacadas',
                    ruta: '/carrusel',
                    icono: 'fa-images'
                },
                {
                    nombre: 'Archivos',
                    descripcion: 'Gestión de archivos',
                    ruta: '/asset',
                    icono: 'fa-folder-open'
                }
            ]
        }
    ];

    function escapar(valor) {
        return String(valor ?? '').replace(
            /[&<>"']/g,
            caracter => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            })[caracter]
        );
    }

    function icono(nombre) {
        return `<i class="fas ${nombre}" aria-hidden="true"></i>`;
    }

    function rutaActual() {
        return location.pathname.replace(/\/+$/, '') || '/';
    }

    function activo(ruta) {
        return rutaActual() === ruta ||
            rutaActual().startsWith(ruta + '/');
    }

    function construirMenu() {
        return modulos.map((grupo, indice) => {

            const seleccionado = grupo.items.some(
                item => activo(item.ruta)
            );

            const enlaces = grupo.items.map(item => `
                <a href="${item.ruta}"
                   class="mps-dropdown-link ${activo(item.ruta) ? 'active' : ''}"
                   ${activo(item.ruta) ? 'aria-current="page"' : ''}>

                    <span class="mps-dropdown-icon">
                        ${icono(item.icono)}
                    </span>

                    <span class="mps-dropdown-copy">
                        <strong>${escapar(item.nombre)}</strong>
                        <small>${escapar(item.descripcion)}</small>
                    </span>

                    ${icono('fa-arrow-right')}
                </a>
            `).join('');

            return `
                <div class="mps-nav-group ${seleccionado ? 'is-current' : ''}">

                    <button type="button"
                            class="mps-nav-button"
                            aria-expanded="false"
                            aria-controls="mps-menu-${indice}">

                        ${icono(grupo.icono)}
                        <span>${escapar(grupo.nombre)}</span>
                        ${icono('fa-chevron-down')}
                    </button>

                    <div class="mps-dropdown"
                         id="mps-menu-${indice}"
                         hidden>

                        <div class="mps-dropdown-eyebrow">
                            ${escapar(grupo.nombre.toUpperCase())}
                        </div>

                        ${enlaces}
                    </div>
                </div>
            `;
        }).join('');
    }

    function plantilla() {
        return `
            <div id="mps-shell" class="mps-shell">

                <header class="mps-brandbar">
                    <div class="mps-brandbar-inner">

                        <a href="/home" class="mps-brand">

                            <span class="mps-brand-logo">
                                <img src="/img/logo-7h-bull.png"
                                     alt="Carnicería 7 Hermanos">
                            </span>

                            <span class="mps-brand-copy">
                                <strong>
                                    Carnicería
                                    <span>7 Hermanos</span>
                                </strong>

                                <small>
                                    MEATPOINT · SISTEMA ADMINISTRATIVO
                                </small>
                            </span>
                        </a>

                        <div class="mps-brandbar-claim">
                            <span class="mps-claim-rule"></span>

                            <span>
                                Tradición en cada corte.
                                <em>Tecnología en cada pedido.</em>
                            </span>
                        </div>

                        <div class="mps-header-actions">

                            <span class="mps-header-tag">
                                ${icono('fa-award')}
                                Calidad y control
                            </span>

                            <div class="mps-account">

                                <button type="button"
                                        class="mps-account-btn"
                                        id="mps-account-toggle"
                                        aria-expanded="false">

                                    <span class="mps-avatar">
                                        ${icono('fa-user')}
                                    </span>

                                    <span class="mps-account-name">
                                        Mi cuenta
                                    </span>

                                    ${icono('fa-chevron-down')}
                                </button>

                                <div id="mps-account-menu"
                                     class="mps-account-menu"
                                     hidden>

                                    <div class="mps-account-menu-head">
                                        SESIÓN ADMINISTRATIVA
                                    </div>

                                    <button type="button"
                                            id="mps-logout">

                                        ${icono('fa-sign-out-alt')}
                                        Cerrar sesión
                                    </button>
                                </div>
                            </div>

                            <button type="button"
                                    id="mps-mobile-toggle"
                                    class="mps-mobile-toggle"
                                    aria-label="Abrir menú"
                                    aria-expanded="false">

                                ${icono('fa-bars')}
                            </button>

                        </div>
                    </div>
                </header>

                <div class="mps-nav" id="mps-nav">
                    <div class="mps-nav-inner">

                        <nav class="mps-links"
                             aria-label="Menú principal">

                            <a href="/home"
                               class="mps-nav-home ${activo('/home') ? 'active' : ''}">

                                ${icono('fa-home')}
                                Tablero
                            </a>

                            ${construirMenu()}
                        </nav>

                        <a href="/ventas/create"
                           class="mps-create">

                            ${icono('fa-plus')}
                            Nueva venta
                        </a>
                    </div>
                </div>

                <button type="button"
                        id="mps-screen"
                        class="mps-screen"
                        aria-label="Cerrar menú"
                        hidden>
                </button>

            </div>
        `;
    }

    function obtenerToken() {
        return $('meta[name="csrf-token"]')?.content ||
               $('input[name="_token"]')?.value ||
               '';
    }

    function cerrarSesion() {

        const formularioExistente = $$('form').find(form => {
            try {
                const url = new URL(form.action);
                return url.pathname.replace(/\/$/, '') === '/logout' &&
                    form.method.toLowerCase() === 'post';
            } catch (_) {
                return false;
            }
        });

        if (formularioExistente) {
            formularioExistente.submit();
            return;
        }

        const token = obtenerToken();

        if (!token) {
            alert('No se encontró el token CSRF. Actualiza la página.');
            return;
        }

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/logout';
        form.hidden = true;

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = '_token';
        input.value = token;

        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }

    function iniciar() {

        // No activar en login ni registro.
        if (
            location.pathname === '/login' ||
            location.pathname === '/register'
        ) {
            return;
        }

        // Buscar la estructura que genera AdminLTE.
        const wrapper = $('.wrapper');

        if (!wrapper) {
            console.warn(
                '[MeatPoint] No se encontró .wrapper. ' +
                'Esta vista podría no utilizar adminlte::page.'
            );
            return;
        }

        if ($('#mps-shell')) {
            return;
        }

        const barraAnterior = $('.main-header');

        const template = document.createElement('template');
        template.innerHTML = plantilla().trim();

        const shell = template.content.firstElementChild;

        if (!shell) {
            console.error('[MeatPoint] No se pudo crear el menú.');
            return;
        }

        // Primero instalamos la navegación nueva.
        wrapper.insertBefore(shell, wrapper.firstChild);

        // Recuperar el nombre del usuario si existe.
        const usuarioAnterior = barraAnterior
            ? (
                $('.user-menu .dropdown-toggle', barraAnterior) ||
                $('.user-menu > a', barraAnterior)
            )
            : null;

        const nombreUsuario = usuarioAnterior?.textContent?.trim();

        if (nombreUsuario) {
            $('.mps-account-name', shell).textContent =
                nombreUsuario;
        }

        const grupos = $$('.mps-nav-group', shell);

        function cerrarGrupos() {
            grupos.forEach(grupo => {
                grupo.classList.remove('open');

                const boton = $('.mps-nav-button', grupo);
                const menu = $('.mps-dropdown', grupo);

                if (boton) {
                    boton.setAttribute('aria-expanded', 'false');
                }

                if (menu) {
                    menu.hidden = true;
                }
            });
        }

        grupos.forEach(grupo => {
            const boton = $('.mps-nav-button', grupo);
            const menu = $('.mps-dropdown', grupo);

            boton.addEventListener('click', () => {
                const abrir = menu.hidden;

                cerrarGrupos();
                cerrarCuenta();

                menu.hidden = !abrir;
                grupo.classList.toggle('open', abrir);
                boton.setAttribute('aria-expanded', String(abrir));
            });
        });

        const cuenta = $('#mps-account-toggle', shell);
        const cuentaMenu = $('#mps-account-menu', shell);

        function cerrarCuenta() {
            cuentaMenu.hidden = true;
            cuenta.setAttribute('aria-expanded', 'false');
        }

        cuenta.addEventListener('click', () => {
            const abrir = cuentaMenu.hidden;

            cerrarGrupos();

            cuentaMenu.hidden = !abrir;
            cuenta.setAttribute('aria-expanded', String(abrir));
        });

        $('#mps-logout', shell).addEventListener(
            'click',
            cerrarSesion
        );

        const botonMovil = $('#mps-mobile-toggle', shell);
        const nav = $('#mps-nav', shell);
        const fondo = $('#mps-screen', shell);

        function cerrarMovil() {
            nav.classList.remove('mobile-open');
            fondo.hidden = true;

            botonMovil.setAttribute('aria-expanded', 'false');
            botonMovil.setAttribute('aria-label', 'Abrir menú');
            botonMovil.innerHTML = icono('fa-bars');

            document.body.classList.remove('mps-mobile-lock');
        }

        botonMovil.addEventListener('click', () => {
            const abrir = !nav.classList.contains('mobile-open');

            nav.classList.toggle('mobile-open', abrir);
            fondo.hidden = !abrir;

            botonMovil.setAttribute('aria-expanded', String(abrir));
            botonMovil.setAttribute(
                'aria-label',
                abrir ? 'Cerrar menú' : 'Abrir menú'
            );

            botonMovil.innerHTML = icono(
                abrir ? 'fa-times' : 'fa-bars'
            );

            document.body.classList.toggle(
                'mps-mobile-lock',
                abrir
            );
        });

        fondo.addEventListener('click', cerrarMovil);

        document.addEventListener('click', event => {
            if (!event.target.closest('.mps-nav-group')) {
                cerrarGrupos();
            }

            if (!event.target.closest('.mps-account')) {
                cerrarCuenta();
            }
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                cerrarGrupos();
                cerrarCuenta();
                cerrarMovil();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 940) {
                cerrarMovil();
            }
        }, { passive: true });

        // Ya existe el menú nuevo: ocultamos el anterior.
        document.body.classList.add('mps-ready');

        requestAnimationFrame(() => {
            shell.classList.add('mps-visible');
        });

        // Animaciones de aparición.
        const reducir = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        if (!reducir && 'IntersectionObserver' in window) {

            const elementos = $$(
                '.content-wrapper .card, ' +
                '.mps-panel, ' +
                '.mps-metric'
            ).slice(0, 40);

            const observer = new IntersectionObserver(entradas => {

                entradas.forEach(entrada => {
                    if (entrada.isIntersecting) {
                        entrada.target.classList.add('mps-seen');
                        observer.unobserve(entrada.target);
                    }
                });

            }, { threshold: 0.05 });

            elementos.forEach((elemento, indice) => {
                elemento.classList.add('mps-reveal');

                elemento.style.setProperty(
                    '--mps-delay',
                    `${Math.min(indice, 6) * 40}ms`
                );

                observer.observe(elemento);
            });
        }

        console.info(
            '[MeatPoint Signature V45] Diseño activado correctamente.'
        );
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', iniciar);
    } else {
        iniciar();
    }

})();
