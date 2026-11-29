@extends('layouts.app')

@section('title', 'Login Admin - WebGIS Tunarungu Kabupaten Semarang')

@section('content')
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5">
                <section class="card shadow-sm" aria-labelledby="login-heading">
                    <div class="card-body p-4">
                        <h1 class="h3 mb-2" id="login-heading">Login Admin</h1>
                        <p class="text-secondary">Masuk dengan akun admin yang disiapkan oleh pengelola aplikasi.</p>

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <p class="mb-0">{{ $errors->first() }}</p>
                            </div>
                        @endif

                        <form method="post" action="{{ route('login.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="password">Kata sandi</label>
                                <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1">
                                <label class="form-check-label" for="remember">Ingat saya</label>
                            </div>
                            <button class="btn btn-primary w-100" type="submit">Masuk</button>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </main>
@endsection
