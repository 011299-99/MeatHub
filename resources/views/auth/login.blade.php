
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

    <meta name="theme-color" content="#590d20">

    <title>Iniciar sesión | MeatPoint</title>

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
            --vino-profundo: #370916;
            --vino-claro: #8d1c32;
            --rojo: #af1932;
            --dorado: #d9ae76;
            --dorado-claro: #f1d4a9;
            --crema: #faf5ee;
            --blanco: #ffffff;
            --texto: #30252a;
            --gris: #8c8183;
            --borde: #eae1dd;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
        }

        body {
            min-height: 100vh;

            font-family: 'DM Sans', sans-serif;
            background: var(--crema);
            color: var(--texto);

            -webkit-font-smoothing: antialiased;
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

        /* ESTRUCTURA */

        .auth-layout {
            min-height: 100vh;

            display: grid;
            grid-template-columns:
                minmax(0,1.05fr)
                minmax(430px,.95fr);
        }

        /* SECCIÓN IZQUIERDA */

        .auth-brand {
            position: relative;
            isolation: isolate;
            overflow: hidden;

            display: flex;
            flex-direction: column;
            justify-content: space-between;

            padding: clamp(35px,5vw,80px);

            background:
                radial-gradient(
                    ellipse at 75% 80%,
                    rgba(193,49,73,.38),
                    transparent 43%
                ),
                linear-gradient(
                    145deg,
                    #290811,
                    #510b1d 47%,
                    #831c35
                );

            color: white;
        }

        .auth-brand::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: -1;

            background: repeating-linear-gradient(
                135deg,
                transparent 0 74px,
                rgba(255,255,255,.018) 75px 76px
            );
        }

        .auth-brand::after {
            content: '';
            position: absolute;

            width: 650px;
            height: 650px;

            top: 30%;
            right: -280px;

            border-radius: 50%;

            background: radial-gradient(
                circle,
                rgba(239,185,117,.16),
                transparent 65%
            );

            animation: glowMove 10s ease-in-out infinite;
            pointer-events: none;
        }

        /* MARCA */

        .brand-header {
            position: relative;
            z-index: 2;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand-identity {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .brand-logo {
            width: 70px;
            height: 70px;
            flex: 0 0 70px;

            padding: 9px;

            border-radius: 19px;
            background: #fffaf3;

            border: 1px solid rgba(255,255,255,.55);

            box-shadow:
                0 15px 35px rgba(0,0,0,.2);

            transition: transform .3s;
        }

        .brand-logo:hover {
            transform: rotate(-5deg) scale(1.05);
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-name strong {
            display: block;

            font-family: Manrope, sans-serif;
            font-size: 1.22rem;
            line-height: 1.24;

            font-weight: 800;
            letter-spacing: -.03em;
        }

        .brand-name span {
            display: block;
            margin-top: 7px;

            color: var(--dorado-claro);
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .21em;
        }

        .brand-version {
            padding: 9px 14px;

            border: 1px solid rgba(255,255,255,.19);
            border-radius: 999px;

            color: #f0d5d6;
            background: rgba(255,255,255,.05);

            font-size: .69rem;
            font-weight: 750;
        }

        /* PRESENTACIÓN */

        .brand-content {
            position: relative;
            z-index: 2;

            max-width: 640px;
            padding: 70px 0;

            animation: formAppear .85s ease both;
        }

        .brand-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 12px;

            color: var(--dorado-claro);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .18em;
        }

        .brand-eyebrow::before {
            content: '';
            width: 31px;
            height: 2px;
            background: var(--dorado);
        }

        .brand-content h1 {
            font-family: Manrope, sans-serif;

            font-size: clamp(3rem,5.1vw,5.4rem);
            font-weight: 800;
            letter-spacing: -.075em;
            line-height: 1.09;

            margin: 26px 0;
        }

        .brand-content h1 span {
            color: var(--dorado-claro);
        }

        .brand-content > p {
            max-width: 465px;

            color: rgba(255,247,244,.76);

            font-size: 1.01rem;
            line-height: 1.85;
        }

        /* TARJETAS DECORATIVAS */

        .brand-features {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 13px;

            margin-top: 38px;
        }

        .brand-feature {
            padding: 19px 15px;

            border-radius: 15px;
            border: 1px solid rgba(255,255,255,.12);

            background: rgba(255,255,255,.065);

            transition:
                transform .3s,
                background .3s;
        }

        .brand-feature:hover {
            transform: translateY(-5px);
            background: rgba(255,255,255,.11);
        }

        .brand-feature i {
            display: block;

            margin-bottom: 16px;

            color: var(--dorado-claro);
            font-size: 1.25rem;
        }

        .brand-feature strong {
            display: block;
            font-size: .77rem;
            font-weight: 800;
            line-height: 1.5;
        }

        .brand-feature small {
            display: block;
            margin-top: 5px;

            color: #d6b5bb;
            font-size: .69rem;
        }

        /* PIE IZQUIERDO */

        .brand-footer {
            position: relative;
            z-index: 2;

            display: flex;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;

            padding-top: 25px;

            border-top: 1px solid rgba(255,255,255,.13);

            color: #d0aeb6;
            font-size: .73rem;
        }

        .brand-footer strong {
            color: #f2d4ae;
        }

        /* FORMULARIO DERECHO */

        .auth-form-section {
            position: relative;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 65px clamp(32px,5vw,90px);

            background:
                radial-gradient(
                    ellipse at 100% 0%,
                    rgba(183,43,66,.055),
                    transparent 42%
                ),
                #fdf9f4;
        }

        .auth-form-section::before {
            content: '';
            position: absolute;
            inset: 25px;

            border: 1px solid rgba(135,79,76,.055);
            border-radius: 22px;
            pointer-events: none;
        }

        .login-container {
            position: relative;
            z-index: 1;

            width: 100%;
            max-width: 440px;

            animation: formAppear .85s ease both;
        }

        .login-icon {
            width: 77px;
            height: 77px;

            padding: 9px;
            margin-bottom: 27px;

            border: 1px solid var(--borde);
            border-radius: 20px;

            background: white;

            box-shadow:
                0 12px 32px rgba(74,18,35,.07);
        }

        .login-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .login-eyebrow {
            margin-bottom: 11px;

            color: var(--rojo);

            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .17em;
        }

        .login-container h2 {
            margin: 0;

            font-family: Manrope, sans-serif;
            font-size: clamp(1.85rem,2.8vw,2.65rem);
            font-weight: 800;
            letter-spacing: -.06em;
            line-height: 1.2;
        }

        .login-subtitle {
            margin: 13px 0 34px;

            color: var(--gris);

            font-size: .93rem;
            line-height: 1.7;
        }

        /* CAMPOS */

        .form-group {
            margin-bottom: 23px;
        }

        .form-label {
            display: block;

            margin-bottom: 11px;

            color: #59434b;
            font-size: .82rem;
            font-weight: 800;
        }

        .form-input-wrapper {
            display: flex;
            align-items: center;

            height: 58px;

            border: 1px solid #e7dcd9;
            border-radius: 13px;

            background: white;
            overflow: hidden;

            transition:
                border-color .25s,
                box-shadow .25s;
        }

        .form-input-wrapper:hover {
            border-color: #d5bbb9;
        }

        .form-input-wrapper:focus-within {
            border-color: #b03b53;

            box-shadow:
                0 0 0 4px rgba(176,59,83,.085);
        }

        .form-input-wrapper.invalid {
            border-color: #ce435a;
        }

        .form-input-wrapper > i {
            display: grid;
            place-items: center;

            width: 55px;
            height: 100%;
            flex: 0 0 55px;

            color: #b8a3a3;
            font-size: 1.02rem;
        }

        .form-input-wrapper input {
            flex: 1;
            min-width: 0;
            height: 100%;

            padding: 0 15px 0 0;

            border: 0;
            outline: 0;
            background: transparent;

            color: var(--texto);
            font-size: .93rem;
        }

        .form-input-wrapper input::placeholder {
            color: #b3a5a6;
        }

        .password-toggle {
            width: 45px;
            height: 44px;

            flex: 0 0 45px;
            margin-right: 5px;

            border: 0;
            border-radius: 9px;

            color: #a58f95;
            background: transparent;

            cursor: pointer;
        }

        .password-toggle:hover {
            color: var(--rojo);
            background: #fff1f3;
        }

        /* RECORDAR Y RECUPERAR */

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;

            margin: 8px 0 30px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 10px;

            color: #79666e;
            font-size: .83rem;
            font-weight: 700;
            cursor: pointer;
        }

        .remember-label input {
            width: 17px;
            height: 17px;
            margin: 0;

            accent-color: var(--rojo);
        }

        .forgot-link {
            color: var(--rojo);

            font-size: .82rem;
            font-weight: 800;
        }

        .forgot-link:hover {
            color: var(--vino-profundo);
        }

        /* BOTÓN */

        .login-button {
            position: relative;

            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;

            width: 100%;
            min-height: 58px;

            border: 0;
            border-radius: 13px;

            background: linear-gradient(
                110deg,
                #7f1129,
                #b71e39
            );

            color: white;

            font-size: .94rem;
            font-weight: 800;

            cursor: pointer;
            overflow: hidden;

            box-shadow:
                0 13px 27px rgba(124,16,42,.17);

            transition:
                transform .25s,
                box-shadow .25s;
        }

        .login-button:hover {
            transform: translateY(-3px);

            box-shadow:
                0 19px 35px rgba(124,16,42,.25);
        }

        .login-button:disabled {
            cursor: not-allowed;
            opacity: .75;
        }

        .login-button i {
            color: #f4d4ae;
        }

        /* ERRORES */

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;

            padding: 15px 16px;
            margin-bottom: 24px;

            border: 1px solid #edc8ce;
            border-radius: 12px;

            color: #a12641;
            background: #fff0f2;

            font-size: .84rem;
            line-height: 1.6;
        }

        .alert.success {
            background: #eaf6ed;
            border-color: #cae6d0;
            color: #36734b;
        }

        .field-error {
            display: block;
            margin-top: 8px;

            color: #b42540;
            font-size: .78rem;
        }

        /* REGISTRO */

        .login-divider {
            display: flex;
            align-items: center;
            gap: 16px;

            margin: 33px 0 23px;

            color: #b5a8a5;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .07em;
        }

        .login-divider::before,
        .login-divider::after {
            content: '';
            height: 1px;
            flex: 1;
            background: var(--borde);
        }

        .register-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;

            min-height: 49px;

            border: 1px solid #e7d9d2;
            border-radius: 12px;

            background: white;
            color: var(--vino);

            font-size: .83rem;
            font-weight: 800;

            transition: transform .2s;
        }

        .register-link:hover {
            transform: translateY(-2px);
        }

        .secure-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;

            margin-top: 32px;

            color: #a19291;
            font-size: .75rem;
            text-align: center;
        }

        .secure-note i {
            color: #bd9161;
        }

        /* ANIMACIONES */

        @keyframes glowMove {
            50% {
                transform: scale(1.2);
                opacity: .7;
            }
        }

        @keyframes formAppear {
            from {
                opacity: 0;
                transform: translateY(26px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        /* ADAPTACIÓN */

        @media (max-width: 1080px) {

            .auth-layout {
                grid-template-columns:
                    minmax(0,1fr)
                    minmax(380px,1fr);
            }

            .auth-brand {
                padding: 40px;
            }

            .brand-content h1 {
                font-size: clamp(2.5rem,4vw,4rem);
            }

            .brand-features {
                grid-template-columns: 1fr;
            }

            .brand-version {
                display: none;
            }
        }

        @media (max-width: 820px) {

            .auth-layout {
                grid-template-columns: 1fr;
            }

            .auth-brand {
                min-height: 300px;
                padding: 30px;
            }

            .brand-content {
                padding: 35px 0 15px;
            }

            .brand-content h1 {
                font-size: clamp(2rem,6vw,3rem);
                margin: 15px 0;
            }

            .brand-content > p,
            .brand-features,
            .brand-footer {
                display: none;
            }

            .auth-form-section {
                padding: 50px 25px 70px;
            }
        }

        @media (max-width: 480px) {

            .auth-brand {
                min-height: 245px;
                padding: 23px;
            }

            .brand-logo {
                width: 51px;
                height: 51px;
                flex-basis: 51px;
            }

            .brand-name strong {
                font-size: 1rem;
            }

            .brand-name span {
                font-size: .56rem;
            }

            .brand-content h1 {
                font-size: 2rem;
            }

            .auth-form-section {
                padding: 38px 22px 60px;
            }

            .login-container h2 {
                font-size: 1.9rem;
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

<div class="auth-layout">

    <section class="auth-brand">

        <header class="brand-header">

            <div class="brand-identity">

                <div class="brand-logo">
                    <img
                        src="{{ asset('img/logo-7h-bull.png') }}"
                        alt="Carnicería 7 Hermanos"
                    >
                </div>

                <div class="brand-name">
                    <strong>
                        Carnicería<br>
                        7 Hermanos
                    </strong>

                    <span>MEATPOINT</span>
                </div>

            </div>

            <span class="brand-version">
                SISTEMA ADMINISTRATIVO
            </span>

        </header>

        <div class="brand-content">

            <div class="brand-eyebrow">
                TECNOLOGÍA PARA TU NEGOCIO
            </div>

            <h1>
                Tu negocio.<br>
                Tu control.<br>
                <span>Tu MeatPoint.</span>
            </h1>

            <p>
                Gestiona las ventas, mantén el control
                del inventario y administra los pedidos
                de Carnicería 7 Hermanos desde
                una sola plataforma.
            </p>

            <div class="brand-features">

                <div class="brand-feature">
                    <i class="fas fa-cash-register"></i>
                    <strong>Gestión de ventas</strong>
                    <small>Control de operaciones</small>
                </div>

                <div class="brand-feature">
                    <i class="fas fa-boxes"></i>
                    <strong>Inventario</strong>
                    <small>Consulta de existencias</small>
                </div>

                <div class="brand-feature">
                    <i class="fas fa-mobile-alt"></i>
                    <strong>Pedidos móviles</strong>
                    <small>Seguimiento de pedidos</small>
                </div>

            </div>
        </div>

        <footer class="brand-footer">
            <span>
                © {{ date('Y') }} Carnicería 7 Hermanos
            </span>

            <span>
                Desarrollado por <strong>WESOFTWARE</strong>
            </span>
        </footer>

    </section>

    <main class="auth-form-section">

        <div class="login-container">

            <div class="login-icon">
                <img
                    src="{{ asset('img/logo-7h-bull.png') }}"
                    alt="Logo MeatPoint"
                >
            </div>

            <div class="login-eyebrow">
                PORTAL ADMINISTRATIVO
            </div>

            <h2>Bienvenido de nuevo</h2>

            <p class="login-subtitle">
                Ingresa tus credenciales para acceder
                a tu espacio de trabajo.
            </p>

            @if(session('status'))

                <div class="alert success" role="status">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('status') }}</span>
                </div>

            @endif

            @if($errors->any())

                <div class="alert" role="alert">
                    <i class="fas fa-exclamation-circle"></i>

                    <span>
                        No se pudo iniciar sesión.
                        Revisa los datos ingresados.
                    </span>
                </div>

            @endif

            <form
                method="POST"
                action="{{ route('login') }}"
                id="loginForm"
            >

                @csrf

                <div class="form-group">

                    <label for="email" class="form-label">
                        Correo electrónico
                    </label>

                    <div class="form-input-wrapper @error('email') invalid @enderror">

                        <i class="far fa-envelope"></i>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Ingresa tu correo electrónico"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                    @error('email')
                        <span class="field-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="password" class="form-label">
                        Contraseña
                    </label>

                    <div class="form-input-wrapper @error('password') invalid @enderror">

                        <i class="fas fa-lock"></i>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Ingresa tu contraseña"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            class="password-toggle"
                            aria-label="Mostrar contraseña"
                            aria-pressed="false"
                        >
                            <i class="far fa-eye"></i>
                        </button>
                    </div>

                    @error('password')
                        <span class="field-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <div class="form-options">

                    <label class="remember-label">

                        <input
                            type="checkbox"
                            name="remember"
                            {{ old('remember') ? 'checked' : '' }}
                        >

                        Mantener sesión iniciada
                    </label>

                    @if(Route::has('password.request'))
                        <a
                            href="{{ route('password.request') }}"
                            class="forgot-link"
                        >
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif

                </div>

                <button
                    type="submit"
                    class="login-button"
                    id="submitLogin"
                >
                    <i class="fas fa-sign-in-alt"></i>

                    <span id="buttonText">
                        Iniciar sesión
                    </span>
                </button>

            </form>

            @if(Route::has('register'))

                <div class="login-divider">
                    ¿ERES NUEVO?
                </div>

                <a
                    href="{{ route('register') }}"
                    class="register-link"
                >
                    <i class="fas fa-user-plus"></i>
                    Crear una cuenta
                </a>

            @endif

            <div class="secure-note">
                <i class="fas fa-shield-alt"></i>
                Acceso exclusivo para personal autorizado
            </div>

        </div>

    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const password = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');

    const form = document.getElementById('loginForm');
    const submit = document.getElementById('submitLogin');
    const buttonText = document.getElementById('buttonText');

    if (password && toggle) {

        toggle.addEventListener('click', function () {

            const visible = password.type === 'text';

            password.type = visible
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

    if (form && submit) {

        form.addEventListener('submit', function (event) {

            if (!form.checkValidity()) {
                return;
            }

            if (submit.disabled) {
                event.preventDefault();
                return;
            }

            submit.disabled = true;

            buttonText.textContent = 'Ingresando...';

            submit.querySelector('i').className =
                'fas fa-circle-notch fa-spin';
        });
    }

});
</script>

</body>
</html>
