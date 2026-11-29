<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Peta WebGIS Tunarungu</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <style>
            #map {
                height: min(65vh, 620px);
                min-height: 380px;
            }
        </style>
    </head>
    <body class="bg-light">
        <header class="bg-primary text-white py-4">
            <div class="container">
                <h1 class="h3 mb-1">Peta WebGIS Penyandang Tunarungu</h1>
                <p class="mb-0">Statistik kecamatan dan fasilitas pendukung di Kota Bandung</p>
            </div>
        </header>

        <main class="container py-4">
            <section class="card shadow-sm mb-4" aria-labelledby="map-heading">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                        <div>
                            <h2 class="h5 mb-1" id="map-heading">Peta fasilitas pendukung</h2>
                            <p class="text-secondary mb-0">Pilih tahun untuk melihat statistik kecamatan.</p>
                        </div>
                        <div>
                            <label for="tahun" class="form-label mb-1">Tahun data</label>
                            <select class="form-select" id="tahun" aria-label="Pilih tahun data">
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                                <option value="2026" selected>2026</option>
                            </select>
                        </div>
                    </div>
                    <div id="map" class="rounded" role="application" aria-label="Peta fasilitas pendukung di Kota Bandung"></div>
                    <p class="small text-secondary mt-2 mb-0" id="status" role="status" aria-live="polite"></p>
                </div>
            </section>

            <section class="card shadow-sm" aria-labelledby="statistics-heading">
                <div class="card-body">
                    <h2 class="h5 mb-3" id="statistics-heading">Statistik tunarungu per kecamatan</h2>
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
                            <tbody id="statistics"></tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>

        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            const map = L.map('map').setView([-6.9175, 107.6191], 12);
            const markerLayer = L.layerGroup().addTo(map);
            const yearSelect = document.getElementById('tahun');
            const status = document.getElementById('status');
            const statistics = document.getElementById('statistics');

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19,
            }).addTo(map);

            function appendCell(row, value, header = false) {
                const cell = document.createElement(header ? 'th' : 'td');

                if (header) {
                    cell.scope = 'row';
                }

                cell.textContent = value;
                row.appendChild(cell);
            }

            function createFacilityPopup(facility) {
                const popup = document.createElement('div');
                const name = document.createElement('strong');
                const type = document.createElement('div');
                const address = document.createElement('div');
                const accessibility = document.createElement('div');

                name.textContent = facility.nama_fasilitas;
                type.textContent = facility.jenis;
                address.textContent = facility.alamat;
                accessibility.textContent = facility.aksesibilitas;
                popup.append(name, type, address, accessibility);

                return popup;
            }

            async function loadMapData() {
                status.textContent = 'Memuat data peta...';

                try {
                    const response = await fetch(`/api/data-peta?tahun=${encodeURIComponent(yearSelect.value)}`, {
                        headers: { Accept: 'application/json' },
                    });

                    if (!response.ok) {
                        throw new Error('Permintaan data peta gagal.');
                    }

                    const data = await response.json();
                    markerLayer.clearLayers();
                    statistics.replaceChildren();

                    data.fasilitas_pendukung.forEach((facility) => {
                        L.marker([facility.latitude, facility.longitude])
                            .bindPopup(createFacilityPopup(facility))
                            .addTo(markerLayer);
                    });

                    data.kecamatans.forEach((kecamatan) => {
                        const row = document.createElement('tr');

                        appendCell(row, kecamatan.nama_kecamatan, true);
                        appendCell(row, kecamatan.jumlah_tunarungu);
                        appendCell(row, kecamatan.kategori_ringan);
                        appendCell(row, kecamatan.kategori_sedang);
                        appendCell(row, kecamatan.kategori_berat);
                        appendCell(row, kecamatan.pengguna_abd);
                        appendCell(row, kecamatan.pengguna_bisindo);
                        statistics.appendChild(row);
                    });

                    status.textContent = `${data.kecamatans.length} kecamatan dan ${data.fasilitas_pendukung.length} fasilitas ditampilkan untuk tahun ${data.tahun}.`;
                } catch {
                    status.textContent = 'Data peta gagal dimuat. Silakan coba lagi.';
                }
            }

            yearSelect.addEventListener('change', loadMapData);
            loadMapData();
        </script>
    </body>
</html>
