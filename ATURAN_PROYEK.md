<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

## Aturan Proyek WebGIS Leptospirosis Semarang Raya
- Tema: WebGIS Surveilans Kasus Leptospirosis & Korelasi Faktor Risiko Banjir/Rob di Kota Semarang dan Kabupaten Semarang.
- Stack: Laravel 13 (Blade), MySQL, Bootstrap 5 (CDN), Leaflet.js (CDN) + OpenStreetMap, Chart.js (CDN).
- Jangan gunakan Tailwind CSS, React, atau Vue.
- Periode data: Wajib hanya tahun 2024, 2025, dan 2026 (dilarang menampilkan atau memvalidasi tahun 2023 ke bawah).
- Batas peta: Terkunci pada wilayah Kota dan Kabupaten Semarang (35 kecamatan).
- Aplikasi adalah portal pemantauan publik tanpa route, controller, view, seeder, atau navigasi login/admin.
- Data kasus dan lokasi di lingkungan demonstrasi adalah simulasi/indikatif sampai diverifikasi dari sumber resmi.