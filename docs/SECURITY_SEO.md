# Security Guardrails, Anti-Spam & Technical SEO — PusatGTA6.id

**Versi Dokumen:** 1.0  
**Target Audit Wajib:** Skill `differential-review` (keamanan & UGC) serta `seo-audit` & `schema-markup` (SEO publik)  
**Konteks Paket Versi Terbaru:** Laravel 13, `intervention/image-laravel` v4.x, `spatie/laravel-sitemap` v8.x

---

## 1. Proteksi *Reserved Slugs*

Untuk mencegah tabrakan rute sistem, peniruan akun resmi (*impersonation*), maupun akses tidak sah terhadap endpoint internal, seluruh field *slug* dan *handle* (`users.username`, `articles.slug`, `forum_categories.slug`, `mods.slug`, `fan_arts.slug`) wajib divalidasi terhadap daftar terpusat di `config/reserved_slugs.php` menggunakan aturan `App\Rules\NotReservedSlug` (*case-insensitive*, di-trim, dan dinormalisasi sebelum diperiksa).

### 1.1 Daftar Lengkap *Reserved Slugs* Wajib (`config/reserved_slugs.php`)
* **Sistem & Infrastruktur:** `admin`, `administrator`, `sysadmin`, `root`, `api`, `storage`, `public`, `vendor`, `build`, `assets`, `static`, `media`, `uploads`, `files`, `cdn`, `up`, `health`, `status`, `cron`, `webhooks`, `sitemap`, `sitemap.xml`, `robots`, `robots.txt`, `favicon.ico`, `manifest.json`, `rss`, `feed`
* **Autentikasi & Akun:** `login`, `logout`, `signin`, `signout`, `register`, `signup`, `auth`, `oauth`, `google`, `password`, `forgot-password`, `reset-password`, `verify-email`, `confirm-password`, `dashboard`, `profil`, `profile`, `account`, `akun`, `settings`, `pengaturan`, `u`, `user`, `users`, `member`, `members`
* **Rute Modul & Aksi Portal:** `forum`, `thread`, `threads`, `balasan`, `buat`, `create`, `edit`, `hapus`, `delete`, `mods`, `mod`, `ajukan`, `unduh`, `download`, `galeri`, `gallery`, `unggah`, `upload`, `berita`, `news`, `lore`, `guides`, `guide`, `cheats`, `cheat`, `artikel`, `article`, `peta`, `map`, `cari`, `search`, `interaksi`, `lapor`, `like`, `tag`, `tags`, `kategori`, `category`
* **Halaman Legal & Monetisasi:** `tentang`, `about`, `disclaimer`, `privacy`, `kebijakan-privasi`, `terms`, `ketentuan-layanan`, `kontak`, `contact`, `iklan`, `advertise`, `sponsor`, `sponsored`, `afiliasi`, `affiliate`, `bantuan`, `help`, `support`, `faq`
* **Perlindungan Merek & Impersonasi:** `pusatgta6`, `pusatgta6id`, `official`, `resmi`, `staff`, `moderator`, `modteam`, `owner`, `founder`, `rockstar`, `rockstargames`, `taketwo`, `gta6`, `gtavi`, `leonida`

---

## 2. Keamanan Unggahan Media & Konversi WebP (`intervention/image-laravel` v4)

### 2.1 Kebijakan *Zero Direct Mod Hosting*
* **Larangan Keras:** Aplikasi **tidak menyediakan** endpoint atau input form untuk mengunggah file arsip (`.zip`, `.rar`, `.7z`, `.oiv`, `.exe`, `.dll`, `.asi`).
* **Whitelist Host Unduhan Eksternal (`config/mods.php` + `App\Rules\TrustedModHostUrl`):**
  * Kolom `mods.external_download_url` wajib menggunakan skema `https://` dan host yang cocok dengan daftar tepercaya:
    * `drive.google.com`
    * `mediafire.com`, `www.mediafire.com`
    * `github.com`, `raw.githubusercontent.com`
    * `nexusmods.com`, `www.nexusmods.com`
    * `gta5-mods.com`, `www.gta5-mods.com`, `gta6-mods.com`, `www.gta6-mods.com`
    * `mega.nz`
  * Menolak URL shortener buram (`bit.ly`, `tinyurl.com`, `s.id`, dll.) untuk mencegah penyamaran tautan *malware* atau *phishing*.

### 2.2 Validasi & Pemrosesan Gambar Aman (WebP ≤ 500 KB)
Seluruh unggahan gambar (avatar, thumbnail artikel, screenshot mod, karya *fan art*, thumbnail marker peta) wajib melewati `App\Services\ImageOptimizationService`:

1. **Validasi Input Berlapis di `FormRequest`:**
   * `['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120', 'dimensions:min_width=300,min_height=200,max_width=6000,max_height=6000']`
   * *(Khusus avatar: `min_width=128,min_height=128,max:2048`.)*
2. **Re-Encode Total ke WebP dengan API Intervention Image v4:**
   * Proses decode & encode ulang secara otomatis membuang metadata EXIF/GPS dan menetralisir file *polyglot* (mis. skrip PHP yang disisipkan di header JPEG/PNG).
   * **Perhatian API v4:** Metode `toWebp()` dari v3 telah dihapus di Intervention Image v4. Wajib gunakan `encodeUsingFormat(Format::WEBP, quality: ...)`:
   ```php
   use Illuminate\Http\UploadedFile;
   use Illuminate\Support\Facades\Storage;
   use Illuminate\Support\Str;
   use Intervention\Image\Format;
   use Intervention\Image\Laravel\Facades\Image;

   public function storeAsWebp(UploadedFile $file, string $folder, int $maxWidth = 1600, int $maxBytes = 512000): array
   {
       $image = Image::read($file)->scaleDown(width: $maxWidth);
       $encoded = null;

       foreach ([82, 72, 62, 52, 42] as $quality) {
           $candidate = $image->encodeUsingFormat(Format::WEBP, quality: $quality);
           $encoded = $candidate;
           if (strlen((string) $candidate) <= $maxBytes) {
               break;
           }
       }

       // Jika masih > 500 KB (mis. gambar sangat detail), perkecil dimensi sekali lagi
       if (strlen((string) $encoded) > $maxBytes) {
           $image = $image->scaleDown(width: 1200);
           $encoded = $image->encodeUsingFormat(Format::WEBP, quality: 60);
       }

       $relativePath = sprintf('%s/%s/%s.webp', trim($folder, '/'), now()->format('Y/m'), Str::ulid());
       Storage::disk('public')->put($relativePath, (string) $encoded);

       return [
           'path' => $relativePath,
           'width' => $image->width(),
           'height' => $image->height(),
           'size_kb' => (int) ceil(strlen((string) $encoded) / 1024),
       ];
   }
   ```
3. **Nama File & Proteksi Direktori:**
   * Nama file selalu menggunakan `Str::ulid() . '.webp'` (jangan pernah memakai `$file->getClientOriginalName()`).
   * `.htaccess` pada `public_html/` memblokir eksekusi ekstensi `.php`, `.phtml`, `.phar` di bawah `storage/`.

---

## 3. Sanitasi XSS, Otorisasi, & Keamanan Aplikasi

### 3.1 Pencegahan XSS pada Blade & UGC
* **Aturan Emas Blade:** Gunakan `{{ $value }}` untuk seluruh teks. **Dilarang keras** menggunakan `{!! ... !!}` untuk input pengguna mentah.
* **Konten Forum (`threads.body`, `thread_replies.body`) & Panduan Mod (`mods.install_guide`):**
  * Disimpan sebagai Markdown mentah di database.
  * Dirender melalui `App\Services\MarkdownSanitizerService` memakai engine CommonMark bawaan Laravel dengan konfigurasi aman:
    ```php
    Str::markdown($rawMarkdown, [
        'html_input' => 'strip',
        'allow_unsafe_links' => false,
        'max_nesting_level' => 10,
    ]);
    ```
  * Tambahkan atribut `rel="ugc nofollow noopener noreferrer" target="_blank"` pada seluruh tautan eksternal hasil render UGC (bukan domain `pusatgta6.id`).
