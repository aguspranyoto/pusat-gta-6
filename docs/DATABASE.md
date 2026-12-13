# Database Schema & JSON Contracts — PusatGTA6.id

**Versi Dokumen:** 1.0  
**Target DBMS:** MySQL 8.0+ / MariaDB terbaru (Hostinger Business)  
**Engine & Charset Standar:** `InnoDB`, `utf8mb4`, collation `utf8mb4_unicode_ci` (mendukung emoji penuh pada diskusi forum & caption galeri).

---

## 1. Diagram Relasi Entitas (ERD Ringkas)

```mermaid
erDiagram
    users ||--o{ articles : authors
    users ||--o{ threads : creates
    users ||--o{ thread_replies : writes
    users ||--o{ mods : submits
    users ||--o{ fan_arts : uploads
    users ||--o{ likes : gives
    users ||--o{ content_reports : reports
    forum_categories ||--o{ threads : categorizes
    threads ||--o{ thread_replies : contains
    thread_replies ||--o{ thread_replies : replies_to
    users ||--o{ map_markers : manages
```

---

## 2. Tabel Sistem Bawaan Laravel (Wajib untuk Hostinger)

Seluruh tabel sistem di bawah menggunakan migrasi bawaan Laravel 13 agar `SESSION_DRIVER=database` dan `CACHE_STORE=database` berjalan stabil tanpa Redis:
1. `sessions` (`id`, `user_id` indexed, `ip_address`, `user_agent`, `payload`, `last_activity` indexed)
2. `cache` (`key` PK, `value`, `expiration` indexed) & `cache_locks` (`key` PK, `owner`, `expiration`)
3. `password_reset_tokens` (`email` PK, `token`, `created_at`)
4. `jobs`, `job_batches`, `failed_jobs` (cadangan apabila tugas latar belakang diaktifkan via `queue:work --stop-when-empty`)

---

## 3. Skema Detail Tabel Domain (MySQL)

> **Catatan Urutan Migrasi:** Karena `threads.best_answer_reply_id` merujuk ke `thread_replies.id` dan `thread_replies.thread_id` merujuk ke `threads.id`, buat tabel `threads` terlebih dahulu tanpa constraint FK pada `best_answer_reply_id`, buat tabel `thread_replies`, lalu tambahkan FK `best_answer_reply_id` (`nullOnDelete`) pada migrasi terpisah/lanjutan.

### 3.1 `users`
Menyimpan akun komunitas, login Google OAuth, peran moderasi, dan poin reputasi.

