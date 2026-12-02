@extends('layouts.admin')

@php
    $isEditing = $case !== null;
@endphp

@section('title', ($isEditing ? 'Edit' : 'Tambah').' Data HIV · Admin Jawa Tengah')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-xl-9">
            <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <p class="text-uppercase text-success fw-semibold small mb-1">Data surveilans</p>
                    <h1 class="h2 mb-0">{{ $isEditing ? 'Edit Data HIV' : 'Tambah Data HIV' }}</h1>
                </div>
                <a class="btn btn-outline-secondary" href="{{ route('admin.hiv.index') }}">Kembali</a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ $isEditing ? route('admin.hiv.update', $case) : route('admin.hiv.store') }}">
                        @csrf
                        @if ($isEditing)
                            @method('PUT')
                        @endif

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="kode-wilayah">Kabupaten/Kota</label>
                                <select class="form-select @error('kode_wilayah') is-invalid @enderror" id="kode-wilayah" name="kode_wilayah" required>
                                    <option value="">Pilih Kabupaten/Kota</option>
                                    @foreach ($regions as $code => $name)
                                        <option value="{{ $code }}" @selected(old('kode_wilayah', $case?->kode_wilayah) === $code)>{{ $code }} — {{ $name }}</option>
                                    @endforeach
                                </select>
                                @error('kode_wilayah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="tahun">Tahun</label>
                                <select class="form-select @error('tahun') is-invalid @enderror" id="tahun" name="tahun" required>
                                    @foreach ($years as $year)
                                        <option value="{{ $year }}" @selected((string) old('tahun', $case?->tahun ?? '2026') === $year)>{{ $year }}</option>
                                    @endforeach
                                </select>
                                @error('tahun')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="periode">Periode</label>
                                <input class="form-control @error('periode') is-invalid @enderror" id="periode" name="periode" type="text" maxlength="255" value="{{ old('periode', $case?->periode ?? 'Tahunan') }}" required>
                                @error('periode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="jumlah-tes-hiv">Jumlah Tes HIV</label>
                                <input class="form-control @error('jumlah_tes_hiv') is-invalid @enderror" id="jumlah-tes-hiv" name="jumlah_tes_hiv" type="number" min="1" step="1" value="{{ old('jumlah_tes_hiv', $case?->jumlah_tes_hiv) }}" required>
                                @error('jumlah_tes_hiv')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="odhiv-baru">ODHIV Baru</label>
                                <input class="form-control @error('odhiv_baru') is-invalid @enderror" id="odhiv-baru" name="odhiv_baru" type="number" min="0" step="1" value="{{ old('odhiv_baru', $case?->odhiv_baru) }}" required>
                                @error('odhiv_baru')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <p class="form-text mt-3">Positivity rate dihitung otomatis: ODHIV Baru ÷ Jumlah Tes HIV × 100.</p>
                        <div class="d-flex gap-2 mt-4">
                            <button class="btn btn-success" type="submit">{{ $isEditing ? 'Simpan Perubahan' : 'Simpan Data' }}</button>
                            <a class="btn btn-outline-secondary" href="{{ route('admin.hiv.index') }}">Batal</a>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection
