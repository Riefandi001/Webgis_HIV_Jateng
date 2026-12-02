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

        <section class="hiv-card card mb-4" aria-labelledby="comparison-heading">
            <div class="card-body p-3 p-lg-4">
                <div class="mb-4">
                    <h2 class="h4 mb-1" id="comparison-heading">Perbandingan Data Antar Tahun (2024–2026)</h2>
                    <p class="text-secondary mb-0">Ringkasan total provinsi dan 10 wilayah dengan ODHIV baru tertinggi pada filter tahun terpilih.</p>
                </div>

                <div class="row g-4">
                    <div class="col-12">
                        <h3 class="h6">Total Provinsi per Tahun</h3>
                        <div class="analysis-chart">
                            <canvas id="annual-comparison-chart" role="img" aria-label="Diagram batang total ODHIV baru dan jumlah tes HIV tahun 2024 sampai 2026"></canvas>
                        </div>
                    </div>
                    <div class="col-12">
                        <h3 class="h6">Top 10 ODHIV Baru · {{ $selectedYear === 'semua' ? 'Semua Tahun' : $selectedYear }}</h3>
                        <div class="analysis-chart">
                            <canvas id="top-regions-chart" role="img" aria-label="Diagram batang 10 Kabupaten/Kota dengan ODHIV baru tertinggi"></canvas>
                        </div>
                    </div>
                </div>

                <div class="table-responsive mt-4">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <caption class="caption-top fw-semibold">Ringkasan Perbandingan Tahunan Jawa Tengah</caption>
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Tahun</th>
                                <th scope="col" class="text-end">Total ODHIV Baru</th>
                                <th scope="col" class="text-end">Total Di Tes HIV</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($annualTotals as $year => $totals)
                                <tr>
                                    <th scope="row">{{ $year }}</th>
                                    <td class="text-end">{{ number_format($totals['total_odhiv_baru'], 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($totals['total_tes_hiv'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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
            const normalizeCode = (value) => {
                const digits = String(value ?? '').trim().replace(/\D/g, '');

                if (!digits.startsWith('33') || digits.length < 3 || digits.length > 4) {
                    return '';
                }

                return `33.${digits.slice(2).padStart(2, '0')}`;
            };
            const normalizeName = (value) => String(value ?? '')
                .toLocaleLowerCase('id-ID')
                .replace(/[^a-z0-9]/g, '');
            const escapeHtml = (value) => {
                const element = document.createElement('span');
                element.textContent = String(value ?? '');
                return element.innerHTML;
            };
            const colors = ['#fef08a', '#fdba74', '#f97316', '#dc2626', '#7f1d1d'];
            const noDataColor = '#cbd5e1';
            const formatCount = (value) => Number(value).toLocaleString('id-ID', { maximumFractionDigits: 2 });
            let choroplethLayer;

            const getFeatureCode = (properties) => properties.kode_wilayah
                ?? properties.kode_kk
                ?? properties.KODE_WILAYAH
                ?? properties.KODE_KK
                ?? properties.fid;
            const getFeatureName = (properties) => properties.kab_kota
                ?? properties.nama
                ?? properties.WADMKK
                ?? properties.label
                ?? properties.NAMOBJ
                ?? '';
            const getValue = (record) => {
                if (!record || record.odhiv_baru === null || record.odhiv_baru === undefined || record.odhiv_baru === '') {
                    return null;
                }

                const value = Number(record.odhiv_baru);

                return Number.isFinite(value) ? value : null;
            };
            const legendRange = (classIndex, minimum, maximum, interval) => {
                if (minimum === maximum) {
                    return classIndex === 2 ? `${formatCount(minimum)} (nilai sama)` : '—';
                }

                const lower = minimum + interval * classIndex;
                const upper = minimum + interval * (classIndex + 1);

                if (classIndex === 0) return `${formatCount(minimum)}–<${formatCount(upper)}`;
                if (classIndex === 4) return `≥${formatCount(lower)}–${formatCount(maximum)}`;

                return `${formatCount(lower)}–<${formatCount(upper)}`;
            };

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
                    if (name) byName.set(name, record);
                });

                const matchedFeatures = geoJson.features.map((feature) => {
                    const properties = feature.properties ?? {};
                    const codeRecord = byCode.get(normalizeCode(getFeatureCode(properties))) ?? null;
                    const nameRecord = byName.get(normalizeName(getFeatureName(properties))) ?? null;
                    const conflictingIdentity = codeRecord && nameRecord
                        && normalizeCode(codeRecord.kode_wilayah) !== normalizeCode(nameRecord.kode_wilayah);
                    const record = conflictingIdentity ? null : (codeRecord ?? nameRecord);

                    return { ...feature, properties: { ...properties, hivRecord: record } };
                });
                const values = matchedFeatures
                    .map((feature) => getValue(feature.properties.hivRecord))
                    .filter((value) => value !== null);
                const hasData = values.length > 0;
                const minimum = hasData ? Math.min(...values) : null;
                const maximum = hasData ? Math.max(...values) : null;
                const interval = hasData ? (maximum - minimum) / 5 : 0;
                const getClassIndex = (value) => {
                    if (value === null || !hasData) return null;
                    if (minimum === maximum) return 2;

                    return Math.min(4, Math.floor((value - minimum) / interval));
                };
                const geoJsonWithData = { ...geoJson, features: matchedFeatures };

                choroplethLayer = L.geoJSON(geoJsonWithData, {
                    style: (feature) => {
                        const value = getValue(feature.properties.hivRecord);
                        const classIndex = getClassIndex(value);

                        return {
                            color: '#1e293b',
                            weight: 1.5,
                            fillColor: classIndex === null ? noDataColor : colors[classIndex],
                            fillOpacity: 0.82
                        };
                    },
                    onEachFeature: (feature, layer) => {
                        const record = feature.properties.hivRecord;
                        const region = record?.kab_kota ?? getFeatureName(feature.properties);
                        const regionCode = normalizeCode(record?.kode_wilayah ?? getFeatureCode(feature.properties));
                        const detail = record
                            ? `<strong>${escapeHtml(region)}</strong><br>ODHIV baru: ${formatCount(record.odhiv_baru)}<br>Jumlah tes HIV: ${formatCount(record.jumlah_tes_hiv)}<br>Positivity rate: ${escapeHtml(record.positivity_rate)}%`
                            : `<strong>${escapeHtml(region)}</strong><br>Data belum tersedia`;
                        const trendLink = regionCode
                            ? `<br><a class="btn btn-sm btn-outline-primary mt-2" href="/wilayah?kode=${encodeURIComponent(regionCode)}">Lihat Tren Wilayah</a>`
                            : '';

                        layer.bindPopup(`${detail}${trendLink}`);
                        layer.on('mouseover', () => layer.setStyle({ weight: 3 }));
                        layer.on('mouseout', () => choroplethLayer.resetStyle(layer));
                    }
                }).addTo(map);

                if (matchedFeatures.length > 0) {
                    map.fitBounds(L.geoJSON(geoJsonWithData).getBounds(), { maxZoom: 8 });
                }

                const legend = L.control({ position: 'bottomright' });
                legend.onAdd = () => {
                    const element = L.DomUtil.create('div', 'map-legend');
                    const classLegend = hasData
                        ? colors.map((color, index) => `<span><i class="legend-swatch" style="background:${color}"></i>Kelas ${index + 1}: ${legendRange(index, minimum, maximum, interval)}</span>`).join('<br>')
                        : '';
                    const noDataLegend = `<br><span><i class="legend-swatch" style="background:${noDataColor}"></i>Data null</span>`;

                    element.innerHTML = `<strong>ODHIV baru</strong>${hasData ? `<br>Rentang ${formatCount(minimum)}–${formatCount(maximum)}` : '<br>Data belum tersedia'}<br>${classLegend}${noDataLegend}`;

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

            const yearlyTotals = {{ Illuminate\Support\Js::from($annualTotals) }};
            const topRegions = {{ Illuminate\Support\Js::from($topRegions) }};
            const years = ['2024', '2025', '2026'];

            new Chart(document.getElementById('annual-comparison-chart'), {
                type: 'bar',
                data: {
                    labels: years,
                    datasets: [
                        {
                            label: 'Total ODHIV Baru',
                            data: years.map((year) => yearlyTotals[year].total_odhiv_baru),
                            backgroundColor: '#dc2626',
                            yAxisID: 'y'
                        },
                        {
                            label: 'Total Di Tes HIV',
                            data: years.map((year) => yearlyTotals[year].total_tes_hiv),
                            backgroundColor: '#2563eb',
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, title: { display: true, text: 'ODHIV baru' } },
                        y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Jumlah tes HIV' } }
                    }
                }
            });

            new Chart(document.getElementById('top-regions-chart'), {
                type: 'bar',
                data: {
                    labels: topRegions.map((region) => region.kab_kota),
                    datasets: [{
                        label: 'ODHIV Baru',
                        data: topRegions.map((region) => region.odhiv_baru),
                        backgroundColor: '#f97316'
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { x: { beginAtZero: true } }
                }
            });
        })();
    </script>
@endpush