| Kolom | Tipe MySQL | Atribut / Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, `AUTO_INCREMENT` | ID pengguna |
| `name` | `VARCHAR(120)` | `NOT NULL` | Nama tampilan pengguna |
| `username` | `VARCHAR(40)` | `UNIQUE`, `NOT NULL` | Handle profil (`/u/{username}`), dilarang memakai *reserved slug* |
| `email` | `VARCHAR(255)` | `UNIQUE`, `NOT NULL` | Email utama |
| `email_verified_at` | `TIMESTAMP` | `NULL` | Terisi otomatis saat login Google OAuth |
| `password` | `VARCHAR(255)` | `NULL` | Nullable bagi pengguna murni Google OAuth |
| `google_id` | `VARCHAR(64)` | `UNIQUE`, `NULL` | Subject ID unik dari Google OAuth |
| `avatar` | `VARCHAR(500)` | `NULL` | Path WebP lokal (`avatars/...`) atau URL avatar tervalidasi |
| `bio` | `VARCHAR(280)` | `NULL` | Bio singkat profil |
| `social_links_json` | `JSON` | `NULL` | Tautan media sosial & ID platform gaming (lihat Bagian 4.1) |
| `role` | `VARCHAR(20)` | `NOT NULL`, default `'user'` | Nilai valid: `user`, `moderator`, `admin` |
| `reputation_points` | `INT UNSIGNED` | `NOT NULL`, default `0` | Poin reputasi untuk kalkulasi pangkat Leonida |
| `is_banned` | `TINYINT(1)` | `NOT NULL`, default `0` | Status blokir aksi tulis & login |
| `banned_until` | `TIMESTAMP` | `NULL` | Opsional masa berakhir blokir sementara |
| `remember_token` | `VARCHAR(100)` | `NULL` | Token "Ingat Saya" |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULL` | Timestamp standar (`created_at` dipakai untuk aturan anti-spam < 3 hari) |

**Indeks:**
* `UNIQUE (username)`, `UNIQUE (email)`, `UNIQUE (google_id)`
* `INDEX users_role_banned_idx (role, is_banned)`
* `INDEX users_reputation_idx (reputation_points DESC)` (untuk *leaderboard* / profil kontributor)

---

### 3.2 `articles`
Menyimpan konten editorial berita, ensiklopedia *lore*, panduan misi, dan kode *cheat*.

| Kolom | Tipe MySQL | Atribut / Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, `AUTO_INCREMENT` | ID artikel |
| `author_id` | `BIGINT UNSIGNED` | FK → `users.id` (`restrictOnDelete`) | Penulis (admin/moderator) |
| `slug` | `VARCHAR(180)` | `UNIQUE`, `NOT NULL` | URL unik artikel |
| `title` | `VARCHAR(200)` | `NOT NULL` | Judul artikel |
| `category` | `VARCHAR(20)` | `NOT NULL` | Nilai valid: `news`, `lore`, `guide`, `cheat` |
| `excerpt` | `TEXT` | `NOT NULL` | Ringkasan untuk kartu daftar & fallback meta description |
| `content_html` | `LONGTEXT` | `NOT NULL` | Konten HTML tersanitasi ketat (allowlist) |
| `thumbnail_path` | `VARCHAR(255)` | `NULL` | Path gambar sampul WebP di disk `public` |
| `meta_json` | `JSON` | `NULL` | Metadata SEO & *infobox* ensiklopedia dinamis (lihat Bagian 4.2) |
| `views_count` | `BIGINT UNSIGNED` | `NOT NULL`, default `0` | Penghitung tayang |
| `is_featured` | `TINYINT(1)` | `NOT NULL`, default `0` | Ditampilkan di hero beranda |
| `status` | `VARCHAR(20)` | `NOT NULL`, default `'draft'` | Nilai valid: `draft`, `published` |
| `published_at` | `TIMESTAMP` | `NULL` | Tanggal publikasi (mendukung penjadwalan rilis) |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULL` | Timestamp standar |

**Indeks:**
* `UNIQUE (slug)`
* `INDEX articles_listing_idx (status, category, published_at DESC)` — mempercepat halaman `/berita`, `/lore`, `/guides`, `/cheats`
* `INDEX articles_featured_idx (status, is_featured, published_at DESC)` — mempercepat hero beranda
* `INDEX articles_author_idx (author_id, status)`
* `FULLTEXT articles_search_ft (title, excerpt)` — mempercepat `/cari`

---

### 3.3 `forum_categories`
Menyimpan 5 kategori utama forum diskusi.

