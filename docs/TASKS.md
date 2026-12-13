# Phased Execution Checklist — PusatGTA6.id

**Target Roadmap MVP:** 3 Minggu (4 Fase Berurutan)  
**Aturan Eksekusi Wajib:** Selalu ikuti alur kerja `ponytail` & `superpowers`, patuhi standar versi stabil terbaru (Desember 2026), dan jangan lompat fase sebelum kriteria selesai (*Definition of Done*) fase sebelumnya terpenuhi.

---

## Pra-Syarat Eksekusi (Verifikasi Skill & Lingkungan)

- [ ] Verifikasi versi PHP lokal ≥ 8.3 (disarankan **PHP 8.4**), Composer terbaru, Node.js LTS + NPM (hanya untuk build Vite lokal), dan MySQL 8.0+ / MariaDB terbaru.
- [ ] Verifikasi ketersediaan seluruh skill wajib dari `docs/MUST_USE_SKILLS.md`:
  - Workflow: `ponytail`, `superpowers`
  - UI/UX: `ui-ux-pro-max`, `frontend-design`
  - Laravel: `laravel/boost` (dipasang di Fase 1 via Composer), `laravel-specialist` / `laravel-best-practices`
  - Keamanan & SEO: `differential-review`, `seo-audit`, `schema-markup`
