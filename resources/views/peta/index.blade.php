@extends('layouts.app')

@section('title', 'WebGIS Surveilans Kasus Leptospirosis - Kota dan Kabupaten Semarang')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        :root {
            --surveillance-navy: #14283b;
            --surveillance-teal: #087e72;
            --surveillance-muted: #63768a;
        }

        body {
            background: var(--bs-body-bg) !important;
            color: var(--bs-body-color);
        }

        .app-header {
            background: linear-gradient(110deg, #14283b, #176c68) !important;
        }

        .surveillance-dashboard {
            max-width: 1680px;
            padding-block: 1.5rem 2rem;
        }

        .dashboard-eyebrow {
            color: var(--surveillance-teal);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .dashboard-title {
            max-width: 1120px;
            font-size: clamp(1.5rem, 2.8vw, 2.35rem);
            font-weight: 750;
            letter-spacing: -0.035em;
            line-height: 1.2;
        }

        .dashboard-subtitle,
        .indicator-note,
        .map-meta {
            color: var(--surveillance-muted);
        }

        .indicator-card,
        .map-card {
            border: 1px solid var(--bs-border-color);
            border-radius: 0.9rem;
            background: var(--bs-body-bg);
            box-shadow: 0 6px 20px rgb(20 40 59 / 6%);
        }

        .indicator-card {
            height: 100%;
            padding: 1rem;
        }

        .indicator-label {
            color: var(--bs-secondary-color);
            font-size: 0.8rem;
            font-weight: 650;
        }

        .indicator-value {
            color: var(--surveillance-navy);
            font-size: 1.8rem;
            font-weight: 750;
            line-height: 1.1;
        }

        .indicator-note,
        .map-meta {
            font-size: 0.72rem;
        }

        .map-card {
            overflow: hidden;
        }

        .map-card-header,
        .map-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.9rem 1.15rem;
        }

        .map-card-header {
            border-bottom: 1px solid #e9eef2;
        }

        .map-heading {
            font-size: 1rem;
            font-weight: 750;
        }

        .map-stage {
            position: relative;
            padding: 0;
        }

        #map {
            z-index: 1;
            height: var(--map-canvas-height, min(76vh, 820px));
            min-height: 420px;
            border: 1px solid #d6e0e7;
            border-radius: 0.7rem 0.7rem 0 0;
            background: #e8eff3;
        }

        .map-panel {
            position: absolute;
            z-index: 900;
            width: min(275px, calc(100% - 1.5rem));
            border: 1px solid var(--bs-border-color);
            border-radius: 0.8rem;
            background: var(--bs-body-bg);
            box-shadow: 0 8px 26px rgb(20 40 59 / 18%);
            backdrop-filter: blur(8px);
        }

        .map-panel--layers {
            top: 0.75rem;
            left: 0.75rem;
        }

        .map-panel--filters {
            bottom: 0.75rem;
            left: 0.75rem;
        }

        .map-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.6rem 0.75rem;
        }

        .map-panel-toggle {
            display: inline-flex;
            width: 1.8rem;
            height: 1.8rem;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--bs-border-color);
            border-radius: 0.45rem;
            background: var(--bs-tertiary-bg);
            color: var(--bs-body-color);
            font-weight: 800;
        }

        .map-panel-body {
            border-top: 1px solid #e9eef2;
            padding: 0.65rem 0.75rem 0.75rem;
        }

        .map-panel.is-collapsed {
            width: auto;
        }

        .map-panel.is-collapsed .map-panel-heading {
            padding: 0.4rem 0.55rem;
        }

        .layer-toggle-row {
            display: flex;
            min-height: 2.25rem;
            align-items: center;
            gap: 0.65rem;
            padding: 0.35rem 0.1rem;
        }

        .layer-toggle-row + .layer-toggle-row {
            border-top: 1px solid #f0f3f5;
        }

        .layer-toggle-row .form-check-input {
            margin: 0;
        }

        .layer-toggle-row label {
            color: #33495d;
            font-size: 0.78rem;
            font-weight: 650;
        }

        .map-panel .form-label {
            color: #33495d;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .map-panel .form-select,
        .map-panel .form-control {
            min-height: 2.2rem;
            font-size: 0.78rem;
        }

        .map-legend {
            position: absolute;
            z-index: 900;
            right: 0.75rem;
            bottom: 0.75rem;
            width: min(200px, calc(100% - 1.5rem));
            border: 1px solid var(--bs-border-color);
            border-radius: 0.75rem;
            background: var(--bs-body-bg);
            box-shadow: 0 6px 20px rgb(20 40 59 / 15%);
            padding: 0.55rem 0.7rem;
        }

        .legend-title {
            color: #33495d;
            font-size: 0.72rem;
            font-weight: 750;
        }

        .legend-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #53677a;
            font-size: 0.7rem;
            line-height: 1.6;
        }

        .legend-swatch {
            width: 0.7rem;
            height: 0.7rem;
            flex: 0 0 auto;
            border-radius: 50%;
        }

        .choropleth-gradient {
            height: 0.55rem;
            border-radius: 999px;
            background: linear-gradient(90deg, #d9f0d3 0%, #fdae61 55%, #a50026 100%);
        }

        .facility-marker-wrap {
            border: 0;
            background: transparent;
        }

        .facility-marker {
            display: block;
            width: 1.3rem;
            height: 1.3rem;
            border: 2px solid #fff;
            border-radius: 50% 50% 50% 0;
            box-shadow: 0 2px 6px rgb(20 40 59 / 35%);
            transform: rotate(-45deg);
        }

        .facility-marker.is-rsud {
            background: #6f42c1;
        }

        .facility-marker.is-puskesmas {
            background: #087e72;
        }

        .facility-marker.is-rsup {
            background: #2563eb;
        }

        .risk-pill {
            display: inline-block;
            border-radius: 999px;
            padding: 0.18rem 0.55rem;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .risk-pill.is-high {
            background: #fde2df;
            color: #a52e28;
        }

        .risk-pill.is-medium {
            background: #fff0cb;
            color: #78520a;
        }

        .risk-pill.is-low {
            background: #dff3ea;
            color: #17684f;
        }

        .table-filter-card {
            border-bottom: 1px solid #e9eef2;
            padding: 1rem 1.15rem;
        }

        .table-recap thead th {
            position: sticky;
            z-index: 2;
            top: 0;
            background: var(--bs-tertiary-bg);
            color: var(--bs-body-color);
            font-size: 0.78rem;
            white-space: nowrap;
        }

        .table-recap tbody td,
        .table-recap tfoot td {
            font-size: 0.82rem;
            vertical-align: middle;
        }

        .table-recap tfoot td {
            background: var(--bs-secondary-bg);
            font-weight: 750;
        }

        .district-row.is-selected {
            background: #e7f4f1;
        }

        .map-footer {
            border-top: 1px solid #e9eef2;
            color: #63768a;
            font-size: 0.72rem;
        }

        .map-status.is-error {
            color: #a52e28;
        }

        .map-status.is-warning {
            color: #805a0a;
        }

        .map-card.is-expanded {
            position: fixed;
            z-index: 2000;
            inset: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 0;
            border-radius: 0;
            background: #fff;
        }

        .map-card.is-expanded .map-stage {
            flex: 1;
            min-height: 0;
            display: flex;
        }

        .map-card.is-expanded #map {
            flex: 1;
            height: 100%;
            min-height: 0;
            border-radius: 0;
        }

        body.map-expanded {
            overflow: hidden;
        }

        .map-size-button {
            display: block;
            width: 2.25rem;
            min-width: 2.25rem;
            min-height: 2.25rem;
            border: 0;
            background: var(--bs-body-bg);
            color: var(--bs-body-color);
            font-size: 1.1rem;
            font-weight: 800;
            line-height: 1;
        }

        .map-size-button + .map-size-button {
            border-top: 1px solid var(--bs-border-color);
        }

        .leaflet-popup-content-wrapper {
            border-radius: 0.6rem;
        }

        .leaflet-control-attribution {
            font-size: 0.65rem !important;
        }

        @media (max-width: 767.98px) {
            .surveillance-dashboard {
                padding-top: 1.1rem;
            }

            #map {
                height: var(--map-canvas-height, 74vh);
                min-height: 420px;
            }

            .map-panel--layers {
                top: 0.5rem;
                left: 0.5rem;
            }

            .map-panel--filters {
                bottom: 0.5rem;
                left: 0.5rem;
            }

            .map-panel--filters:not(.is-collapsed) {
                width: min(165px, calc(100% - 1rem));
            }

            .map-legend {
                right: 0.5rem;
                bottom: 0.5rem;
                width: min(110px, calc(100% - 1rem));
                padding: 0.4rem 0.5rem;
            }

            .map-legend .legend-title,
            .map-legend .legend-row {
                font-size: 0.63rem;
            }

            .map-legend .facility-marker {
                width: 1rem;
                height: 1rem;
            }
        }
    </style>
