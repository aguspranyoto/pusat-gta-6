# Technical Architecture & Deployment Blueprint — PusatGTA6.id

**Versi Dokumen:** 1.0  
**Konteks Versi:** Desember 2026 (*Always Use Latest Stable Versions*)  
**Target Infrastruktur:** Hostinger Business (LiteSpeed Web Server, PHP 8.4 / 8.3+, MySQL terbaru)

---

## 1. Ringkasan Arsitektur & Stack Teknologi

**PusatGTA6.id** dibangun sebagai aplikasi monolitik *server-rendered* menggunakan **Pure Laravel (Blade + Tailwind CSS + Alpine.js)**. Pendekatan ini dipilih secara sadar untuk memaksimalkan kecepatan *First Contentful Paint*, kelengkapan HTML untuk *crawler* Google dan *bot preview* WhatsApp/Telegram, kesederhanaan pemeliharaan, serta kompatibilitas penuh dengan **LiteSpeed Cache** di Hostinger Business tanpa memerlukan proses Node.js *standby* di server produksi.

### 1.1 Matriks Versi Stabil Terbaru (Acuan Desember 2026)
> **Aturan Versi:** Saat inisialisasi proyek baru, instal seluruh paket melalui Composer/NPM tanpa mengunci ke versi lama (*legacy*).

| Komponen | Versi Stabil Acuan (Des 2026) | Peran & Catatan Konfigurasi |
| :--- | :--- | :--- |
| **PHP** | **PHP 8.4** (dukungan 8.3 / 8.4 / 8.5 di hPanel Hostinger) | Minimum PHP 8.3 wajib untuk Laravel 13. Pastikan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd` atau `imagick`, `intl`, `xml`, `ctype`, `tokenizer` aktif. |
| **Laravel Framework** | **Laravel 13.x** (latest stable) | Struktur ramping tanpa `app/Http/Kernel.php` dan `app/Console/Kernel.php`; registrasi rute, middleware, dan *exception* terpusat di `bootstrap/app.php`, penjadwalan di `routes/console.php`. |
| **Template Engine** | **Blade** (bawaan Laravel 13) | Komponen modular `<x-...>` (`resources/views/components/`). |
| **Tailwind CSS** | **Tailwind CSS v4.x** + `@tailwindcss/vite` | Konfigurasi *CSS-first* via `@import "tailwindcss";`, `@theme`, dan `@source` di `resources/css/app.css`. **Tanpa** `tailwind.config.js` atau `postcss.config.js` versi v3. |
| **Interaktivitas UI** | **Alpine.js v3.17+** | Dibundel via Vite (`resources/js/app.js`) untuk interaksi ringan (dropdown, modal, *upvote/like* AJAX, filter peta, lightbox galeri, preview Markdown). |
| **Peta Interaktif** | **Leaflet.js v1.9.4** (versi stabil produksi) | Dimuat khusus di halaman `/peta` (bundle terpisah / lazy entry Vite agar tidak membebani halaman lain). |
| **Auth Scaffolding** | **Laravel Breeze** (`blade` stack, `--dev`) + **Laravel Socialite v5.33+** | Login satu klik Google OAuth sebagai jalur utama + email/password & reset password via SMTP Hostinger sebagai *fallback*. |
| **Pengolah Gambar** | **Intervention Image Laravel v4.x** (`intervention/image-laravel`) | Konversi otomatis semua unggahan ke `.webp` ≤ 500 KB menggunakan API v4 (`encodeUsingFormat(Format::WEBP, quality: ...)`). |
| **Sitemap Generator** | **Spatie Laravel Sitemap v8.x** (`spatie/laravel-sitemap`) | Generasi `sitemap.xml` otomatis setiap 6 jam via Artisan command + Cron Job Hostinger. |
| **Dev Tooling AI** | **Laravel Boost v2.x** (`laravel/boost`, `--dev`) | Konvensi resmi Laravel & konteks dokumentasi untuk AI coding agent. |
| **Database** | **MySQL 8.0+ / MariaDB terbaru** (Hostinger Business) | Menyimpan seluruh data aplikasi, `sessions`, dan `cache`. |

---

## 2. Konfigurasi Frontend (Tailwind CSS v4 + Vite + Alpine.js)

Aset CSS dan JS dikompilasi di mesin lokal (atau pipeline CI) dengan `npm run build`, lalu direktori hasil `public/build/` diunggah ke `public_html/build/` di server produksi. Server Hostinger **tidak menjalankan Node.js**.

### 2.1 `vite.config.js`
```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/leonida-map.js', // Khusus halaman /peta (Leaflet.js)
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
```

### 2.2 `resources/css/app.css` (CSS-First Tailwind v4)
Token warna, tipografi, dan *surface dark mode* akan diisi detail dari hasil `docs/DESIGN_SYSTEM.md` (Fase 2 via skill `ui-ux-pro-max`). Struktur dasar:
```css
@import "tailwindcss";