| Kolom | Tipe MySQL | Atribut / Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, `AUTO_INCREMENT` | ID kategori |
| `name` | `VARCHAR(100)` | `NOT NULL` | Nama kategori (mis. *Tanya Jawab & Panduan*) |
| `slug` | `VARCHAR(100)` | `UNIQUE`, `NOT NULL` | Slug URL `/forum/{kategori}` |
| `description` | `VARCHAR(300)` | `NOT NULL` | Deskripsi singkat & meta description kategori |
| `icon` | `VARCHAR(50)` | `NULL` | Nama ikon UI (mis. `sparkles`, `help-circle`) |
| `allow_best_answer` | `TINYINT(1)` | `NOT NULL`, default `0` | `1` mengaktifkan tombol *Best Answer* & schema `QAPage` |
| `sort_order` | `SMALLINT UNSIGNED` | `NOT NULL`, default `0` | Urutan tampil di indeks forum |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULL` | Timestamp standar |

**Indeks:**
* `UNIQUE (slug)`
* `INDEX forum_categories_sort_idx (sort_order)`

---

### 3.4 `threads`
Menyimpan topik diskusi komunitas.

| Kolom | Tipe MySQL | Atribut / Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, `AUTO_INCREMENT` | Bagian `{id}` pada URL `/forum/{kategori}/{id}-{slug}` |
| `user_id` | `BIGINT UNSIGNED` | FK → `users.id` (`cascadeOnDelete`) | Pembuat thread |
| `category_id` | `BIGINT UNSIGNED` | FK → `forum_categories.id` (`restrictOnDelete`) | Kategori forum |
| `title` | `VARCHAR(180)` | `NOT NULL` | Judul thread |
| `slug` | `VARCHAR(200)` | `NOT NULL` | Slug judul (canonical URL) |
| `body` | `LONGTEXT` | `NOT NULL` | Isi thread dalam format Markdown aman |
| `is_pinned` | `TINYINT(1)` | `NOT NULL`, default `0` | Disematkan di puncak daftar kategori |
| `is_locked` | `TINYINT(1)` | `NOT NULL`, default `0` | Mengunci balasan baru |
| `is_sponsored` | `TINYINT(1)` | `NOT NULL`, default `0` | Penanda *Pinned Sponsored Thread* berbayar |
| `best_answer_reply_id` | `BIGINT UNSIGNED` | FK → `thread_replies.id` (`nullOnDelete`), `NULL` | Referensi cepat jawaban terbaik |
| `views_count` | `BIGINT UNSIGNED` | `NOT NULL`, default `0` | Jumlah tayang |
| `replies_count` | `INT UNSIGNED` | `NOT NULL`, default `0` | Counter denormalisasi jumlah balasan aktif |
| `last_activity_at` | `TIMESTAMP` | `NOT NULL` | Diperbarui setiap ada balasan baru untuk pengurutan |
| `deleted_at` | `TIMESTAMP` | `NULL` | *Soft delete* untuk keperluan audit moderasi |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULL` | Timestamp standar |

**Indeks:**
* `INDEX threads_category_feed_idx (category_id, deleted_at, is_pinned DESC, last_activity_at DESC)` — query utama daftar kategori forum
* `INDEX threads_global_feed_idx (deleted_at, is_pinned DESC, last_activity_at DESC)` — query utama indeks `/forum`
* `INDEX threads_user_idx (user_id, created_at DESC)` — profil user & cek limit posting
* `INDEX threads_unanswered_idx (category_id, deleted_at, best_answer_reply_id, created_at DESC)` — filter "Belum Terjawab"
* `FULLTEXT threads_search_ft (title, body)` — pencarian forum & `/cari`

---

### 3.5 `thread_replies`
Menyimpan balasan forum (mendukung *nested reply* 1 tingkat dan fitur *Best Answer*).

