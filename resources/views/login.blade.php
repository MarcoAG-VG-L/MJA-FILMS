<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#08090d">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar sesión | MJA FILMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/styles/app.css') }}">
</head>
<body class="login-page">

    <main class="login-screen">
        <div class="login-backdrop" aria-hidden="true"></div>

        <section class="login-card" aria-labelledby="login-title">
            <a class="brand login-brand" href="{{ route('login') }}" aria-label="MJA Films">
                <span class="brand-mark" aria-hidden="true">M</span>
                <span>MJA <strong>FILMS</strong></span>
            </a>

            <p class="eyebrow">TU PRÓXIMA HISTORIA EMPIEZA AQUÍ</p>
            <h1 id="login-title">Bienvenido<br>de nuevo.</h1>
            <p class="login-copy">Inicia sesión para descubrir todo lo que tenemos preparado para ti.</p>

            <form id="login-form" action="{{ route('login.store') }}" method="post" novalidate @if($errors->any()) class="con-error" @endif>
                @csrf

                <label for="username">Usuario</label>

                <input id="username" name="username" type="text" placeholder="Tu nombre de usuario" autocomplete="username" value="{{ old('username') }}" required>

                <label for="password">Contraseña</label>
                <div class="password-field">
                    <input id="password" name="password" type="password" placeholder="Tu contraseña" autocomplete="current-password" required>
                    <button class="password-toggle" id="toggle-password" type="button" aria-label="Mostrar contraseña" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>

                <label class="remember">
                    <input id="remember" name="remember" type="checkbox" @checked(old('remember'))>
                    <span>Recordarme en este equipo</span>
                </label>

                <p class="login-error" id="login-error" role="alert" aria-live="polite">{{ $errors->first() }}</p>

                <button class="button button-primary login-submit" type="submit">
                    <span class="submit-text">Entrar</span>
                    <span class="submit-arrow" aria-hidden="true">→</span>
                    <span class="spinner" aria-hidden="true"></span>
                </button>
            </form>

            <p class="login-footnote">Acceso de administrador · Demo: <kbd>admin</kbd> / <kbd>1234</kbd></p>
        </section>

        <p class="login-caption">UNA BUENA PELÍCULA LO CAMBIA TODO.</p>
    </main>

    <script src="{{ asset('assets/scripts/config.js') }}"></script>
    <script src="{{ asset('assets/scripts/api.js') }}"></script>
    <script src="{{ asset('assets/scripts/login.js') }}"></script>
</body>
</html>