@source "../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php";
@source "../../storage/framework/views/*.php";
@source "../views/**/*.blade.php";
@source "../js/**/*.js";

@theme {
    /* Token desain dari docs/DESIGN_SYSTEM.md akan didefinisikan di sini */
    --font-sans: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
    --font-display: "Space Grotesk", ui-sans-serif, system-ui, sans-serif;
}
```
> **Catatan Pasca-Install Breeze:** Jika `php artisan breeze:install blade` menghasilkan `tailwind.config.js` atau `postcss.config.js` bawaan lama, hapus kedua file tersebut dan pastikan konfigurasi tetap menggunakan `@tailwindcss/vite` dan `@import "tailwindcss";` (Tailwind v4).

---

## 3. Struktur Direktori Aplikasi

### 3.1 Struktur `app/`
```text
app/
├── Console/
│   └── Commands/
│       └── GenerateSitemapCommand.php      # php artisan sitemap:generate
├── Enums/
│   ├── ArticleCategory.php                 # news, lore, guide, cheat
│   ├── FanArtStyle.php                     # ilustrasi, poster, virtual_photography, 3d_render, komik
│   ├── MapMarkerCategory.php               # misi_rahasia, toko, senjata, kendaraan_langka, easter_egg, collectible, lokasi_penting
│   ├── ModCategory.php                     # kendaraan, grafis, script, map, qol
│   ├── ModerationStatus.php                # pending, approved, rejected
│   ├── UserRank.php                        # Warga Baru Leonida .. Kingpin
│   └── UserRole.php                        # user, moderator, admin
├── Http/
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── SearchController.php
│   │   ├── PageController.php              # /tentang, /disclaimer, /kebijakan-privasi, dll.
│   │   ├── Auth/
│   │   │   ├── GoogleAuthController.php    # Socialite redirect & callback
│   │   │   └── ...                         # Breeze controllers
│   │   ├── ArticleController.php           # /berita, /lore, /guides, /cheats & detail
│   │   ├── Forum/
│   │   │   ├── ForumController.php         # Indeks forum & daftar kategori
│   │   │   ├── ThreadController.php        # Detail, create, store, edit, update, destroy
│   │   │   ├── ThreadReplyController.php   # Store reply, mark best answer, destroy
│   │   │   └── ReportController.php        # Lapor spam/pelanggaran
│   │   ├── ModController.php               # Listing, detail, submit, redirect unduh
│   │   ├── FanArtController.php            # Listing, detail, upload
│   │   ├── LikeController.php              # Toggle like/upvote (thread_reply & fan_art)
│   │   ├── MapController.php               # View /peta & endpoint /peta/markers.json
│   │   ├── ProfileController.php           # /dashboard, /profil/edit, /u/{username}
│   │   └── Admin/
│   │       ├── DashboardController.php
│   │       ├── ArticleAdminController.php
│   │       ├── ModModerationController.php
│   │       ├── FanArtModerationController.php
│   │       ├── ForumModerationController.php
│   │       ├── MapMarkerAdminController.php
│   │       ├── UserAdminController.php
│   │       └── SponsoredSlotController.php
│   ├── Middleware/
│   │   ├── EnsureUserIsNotBanned.php       # Blokir user yang di-ban dari aksi tulis
│   │   ├── EnsureUserHasRole.php           # Alias 'role:admin,moderator'
│   │   └── LiteSpeedCacheHeaders.php       # Header X-LiteSpeed-Cache-Control khusus guest GET
│   └── Requests/
│       ├── Forum/
│       │   ├── StoreThreadRequest.php
│       │   ├── UpdateThreadRequest.php
│       │   └── StoreReplyRequest.php
│       ├── Mod/StoreModRequest.php
│       ├── FanArt/StoreFanArtRequest.php
│       ├── Profile/UpdateProfileRequest.php
│       └── Admin/
│           ├── StoreArticleRequest.php
│           ├── UpdateArticleRequest.php
│           ├── StoreMapMarkerRequest.php
│           └── StoreSponsoredSlotRequest.php
├── Models/
│   ├── User.php
│   ├── Article.php
│   ├── ForumCategory.php
│   ├── Thread.php
│   ├── ThreadReply.php
│   ├── Mod.php
│   ├── FanArt.php
│   ├── MapMarker.php
│   ├── Like.php
│   ├── ContentReport.php
│   └── SponsoredSlot.php
├── Policies/
│   ├── ThreadPolicy.php
│   ├── ThreadReplyPolicy.php
│   ├── ModPolicy.php
│   └── FanArtPolicy.php
├── Rules/
│   ├── NotReservedSlug.php                 # Cek terhadap config/reserved_slugs.php
│   ├── NoBlockedKeywords.php               # Filter kata terlarang / spam judol
│   ├── NoExternalLinksForNewUser.php       # Blokir URL eksternal bagi akun < 3 hari
│   ├── TrustedModHostUrl.php               # Whitelist domain unduhan eksternal Mod
│   └── ValidYoutubeUrl.php                 # Validasi ketat format URL YouTube
└── Services/
    ├── ImageOptimizationService.php        # Konversi WebP <= 500 KB via Intervention Image v4
    ├── MarkdownSanitizerService.php        # Render Markdown aman via Str::markdown()
    ├── ReputationService.php               # Pencatatan poin reputasi atomik
    └── LiteSpeedPurgeService.php           # Trigger header/tag purge saat konten berubah
