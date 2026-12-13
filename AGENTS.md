# AGENTS.md — Instruksi Utama Antigravity IDE untuk PusatGTA6.id

> **Wajib dibaca pada setiap awal sesi coding.** File ini adalah sumber aturan arsitektur, batasan produksi, standar versi, konvensi kode, dan pemicu skill untuk seluruh agen AI yang bekerja pada repositori **PusatGTA6.id**.

---

## 1. Ringkasan Proyek & Peta Dokumentasi

**PusatGTA6.id** (`https://pusatgta6.id`) adalah portal komunitas *dark mode* berbahasa Indonesia (*unofficial fan site*) untuk *Grand Theft Auto VI* yang menggabungkan Berita/Ensiklopedia Lore/Panduan/Cheat, Forum Diskusi Komunitas (*path-based* `/forum/{kategori}/{id}-{slug}` + *Best Answer* + reputasi), Galeri Fan Art, Direktori Kurasi Mod (*Zero Direct Mod Hosting*), dan Peta Interaktif Leonida (Leaflet.js).

Sebelum mengubah atau menulis kode apa pun, rujuk dokumen spesifikasi berikut:
* [docs/summary.md](docs/summary.md) — Blueprint konsep awal proyek
* [docs/MUST_USE_SKILLS.md](docs/MUST_USE_SKILLS.md) — Daftar skill wajib & aturan pemicu
* [docs/PRD.md](docs/PRD.md) — Ruang lingkup MVP, alur pengguna, spesifikasi modul, reputasi, & monetisasi
* [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) — Struktur direktori, urutan routing, Google Socialite Auth, LiteSpeed Cache, & panduan deploy Hostinger
* [docs/DATABASE.md](docs/DATABASE.md) — Skema 11 tabel domain MySQL, indeks komposit, kontrak kolom JSON, & seeder
* [docs/SECURITY_SEO.md](docs/SECURITY_SEO.md) — Daftar *reserved slugs*, konversi WebP v4, anti-spam, XSS guardrails, OpenGraph, JSON-LD, & otomasi sitemap
* [docs/TASKS.md](docs/TASKS.md) — Urutan eksekusi bertahap Fase 1–4
* `docs/DESIGN_SYSTEM.md` — *(Wajib di-generate oleh skill `ui-ux-pro-max` pada awal Fase 2 sebelum membuat tampilan UI)*

---

## 2. Standar Versi Stabil Terbaru (*Always Use Latest Stable Versions — Des 2026*)

Gunakan selalu versi stabil terbaru resmi tanpa mengunci ke versi lama (*legacy*):
* **PHP:** **PHP 8.4** (minimum 8.3+ sesuai syarat Laravel 13 dan dukungan hPanel Hostinger Business).
* **Framework:** **Laravel 13.x** (latest stable) — gunakan struktur ramping modern (`bootstrap/app.php` untuk routing/middleware/exception dan `routes/console.php` untuk penjadwalan; **jangan** membuat `app/Http/Kernel.php` atau `app/Console/Kernel.php`).
* **Frontend Stack:** **Pure Laravel Blade + Tailwind CSS v4+ + Alpine.js v3.17+** (+ **Leaflet.js v1.9.4** stabil khusus di `/peta`). **Dilarang** mengubah arsitektur menjadi SPA (React/Vue/Inertia) atau menambahkan Node.js SSR.
* **Tailwind CSS v4 (CSS-First):** Wajib gunakan `@tailwindcss/vite`, `@import "tailwindcss";`, `@source`, dan `@theme` di `resources/css/app.css`. **Jangan** gunakan konfigurasi v3 (`tailwind.config.js`, `postcss.config.js`, `@tailwind base/components/utilities`).
* **Paket Pendukung Versi Terbaru:**
  * `laravel/breeze` (`blade` stack, `--dev`) + `laravel/socialite` (v5.33+)
  * `intervention/image-laravel` (v4.x) — **Wajib API v4:** gunakan `Image::read($file)` + `encodeUsingFormat(Format::WEBP, quality: ...)`, **jangan** memanggil method `toWebp()` milik v3 yang sudah dihapus.
  * `spatie/laravel-sitemap` (v8.x) — bangun sitemap langsung dari query DB (`Sitemap::create()` + `Url::create()`) agar hemat RAM.
  * `laravel/boost` (v2.x, `--dev`) — aktifkan melalui `php artisan boost:install`.

