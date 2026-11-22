
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <meta name="theme-color" content="#650e23">

    <title>Crear cuenta | MeatPoint</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    >

    <style>

        :root {
            --vino: #650e23;
            --vino-oscuro: #3c0918;
            --rojo: #ae1c35;
            --dorado: #d9ab72;
            --crema: #fbf7f1;
            --blanco: #ffffff;
            --texto: #30212a;
            --gris: #887c82;
            --borde: #ece2df;

            --sombra:
                0 18px 55px rgba(68,22,37,.075);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--texto);
            background: var(--crema);
        }

        button,
        input {
            font: inherit;
        }

        a {
            text-decoration: none;
        }

        button:focus-visible,
        input:focus-visible,
        a:focus-visible {
            outline: 3px solid var(--dorado);
            outline-offset: 3px;
        }

        /* ============================================
           BARRA SUPERIOR
        ============================================ */

        .topbar {
            position: relative;
            z-index: 10;

            width: 100%;

            background: linear-gradient(
                110deg,
                #420a19,
                #721127 65%,
                #4b0a1b
            );

            border-bottom: 3px solid var(--dorado);
        }

        .topbar-inner {
            max-width: 1350px;
            min-height: 86px;

            margin: 0 auto;
            padding: 13px 30px;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 14px;

            color: white;
        }

        .brand-logo {
            width: 52px;
            height: 52px;
            flex: 0 0 52px;

            padding: 6px;
            border-radius: 13px;

            display: grid;
            place-items: center;

            background: #fffaf2;

            box-shadow:
                0 7px 20px rgba(0,0,0,.18);

            transition: transform .3s;
        }

        .brand:hover .brand-logo {
            transform: rotate(-5deg) scale(1.05);
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-name strong {
            display: block;

            color: white;

            font-family: Manrope, sans-serif;
            font-size: 1.07rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .brand-name small {
            display: block;
            margin-top: 5px;

            color: #efc99f;
            font-size: .65rem;
            font-weight: 800;
            letter-spacing: .18em;
        }

        .topbar-login {
            display: inline-flex;
            align-items: center;
            gap: 10px;

            padding: 11px 18px;

            border: 1px solid rgba(255,255,255,.3);
            border-radius: 10px;

            color: #fff7f1;
            font-size: .83rem;
            font-weight: 800;

            transition:
                background .2s,
                transform .2s;
        }

        .topbar-login:hover {
            transform: translateY(-2px);
            background: rgba(255,255,255,.12);
        }

        /* ============================================
           FONDO
        ============================================ */

        .page {
            position: relative;
            overflow: hidden;

            min-height: calc(100vh - 89px);

            background:
                radial-gradient(
                    circle at 12% 25%,
                    rgba(217,171,114,.11),
                    transparent 29%
                ),
                radial-gradient(
                    circle at 90% 85%,
                    rgba(174,28,53,.075),
                    transparent 32%
                ),
                #fbf7f1;
        }

        .page::before,
        .page::after {
            content: '';
            position: absolute;

            border-radius: 50%;
            pointer-events: none;
        }

        .page::before {
            width: 460px;
            height: 460px;

            top: -260px;
            right: -130px;

            border: 1px solid rgba(151,52,70,.08);

            box-shadow:
                0 0 0 65px rgba(151,52,70,.025),
                0 0 0 135px rgba(151,52,70,.016);
        }

        .page::after {
            width: 360px;
            height: 360px;

            left: -220px;
            bottom: -200px;

            border: 1px solid rgba(217,171,114,.22);
        }

        .page-inner {
            position: relative;
            z-index: 1;

            max-width: 1150px;
            margin: 0 auto;
            padding: 58px 25px 70px;
        }

        /* ============================================
           TÍTULO
        ============================================ */

        .page-heading {
            text-align: center;
            margin-bottom: 36px;

            animation: appear .65s ease both;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;

            color: var(--rojo);
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .18em;
        }

        .eyebrow::before,
        .eyebrow::after {
            content: '';
            width: 23px;
            height: 1px;
            background: var(--dorado);
        }

        .page-heading h1 {
            font-family: Manrope, sans-serif;
            font-size: clamp(2rem,3.5vw,3.15rem);
            font-weight: 800;
            letter-spacing: -.06em;

            margin: 15px 0 10px;
        }

        .page-heading p {
            max-width: 510px;
            margin: 0 auto;

            color: var(--gris);
            font-size: .93rem;
            line-height: 1.7;
        }

        /* ============================================
           PANEL
        ============================================ */

        .register-panel {
            max-width: 870px;
            margin: 0 auto;

            background: rgba(255,255,255,.96);

            border: 1px solid #efe4df;
            border-radius: 22px;

            box-shadow: var(--sombra);
            overflow: hidden;

            animation: panelAppear .75s ease both;
        }

        .panel-accent {
            height: 5px;

            background: linear-gradient(
                90deg,
                var(--vino),
                var(--rojo),
                var(--dorado)
            );
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;

            padding: 35px 42px 24px;

            border-bottom: 1px solid var(--borde);
        }

        .panel-header h2 {
            margin: 0 0 7px;

            font-family: Manrope, sans-serif;
            font-size: 1.24rem;
            font-weight: 800;
        }

        .panel-header p {
            margin: 0;

            color: var(--gris);
            font-size: .83rem;
            line-height: 1.6;
        }

        .panel-header-icon {
            display: grid;
            place-items: center;

            flex: 0 0 52px;
            width: 52px;
            height: 52px;

            border-radius: 14px;

            background: #faebed;
            color: var(--rojo);
            font-size: 1.2rem;
        }

        /* ============================================
           FORMULARIO
        ============================================ */

        .form-body {
            padding: 34px 42px 38px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 23px 22px;
        }

        .form-group {
            min-width: 0;
        }

        .form-label {
            display: block;
            margin-bottom: 10px;

            color: #58444d;
            font-size: .81rem;
            font-weight: 800;
        }

        .required {
            color: var(--rojo);
        }

        .input-wrapper {
            display: flex;
            align-items: center;

            min-height: 54px;

            border: 1px solid #e8deda;
            border-radius: 11px;

            background: #fffdfb;

            transition:
                border-color .2s,
                box-shadow .2s;
        }

        .input-wrapper:hover {
            border-color: #d9c1c0;
        }

        .input-wrapper:focus-within {
            border-color: #b84459;

            box-shadow:
                0 0 0 4px rgba(174,28,53,.075);
        }

        .input-wrapper.invalid {
            border-color: #cf4358;
        }

        .input-icon {
            display: grid;
            place-items: center;

            flex: 0 0 46px;
            width: 46px;
            height: 52px;

            color: #b4a0a2;
            font-size: .91rem;
        }

        .input-wrapper input {
            flex: 1;
            min-width: 0;

            width: 100%;
            height: 52px;

            padding: 0 12px 0 0;

            border: 0;
            outline: 0;
            background: transparent;

            color: var(--texto);
            font-size: .88rem;
        }

        .input-wrapper input::placeholder {
            color: #afa1a1;
        }

        .toggle-password {
            display: grid;
            place-items: center;

            width: 42px;
            height: 42px;
            flex: 0 0 42px;

            margin-right: 4px;

            border: 0;
            border-radius: 8px;

            background: transparent;
            color: #a38f94;

            cursor: pointer;
        }

        .toggle-password:hover {
            background: #faeff0;
            color: var(--rojo);
        }

        /* ============================================
           FORTALEZA DE CONTRASEÑA
        ============================================ */

        .strength {
            margin-top: 12px;
        }

        .strength-bars {
            display: grid;
            grid-template-columns: repeat(4,1fr);
            gap: 6px;
        }

        .strength-bars span {
            height: 5px;

            border-radius: 99px;
            background: #ece5e1;

            transition: background .2s;
        }

        .strength-bars[data-level="1"] span:nth-child(-n+1) {
            background: #c94c56;
        }

        .strength-bars[data-level="2"] span:nth-child(-n+2) {
            background: #d79a51;
        }

        .strength-bars[data-level="3"] span:nth-child(-n+3) {
            background: #9aab58;
        }

        .strength-bars[data-level="4"] span:nth-child(-n+4) {
            background: #478660;
        }

        .strength-text {
            display: block;
            margin-top: 8px;

            color: var(--gris);
            font-size: .73rem;
        }

        .confirm-text {
            display: block;
            margin-top: 9px;

            color: var(--gris);
            font-size: .75rem;
        }

        .confirm-text.good {
            color: #43845d;
        }

        .confirm-text.bad {
            color: #bc3048;
        }

        .field-error {
            display: block;
            margin-top: 8px;

            color: #b1223c;
            font-size: .76rem;
        }

        /* ============================================
           ERRORES
        ============================================ */

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;

            padding: 14px 16px;
            margin-bottom: 25px;

            border: 1px solid #efcbd0;
            border-radius: 11px;

            background: #fff1f3;
            color: #992a40;

            font-size: .83rem;
            line-height: 1.6;
        }

        /* ============================================
           BOTÓN
        ============================================ */

        .form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;

            margin-top: 31px;
            padding-top: 27px;

            border-top: 1px solid var(--borde);
        }

        .footer-note {
            display: flex;
            align-items: center;
            gap: 11px;

            max-width: 310px;

            color: var(--gris);
            font-size: .77rem;
            line-height: 1.6;
        }

        .footer-note i {
            color: #b68c61;
            font-size: 1.2rem;
        }

        .submit-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 11px;

            min-height: 51px;
            padding: 13px 30px;

            border: 0;
            border-radius: 11px;

            background: linear-gradient(
                110deg,
                #781127,
                #b8203a
            );

            color: white;

            font-size: .87rem;
            font-weight: 800;
            cursor: pointer;

            box-shadow:
                0 10px 25px rgba(118,17,39,.17);

            transition:
                transform .2s,
                box-shadow .2s;
        }

        .submit-button:hover {
            transform: translateY(-3px);

            box-shadow:
                0 15px 30px rgba(118,17,39,.25);
        }

        .submit-button:disabled {
            opacity: .7;
            cursor: not-allowed;
        }

        /* ============================================
           PIE DE PÁGINA
        ============================================ */

        .bottom-login {
            text-align: center;

            margin-top: 27px;

            color: var(--gris);
            font-size: .84rem;
        }

        .bottom-login a {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            margin-left: 5px;

            color: var(--rojo);
            font-weight: 800;
        }

        .bottom-login a:hover {
            text-decoration: underline;
        }

        .page-footer {
            margin-top: 50px;

            text-align: center;

            color: #aa9c9a;
            font-size: .74rem;
        }

        .page-footer strong {
            color: #8e6468;
        }

        /* ============================================
           ANIMACIONES
        ============================================ */

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes panelAppear {
            from {
                opacity: 0;
                transform: translateY(25px) scale(.985);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        /* ============================================
           RESPONSIVE
        ============================================ */

        @media (max-width: 700px) {

            .topbar-inner {
                padding: 12px 18px;
                min-height: 76px;
            }

            .brand-name strong {
                font-size: .88rem;
            }

            .brand-name small {
                font-size: .56rem;
            }

            .brand-logo {
                width: 43px;
                height: 43px;
                flex-basis: 43px;
            }

            .topbar-login {
                padding: 10px 12px;
                font-size: .76rem;
            }

            .page-inner {
                padding: 40px 17px 55px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .panel-header {
                padding: 25px 24px 22px;
            }

            .form-body {
                padding: 26px 24px;
            }

            .form-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .submit-button {
                width: 100%;
            }
        }

        @media (max-width: 420px) {

            .topbar-login span {
                display: none;
            }

            .register-panel {
                border-radius: 16px;
            }

            .page-heading h1 {
                font-size: 1.85rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
            }
        }

    </style>

</head>

<body>

<header class="topbar">

    <div class="topbar-inner">

        <a class="brand" href="{{ url('/') }}">

            <span class="brand-logo">
                <img
                    src="{{ asset('img/logo-7h-bull.png') }}"
                    alt="Logo Carnicería 7 Hermanos"
                >
            </span>

            <span class="brand-name">
                <strong>Carnicería 7 Hermanos</strong>
                <small>MEATPOINT</small>
            </span>

        </a>

        <a href="{{ route('login') }}" class="topbar-login">

            <i class="fas fa-sign-in-alt"></i>
            <span>Iniciar sesión</span>

        </a>

    </div>

</header>

<main class="page">

    <div class="page-inner">

        <div class="page-heading">

            <span class="eyebrow">
                MEATPOINT · REGISTRO
            </span>

            <h1>Crear una cuenta</h1>

            <p>
                Completa tus datos para registrarte
                en el sistema administrativo de
                Carnicería 7 Hermanos.
            </p>

        </div>

        <section class="register-panel">

            <div class="panel-accent"></div>

            <div class="panel-header">

                <div>
                    <h2>Información de acceso</h2>

                    <p>
                        Ingresa tus datos personales y
                        configura una contraseña.
                    </p>
                </div>

                <div class="panel-header-icon">
                    <i class="fas fa-user-plus"></i>
                </div>

            </div>

            <div class="form-body">

                @if($errors->any())

                    <div class="alert" role="alert">

                        <i class="fas fa-exclamation-circle"></i>

                        <span>
                            No se pudo completar el registro.
                            Revisa los campos marcados.
                        </span>

                    </div>

                @endif

                <form
                    method="POST"
                    action="{{ route('register') }}"
                    id="registerForm"
                >
                    @csrf

                    <div class="form-grid">

                        <div class="form-group">

                            <label class="form-label" for="name">
                                Nombre completo
                                <span class="required">*</span>
                            </label>

                            <div class="input-wrapper @error('name') invalid @enderror">

                                <span class="input-icon">
                                    <i class="far fa-user"></i>
                                </span>

                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    placeholder="Tu nombre completo"
                                    autocomplete="name"
                                    maxlength="255"
                                    required
                                    autofocus
                                >

                            </div>

                            @error('name')
                                <span class="field-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label" for="email">
                                Correo electrónico
                                <span class="required">*</span>
                            </label>

                            <div class="input-wrapper @error('email') invalid @enderror">

                                <span class="input-icon">
                                    <i class="far fa-envelope"></i>
                                </span>

                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    placeholder="correo@ejemplo.com"
                                    autocomplete="email"
                                    maxlength="255"
                                    required
                                >

                            </div>

                            @error('email')
                                <span class="field-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label" for="password">
                                Contraseña
                                <span class="required">*</span>
                            </label>

                            <div class="input-wrapper @error('password') invalid @enderror">

                                <span class="input-icon">
                                    <i class="fas fa-lock"></i>
                                </span>

                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    placeholder="Mínimo 8 caracteres"
                                    autocomplete="new-password"
                                    minlength="8"
                                    required
                                >

                                <button
                                    type="button"
                                    class="toggle-password"
                                    data-target="password"
                                    aria-label="Mostrar contraseña"
                                    aria-pressed="false"
                                >
                                    <i class="far fa-eye"></i>
                                </button>

                            </div>

                            <div class="strength">

                                <div
                                    id="strengthBars"
                                    class="strength-bars"
                                    data-level="0"
                                    aria-hidden="true"
                                >
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>

                                <span
                                    id="strengthText"
                                    class="strength-text"
                                    aria-live="polite"
                                >
                                    Utiliza una contraseña segura.
                                </span>

                            </div>

                            @error('password')
                                <span class="field-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label
                                class="form-label"
                                for="password_confirmation"
                            >
                                Confirmar contraseña
                                <span class="required">*</span>
                            </label>

                            <div class="input-wrapper">

                                <span class="input-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </span>

                                <input
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    placeholder="Repite tu contraseña"
                                    autocomplete="new-password"
                                    minlength="8"
                                    required
                                >

                                <button
                                    type="button"
                                    class="toggle-password"
                                    data-target="password_confirmation"
                                    aria-label="Mostrar contraseña"
                                    aria-pressed="false"
                                >
                                    <i class="far fa-eye"></i>
                                </button>

                            </div>

                            <span
                                id="confirmationText"
                                class="confirm-text"
                                aria-live="polite"
                            ></span>

                        </div>

                    </div>

                    <div class="form-footer">

                        <div class="footer-note">

                            <i class="fas fa-shield-alt"></i>

                            <span>
                                Utiliza un correo al que tengas
                                acceso y una contraseña segura.
                            </span>

                        </div>

                        <button
                            type="submit"
                            class="submit-button"
                            id="registerButton"
                        >
                            <i class="fas fa-user-plus"></i>

                            <span id="registerButtonText">
                                Crear mi cuenta
                            </span>
                        </button>

                    </div>

                </form>

            </div>

        </section>

        <div class="bottom-login">

            ¿Ya tienes una cuenta?

            <a href="{{ route('login') }}">
                Iniciar sesión
                <i class="fas fa-arrow-right"></i>
            </a>

        </div>

        <footer class="page-footer">

            © {{ date('Y') }} Carnicería 7 Hermanos

            ·

            Desarrollado por <strong>WESOFTWARE</strong>

        </footer>

    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const password = document.getElementById('password');

    const confirmation = document.getElementById(
        'password_confirmation'
    );

    const bars = document.getElementById('strengthBars');

    const strengthText = document.getElementById(
        'strengthText'
    );

    const confirmationText = document.getElementById(
        'confirmationText'
    );

    const form = document.getElementById('registerForm');

    const button = document.getElementById(
        'registerButton'
    );

    const buttonText = document.getElementById(
        'registerButtonText'
    );

    /* MOSTRAR Y OCULTAR CONTRASEÑAS */

    document.querySelectorAll('.toggle-password').forEach(
        function (toggle) {

            toggle.addEventListener('click', function () {

                const target = document.getElementById(
                    toggle.dataset.target
                );

                if (!target) {
                    return;
                }

                const visible = target.type === 'text';

                target.type = visible
                    ? 'password'
                    : 'text';

                toggle.setAttribute(
                    'aria-pressed',
                    String(!visible)
                );

                toggle.setAttribute(
                    'aria-label',
                    visible
                        ? 'Mostrar contraseña'
                        : 'Ocultar contraseña'
                );

                toggle.querySelector('i').className = visible
                    ? 'far fa-eye'
                    : 'far fa-eye-slash';

            });
        }
    );

    /* FORTALEZA ORIENTATIVA */

    function actualizarFortaleza() {

        if (!password || !bars || !strengthText) {
            return;
        }

        const valor = password.value;

        if (!valor) {
            bars.dataset.level = '0';

            strengthText.textContent =
                'Utiliza una contraseña segura.';

            return;
        }

        let nivel = 0;

        if (valor.length >= 8) {
            nivel++;
        }

        if (valor.length >= 12) {
            nivel++;
        }

        if (/[a-z]/.test(valor) && /[A-Z]/.test(valor)) {
            nivel++;
        }

        if (/\d/.test(valor) && /[^a-zA-Z0-9]/.test(valor)) {
            nivel++;
        }

        bars.dataset.level = String(nivel);

        const textos = [
            'Contraseña muy corta',
            'Contraseña básica',
            'Contraseña aceptable',
            'Contraseña buena',
            'Contraseña más robusta'
        ];

        strengthText.textContent = textos[nivel];
    }

    /* COMPROBAR CONTRASEÑAS */

    function verificarConfirmacion() {

        if (!password || !confirmation) {
            return;
        }

        if (!confirmation.value) {

            confirmationText.textContent = '';
            confirmationText.className = 'confirm-text';
            confirmation.setCustomValidity('');

            return;
        }

        const coincide =
            password.value === confirmation.value;

        confirmationText.textContent = coincide
            ? 'Las contraseñas coinciden.'
            : 'Las contraseñas no coinciden.';

        confirmationText.className = coincide
            ? 'confirm-text good'
            : 'confirm-text bad';

        confirmation.setCustomValidity(
            coincide
                ? ''
                : 'Las contraseñas no coinciden.'
        );
    }

    if (password) {
        password.addEventListener('input', function () {
            actualizarFortaleza();
            verificarConfirmacion();
        });
    }

    if (confirmation) {
        confirmation.addEventListener(
            'input',
            verificarConfirmacion
        );
    }

    /* EVITAR DOBLE ENVÍO */

    if (form && button) {

        form.addEventListener('submit', function (event) {

            verificarConfirmacion();

            if (!form.checkValidity()) {

                event.preventDefault();
                form.reportValidity();

                return;
            }

            if (button.disabled) {

                event.preventDefault();
                return;
            }

            button.disabled = true;

            buttonText.textContent =
                'Creando cuenta...';

            button.querySelector('i').className =
                'fas fa-circle-notch fa-spin';

        });
    }

});
</script>

</body>
</html>
