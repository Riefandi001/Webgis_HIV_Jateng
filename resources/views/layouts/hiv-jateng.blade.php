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
                height: 0.8rem;
                margin-right: 0.35rem;
                width: 0.8rem;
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
        <nav class="navbar navbar-dark hiv-navbar">
            <div class="container">
                <a class="navbar-brand fw-semibold" href="{{ route('hiv-jateng.index') }}">WebGIS HIV Jawa Tengah</a>
                <div class="d-flex align-items-center gap-3">
                    <span class="navbar-text text-white-50 d-none d-sm-inline">Portal surveilans publik · 2024–2026</span>
                    <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login Admin</a>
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
        @stack('scripts')
    </body>
</html>
