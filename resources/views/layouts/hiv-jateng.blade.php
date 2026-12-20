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
                padding: 3rem 0 1.25rem;
            }

            .hiv-footer a {
                color: #fff;
                text-decoration-color: transparent;
                text-underline-offset: 0.2em;
                transition: color 0.15s ease, text-decoration-color 0.15s ease;
            }

            .hiv-footer a:hover,
            .hiv-footer a:focus-visible {
                color: #fff;
                text-decoration: underline;
                text-decoration-color: currentColor;
            }

            .hiv-footer-heading {
                color: #fff;
            }

            .hiv-footer-copy {
                color: #d2e3df;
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
                <div class="row g-4">
                    <section class="col-12 col-md-6 col-lg-4" aria-labelledby="footer-portal-heading">
                        <h2 class="h5 hiv-footer-heading" id="footer-portal-heading">WebGIS HIV Jawa Tengah</h2>
                        <p class="hiv-footer-copy">Visualisasi spasial pemeriksaan HIV dan ODHIV baru di 35 Kabupaten/Kota Jawa Tengah periode 2024–2026.</p>
                        <p class="small hiv-footer-copy mb-0">Portal ini merupakan bagian dari Projek Teknologi Informasi Kesehatan yang memvisualisasikan data terbuka Dinas Kesehatan Provinsi Jawa Tengah.</p>
                    </section>

                    <nav class="col-12 col-md-6 col-lg-2" aria-labelledby="footer-navigation-heading">
                        <h2 class="h5 hiv-footer-heading" id="footer-navigation-heading">Navigasi Cepat</h2>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><a href="{{ route('hiv-jateng.index') }}">Beranda/Peta</a></li>
                            <li class="mb-2"><a href="{{ route('analisis.index') }}">Analisis</a></li>
                            <li class="mb-2"><a href="{{ route('wilayah.index') }}">Profil Wilayah</a></li>
                            <li class="mb-2"><a href="{{ route('informasi.index') }}">Informasi Surveilans</a></li>
                            <li><a href="{{ route('login') }}">Login Admin</a></li>
                        </ul>
                    </nav>

                    <section class="col-12 col-md-6 col-lg-3" aria-labelledby="footer-data-heading">
                        <h2 class="h5 hiv-footer-heading" id="footer-data-heading">Sumber Data</h2>
                        <p><a href="https://data.jatengprov.go.id/organization/dinas-kesehatan-provinsi-jawa-tengah?q=Jumlah+Pemeriksaan+HIV+Dan+ODHIV+Baru&amp;sort=score+desc%2C+metadata_modified+desc" target="_blank" rel="noopener noreferrer">Open Data Jateng — Pemeriksaan HIV &amp; ODHIV Baru</a></p>
                        <p class="small hiv-footer-copy mb-0">Batas administrasi GeoJSON digunakan untuk visualisasi 35 kabupaten/kota pada periode surveilans 2024–2026.</p>
                    </section>

                    <section class="col-12 col-md-6 col-lg-3" aria-labelledby="footer-contact-heading">
                        <h2 class="h5 hiv-footer-heading" id="footer-contact-heading">Kontak &amp; Instansi Terkait</h2>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><a href="https://dinkes.jatengprov.go.id/dinas-kesehatan-provinsi-jawa-tengah-dinkes-jateng/" target="_blank" rel="noopener noreferrer">Situs Resmi Dinkes Provinsi Jawa Tengah</a></li>
                            <li class="mb-2"><a href="mailto:dinkes@jatengprov.go.id">dinkes@jatengprov.go.id</a></li>
                            <li><a href="tel:+62243511351">(024) 3511351</a></li>
                        </ul>
                    </section>
                </div>

                <div class="row g-2 align-items-center mt-4 pt-3 border-top border-light border-opacity-25">
                    <div class="col-12 col-md-6">
                        <p class="small mb-0">© {{ date('Y') }} WebGIS HIV Jawa Tengah · Projek Teknologi Informasi Kesehatan.</p>
                    </div>
                    <div class="col-12 col-md-6 text-md-end">
                        <p class="small mb-0">Dibangun dengan Laravel, Bootstrap 5, Leaflet, &amp; Chart.js.</p>
                    </div>
                </div>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
        @stack('scripts')
    </body>
</html>
