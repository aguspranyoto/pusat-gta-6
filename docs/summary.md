# Project 2: PusatGTA6.id — Portal Informasi, Forum, Galeri, & Hub Modding GTA 6 Indonesia

## 1. Konsep & Value Proposition
**PusatGTA6.id** adalah portal komunitas modern berbahasa Indonesia untuk penggemar dan pemain *Grand Theft Auto VI*. Dibangun dengan tampilan *dark mode* yang responsif (*mobile-first*), situs ini menggabungkan ensiklopedia cerita (*lore*), panduan permainan, peta interaktif Leonida, **forum diskusi komunitas**, galeri *fan art*, serta direktori kurasi *mod* dalam satu platform terpadu.

* **Domain Resmi:** `pusatgta6.id`
* **Target Pasar Utama:** Pemain konsol dan PC di Indonesia, penggemar alur cerita (*lore hunters*), kreator *fan art*, pemain komunitas *multiplayer/roleplay*, dan pengguna *mod*.
* **Keunggulan Kompetitif:** Seluruh diskusi forum, panduan, dan katalog terindeks rapi oleh Google (tidak tertutup seperti di Discord/grup medsos) dengan performa ringan yang dioptimalkan untuk perangkat seluler.

---

## 2. Pilar Fitur Utama

### A. Berita, Ensiklopedia Karakter, & Bedah Story/Lore (`/lore` & `/guides`)
* **Arsip Cerita & Karakter:** Profil lengkap karakter utama dan pendukung, faksi, lokasi penting di negara bagian Leonida (Vice City dan sekitarnya), daftar kendaraan, senjata, serta rangkuman alur cerita dan teori terverifikasi.
* **Panduan & Rahasia:** *Walkthrough* misi, daftar kode *cheat*, lokasi *collectibles*, serta *easter eggs* dalam bahasa Indonesia.

### B. Forum Diskusi Komunitas (`/forum`)
Dibangun langsung di dalam aplikasi utama menggunakan arsitektur *path-based* (`/forum/{kategori}/{id}-{slug}`) untuk memaksimalkan otoritas SEO domain utama.
* **Kategori Utama:**
  * *Teori & Bedah Story*
  * *Tanya Jawab & Panduan* (dilengkapi fitur **Jawaban Terbaik / Best Answer** untuk *Q&A Rich Snippet* Google)
  * *Cari Mabar & Kru Online*
  * *Diskusi Teknis & Spesifikasi PC*
  * *Obrolan Bebas Leonida*
* **Sistem Pangkat & Reputasi:** Poin reputasi otomatis bagi pengguna yang aktif berdiskusi dan membantu menjawab pertanyaan (contoh pangkat: *Warga Baru Leonida* $\rightarrow$ *Informan Vice City* $\rightarrow$ *Kingpin*).

### C. Galeri Fan Art & Virtual Photography (`/galeri`)
* Ruang pamer karya ilustrasi, poster, maupun tangkapan layar (*in-game photography*) buatan kreator Indonesia.
* Dilengkapi sistem *upvote/like*, filter gaya karya, dan tautan profil sosial media kreator asli.