* **Konten Artikel Editorial (`articles.content_html`):**
  * Hanya dapat dibuat/diedit oleh role `admin` dan `moderator`.
  * Sebelum disimpan ke database, wajib melewati sanitasi *HTML allowlist* (tag struktural aman: `h2`, `h3`, `h4`, `p`, `ul`, `ol`, `li`, `strong`, `em`, `blockquote`, `code`, `pre`, `table`, `thead`, `tbody`, `tr`, `th`, `td`, `a[href|title|rel|target]`, `img[src|alt|width|height|loading]`, `figure`, `figcaption`). Tag `<script>`, `<style>`, `<iframe>` sembarangan, dan atribut `on*` (`onclick`, `onerror`, dll.) wajib dibuang.
* **Embed Video YouTube (`mods.youtube_url`):**
  * Ekstrak 11 karakter `video_id` dengan regex ketat (`/^[a-zA-Z0-9_-]{11}$/`) dari host `youtube.com` / `youtu.be`.
  * Render hanya sebagai `<iframe src="https://www.youtube-nocookie.com/embed/{{ $videoId }}" ... loading="lazy" allowfullscreen></iframe>`.

### 3.2 Otorisasi & Keamanan Data
* **Laravel Policies:** Seluruh aksi ubah/hapus thread, balasan, penetapan *Best Answer*, dan moderasi wajib melewati Policy (`$this->authorize(...)`).
* **Anti Mass-Assignment:** Setiap Model mendefinisikan `$fillable` eksplisit (hindari `$guarded = []` terutama pada `User` agar `role`, `is_banned`, dan `reputation_points` tidak pernah dapat disuntik dari request user).
* **Pencegahan Manipulasi Reputasi:**
  * Pengguna dilarang menyukai (`like`) balasan atau *fan art* milik sendiri.
  * Pembuat thread dilarang memilih balasannya sendiri sebagai *Best Answer*.
  * Perubahan `reputation_points` dan `likes_count` dieksekusi di dalam `DB::transaction(...)` agar konsisten terhadap *race condition*.
* **Proteksi Cookie & Sesi:** Di produksi wajib `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`.

---

## 4. Pertahanan Anti-Spam Forum & Form Publik

### 4.1 Rate Limiting (`RateLimiter::for(...)` di `AppServiceProvider`)
| Limiter Name | Batas | Kunci | Tujuan |
| :--- | :--- | :--- | :--- |
| `auth` | 10 percobaan / menit | IP + email | Mencegah *brute force* login & reset password |
| `create-thread` | 3 thread / 10 menit (dan maks 10 / hari untuk akun < 7 hari) | `user_id` | Mencegah spam banjir topik baru |
| `create-reply` | 10 balasan / 5 menit | `user_id` | Mencegah *flooding* balasan |
| `submit-ugc` | 3 kiriman / jam | `user_id` | Membatasi spam antrean moderasi Mod & Fan Art |
| `toggle-like` | 30 aksi / menit | `user_id` | Mencegah *bot spam* upvote |
| `report-content` | 5 laporan / 10 menit | `user_id` | Mencegah penyalahgunaan tombol lapor |
| `search` | 30 pencarian / menit | IP | Mencegah serangan beban query `FULLTEXT`/`LIKE` |
| `download-mod` | 20 klik / menit | IP | Mencegah manipulasi `downloads_count` |

### 4.2 Filter Kata Terlarang (`App\Rules\NoBlockedKeywords`)
* Dijalankan pada seluruh `FormRequest` publik: judul & isi thread, balasan forum, judul/summary/guide mod, judul/caption *fan art*, dan bio profil.
* Daftar pola disimpan di `config/moderation.php` (mencakup kata kunci spam judi online/slot/togel/pinjol ilegal khas Indonesia, phishing, ujaran kebencian berat, dan konten NSFW yang melanggar kebijakan AdSense).
* Sebelum pencocokan, teks dinormalisasi (huruf kecil, hapus karakter pemisah tersembunyi/zero-width, substitusi *leetspeak* dasar seperti `0→o`, `1→i`, `3→e`, `4→a`, `5→s`) agar tidak mudah diakali spammer.

