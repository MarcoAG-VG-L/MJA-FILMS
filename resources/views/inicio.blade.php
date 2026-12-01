<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#08090d">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MJA FILMS | Cine para cada momento</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/styles/app.css') }}">

    <script src="{{ asset('assets/scripts/config.js') }}"></script>
</head>
<body class="home-page">

    <header class="site-header">
        <a class="brand" href="{{ route('inicio') }}" aria-label="MJA Films, inicio">
            <span class="brand-mark" aria-hidden="true">M</span>
            <span>MJA <strong>FILMS</strong></span>
        </a>
        <nav class="main-nav" aria-label="Navegación principal">
            <a class="nav-link active" href="{{ route('inicio') }}" aria-current="page">Inicio</a>
            <a class="nav-link" href="{{ route('explorar') }}">Explorar</a>
            <a class="nav-link" href="{{ route('explorar', ['lista' => 1]) }}">Mi lista</a>
        </nav>
        <div class="header-actions">

            <span class="admin-label"><span class="status-dot"></span> <span id="user-name">{{ auth()->user()->name }}</span></span>
            <button class="icon-button" id="logout-button" type="button" aria-label="Cerrar sesión" title="Cerrar sesión">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3m9-8h6a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6"/></svg>
            </button>
        </div>
    </header>
    <!-- ============ fin header ============ -->

    <main class="app-shell">

        <!-- CARRUSEL PRINCIPAL: el fondo cambia según el género de cada película -->
        <section class="hero" id="inicio" data-tema="todas" aria-roledescription="carrusel" aria-labelledby="hero-title">
            <div class="hero-backdrops" id="hero-backdrops" aria-hidden="true"></div>
            <div class="hero-shade" aria-hidden="true"></div>

            <div class="hero-inner">
                <div class="hero-content" id="hero-slide" aria-live="polite">
                    <p class="eyebrow hero-eyebrow"><span class="sparkle" aria-hidden="true">✦</span> CINE QUE TE MUEVE</p>
                    <h1 id="hero-title">Hay historias<br>que <span>se quedan.</span></h1>
                    <p class="hero-description">Encuentra tu próxima película favorita entre aventuras inolvidables, grandes clásicos y nuevos descubrimientos.</p>
                </div>
                <div class="hero-poster" id="hero-poster"></div>
            </div>

            <div class="hero-controls">
                <div class="hero-index" id="hero-index"><span>01</span><i></i> 03</div>
                <div class="hero-dots" id="hero-dots"></div>
                <div class="carousel-controls">
                    <button class="carousel-button" id="hero-prev" type="button" aria-label="Película anterior">←</button>
                    <button class="carousel-button" id="hero-next" type="button" aria-label="Película siguiente">→</button>
                </div>
            </div>
        </section>

        <!-- BUSCADOR: envía a /explorar?q=...&genero=... -->
        <section class="catalog-section" id="catalogo" aria-labelledby="catalog-title">
            <div class="catalog-heading">
                <div>
                    <p class="eyebrow">UNA SELECCIÓN PARA TI</p>
                    <h2 id="catalog-title">Explora el catálogo<span>.</span></h2>
                </div>
                <a class="text-link" href="{{ route('explorar') }}">Ver todas <span aria-hidden="true">↗</span></a>
            </div>

            <form class="browse-tools" action="{{ route('explorar') }}" method="get" role="search">
                <label class="search-box">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16 16 4 4"/></svg>
                    <input type="search" name="q" placeholder="Busca una película, actor o director..." aria-label="Buscar películas" data-buscador>
                    <span class="search-shortcut">Ctrl K</span>
                </label>
                <div class="filter-group">
                    <label class="select-wrap">
                        <span class="sr-only">Género</span>

                        <select name="genero" id="home-genre" aria-label="Filtrar por género">
                            <option value="">Todos los géneros</option>
                        </select>
                    </label>
                    <button class="button button-primary" type="submit">Buscar</button>
                </div>
            </form>

            <!-- GÉNEROS: cada tarjeta muestra el fondo de su categoría -->
            <div class="section-subheading">
                <h2>Por género <span>·</span> <span class="muted">Elige tu ambiente</span></h2>
            </div>
            <div class="genre-tiles" id="genre-tiles"></div>

            <!-- DESTACADAS -->
            <div class="section-subheading">
                <h2>Para empezar <span>·</span> <span class="muted">Películas destacadas</span></h2>
                <div class="carousel-controls">
                    <button class="carousel-button" id="featured-prev" type="button" aria-label="Anterior">←</button>
                    <button class="carousel-button" id="featured-next" type="button" aria-label="Siguiente">→</button>
                </div>
            </div>
            <div class="movie-row" id="featured-track"></div>

            <!-- MEJOR VALORADAS -->
            <div class="section-subheading">
                <h2>Las mejor valoradas <span>·</span> <span class="muted">Según nuestra comunidad</span></h2>
                <a class="text-link" href="{{ route('explorar', ['orden' => 'rating']) }}">Ver ranking <span aria-hidden="true">↗</span></a>
            </div>
            <div class="movie-grid" id="top-grid"></div>
        </section>
    </main>

    <footer class="site-footer">
        <a class="brand footer-brand" href="{{ route('inicio') }}"><span class="brand-mark" aria-hidden="true">M</span><span>MJA <strong>FILMS</strong></span></a>
        <p>Tu próxima historia favorita está por comenzar.</p>
        <span class="footer-copy">© 2026 MJA FILMS</span>
    </footer>

    <noscript><p class="noscript">Activa JavaScript para acceder al catálogo.</p></noscript>

    <script src="{{ asset('assets/scripts/api.js') }}"></script>
    <script src="{{ asset('assets/scripts/ui.js') }}"></script>
    <script src="{{ asset('assets/scripts/inicio.js') }}"></script>
</body>
</html>