---

## 3. Batasan Keras Infrastruktur Hostinger Business (*Hard Constraints*)

1. **Zero Node.js Runtime di Server Produksi:** Node.js/NPM hanya digunakan di lokal/CI untuk `npm run build`. Server Hostinger hanya melayani file statis hasil build di `public_html/build/`. Jangan pernah mengandalkan proses daemon Node.js, SSR, atau WebSocket server *standby*.
2. **Zero Direct Mod Hosting:** **Dilarang keras** menyediakan fitur unggah atau menyimpan file arsip mod (`.zip`, `.rar`, `.7z`, `.oiv`, `.exe`, `.dll`) di server Hostinger. Semua unduhan mod wajib diarahkan ke URL eksternal HTTPS dari whitelist tepercaya (`drive.google.com`, `mediafire.com`, `github.com`, `nexusmods.com`, `gta5-mods.com`, `gta6-mods.com`, `mega.nz`).
3. **Optimasi Media Ketat:** Seluruh unggahan gambar wajib divalidasi MIME real + dimensi, di-re-encode penuh via `ImageOptimizationService` menjadi `.webp` **≤ 500 KB** dengan nama file acak `Str::ulid() . '.webp'`.
4. **Database Session & Cache:** Wajib menggunakan `SESSION_DRIVER=database` dan `CACHE_STORE=database` (tidak mengandalkan Redis).
5. **Keamanan LiteSpeed Cache:** Header `X-LiteSpeed-Cache-Control: public` hanya boleh dikirim untuk request `GET` tamu (`! Auth::check()`) tanpa token CSRF per-sesi di halaman publik. Seluruh request user login, halaman auth, `/dashboard`, dan `/admin/*` wajib `no-cache`.
6. **Struktur Deployment Terpisah:** Kode inti Laravel berada di `laravel-app/` sejajar dengan `public_html/` (webroot), dengan `public_html/index.php` memanggil `$app->usePublicPath(__DIR__)`, dukungan `APP_PUBLIC_PATH` untuk CLI (`sitemap:generate`), dan symlink `public_html/storage` → `../laravel-app/storage/app/public`.
7. **Kepatuhan Legal & AdSense:** Footer di seluruh halaman wajib mencantumkan *disclaimer* bahwa PusatGTA6.id adalah *unofficial fan site* non-afiliasi Rockstar Games / Take-Two Interactive. Semua kiriman `mods` dan `fan_arts` dari member wajib masuk status `pending` sebelum tampil publik.

---

## 4. Konvensi Penulisan Kode Laravel Modern

