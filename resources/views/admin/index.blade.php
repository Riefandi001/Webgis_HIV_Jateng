@extends('layouts.app')

@section('title', 'Admin - WebGIS Tunarungu Kabupaten Semarang')

@section('content')
    <main class="container py-4">
        <h1 class="h2">Dashboard Admin</h1>
        <p class="text-secondary">Anda masuk sebagai administrator. Halaman publik tetap dapat diakses tanpa login.</p>
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5">Kelola informasi publik</h2>
                <p class="mb-3">Peta, dashboard statistik, dan direktori fasilitas tersedia melalui menu navigasi.</p>
                <a class="btn btn-primary" href="{{ route('peta.index') }}">Buka WebGIS publik</a>
            </div>
        </div>
    </main>
@endsection
