<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'WebGIS Tunarungu - Kabupaten Semarang')</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            :root {
                color-scheme: light;
            }

            body {
                min-width: 320px;
            }

            .app-header {
                background: linear-gradient(120deg, #123b62, #087e8b);
            }

            .high-contrast {
                background: #000 !important;
                color: #fff !important;
                color-scheme: dark;
            }

            .high-contrast .app-header,
            .high-contrast .navbar {
                background: #000 !important;
                border-bottom: 3px solid #ff0;
            }

            .high-contrast .card,
            .high-contrast .table,
            .high-contrast .table > :not(caption) > * > * {
                background-color: #000;
                color: #fff;
                border-color: #fff;
            }

            .high-contrast .text-secondary,
            .high-contrast .form-text {
                color: #fff !important;
            }

            .high-contrast .form-control,
            .high-contrast .form-select,
            .high-contrast .btn-outline-primary,
            .high-contrast .btn-outline-secondary,
            .high-contrast .btn-outline-light {
                background-color: #000;
                color: #ff0;
                border-color: #ff0;
            }

            .high-contrast .btn-light,
            .high-contrast .btn-warning {
                background-color: #ff0;
                color: #000;
                border-color: #ff0;
            }

            .high-contrast a:not(.btn) {
                color: #ff0;
            }

            .high-contrast .leaflet-popup-content-wrapper,
            .high-contrast .leaflet-popup-tip {
                background: #000;
                color: #fff;
            }

            .high-contrast .choropleth-map-legend {
                background: #000;
                color: #fff;
                border-color: #ff0;
            }

            .high-contrast .leaflet-tile {
                filter: grayscale(1) contrast(1.35);
            }

            .high-contrast .leaflet-control-attribution,
            .high-contrast .leaflet-control-zoom a {
                background: #000;
                color: #ff0;
                border-color: #ff0;
            }

            @media (prefers-reduced-motion: reduce) {
                *,
                *::before,
                *::after {
                    scroll-behavior: auto !important;
                    animation-duration: 0.01ms !important;
                    animation-iteration-count: 1 !important;
                    transition-duration: 0.01ms !important;
                }
            }
        </style>
        @stack('styles')
    </head>
    <body class="bg-light">
        <header class="app-header">
            <nav class="navbar navbar-expand-lg navbar-dark">
                <div class="container">
                    <a class="navbar-brand fw-semibold" href="{{ route('peta.index') }}">WebGIS Tunarungu</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#public-navigation" aria-controls="public-navigation" aria-expanded="false" aria-label="Buka menu navigasi">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="public-navigation">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('peta.index') }}" @if (request()->routeIs('peta.index')) aria-current="page" @endif>Peta Interaktif</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('statistik.index') }}" @if (request()->routeIs('statistik.index')) aria-current="page" @endif>Dashboard Statistik</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('fasilitas.index') }}" @if (request()->routeIs('fasilitas.index')) aria-current="page" @endif>Direktori Fasilitas</a>
                            </li>
                        </ul>
                        <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Pengaturan aksesibilitas">
                                <button class="btn btn-outline-light" id="decrease-font" type="button" aria-label="Perkecil ukuran huruf">A−</button>
                                <button class="btn btn-outline-light" id="increase-font" type="button" aria-label="Perbesar ukuran huruf">A+</button>
                                <button class="btn btn-warning" id="contrast-toggle" type="button" aria-pressed="false">Kontras tinggi</button>
                            </div>
                            @auth
                                <span class="navbar-text text-white">{{ auth()->user()->name }}</span>
                                <form method="post" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-light" type="submit">Keluar</button>
                                </form>
                            @else
                                <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Login Admin</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        @yield('content')

        <div class="visually-hidden" id="accessibility-status" role="status" aria-live="polite"></div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        @stack('scripts')
        <script>
            let fontSize = 16;
            const accessibilityStatus = document.getElementById('accessibility-status');
            const contrastToggle = document.getElementById('contrast-toggle');

            document.getElementById('decrease-font').addEventListener('click', () => {
                fontSize = Math.max(14, fontSize - 1);
                document.documentElement.style.fontSize = `${fontSize}px`;
                accessibilityStatus.textContent = `Ukuran huruf ${fontSize} piksel.`;
            });

            document.getElementById('increase-font').addEventListener('click', () => {
                fontSize = Math.min(22, fontSize + 1);
                document.documentElement.style.fontSize = `${fontSize}px`;
                accessibilityStatus.textContent = `Ukuran huruf ${fontSize} piksel.`;
            });

            contrastToggle.addEventListener('click', () => {
                const isEnabled = document.body.classList.toggle('high-contrast');

                contrastToggle.setAttribute('aria-pressed', String(isEnabled));
                contrastToggle.textContent = isEnabled ? 'Matikan kontras tinggi' : 'Kontras tinggi';
                accessibilityStatus.textContent = isEnabled ? 'Mode kontras tinggi aktif.' : 'Mode kontras tinggi nonaktif.';
            });
        </script>
    </body>
</html>