| Kolom | Tipe MySQL | Atribut / Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, `AUTO_INCREMENT` | ID balasan |
| `thread_id` | `BIGINT UNSIGNED` | FK → `threads.id` (`cascadeOnDelete`) | Induk thread |
| `user_id` | `BIGINT UNSIGNED` | FK → `users.id` (`cascadeOnDelete`) | Penulis balasan |
| `parent_id` | `BIGINT UNSIGNED` | FK → `thread_replies.id` (`nullOnDelete`), `NULL` | Diisi ID balasan level-0 jika membalas komentar lain (dibatasi max 1 level di aplikasi) |
| `body` | `TEXT` | `NOT NULL` | Isi balasan dalam format Markdown aman |
| `is_best_answer` | `TINYINT(1)` | `NOT NULL`, default `0` | Penanda jawaban terbaik |
| `likes_count` | `INT UNSIGNED` | `NOT NULL`, default `0` | Counter denormalisasi jumlah upvote |
| `deleted_at` | `TIMESTAMP` | `NULL` | *Soft delete* |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULL` | Timestamp standar |

**Indeks:**
* `INDEX replies_thread_order_idx (thread_id, deleted_at, is_best_answer DESC, created_at ASC)`
* `INDEX replies_parent_idx (thread_id, parent_id, deleted_at)`
* `INDEX replies_user_idx (user_id, created_at DESC)`

---

### 3.6 `mods`
Menyimpan katalog kurasi *mod* (*Zero Direct Mod Hosting* — hanya tautan unduhan eksternal).

| Kolom | Tipe MySQL | Atribut / Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, `AUTO_INCREMENT` | ID mod |
| `submitted_by` | `BIGINT UNSIGNED` | FK → `users.id` (`cascadeOnDelete`) | Member/admin pengaju |
| `approved_by` | `BIGINT UNSIGNED` | FK → `users.id` (`nullOnDelete`), `NULL` | Admin/moderator penyetuju |
| `slug` | `VARCHAR(180)` | `UNIQUE`, `NOT NULL` | URL `/mods/{slug}` |
| `title` | `VARCHAR(180)` | `NOT NULL` | Judul mod |
| `creator_name` | `VARCHAR(120)` | `NOT NULL` | Nama kreator asli mod |
| `category` | `VARCHAR(20)` | `NOT NULL` | Nilai valid: `kendaraan`, `grafis`, `script`, `map`, `qol` |
| `game_version` | `VARCHAR(50)` | `NOT NULL` | Versi GTA 6 yang didukung (mis. `v1.0.x PC`) |
| `summary` | `TEXT` | `NOT NULL` | Ringkasan singkat mod |
| `install_guide` | `LONGTEXT` | `NOT NULL` | Panduan instalasi langkah demi langkah (Markdown aman) |
| `youtube_url` | `VARCHAR(255)` | `NULL` | URL video *showcase* YouTube opsional |
| `external_download_url` | `VARCHAR(500)` | `NOT NULL` | URL unduh eksternal terverifikasi (Google Drive, MediaFire, GitHub, Nexus Mods, dsb.) |
| `external_host` | `VARCHAR(40)` | `NOT NULL` | Label sumber (otomatis diekstrak: `Google Drive`, `GitHub`, `Nexus Mods`, `MediaFire`) |
| `screenshots_json` | `JSON` | `NOT NULL` | Daftar 1–4 screenshot WebP (lihat Bagian 4.3) |
| `downloads_count` | `BIGINT UNSIGNED` | `NOT NULL`, default `0` | Jumlah klik tombol unduh eksternal |
| `status` | `VARCHAR(20)` | `NOT NULL`, default `'pending'` | Nilai valid: `pending`, `approved`, `rejected` |
| `rejection_reason` | `VARCHAR(300)` | `NULL` | Alasan jika status `rejected` |
| `approved_at` | `TIMESTAMP` | `NULL` | Tanggal persetujuan (untuk urutan terbaru & sitemap) |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULL` | Timestamp standar |

**Indeks:**
* `UNIQUE (slug)`
* `INDEX mods_catalog_idx (status, category, approved_at DESC)` — filter katalog `/mods`
* `INDEX mods_popular_idx (status, downloads_count DESC)` — urutan "Terpopuler"
* `INDEX mods_submitter_idx (submitted_by, status)` — daftar "Kiriman Saya"
* `INDEX mods_queue_idx (status, created_at ASC)` — antrean moderasi admin
* `FULLTEXT mods_search_ft (title, summary, creator_name)`

---

### 3.7 `fan_arts`
Menyimpan karya galeri *fan art* & *virtual photography*.