```

### 3.2 Struktur `routes/` & `bootstrap/app.php`
```text
routes/
├── web.php         # Rute publik, forum, mod, galeri, peta, profil, fallback
├── auth.php        # Rute Breeze + Google OAuth Socialite
├── admin.php       # Rute /admin/* (dimuat dari web.php dengan prefix & middleware role)
└── console.php     # Penjadwalan Schedule::command('sitemap:generate')->everySixHours()
```

Registrasi di `bootstrap/app.php` (standar Laravel 13):
```php
<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureUserIsNotBanned;
use App\Http\Middleware\LiteSpeedCacheHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'not-banned' => EnsureUserIsNotBanned::class,
            'lscache' => LiteSpeedCacheHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Custom 404/403/429 view handling
    })
    ->create();
```

### 3.3 Struktur `resources/views/`
```text
resources/views/
├── layouts/
│   ├── app.blade.php               # Layout utama publik (dark mode, SEO meta, JSON-LD, navbar, footer + disclaimer)
│   ├── admin.blade.php             # Layout panel admin & moderasi
│   └── guest.blade.php             # Layout halaman auth (login/register/reset password)
├── components/
│   ├── navbar.blade.php
│   ├── footer.blade.php            # Wajib memuat Disclaimer Unofficial Fan Site
│   ├── seo-meta.blade.php          # Title, description, canonical, robots, OG, Twitter Card
│   ├── json-ld.blade.php           # Injeksi aman JSON-LD terstruktur
│   ├── breadcrumb.blade.php
│   ├── badge-rank.blade.php        # Lencana pangkat Leonida berdasarkan reputation_points
│   ├── ad-slot.blade.php           # Slot AdSense CLS-safe (hanya tampil di halaman publik yang diizinkan)
│   ├── affiliate-card.blade.php    # Kartu afiliasi gaming rel="sponsored nofollow noopener"
│   ├── sponsored-banner.blade.php  # Slot banner komunitas berbayar
│   ├── flash-toast.blade.php
│   └── empty-state.blade.php
├── home.blade.php
├── search/index.blade.php
├── pages/                          # tentang, disclaimer, kebijakan-privasi, ketentuan-layanan, kontak, iklan
├── articles/                       # index.blade.php, show.blade.php (dipakai oleh /berita, /lore, /guides, /cheats)
├── forum/                          # index.blade.php, category.blade.php, show.blade.php, create.blade.php, edit.blade.php
├── mods/                           # index.blade.php, show.blade.php, create.blade.php
├── gallery/                        # index.blade.php, show.blade.php, create.blade.php
├── map/index.blade.php
├── profile/                        # dashboard.blade.php, show.blade.php, edit.blade.php
├── auth/                           # Breeze views + tombol "Masuk dengan Google"
├── admin/                          # dashboard, articles, mods, fan-arts, forum, map-markers, users, sponsored-slots
└── errors/                         # 403.blade.php, 404.blade.php, 429.blade.php, 500.blade.php
```

---

## 4. Desain Routing Lengkap & Urutan Proteksi Wildcard

**Prinsip Kritis:** Seluruh rute statis, rute autentikasi, rute admin, dan rute aksi spesifik (`create`, `ajukan`, `unggah`) **wajib dideklarasikan di atas** rute berparameter dinamis (`{slug}`, `{kategori}`, `{username}`). Semua parameter dinamis wajib diberi *regex constraint* (`->where(...)` atau `->whereIn(...)`) agar tidak pernah bentrok dengan rute sistem.

### 4.1 Tabel Urutan Deklarasi Rute (`routes/web.php`)
| Urutan | Method & URI | Controller / Aksi | Middleware | Catatan |
| :---: | :--- | :--- | :--- | :--- |
| 1 | `GET /` | `HomeController@index` | `lscache:300` | Beranda utama portal |
| 2 | `GET /cari` | `SearchController@index` | `throttle:search` | `noindex, follow` |
| 3 | `GET /tentang`, `/disclaimer`, `/kebijakan-privasi`, `/ketentuan-layanan`, `/kontak`, `/iklan` | `PageController@show` | `lscache:3600` | Halaman legal & info monetisasi |
| 4 | `require __DIR__.'/auth.php'` | Breeze + `GoogleAuthController` (`/auth/google/redirect`, `/auth/google/callback`) | `guest` / `auth`, `throttle:auth` | Rute `/login`, `/register`, `/logout`, `/forgot-password`, dll. |
| 5 | `GET /dashboard`, `GET/PATCH /profil/edit` | `ProfileController` | `auth` | Dashboard member & edit profil (no-cache) |
| 6 | `GET /u/{username}` | `ProfileController@show` | `lscache:120` | Constraint `username`: `[a-z0-9_-]{3,30}` |
| 7 | `GET /peta`, `GET /peta/markers.json` | `MapController` | `lscache:600` | Peta interaktif Leonida + data JSON ter-cache |
| 8 | `GET /berita`, `/lore`, `/guides`, `/cheats` | `ArticleController@index` | `lscache:300` | Daftar artikel per kategori |
| 9 | `GET /{section}/{slug}` | `ArticleController@show` | `lscache:600` | **Strict constraint:** `->whereIn('section', ['berita', 'lore', 'guides', 'cheats'])` dan `slug`: `[a-z0-9-]+` |
| 10 | `GET /forum` | `ForumController@index` | `lscache:120` | Indeks forum komunitas |
| 11 | `GET /forum/buat`, `POST /forum/buat` | `ThreadController@create/store` | `auth`, `not-banned`, `throttle:create-thread` | **Wajib di atas `/forum/{category}`!** |
| 12 | `GET /forum/{category:slug}` | `ForumController@category` | `lscache:120` | Daftar thread per kategori |
| 13 | `GET /forum/{category:slug}/{thread}-{slug?}` | `ThreadController@show` | `lscache:120` | Constraint `thread`: `[0-9]+`. Redirect `301` jika `{slug}` tidak cocok dengan canonical slug thread. |
| 14 | `GET/PATCH/DELETE /forum/thread/{thread}` | `ThreadController` | `auth`, `not-banned` | Edit/hapus thread (otorisasi `ThreadPolicy`) |
| 15 | `POST /forum/thread/{thread}/balas` | `ThreadReplyController@store` | `auth`, `not-banned`, `throttle:create-reply` | Kirim balasan thread / nested reply 1 level |
| 16 | `POST /forum/balasan/{reply}/best-answer` | `ThreadReplyController@markBestAnswer` | `auth`, `not-banned` | Tandai Best Answer (`ThreadPolicy`) |
| 17 | `DELETE /forum/balasan/{reply}` | `ThreadReplyController@destroy` | `auth`, `not-banned` | Soft delete balasan (`ThreadReplyPolicy`) |
| 18 | `GET /mods` | `ModController@index` | `lscache:300` | Direktori katalog mod (`approved`) |
| 19 | `GET /mods/ajukan`, `POST /mods/ajukan` | `ModController@create/store` | `auth`, `not-banned`, `throttle:submit-ugc` | **Wajib di atas `/mods/{mod:slug}`!** |
| 20 | `GET /mods/{mod:slug}/unduh` | `ModController@download` | `throttle:download-mod` | Hit `downloads_count` + 302 redirect eksternal |
| 21 | `GET /mods/{mod:slug}` | `ModController@show` | `lscache:600` | Detail mod |
| 22 | `GET /galeri` | `FanArtController@index` | `lscache:300` | Galeri fan art (`approved`) |
| 23 | `GET /galeri/unggah`, `POST /galeri/unggah` | `FanArtController@create/store` | `auth`, `not-banned`, `throttle:submit-ugc` | **Wajib di atas `/galeri/{fanArt:slug}`!** |
| 24 | `GET /galeri/{fanArt:slug}` | `FanArtController@show` | `lscache:300` | Detail karya + OG preview shareable |
| 25 | `POST /interaksi/like`, `POST /interaksi/lapor` | `LikeController@toggle`, `ReportController@store` | `auth`, `not-banned`, `throttle:...` | Endpoint JSON/form untuk upvote & laporan konten |
| 26 | `prefix('admin')` (`routes/admin.php`) | `Admin\*Controller` | `auth`, `role:admin,moderator` | Panel moderasi & CMS (no-cache) |
| 27 | `Route::fallback(...)` | Render `errors.404` (HTTP 404) | — | **Paling bawah.** Tidak ada root wildcard `/{slug}` bebas agar tidak menabrak rute sistem. |

---

## 5. Alur Autentikasi: Google OAuth (`Socialite`) & Fallback SMTP Hostinger

### 5.1 Alur Google OAuth (`Login with Google`)
1. Pengguna mengklik tombol **"Masuk dengan Google"** (`GET /auth/google/redirect`). Sebelum redirect, URL tujuan sebelumnya disimpan di sesi (`session(['url.intended' => ...])` jika masih dalam domain `pusatgta6.id`).
2. `Socialite::driver('google')->redirect()` mengarahkan ke Google OAuth consent screen dengan scope minimal (`openid`, `profile`, `email`).
3. Google mengembalikan ke `GET /auth/google/callback`:
   * Validasi state OAuth (proteksi CSRF otomatis dari Socialite — jangan gunakan `stateless()` pada web flow).
   * Cari pengguna berdasarkan `google_id`.
   * Jika tidak ditemukan, cari berdasarkan `email` yang sudah terverifikasi:
     * **Akun sudah ada via Breeze email:** Tautkan `google_id` ke akun tersebut dan perbarui `email_verified_at` jika masih `null`, lalu login.
     * **Pengguna baru:** Buat baris `users` baru dengan `password = null`, `email_verified_at = now()`, `role = 'user'`, `reputation_points = 0`, `avatar` dari Google (opsional disalin/cache lokal atau URL avatar Google tervalidasi), dan `username` unik otomatis (dibentuk dari `Str::slug($name)` + sufiks acak jika tabrakan atau termasuk *reserved slug*).
   * Cek `is_banned`: jika diblokir, batalkan login dan tampilkan pesan yang jelas.
   * Panggil `Auth::login($user, remember: true)` lalu `$request->session()->regenerate()` (pencegahan *session fixation*).
   * Arahkan ke `redirect()->intended(route('home'))`.

### 5.2 Fallback Email & Password (Laravel Breeze + SMTP Hostinger)
Digunakan untuk akun admin/moderator atau pengguna yang memilih registrasi manual tanpa Google:
* Autentikasi form email/password, lupa kata sandi (`/forgot-password`), dan verifikasi email (`/verify-email`) memakai scaffolding **Laravel Breeze (Blade)**.
* Pengiriman email transaksional menggunakan SMTP bawaan akun email domain Hostinger (`noreply@pusatgta6.id`):
  ```env
  MAIL_MAILER=smtp
  MAIL_SCHEME=smtps
  MAIL_HOST=smtp.hostinger.com
  MAIL_PORT=465
  MAIL_USERNAME=noreply@pusatgta6.id
  MAIL_PASSWORD=***
  MAIL_FROM_ADDRESS="noreply@pusatgta6.id"
  MAIL_FROM_NAME="PusatGTA6.id"
  ```
* Pengguna yang mendaftar via Google (`password === null`) tetap dapat menyetel kata sandi di `/profil/edit` jika sewaktu-waktu ingin login dengan email/password.

---

## 6. Strategi Optimasi Performa (Hostinger Business)

### 6.1 Database Session & Cache (`SESSION_DRIVER=database`, `CACHE_STORE=database`)
Karena Hostinger Business shared hosting tidak selalu menyediakan daemon Redis/Memcached persisten yang stabil antar-restart container, seluruh sesi dan cache aplikasi diarahkan ke MySQL:
* `SESSION_DRIVER=database` (tabel `sessions`, *garbage collection* otomatis).
* `CACHE_STORE=database` (tabel `cache` dan `cache_locks`).
* **Data yang di-cache di aplikasi (`Cache::remember`):**
  * Daftar `forum_categories` + statistik thread (TTL 15 menit, invalidasi saat thread baru/edit).
  * Payload JSON `map_markers` aktif untuk `/peta/markers.json` (TTL 1 jam, invalidasi saat admin mengubah marker).
  * Daftar artikel unggulan & mod/fan art sorotan beranda (TTL 10 menit).
  * Hitungan statistik publik & *sponsored slots* aktif (TTL 10 menit).
* **Optimasi Query MySQL:**
  * Aktifkan `Model::preventLazyLoading(! app()->isProduction())` dan `Model::preventSilentlyDiscardingAttributes(! app()->isProduction())` di `AppServiceProvider::boot()`.
  * Wajib *eager loading* (`with(['author:id,name,username,avatar,reputation_points', 'category:id,name,slug'])`) dan pilih kolom seminimal mungkin (`select(...)`) pada halaman listing.
  * Gunakan `views_count` increment hemat (batasi per session key `viewed_article_{id}` / `viewed_thread_{id}` agar refresh berulang tidak memicu `UPDATE` MySQL terus-menerus).

### 6.2 Strategi LiteSpeed Cache (LSCache) yang Aman untuk Auth & CSRF
Hostinger Business menggunakan **LiteSpeed Web Server**. Cache halaman penuh di lapisan web server memberikan TTFB sangat rendah, **tetapi berbahaya jika salah dikonfigurasi** (dapat membocorkan tampilan navbar user login atau token `@csrf` milik user A ke user B).

**Aturan Isolasi Wajib di `LiteSpeedCacheHeaders` Middleware:**
1. **Hanya cache respons `GET`/`HEAD` HTTP `200` untuk tamu (`! Auth::check()`) yang tidak memiliki *flash session*:**
   * Header: `X-LiteSpeed-Cache-Control: public, max-age={ttl}` (contoh: 120–600 detik).
   * Tambahkan `X-LiteSpeed-Tag: page,module_{nama}` agar mudah di-purge selektif.
   * **Penting:** Pastikan halaman publik yang di-cache untuk tamu **tidak menyematkan token `@csrf` per-sesi di HTML utama** (form aksi tulis dan tombol like hanya merender/mengeksekusi saat user login, atau mengarahkan tamu ke `/login`).
2. **Wajib `no-cache` untuk semua pengguna yang sudah login (`Auth::check()`), seluruh halaman Auth (`/login`, `/register`), `/dashboard`, `/admin/*`, dan respons non-GET:**
   * Header: `X-LiteSpeed-Cache-Control: no-cache` dan `Cache-Control: private, no-store`.
3. **Purge Otomatis Saat Perubahan Konten:**
   * Saat admin memublikasikan/mengedit artikel, menyetujui Mod/Fan Art, atau mengubah marker peta, respons admin mengirim header `X-LiteSpeed-Purge: tag=home,tag=module_{nama}` (melalui `LiteSpeedPurgeService`) agar LiteSpeed segera menyegarkan halaman publik terkait.
4. **Vary Cookie di `.htaccess`:**
   * Tambahkan aturan `RewriteRule .* - [E=Cache-Vary:pusatgta6_logged_in]` atau cookie penanda ringan non-sensitif saat login (`pusatgta6_auth=1`) sehingga LiteSpeed secara otomatis melewati cache publik bagi browser yang sedang login.

---

## 7. Struktur Folder & Panduan Deployment Hostinger Business

### 7.1 Struktur Folder Produksi (`laravel-app` Sejajar `public_html`)
Untuk mencegah kebocoran file `.env`, `vendor/`, `storage/`, atau `database/` ke publik, kode inti Laravel diletakkan **di luar** `public_html`:

```text
/home/{hostinger_user}/domains/pusatgta6.id/
├── laravel-app/                       # Kode inti Laravel (di luar webroot)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   │   └── app/public/                # File media WebP (articles/, mods/, fan-arts/, maps/, avatars/)
│   ├── vendor/
│   ├── artisan
│   ├── composer.json
│   └── .env                           # Kredensial produksi (permission 600)
│
└── public_html/                       # Webroot aktif domain pusatgta6.id
    ├── build/                         # Hasil `npm run build` (CSS/JS Vite + manifest.json)
    ├── images/                        # Aset statis publik (logo, og-default.jpg, peta tiles)
    ├── storage -> ../laravel-app/storage/app/public   # Symlink publik
    ├── .htaccess                      # Rewrite Laravel + LiteSpeed + blokir eksekusi PHP di storage
    ├── index.php                      # Entry point yang menunjuk ke ../laravel-app
    ├── robots.txt
    └── sitemap.xml                    # Di-generate otomatis oleh `php artisan sitemap:generate`
```

### 7.2 Modifikasi `public_html/index.php` (Kompatibel Laravel 13)
```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$laravelRoot = __DIR__.'/../laravel-app';

if (file_exists($maintenance = $laravelRoot.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $laravelRoot.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $laravelRoot.'/bootstrap/app.php';

// Penting: arahkan public_path() ke public_html agar Vite manifest & sitemap.xml tepat sasaran
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
```
> **Sinkronisasi CLI (`artisan`):** Di dalam `laravel-app/app/Providers/AppServiceProvider.php` (pada method `register()`), bind `path.public` secara dinamis jika variabel `APP_PUBLIC_PATH` diset di `.env` produksi (`APP_PUBLIC_PATH=/home/{user}/domains/pusatgta6.id/public_html`) sehingga perintah CLI seperti `php artisan sitemap:generate` dan `php artisan storage:link` menulis tepat ke `public_html/`, bukan ke `laravel-app/public/`.

### 7.3 Pengaturan `public_html/.htaccess`
```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Paksa HTTPS & non-www canonical (pusatgta6.id)
    RewriteCond %{HTTPS} !=on [OR]
    RewriteCond %{HTTP_HOST} ^www\.pusatgta6\.id$ [NC]
    RewriteRule ^ https://pusatgta6.id%{REQUEST_URI} [L,R=301]

    # Blokir eksekusi skrip di folder storage (lapisan keamanan tambahan)
    RewriteRule ^storage/.*\.(php|phtml|php5|phar|sh)$ - [F,L,NC]

    # LiteSpeed Cache: aktifkan mesin cache publik, bypass otomatis bila cookie login ada
    <IfModule LiteSpeed>
        CacheLookup on
        RewriteCond %{HTTP_COOKIE} pusatgta6_auth=1
        RewriteRule .* - [E=Cache-Control:no-cache]
    </IfModule>

    # Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Front Controller Laravel
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# Security Headers dasar
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
    Header always set Permissions-Policy "geolocation=(), microphone=(), camera=()"
</IfModule>
```

### 7.4 Langkah Deployment & Cron Job di Hostinger Business (via SSH)
1. **Build lokal:** Jalankan `npm ci && npm run build` serta `php artisan test` di mesin lokal/CI.
2. **Sinkronisasi kode:** Deploy repositori ke `laravel-app/` dan salin isi `public/` (termasuk `build/`) ke `public_html/` (tanpa menimpa `public_html/index.php` produksi dan `public_html/.htaccess` produksi).
3. **Verifikasi versi PHP CLI & instalasi dependensi produksi:**
   ```bash
   cd ~/domains/pusatgta6.id/laravel-app
   /opt/alt/php84/usr/bin/php -v
   /opt/alt/php84/usr/bin/php $(which composer) install --no-dev --optimize-autoloader
   ```
4. **Migrasi, symlink storage, dan cache konfigurasi:**
   ```bash
   /opt/alt/php84/usr/bin/php artisan migrate --force
   /opt/alt/php84/usr/bin/php artisan storage:link
   # Alternatif manual jika symlink perlu dibuat langsung di public_html:
   # ln -s ../laravel-app/storage/app/public ~/domains/pusatgta6.id/public_html/storage
   /opt/alt/php84/usr/bin/php artisan optimize
   /opt/alt/php84/usr/bin/php artisan sitemap:generate
   ```
5. **Konfigurasi Cron Job di hPanel Hostinger:**
   * Jadwalkan Laravel Scheduler setiap menit:
     ```cron
     * * * * * /opt/alt/php84/usr/bin/php /home/{hostinger_user}/domains/pusatgta6.id/laravel-app/artisan schedule:run >> /dev/null 2>&1
     ```
   * Di `routes/console.php`, daftarkan tugas otomatis:
     ```php
     use Illuminate\Support\Facades\Schedule;

     Schedule::command('sitemap:generate')->everySixHours()->withoutOverlapping();
     ```
   * *(Alternatif langsung jika hPanel membatasi frekuensi cron per menit: jalankan `0 */6 * * * /opt/alt/php84/usr/bin/php /home/{hostinger_user}/domains/pusatgta6.id/laravel-app/artisan sitemap:generate >> /dev/null 2>&1`.)*