### 4.3 Pembatasan Tautan Eksternal untuk Akun Baru (< 3 Hari)
* Rule `App\Rules\NoExternalLinksForNewUser` diterapkan pada `StoreThreadRequest`, `UpdateThreadRequest`, dan `StoreReplyRequest`.
* Jika `$user->created_at->gt(now()->subDays(3))` dan `$user->role === UserRole::User`:
  * Sistem mendeteksi pola URL (`https?://`, `www\.`, maupun domain pendek `\.[a-z]{2,6}/`) di dalam `body` dan `title`.
  * Tautan internal ke `pusatgta6.id` tetap diizinkan; tautan eksternal ditolak dengan pesan validasi ramah: *"Akun baru (< 3 hari) belum diizinkan menyertakan tautan eksternal untuk mencegah spam."*

### 4.4 Moderasi Pra-Publikasi & Keamanan Google AdSense
* **Antrean Wajib `pending`:** Semua kiriman `mods` dan `fan_arts` dari role `user` tidak pernah langsung tampil publik atau masuk `sitemap.xml` sebelum moderator/admin mengubah status menjadi `approved`.
* **Honeypot Ringan:** Form login/register manual dan form publik dilengkapi field tersembunyi (`website_hp`) yang harus kosong untuk menyaring *bot* sederhana.

---

## 5. Standar Technical SEO, OpenGraph & Rich Snippets

### 5.1 Meta Tag Dinamis & Aturan Indeksasi (`<x-seo-meta>`)
Setiap halaman Blade memanggil komponen `<x-seo-meta>` dengan standar:
* `<title>`: Maksimal 60 karakter, format `{{ $title }} — PusatGTA6.id` (beranda: `PusatGTA6.id — Portal Berita, Lore, Forum, Mod & Peta GTA 6 Indonesia`).
* `<meta name="description">`: 140–160 karakter unik per halaman (fallback otomatis dari `Str::limit(strip_tags($excerpt), 155)`).
* `<link rel="canonical" href="{{ $canonicalUrl }}">`: Wajib absolut HTTPS `https://pusatgta6.id/...` tanpa parameter *tracking* (`utm_*`, `fbclid`).
* **Kontrol `robots`:**
  * `index, follow`: Beranda, Artikel (`published`), Indeks & Kategori Forum, Thread Forum (tidak terhapus), Mod (`approved`), Galeri (`approved`), Peta Leonida, Halaman Legal.
  * `noindex, follow`: `/cari`, halaman paginasi filter query parameter ganda (`?sort=popular&category=...`), halaman profil user yang belum punya kontribusi.
  * `noindex, nofollow`: `/login`, `/register`, `/forgot-password`, `/dashboard`, `/profil/edit`, `/admin/*`.
* **Struktur Heading HTML:** Tepat satu `<h1>` per halaman; sub-bagian berurutan (`<h2>` → `<h3>`) tanpa lompatan level demi SEO & aksesibilitas.

### 5.2 OpenGraph (*Preview* WhatsApp, Telegram, Discord) & Twitter Card
```html
<meta property="og:locale" content="id_ID">
<meta property="og:type" content="{{ $ogType ?? 'website' }}">
<meta property="og:site_name" content="PusatGTA6.id">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $ogImage }}">
```
> **Tips Preview WhatsApp/Telegram:** Pastikan `$ogImage` selalu berupa URL absolut `https://pusatgta6.id/...`, ukuran file **< 300 KB**, dan sediakan fallback statis `/images/og-default.jpg` (1200×630, JPG/WebP terkompresi) apabila thread forum atau halaman tidak memiliki thumbnail khusus.

### 5.3 Standar *JSON-LD Schema Markup* (`<x-json-ld>`)
Semua JSON-LD di-encode menggunakan `Js::from(...)` atau `json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)` agar aman dari injeksi `</script>`.

1. **Beranda (`/`):** `WebSite` (dengan `potentialAction` → `SearchAction` menuju `/cari?q={search_term_string}`) + `Organization`.
2. **Seluruh Halaman Dalam:** `BreadcrumbList` sesuai urutan navigasi halaman.
3. **Halaman Artikel (`/berita/{slug}`, `/lore/{slug}`, `/guides/{slug}`, `/cheats/{slug}`):** Schema `Article` (atau `NewsArticle` khusus kategori `news`):
   * `headline`, `description`, `image`, `datePublished`, `dateModified`, `author` (`Person`), `publisher` (`Organization` dengan logo), `mainEntityOfPage`, `inLanguage: "id-ID"`.
