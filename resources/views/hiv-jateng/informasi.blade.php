@extends('layouts.hiv-jateng')

@section('title', 'Informasi Surveilans HIV Jawa Tengah')

@section('content')
    <div class="container">
        <header class="mb-4">
            <p class="text-uppercase fw-semibold small mb-2 text-success">Tentang data</p>
            <h1 class="hiv-title display-6 mb-2">Informasi Surveilans</h1>
            <p class="hiv-subtitle mb-0">Pengertian indikator, sumber data, metodologi, dan gambaran alur layanan pemeriksaan.</p>
        </header>

        <section class="hiv-card card mb-4" aria-labelledby="indicators-title">
            <div class="card-body p-3 p-lg-4">
                <h2 class="h4" id="indicators-title">Indikator Epidemiologi HIV</h2>
                <div class="row g-3 mt-1">
                    <div class="col-12 col-lg-4">
                        <article class="card h-100 border">
                            <div class="card-body">
                                <h3 class="h5">Jumlah Tes HIV</h3>
                                <p class="mb-0">Banyaknya pemeriksaan HIV yang tercatat pada wilayah dan periode pelaporan. Angka ini mengukur aktivitas pemeriksaan, bukan jumlah orang yang hidup dengan HIV.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-lg-4">
                        <article class="card h-100 border">
                            <div class="card-body">
                                <h3 class="h5">ODHIV Baru</h3>
                                <p class="mb-0">Jumlah orang yang baru teridentifikasi hidup dengan HIV dalam data surveilans pada periode tersebut. Angka ini bukan estimasi seluruh ODHIV di wilayah.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-lg-4">
                        <article class="card h-100 border">
                            <div class="card-body">
                                <h3 class="h5">Positivity Rate</h3>
                                <p class="mb-0">Proporsi temuan ODHIV baru terhadap jumlah tes HIV, dihitung sebagai <strong>(ODHIV Baru ÷ Jumlah Tes HIV) × 100%</strong>. Nilai dipengaruhi cakupan dan sasaran pemeriksaan.</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="hiv-card card mb-4" aria-labelledby="methodology-title">
            <div class="card-body p-3 p-lg-4">
                <h2 class="h4" id="methodology-title">Sumber dan Metodologi Data</h2>
                <ul class="mb-0">
                    <li>Sumber data: Dinas Kesehatan Provinsi Jawa Tengah.</li>
                    <li>Periode yang ditampilkan adalah tahun 2024, 2025, dan 2026, berdasarkan rekapitulasi tahunan per Kabupaten/Kota.</li>
                    <li>Peta menghubungkan batas administrasi dengan data menggunakan kode wilayah; nama wilayah digunakan sebagai pencocokan pendukung yang tetap membedakan Kabupaten dan Kota.</li>
                    <li>Jumlah wilayah dengan data tersedia dapat berubah sesuai kelengkapan pelaporan. Data yang tidak tersedia tidak dianggap sebagai nilai nol.</li>
                    <li>Positivity rate rata-rata di halaman ringkasan dihitung dari nilai positivity rate pada data terpilih; perbandingan tren wilayah menggunakan data per tahun yang tersedia.</li>
                </ul>
            </div>
        </section>

        <section class="hiv-card card" aria-labelledby="service-flow-title">
            <div class="card-body p-3 p-lg-4">
                <h2 class="h4" id="service-flow-title">Gambaran Alur Layanan VCT/PDP</h2>
                <p class="text-secondary">Pelaksanaan layanan mengikuti pedoman dan prosedur fasilitas kesehatan yang berlaku, dengan menjaga persetujuan serta kerahasiaan klien.</p>
                <ol class="mb-0">
                    <li class="mb-2"><strong>Konseling dan informasi:</strong> klien memperoleh penjelasan tentang pemeriksaan, manfaat, dan kerahasiaan sebelum menyetujui tes.</li>
                    <li class="mb-2"><strong>Pemeriksaan HIV:</strong> petugas melakukan tes sesuai prosedur dan algoritme pemeriksaan yang berlaku.</li>
                    <li class="mb-2"><strong>Penyampaian hasil:</strong> hasil disampaikan secara pribadi disertai konseling pascates dan penjelasan tindak lanjut.</li>
                    <li><strong>Rujukan dan layanan PDP:</strong> klien dengan hasil reaktif diarahkan untuk pemeriksaan lanjutan serta dukungan perawatan, pengobatan, dan pendampingan sesuai kebutuhan.</li>
                </ol>
            </div>
        </section>
    </div>
@endsection
