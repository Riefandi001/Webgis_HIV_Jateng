@extends('layouts.hiv-jateng')

@section('title', 'WebGIS Pemetaan Penyebaran HIV & Pemeriksaan ODHIV Baru Jawa Tengah (2024–2026)')

@section('content')
    <div class="container">
        <header class="mb-4">
            <p class="text-uppercase fw-semibold small mb-2" style="color: var(--hiv-primary)">Surveilans kesehatan · Jawa Tengah</p>
            <h1 class="hiv-title display-6 mb-2">WebGIS Pemetaan Penyebaran HIV &amp; Pemeriksaan ODHIV Baru Provinsi Jawa Tengah (2024–2026)</h1>
            <p class="hiv-subtitle mb-0">Pantau pemeriksaan HIV dan temuan ODHIV baru berdasarkan kabupaten/kota melalui peta interaktif dan rekapitulasi tahunan.</p>
        </header>

        <section class="hiv-card card mb-4" aria-labelledby="map-heading">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                    <div>
                        <h2 class="h4 mb-1" id="map-heading">Peta Sebaran ODHIV Baru</h2>
                        <p class="text-secondary mb-0">Warna poligon menunjukkan jumlah ODHIV baru pada filter tahun terpilih.</p>
                    </div>
                    <button class="btn btn-outline-success btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#map-filters" aria-expanded="true" aria-controls="map-filters">
                        Filter Tahun &amp; Layer
                    </button>
                </div>

                <div class="collapse show mb-3" id="map-filters">
                    <div class="rounded-3 border bg-light p-3">
                        <div class="row align-items-end g-3">
                            <form class="col-12 col-md-5" action="{{ route('hiv-jateng.index') }}" method="GET">
                                <label class="form-label fw-semibold" for="year-filter">Filter Tahun</label>
                                <select class="form-select" id="year-filter" name="tahun">
                                    <option value="2024" @selected($selectedYear === '2024')>2024</option>
                                    <option value="2025" @selected($selectedYear === '2025')>2025</option>
                                    <option value="2026" @selected($selectedYear === '2026')>2026</option>
                                    <option value="semua" @selected($selectedYear === 'semua')>Semua Tahun</option>
                                </select>
                            </form>
                            <div class="col-12 col-md-7">
                                <span class="form-label d-block fw-semibold">Layer</span>
                                <div class="form-check">
                                    <input class="form-check-input" id="odhiv-layer-toggle" type="checkbox" checked>
                                    <label class="form-check-label" for="odhiv-layer-toggle">Choropleth jumlah ODHIV baru</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    id="hiv-map"
                    role="application"
                    aria-label="Peta interaktif sebaran ODHIV baru di Jawa Tengah"
                    data-geojson-url="{{ route('geojson.jateng-kabkota', [], false) }}"
                    data-api-url="{{ route('api.hiv-jateng', ['tahun' => $selectedYear], false) }}"
                ></div>
                <p id="map-status" class="small text-secondary mt-2 mb-0" role="status" aria-live="polite">Memuat peta dan data surveilans…</p>
            </div>
        </section>

        <section class="mb-4" aria-labelledby="stats-heading">
            <h2 class="visually-hidden" id="stats-heading">Statistik tahunan</h2>
            <div class="row g-3">
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="hiv-card hiv-stat card h-100">
                        <div class="card-body">
                            <p class="hiv-stat-label mb-2">Total Di Tes HIV</p>
                            <p class="hiv-stat-value mb-1">{{ number_format($summary['total_tes_hiv'], 0, ',', '.') }}</p>
                            <p class="small text-secondary mb-0">{{ $selectedYear === 'semua' ? 'Seluruh tahun' : 'Tahun '.$selectedYear }}</p>
                        </div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="hiv-card hiv-stat card h-100">
                        <div class="card-body">
                            <p class="hiv-stat-label mb-2">Total ODHIV Baru</p>
                            <p class="hiv-stat-value mb-1">{{ number_format($summary['total_odhiv_baru'], 0, ',', '.') }}</p>
                            <p class="small text-secondary mb-0">{{ $selectedYear === 'semua' ? 'Seluruh tahun' : 'Tahun '.$selectedYear }}</p>
                        </div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="hiv-card hiv-stat card h-100">
                        <div class="card-body">
                            <p class="hiv-stat-label mb-2">Positivity Rate Rata-rata</p>
                            <p class="hiv-stat-value mb-1">{{ number_format($summary['positivity_rate_rata_rata'], 2, ',', '.') }}%</p>
                            <p class="small text-secondary mb-0">Rata-rata nilai pada data terpilih</p>
                        </div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="hiv-card hiv-stat card h-100">
                        <div class="card-body">
                            <p class="hiv-stat-label mb-2">Wilayah Kasus Tertinggi</p>
                            <p class="hiv-stat-value mb-1">{{ $summary['wilayah_kasus_tertinggi'] }}</p>
                            <p class="small text-secondary mb-0">{{ number_format($summary['odhiv_tertinggi'], 0, ',', '.') }} ODHIV baru</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="hiv-card card" aria-labelledby="table-heading">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-3">
                    <div>
                        <h2 class="h4 mb-1" id="table-heading">Rekapitulasi 35 Kabupaten/Kota</h2>
                        <p class="text-secondary mb-0">{{ $selectedYear === 'semua' ? 'Akumulasi 2024–2026' : 'Data tahun '.$selectedYear }}</p>
                    </div>
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <a class="btn btn-success" href="{{ route('hiv-jateng.export.csv', ['tahun' => $selectedYear]) }}">Unduh Data CSV</a>
                        <a class="btn btn-outline-success" href="{{ route('hiv-jateng.export.excel', ['tahun' => $selectedYear]) }}">Unduh Data Excel (.xls)</a>
                    </div>
                </div>

                <div class="row g-3 align-items-end mb-3">
                    <div class="col-12 col-md-6 col-lg-4">
                        <label class="form-label" for="district-search">Cari Kabupaten/Kota</label>
                        <input class="form-control" id="district-search" type="search" placeholder="Ketik nama atau kode wilayah">
                    </div>
                    <div class="col-12 col-md-6 col-lg-8 text-md-end text-secondary small" id="district-count">
                        Menampilkan {{ $districts->count() }} dari 35 wilayah
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">No.</th>
                                <th scope="col">Kode Wilayah</th>
                                <th scope="col">Kabupaten/Kota</th>
                                <th scope="col" class="text-end">Jumlah Tes HIV</th>
                                <th scope="col" class="text-end">ODHIV Baru</th>
                                <th scope="col" class="text-end">Positivity Rate (%)</th>
                            </tr>
                        </thead>
                        <tbody id="district-rows">
                            @forelse ($districts as $index => $district)
                                <tr data-district-row>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $district['kode_wilayah'] }}</td>
                                    <td>{{ $district['kab_kota'] }}</td>
                                    <td class="text-end">{{ number_format($district['jumlah_tes_hiv'], 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($district['odhiv_baru'], 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($district['positivity_rate'], 2, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">Belum ada data untuk filter tahun ini.</td>
                                </tr>
                            @endforelse
                            <tr id="search-empty-row" hidden>
                                <td colspan="6" class="text-center text-secondary py-4">Tidak ada Kabupaten/Kota yang cocok dengan pencarian.</td>
                            </tr>
                        </tbody>
                        <tfoot class="table-success fw-semibold">
                            <tr id="district-total">
                                <th scope="row" colspan="3">Total Jawa Tengah</th>
                                <td class="text-end">{{ number_format($summary['total_tes_hiv'], 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($summary['total_odhiv_baru'], 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($summary['positivity_rate_rata_rata'], 2, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const mapBounds = L.latLngBounds([[-8.35, 108.50], [-6.35, 111.75]]);
            const map = L.map('hiv-map', {
                zoomControl: false,
                maxBounds: mapBounds,
                maxBoundsViscosity: 1.0,
                minZoom: 8
            }).setView([-7.35, 110.1], 8);

            L.control.zoom({ position: 'topright' }).addTo(map);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const status = document.getElementById('map-status');
            const mapElement = document.getElementById('hiv-map');
            const normalizeCode = (value) => String(value ?? '').replace(/\D/g, '');
            const normalizeName = (value) => String(value ?? '')
                .toLocaleLowerCase('id-ID')
                .replace(/^(kabupaten|kab\.?|kota)\s+/i, '')
                .replace(/[^a-z0-9]/g, '');
            const escapeHtml = (value) => {
                const element = document.createElement('span');
                element.textContent = String(value ?? '');
                return element.innerHTML;
            };
            const colors = ['#edf5f2', '#c4e3d8', '#80c6ad', '#38a17c', '#12655a'];
            let choroplethLayer;

            const getColor = (value, maximum) => {
                if (!value) {
                    return colors[0];
                }

                const ratio = value / maximum;

                if (ratio <= 0.2) return colors[1];
                if (ratio <= 0.4) return colors[2];
                if (ratio <= 0.7) return colors[3];

                return colors[4];
            };

            const getFeatureCode = (properties) => properties.kode_wilayah
                ?? properties.kode_kk
                ?? properties.KODE_WILAYAH
                ?? properties.fid;
            const getFeatureName = (properties) => properties.kab_kota
                ?? properties.nama
                ?? properties.WADMKK
                ?? properties.label
                ?? properties.NAMOBJ
                ?? '';

            Promise.all([
                fetch(mapElement.dataset.geojsonUrl).then((response) => {
                    if (!response.ok) throw new Error('Batas wilayah gagal dimuat.');
                    return response.json();
                }),
                fetch(mapElement.dataset.apiUrl).then((response) => {
                    if (!response.ok) throw new Error('Data HIV gagal dimuat.');
                    return response.json();
                })
            ]).then(([geoJson, result]) => {
                const byCode = new Map();
                const byName = new Map();

                result.data.forEach((record) => {
                    const code = normalizeCode(record.kode_wilayah);
                    const name = normalizeName(record.kab_kota);

                    if (code) byCode.set(code, record);
                    if (name && !byName.has(name)) byName.set(name, record);
                });

                const matchedFeatures = geoJson.features.map((feature) => {
                    const properties = feature.properties ?? {};
                    const record = byCode.get(normalizeCode(getFeatureCode(properties)))
                        ?? byName.get(normalizeName(getFeatureName(properties)))
                        ?? null;

                    return { ...feature, properties: { ...properties, hivRecord: record } };
                });
                const maximum = Math.max(1, ...matchedFeatures.map((feature) => feature.properties.hivRecord?.odhiv_baru ?? 0));
                const hasData = matchedFeatures.some((feature) => feature.properties.hivRecord);
                const geoJsonWithData = { ...geoJson, features: matchedFeatures };

                choroplethLayer = L.geoJSON(geoJsonWithData, {
                    style: (feature) => {
                        const record = feature.properties.hivRecord;
                        return {
                            color: '#ffffff',
                            weight: 1,
                            fillColor: getColor(record?.odhiv_baru ?? 0, maximum),
                            fillOpacity: 0.82
                        };
                    },
                    onEachFeature: (feature, layer) => {
                        const record = feature.properties.hivRecord;
                        const region = record?.kab_kota ?? getFeatureName(feature.properties);
                        const detail = record
                            ? `<strong>${escapeHtml(region)}</strong><br>ODHIV baru: ${Number(record.odhiv_baru).toLocaleString('id-ID')}<br>Jumlah tes HIV: ${Number(record.jumlah_tes_hiv).toLocaleString('id-ID')}<br>Positivity rate: ${escapeHtml(record.positivity_rate)}%`
                            : `<strong>${escapeHtml(region)}</strong><br>Data belum tersedia`;

                        layer.bindPopup(detail);
                    }
                }).addTo(map);

                if (matchedFeatures.length > 0) {
                    map.fitBounds(L.geoJSON(geoJsonWithData).getBounds(), { maxZoom: 8 });
                }

                const legend = L.control({ position: 'bottomright' });
                legend.onAdd = () => {
                    const element = L.DomUtil.create('div', 'map-legend');
                    element.innerHTML = hasData
                        ? `
                            <strong>ODHIV baru</strong> (maks. ${maximum})<br>
                            <span><i class="legend-swatch" style="background:${colors[0]}"></i>0</span><br>
                            <span><i class="legend-swatch" style="background:${colors[1]}"></i>&gt;0–20% maks.</span><br>
                            <span><i class="legend-swatch" style="background:${colors[2]}"></i>&gt;20–40% maks.</span><br>
                            <span><i class="legend-swatch" style="background:${colors[3]}"></i>&gt;40–70% maks.</span><br>
                            <span><i class="legend-swatch" style="background:${colors[4]}"></i>&gt;70% maks.</span>
                        `
                        : '<strong>ODHIV baru</strong><br>Data belum tersedia';

                    return element;
                };
                legend.addTo(map);

                document.getElementById('odhiv-layer-toggle').addEventListener('change', (event) => {
                    if (event.target.checked) {
                        choroplethLayer.addTo(map);
                    } else {
                        map.removeLayer(choroplethLayer);
                    }
                });

                const matchedCount = matchedFeatures.filter((feature) => feature.properties.hivRecord).length;
                status.textContent = `Peta dimuat: ${matchedCount} dari ${matchedFeatures.length} wilayah cocok dengan data.`;
            }).catch((error) => {
                status.textContent = error.message || 'Peta atau data gagal dimuat.';
            });

            document.getElementById('year-filter').addEventListener('change', (event) => {
                event.target.form.submit();
            });

            document.getElementById('district-search').addEventListener('input', (event) => {
                const search = event.target.value.trim().toLocaleLowerCase('id-ID');
                const rows = [...document.querySelectorAll('[data-district-row]')];
                let visibleCount = 0;

                rows.forEach((row) => {
                    row.hidden = !row.textContent.toLocaleLowerCase('id-ID').includes(search);

                    if (!row.hidden) {
                        visibleCount++;
                    }
                });

                document.getElementById('district-count').textContent = `Menampilkan ${visibleCount} dari ${rows.length} wilayah`;
                document.getElementById('search-empty-row').hidden = rows.length === 0 || visibleCount > 0;
            });
        })();
    </script>
@endpush