| Kolom | Tipe MySQL | Atribut / Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, `AUTO_INCREMENT` | ID karya |
| `user_id` | `BIGINT UNSIGNED` | FK → `users.id` (`cascadeOnDelete`) | Pengunggah |
| `approved_by` | `BIGINT UNSIGNED` | FK → `users.id` (`nullOnDelete`), `NULL` | Penyetuju |
| `title` | `VARCHAR(160)` | `NOT NULL` | Judul karya |
| `slug` | `VARCHAR(180)` | `UNIQUE`, `NOT NULL` | URL detail `/galeri/{slug}` |
| `style_category` | `VARCHAR(30)` | `NOT NULL` | Nilai valid: `ilustrasi`, `poster`, `virtual_photography`, `3d_render`, `komik` |
| `image_path` | `VARCHAR(255)` | `NOT NULL` | Path file WebP (≤ 500 KB) di `storage/app/public/fan-arts/...` |
| `caption` | `TEXT` | `NULL` | Deskripsi karya / *tools* yang digunakan |
| `social_link` | `VARCHAR(300)` | `NULL` | Tautan profil sosial media kreator (HTTPS) |
| `likes_count` | `INT UNSIGNED` | `NOT NULL`, default `0` | Counter denormalisasi jumlah upvote |
| `status` | `VARCHAR(20)` | `NOT NULL`, default `'pending'` | Nilai valid: `pending`, `approved`, `rejected` |
| `rejection_reason` | `VARCHAR(300)` | `NULL` | Alasan penolakan moderasi |
| `approved_at` | `TIMESTAMP` | `NULL` | Waktu persetujuan |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULL` | Timestamp standar |

**Indeks:**
* `UNIQUE (slug)`
* `INDEX fan_arts_gallery_idx (status, style_category, approved_at DESC)`
* `INDEX fan_arts_popular_idx (status, likes_count DESC)`
* `INDEX fan_arts_user_idx (user_id, status)`
* `INDEX fan_arts_queue_idx (status, created_at ASC)`

---

### 3.8 `map_markers`
Menyimpan pin lokasi Peta Interaktif Leonida (`/peta`).

| Kolom | Tipe MySQL | Atribut / Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, `AUTO_INCREMENT` | ID pin |
| `created_by` | `BIGINT UNSIGNED` | FK → `users.id` (`nullOnDelete`), `NULL` | Admin/moderator pembuat |
| `category` | `VARCHAR(30)` | `NOT NULL` | Nilai valid: `misi_rahasia`, `toko`, `senjata`, `kendaraan_langka`, `easter_egg`, `collectible`, `lokasi_penting` |
| `title` | `VARCHAR(160)` | `NOT NULL` | Nama titik lokasi |
| `description` | `TEXT` | `NOT NULL` | Penjelasan singkat di *popup* peta |
| `lat_coord` | `DECIMAL(10, 6)` | `NOT NULL` | Koordinat Y (`L.CRS.Simple` Leaflet) |
| `lng_coord` | `DECIMAL(10, 6)` | `NOT NULL` | Koordinat X (`L.CRS.Simple` Leaflet) |
| `image_path` | `VARCHAR(255)` | `NULL` | Thumbnail WebP lokasi (opsional) |
| `metadata_json` | `JSON` | `NULL` | Info region, reward, syarat, & artikel panduan terkait (lihat Bagian 4.4) |
| `is_active` | `TINYINT(1)` | `NOT NULL`, default `1` | Menampilkan/menyembunyikan pin |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULL` | Timestamp standar |

**Indeks:**
* `INDEX map_markers_active_cat_idx (is_active, category)`

---

### 3.9 `likes` (Tabel Pendukung Anti-Duplikasi Upvote)
Menjamin satu pengguna hanya dapat memberi 1 *upvote/like* per balasan forum atau karya *fan art*.

| Kolom | Tipe MySQL | Atribut / Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, `AUTO_INCREMENT` | ID like |
| `user_id` | `BIGINT UNSIGNED` | FK → `users.id` (`cascadeOnDelete`) | Pemberi like |
| `likeable_type` | `VARCHAR(40)` | `NOT NULL` | Morph map: `thread_reply` atau `fan_art` |
| `likeable_id` | `BIGINT UNSIGNED` | `NOT NULL` | ID target |
| `created_at` | `TIMESTAMP` | `NOT NULL` | Waktu pemberian like |

**Indeks:**
* `UNIQUE likes_unique_user_target (user_id, likeable_type, likeable_id)` — mencegah *double-like* & *race condition*
* `INDEX likes_target_idx (likeable_type, likeable_id)`

---

### 3.10 `content_reports` (Antrean Laporan Komunitas)
Memfasilitasi pelaporan spam, pelanggaran AdSense, atau tautan rusak oleh member.

