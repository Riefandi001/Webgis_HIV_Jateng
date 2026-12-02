<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Peta dan rekapitulasi surveilans pemeriksaan HIV dan ODHIV baru Provinsi Jawa Tengah periode 2024–2026.">
        <title>@yield('title', 'WebGIS HIV Jawa Tengah 2024–2026')</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
        <style>
            :root {
                --hiv-primary: #12655a;
                --hiv-primary-dark: #0b403a;
                --hiv-accent: #d7eee8;
                --hiv-page: #f3f7f6;
            }

            body {
                min-width: 320px;
                background: var(--hiv-page);
                color: #1d2b2a;
            }

            .hiv-navbar {
                background: var(--hiv-primary-dark);
            }

            .hiv-main {
                padding-top: 2rem;
                padding-bottom: 3rem;
            }

            .hiv-title {
                max-width: 940px;
                font-weight: 750;
                letter-spacing: -0.035em;
            }

            .hiv-subtitle {
                color: #536462;
                max-width: 800px;
            }

            .hiv-card {
                border: 1px solid #e0e9e6;
                border-radius: 1rem;
                box-shadow: 0 0.4rem 1.4rem rgb(20 62 55 / 5%);
            }

            .hiv-stat {
                min-height: 148px;
            }

            .hiv-stat-label {
                color: #5b6c68;
                font-size: 0.9rem;
            }

            .hiv-stat-value {
                color: var(--hiv-primary-dark);
                font-size: clamp(1.25rem, 2.4vw, 1.8rem);
                font-weight: 700;
                line-height: 1.2;
                overflow-wrap: anywhere;
            }

            #hiv-map {
                min-height: 400px;
                height: min(68vh, 640px);
                border-radius: 0.8rem;
                z-index: 1;
            }

            .map-legend {
                background: #fff;
                border: 1px solid #d6e0dd;
                border-radius: 0.5rem;
                box-shadow: 0 1px 5px rgb(0 0 0 / 20%);
                line-height: 1.5;
                padding: 0.6rem 0.75rem;
            }

            .legend-swatch {
                display: inline-block;
                border: 1px solid rgb(30 41 59 / 35%);
                border-radius: 0.15rem;
                height: 0.85rem;
                margin-right: 0.4rem;
                vertical-align: -0.08rem;
                width: 0.85rem;
            }

            .analysis-chart {
                min-height: 300px;
                position: relative;
            }

            .region-card {
                border: 1px solid #e0e9e6;
                border-radius: 0.85rem;
                transition: box-shadow 0.15s ease, transform 0.15s ease;
            }

            .region-card:hover {
                box-shadow: 0 0.5rem 1.3rem rgb(20 62 55 / 10%);
                transform: translateY(-2px);
            }

            .hiv-footer {
                background: var(--hiv-primary-dark);
                color: #e2eeeb;
                padding: 1.75rem 0;
            }

            .hiv-footer a {
                color: #fff;
            }

            @media (max-width: 575.98px) {
                #hiv-map {
                    min-height: 340px;
                    height: 55vh;
                }
            }
        </style>
        @stack('styles')
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-dark hiv-navbar">
            <div class="container">
                <a class="navbar-brand fw-semibold" href="{{ route('hiv-jateng.index') }}">WebGIS HIV Jawa Tengah</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#public-navigation" aria-controls="public-navigation" aria-expanded="false" aria-label="Buka navigasi">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="public-navigation">
                    <ul class="navbar-nav ms-lg-3 me-auto">
                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('hiv-jateng.index')) active @endif" @if (request()->routeIs('hiv-jateng.index')) aria-current="page" @endif href="{{ route('hiv-jateng.index') }}">Peta Surveilans</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('analisis.*')) active @endif" @if (request()->routeIs('analisis.*')) aria-current="page" @endif href="{{ route('analisis.index') }}">Analisis & Perbandingan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('wilayah.*')) active @endif" @if (request()->routeIs('wilayah.*')) aria-current="page" @endif href="{{ route('wilayah.index') }}">Profil 35 Wilayah</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('informasi.*')) active @endif" @if (request()->routeIs('informasi.*')) aria-current="page" @endif href="{{ route('informasi.index') }}">Informasi Surveilans</a>
                        </li>
                    </ul>
                    <a class="btn btn-outline-light btn-sm mt-2 mt-lg-0" href="{{ route('login') }}">Login Admin</a>
                </div>
            </div>
        </nav>

        <main class="hiv-main">
            @yield('content')
        </main>

        <footer class="hiv-footer">
            <div class="container">
                <p class="mb-1 fw-semibold">Sumber data: Dinas Kesehatan Provinsi Jawa Tengah.</p>
                <p class="mb-0 small">Peta batas administrasi digunakan untuk visualisasi kabupaten/kota. Data ditampilkan sesuai periode surveilans 2024–2026.</p>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
        @stack('scripts')
    </body>
</html>
