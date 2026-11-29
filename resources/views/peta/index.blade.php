@extends('layouts.app')

@section('title', 'Peta WebGIS Tunarungu - Kabupaten Semarang')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
            #map {
                height: min(65vh, 640px);
                min-height: 380px;
                background: #e9ecef;
            }

            .facility-marker {
                background: transparent;
                border: 0;
            }

            .facility-pin {
                display: flex;
                width: 34px;
                height: 34px;
                align-items: center;
                justify-content: center;
                border: 2px solid #fff;
                border-radius: 50%;
                color: #fff;
                font-size: 0.65rem;
                font-weight: 800;
                box-shadow: 0 1px 5px #0008;
            }

            .facility-pin-tht {
                background: #075985;
            }

            .facility-pin-rsud {
                background: #b91c1c;
            }

            .facility-pin-slb {
                background: #6d28d9;
            }

            .facility-pin-jbi {
                background: #a16207;
            }

            .facility-legend-icon {
                display: inline-flex;
                width: 25px;
                height: 25px;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                color: #fff;
                font-size: 0.58rem;
                font-weight: 800;
            }

            .choropleth-swatch {
                display: inline-block;
                width: 18px;
                height: 18px;
                border: 1px solid #52616b;
                border-radius: 3px;
                vertical-align: middle;
            }

            .choropleth-map-legend {
                min-width: 175px;
                padding: 0.65rem 0.8rem;
                border: 1px solid #6c757d;
                border-radius: 0.35rem;
                background: rgb(255 255 255 / 95%);
                box-shadow: 0 1px 5px rgb(0 0 0 / 35%);
                line-height: 1.5;
            }

            .choropleth-legend-row {
                display: flex;
                align-items: center;
                gap: 0.45rem;
                white-space: nowrap;
            }

            @media (max-width: 575.98px) {
                #map {
                    height: 55vh;
                    min-height: 330px;
                }
            }
    </style>
@endpush