| Kolom | Tipe MySQL | Atribut / Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, `AUTO_INCREMENT` | ID laporan |
| `reporter_id` | `BIGINT UNSIGNED` | FK → `users.id` (`cascadeOnDelete`) | Pelapor |
| `reportable_type` | `VARCHAR(40)` | `NOT NULL` | `thread`, `thread_reply`, `mod`, `fan_art` |
| `reportable_id` | `BIGINT UNSIGNED` | `NOT NULL` | ID konten terlapor |
| `reason` | `VARCHAR(50)` | `NOT NULL` | `spam`, `tautan_berbahaya`, `konten_tidak_pantas`, `duplikat`, `hak_cipta` |
| `notes` | `VARCHAR(300)` | `NULL` | Penjelasan tambahan pelapor |
| `status` | `VARCHAR(20)` | `NOT NULL`, default `'open'` | `open`, `resolved`, `dismissed` |
| `resolved_by` | `BIGINT UNSIGNED` | FK → `users.id` (`nullOnDelete`), `NULL` | Moderator penangan |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULL` | Timestamp standar |

**Indeks:**
* `INDEX reports_queue_idx (status, created_at ASC)`
* `INDEX reports_target_idx (reportable_type, reportable_id)`

---

### 3.11 `sponsored_slots` (Manajemen Slot Sponsor & Afiliasi)
Mengelola banner komunitas berbayar & kartu afiliasi dari panel admin tanpa perlu mengubah kode.

| Kolom | Tipe MySQL | Atribut / Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, `AUTO_INCREMENT` | ID slot |
| `placement` | `VARCHAR(40)` | `NOT NULL` | `home_banner`, `sidebar_card`, `article_bottom`, `forum_sidebar` |
| `slot_type` | `VARCHAR(20)` | `NOT NULL` | `sponsored` atau `affiliate` |
| `title` | `VARCHAR(140)` | `NOT NULL` | Judul promosi / rekomendasi |
| `description` | `VARCHAR(240)` | `NULL` | Teks singkat promosi |
| `image_path` | `VARCHAR(255)` | `NULL` | Banner WebP teroptimasi |
| `target_url` | `VARCHAR(500)` | `NOT NULL` | Tautan tujuan (wajib HTTPS, dirender dengan `rel="sponsored nofollow noopener"`) |
| `badge_label` | `VARCHAR(40)` | `NOT NULL`, default `'Sponsor'` | Label transparansi (`Sponsor` / `Afiliasi`) |
| `starts_at` | `TIMESTAMP` | `NULL` | Mulai tayang |
| `ends_at` | `TIMESTAMP` | `NULL` | Selesai tayang |
| `clicks_count` | `BIGINT UNSIGNED` | `NOT NULL`, default `0` | Penghitung klik |
| `is_active` | `TINYINT(1)` | `NOT NULL`, default `1` | Toggle aktif |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULL` | Timestamp standar |

**Indeks:**
* `INDEX sponsored_active_idx (is_active, placement, starts_at, ends_at)`

---

## 4. Kontrak Struktur Baku Kolom `JSON`

Seluruh kolom `JSON` wajib divalidasi melalui `FormRequest` dan di-cast ke `'array'` di Model Eloquent. Tidak diperbolehkan menyimpan kunci liar di luar kontrak di bawah ini.

### 4.1 `users.social_links_json`
Menyimpan tautan sosial media & ID gaming publik pengguna (semua key bersifat opsional/nullable):
```json
{
  "x": "https://x.com/vicecityhunter",
  "instagram": "https://instagram.com/vicecityhunter",
  "youtube": "https://youtube.com/@vicecityhunter",
  "discord": "vicecityhunter",
  "gamertag": {
    "platform": "psn",
    "id": "ViceHunter_ID"
  }
}
```
* **Aturan Validasi:** `x`, `instagram`, `youtube` wajib URL `https://` yang cocok dengan domain masing-masing; `discord` maksimal 40 karakter alfanumerik/`.`/`_`; `gamertag.platform` hanya `psn|xbox|steam|rockstar`.

### 4.2 `articles.meta_json`
Menyimpan override SEO serta *payload* *infobox* dinamis untuk ensiklopedia Lore, Panduan, dan Cheat:
```json
{
  "seo_title": "Profil Lengkap Lucia di GTA 6: Latar Belakang & Fakta Terverifikasi",
  "seo_description": "Bedah tuntas profil karakter Lucia, lokasi awal di Leonida, serta teori peran utamanya dalam alur cerita GTA 6.",
  "reading_time_minutes": 6,
  "entity_type": "character",
  "infobox": {
    "nama_lengkap": "Lucia",
    "afiliasi": "Protagonis Utama",
    "wilayah": "Vice City, Leonida",
    "status": "Aktif",
    "kemunculan_pertama": "Trailer Resmi 1 GTA 6"
  },
  "sources": [
    {
      "label": "Rockstar Games Newswire",
      "url": "https://www.rockstargames.com/newswire"
    }
  ]
}
```
* **Aturan Validasi:** `entity_type` ∈ `null | character | faction | location | vehicle | weapon | mission | cheat`; `infobox` berupa objek *key-value* string datar maksimal 12 entri (setiap value maksimal 160 karakter, selalu di-escape dengan `{{ }}` saat dirender); `sources` maksimal 8 item dengan URL HTTPS.