- [ ] Siapkan kredensial Google Cloud OAuth 2.0 (`GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, redirect URI lokal & `https://pusatgta6.id/auth/google/callback`) serta kredensial SMTP Hostinger.

---

## Fase 1: Inisialisasi Laravel Terbaru, Database, Google Socialite Auth & Migrasi
*(Target: Minggu 1 — Hari 1–3 | Skill aktif: `ponytail`, `superpowers`, `laravel/boost`, `laravel-best-practices`)*

### 1.1 Inisialisasi Proyek & Paket Versi Stabil Terbaru
- [ ] Buat proyek Laravel versi stabil terbaru (Laravel 13.x) tanpa mengunci versi lama (`composer create-project laravel/laravel .` pada direktori kerja yang bersih tanpa menimpa `docs/` dan `AGENTS.md`).
- [ ] Pasang paket dev & produksi versi stabil terbaru:
  - `composer require laravel/breeze laravel/boost --dev`
  - `composer require laravel/socialite intervention/image-laravel spatie/laravel-sitemap`
- [ ] Jalankan `php artisan boost:install` untuk mengaktifkan konteks konvensi resmi Laravel bagi AI agent.
- [ ] Instal scaffolding auth Blade: `php artisan breeze:install blade`.
- [ ] Pastikan konfigurasi frontend memakai **Tailwind CSS v4+** (`npm install tailwindcss @tailwindcss/vite alpinejs leaflet`), hapus file legacy `tailwind.config.js` dan `postcss.config.js` jika terbuat oleh Breeze, lalu konfigurasi `vite.config.js` dan `resources/css/app.css` (`@import "tailwindcss";`, `@source`, `@theme`) sesuai `docs/ARCHITECTURE.md`.
- [ ] Konfigurasi `.env` lokal: koneksi MySQL, `APP_LOCALE=id`, `APP_TIMEZONE=Asia/Jakarta`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `FILESYSTEM_DISK=public`, kredensial Google OAuth, dan konfigurasi SMTP Hostinger.

### 1.2 Konfigurasi Inti, Middleware & Guardrails Dasar
- [ ] Daftarkan alias middleware (`role`, `not-banned`, `lscache`) dan routing di `bootstrap/app.php` (tanpa Kernel legacy).
- [ ] Aktifkan `Model::preventLazyLoading(! app()->isProduction())`, `Model::preventSilentlyDiscardingAttributes(! app()->isProduction())`, morph map eksplisit (`thread_reply`, `fan_art`, `thread`, `mod`), binding opsional `APP_PUBLIC_PATH`, dan seluruh `RateLimiter::for(...)` di `AppServiceProvider`.
- [ ] Buat file konfigurasi `config/reserved_slugs.php`, `config/moderation.php`, dan `config/mods.php` (whitelist host unduhan eksternal).
- [ ] Buat seluruh PHP Enums (`ArticleCategory`, `ForumCategory`/helper, `ModCategory`, `FanArtStyle`, `MapMarkerCategory`, `ModerationStatus`, `UserRole`, `UserRank`).
- [ ] Buat seluruh Custom Validation Rules (`NotReservedSlug`, `NoBlockedKeywords`, `NoExternalLinksForNewUser`, `TrustedModHostUrl`, `ValidYoutubeUrl`).

### 1.3 Skema Database, Model & Seeder
- [ ] Buat seluruh file migrasi sesuai `docs/DATABASE.md` (termasuk urutan FK `threads` → `thread_replies` → tambah FK `threads.best_answer_reply_id`, seluruh *composite index*, dan *FULLTEXT index*).
- [ ] Buat seluruh 11 Model Eloquent (`User`, `Article`, `ForumCategory`, `Thread`, `ThreadReply`, `Mod`, `FanArt`, `MapMarker`, `Like`, `ContentReport`, `SponsoredSlot`) dengan `$fillable` eksplisit, casts (`array`, Enum, datetime), relasi lengkap, dan accessor `rank` di `User`.
- [ ] Buat `AdminUserSeeder`, `ForumCategorySeeder` (5 kategori wajib), dan `SampleContentSeeder` (non-produksi).
- [ ] Jalankan `php artisan migrate:fresh --seed` dan pastikan berjalan tanpa error.

### 1.4 Autentikasi Google Socialite & Layanan Inti
- [ ] Implementasikan `GoogleAuthController` (`/auth/google/redirect` & `/auth/google/callback`) dengan penanganan linking email yang sudah ada, pembuatan `username` unik bebas *reserved slug*, cek `is_banned`, dan regenerasi sesi.
- [ ] Tambahkan cookie penanda non-sensitif `pusatgta6_auth=1` saat login (dan hapus saat logout) untuk integrasi bypass LiteSpeed Cache.
- [ ] Implementasikan core services: `ImageOptimizationService` (API Intervention Image v4 `encodeUsingFormat(Format::WEBP)` ≤ 500 KB), `MarkdownSanitizerService`, `ReputationService`, dan `LiteSpeedPurgeService`.
- [ ] Tulis Feature Test Fase 1: login/register Breeze, simulasi callback Google Socialite (mock), proteksi *reserved slug* username, dan unit test `ImageOptimizationService` + `ReputationService`.

**Definition of Done Fase 1:** Migrasi & seeder bersih, auth email & Google OAuth berfungsi, `php artisan test` lulus 100%, tidak ada lazy loading error.

---

## Fase 2: Design System (`ui-ux-pro-max`) & Komponen Layout Utama
*(Target: Minggu 1 — Hari 4–5 | Skill aktif: `ui-ux-pro-max` WAJIB PERTAMA, `ponytail`, `laravel-best-practices`)*

- [ ] **[LANGKAH PERTAMA WAJIB FASE FRONTEND]** Jalankan skill **`ui-ux-pro-max`** untuk merancang dan menghasilkan file **`docs/DESIGN_SYSTEM.md`** yang mendefinisikan palet warna *dark mode* PusatGTA6.id (tema neon-noir Leonida/Vice City kontras tinggi WCAG 2.1 AA), skala tipografi, token spasi, radius, elevasi, state interaktif, dan spesifikasi komponen UI *mobile-first*.
- [ ] Implementasikan seluruh token `@theme` dari `docs/DESIGN_SYSTEM.md` ke `resources/css/app.css` (Tailwind CSS v4 CSS-first) serta utilitas tipografi *prose dark mode* untuk artikel & balasan forum.
- [ ] Bangun layout Blade utama:
  - [ ] `resources/views/layouts/app.blade.php` (publik dark mode, `@vite`, `<x-seo-meta>`, `<x-json-ld>`, navbar, footer)
  - [ ] `resources/views/layouts/guest.blade.php` (auth pages)
  - [ ] `resources/views/layouts/admin.blade.php` (sidebar navigasi admin & moderasi)
- [ ] Bangun komponen Blade reusable (`resources/views/components/`):
  - [ ] `<x-navbar>` (desktop + drawer mobile Alpine.js, tombol pencarian, menu user + badge pangkat atau tombol "Masuk dengan Google")
  - [ ] `<x-footer>` (navigasi legal + **Disclaimer Unofficial Fan Site** wajib)
  - [ ] `<x-seo-meta>` & `<x-json-ld>`
  - [ ] `<x-breadcrumb>`, `<x-badge-rank>`, `<x-flash-toast>`, `<x-empty-state>`
  - [ ] `<x-ad-slot>`, `<x-affiliate-card>`, `<x-sponsored-banner>` (CLS-safe, `rel="sponsored nofollow noopener"`)
- [ ] Sesuaikan tampilan halaman auth Breeze (`login`, `register`, `forgot-password`, `reset-password`, `verify-email`) ke tema *dark mode* dari `docs/DESIGN_SYSTEM.md` dengan CTA dominan **"Masuk dengan Google"**.
- [ ] Implementasikan halaman statis legal & info (`PageController`): `/tentang`, `/disclaimer`, `/kebijakan-privasi`, `/ketentuan-layanan`, `/kontak`, `/iklan`, serta halaman error kustom (`403`, `404`, `429`, `500`).
- [ ] Verifikasi `npm run build` sukses tanpa warning dan tampilan responsif di viewport mobile (375px), tablet (768px), dan desktop (1280px).

**Definition of Done Fase 2:** `docs/DESIGN_SYSTEM.md` tersedia, seluruh layout & komponen dasar konsisten dengan token Tailwind v4, aset terkompilasi bersih via Vite.

---

## Fase 3: Implementasi Fitur Inti & Halaman Publik
*(Target: Minggu 2 s/d Minggu 3 Hari 3 | Skill aktif: `frontend-design` untuk variasi visual halaman showcase publik unik, `laravel-best-practices`, `ponytail`)*

### 3A. Beranda, Artikel/Lore/Panduan/Cheat & Pencarian Global
- [ ] Gunakan skill **`frontend-design`** saat merancang variasi estetika unik untuk tampilan *showcase* publik utama (Hero Beranda Portal, Halaman Ensiklopedia Lore/Karakter dengan *infobox*, Showcase Direktori Mod, dan Galeri Fan Art) sambil tetap konsisten dengan token `docs/DESIGN_SYSTEM.md`.
- [ ] Implementasikan `HomeController` (`/`) dengan query ter-cache (hero artikel *featured*, berita/lore terbaru, diskusi forum aktif, sorotan mod, sorotan fan art, promo Peta Leonida, dan *sponsored banner*).
- [ ] Implementasikan `ArticleController` untuk `/berita`, `/lore`, `/guides`, `/cheats` serta detail `/{section}/{slug}` lengkap dengan *infobox* dinamis dari `meta_json`, daftar isi otomatis (H2/H3), artikel terkait, tombol bagikan, dan JSON-LD `Article`/`NewsArticle`.
- [ ] Implementasikan `SearchController` (`/cari`) lintas Artikel, Forum, Mod, dan Galeri dengan tab filter dan header `noindex, follow`.

### 3B. Forum Diskusi Komunitas (`/forum`)
- [ ] Implementasikan `ForumController` (`/forum` dan `/forum/{category:slug}`) dengan eager loading, filter (Terbaru, Terpopuler, Belum Terjawab), tampilan *pinned* & *sponsored thread*.
- [ ] Implementasikan `ThreadController`:
  - [ ] Detail thread `/forum/{category:slug}/{thread}-{slug?}` + redirect `301` jika slug tidak canonical.
  - [ ] Form buat & edit thread (`StoreThreadRequest`, `UpdateThreadRequest`) dengan validasi anti-spam (`NoBlockedKeywords`, `NoExternalLinksForNewUser`, `throttle:create-thread`) dan preview Markdown Alpine.js.
  - [ ] Render JSON-LD `QAPage` (untuk kategori `allow_best_answer = true`) dan `DiscussionForumPosting` (untuk kategori lain).
- [ ] Implementasikan `ThreadReplyController`:
  - [ ] Balas thread & *nested reply* maksimal 1 level (`parent_id`), sinkronisasi `replies_count` & `last_activity_at`.
  - [ ] Aksi tandai **Best Answer** (`ThreadPolicy`), perbarui `threads.best_answer_reply_id`, `is_best_answer`, dan berikan `+15` poin reputasi via `ReputationService`.
- [ ] Implementasikan `LikeController` (toggle upvote balasan forum & fan art secara atomik via Alpine.js `fetch`, pencegahan *self-like* & *double-like*) serta `ReportController` (`/interaksi/lapor`).

### 3C. Direktori & Kurasi Mod (`/mods`)
- [ ] Implementasikan `ModController`:
  - [ ] Katalog `/mods` (hanya `status = approved`) dengan filter kategori (`kendaraan`, `grafis`, `script`, `map`, `qol`), pencarian, dan urutkan (Terbaru / Terpopuler).
  - [ ] Halaman detail `/mods/{mod:slug}`: galeri screenshot WebP + lightbox Alpine.js, embed YouTube aman (`youtube-nocookie.com`), spesifikasi versi gim & kreator, panduan instalasi Markdown aman, dan JSON-LD `SoftwareApplication`.
  - [ ] Rute unduh eksternal `/mods/{mod:slug}/unduh` (rate-limited, increment `downloads_count`, redirect `302` ke `external_download_url` dengan catatan tautan eksternal).
  - [ ] Form "Ajukan Mod" (`/mods/ajukan`, `StoreModRequest`): validasi `TrustedModHostUrl`, `ValidYoutubeUrl`, unggah 1–4 screenshot dikonversi otomatis ke WebP ≤ 500 KB, simpan dengan status `pending`.

### 3D. Galeri Fan Art & Virtual Photography (`/galeri`)
- [ ] Implementasikan `FanArtController`:
  - [ ] Grid responsif `/galeri` (`status = approved`) dengan filter `style_category` dan urutan (Terbaru / Terpopuler).
  - [ ] Halaman detail `/galeri/{fanArt:slug}` dengan OpenGraph shareable, tombol upvote Alpine.js, dan tautan profil sosial kreator.
  - [ ] Form "Unggah Karya" (`/galeri/unggah`, `StoreFanArtRequest`): konversi otomatis WebP ≤ 500 KB via `ImageOptimizationService`, simpan dengan status `pending`.

### 3E. Peta Interaktif Leonida (`/peta`)
- [ ] Implementasikan `MapController`: view `/peta` dan endpoint JSON ter-cache `/peta/markers.json`.
- [ ] Implementasikan `resources/js/leonida-map.js` menggunakan **Leaflet.js v1.9.4** (`L.CRS.Simple`), aset peta kustom Leonida WebP, filter kategori pin via Alpine.js, pencarian lokasi instan, popup detail + link artikel panduan terkait, dan penyimpanan status "Sudah Ditemukan" di `localStorage`.

### 3F. Dashboard Member & Profil Publik
- [ ] Implementasikan `ProfileController`:
  - [ ] `/dashboard`: ringkasan pangkat & poin reputasi, daftar thread saya, dan status kiriman Mod/Fan Art (`pending`/`approved`/`rejected` beserta alasan penolakan).
  - [ ] `/profil/edit`: ubah nama, `username` (cek `NotReservedSlug`), bio, avatar WebP, tautan sosial (`social_links_json`), dan opsi atur password bagi pengguna Google OAuth.
  - [ ] `/u/{username}`: halaman profil publik dengan lencana pangkat Leonida, daftar thread & fan art yang disetujui.
- [ ] Tulis Feature Test Fase 3 untuk alur kritis: buat thread, anti-spam akun baru < 3 hari, kata terlarang, Best Answer + poin reputasi, submit mod + validasi whitelist host, upload fan art WebP, toggle like anti-duplikat.

**Definition of Done Fase 3:** Seluruh modul publik (Beranda, Artikel/Lore/Panduan/Cheat, Forum, Mod, Galeri, Peta, Profil, Pencarian) berjalan end-to-end dan lulus seluruh Feature Test.

---

## Fase 4: Panel Admin/Moderasi, Audit Keamanan & SEO, dan Deployment Hostinger
*(Target: Minggu 3 — Hari 4–7 | Skill aktif: `differential-review`, `seo-audit`, `schema-markup`, `verification-before-completion`)*

### 4A. Panel Admin & Moderasi (`/admin`)
- [ ] Implementasikan `Admin\DashboardController`: ringkasan metrik (jumlah antrean `pending` Mod, Fan Art, `content_reports` terbuka, statistik user & thread) + tombol manual trigger `sitemap:generate` & pembersihan cache (khusus `admin`).
- [ ] Implementasikan `Admin\ArticleAdminController`: CRUD penuh Artikel (`news`, `lore`, `guide`, `cheat`), upload thumbnail WebP, editor `meta_json` (*infobox* terstruktur & SEO override), sanitasi `content_html`, publish/draft, dan auto-purge LiteSpeed Cache.
- [ ] Implementasikan `Admin\ModModerationController` & `Admin\FanArtModerationController`: antrean `pending`, preview detail & verifikasi tautan eksternal, aksi `approve` (+reputasi ke pengirim & purge cache) atau `reject` (wajib isi `rejection_reason`).
- [ ] Implementasikan `Admin\ForumModerationController`: pin/unpin, lock/unlock, tandai `is_sponsored`, hapus thread/balasan spam, serta antrean penyelesaian `content_reports`.
- [ ] Implementasikan `Admin\MapMarkerAdminController`: CRUD pin Peta Leonida (pemilihan koordinat visual via klik peta Leaflet di form admin) + invalidasi cache `/peta/markers.json`.
- [ ] Implementasikan `Admin\UserAdminController` (ban/unban user, ubah role khusus `admin`) dan `Admin\SponsoredSlotController` (CRUD banner sponsor & afiliasi khusus `admin`).

### 4B. Audit Keamanan Wajib (`differential-review`)
- [ ] Jalankan skill **`differential-review`** pada seluruh handler UGC (`ThreadController`, `ThreadReplyController`, `ModController`, `FanArtController`, `ProfileController`), `FormRequest`, `ImageOptimizationService`, `MarkdownSanitizerService`, dan `LiteSpeedCacheHeaders`.
- [ ] Pastikan temuan audit nol celah kritis/tinggi:
  - [ ] Tidak ada `{!! !!}` pada input mentah pengguna; XSS payload di forum/mod/profil tersanitasi penuh.
  - [ ] Tidak ada celah mass-assignment (`role`, `is_banned`, `reputation_points`, `status`).
  - [ ] Unggahan gambar poliglot / MIME palsu ditolak dan semua gambar tersimpan sebagai WebP ≤ 500 KB dengan nama ULID acak.
  - [ ] *Reserved slugs* tidak dapat diklaim di username maupun slug konten.
  - [ ] Rate limiting (`throttle`) dan pembatasan link akun < 3 hari terverifikasi aktif.
  - [ ] Respons LiteSpeed Cache tidak pernah menyimpan halaman user yang sedang login atau membocorkan CSRF token.

### 4C. Audit Technical SEO & Sitemap (`seo-audit` & `schema-markup`)
- [ ] Implementasikan `GenerateSitemapCommand` (`php artisan sitemap:generate`) menggunakan `spatie/laravel-sitemap` v8 dan jadwalkan setiap 6 jam di `routes/console.php`.
- [ ] Buat file statis `public/robots.txt` dan gambar fallback OpenGraph `public/images/og-default.jpg` (1200×630, < 300 KB).
- [ ] Jalankan skill **`seo-audit`** dan **`schema-markup`** pada seluruh layout dan halaman publik utama (`/`, `/lore/...`, `/guides/...`, `/forum/...`, `/mods/...`, `/galeri/...`, `/peta`):
  - [ ] Validasi struktur heading (`H1` tunggal, hierarki bersih), `canonical`, `robots`, dan `alt` gambar.
  - [ ] Validasi JSON-LD (`Article`, `QAPage`, `DiscussionForumPosting`, `BreadcrumbList`, `WebSite`, `SoftwareApplication`) tanpa error sintaks.
  - [ ] Verifikasi *OpenGraph preview* untuk WhatsApp, Telegram, dan X.
  - [ ] Verifikasi *disclaimer unofficial fan site* tampil jelas di footer setiap halaman dan slot iklan AdSense tidak tampil di halaman auth/admin/error.

### 4D. Verifikasi Akhir & Deployment ke Hostinger Business
- [ ] Jalankan seluruh rangkaian uji lokal: `php artisan test`, cek N+1 query di seluruh halaman utama, dan `npm run build` tanpa error.
- [ ] Siapkan lingkungan Hostinger Business di hPanel:
  - [ ] Pilih **PHP 8.4** (atau 8.3+) dan aktifkan ekstensi wajib (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`/`imagick`, `intl`, `xml`).
  - [ ] Buat database MySQL + user, akun email `noreply@pusatgta6.id`, dan aktifkan SSL HTTPS penuh untuk `pusatgta6.id`.
- [ ] Deploy kode ke struktur `~/domains/pusatgta6.id/laravel-app/` dan salin aset publik (termasuk `build/`) ke `~/domains/pusatgta6.id/public_html/`.
- [ ] Sesuaikan `public_html/index.php`, `public_html/.htaccess`, dan `.env` produksi (`APP_ENV=production`, `APP_DEBUG=false`, `APP_PUBLIC_PATH`, `SESSION_SECURE_COOKIE=true`).
- [ ] Jalankan via SSH menggunakan biner PHP yang tepat (`/opt/alt/php84/usr/bin/php`):
  - [ ] `composer install --no-dev --optimize-autoloader`
  - [ ] `php artisan migrate --force && php artisan db:seed --class=ForumCategorySeeder --force && php artisan db:seed --class=AdminUserSeeder --force`
  - [ ] `php artisan storage:link` (verifikasi symlink `public_html/storage` mengarah ke `../laravel-app/storage/app/public`)
  - [ ] `php artisan optimize && php artisan sitemap:generate`
- [ ] Daftarkan Cron Job di hPanel Hostinger (`* * * * * /opt/alt/php84/usr/bin/php /home/{user}/domains/pusatgta6.id/laravel-app/artisan schedule:run >> /dev/null 2>&1`).
- [ ] Lakukan *smoke test* produksi: akses HTTPS canonical (`www` → non-`www`), uji Google OAuth login & logout, uji header LiteSpeed Cache untuk guest vs auth, cek `/sitemap.xml` & `/robots.txt`, uji unggah gambar WebP, dan pastikan `storage/*.php` mengembalikan `403 Forbidden`.

**Definition of Done Fase 4:** Situs aktif di `https://pusatgta6.id`, seluruh audit keamanan & SEO bersih, cron `sitemap.xml` berjalan, dan seluruh *smoke test* produksi lulus.