@endpush

@section('content')
    <main class="container-fluid surveillance-dashboard">
        <header class="mb-4">
            <p class="dashboard-eyebrow mb-2">Portal Pemantauan Publik · Periode 2024–2026</p>
            <h1 class="dashboard-title mb-2">WebGIS Surveilans Kasus Leptospirosis &amp; Faktor Risiko Lingkungan — Kota dan Kabupaten Semarang</h1>
            <p class="dashboard-subtitle mb-0">Peta interaktif, statistik ringkas, dan rekap data kasus per kecamatan.</p>
            <div class="d-flex flex-wrap gap-2 mt-3" aria-live="polite">
                @php
                    $weatherLevel = $weatherAlert['level'] ?? null;
                    $weatherBadgeClass = match ($weatherLevel) {
                        'Tinggi' => 'text-bg-danger',
                        'Sedang' => 'text-bg-warning',
                        'Rendah' => 'text-bg-success',
                        default => 'text-bg-secondary',
                    };
                @endphp
                <span class="badge rounded-pill {{ $weatherBadgeClass }}">
                    Kewaspadaan Cuaca BMKG: {{ $weatherLevel ?? 'Belum tersedia' }}
                </span>
                @if (is_array($weatherAlert) && filled($weatherAlert['summary'] ?? null))
                    <span class="badge rounded-pill text-bg-light border text-dark">{{ $weatherAlert['summary'] }}</span>
                @endif
                @if (is_array($weatherAlert) && is_numeric($weatherAlert['max_rainfall_mm'] ?? null))
                    <span class="badge rounded-pill text-bg-light border text-dark">
                        Prakiraan curah hujan maksimum: {{ number_format((float) $weatherAlert['max_rainfall_mm'], 1, ',', '.') }} mm
                    </span>
                @endif
                <span class="badge rounded-pill text-bg-light border text-dark">
                    Pembaruan Data Otomatis Terakhir: {{ $lastSyncedAt ?? 'Belum tersedia' }}
                </span>
            </div>
        </header>

        <section class="map-card mb-4" aria-labelledby="map-heading" id="map-card">
            <div class="map-card-header">
                <div>
                    <h2 class="map-heading mb-1" id="map-heading">Peta Surveilans Interaktif</h2>
                    <p class="map-meta mb-0">Pilih poligon untuk melihat kasus, CFR, risiko lingkungan, dan faskes terdekat.</p>
                </div>
                <span class="map-meta" id="boundary-count" aria-live="polite">Menunggu batas wilayah…</span>
            </div>
            <div class="map-stage">
                <div id="map"
                    data-api-url="{{ route('api.data-peta') }}?tahun="
                    data-geojson-url="{{ asset('geojson/semarang_35_kecamatan.geojson') }}"
                    role="application"
                    aria-label="Peta interaktif surveilans leptospirosis Kota dan Kabupaten Semarang"></div>
                <aside class="map-panel map-panel--layers" id="map-layer-panel" data-panel-label="layer" aria-label="Kontrol layer peta">
                    <div class="map-panel-heading">
                        <strong class="small map-panel-title">Layer Peta</strong>
                        <button class="map-panel-toggle" type="button" aria-controls="map-layer-controls" aria-expanded="true" aria-label="Perkecil panel layer">−</button>
                    </div>
                    <div class="map-panel-body" id="map-layer-controls">
                        <div class="layer-toggle-row">
                            <input class="form-check-input" id="layer-cases" type="checkbox" checked>
                            <label for="layer-cases">Poligon Kasus</label>
                        </div>
                        <div class="layer-toggle-row">
                            <input class="form-check-input" id="layer-floods" type="checkbox" checked>
                            <label for="layer-floods">Zona Buffer Banjir/Rob</label>
                        </div>
                        <div class="layer-toggle-row">
                            <input class="form-check-input" id="layer-facilities" type="checkbox" checked>
                            <label for="layer-facilities">Faskes Rujukan</label>
                        </div>
                    </div>
                </aside>
                <aside class="map-panel map-panel--filters" id="map-filter-panel" data-panel-label="pencarian dan filter" aria-label="Pencarian dan filter peta">
                    <div class="map-panel-heading">
                        <strong class="small map-panel-title">Pencarian &amp; Filter</strong>
                        <button class="map-panel-toggle" type="button" aria-controls="map-filter-controls" aria-expanded="true" aria-label="Perkecil panel pencarian dan filter">−</button>
                    </div>
                    <div class="map-panel-body" id="map-filter-controls">
                        <label class="form-label mb-1" for="map-year-filter">Tahun surveilans</label>
                        <select class="form-select form-select-sm mb-2" id="map-year-filter">
                            <option value="2024">2024</option>
                            <option value="2025">2025</option>
                            <option value="2026" selected>2026</option>
                        </select>
                        <label class="form-label mb-1" for="map-region-filter">Wilayah</label>
                        <select class="form-select form-select-sm mb-2" id="map-region-filter">
                            <option value="">Semua wilayah</option>
                            <option value="Kota Semarang">Kota Semarang</option>
                            <option value="Kabupaten Semarang">Kabupaten Semarang</option>
                        </select>
                        <label class="form-label mb-1" for="map-district-search">Cari kecamatan</label>
                        <input class="form-control form-control-sm" id="map-district-search" list="district-options" type="search" placeholder="Nama kecamatan…" autocomplete="off">
                        <datalist id="district-options"></datalist>
                    </div>
                </aside>
                <aside class="map-legend" aria-label="Legenda peta">
                    <p class="legend-title mb-1">Jumlah Kasus</p>
                    <div class="choropleth-gradient mb-1" aria-hidden="true"></div>
                    <div class="d-flex justify-content-between map-meta mb-2"><span>Rendah</span><span>Tinggi</span></div>
                    <div class="legend-title mb-1">Layer</div>
                    <div class="legend-row"><span class="legend-swatch" style="background:#d0443b"></span>Zona banjir/rob</div>
                    <div class="legend-row"><span class="facility-marker is-rsud" aria-hidden="true"></span>RSUD</div>
                    <div class="legend-row"><span class="facility-marker is-puskesmas" aria-hidden="true"></span>Puskesmas</div>
                    <div class="legend-row"><span class="facility-marker is-rsup" aria-hidden="true"></span>RSUP</div>
                </aside>
            </div>
            <div class="map-footer">
                <span class="map-status" id="map-status" role="status" aria-live="polite">Memuat data surveilans…</span>
                <span>Jarak faskes merupakan estimasi garis lurus (Haversine). Data simulasi/indikatif.</span>
            </div>
        </section>

        <section class="row g-3 mb-4" aria-label="Jumlah kasus dan statistik ringkas">
            <div class="col-6 col-xl-3">
                <article class="indicator-card">
                    <p class="indicator-label mb-2">Total Kasus Leptospirosis</p>
                    <p class="indicator-value mb-1" id="stat-cases">—</p>
                    <p class="indicator-note mb-0" id="stat-scope">Semua wilayah · 2026</p>
                </article>
            </div>
            <div class="col-6 col-xl-3">
                <article class="indicator-card">
                    <p class="indicator-label mb-2">Total Meninggal &amp; CFR %</p>
                    <p class="indicator-value mb-1" id="stat-deaths">—</p>
                    <p class="indicator-note mb-0"><span id="stat-cfr">—%</span> CFR</p>
                </article>
            </div>
            <div class="col-6 col-xl-3">
                <article class="indicator-card">
                    <p class="indicator-label mb-2">Kecamatan Risiko Tinggi</p>
                    <p class="indicator-value mb-1" id="stat-high-risk">—</p>
                    <p class="indicator-note mb-0">Dalam hasil filter saat ini</p>
                </article>
            </div>
            <div class="col-6 col-xl-3">
                <article class="indicator-card">
                    <p class="indicator-label mb-2">Total Faskes Rujukan</p>
                    <p class="indicator-value mb-1" id="stat-facilities">—</p>
                    <p class="indicator-note mb-0">RSUD, RSUP, dan Puskesmas</p>
                </article>
            </div>
        </section>

        <section class="map-card" aria-labelledby="recap-heading">
            <div class="map-card-header">
                <div>
                    <h2 class="map-heading mb-1" id="recap-heading">Rekapitulasi per Kecamatan</h2>
                    <p class="map-meta mb-0" id="recap-count">Menunggu data kecamatan…</p>
                </div>
            </div>
            <div class="table-filter-card">
                <div class="row g-2 align-items-end">
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-semibold mb-1" for="table-year-filter">Tahun surveilans</label>
                        <select class="form-select form-select-sm" id="table-year-filter">
                            <option value="2024">2024</option>
                            <option value="2025">2025</option>
                            <option value="2026" selected>2026</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-semibold mb-1" for="table-region-filter">Wilayah</label>
                        <select class="form-select form-select-sm" id="table-region-filter">
                            <option value="">Semua wilayah</option>
                            <option value="Kota Semarang">Kota Semarang</option>
                            <option value="Kabupaten Semarang">Kabupaten Semarang</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold mb-1" for="table-district-search">Cari kecamatan</label>
                        <input class="form-control form-control-sm" id="table-district-search" list="district-options" type="search" placeholder="Ketik nama kecamatan…" autocomplete="off">
                    </div>
                </div>
            </div>
            <div class="table-responsive" style="max-height: 560px;">
                <table class="table table-hover table-recap mb-0">
                    <caption class="visually-hidden">Data kasus, kematian, CFR, risiko banjir, dan faskes terdekat untuk 35 kecamatan Semarang Raya</caption>
                    <thead>
                        <tr>
                            <th scope="col">Kabupaten/Kota</th>
                            <th scope="col">Nama Kecamatan</th>
                            <th class="text-end" scope="col">Jumlah Kasus</th>
                            <th class="text-end" scope="col">Meninggal</th>
                            <th class="text-end" scope="col">CFR %</th>
                            <th scope="col">Status Risiko Banjir</th>
                            <th scope="col">Faskes Terdekat</th>
                        </tr>
                    </thead>
                    <tbody id="district-table-body">
                        <tr><td class="text-secondary py-4 text-center" colspan="7">Memuat data…</td></tr>
                    </tbody>
                    <tfoot id="district-table-foot"></tfoot>
                </table>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        (() => {
            const mapBounds = L.latLngBounds([[-7.55, 110.20], [-6.90, 110.70]]);
            const mapElement = document.getElementById('map');
            const mapCard = document.getElementById('map-card');
            const mapStatus = document.getElementById('map-status');
            const boundaryCount = document.getElementById('boundary-count');
            const apiUrl = mapElement.dataset.apiUrl;
            const geoJsonUrl = mapElement.dataset.geojsonUrl;
            const map = L.map('map', {
                minZoom: 10,
                maxBounds: mapBounds,
                maxBoundsViscosity: 1.0,
                zoomControl: false,
            }).setView([-7.22, 110.43], 10);
            const districtLayer = L.layerGroup().addTo(map);
            const facilityLayer = L.layerGroup().addTo(map);
            const floodLayer = L.layerGroup().addTo(map);
            const numberFormat = new Intl.NumberFormat('id-ID');
            const controls = {
                year: [
                    document.getElementById('map-year-filter'),
                    document.getElementById('table-year-filter'),
                ],
                region: [
                    document.getElementById('map-region-filter'),
                    document.getElementById('table-region-filter'),
                ],
                search: [
                    document.getElementById('map-district-search'),
                    document.getElementById('table-district-search'),
                ],
            };
            const layerControls = {
                districts: document.getElementById('layer-cases'),
                facilities: document.getElementById('layer-facilities'),
                floods: document.getElementById('layer-floods'),
            };
            const selectedFilters = { year: '2026', region: '', search: '' };
            const districtCenters = new Map();
            let geoJsonData;
            let currentData;
            let requestNumber = 0;
            let activeRequest;
            let mapSizeButton;

            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
                {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                    maxZoom: 19,
                },
            ).addTo(map);
            L.control.zoom({ position: 'topright' }).addTo(map);

            function normalizeDistrictName(value) {
                return String(value ?? '')
                    .trim()
                    .replace(/^kecamatan\s+/i, '')
                    .replace(/\s+/g, ' ')
                    .toLowerCase();
            }

            function featureDistrictName(feature) {
                const properties = feature.properties ?? {};

                return String(
                    properties.kecamatan
                    || properties.WADMKC
                    || properties.NAMOBJ
                    || properties.NAME_3
                    || properties.nama
                    || properties.KECAMATAN
                    || '',
                ).trim();
            }

            function featureRegion(feature) {
                const region = String(feature.properties.kab_kota ?? '').trim().toLocaleLowerCase('id-ID');

                return region === 'semarang' || region === 'kabupaten semarang'
                    ? 'Kabupaten Semarang'
                    : 'Kota Semarang';
            }

            function caseRowsByName(data = currentData) {
                return new Map((data?.kasus_per_kecamatan ?? []).map((district) => [
                    normalizeDistrictName(district.nama_kecamatan),
                    district,
                ]));
            }

            function allDistrictRows() {
                if (!geoJsonData) {
                    return (currentData?.kasus_per_kecamatan ?? []).map((district) => ({
                        ...district,
                        hasData: true,
                    }));
                }

                const rowsByName = caseRowsByName();

                return geoJsonData.features.map((feature) => {
                    const name = featureDistrictName(feature);
                    const district = rowsByName.get(normalizeDistrictName(name));

                    return district
                        ? { ...district, hasData: true }
                        : {
                            nama_kecamatan: name,
                            kab_kota: featureRegion(feature),
                            hasData: false,
                        };
                });
            }

            function filteredDistrictRows() {
                const searchTerm = normalizeDistrictName(selectedFilters.search);

                return allDistrictRows().filter((district) => {
                    const matchesRegion = !selectedFilters.region || district.kab_kota === selectedFilters.region;
                    const matchesSearch = !searchTerm || normalizeDistrictName(district.nama_kecamatan).includes(searchTerm);

                    return matchesRegion && matchesSearch;
                });
            }

            function haversineDistanceKm(first, second) {
                const earthRadiusKm = 6371;
                const toRadians = (degrees) => degrees * Math.PI / 180;
                const latitudeDifference = toRadians(second.lat - first.lat);
                const longitudeDifference = toRadians(second.lng - first.lng);
                const latitudeOne = toRadians(first.lat);
                const latitudeTwo = toRadians(second.lat);
                const haversine = Math.sin(latitudeDifference / 2) ** 2
                    + Math.cos(latitudeOne) * Math.cos(latitudeTwo) * Math.sin(longitudeDifference / 2) ** 2;

                return earthRadiusKm * 2 * Math.atan2(Math.sqrt(haversine), Math.sqrt(1 - haversine));
            }

            function nearestReferralFacility(point, facilities) {
                const eligibleFacilities = facilities.filter((facility) => (
                    facility.jenis === 'RSUD' || facility.jenis.startsWith('Puskesmas')
                ));

                return eligibleFacilities.reduce((nearest, facility) => {
                    const facilityPoint = L.latLng(Number(facility.latitude), Number(facility.longitude));
                    const distance = haversineDistanceKm(point, facilityPoint);

                    return !nearest || distance < nearest.distance
                        ? { facility, distance }
                        : nearest;
                }, null);
            }

            function createTextPopup(lines) {
                const popup = document.createElement('div');

                lines.forEach((line, index) => {
                    const element = document.createElement(index === 0 ? 'strong' : 'div');
                    element.textContent = line;
                    popup.append(element);
                });

                return popup;
            }

            function createDistrictPopup(district, center) {
                if (!district.hasData) {
                    return createTextPopup([
                        district.nama_kecamatan,
                        district.kab_kota,
                        'Data kasus untuk tahun ini belum tersedia.',
                    ]);
                }

                const cases = Number(district.jumlah_kasus);
                const deaths = Number(district.jumlah_meninggal);
                const cfr = cases === 0 ? 0 : deaths / cases * 100;
                const nearest = nearestReferralFacility(center, currentData.faskes_rujukans);
                const nearestText = nearest
                    ? `Faskes terdekat: ${nearest.facility.nama_faskes} (${numberFormat.format(Number(nearest.distance.toFixed(1)))} km)`
                    : 'Faskes RSUD/Puskesmas terdekat tidak tersedia.';

                return createTextPopup([
                    district.nama_kecamatan,
                    district.kab_kota,
                    `Kasus ${district.tahun}: ${numberFormat.format(cases)}`,
                    `Meninggal: ${numberFormat.format(deaths)}`,
                    `CFR: ${numberFormat.format(Number(cfr.toFixed(2)))}%`,
                    `Risiko banjir/rob: ${district.status_risiko_banjir}`,
                    nearestText,
                ]);
            }

            function interpolateColor(start, end, amount) {
                const startChannels = start.match(/[a-f\d]{2}/gi).map((channel) => parseInt(channel, 16));
                const endChannels = end.match(/[a-f\d]{2}/gi).map((channel) => parseInt(channel, 16));
                const channels = startChannels.map((channel, index) => (
                    Math.round(channel + (endChannels[index] - channel) * amount)
                ));

                return `#${channels.map((channel) => channel.toString(16).padStart(2, '0')).join('')}`;
            }

            function caseColor(value, minimum, maximum) {
                const amount = maximum === minimum ? 0.5 : (value - minimum) / (maximum - minimum);

                return amount <= 0.55
                    ? interpolateColor('#d9f0d3', '#fdae61', amount / 0.55)
                    : interpolateColor('#fdae61', '#a50026', (amount - 0.55) / 0.45);
            }

            function createFacilityPopup(facility) {
                return createTextPopup([
                    facility.nama_faskes,
                    `${facility.jenis} · ${facility.kecamatan}, ${facility.kab_kota}`,
                    facility.alamat,
                    `Layanan: ${facility.layanan_leptospirosis.join(', ')}`,
                ]);
            }

            function renderDistricts() {
                if (!geoJsonData) {
                    return;
                }

                const rowsByName = new Map(allDistrictRows().map((district) => [
                    normalizeDistrictName(district.nama_kecamatan),
                    district,
                ]));
                const visibleFeatures = geoJsonData.features.filter((feature) => (
                    !selectedFilters.region || featureRegion(feature) === selectedFilters.region
                ));
                const visibleDistricts = visibleFeatures
                    .map((feature) => rowsByName.get(normalizeDistrictName(featureDistrictName(feature))))
                    .filter((district) => district?.hasData);
                const caseValues = visibleDistricts.map((district) => Number(district.jumlah_kasus));
                const minimum = caseValues.length ? Math.min(...caseValues) : 0;
                const maximum = caseValues.length ? Math.max(...caseValues) : 0;
                const searchTerm = normalizeDistrictName(selectedFilters.search);

                map.closePopup();
                districtLayer.clearLayers();
                const polygons = L.geoJSON(geoJsonData, {
                    filter: (feature) => !selectedFilters.region || featureRegion(feature) === selectedFilters.region,
                    style: (feature) => {
                        const name = normalizeDistrictName(featureDistrictName(feature));
                        const district = rowsByName.get(name);
                        const isSelected = searchTerm && name.includes(searchTerm);

                        return {
                            color: isSelected ? '#14283b' : '#617586',
                            weight: isSelected ? 3 : 1.2,
                            opacity: 0.9,
                            fillColor: district?.hasData
                                ? caseColor(Number(district.jumlah_kasus), minimum, maximum)
                                : '#cbd5dc',
                            fillOpacity: district?.hasData ? 0.76 : 0.32,
                        };
                    },
                    onEachFeature: (feature, polygon) => {
                        const name = featureDistrictName(feature);
                        const district = rowsByName.get(normalizeDistrictName(name)) ?? {
                            nama_kecamatan: name,
                            kab_kota: featureRegion(feature),
                            hasData: false,
                        };
                        const center = polygon.getBounds().getCenter();

                        polygon.bindPopup(createDistrictPopup(district, center));
                        polygon.on({
                            mouseover: (event) => {
                                event.target.setStyle({ weight: 2.8, fillOpacity: 0.9 });
                                event.target.bringToFront();
                            },
                            mouseout: (event) => polygons.resetStyle(event.target),
                        });
                    },
                });
                districtLayer.addLayer(polygons);
                if (layerControls.districts.checked) {
                    districtLayer.addTo(map);
                }

                boundaryCount.textContent = `${visibleDistricts.length}/${visibleFeatures.length} data kasus cocok · ${visibleFeatures.length} kecamatan`;

                if (searchTerm) {
                    const selectedPolygon = polygons.getLayers().find((polygon) => (
                        normalizeDistrictName(featureDistrictName(polygon.feature)) === searchTerm
                    ));

                    if (selectedPolygon) {
                        map.fitBounds(selectedPolygon.getBounds(), { maxZoom: 12, padding: [24, 24] });
                        selectedPolygon.openPopup();
                    }
                }
            }

            function createFloodPopup(location) {
                return createTextPopup([
                    location.nama_lokasi,
                    `${location.kecamatan}, ${location.kab_kota}`,
                    `Jenis genangan: ${location.jenis_genangan}`,
                    `Radius indikatif: ${numberFormat.format(location.radius_risiko_meter)} m`,
                ]);
            }

            function renderFacilities() {
                facilityLayer.clearLayers();
                (currentData?.faskes_rujukans ?? [])
                    .filter((facility) => !selectedFilters.region || facility.kab_kota === selectedFilters.region)
                    .forEach((facility) => {
                        const markerType = facility.jenis === 'RSUD'
                            ? 'is-rsud'
                            : (facility.jenis === 'RSUP' ? 'is-rsup' : 'is-puskesmas');
                        const icon = L.divIcon({
                            className: 'facility-marker-wrap',
                            html: `<span class="facility-marker ${markerType}" aria-hidden="true"></span>`,
                            iconSize: [22, 22],
                            iconAnchor: [11, 20],
                            popupAnchor: [0, -18],
                        });

                        L.marker([facility.latitude, facility.longitude], { icon })
                            .bindPopup(createFacilityPopup(facility))
                            .addTo(facilityLayer);
                    });
                if (layerControls.facilities.checked) {
                    facilityLayer.addTo(map);
                }
            }

            function renderFloodLocations() {
                floodLayer.clearLayers();
                (currentData?.titik_rawan_banjirs ?? [])
                    .filter((location) => !selectedFilters.region || location.kab_kota === selectedFilters.region)
                    .forEach((location) => {
                        L.circle([location.latitude, location.longitude], {
                            radius: location.radius_risiko_meter,
                            color: '#d0443b',
                            weight: 1.5,
                            fillColor: '#ef6258',
                            fillOpacity: 0.16,
                        })
                            .bindPopup(createFloodPopup(location))
                            .addTo(floodLayer);
                    });
                if (layerControls.floods.checked) {
                    floodLayer.addTo(map);
                }
            }

            function createTableCell(value, className = '') {
                const cell = document.createElement('td');
                cell.textContent = value;
                if (className) {
                    cell.className = className;
                }

                return cell;
            }

            function riskPill(risk) {
                const pill = document.createElement('span');
                const riskClass = risk === 'Tinggi' ? 'is-high' : (risk === 'Sedang' ? 'is-medium' : 'is-low');

                pill.className = `risk-pill ${riskClass}`;
                pill.textContent = risk;

                return pill;
            }

            function nearestFacilityLabel(district) {
                const center = districtCenters.get(normalizeDistrictName(district.nama_kecamatan));
                if (!center) {
                    return '—';
                }

                const nearest = nearestReferralFacility(center, currentData?.faskes_rujukans ?? []);
                if (!nearest) {
                    return 'Tidak tersedia';
                }

                return `${nearest.facility.nama_faskes} · ${numberFormat.format(Number(nearest.distance.toFixed(1)))} km`;
            }

            function renderTable(districts) {
                const body = document.getElementById('district-table-body');
                const foot = document.getElementById('district-table-foot');
                const validDistricts = districts.filter((district) => district.hasData);
                const totalDistricts = allDistrictRows().length;
                const totalCases = validDistricts.reduce((sum, district) => sum + Number(district.jumlah_kasus), 0);
                const totalDeaths = validDistricts.reduce((sum, district) => sum + Number(district.jumlah_meninggal), 0);
                const highRiskCount = validDistricts.filter((district) => district.status_risiko_banjir === 'Tinggi').length;
                const hasCaseData = validDistricts.length > 0;
                const cfr = totalCases === 0 ? 0 : totalDeaths / totalCases * 100;
                const searchTerm = normalizeDistrictName(selectedFilters.search);

                body.replaceChildren();
                foot.replaceChildren();
                document.getElementById('recap-count').textContent = `Menampilkan ${districts.length} dari ${totalDistricts} kecamatan · ${validDistricts.length} memiliki data kasus`;

                districts.forEach((district) => {
                    const row = document.createElement('tr');
                    row.className = 'district-row';
                    if (searchTerm && normalizeDistrictName(district.nama_kecamatan) === searchTerm) {
                        row.classList.add('is-selected');
                    }

                    const hasData = district.hasData;
                    const cases = hasData ? Number(district.jumlah_kasus) : null;
                    const deaths = hasData ? Number(district.jumlah_meninggal) : null;
                    const districtCfr = !hasData || cases === 0 ? null : deaths / cases * 100;
                    const regionCell = createTableCell(district.kab_kota);
                    const nameCell = createTableCell(district.nama_kecamatan);
                    const riskCell = document.createElement('td');

                    if (hasData) {
                        riskCell.append(riskPill(district.status_risiko_banjir));
                    } else {
                        riskCell.textContent = 'Data belum tersedia';
                    }

                    row.append(
                        regionCell,
                        nameCell,
                        createTableCell(hasData ? numberFormat.format(cases) : '—', 'text-end'),
                        createTableCell(hasData ? numberFormat.format(deaths) : '—', 'text-end'),
                        createTableCell(districtCfr === null ? '—' : `${numberFormat.format(Number(districtCfr.toFixed(2)))}%`, 'text-end'),
                        riskCell,
                        createTableCell(nearestFacilityLabel(district)),
                    );
                    body.append(row);
                });

                if (!districts.length) {
                    const row = document.createElement('tr');
                    const cell = createTableCell('Tidak ada kecamatan yang cocok dengan filter.', 'text-center text-secondary py-4');
                    cell.colSpan = 7;
                    row.append(cell);
                    body.append(row);
                }

                const totalRow = document.createElement('tr');
                totalRow.append(
                    createTableCell('Total Akhir'),
                    createTableCell(`${validDistricts.length}/${districts.length} kecamatan memiliki data`),
                    createTableCell(hasCaseData ? numberFormat.format(totalCases) : '—', 'text-end'),
                    createTableCell(hasCaseData ? numberFormat.format(totalDeaths) : '—', 'text-end'),
                    createTableCell(hasCaseData ? `${numberFormat.format(Number(cfr.toFixed(2)))}%` : '—', 'text-end'),
                    createTableCell(hasCaseData ? `${highRiskCount} risiko tinggi` : '—'),
                    createTableCell('—'),
                );
                foot.append(totalRow);

                const facilitiesCount = (currentData?.faskes_rujukans ?? []).filter((facility) => (
                    !selectedFilters.region || facility.kab_kota === selectedFilters.region
                )).length;
                document.getElementById('stat-cases').textContent = hasCaseData ? numberFormat.format(totalCases) : '—';
                document.getElementById('stat-deaths').textContent = hasCaseData ? numberFormat.format(totalDeaths) : '—';
                document.getElementById('stat-cfr').textContent = hasCaseData ? `${numberFormat.format(Number(cfr.toFixed(2)))}%` : '—%';
                document.getElementById('stat-high-risk').textContent = hasCaseData ? numberFormat.format(highRiskCount) : '—';
                document.getElementById('stat-facilities').textContent = numberFormat.format(facilitiesCount);
                const regionLabel = selectedFilters.region || 'Semua wilayah';
                document.getElementById('stat-scope').textContent = `${regionLabel} · ${selectedFilters.year} · ${validDistricts.length}/${districts.length} berdata`;
            }

            function updateMapStatus() {
                if (!currentData) {
                    return;
                }

                mapStatus.classList.remove('is-error', 'is-warning');
                if (!geoJsonData) {
                    mapStatus.textContent = `Data kasus tahun ${currentData.tahun} dimuat; batas kecamatan masih dimuat.`;

                    return;
                }

                const rowsByName = caseRowsByName();
                const matchedCount = geoJsonData.features.filter((feature) => (
                    rowsByName.has(normalizeDistrictName(featureDistrictName(feature)))
                )).length;
                const totalDistricts = geoJsonData.features.length;

                if (matchedCount !== totalDistricts) {
                    mapStatus.textContent = `Peringatan: ${matchedCount}/${totalDistricts} kecamatan memiliki data API yang cocok. Periksa data tahun ${currentData.tahun} dan jalankan seeder bila diperlukan.`;
                    mapStatus.classList.add('is-warning');

                    return;
                }

                mapStatus.textContent = `Data ${currentData.tahun} siap: seluruh ${totalDistricts} kecamatan cocok dengan GeoJSON.`;
            }

            function renderDashboard() {
                if (!geoJsonData || !currentData) {
                    return;
                }

                const districts = filteredDistrictRows();
                renderTable(districts);
                renderDistricts();
                renderFacilities();
                renderFloodLocations();
                updateMapStatus();
            }

            function syncFilter(name, value) {
                selectedFilters[name] = value;
                controls[name].forEach((control) => {
                    if (control.value !== value) {
                        control.value = value;
                    }
                });
            }

            function fitMapToRegion() {
                if (!geoJsonData) {
                    return;
                }

                const bounds = L.geoJSON(geoJsonData, {
                    filter: (feature) => !selectedFilters.region || featureRegion(feature) === selectedFilters.region,
                }).getBounds();
                if (bounds.isValid()) {
                    map.fitBounds(bounds, { maxZoom: 10, padding: [24, 24] });
                }
            }

            async function loadYear(year) {
                const currentRequest = ++requestNumber;
                if (activeRequest) {
                    activeRequest.abort();
                }
                activeRequest = new AbortController();
                mapStatus.textContent = `Memuat data surveilans tahun ${year}…`;
                mapStatus.classList.remove('is-error', 'is-warning');

                try {
                    const response = await fetch(`${apiUrl}${encodeURIComponent(year)}`, {
                        headers: { Accept: 'application/json' },
                        signal: activeRequest.signal,
                    });
                    if (!response.ok) {
                        throw new Error(`Permintaan data tahun ${year} gagal (${response.status}).`);
                    }

                    const data = await response.json();
                    if (
                        !Array.isArray(data.kasus_per_kecamatan)
                        || !Array.isArray(data.faskes_rujukans)
                        || !Array.isArray(data.titik_rawan_banjirs)
                    ) {
                        throw new Error('Struktur data API tidak sesuai dengan format peta.');
                    }
                    if (currentRequest !== requestNumber) {
                        return;
                    }

                    currentData = data;
                    renderDashboard();
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }
                    if (currentRequest === requestNumber) {
                        mapStatus.textContent = `Data surveilans gagal dimuat: ${error.message}`;
                        mapStatus.classList.remove('is-warning');
                        mapStatus.classList.add('is-error');
                        console.error('Gagal memuat data surveilans leptospirosis.', error);
                    }
                }
            }

            function setupCollapsiblePanels() {
                document.querySelectorAll('.map-panel').forEach((panel) => {
                    L.DomEvent.disableClickPropagation(panel);
                    L.DomEvent.disableScrollPropagation(panel);

                    const button = panel.querySelector('.map-panel-toggle');
                    const panelBody = document.getElementById(button.getAttribute('aria-controls'));
                    const panelLabel = panel.dataset.panelLabel;

                    button.addEventListener('click', () => {
                        const isExpanded = button.getAttribute('aria-expanded') === 'true';
                        button.setAttribute('aria-expanded', String(!isExpanded));
                        button.setAttribute('aria-label', `${isExpanded ? 'Perbesar' : 'Perkecil'} panel ${panelLabel}`);
                        button.textContent = isExpanded ? '+' : '−';
                        panelBody.hidden = isExpanded;
                        panel.classList.toggle('is-collapsed', isExpanded);
                    });
                });

                if (window.matchMedia('(max-width: 767.98px)').matches) {
                    document.querySelectorAll('.map-panel-toggle').forEach((button) => button.click());
                }
            }

            function setupMapSizeControl() {
                const sizeControl = L.control({ position: 'topright' });

                sizeControl.onAdd = () => {
                    const container = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
                    L.DomEvent.disableClickPropagation(container);

                    [
                        { label: 'Perkecil tinggi peta', text: '−', action: () => adjustMapHeight(-120) },
                        { label: 'Perbesar tinggi peta', text: '+', action: () => adjustMapHeight(120) },
                        { label: 'Perbesar layar peta', text: '⛶', action: toggleMapSize },
                    ].forEach(({ label, text, action }) => {
                        const button = L.DomUtil.create('button', 'map-size-button', container);
                        button.type = 'button';
                        button.textContent = text;
                        button.title = label;
                        button.setAttribute('aria-label', label);
                        button.addEventListener('click', action);

                        if (action === toggleMapSize) {
                            mapSizeButton = button;
                        }
                    });

                    return container;
                };
                sizeControl.addTo(map);
            }

            function adjustMapHeight(amount) {
                if (mapCard.classList.contains('is-expanded')) {
                    return;
                }

                const currentHeight = mapElement.clientHeight;
                const nextHeight = Math.max(420, Math.min(1200, currentHeight + amount));

                mapElement.style.setProperty('--map-canvas-height', `${nextHeight}px`);
                window.requestAnimationFrame(() => map.invalidateSize({ pan: false }));
            }

            function toggleMapSize() {
                const isExpanded = mapCard.classList.toggle('is-expanded');

                document.body.classList.toggle('map-expanded', isExpanded);
                const label = isExpanded ? 'Kembalikan ukuran peta' : 'Perbesar layar peta';

                mapSizeButton.textContent = isExpanded ? '×' : '⛶';
                mapSizeButton.title = label;
                mapSizeButton.setAttribute('aria-label', label);
                window.requestAnimationFrame(() => map.invalidateSize({ pan: false }));
            }

            function handleYearChange(event) {
                const year = event.currentTarget.value;
                if (year === selectedFilters.year) {
                    return;
                }

                syncFilter('year', year);
                loadYear(year);
            }

            function handleRegionChange(event) {
                syncFilter('region', event.currentTarget.value);
                fitMapToRegion();
                renderDashboard();
            }

            function handleSearchChange(event) {
                syncFilter('search', event.currentTarget.value);
                renderDashboard();
            }

            controls.year.forEach((control) => control.addEventListener('change', handleYearChange));
            controls.region.forEach((control) => control.addEventListener('change', handleRegionChange));
            controls.search.forEach((control) => control.addEventListener('input', handleSearchChange));

            Object.values(layerControls).forEach((checkbox) => {
                const layer = checkbox === layerControls.districts
                    ? districtLayer
                    : (checkbox === layerControls.facilities ? facilityLayer : floodLayer);

                checkbox.addEventListener('change', () => {
                    if (checkbox.checked) {
                        layer.addTo(map);
                    } else {
                        map.removeLayer(layer);
                    }
                });
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && mapCard.classList.contains('is-expanded')) {
                    toggleMapSize();
                }
            });

            setupCollapsiblePanels();
            setupMapSizeControl();

            fetch(geoJsonUrl, {
                headers: { Accept: 'application/geo+json, application/json' },
            })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error(`GeoJSON kecamatan gagal dimuat (${response.status}).`);
                    }

                    return response.json();
                })
                .then((geoJson) => {
                    if (
                        geoJson.type !== 'FeatureCollection'
                        || !Array.isArray(geoJson.features)
                        || geoJson.features.length !== 35
                    ) {
                        throw new Error('GeoJSON wilayah harus berisi 35 kecamatan.');
                    }

                    geoJsonData = geoJson;
                    geoJsonData.features.forEach((feature) => {
                        const name = featureDistrictName(feature);
                        if (!name) {
                            throw new Error('Properti nama kecamatan tidak ditemukan pada GeoJSON.');
                        }

                        const center = L.geoJSON(feature).getBounds().getCenter();
                        districtCenters.set(normalizeDistrictName(name), center);

                        const option = document.createElement('option');
                        option.value = name;
                        document.getElementById('district-options').append(option);
                    });

                    fitMapToRegion();
                    renderDashboard();
                    window.requestAnimationFrame(() => map.invalidateSize());
                })
                .catch((error) => {
                    boundaryCount.textContent = 'Batas wilayah gagal dimuat';
                    mapStatus.textContent = `Peta tidak dapat ditampilkan: ${error.message}`;
                    mapStatus.classList.remove('is-warning');
                    mapStatus.classList.add('is-error');
                    console.error('Gagal memuat batas kecamatan Semarang.', error);
                });

            loadYear(selectedFilters.year);
        })();
    </script>
@endpush