@section('content')
    <main class="container py-4">
        <h1 class="h2 mb-1">Peta WebGIS Penyandang Tunarungu</h1>
        <p class="text-secondary mb-4">Statistik kecamatan dan fasilitas pendukung di Kabupaten Semarang.</p>
        <div class="alert alert-info" role="note">
            Data statistik tunarungu 2024–2026 merupakan data simulasi; jadwal dan aksesibilitas fasilitas perlu dikonfirmasi langsung.
        </div>
        <section class="mb-4" aria-labelledby="summary-heading">
                <h2 class="h5 mb-1" id="summary-heading">Rekapitulasi total keseluruhan <span id="summary-year">2026</span></h2>
                <p class="text-secondary mb-3">Akumulasi dari kecamatan dan fasilitas pada tahun terpilih.</p>
                <div class="row g-3">
                    <div class="col-6 col-md-4 col-xl-3">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body">
                                <p class="text-secondary mb-1">Total Keseluruhan Tunarungu</p>
                                <p class="h3 mb-0" id="stat-total">—</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-6 col-md-4 col-xl-3">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body">
                                <p class="text-secondary mb-1">Kategori Ringan</p>
                                <p class="h3 mb-0" id="stat-ringan">—</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-6 col-md-4 col-xl-3">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body">
                                <p class="text-secondary mb-1">Kategori Sedang</p>
                                <p class="h3 mb-0" id="stat-sedang">—</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-6 col-md-4 col-xl-3">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body">
                                <p class="text-secondary mb-1">Kategori Berat</p>
                                <p class="h3 mb-0" id="stat-berat">—</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-6 col-md-4 col-xl-3">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body">
                                <p class="text-secondary mb-1">Pengguna ABD</p>
                                <p class="h3 mb-0" id="stat-abd">—</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-6 col-md-4 col-xl-3">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body">
                                <p class="text-secondary mb-1">Pengguna BISINDO</p>
                                <p class="h3 mb-0" id="stat-bisindo">—</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-6 col-md-4 col-xl-3">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body">
                                <p class="text-secondary mb-1">Total Fasilitas</p>
                                <p class="h3 mb-0" id="stat-facilities">—</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-6 col-md-4 col-xl-3">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body">
                                <p class="text-secondary mb-1">Jumlah Kecamatan</p>
                                <p class="h3 mb-0" id="stat-districts">—</p>
                            </div>
                        </article>
                    </div>
                </div>
        </section>

        <section class="card shadow-sm mb-4" aria-labelledby="map-heading">
                <div class="card-body">
                    <div class="row g-3 align-items-end mb-3">
                        <div class="col-12 col-md-5">
                            <label class="form-label" for="district-search">Cari kecamatan</label>
                            <input class="form-control" id="district-search" type="search" list="district-options" placeholder="Ketik nama kecamatan" autocomplete="off">
                            <datalist id="district-options"></datalist>
                        </div>
                        <div class="col-12 col-md-3">
                            <button class="btn btn-primary w-100" id="district-search-button" type="button">Cari Kecamatan</button>
                        </div>
                        <div class="col-12 col-md-4">
                            <button class="btn btn-outline-primary w-100" id="nearest-facility-button" type="button">Cari Faskes Terdekat</button>
                        </div>
                    </div>
                    <div class="row g-3 align-items-end mb-3">
                        <div class="col-12 col-md">
                            <h2 class="h5 mb-1" id="map-heading">Peta sebaran statistik dan fasilitas</h2>
                            <p class="text-secondary mb-0">Warna kecamatan menunjukkan jumlah tunarungu pada tahun terpilih.</p>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label" for="tahun-filter">Tahun data</label>
                            <select class="form-select" id="tahun-filter">
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                                <option value="2026" selected>2026</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-4">
                            <label class="form-label" for="jenis-filter">Jenis fasilitas</label>
                            <select class="form-select" id="jenis-filter">
                                <option value="">Semua jenis fasilitas</option>
                                <option value="Poli THT">Poli THT</option>
                                <option value="RSUD">RSUD</option>
                                <option value="SLB-B">SLB-B</option>
                                <option value="Layanan JBI">Layanan JBI</option>
                            </select>
                        </div>
                    </div>

                    <p class="small text-secondary mb-2" id="map-status" role="status" aria-live="polite">Memuat peta dan data...</p>
                    <div id="map" class="rounded border" role="application" aria-label="Peta interaktif kecamatan dan fasilitas pendukung di Kabupaten Semarang"></div>

                    <div class="mt-3">
                        <h3 class="h6">Legenda fasilitas</h3>
                        <ul class="list-inline d-flex flex-wrap gap-3 mb-0 small">
                            <li class="list-inline-item d-flex align-items-center gap-2">
                                <span class="facility-legend-icon facility-pin-tht" aria-hidden="true">THT</span> Poli THT
                            </li>
                            <li class="list-inline-item d-flex align-items-center gap-2">
                                <span class="facility-legend-icon facility-pin-rsud" aria-hidden="true">RS</span> RSUD
                            </li>
                            <li class="list-inline-item d-flex align-items-center gap-2">
                                <span class="facility-legend-icon facility-pin-slb" aria-hidden="true">SLB</span> SLB-B
                            </li>
                            <li class="list-inline-item d-flex align-items-center gap-2">
                                <span class="facility-legend-icon facility-pin-jbi" aria-hidden="true">JBI</span> Layanan JBI
                            </li>
                        </ul>
                    </div>
                </div>
        </section>

        <section class="card shadow-sm" aria-labelledby="statistics-heading">
                <div class="card-body">
                    <h2 class="h5 mb-3" id="statistics-heading">Statistik per kecamatan</h2>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Kecamatan</th>
                                    <th scope="col">Jumlah</th>
                                    <th scope="col">Ringan</th>
                                    <th scope="col">Sedang</th>
                                    <th scope="col">Berat</th>
                                    <th scope="col">ABD</th>
                                    <th scope="col">BISINDO</th>
                                </tr>
                            </thead>
                            <tbody id="statistics-table"></tbody>
                            <tfoot>
                                <tr class="table-primary fw-bold">
                                    <th scope="row">Total Akhir</th>
                                    <td id="total-tunarungu">—</td>
                                    <td id="total-ringan">—</td>
                                    <td id="total-sedang">—</td>
                                    <td id="total-berat">—</td>
                                    <td id="total-abd">—</td>
                                    <td id="total-bisindo">—</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
            const map = L.map('map').setView([-7.25, 110.42], 11);
            const mapStatus = document.getElementById('map-status');
            const yearFilter = document.getElementById('tahun-filter');
            const facilityFilter = document.getElementById('jenis-filter');
            const districtSearch = document.getElementById('district-search');
            const districtSearchButton = document.getElementById('district-search-button');
            const nearestFacilityButton = document.getElementById('nearest-facility-button');
            const districtOptions = document.getElementById('district-options');
            const statisticsTable = document.getElementById('statistics-table');
            const numberFormat = new Intl.NumberFormat('id-ID');
            const choroplethColors = ['#eff8e8', '#ccebc5', '#7bccc4', '#2b8cbe', '#084081'];
            const facilityMarkerStyles = {
                'Poli THT': { label: 'THT', className: 'facility-pin-tht' },
                'RSUD': { label: 'RS', className: 'facility-pin-rsud' },
                'SLB-B': { label: 'SLB', className: 'facility-pin-slb' },
                'Layanan JBI': { label: 'JBI', className: 'facility-pin-jbi' },
            };
            const markerLayer = L.layerGroup().addTo(map);
            const facilityMarkers = new Map();
            let legend;
            const choroplethLegendControl = L.control({ position: 'bottomright' });

            choroplethLegendControl.onAdd = () => {
                legend = L.DomUtil.create('div', 'choropleth-map-legend');
                legend.setAttribute('role', 'group');
                legend.setAttribute('aria-label', 'Legenda jumlah tunarungu');
                L.DomEvent.disableClickPropagation(legend);
                L.DomEvent.disableScrollPropagation(legend);

                return legend;
            };

            choroplethLegendControl.addTo(map);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19,
            }).addTo(map);

            let geoJsonData;
            let districtLayer;
            let activeRequest;
            let currentYearData;

            function normalizeDistrictName(name) {
                return String(name || '').trim().toLowerCase();
            }

            function getQuantileBreaks(values) {
                const sortedValues = values.slice().sort((first, second) => first - second);

                if (sortedValues.length === 0) {
                    return [];
                }

                return [0.2, 0.4, 0.6, 0.8].map((quantile) => {
                    const index = Math.max(0, Math.ceil(sortedValues.length * quantile) - 1);
                    return sortedValues[index];
                });
            }

            function colorForValue(value, breaks) {
                if (!Number.isFinite(value) || breaks.length === 0) {
                    return '#d9dee3';
                }

                const colorIndex = breaks.findIndex((limit) => value <= limit);
                return choroplethColors[colorIndex === -1 ? choroplethColors.length - 1 : colorIndex];
            }

            function updateChoroplethLegend(breaks) {
                legend.replaceChildren();

                const heading = document.createElement('strong');
                heading.className = 'd-block mb-1';
                heading.textContent = 'Jumlah tunarungu';
                legend.appendChild(heading);

                if (breaks.length === 0) {
                    const emptyMessage = document.createElement('span');
                    emptyMessage.textContent = 'Belum ada data untuk tahun ini.';
                    legend.appendChild(emptyMessage);
                    return;
                }

                const labels = [
                    `≤ ${numberFormat.format(breaks[0])}`,
                    ...breaks.slice(1).map((limit, index) => {
                        return `${numberFormat.format(breaks[index] + 1)}–${numberFormat.format(limit)}`;
                    }),
                    `> ${numberFormat.format(breaks[breaks.length - 1])}`,
                ];

                labels.forEach((label, index) => {
                    const item = document.createElement('span');
                    const swatch = document.createElement('span');
                    const text = document.createElement('span');

                    item.className = 'choropleth-legend-row';
                    swatch.className = 'choropleth-swatch';
                    swatch.style.backgroundColor = choroplethColors[index];
                    swatch.setAttribute('aria-hidden', 'true');
                    text.textContent = label;
                    item.append(swatch, text);
                    legend.appendChild(item);
                });
            }

            function createDistrictPopup(name, statistics, facilities) {
                const popup = document.createElement('div');
                const heading = document.createElement('strong');

                heading.textContent = name || 'Kecamatan tanpa nama';
                popup.appendChild(heading);

                if (statistics) {
                    const total = document.createElement('p');
                    total.className = 'mb-1';
                    total.textContent = `Jumlah tunarungu: ${numberFormat.format(statistics.jumlah_tunarungu)}`;
                    popup.appendChild(total);

                    [
                        ['Ringan', statistics.kategori_ringan],
                        ['Sedang', statistics.kategori_sedang],
                        ['Berat', statistics.kategori_berat],
                        ['ABD', statistics.pengguna_abd],
                        ['BISINDO', statistics.pengguna_bisindo],
                    ].forEach(([label, count]) => {
                        const detail = document.createElement('div');
                        detail.textContent = `${label}: ${numberFormat.format(count)}`;
                        popup.appendChild(detail);
                    });
                } else {
                    const noStatistics = document.createElement('p');
                    noStatistics.textContent = 'Belum ada data statistik untuk tahun terpilih.';
                    popup.appendChild(noStatistics);
                }

                const facilityHeading = document.createElement('strong');
                facilityHeading.className = 'd-block mt-2';
                facilityHeading.textContent = 'Fasilitas di kecamatan ini';
                popup.appendChild(facilityHeading);

                if (facilities.length === 0) {
                    const noFacilities = document.createElement('div');
                    noFacilities.textContent = 'Tidak ada fasilitas untuk jenis yang dipilih.';
                    popup.appendChild(noFacilities);

                    return popup;
                }

                const facilityList = document.createElement('ul');
                facilityList.className = 'mb-0 ps-3';
                facilities.forEach((facility) => {
                    const item = document.createElement('li');
                    item.textContent = `${facility.nama_fasilitas} (${facility.jenis})`;
                    facilityList.appendChild(item);
                });
                popup.appendChild(facilityList);

                return popup;
            }

            function isPointInRing(longitude, latitude, ring) {
                let inside = false;

                for (let currentIndex = 0, previousIndex = ring.length - 1; currentIndex < ring.length; previousIndex = currentIndex++) {
                    const current = ring[currentIndex];
                    const previous = ring[previousIndex];
                    const crossesLatitude = (current[1] > latitude) !== (previous[1] > latitude);

                    if (
                        crossesLatitude
                        && longitude < (previous[0] - current[0]) * (latitude - current[1])
                            / (previous[1] - current[1]) + current[0]
                    ) {
                        inside = !inside;
                    }
                }

                return inside;
            }

            function isPointInPolygon(longitude, latitude, rings) {
                if (rings.length === 0 || !isPointInRing(longitude, latitude, rings[0])) {
                    return false;
                }

                return !rings.slice(1).some((hole) => isPointInRing(longitude, latitude, hole));
            }

            function isPointInFeature(longitude, latitude, feature) {
                const geometry = feature.geometry;

                if (geometry.type === 'Polygon') {
                    return isPointInPolygon(longitude, latitude, geometry.coordinates);
                }

                if (geometry.type === 'MultiPolygon') {
                    return geometry.coordinates.some((polygon) => isPointInPolygon(longitude, latitude, polygon));
                }

                return false;
            }

            function getVisibleFacilities(facilities) {
                return facilities.filter((facility) => !facilityFilter.value || facility.jenis === facilityFilter.value);
            }

            function getFacilitiesInFeature(feature, facilities) {
                return getVisibleFacilities(facilities).filter((facility) => {
                    const longitude = Number(facility.longitude);
                    const latitude = Number(facility.latitude);

                    return Number.isFinite(longitude)
                        && Number.isFinite(latitude)
                        && isPointInFeature(longitude, latitude, feature);
                });
            }

            function renderDistricts(data) {
                const statisticsByName = new Map(
                    data.kecamatans.map((district) => [normalizeDistrictName(district.nama_kecamatan), district]),
                );
                const breaks = getQuantileBreaks(
                    data.kecamatans.map((district) => Number(district.jumlah_tunarungu)),
                );

                updateChoroplethLegend(breaks);

                if (districtLayer) {
                    map.removeLayer(districtLayer);
                }

                districtLayer = L.geoJSON(geoJsonData, {
                    style: (feature) => {
                        const name = feature.properties ? feature.properties.kecamatan : '';
                        const district = statisticsByName.get(normalizeDistrictName(name));

                        return {
                            color: '#334155',
                            weight: 1.5,
                            fillColor: colorForValue(district ? Number(district.jumlah_tunarungu) : NaN, breaks),
                            fillOpacity: 0.78,
                        };
                    },
                    onEachFeature: (feature, layer) => {
                        const name = feature.properties ? feature.properties.kecamatan : '';
                        const district = statisticsByName.get(normalizeDistrictName(name));
                        const facilities = getFacilitiesInFeature(feature, data.fasilitas_pendukung);

                        layer.bindPopup(createDistrictPopup(name, district, facilities));
                        layer.on({
                            mouseover: (event) => {
                                event.target.setStyle({ color: '#111827', weight: 3, fillOpacity: 0.95 });
                                event.target.bringToFront();
                            },
                            mouseout: (event) => districtLayer.resetStyle(event.target),
                        });
                    },
                }).addTo(map);

                return districtLayer.getBounds();
            }

            function createFacilityPopup(facility) {
                const popup = document.createElement('div');
                const name = document.createElement('strong');
                const type = document.createElement('p');
                const address = document.createElement('p');
                const accessibility = document.createElement('p');

                name.textContent = facility.nama_fasilitas;
                type.textContent = facility.jenis;
                address.textContent = facility.alamat;
                accessibility.textContent = facility.aksesibilitas;
                popup.append(name, type, address, accessibility);

                return popup;
            }

            function renderFacilities(facilities) {
                markerLayer.clearLayers();
                facilityMarkers.clear();

                getVisibleFacilities(facilities).forEach((facility) => {
                    const markerStyle = facilityMarkerStyles[facility.jenis];

                    if (!markerStyle || !Number.isFinite(Number(facility.latitude)) || !Number.isFinite(Number(facility.longitude))) {
                        return;
                    }

                    const icon = L.divIcon({
                        className: 'facility-marker',
                        html: `<span class="facility-pin ${markerStyle.className}" aria-hidden="true">${markerStyle.label}</span>`,
                        iconSize: [34, 34],
                        iconAnchor: [17, 17],
                    });

                    const marker = L.marker([Number(facility.latitude), Number(facility.longitude)], { icon })
                        .bindPopup(createFacilityPopup(facility))
                        .addTo(markerLayer);

                    facilityMarkers.set(facilityKey(facility), marker);
                });
            }

            function facilityKey(facility) {
                return `${facility.nama_fasilitas}|${facility.latitude}|${facility.longitude}`;
            }

            function focusDistrict() {
                const searchName = normalizeDistrictName(districtSearch.value);
                const feature = geoJsonData.features.find((item) => {
                    return normalizeDistrictName(item.properties ? item.properties.kecamatan : '') === searchName;
                });

                if (!feature || !districtLayer) {
                    mapStatus.textContent = 'Kecamatan tidak ditemukan. Pilih nama kecamatan dari daftar.';
                    return;
                }

                const layer = districtLayer.getLayers().find((item) => {
                    return normalizeDistrictName(item.feature.properties ? item.feature.properties.kecamatan : '') === searchName;
                });

                if (!layer) {
                    mapStatus.textContent = 'Poligon kecamatan tidak tersedia pada peta.';
                    return;
                }

                map.fitBounds(layer.getBounds(), { maxZoom: 13, padding: [20, 20] });
                layer.openPopup();
                mapStatus.textContent = `Peta difokuskan ke Kecamatan ${feature.properties.kecamatan}.`;
            }

            function distanceInKilometers(firstLatitude, firstLongitude, secondLatitude, secondLongitude) {
                const radians = (degrees) => degrees * Math.PI / 180;
                const latitudeDifference = radians(secondLatitude - firstLatitude);
                const longitudeDifference = radians(secondLongitude - firstLongitude);
                const haversine = Math.sin(latitudeDifference / 2) ** 2
                    + Math.cos(radians(firstLatitude))
                    * Math.cos(radians(secondLatitude))
                    * Math.sin(longitudeDifference / 2) ** 2;

                return 6371 * 2 * Math.atan2(Math.sqrt(haversine), Math.sqrt(1 - haversine));
            }

            function findNearestFacility() {
                if (!navigator.geolocation) {
                    mapStatus.textContent = 'Browser ini tidak mendukung fitur lokasi.';
                    return;
                }

                if (!currentYearData) {
                    mapStatus.textContent = 'Data fasilitas belum tersedia.';
                    return;
                }

                mapStatus.textContent = 'Meminta izin lokasi untuk mencari fasilitas terdekat...';
                navigator.geolocation.getCurrentPosition((position) => {
                    const facilities = getVisibleFacilities(currentYearData.fasilitas_pendukung)
                        .filter((facility) => Number.isFinite(Number(facility.latitude)) && Number.isFinite(Number(facility.longitude)));

                    if (facilities.length === 0) {
                        mapStatus.textContent = 'Tidak ada fasilitas untuk jenis yang sedang dipilih.';
                        return;
                    }

                    const nearest = facilities.reduce((closest, facility) => {
                        const distance = distanceInKilometers(
                            position.coords.latitude,
                            position.coords.longitude,
                            Number(facility.latitude),
                            Number(facility.longitude),
                        );

                        return !closest || distance < closest.distance
                            ? { facility, distance }
                            : closest;
                    }, null);
                    const marker = facilityMarkers.get(facilityKey(nearest.facility));

                    if (!marker) {
                        mapStatus.textContent = 'Marker fasilitas terdekat tidak tersedia.';
                        return;
                    }

                    map.setView(marker.getLatLng(), 15);
                    marker.openPopup();
                    mapStatus.textContent = `Fasilitas terdekat: ${nearest.facility.nama_fasilitas}, sekitar ${nearest.distance.toFixed(1)} km.`;
                }, (error) => {
                    const messages = {
                        1: 'Izin lokasi ditolak. Aktifkan izin lokasi untuk mencari fasilitas terdekat.',
                        2: 'Lokasi perangkat tidak dapat ditentukan. Coba lagi di area dengan sinyal GPS.',
                        3: 'Permintaan lokasi melewati batas waktu. Silakan coba lagi.',
                    };

                    mapStatus.textContent = messages[error.code] || 'Lokasi gagal diperoleh. Silakan coba lagi.';
                }, {
                    enableHighAccuracy: true,
                    maximumAge: 60000,
                    timeout: 10000,
                });
            }

            function appendCell(row, value, isHeading = false) {
                const cell = document.createElement(isHeading ? 'th' : 'td');

                if (isHeading) {
                    cell.scope = 'row';
                }

                cell.textContent = typeof value === 'number' ? numberFormat.format(value) : value;
                row.appendChild(cell);
            }

            function renderStatistics(data) {
                const summary = data.summary;
                document.getElementById('summary-year').textContent = data.tahun;
                document.getElementById('stat-total').textContent = numberFormat.format(summary.total_tunarungu);
                document.getElementById('stat-ringan').textContent = numberFormat.format(summary.total_ringan);
                document.getElementById('stat-sedang').textContent = numberFormat.format(summary.total_sedang);
                document.getElementById('stat-berat').textContent = numberFormat.format(summary.total_berat);
                document.getElementById('stat-abd').textContent = numberFormat.format(summary.total_abd);
                document.getElementById('stat-bisindo').textContent = numberFormat.format(summary.total_bisindo);
                document.getElementById('stat-facilities').textContent = numberFormat.format(summary.total_fasilitas);
                document.getElementById('stat-districts').textContent = numberFormat.format(data.kecamatans.length);
                statisticsTable.replaceChildren();

                data.kecamatans.forEach((district) => {
                    const row = document.createElement('tr');

                    appendCell(row, district.nama_kecamatan, true);
                    appendCell(row, Number(district.jumlah_tunarungu));
                    appendCell(row, Number(district.kategori_ringan));
                    appendCell(row, Number(district.kategori_sedang));
                    appendCell(row, Number(district.kategori_berat));
                    appendCell(row, Number(district.pengguna_abd));
                    appendCell(row, Number(district.pengguna_bisindo));
                    statisticsTable.appendChild(row);
                });

                document.getElementById('total-tunarungu').textContent = numberFormat.format(summary.total_tunarungu);
                document.getElementById('total-ringan').textContent = numberFormat.format(summary.total_ringan);
                document.getElementById('total-sedang').textContent = numberFormat.format(summary.total_sedang);
                document.getElementById('total-berat').textContent = numberFormat.format(summary.total_berat);
                document.getElementById('total-abd').textContent = numberFormat.format(summary.total_abd);
                document.getElementById('total-bisindo').textContent = numberFormat.format(summary.total_bisindo);
            }

            function renderData(data, fitMapToPolygons = false) {
                currentYearData = data;
                const bounds = renderDistricts(data);

                renderFacilities(data.fasilitas_pendukung);
                renderStatistics(data);

                if (fitMapToPolygons && bounds.isValid()) {
                    map.fitBounds(bounds, { padding: [20, 20] });
                }

                mapStatus.textContent = `${data.kecamatans.length} kecamatan dan ${data.fasilitas_pendukung.length} fasilitas tersedia untuk tahun ${data.tahun}.`;
            }

            async function loadYearData(fitMapToPolygons = false) {
                if (!geoJsonData) {
                    return;
                }

                if (activeRequest) {
                    activeRequest.abort();
                }

                activeRequest = new AbortController();
                const request = activeRequest;
                mapStatus.textContent = `Memuat data tahun ${yearFilter.value}...`;

                try {
                    const response = await fetch(`/api/data-peta?tahun=${encodeURIComponent(yearFilter.value)}`, {
                        headers: { Accept: 'application/json' },
                        signal: request.signal,
                    });

                    if (!response.ok) {
                        throw new Error(`Permintaan data tahun ${yearFilter.value} gagal (${response.status}).`);
                    }

                    const data = await response.json();

                    if (request !== activeRequest) {
                        return;
                    }

                    renderData(data, fitMapToPolygons);
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error(error);
                    mapStatus.textContent = 'Data statistik gagal dimuat. Periksa koneksi lalu pilih ulang tahun.';
                }
            }

            async function initializeMap() {
                try {
                    const response = await fetch('/geojson/kecamatan.geojson', {
                        headers: { Accept: 'application/geo+json, application/json' },
                    });

                    if (!response.ok) {
                        throw new Error(`GeoJSON kecamatan gagal dimuat (${response.status}).`);
                    }

                    geoJsonData = await response.json();
                    districtOptions.replaceChildren();
                    geoJsonData.features.forEach((feature) => {
                        const option = document.createElement('option');
                        option.value = feature.properties.kecamatan;
                        districtOptions.appendChild(option);
                    });
                    renderData({
                        tahun: Number(yearFilter.value),
                        kecamatans: [],
                        fasilitas_pendukung: [],
                        summary: {
                            total_tunarungu: 0,
                            total_ringan: 0,
                            total_sedang: 0,
                            total_berat: 0,
                            total_abd: 0,
                            total_bisindo: 0,
                            total_fasilitas: 0,
                        },
                    }, true);
                    yearFilter.addEventListener('change', () => loadYearData());
                    facilityFilter.addEventListener('change', () => {
                        if (currentYearData) {
                            renderData(currentYearData);
                        }
                    });
                    districtSearchButton.addEventListener('click', focusDistrict);
                    districtSearch.addEventListener('keydown', (event) => {
                        if (event.key === 'Enter') {
                            event.preventDefault();
                            focusDistrict();
                        }
                    });
                    nearestFacilityButton.addEventListener('click', findNearestFacility);
                    await loadYearData(true);
                } catch (error) {
                    console.error(error);
                    mapStatus.textContent = 'Peta kecamatan gagal dimuat. Periksa berkas GeoJSON dan muat ulang halaman.';
                }
            }

            initializeMap();
    </script>
@endpush
