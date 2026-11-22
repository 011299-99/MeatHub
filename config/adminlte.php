
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | MEATPOINT SIGNATURE V50
    | CARNICERÍA 7 HERMANOS
    |--------------------------------------------------------------------------
    | Configuración de Laravel AdminLTE.
    | El diseño personalizado se carga mediante MeatPointSignature.
    */

    /*
    |--------------------------------------------------------------------------
    | INFORMACIÓN GENERAL
    |--------------------------------------------------------------------------
    */

    'title' => 'Carnicería 7 Hermanos',

    'title_prefix' => '',

    'title_postfix' => ' | MeatPoint',

    'use_ico_only' => false,

    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | GOOGLE FONTS
    |--------------------------------------------------------------------------
    */

    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | LOGOTIPO
    |--------------------------------------------------------------------------
    */

    'logo' => '<b>7 Hermanos</b>',

    'logo_img' => 'img/logo-7h-bull.png',

    'logo_img_class' => 'brand-image img-circle bg-white',

    'logo_img_xl' => null,

    'logo_img_xl_class' => 'brand-image-xs',

    'logo_img_alt' => 'Carnicería 7 Hermanos',

    /*
    |--------------------------------------------------------------------------
    | LOGOTIPO DE AUTENTICACIÓN
    |--------------------------------------------------------------------------
    */

    'auth_logo' => [

        'enabled' => true,

        'img' => [

            'path' => 'img/logo-7h-bull.png',

            'alt' => 'Carnicería 7 Hermanos',

            'class' => 'rounded-circle bg-white p-1',

            'width' => 76,

            'height' => 76,

        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | PANTALLA DE CARGA
    |--------------------------------------------------------------------------
    */

    'preloader' => [

        'enabled' => true,

        'mode' => 'fullscreen',

        'img' => [

            'path' => 'img/logo-7h-bull.png',

            'alt' => 'Carnicería 7 Hermanos',

            'effect' => 'animation__pulse',

            'width' => 90,

            'height' => 90,

        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | MENÚ DE USUARIO
    |--------------------------------------------------------------------------
    */

    'usermenu_enabled' => true,

    'usermenu_header' => false,

    'usermenu_header_class' => 'bg-danger',

    'usermenu_image' => false,

    'usermenu_desc' => false,

    'usermenu_profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | CONFIGURACIÓN DE DISEÑO
    |--------------------------------------------------------------------------
    |
    | AdminLTE permanece instalado.
    | MeatPoint Signature mejora su navegación superior.
    |
    | Usamos layout_topnav para mostrar la navegación de AdminLTE.
    | El nuevo CSS rediseña esta barra sin ocultarla.
    */

    'layout_topnav' => true,

    'layout_boxed' => null,

    'layout_fixed_sidebar' => false,

    'layout_fixed_navbar' => false,

    'layout_fixed_footer' => false,

    'layout_dark_mode' => false,

    /*
    |--------------------------------------------------------------------------
    | CLASES DE AUTENTICACIÓN
    |--------------------------------------------------------------------------
    */

    'classes_auth_card' => 'card-outline card-danger shadow-lg',

    'classes_auth_header' => 'text-center',

    'classes_auth_body' => '',

    'classes_auth_footer' => 'text-center',

    'classes_auth_icon' => 'text-danger',

    'classes_auth_btn' => 'btn-flat btn-danger',

    /*
    |--------------------------------------------------------------------------
    | CLASES GENERALES
    |--------------------------------------------------------------------------
    */

    'classes_body' => '',

    'classes_brand' => 'bg-danger',

    'classes_brand_text' => 'font-weight-bold',

    'classes_content_wrapper' => 'bg-light',

    'classes_content_header' => '',

    'classes_content' => '',

    'classes_sidebar' => 'sidebar-dark-danger elevation-4',

    'classes_sidebar_nav' => 'nav-child-indent nav-compact',

    'classes_topnav' => 'navbar-white navbar-light',

    'classes_topnav_nav' => 'navbar-expand-lg',

    'classes_topnav_container' => 'container-fluid',

    /*
    |--------------------------------------------------------------------------
    | BARRA LATERAL ORIGINAL
    |--------------------------------------------------------------------------
    |
    | Se mantiene configurada para que AdminLTE siga
    | funcionando como respaldo si JavaScript no se carga.
    */

    'sidebar_mini' => 'lg',

    'sidebar_collapse' => false,

    'sidebar_collapse_auto_size' => false,

    'sidebar_collapse_remember' => false,

    'sidebar_collapse_remember_no_transition' => true,

    'sidebar_scrollbar_theme' => 'os-theme-light',

    'sidebar_scrollbar_auto_hide' => 'l',

    'sidebar_nav_accordion' => true,

    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | SIDEBAR DERECHO
    |--------------------------------------------------------------------------
    */

    'right_sidebar' => false,

    'right_sidebar_icon' => 'fas fa-cogs',

    'right_sidebar_theme' => 'dark',

    'right_sidebar_slide' => true,

    'right_sidebar_push' => true,

    'right_sidebar_scrollbar_theme' => 'os-theme-light',

    'right_sidebar_scrollbar_auto_hide' => 'l',

    /*
    |--------------------------------------------------------------------------
    | RUTAS DEL SISTEMA
    |--------------------------------------------------------------------------
    */

    'use_route_url' => false,

    'dashboard_url' => 'home',

    'logout_url' => 'logout',

    'login_url' => 'login',

    'register_url' => 'register',

    'password_reset_url' => 'password/reset',

    'password_email_url' => 'password/email',

    'profile_url' => false,

    'disable_darkmode_routes' => false,

    /*
    |--------------------------------------------------------------------------
    | ASSETS DE LARAVEL
    |--------------------------------------------------------------------------
    */

    'laravel_asset_bundling' => false,

    'laravel_css_path' => 'css/app.css',

    'laravel_js_path' => 'js/app.js',

    /*
    |--------------------------------------------------------------------------
    | MENÚ ORIGINAL ADMINLTE
    |--------------------------------------------------------------------------
    |
    | Estos enlaces permanecen como respaldo.
    | La barra superior se mejora con
    | public/js/meatpoint-navbar.js
    */

    'menu' => [

        /*
        | BÚSQUEDA
        */

        [
            'type' => 'navbar-search',
            'text' => 'Buscar',
            'topnav_right' => true,
        ],

        [
            'type' => 'fullscreen-widget',
            'topnav_right' => true,
        ],

        [
            'type' => 'sidebar-menu-search',
            'text' => 'Buscar módulo',
        ],

        /*
        | PANEL PRINCIPAL
        */

        [
            'header' => 'PANEL PRINCIPAL',
        ],

        [
            'text' => 'Tablero',
            'url' => 'home',
            'icon' => 'fas fa-fw fa-chart-line',
        ],

        /*
        | OPERACIONES
        */

        [
            'header' => 'OPERACIÓN DIARIA',
        ],

        [
            'text' => 'Punto de venta',
            'url' => 'ventas',
            'icon' => 'fas fa-fw fa-cash-register',
        ],

        [
            'text' => 'Pedidos app',
            'url' => 'pedidos-app',
            'icon' => 'fas fa-fw fa-mobile-alt',
        ],

        [
            'text' => 'Inventario',
            'url' => 'productos',
            'icon' => 'fas fa-fw fa-boxes',
        ],

        /*
        | CATÁLOGOS
        */

        [
            'header' => 'CATÁLOGOS',
        ],

        [
            'text' => 'Categorías',
            'url' => 'categorias',
            'icon' => 'fas fa-fw fa-tags',
        ],

        [
            'text' => 'Proveedores',
            'url' => 'proveedores',
            'icon' => 'fas fa-fw fa-truck',
        ],

        /*
        | CONTENIDO
        */

        [
            'header' => 'CONTENIDO',
        ],


    ],

    /*
    |--------------------------------------------------------------------------
    | FILTROS DEL MENÚ
    |--------------------------------------------------------------------------
    */

    'filters' => [

        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,

        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,

        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,

        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,

        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,

        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,

        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,

    ],

    /*
    |--------------------------------------------------------------------------
    | PLUGINS
    |--------------------------------------------------------------------------
    |
    | IMPORTANTE:
    |
    | MeatPointSignature debe ser el único plugin
    | de diseño personalizado que esté activo.
    |
    | No cargar simultáneamente MeatPointReborn,
    | MeatPointV2 ni MeatPointAdmin.
    |
    */

    'plugins' => [

        /*
        | DATATABLES
        */

        'Datatables' => [

            'active' => false,

            'files' => [],

        ],

        /*
        | SELECT2
        */

        'Select2' => [

            'active' => false,

            'files' => [],

        ],

        /*
        | CHARTJS
        */

        'Chartjs' => [

            'active' => false,

            'files' => [],

        ],

        /*
        | SWEETALERT2
        */

        'Sweetalert2' => [

            'active' => false,

            'files' => [],

        ],

        /*
        | PACE
        */

        'Pace' => [

            'active' => false,

            'files' => [],

        ],

        /*
        |--------------------------------------------------------------------------
        | MEATPOINT SIGNATURE V50
        |--------------------------------------------------------------------------
        |
        | CSS:
        | public/css/meatpoint-signature.css
        |
        | JAVASCRIPT:
        | public/js/meatpoint-signature.js
        |
        | Se cargarán globalmente en todas las páginas
        | que utilicen adminlte::page.
        |
        */

        'MeatPointSignature' => [

            'active' => true,

            'files' => [

                [
                    'type' => 'css',

                    'asset' => true,

                    'location' => 'css/meatpoint-signature.css?v=50',
                ],

                [
                    'type' => 'css',

                    'asset' => true,

                    'location' => 'css/meatpoint-navbar.css?v=50',
                ],

                [
                    'type' => 'js',

                    'asset' => true,

                    'location' => 'js/meatpoint-navbar.js?v=50',
                ],

            ],

        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | IFRAME
    |--------------------------------------------------------------------------
    */

    'iframe' => [

        'default_tab' => [

            'url' => null,

            'title' => null,

        ],

        'buttons' => [

            'close' => true,

            'close_all' => true,

            'close_all_other' => true,

            'scroll_left' => true,

            'scroll_right' => true,

            'fullscreen' => true,

        ],

        'options' => [

            'loading_screen' => 1000,

            'auto_show_new_tab' => true,

            'use_navbar_items' => true,

        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | LIVEWIRE
    |--------------------------------------------------------------------------
    */

    'livewire' => false,

];
