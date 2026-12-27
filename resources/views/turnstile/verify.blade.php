<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Pengunjung · WebGIS HIV Jawa Tengah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .verification-card {
            width: min(100%, 44rem);
        }

        .turnstile-widget {
            min-height: 65px;
            width: 300px;
            max-width: 100%;
            margin-inline: auto;
        }
    </style>
</head>
<body class="bg-body-tertiary">
    <main class="container-fluid min-vh-100 d-flex align-items-center justify-content-center p-0 p-sm-3">
        <section class="card verification-card border-0 shadow-sm">
            <div class="card-body px-1 py-4 p-sm-4 p-lg-5 text-center">
                <p class="text-uppercase text-success fw-semibold small mb-2">WebGIS HIV Jawa Tengah</p>
                <h1 class="h3 mb-3">Verifikasi Pengunjung</h1>
                <p class="text-secondary mb-4">
                    Selesaikan pemeriksaan keamanan berikut untuk melanjutkan ke halaman yang Anda tuju.
                </p>

                @error('cf-turnstile-response')
                    <div class="alert alert-danger text-start" role="alert">{{ $message }}</div>
                @enderror

                <form method="POST" action="{{ route('turnstile.verify') }}">
                    @csrf
                    <div class="turnstile-widget mb-4">
                        <div class="cf-turnstile" data-sitekey="{{ $siteKey }}"></div>
                    </div>
                    <p class="small text-secondary">
                        Ikuti petunjuk pada widget. Jika widget tidak muncul, pastikan koneksi internet aktif lalu muat ulang halaman.
                    </p>
                    <button class="btn btn-success px-4" type="submit">Lanjutkan</button>
                </form>
            </div>
        </section>
    </main>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
</body>
</html>
