@extends('layouts.app')

@section('title', 'Dashboard Statistik Leptospirosis - Semarang Raya')

@section('content')
    <main class="container py-4">
        <div class="mb-4">
            <h1 class="h2">Dashboard Statistik</h1>
            <p class="text-secondary mb-0">Tren kasus, perbandingan kecamatan, dan fatalitas leptospirosis 2024–2026.</p>
        </div>

        <div class="alert alert-info" role="note">
            Angka kasus dan kepadatan penduduk merupakan simulasi, bukan laporan surveilans resmi. Data layanan fasilitas dan titik risiko memerlukan verifikasi instansi terkait.
        </div>

        <div class="row g-3">
            <section class="col-12" aria-labelledby="trend-heading">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h2 class="h5" id="trend-heading">Tren kasus leptospirosis 2024–2026</h2>
                        <div class="chart-container" style="height: 320px">
                            <canvas id="trend-chart" role="img" aria-label="Grafik tren kasus leptospirosis dari 2024 sampai 2026"></canvas>
                        </div>
                    </div>
                </div>
            </section>

            <section class="col-12 col-xl-8" aria-labelledby="district-heading">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                            <h2 class="h5 mb-0" id="district-heading">Kasus per kecamatan</h2>
                            <div>
                                <label class="form-label visually-hidden" for="statistics-year">Tahun kasus leptospirosis</label>
                                <select class="form-select form-select-sm" id="statistics-year">
                                    <option value="2024">2024</option>
                                    <option value="2025">2025</option>
                                    <option value="2026" selected>2026</option>
                                </select>
                            </div>
                        </div>
                        <div class="chart-container" style="height: 640px">
                            <canvas id="district-chart" role="img" aria-label="Grafik batang kasus leptospirosis per kecamatan"></canvas>
                        </div>
                    </div>
                </div>
            </section>

            <section class="col-12 col-xl-4" aria-labelledby="communication-heading">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h2 class="h5" id="communication-heading">Luaran kasus</h2>
                        <p class="small text-secondary">Kasus meninggal dan kasus lainnya pada tahun terpilih.</p>
                        <div class="chart-container" style="height: 360px">
                            <canvas id="communication-chart" role="img" aria-label="Grafik luaran kasus meninggal dan tidak meninggal"></canvas>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <p class="small text-secondary mt-3" id="statistics-status" role="status" aria-live="polite">Memuat statistik...</p>
    </main>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>
    <script>
        const statisticsYears = [2024, 2025, 2026];
        const statisticsStatus = document.getElementById('statistics-status');
        const statisticsYear = document.getElementById('statistics-year');
        const apiUrl = @json(route('api.data-peta'));
        const numberFormat = new Intl.NumberFormat('id-ID');
        const statisticsData = new Map();
        let trendChart;
        let districtChart;
        let communicationChart;

        async function fetchStatistics() {
            const responses = await Promise.all(statisticsYears.map((year) => {
                return fetch(`${apiUrl}?tahun=${year}`, {
                    headers: { Accept: 'application/json' },
                });
            }));

            const failedResponse = responses.find((response) => !response.ok);
            if (failedResponse) {
                throw new Error(`Permintaan statistik gagal (${failedResponse.status}).`);
            }

            const data = await Promise.all(responses.map((response) => response.json()));
            data.forEach((yearData) => statisticsData.set(Number(yearData.tahun), yearData));
        }

        function renderCharts() {
            const selectedData = statisticsData.get(Number(statisticsYear.value));

            if (!selectedData) {
                return;
            }

            const yearTotals = statisticsYears.map((year) => statisticsData.get(year).rekapitulasi.total_kasus);

            if (!trendChart) {
                trendChart = new Chart(document.getElementById('trend-chart'), {
                    type: 'line',
                    data: {
                        labels: statisticsYears,
                        datasets: [{
                            label: 'Kasus leptospirosis',
                            data: yearTotals,
                            borderColor: '#087e8b',
                            backgroundColor: 'rgba(8, 126, 139, 0.15)',
                            fill: true,
                            tension: 0.25,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } },
                    },
                });
            } else {
                trendChart.data.datasets[0].data = yearTotals;
                trendChart.update();
            }

            const districts = selectedData.kasus_per_kecamatan;
            districtChart.data.labels = districts.map((district) => district.nama_kecamatan);
            districtChart.data.datasets[0].data = districts.map((district) => district.jumlah_kasus);
            districtChart.update();

            communicationChart.data.datasets[0].data = [
                selectedData.rekapitulasi.total_meninggal,
                selectedData.rekapitulasi.total_kasus - selectedData.rekapitulasi.total_meninggal,
            ];
            communicationChart.update();
        }

        function createComparisonCharts() {
            districtChart = new Chart(document.getElementById('district-chart'), {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Jumlah kasus',
                        data: [],
                        backgroundColor: '#2b8cbe',
                    }],
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { x: { beginAtZero: true } },
                },
            });

            communicationChart = new Chart(document.getElementById('communication-chart'), {
                type: 'doughnut',
                data: {
                    labels: ['Meninggal', 'Tidak meninggal'],
                    datasets: [{
                        data: [],
                        backgroundColor: ['#c2413b', '#0f9f88'],
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: (context) => `${context.label}: ${numberFormat.format(context.raw)}`,
                            },
                        },
                    },
                },
            });
        }

        statisticsYear.addEventListener('change', renderCharts);

        async function initializeStatistics() {
            try {
                await fetchStatistics();
                createComparisonCharts();
                renderCharts();
                statisticsStatus.textContent = 'Statistik simulasi leptospirosis 2024–2026 berhasil dimuat.';
            } catch (error) {
                console.error(error);
                statisticsStatus.textContent = 'Statistik gagal dimuat. Periksa koneksi lalu muat ulang halaman.';
            }
        }

        initializeStatistics();
    </script>
@endpush
