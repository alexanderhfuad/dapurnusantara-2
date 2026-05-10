# Dapur Nusantara - Hostinger Ready Laravel Landing Page

Landing page Laravel untuk Dapur Nusantara dengan struktur file yang sudah disesuaikan untuk deployment shared hosting seperti Hostinger.

## Fitur

- Dual language: Indonesia dan English
- Dark and light mode toggle
- Modern glassmorphism landing page
- Responsive mobile-first layout
- AJAX contact form
- SEO meta tags
- WhatsApp floating button

## Struktur Deploy

```text
dapurnusantara/
├── laravel/                    # Source project Laravel
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── public/                # Public source untuk local/artisan serve
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── .env                   # Lokal, tidak ikut git
│   ├── .env.example
│   ├── artisan
│   ├── composer.json
│   ├── package.json
│   └── vite.config.js
├── public_html/               # Folder publik untuk Hostinger
│   ├── index.php
│   ├── .htaccess
│   ├── css/
│   ├── js/
│   ├── images/
│   └── build/                 # Opsional, hasil npm run build
└── README.md
```

## Kenapa Struktur Ini Aman

- Source Laravel disimpan di `laravel/`, jadi file sensitif seperti `.env`, `app/`, `config/`, dan `vendor/` tidak terekspos publik.
- Folder `public_html/` hanya berisi file yang memang boleh diakses browser.
- `public_html/index.php` sudah diarahkan ke `../laravel/bootstrap/app.php` dan `../laravel/vendor/autoload.php`, cocok untuk pola shared hosting.
- `laravel/public/` tetap tersedia agar `php artisan serve` dan workflow Laravel lokal tetap normal.

## Setup Lokal

1. Masuk ke folder Laravel.
   ```bash
   cd laravel
   ```
2. Install dependency PHP.
   ```bash
   composer install
   ```
3. Buat file environment.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Jalankan server lokal.
   ```bash
   php artisan serve
   ```

## Setup Frontend Opsional

Project ini masih bisa jalan dengan asset statis biasa. Kalau ingin build asset dengan Vite:

1. Masuk ke folder Laravel.
   ```bash
   cd laravel
   ```
2. Install dependency Node.js.
   ```bash
   npm install
   ```
3. Build asset.
   ```bash
   npm run build
   ```

Hasil build akan keluar ke `public_html/build/`.

## Langkah Deploy ke Hostinger

1. Upload isi folder `laravel/` ke:
   `/home/uXXXXX/domains/domain.tld/laravel`
2. Upload isi folder `public_html/` ke:
   `/home/uXXXXX/domains/domain.tld/public_html`
3. Di server, jalankan di folder `laravel/`:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
4. Buat `.env` produksi dari `.env.example`, lalu isi database dan URL domain.
5. Jalankan:
   ```bash
   php artisan key:generate
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
6. Pastikan permission folder writable:
   `storage/` dan `bootstrap/cache/`

## Catatan Penting

- Root `public/` lama masih ada di workspace sebagai sisa struktur sebelumnya yang sedang terkunci proses lokal Windows. Untuk deployment Hostinger, gunakan `public_html/` dan `laravel/public/` yang baru.
- `.env`, `vendor/`, `node_modules/`, cache, log, dan build artifacts tidak ikut di-commit.

## Lisensi

© 2026 Dapur Nusantara. All rights reserved.