### D. Direktori & Kurasi Mod (`/mods`)
Halaman khusus untuk merangkum dan mengkurasi *mod* terbaik (termasuk mod bernuansa lokal Indonesia seperti kendaraan, map, grafis/*reshade*, dan *script/QoL*).
* **Kelengkapan Halaman Mod:** Pratinjau gambar/video *showcase* (embed YouTube), versi game yang didukung, panduan instalasi langkah demi langkah, dan tombol unduh eksternal.

### E. Peta Interaktif Leonida (`/peta`)
* Peta interaktif berbasis **Leaflet.js** dengan filter kategori pin (lokasi misi rahasia, toko, senjata, kendaraan langka, dan *easter egg*).

---

## 3. Arsitektur Teknis & Stack (Hostinger Business)

* **Tech Stack:** **Pure Laravel (Blade + Tailwind CSS + Alpine.js)** — dipilih agar setiap halaman terkirim sebagai HTML utuh dari server (optimal untuk SEO Google, *OpenGraph preview* WhatsApp/Telegram, dan **LiteSpeed Cache** bawaan Hostinger).
* **Sistem Autentikasi (`Laravel Breeze` + `Socialite`):**
  * Pengunjung bebas membaca artikel, melihat peta, membuka forum, dan mengakses halaman mod tanpa login.
  * Login satu klik menggunakan **Google OAuth (`Login with Google`)** diwajibkan untuk membuat *thread* forum, membalas diskusi, memberi *like*, atau mengunggah *fan art*.
* **Kebijakan Penyimpanan File (Sangat Penting):**
  * **Zero Direct Mod Hosting:** File arsip mod (`.zip`/`.rar`) **tidak disimpan** di server Hostinger agar tidak melanggar batas *inode* dan aturan penggunaan wajar (*fair usage*). Semua tombol unduh diarahkan ke repositori eksternal (**Google Drive, MediaFire, GitHub, atau Nexus Mods**).
  * **Optimasi Gambar:** Semua *thumbnail* dan unggahan *fan art* otomatis dikonversi ke format **WebP** menggunakan `intervention/image` (batas maksimal 500 KB per file).

---

## 4. Skema Database Inti (MySQL)

1. **`users`**: `id`, `name`, `email`, `google_id`, `avatar`, `role` (`user`, `moderator`, `admin`), `reputation_points`, `timestamps`.
2. **`articles`**: `id`, `author_id`, `slug` (unique), `title`, `category` (`news`, `lore`, `guide`, `cheat`), `excerpt`, `content_html`, `thumbnail_path`, `views_count`, `published_at`.
3. **`forum_categories`**: `id`, `name`, `slug` (unique), `description`, `sort_order`.
4. **`threads`**: `id`, `user_id`, `category_id`, `title`, `slug`, `body`, `is_pinned`, `is_locked`, `views_count`, `replies_count`, `last_activity_at`, `timestamps`.
5. **`thread_replies`**: `id`, `thread_id`, `user_id`, `parent_id` (nullable), `body`, `is_best_answer`, `likes_count`, `timestamps`.
6. **`mods`**: `id`, `submitted_by`, `slug` (unique), `title`, `creator_name`, `category` (`kendaraan`, `grafis`, `script`, `map`, `qol`), `game_version`, `summary`, `install_guide`, `youtube_url`, `external_download_url`, `screenshots_json`, `downloads_count`, `status` (`pending`, `approved`).
7. **`fan_arts`**: `id`, `user_id`, `title`, `image_path`, `caption`, `social_link`, `likes_count`, `status` (`pending`, `approved`, `rejected`), `timestamps`.
8. **`map_markers`**: `id`, `category`, `title`, `description`, `lat_coord`, `lng_coord`, `image_path`.

---

## 5. Keamanan, Moderasi, & SEO

* **Pertahanan Anti-Spam Forum:** Pembatasan frekuensi *posting* menggunakan middleware `throttle` bawaan Laravel, filter kata terlarang di `FormRequest`, serta pembatasan tautan eksternal bagi akun baru (< 3 hari).
* **Moderasi Konten Publik:** Kiriman *fan art* dan pengajuan *mod* baru dari pengguna masuk dalam antrean `pending` sebelum disetujui admin demi menjaga keamanan akun Google AdSense.
* **Otomatisasi SEO:** Generasi `sitemap.xml` otomatis setiap 6 jam melalui **Cron Job Hostinger** (`php artisan sitemap:generate`) serta penyisipan *Schema Markup (JSON-LD)* untuk artikel dan tanya jawab forum.
* **Disclaimer Resmi:** Mencantumkan keterangan di footer bahwa **PusatGTA6.id** adalah portal komunitas independen (*unofficial fan site*) yang tidak berafiliasi dengan Rockstar Games atau Take-Two Interactive.

---

## 6. Model Monetisasi & Roadmap Peluncuran

* **Sumber Pendapatan:**
  * **Google AdSense:** Penempatan iklan responsif pada halaman panduan, artikel *lore*, thread forum populer, dan katalog mod.
  * **Afiliasi Gaming & Top-Up:** Tautan afiliasi voucher game (PSN/Steam/Xbox), periferal gaming, dan rekomendasi rakitan PC.
  * **Sponsored Slot Komunitas:** Banner atau *pinned thread* berbayar untuk server komunitas/*roleplay* maupun toko aksesoris gaming lokal.
* **Target Eksekusi MVP (3 Minggu):**
  * **Minggu 1:** Setup Pure Laravel + Tailwind + Alpine, konfigurasi `Login with Google`, layout *dark mode*, dan modul Artikel/Lore (`articles`).
  * **Minggu 2:** Implementasi **Forum Komunitas (`/forum`)** beserta sistem reputasi, *Best Answer*, dan filter anti-spam.
  * **Minggu 3:** Implementasi **Direktori Mod (`/mods`)**, **Galeri Fan Art (`/galeri`)**, dashboard moderasi admin, dan otomasi `sitemap.xml`.