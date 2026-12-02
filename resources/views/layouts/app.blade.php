<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'WebGIS Surveilans Leptospirosis - Semarang Raya')</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                min-width: 320px;
                background: var(--bs-body-bg);
                color: var(--bs-body-color);
            }

            .app-header {
                background: linear-gradient(120deg, #123b62, #087e8b);
            }

            .public-footer {
                background: #14283b;
                color: #d7e2eb;
                padding: 2rem 0 1rem;
            }

            .public-footer-copyright {
                margin-top: 1.5rem;
                border-top: 1px solid rgb(255 255 255 / 18%);
                padding-top: 0.9rem;
                color: #aebdca;
                font-size: 0.8rem;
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
                    <a class="navbar-brand fw-semibold" href="{{ route('peta.index') }}">WebGIS Leptospirosis Semarang Raya</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#public-navigation" aria-controls="public-navigation" aria-expanded="false" aria-label="Buka menu navigasi">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="public-navigation">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('peta.index') }}" @if (request()->routeIs('peta.index')) aria-current="page" @endif>Peta Surveilans</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('statistik.index') }}" @if (request()->routeIs('statistik.index')) aria-current="page" @endif>Dashboard Statistik</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('fasilitas.index') }}" @if (request()->routeIs('fasilitas.index')) aria-current="page" @endif>Faskes Rujukan</a>
                            </li>
                        </ul>
                        <div class="d-flex align-items-center gap-2">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Pengaturan ukuran huruf">
                                <button class="btn btn-outline-light" id="decrease-font" type="button" aria-label="Perkecil ukuran huruf">A−</button>
                                <button class="btn btn-outline-light" id="increase-font" type="button" aria-label="Perbesar ukuran huruf">A+</button>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        @yield('content')

        <footer class="public-footer">
            <div class="container">
                <div class="row g-4">
                    <div class="col-12 col-lg-4">
                        <h2 class="h6 text-white">WebGIS Surveilans Semarang Raya</h2>
                        <p class="mb-0">Portal pemantauan publik kasus leptospirosis dan faktor risiko lingkungan Kota dan Kabupaten Semarang.</p>
                    </div>
                    <div class="col-12 col-lg-4">
                        <h2 class="h6 text-white">Sumber Rujukan</h2>
                        <p class="mb-1">Dinas Kesehatan dan BPBD Kota/Kabupaten Semarang · periode 2024–2026.</p>
                        <p class="small mb-0">Data yang tampil saat ini adalah simulasi demonstrasi, bukan laporan resmi dari instansi tersebut.</p>
                    </div>
                    <div class="col-12 col-lg-4">
                        <h2 class="h6 text-white">Kontak Layanan</h2>
                        <p class="mb-1">Surveilans: hubungi kanal resmi Dinas Kesehatan Kota atau Kabupaten Semarang.</p>
                        <p class="mb-0">Darurat: gunakan layanan darurat resmi setempat atau datangi IGD terdekat. Nomor kontak perlu dikonfirmasi kepada instansi terkait.</p>
                    </div>
                </div>
                <p class="public-footer-copyright mb-0">© {{ date('Y') }} WebGIS Surveilans Leptospirosis Semarang Raya</p>
            </div>
        </footer>

        <div class="visually-hidden" id="accessibility-status" role="status" aria-live="polite"></div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        @stack('scripts')
        <script>
            let fontSize = 16;
            const accessibilityStatus = document.getElementById('accessibility-status');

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

        </script>
    </body>
</html>
