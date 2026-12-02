@extends('layouts.hiv-jateng')

@section('title', 'Profil 35 Wilayah · HIV Jawa Tengah')

@section('content')
    <div class="container">
        <header class="mb-4">
            <p class="text-uppercase fw-semibold small mb-2 text-success">Profil kabupaten/kota</p>
            <h1 class="hiv-title display-6 mb-2">Profil 35 Wilayah</h1>
            <p class="hiv-subtitle mb-0">Telusuri tren ODHIV baru dan perbandingan indikator tiap Kabupaten/Kota.</p>
        </header>

        @if ($detail !== null)
            <section class="hiv-card card mb-4" aria-labelledby="region-detail-title">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
                        <div>
                            <p class="text-uppercase fw-semibold small text-success mb-1">Detail wilayah · {{ $detail['kode_wilayah'] }}</p>
                            <h2 class="h3 mb-1" id="region-detail-title">{{ $detail['kab_kota'] }}</h2>
                            <p class="text-secondary mb-0">Peringkat dan rata-rata dibandingkan pada data tahun 2026.</p>
                        </div>
                        <a class="btn btn-outline-secondary align-self-md-start" href="{{ route('wilayah.index', array_filter(['q' => $search, 'jenis' => $selectedType !== 'semua' ? $selectedType : null])) }}">Tutup Detail</a>
                    </div>

                    @php
                        $detailOdhiv2026 = $detail['tahun']['2026']['odhiv_baru'];
                        $averageOdhiv2026 = $provinceAverages['2026']['odhiv_baru'];
                    @endphp

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <article class="card h-100 border">
                                <div class="card-body">
                                    <p class="small text-secondary mb-1">ODHIV Baru 2026</p>
                                    <p class="h4 mb-0">{{ $detailOdhiv2026 === null ? '—' : number_format($detailOdhiv2026, 0, ',', '.') }}</p>
                                </div>
                            </article>
                        </div>
                        <div class="col-12 col-md-4">
                            <article class="card h-100 border">
                                <div class="card-body">
                                    <p class="small text-secondary mb-1">Rata-rata per Wilayah 2026</p>
                                    <p class="h4 mb-0">{{ $averageOdhiv2026 === null ? '—' : number_format($averageOdhiv2026, 2, ',', '.') }}</p>
                                    <p class="small text-secondary mb-0">Berdasarkan {{ $provinceAverages['2026']['recorded_regions'] }} wilayah dengan data</p>
                                </div>
                            </article>
                        </div>
                        <div class="col-12 col-md-4">
                            <article class="card h-100 border">
                                <div class="card-body">
                                    <p class="small text-secondary mb-1">Peringkat ODHIV Baru 2026</p>
                                    <p class="h4 mb-0">{{ $detailRank === null ? '—' : $detailRank.' dari '.$provinceAverages['2026']['recorded_regions'] }}</p>
                                </div>
                            </article>
                        </div>
                    </div>

                    <h3 class="h5">Tren ODHIV Baru 2024–2026</h3>
                    <div class="analysis-chart">
                        <canvas id="region-trend-chart" role="img" aria-label="Diagram tren ODHIV baru dan rata-rata per wilayah tahun 2024 sampai 2026"></canvas>
                    </div>

                    <div class="table-responsive mt-4">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Tahun</th>
                                    <th scope="col" class="text-end">ODHIV Baru</th>
                                    <th scope="col" class="text-end">Rata-rata per Wilayah</th>
                                    <th scope="col" class="text-end">Positivity Rate (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (['2024', '2025', '2026'] as $year)
                                    <tr>
                                        <th scope="row">{{ $year }}</th>
                                        <td class="text-end">{{ $detail['tahun'][$year]['odhiv_baru'] ?? '—' }}</td>
                                        <td class="text-end">{{ $provinceAverages[$year]['odhiv_baru'] === null ? '—' : number_format($provinceAverages[$year]['odhiv_baru'], 2, ',', '.') }}</td>
                                        <td class="text-end">{{ $detail['tahun'][$year]['positivity_rate'] === null ? '—' : number_format($detail['tahun'][$year]['positivity_rate'], 2, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        @endif

        <section class="hiv-card card" aria-labelledby="region-list-title">
            <div class="card-body p-3 p-lg-4">
                <h2 class="h4 mb-3" id="region-list-title">Daftar Kabupaten/Kota</h2>
                <form class="row g-3 align-items-end mb-4" method="GET" action="{{ route('wilayah.index') }}">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="region-search">Cari wilayah</label>
                        <input class="form-control" id="region-search" name="q" type="search" value="{{ $search }}" placeholder="Nama atau kode wilayah">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label" for="region-type">Jenis wilayah</label>
                        <select class="form-select" id="region-type" name="jenis">
                            <option value="semua" @selected($selectedType === 'semua')>Semua jenis</option>
                            <option value="kabupaten" @selected($selectedType === 'kabupaten')>Kabupaten</option>
                            <option value="kota" @selected($selectedType === 'kota')>Kota</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Terapkan</button>
                        <a class="btn btn-outline-secondary" href="{{ route('wilayah.index') }}">Reset</a>
                    </div>
                </form>

                <div class="row g-3">
                    @forelse ($regions as $region)
                        <div class="col-12 col-sm-6 col-xl-4">
                            <a class="region-card card h-100 text-decoration-none text-reset" href="{{ route('wilayah.index', ['kode' => $region['kode_wilayah']]) }}">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between gap-2 mb-2">
                                        <span class="badge text-bg-light">{{ $region['kode_wilayah'] }}</span>
                                        <span class="badge text-bg-success">{{ str_starts_with($region['kab_kota'], 'Kota ') ? 'Kota' : 'Kabupaten' }}</span>
                                    </div>
                                    <h3 class="h5">{{ $region['kab_kota'] }}</h3>
                                    <p class="small text-secondary mb-0">ODHIV baru 2026: {{ $region['tahun']['2026']['odhiv_baru'] ?? 'Belum tersedia' }}</p>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-center text-secondary py-4 mb-0">Tidak ada wilayah yang cocok dengan filter.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    @if ($detail !== null)
        <script>
            (() => {
                const detail = {{ Illuminate\Support\Js::from($detail) }};
                const averages = {{ Illuminate\Support\Js::from($provinceAverages) }};
                const years = ['2024', '2025', '2026'];

                new Chart(document.getElementById('region-trend-chart'), {
                    type: 'bar',
                    data: {
                        labels: years,
                        datasets: [
                            {
                                label: `${detail.kab_kota} · ODHIV Baru`,
                                data: years.map((year) => detail.tahun[year].odhiv_baru),
                                backgroundColor: '#dc2626'
                            },
                            {
                                type: 'line',
                                label: 'Rata-rata per wilayah Jawa Tengah',
                                data: years.map((year) => averages[year].odhiv_baru),
                                borderColor: '#1e293b',
                                backgroundColor: '#1e293b',
                                tension: 0.2
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } }
                    }
                });
            })();
        </script>
    @endif
@endpush
