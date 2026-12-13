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

===

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.6. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