4. **Halaman Thread Forum Kategori Q&A (`allow_best_answer = true`, mis. *Tanya Jawab & Panduan* & *Diskusi Teknis PC*):** Schema **`QAPage`**:
   * `mainEntity` bertipe `Question` (`name`, `text`, `answerCount`, `datePublished`, `author`).
   * Jika memiliki *Best Answer*: sertakan objek `acceptedAnswer` (`@type: Answer`, `text`, `upvoteCount`, `datePublished`, `url`, `author`).
   * Sertakan hingga 5 balasan teratas lainnya di `suggestedAnswer`.
5. **Halaman Thread Forum Kategori Diskusi Umum (`allow_best_answer = false`):** Schema **`DiscussionForumPosting`**:
   * `headline`, `text`, `author`, `datePublished`, `interactionStatistic` (`CommentAction` dengan `replies_count`), dan daftar `comment` ringkas.
6. **Halaman Detail Mod (`/mods/{slug}`):** Schema `SoftwareApplication` / `CreativeWork` dengan `name`, `author` (`creator_name`), `applicationCategory: "GameModification"`, `softwareVersion` (`game_version`), `image`, dan `url`.

### 5.4 Otomasi `sitemap.xml` (`spatie/laravel-sitemap` v8) & `robots.txt`
* **Artisan Command:** `app/Console/Commands/GenerateSitemapCommand.php` (`php artisan sitemap:generate`).
* **Strategi Generasi (Query DB Langsung — Cepat & Hemat RAM di Shared Hosting):**
  Jangan gunakan crawler HTTP pada shared hosting; bangun sitemap langsung dari database menggunakan `Sitemap::create()` + `Url::create()` dan `chunk(500)`:
  ```php
  use App\Models\Article;
  use App\Models\FanArt;
  use App\Models\ForumCategory;
  use App\Models\Mod;
  use App\Models\Thread;
  use Spatie\Sitemap\Sitemap;
  use Spatie\Sitemap\Tags\Url;

  $sitemap = Sitemap::create()
      ->add(Url::create(route('home'))->setPriority(1.0)->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY))
      ->add(Url::create(route('articles.index', 'berita'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY))
      ->add(Url::create(route('articles.index', 'lore'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
      ->add(Url::create(route('articles.index', 'guides'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
      ->add(Url::create(route('articles.index', 'cheats'))->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
      ->add(Url::create(route('forum.index'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_HOURLY))
      ->add(Url::create(route('mods.index'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY))
      ->add(Url::create(route('gallery.index'))->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY))
      ->add(Url::create(route('map.index'))->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY));

  // Tambahkan seluruh published articles, forum categories, active threads, approved mods, & approved fan arts via chunk(500)
  // ...

  $sitemap->writeToFile(public_path('sitemap.xml'));
  ```
* **Jadwal Cron Job:**
  * Terdaftar di `routes/console.php`: `Schedule::command('sitemap:generate')->everySixHours()->withoutOverlapping();`
  * Dijalankan oleh Cron Job hPanel Hostinger (`schedule:run` setiap menit, atau langsung setiap 6 jam: `0 */6 * * *`).
* **`public_html/robots.txt`:**
  ```text
  User-agent: *
  Disallow: /admin
  Disallow: /dashboard
  Disallow: /profil/edit
  Disallow: /login
  Disallow: /register
  Disallow: /cari
  Disallow: /interaksi/
  Disallow: /auth/

  Sitemap: https://pusatgta6.id/sitemap.xml
  ```

### 5.5 Kepatuhan Disclaimer Resmi (Wajib di Footer Seluruh Halaman)
Komponen `resources/views/components/footer.blade.php` wajib menampilkan keterangan hukum berikut secara terbaca:
> **Disclaimer:** PusatGTA6.id adalah portal komunitas penggemar independen (*unofficial fan site*) berbahasa Indonesia dan tidak berafiliasi, disponsori, atau disahkan oleh Rockstar Games maupun Take-Two Interactive Software, Inc. Seluruh merek dagang, logo, dan aset *Grand Theft Auto VI* adalah milik pemilik hak cipta masing-masing.
