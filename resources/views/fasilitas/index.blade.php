@extends('layouts.app')

@section('title', 'Faskes Rujukan Leptospirosis - Semarang Raya')

@section('content')
    <main class="container py-4">
        <div class="mb-4">
            <h1 class="h2">Faskes Rujukan Leptospirosis</h1>
            <p class="text-secondary mb-0">Cari rumah sakit dan puskesmas di Kota dan Kabupaten Semarang.</p>
        </div>

        <div class="alert alert-info" role="note">
            Direktori dan koordinat merupakan data referensi. Pastikan jenis layanan dan ketersediaan penanganan leptospirosis langsung kepada faskes.
        </div>

        <section class="card shadow-sm mb-4" aria-label="Pencarian fasilitas">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-8">
                        <label class="form-label" for="facility-search">Cari nama, kecamatan, atau alamat</label>
                        <input class="form-control" id="facility-search" type="search" placeholder="Contoh: Ungaran, Ambarawa">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label" for="facility-type">Jenis fasilitas</label>
                        <select class="form-select" id="facility-type">
                            <option value="">Semua jenis</option>
                            <option value="RSUP">RSUP</option>
                            <option value="RSUD">RSUD</option>
                            <option value="Puskesmas Rawat Inap">Puskesmas Rawat Inap</option>
                            <option value="Puskesmas Non-Rawat Inap">Puskesmas Non-Rawat Inap</option>
                        </select>
                    </div>
                </div>
            </div>
        </section>

        <p class="small text-secondary" id="facility-count" role="status" aria-live="polite"></p>
        <div class="row g-3" id="facility-list">
            @forelse ($faskesRujukan as $faskes)
                <article class="col-12 col-md-6 col-xl-4 facility-card" data-facility-card data-kind="{{ $faskes->jenis }}">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between gap-2 mb-2">
                                <h2 class="h5 mb-0">{{ $faskes->nama_faskes }}</h2>
                                <span class="badge text-bg-primary align-self-start">{{ $faskes->jenis }}</span>
                            </div>
                            <p class="small text-secondary mb-1">{{ $faskes->kecamatan }}, {{ $faskes->kab_kota }}</p>
                            <p class="mb-2">{{ $faskes->alamat }}</p>
                            <p class="small text-secondary flex-grow-1">{{ implode(', ', $faskes->layanan_leptospirosis) }}</p>
                            <a class="btn btn-outline-primary mt-2" href="https://www.google.com/maps/dir/?api=1&amp;destination={{ $faskes->latitude }},{{ $faskes->longitude }}" target="_blank" rel="noopener noreferrer">
                                Buka Rute Google Maps
                                <span class="visually-hidden">untuk {{ $faskes->nama_faskes }}</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-12">
                    <p class="alert alert-secondary">Belum ada data fasilitas.</p>
                </div>
            @endforelse
        </div>
        <p class="alert alert-secondary mt-3 d-none" id="facility-empty">Tidak ada fasilitas yang sesuai dengan pencarian.</p>
    </main>
@endsection

@push('scripts')
    <script>
        const facilitySearch = document.getElementById('facility-search');
        const facilityType = document.getElementById('facility-type');
        const facilityCards = Array.from(document.querySelectorAll('[data-facility-card]'));
        const facilityCount = document.getElementById('facility-count');
        const facilityEmpty = document.getElementById('facility-empty');

        function filterFacilities() {
            const query = facilitySearch.value.trim().toLocaleLowerCase('id-ID');
            let visibleCount = 0;

            facilityCards.forEach((card) => {
                const matchesQuery = card.textContent.toLocaleLowerCase('id-ID').includes(query);
                const matchesType = !facilityType.value || card.dataset.kind === facilityType.value;
                const isVisible = matchesQuery && matchesType;

                card.classList.toggle('d-none', !isVisible);
                visibleCount += Number(isVisible);
            });

            facilityCount.textContent = `${numberFormat.format(visibleCount)} fasilitas ditampilkan.`;
            facilityEmpty.classList.toggle('d-none', facilityCards.length === 0 || visibleCount > 0);
        }

        const numberFormat = new Intl.NumberFormat('id-ID');
        facilitySearch.addEventListener('input', filterFacilities);
        facilityType.addEventListener('change', filterFacilities);
        filterFacilities();
    </script>
@endpush
