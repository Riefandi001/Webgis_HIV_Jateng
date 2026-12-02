@extends('layouts.admin')

@section('title', 'Dashboard HIV · Admin Jawa Tengah')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <p class="text-uppercase text-success fw-semibold small mb-1">Pengelolaan surveilans</p>
            <h1 class="h2 mb-1">Dashboard HIV Jawa Tengah</h1>
            <p class="text-secondary mb-0">Kelola pemeriksaan HIV dan temuan ODHIV baru tahun 2024–2026.</p>
        </div>
        <a class="btn btn-success" href="{{ route('admin.hiv.create') }}">Tambah Data</a>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="row g-3 mb-4" aria-label="Ringkasan tahunan">
        @foreach ($annualSummaries as $year => $summary)
            <div class="col-12 col-md-4">
                <article class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h2 class="h6 text-secondary">Tahun {{ $year }}</h2>
                        <p class="mb-1"><span class="fw-semibold">{{ number_format($summary['total_tes_hiv'], 0, ',', '.') }}</span> tes HIV</p>
                        <p class="mb-0"><span class="fw-semibold">{{ number_format($summary['total_odhiv_baru'], 0, ',', '.') }}</span> ODHIV baru</p>
                    </div>
                </article>
            </div>
        @endforeach
    </section>

    <section class="card border-0 shadow-sm">
        <div class="card-body p-3 p-lg-4">
            <div class="d-flex flex-column flex-xl-row justify-content-between gap-3 mb-4">
                <div>
                    <h2 class="h4 mb-1">Data Kabupaten/Kota</h2>
                    <p class="text-secondary mb-0">Positivity rate dihitung otomatis dari jumlah ODHIV baru dan jumlah tes.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-success" href="{{ route('admin.hiv.export', ['tahun' => $selectedYear]) }}">Unduh CSV</a>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.hiv.template') }}">Unduh Template CSV</a>
                    <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#uploadCsvModal">Upload CSV</button>
                </div>
            </div>

            <form class="row g-3 align-items-end mb-4" method="GET" action="{{ route('admin.hiv.index') }}">
                <div class="col-12 col-sm-4 col-lg-3">
                    <label class="form-label" for="year-filter">Filter tahun</label>
                    <select class="form-select" id="year-filter" name="tahun">
                        <option value="semua" @selected($selectedYear === 'semua')>Semua Tahun</option>
                        @foreach (['2024', '2025', '2026'] as $year)
                            <option value="{{ $year }}" @selected($selectedYear === $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-8 col-lg-6">
                    <label class="form-label" for="district-search">Cari Kabupaten/Kota</label>
                    <input class="form-control" id="district-search" name="q" type="search" value="{{ $search }}" placeholder="Nama atau kode wilayah">
                </div>
                <div class="col-12 col-lg-3 d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Terapkan Filter</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.hiv.index') }}">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Kode Wilayah</th>
                            <th scope="col">Kabupaten/Kota</th>
                            <th scope="col">Tahun</th>
                            <th scope="col">Periode</th>
                            <th scope="col" class="text-end">Jumlah Tes HIV</th>
                            <th scope="col" class="text-end">ODHIV Baru</th>
                            <th scope="col" class="text-end">Positivity Rate (%)</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cases as $case)
                            <tr>
                                <td>{{ $case->kode_wilayah }}</td>
                                <td>{{ $case->kab_kota }}</td>
                                <td>{{ $case->tahun }}</td>
                                <td>{{ $case->periode }}</td>
                                <td class="text-end">{{ number_format($case->jumlah_tes_hiv, 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($case->odhiv_baru, 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format((float) $case->positivity_rate, 2, ',', '.') }}</td>
                                <td class="text-end text-nowrap">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.hiv.edit', $case) }}">Edit</a>
                                    <form class="d-inline" method="POST" action="{{ route('admin.hiv.destroy', $case) }}" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center text-secondary py-4" colspan="8">Tidak ada data untuk filter yang dipilih.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $cases->links('pagination::bootstrap-5') }}
        </div>
    </section>

    <div class="modal fade" id="uploadCsvModal" tabindex="-1" aria-labelledby="uploadCsvModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.hiv.import') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="uploadCsvModalLabel">Upload Data CSV</h2>
                        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-secondary small">Unggah file berformat CSV dengan kolom sesuai template. Data dengan kode wilayah dan tahun yang sama akan diperbarui.</p>
                        <label class="form-label" for="csv-file">File CSV</label>
                        <input class="form-control @error('csv_file') is-invalid @enderror" id="csv-file" name="csv_file" type="file" accept=".csv,text/csv" required>
                        @error('csv_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-primary" type="submit">Impor CSV</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if ($errors->has('csv_file'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('uploadCsvModal')).show();
            });
        </script>
    @endif
@endpush