* **Validasi Wajib via `FormRequest`:** Jangan pernah meletakkan aturan validasi kompleks di dalam Controller. Seluruh input publik wajib memakai `FormRequest` khusus dengan custom rules (`NotReservedSlug`, `NoBlockedKeywords`, `NoExternalLinksForNewUser`, `TrustedModHostUrl`, `ValidYoutubeUrl`).
* **Anti N+1 Query & Strict Models:** Selalu gunakan *eager loading* (`with([...])`) dengan pemilihan kolom selektif (`select(...)`) dan pagination. Pertahankan `Model::preventLazyLoading(! app()->isProduction())` dan `Model::preventSilentlyDiscardingAttributes(! app()->isProduction())` aktif di lingkungan dev/test.
* **Anti Mass-Assignment:** Definisikan `$fillable` secara eksplisit di setiap Model. Jangan pernah memasukkan `role`, `is_banned`, `reputation_points`, atau `status` moderasi ke `$fillable` yang diisi langsung dari input pengguna publik.
* **Otorisasi & Transaksi Atomik:** Gunakan Laravel Policies (`$this->authorize(...)`) untuk aksi edit/hapus/moderasi/*Best Answer*. Perubahan `reputation_points`, `likes_count`, dan `replies_count` wajib dieksekusi dalam `DB::transaction(...)`.
* **Komponen Blade Modular (`<x-...>`):** Pecah elemen UI berulang ke `resources/views/components/` (layout, navbar, footer, SEO meta, JSON-LD, breadcrumb, badge pangkat, slot iklan/afiliasi).
* **Sanitasi Output Ketat (Anti-XSS):**
  * Gunakan `{{ ... }}` secara default di seluruh file Blade.
  * Konten forum & panduan mod dirender melalui `MarkdownSanitizerService` (`Str::markdown($text, ['html_input' => 'strip', 'allow_unsafe_links' => false])`).
  * `articles.content_html` (khusus admin/moderator) wajib melalui sanitasi HTML allowlist sebelum disimpan.
  * Embed YouTube wajib diekstrak `video_id`-nya via regex 11 karakter dan dirender dari `https://www.youtube-nocookie.com/embed/{id}`.
* **Urutan Routing Aman:** Deklarasikan seluruh rute statis dan aksi (`buat`, `ajukan`, `unggah`) di atas rute berparameter dinamis (`{slug}`, `{category}`), lengkapi parameter dengan `->where(...)`/`->whereIn(...)`, dan tempatkan `Route::fallback(...)` di paling bawah.
* **Bahasa & Pengujian:** Seluruh UI, pesan validasi, dan konten editorial menggunakan Bahasa Indonesia yang jelas dan teknis. Setiap fitur kritis (Auth, anti-spam, reputasi, upload WebP, moderasi) wajib disertai Feature/Unit Test (`php artisan test`).

---

## 5. Skill Usage Rules (Salinan Lengkap dari `docs/MUST_USE_SKILLS.md`)

```markdown
## Skill Usage Rules
- Always follow `ponytail` and `superpowers` workflows before writing production code.
- Run `ui-ux-pro-max` first to generate `DESIGN_SYSTEM.md` for main app layouts; use `frontend-design` when creating distinct public microsite templates in `resources/views/templates/`.
- Apply `laravel/boost` and `laravel-best-practices` for all migrations, controllers, FormRequests, and Blade components.
- Run `differential-review` on all user-generated content (forum threads, replies, JSON payloads) and image upload handlers.
- Apply `seo-audit` and `schema-markup` on all public-facing Blade layouts.
```

> **Catatan Konteks PusatGTA6.id:**
> * File design system disimpan di **`docs/DESIGN_SYSTEM.md`** (dieksekusi di langkah pertama Fase 2 sesuai `docs/TASKS.md`).
> * Penggunaan skill **`frontend-design`** pada repositori ini diterapkan saat merancang variasi visual halaman publik unik portal (seperti Hero Beranda di `resources/views/home.blade.php`, tampilan Ensiklopedia Lore di `resources/views/articles/`, Direktori Mod di `resources/views/mods/`, Galeri Fan Art di `resources/views/gallery/`, dan Peta Leonida di `resources/views/map/`).

---

## 6. Protokol Kerja Agen Sebelum Menulis Kode

1. Baca `docs/TASKS.md` dan kerjakan secara berurutan per fase — **jangan melompati pembuatan `docs/DESIGN_SYSTEM.md`** di awal Fase 2.
2. Ikuti prinsip `ponytail` (solusi paling sederhana yang tuntas tanpa abstraksi berlebih, tanpa memotong validasi keamanan/aksesibilitas) dan disiplin verifikasi `superpowers` (jalankan tes & verifikasi hasil nyata sebelum menyatakan tugas selesai).
3. Jangan membuat atau mengubah kode produksi di luar ruang lingkup fase yang sedang disetujui pengguna.
