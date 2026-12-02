@extends('layouts.hiv-jateng')

@section('title', 'Analisis & Perbandingan HIV Jawa Tengah (2024–2026)')

@section('content')
    <div class="container">
        <header class="mb-4">
            <p class="text-uppercase fw-semibold small mb-2 text-success">Analisis surveilans · Jawa Tengah</p>
            <h1 class="hiv-title display-6 mb-2">Analisis &amp; Perbandingan</h1>
            <p class="hiv-subtitle mb-0">Bandingkan temuan ODHIV baru antarwilayah sepanjang 2024–2026.</p>
        </header>

        <section class="hiv-card card mb-4" aria-labelledby="region-comparison-chart-title">
            <div class="card-body p-3 p-lg-4">
                <h2 class="h4 mb-1" id="region-comparison-chart-title">Bandingkan 2 Kabupaten/Kota</h2>
                <p class="text-secondary">Pilih dua wilayah untuk membandingkan jumlah ODHIV baru pada tiga tahun surveilans.</p>
                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-5">
                        <label class="form-label" for="compare-region-one">Wilayah pertama</label>
                        <select class="form-select" id="compare-region-one">
                            <option value="">Pilih wilayah</option>
                            @foreach ($chartRegions as $region)
                                <option value="{{ $region['kode_wilayah'] }}">{{ $region['kab_kota'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-5">
                        <label class="form-label" for="compare-region-two">Wilayah kedua</label>
                        <select class="form-select" id="compare-region-two">
                            <option value="">Pilih wilayah</option>
                            @foreach ($chartRegions as $region)
                                <option value="{{ $region['kode_wilayah'] }}">{{ $region['kab_kota'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <p class="col-12 small text-secondary mb-0" id="comparison-chart-status" role="status">Pilih dua wilayah yang berbeda untuk melihat perbandingan.</p>
                </div>
                <div class="analysis-chart">
                    <canvas id="region-comparison-chart" role="img" aria-label="Diagram batang perbandingan ODHIV baru dua wilayah pada tahun 2024 sampai 2026"></canvas>
                </div>
            </div>
        </section>

        <section class="hiv-card card" aria-labelledby="comparison-table-title">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-3">
                    <div>
                        <h2 class="h4 mb-1" id="comparison-table-title">Perbandingan 35 Kabupaten/Kota</h2>
                        <p class="text-secondary mb-0">Perubahan persen menunjukkan tren keseluruhan dari 2024 ke 2026; positivity rate menampilkan nilai 2026.</p>
                    </div>
                    <a class="btn btn-outline-success align-self-lg-start" href="{{ route('analisis.export', array_filter(['q' => $search])) }}">Unduh CSV Perbandingan</a>
                </div>

                <form class="row g-3 align-items-end mb-3" method="GET" action="{{ route('analisis.index') }}">
                    <div class="col-12 col-md-8 col-lg-6">
                        <label class="form-label" for="analysis-search">Cari Kabupaten/Kota</label>
                        <input class="form-control" id="analysis-search" name="q" type="search" value="{{ $search }}" placeholder="Nama atau kode wilayah">
                    </div>
                    <div class="col-12 col-md-4 col-lg-6 d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Cari</button>
                        <a class="btn btn-outline-secondary" href="{{ route('analisis.index') }}">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Kode Wilayah</th>
                                <th scope="col">Kabupaten/Kota</th>
                                <th scope="col" class="text-end">ODHIV Baru 2024</th>
                                <th scope="col" class="text-end">ODHIV Baru 2025</th>
                                <th scope="col" class="text-end">Perubahan 2024–2026 (%)</th>
                                <th scope="col" class="text-end">ODHIV Baru 2026</th>
                                <th scope="col" class="text-end">Positivity Rate 2026 (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $row)
                                <tr>
                                    <td>{{ $row['kode_wilayah'] }}</td>
                                    <td>{{ $row['kab_kota'] }}</td>
                                    <td class="text-end">{{ $row['tahun']['2024']['odhiv_baru'] ?? '—' }}</td>
                                    <td class="text-end">{{ $row['tahun']['2025']['odhiv_baru'] ?? '—' }}</td>
                                    <td class="text-end">
                                        @if ($row['perubahan_2024_2026_persen'] === null)
                                            —
                                        @else
                                            {{ $row['perubahan_2024_2026_persen'] > 0 ? '+' : '' }}{{ number_format($row['perubahan_2024_2026_persen'], 2, ',', '.') }}%
                                        @endif
                                    </td>
                                    <td class="text-end">{{ $row['tahun']['2026']['odhiv_baru'] ?? '—' }}</td>
                                    <td class="text-end">
                                        {{ $row['tahun']['2026']['positivity_rate'] === null ? '—' : number_format($row['tahun']['2026']['positivity_rate'], 2, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-center text-secondary py-4" colspan="7">Tidak ada Kabupaten/Kota yang cocok dengan pencarian.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const regions = {{ Illuminate\Support\Js::from($chartRegions) }};
            const byCode = new Map(regions.map((region) => [region.kode_wilayah, region]));
            const years = ['2024', '2025', '2026'];
            const first = document.getElementById('compare-region-one');
            const second = document.getElementById('compare-region-two');
            const status = document.getElementById('comparison-chart-status');
            const chart = new Chart(document.getElementById('region-comparison-chart'), {
                type: 'bar',
                data: { labels: years, datasets: [] },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true } }
                }
            });

            const updateComparison = () => {
                const firstRegion = byCode.get(first.value);
                const secondRegion = byCode.get(second.value);

                if (!firstRegion || !secondRegion) {
                    chart.data.datasets = [];
                    chart.update();
                    status.textContent = 'Pilih dua wilayah yang berbeda untuk melihat perbandingan.';

                    return;
                }

                if (firstRegion.kode_wilayah === secondRegion.kode_wilayah) {
                    chart.data.datasets = [];
                    chart.update();
                    status.textContent = 'Pilih dua wilayah yang berbeda.';

                    return;
                }

                chart.data.datasets = [firstRegion, secondRegion].map((region, index) => ({
                    label: region.kab_kota,
                    data: years.map((year) => region.tahun[year].odhiv_baru),
                    backgroundColor: index === 0 ? '#2563eb' : '#f97316'
                }));
                chart.update();
                status.textContent = `Membandingkan ${firstRegion.kab_kota} dengan ${secondRegion.kab_kota}.`;
            };

            first.addEventListener('change', updateComparison);
            second.addEventListener('change', updateComparison);
        })();
    </script>
@endpush
