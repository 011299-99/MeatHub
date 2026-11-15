<?php

return [

    'title' => 'Carnicería 7 Hermanos',
    'title_prefix' => '',
    'title_postfix' => ' | Panel Administrativo',

    'use_ico_only' => false,
    'use_full_favicon' => false,

    'google_fonts' => [
        'allowed' => true,
    ],

    'logo' => '<b>7 Hermanos</b>',
'logo_img' => 'img/logo-7h-bull.png',
'logo_img_class' => 'brand-image img-circle elevation-2 bg-white',
'logo_img_xl' => null,
'logo_img_xl_class' => 'brand-image-xs',
'logo_img_alt' => 'Carnicería 7 Hermanos',

'auth_logo' => [
    'enabled' => true,
    'img' => [
        'path' => 'img/logo-7h-bull.png',
        'alt' => 'Carnicería 7 Hermanos',
        'class' => 'rounded-circle bg-white p-1',
        'width' => 70,
        'height' => 70,
    ],
],

'preloader' => [
    'enabled' => true,
    'mode' => 'fullscreen',
    'img' => [
        'path' => 'img/logo-7h-bull.png',
        'alt' => 'Carnicería 7 Hermanos',
        'effect' => 'animation__pulse',
        'width' => 80,
        'height' => 80,
    ],
],

    'usermenu_enabled' => true,
    'usermenu_header' => false,
    'usermenu_header_class' => 'bg-danger',
    'usermenu_image' => false,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    'classes_auth_card' => 'card-outline card-danger shadow-lg',
    'classes_auth_header' => 'text-center',
    'classes_auth_body' => '',
    'classes_auth_footer' => 'text-center',
    'classes_auth_icon' => 'text-danger',
    'classes_auth_btn' => 'btn-flat btn-danger',

    'classes_body' => 'layout-fixed',
    'classes_brand' => 'bg-danger',
    'classes_brand_text' => 'font-weight-light',
    'classes_content_wrapper' => 'bg-light',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-danger elevation-4',
    'classes_sidebar_nav' => 'nav-child-indent nav-compact',
    'classes_topnav' => 'navbar-white navbar-light border-bottom',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container-fluid',

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    'use_route_url' => false,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => false,
    'disable_darkmode_routes' => false,

    'laravel_asset_bundling' => false,
    'laravel_css_path' => 'css/app.css',
    'laravel_js_path' => 'js/app.js',

    'menu' => [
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

        ['header' => 'PANEL PRINCIPAL'],

        [
            'text' => 'Tablero',
            'url' => 'home',
            'icon' => 'fas fa-fw fa-chart-line',
        ],

        ['header' => 'OPERACIÓN DIARIA'],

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
            'icon' => 'fas fa-fw fa-box-open',
        ],

        ['header' => 'CATÁLOGOS'],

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

        ['header' => 'CONTENIDO'],

        [
            'text' => 'Carrusel',
            'url' => 'carrusel',
            'icon' => 'fas fa-fw fa-images',
        ],
        [
            'text' => 'Archivos',
            'url' => 'asset',
            'icon' => 'fas fa-fw fa-folder-open',
        ],

        ['header' => 'SISTEMA'],

        [
            'text' => 'Inicio',
            'url' => 'home',
            'icon' => 'fas fa-fw fa-home',
        ],
    ],

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    'plugins' => [
        'Datatables' => ['active' => false, 'files' => []],
        'Select2' => ['active' => false, 'files' => []],
        'Chartjs' => ['active' => false, 'files' => []],
        'Sweetalert2' => ['active' => false, 'files' => []],
        'Pace' => ['active' => false, 'files' => []],
    ],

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

    'livewire' => false,
];
