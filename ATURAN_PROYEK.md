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

## Aturan Proyek WebGIS HIV Jawa Tengah
- Halaman utama `/` memetakan pemeriksaan HIV dan ODHIV baru Provinsi Jawa Tengah untuk tahun 2024–2026.
- Stack halaman utama: Laravel 13 (Blade), MySQL, Bootstrap 5 CDN, Leaflet.js CDN, dan OpenStreetMap. Jangan gunakan Tailwind CSS, React, atau Vue.
- Data HIV berasal dari `database/seeders/data/hiv_jateng_master_2024_2026.csv`; jangan membuat atau mengganti data sumber dengan data simulasi.
- Tahun yang didukung hanya 2024, 2025, dan 2026, ditambah filter agregat Semua Tahun.
- Batas peta halaman utama dikunci ke `[[-8.35, 108.50], [-6.35, 111.75]]`.
- Portal utama dapat diakses publik tanpa login/admin. Dashboard Leptospirosis lama tetap tersedia di `/legacy` beserta skema dan seedernya.
- Data Leptospirosis lama bersifat simulasi/indikatif sampai diverifikasi dari sumber resmi.