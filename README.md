# PusatGTA6.id

Portal komunitas *dark mode* berbahasa Indonesia (*unofficial fan site*) untuk **Grand Theft Auto VI** yang dibangun dengan **Pure Laravel 13 (Blade + Tailwind CSS v4 + Alpine.js v3 + Leaflet.js v1.9.4)** dan dirancang optimal untuk **Hostinger Business Web Hosting** (LiteSpeed Web Server + MySQL).

## Fitur Utama

- **Portal Editorial & Ensiklopedia:** Berita (`/berita`), Ensiklopedia Lore lengkap dengan Dossier Infobox & Daftar Isi otomatis (`/lore`), Panduan Misi (`/guides`), dan Kode Cheat (`/cheats`).
- **Forum Diskusi Komunitas (`/forum`):** Struktur *path-based* (`/forum/{kategori}/{id}-{slug}`), 5 kategori utama, *nested reply* maksimal 1 tingkat, fitur **Best Answer** dengan *QAPage JSON-LD*, sistem reputasi & pangkat Leonida (*Warga Baru Leonida* hingga *Kingpin*), upvote AJAX, laporan konten, serta anti-spam berlapis.
- **Direktori Kurasi Mod (`/mods`):** Kebijakan **Zero Direct Mod Hosting** (hanya tautan eksternal HTTPS dari whitelist tepercaya: GitHub, Nexus Mods, Google Drive, MediaFire, MEGA), konversi screenshot otomatis ke WebP ≤ 500 KB, embed YouTube aman (`youtube-nocookie.com`), dan antrean moderasi `pending`.
- **Galeri Fan Art & Virtual Photography (`/galeri`):** Grid darkroom, filter gaya karya, optimasi WebP ≤ 500 KB otomatis via Intervention Image v4, upvote interaktif, dan halaman detail *shareable* OpenGraph.
- **Peta Interaktif Leonida (`/peta`):** Peta kustom `L.CRS.Simple` (Leaflet v1.9.4), 7 kategori pin lokasi, pencarian instan, serta checklist "Sudah Ditemukan" yang tersimpan di `localStorage`.
- **Autentikasi & Panel Moderasi (`/admin`):** Login satu klik Google OAuth (`Laravel Socialite`) + email/password (`Laravel Breeze`), panel CMS Artikel, antrean moderasi Mod & Fan Art, moderasi Forum & laporan, CRUD Pin Peta Leonida visual, manajemen pengguna, slot sponsor/afiliasi, serta utilitas `sitemap:generate` & purge LiteSpeed Cache.

## Setup Lokal (Development)

### Prasyarat
- PHP 8.3+ (disarankan PHP 8.4+) dengan ekstensi `gd` (WebP aktif), `fileinfo`, `mbstring`, `intl`, `pdo_sqlite` / `pdo_mysql`
- Composer 2.x
- Node.js LTS & NPM (hanya untuk kompilasi aset lokal via Vite)

### Langkah Instalasi
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# Untuk lokal cepat menggunakan SQLite:
touch database/database.sqlite
# Sesuaikan DB_CONNECTION=sqlite pada .env (atau arahkan ke MySQL lokal Anda)
php artisan storage:link
php artisan migrate:fresh --seed
npm run build
php artisan sitemap:generate
php artisan serve
```

### Pengujian & Format Kode
```bash
php artisan test
vendor/bin/pint --dirty
```

## Deployment ke Hostinger Business (`laravel-app` + `public_html`)

File produksi siap pakai tersedia di [`deploy/hostinger/`](deploy/hostinger/):
- `deploy/hostinger/public_html-index.php` → salin menjadi `public_html/index.php`
- `deploy/hostinger/public_html-.htaccess` → salin menjadi `public_html/.htaccess`

Ikuti urutan deployment lengkap di [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md#7-struktur-folder--panduan-deployment-hostinger-business).

## Disclaimer

PusatGTA6.id adalah situs penggemar independen (*unofficial fan site*) berbahasa Indonesia dan tidak berafiliasi, disponsori, atau disahkan oleh Rockstar Games maupun Take-Two Interactive Software, Inc.
