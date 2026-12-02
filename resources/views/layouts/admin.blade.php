<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Admin WebGIS HIV Jawa Tengah')</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-body-tertiary">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand fw-semibold" href="{{ route('admin.hiv.index') }}">Admin WebGIS HIV</a>
                <div class="d-flex align-items-center gap-3">
                    <a class="nav-link text-white" href="{{ route('hiv-jateng.index') }}">Portal Publik</a>
                    @auth
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button class="btn btn-outline-light btn-sm" type="submit">Keluar</button>
                        </form>
                    @else
                        <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login Admin</a>
                    @endauth
                </div>
            </div>
        </nav>

        <main class="container py-4 py-lg-5">
            @yield('content')
        </main>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        @stack('scripts')
    </body>
</html>