### 4.3 `mods.screenshots_json`
Menyimpan daftar 1 hingga 4 *screenshot* WebP hasil pemrosesan `ImageOptimizationService`:
```json
[
  {
    "path": "mods/2026/12/01JF9X8K3P2Q1M4N5R6S7T8V9W.webp",
    "alt": "Tampilan Mod Angkot Vice City siang hari",
    "width": 1280,
    "height": 720,
    "size_kb": 184,
    "is_cover": true
  },
  {
    "path": "mods/2026/12/01JF9X8M9A1B2C3D4E5F6G7H8J.webp",
    "alt": "Interior kabin kendaraan modifikasi",
    "width": 1280,
    "height": 720,
    "size_kb": 162,
    "is_cover": false
  }
]
```
* **Aturan Validasi:** Array 1–4 objek; tepat 1 objek memiliki `is_cover = true`; `path` dihasilkan oleh server (bukan input bebas user); `size_kb <= 500`.

### 4.4 `map_markers.metadata_json`
Menyimpan detail lokasi tambahan untuk *popup* Leaflet.js:
```json
{
  "region": "Vice Beach",
  "reward": "Senjata Langka + $5.000",
  "unlock_requirement": "Selesaikan Misi Pembuka Bab 1",
  "related_article_slug": "lokasi-senjata-rahasia-vice-beach",
  "related_article_section": "guides"
}
```
* **Aturan Validasi:** Seluruh field opsional; `related_article_section` ∈ `berita|lore|guides|cheats`; `related_article_slug` divalidasi eksistensinya pada tabel `articles` bila diisi.

---

## 5. Rancangan *Database Seeder* Awal

Struktur pemanggilan di `database/seeders/DatabaseSeeder.php`:

1. **`AdminUserSeeder` (Wajib di semua lingkungan — idempoten dengan `firstOrCreate`):**
   * Membuat akun Admin utama menggunakan kredensial dari `.env` (`ADMIN_INITIAL_EMAIL`, `ADMIN_INITIAL_PASSWORD` — wajib diubah setelah login perdana; tidak menyimpan password produksi hardcoded di repositori), `username: 'admin-pusat'`, `role: 'admin'`, `reputation_points: 1500`.
2. **`ForumCategorySeeder` (Wajib di semua lingkungan — idempoten dengan `updateOrCreate`):**
   * `teori-bedah-story` — *Teori & Bedah Story* (`sort_order: 1`, `allow_best_answer: false`)
   * `tanya-jawab-panduan` — *Tanya Jawab & Panduan* (`sort_order: 2`, `allow_best_answer: true`)
   * `cari-mabar-kru` — *Cari Mabar & Kru Online* (`sort_order: 3`, `allow_best_answer: false`)
   * `teknis-spesifikasi-pc` — *Diskusi Teknis & Spesifikasi PC* (`sort_order: 4`, `allow_best_answer: true`)
   * `obrolan-bebas-leonida` — *Obrolan Bebas Leonida* (`sort_order: 5`, `allow_best_answer: false`)
3. **`SampleContentSeeder` (Khusus lingkungan `local` / `testing`, dicek via `if (! app()->isProduction())`):**
   * 3 akun member dummy dengan variasi pangkat (*Warga Baru Leonida*, *Informan Vice City*, *Kingpin*) + 1 akun moderator.
   * 8 artikel sampel (2 `news`, 2 `lore` lengkap dengan `meta_json.infobox`, 2 `guide`, 2 `cheat`) berstatus `published`.
   * 6 *thread* lintas 5 kategori forum (termasuk 1 *pinned thread*, 1 thread Q&A dengan 3 balasan + *nested reply* + 1 *Best Answer*).
   * 4 *mod* sampel (`3 approved`, `1 pending`) menggunakan tautan unduhan eksternal valid (GitHub / Google Drive / Nexus Mods) dan *screenshots_json* placeholder WebP.
   * 4 karya *fan art* sampel (`3 approved`, `1 pending`) lintas gaya karya.
   * 10 *map markers* sampel di negara bagian Leonida mencakup 7 kategori pin.
   * 2 `sponsored_slots` sampel (`1 sponsored`, `1 affiliate`).
