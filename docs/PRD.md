# Product Requirements Document (PRD) — PusatGTA6.id

**Versi Dokumen:** 1.0  
**Tanggal:** Desember 2026  
**Domain Target:** `https://pusatgta6.id`  
**Status:** Siap Eksekusi (Pre-Development Blueprint)  
**Referensi Utama:** `docs/summary.md`, `docs/MUST_USE_SKILLS.md`

---

## 1. Ringkasan Eksekutif & Tujuan Produk

**PusatGTA6.id** adalah portal komunitas, ensiklopedia, forum diskusi, galeri karya penggemar, direktori kurasi *mod*, dan peta interaktif berbahasa Indonesia untuk gim *Grand Theft Auto VI* (*GTA 6*). Aplikasi dibangun dengan tema *dark mode* modern yang responsif (*mobile-first*) di atas arsitektur **Pure Laravel (Blade + Tailwind CSS + Alpine.js)** agar setiap halaman dikirim sebagai HTML utuh dari server, ringan di jaringan seluler Indonesia, dan optimal untuk pengindeksan Google serta *preview* media sosial (WhatsApp, Telegram, X).

### 1.1 Tujuan Bisnis & Produk
1. **Otoritas SEO Komunitas GTA 6 Indonesia:** Menjadi rujukan utama pencarian bahasa Indonesia untuk berita, bedah cerita (*lore*), panduan misi, kode *cheat*, diskusi tanya jawab, dan kurasi *mod* GTA 6 — mengatasi kelemahan grup Discord/Facebook/Telegram yang tertutup dari mesin pencari.
2. **Retensi & Kontribusi Komunitas:** Mendorong partisipasi organik melalui *Login with Google* satu klik, sistem reputasi & pangkat Leonida, fitur *Best Answer*, galeri *fan art*, dan pengajuan *mod*.
3. **Monetisasi Berkelanjutan yang Ramah AdSense:** Memastikan seluruh konten kiriman pengguna (*User-Generated Content* / UGC) melalui filter anti-spam dan antrean moderasi agar aman untuk Google AdSense, afiliasi gaming, serta *sponsored slot* komunitas.
4. **Efisiensi Infrastruktur Shared Hosting:** Berjalan stabil dan hemat sumber daya di **Hostinger Business** (LiteSpeed Web Server + MySQL terbaru) tanpa proses Node.js *standby* dan tanpa menyimpan arsip *mod* berukuran besar di server (*Zero Direct Mod Hosting*).

### 1.2 Target Pengguna (Personas)
| Segmen | Deskripsi & Kebutuhan Utama | Akses Utama |
| :--- | :--- | :--- |
| **Pemain Kasual & Konsol (PS5/Xbox)** | Mencari panduan misi (*walkthrough*), kode *cheat*, lokasi *collectibles*, dan peta interaktif Leonida langsung dari ponsel saat bermain. | `/guides`, `/cheats`, `/peta`, `/forum` (Tanya Jawab) |
| **Penggemar Cerita (*Lore Hunters*)** | Membaca profil karakter/faksi/lokasi, membedah trailer & alur cerita, serta berdiskusi teori di forum. | `/lore`, `/berita`, `/forum` (Teori & Bedah Story) |
| **Pemain PC & Pengguna Mod** | Mencari kurasi *mod* aman (terutama bernuansa lokal Indonesia), panduan instalasi jelas, serta diskusi spesifikasi PC. | `/mods`, `/forum` (Diskusi Teknis & PC) |
| **Kreator Fan Art & Virtual Photographer** | Memamerkan ilustrasi, poster, dan tangkapan layar *in-game*, memperoleh apresiasi (*upvote*), serta mengarahkan trafik ke media sosial pribadinya. | `/galeri`, `/u/{username}` |
| **Pemain Multiplayer / Roleplay** | Mencari teman bermain (*mabar*), rekrutmen kru (*crew*), dan info server komunitas RP Indonesia. | `/forum` (Cari Mabar & Kru Online), *Sponsored Slots* |
| **Admin & Moderator** | Mengelola konten editorial, memoderasi kiriman mod & *fan art*, menangani laporan spam, dan memantau *sponsored slots*. | `/admin` |

### 1.3 Metrik Keberhasilan MVP (KPI Awal 90 Hari Pasca-Launch)
* **Performa & Teknis:** Core Web Vitals mobile hijau (LCP < 2,5 detik, CLS < 0,1), TTFB < 300 ms untuk halaman publik ter-cache LiteSpeed.
* **SEO & Indeksasi:** 100% URL publik valid pada `sitemap.xml`, lolos *Google Rich Results Test* untuk schema `Article` dan `QAPage`.
* **Keamanan Moderasi:** 0 file arsip `.zip`/`.rar` tersimpan di server, 100% unggahan gambar terkonversi ke `.webp` ≤ 500 KB, dan 100% kiriman *mod* serta *fan art* melewati status `pending`.
* **Aktivitas Komunitas:** Registrasi via Google OAuth < 15 detik, rasio *thread* kategori Tanya Jawab yang memiliki *Best Answer* ≥ 30%.

---

## 2. Batasan Ruang Lingkup MVP (*In-Scope* vs *Out-of-Scope*)

### 2.1 *In-Scope* (Wajib Hadir di Rilis MVP — Target 3 Minggu)
1. **Autentikasi & Akun:** Login/register via Google OAuth (`Laravel Socialite`) dan email/password standar (`Laravel Breeze` Blade), profil pengguna publik (`/u/{username}`), serta sistem poin reputasi & pangkat otomatis.
2. **Portal Berita, Lore, Panduan, & Cheat:** Manajemen dan tampilan publik artikel dalam 4 kategori (`news`, `lore`, `guide`, `cheat`) lengkap dengan metadata ensiklopedia terstruktur, *table of contents*, dan artikel terkait.
3. **Forum Diskusi Komunitas:** Arsitektur *path-based* (`/forum/{kategori}/{id}-{slug}`), 5 kategori utama, *thread* + balasan bertingkat maksimal 1 level, *Best Answer*, *upvote/like* balasan, pencarian forum, *pin/lock* thread, laporan konten, serta filter anti-spam.
4. **Direktori & Kurasi Mod:** Katalog *mod* dengan filter kategori (`kendaraan`, `grafis`, `script`, `map`, `qol`), galeri screenshot WebP, embed video YouTube aman, panduan instalasi, pengajuan mod oleh member (status `pending`), dan tombol unduh eksternal dengan penghitung klik (*Zero Direct Mod Hosting*).
5. **Galeri Fan Art & Virtual Photography:** Tampilan *masonry/grid* responsif, filter gaya karya, unggahan karya oleh member (konversi otomatis WebP ≤ 500 KB, status `pending`), *upvote/like*, dan tautan kredit media sosial kreator.
6. **Peta Interaktif Leonida:** Peta kustom berbasis **Leaflet.js** dengan filter kategori *marker/pin* (misi rahasia, toko, senjata, kendaraan langka, *easter egg*, *collectible*, lokasi penting) dan *popup* detail lokasi.
7. **Pencarian Global:** Pencarian lintas modul (Artikel, Forum, Mod, Galeri) melalui `/cari`.
8. **Panel Admin & Moderasi:** CRUD artikel, antrean persetujuan/penolakan Mod & Fan Art, manajemen *map markers*, moderasi forum & laporan konten, pengelolaan pengguna (*ban/role*), serta pengaturan *sponsored slots*.
9. **Technical SEO & Legalitas:** Meta tag dinamis, OpenGraph (*preview* WhatsApp/Telegram), JSON-LD (`Article`, `QAPage`, `DiscussionForumPosting`, `BreadcrumbList`, `WebSite`), otomasi `sitemap.xml` tiap 6 jam, halaman legal, dan *disclaimer unofficial fan site* di footer.

### 2.2 *Out-of-Scope* (Ditunda ke Pasca-MVP / Fase Berikutnya)
* *Real-time chat* / *Direct Message* antar-pengguna berbasis WebSocket (tidak cocok dengan shared hosting tanpa *daemon* Node.js/Reverb *standby*).
* Hosting langsung file arsip *mod* (`.zip`, `.rar`, `.7z`, `.oiv`) atau *mirror* unduhan internal di server Hostinger.
* Aplikasi mobile native (Android/iOS) atau SPA decoupled (React/Vue/Next.js).
* Sistem transaksi pembayaran otomatis (*payment gateway* / langganan berbayar) — penjualan *sponsored slot* tahap MVP ditangani secara manual (kontak admin → aktivasi di panel admin).
* Sistem *notification push* browser (FCM/WebPush) dan notifikasi email massal (*newsletter blast*).
* Editor peta kolaboratif oleh user biasa (pengelolaan *map markers* pada MVP hanya oleh admin/moderator).

---

## 3. Alur Pengguna (*User Flow*)

### 3.1 Pengunjung Publik (*Guest*)
1. **Masuk dari Google / Media Sosial:** Pengunjung mendarat di Beranda (`/`), halaman Artikel (`/lore/{slug}`, `/guides/{slug}`), Thread Forum (`/forum/{kategori}/{id}-{slug}`), Mod (`/mods/{slug}`), Galeri (`/galeri`), atau Peta (`/peta`).
2. **Konsumsi Konten Tanpa Hambatan:** Pengunjung bebas membaca seluruh isi konten, melihat gambar, memfilter peta Leonida, mencari topik via `/cari`, dan mengklik tombol unduh eksternal pada halaman Mod tanpa perlu login.
3. **Titik Konversi Login (*Soft Gate*):** Saat pengunjung mencoba membuat *thread*, membalas diskusi, menekan *like/upvote*, melaporkan konten, mengunggah *fan art*, atau mengajukan *mod*, sistem menampilkan modal/halaman login dengan CTA utama **"Masuk dengan Google"** (atau opsi email/password) lalu mengembalikan pengguna ke halaman asal (`intended URL`) setelah autentikasi berhasil.

### 3.2 Pengguna Terautentikasi (*Member / Role: `user`*)
1. **Onboarding Cepat (Google OAuth):** Klik "Masuk dengan Google" → otorisasi Google → sistem membuat/menautkan akun, menghasilkan `username` unik otomatis (mematuhi *reserved slugs*), menetapkan pangkat awal **Warga Baru Leonida** (`0` poin), lalu mengarahkan kembali ke halaman sebelumnya.
2. **Berinteraksi di Forum:**
   * Memilih kategori → menulis judul & isi (*Markdown* aman) → validasi anti-spam (*throttle*, kata terlarang, pembatasan tautan eksternal untuk akun < 3 hari) → *thread* langsung tayang (`+5` poin reputasi).
   * Membalas *thread* atau membalas komentar (`parent_id`) → `+2` poin.
   * Pembuat *thread* pada kategori *Tanya Jawab & Panduan* dapat menandai satu balasan sebagai **Best Answer** (pemberi jawaban memperoleh `+15` poin).
   * Menekan *upvote/like* pada balasan atau *fan art* (1x per item per pengguna, tidak dapat menyukai konten sendiri untuk mencegah manipulasi reputasi).
3. **Mengajukan Mod atau Mengunggah Fan Art:**
   * Mengisi form pengajuan + unggah gambar (maksimal 5 MB mentah, dikonversi server menjadi `.webp` ≤ 500 KB).
   * Data masuk ke status `pending` dan tampil pada daftar "Kiriman Saya" di `/dashboard`.
   * Setelah disetujui admin/moderator (`approved`), konten tayang publik dan pengguna mendapat tambahan poin reputasi (`+25` untuk Mod, `+15` untuk Fan Art). Jika ditolak (`rejected`), alasan penolakan ditampilkan di dashboard pengguna.
4. **Mengelola Profil:** Mengubah nama tampilan, `username`, bio, avatar, dan tautan media sosial (X, Instagram, YouTube, Discord, ID PSN/Steam/Xbox) di `/profil/edit`.

### 3.3 Admin & Moderator (*Role: `moderator`, `admin`*)
| Kemampuan | Moderator | Admin |
| :--- | :---: | :---: |
| Menulis, mengedit, & memublikasikan Artikel (`news`, `lore`, `guide`, `cheat`) | Ya | Ya |
| Moderasi antrean `pending` Mod & Fan Art (`approve` / `reject` + alasan) | Ya | Ya |
| Moderasi Forum (*pin*, *lock*, *soft-delete* thread/balasan, tetapkan *Best Answer*) | Ya | Ya |
| Meninjau & menyelesaikan `content_reports` | Ya | Ya |
| Mengelola *Map Markers* Leonida | Ya | Ya |
| Memblokir (*ban/unban*) pengguna `user` | Ya | Ya |
| Mengubah `role` pengguna (`user` ↔ `moderator`) | Tidak | Ya |
| Mengelola Kategori Forum & *Sponsored Slots* / Banner Monetisasi | Tidak | Ya |
| Memicu regenerasi `sitemap.xml` & pembersihan *cache* dari panel | Tidak | Ya |

---

## 4. Spesifikasi Detail Modul Fitur

### Modul A: Berita, Ensiklopedia Lore, Panduan, & Cheat (`/berita`, `/lore`, `/guides`, `/cheats`)
* **Struktur Kategori (`articles.category`):**
  1. `news` (`/berita`): Berita rilis resmi, *patch notes*, rumor terverifikasi, dan info komunitas.
  2. `lore` (`/lore`): Ensiklopedia karakter utama & pendukung, faksi/geng, lokasi negara bagian Leonida (Vice City, Vice Beach, Leonida Keys, Grassrivers, dll.), katalog kendaraan, senjata, serta bedah alur cerita.
  3. `guide` (`/guides`): *Walkthrough* misi utama & sampingan, panduan *multiplayer/online*, tips ekonomi gim, dan lokasi *collectibles*.
  4. `cheat` (`/cheats`): Daftar kode *cheat* konsol (PS5/Xbox) & PC, rahasia, dan *easter eggs*.
* **Fitur Halaman Detail Artikel:**
  * *Breadcrumb* hierarkis, gambar sampul WebP 16:9, badge kategori, nama penulis, tanggal terbit/pembaruan, estimasi waktu baca, dan jumlah tayang.
  * *Infobox* terstruktur opsional dari `meta_json` (mis. untuk halaman Lore Karakter: nama, afiliasi, lokasi, status; untuk Kendaraan/Senjata: kelas, harga *in-game*, lokasi spawn).
  * Daftar isi otomatis (*Table of Contents*) dari heading `H2/H3`.
  * Tombol bagikan cepat (WhatsApp, X, salin tautan) + blok "Artikel Terkait" + CTA diskusi ke forum.

### Modul B: Forum Diskusi Komunitas (`/forum`)
* **Struktur URL:**
  * Indeks Forum: `/forum` (daftar kategori, *thread* tersemat, *thread* terbaru/terpopuler, tombol "Buat Thread").
  * Daftar Thread per Kategori: `/forum/{kategori}` (filter: Terbaru, Terpopuler, Belum Terjawab khusus Q&A).
  * Detail Thread: `/forum/{kategori}/{id}-{slug}` (pengalihan 301 otomatis jika `{slug}` berubah agar otoritas SEO terjaga).
* **5 Kategori Utama Bawaan (Seeder):**
  1. `teori-bedah-story` — **Teori & Bedah Story** (`allow_best_answer = false`)
  2. `tanya-jawab-panduan` — **Tanya Jawab & Panduan** (`allow_best_answer = true`, menghasilkan *QAPage Rich Snippet*)
  3. `cari-mabar-kru` — **Cari Mabar & Kru Online** (`allow_best_answer = false`)
  4. `teknis-spesifikasi-pc` — **Diskusi Teknis & Spesifikasi PC** (`allow_best_answer = true`)
  5. `obrolan-bebas-leonida` — **Obrolan Bebas Leonida** (`allow_best_answer = false`)
* **Aturan Interaksi & Reputasi:**
  * **Nested Reply:** Mendukung balasan langsung ke thread (`parent_id = null`) dan balasan ke komentar lain hingga **maksimal 1 tingkat kedalaman** agar tampilan mobile tetap bersih dan mudah dibaca.
  * **Best Answer:** Hanya tersedia pada kategori dengan `allow_best_answer = true`. Pembuat thread (selain memilih balasannya sendiri) atau moderator/admin dapat memilih 1 jawaban terbaik; jawaban terbaik diposisikan menonjol tepat di bawah postingan utama dan masuk ke JSON-LD `acceptedAnswer`.
  * **Sistem Poin Reputasi:**
    * Buat *thread* baru: `+5` poin
    * Membalas *thread*: `+2` poin
    * Balasan mendapat *like*: `+3` poin
    * Balasan terpilih sebagai *Best Answer*: `+15` poin
    * Pengajuan Mod disetujui: `+25` poin
    * Kiriman Fan Art disetujui: `+15` poin
    * Fan Art mendapat *like*: `+2` poin
  * **Tingkatan Pangkat Leonida:**
    * `0 – 49` poin: **Warga Baru Leonida**
    * `50 – 199` poin: **Pengintai Vice Beach**
    * `200 – 499` poin: **Informan Vice City**
    * `500 – 1.499` poin: **Kapten Kartel**
    * `1.500+` poin: **Kingpin**

### Modul C: Galeri Fan Art & Virtual Photography (`/galeri`)
* **Kategori Gaya Karya (`style_category`):** `ilustrasi`, `poster`, `virtual_photography`, `3d_render`, `komik`.
* **Fitur Utama:**
  * Grid responsif *dark-first* dengan filter gaya karya dan pengurutan (Terbaru, Terpopuler).
  * Halaman detail per karya (`/galeri/{slug}`) agar setiap karya memiliki URL unik, metadata OpenGraph untuk dibagikan ke WhatsApp/X, serta tombol *upvote/like* interaktif via Alpine.js (`fetch` ke endpoint Laravel).
  * Formulir unggah karya (`/galeri/unggah`, khusus user login): judul, gaya karya, gambar (maks 5 MB input → WebP ≤ 500 KB), *caption*, dan tautan profil media sosial kreator asli.
  * Semua kiriman baru berstatus `pending` hingga disetujui moderator/admin.

### Modul D: Direktori & Kurasi Mod (`/mods`)
* **Kategori Mod (`mods.category`):** `kendaraan`, `grafis`, `script`, `map`, `qol` (termasuk fokus kurasi mod bernuansa lokal Indonesia seperti kendaraan lokal, livery, dan map komunitas).
* **Kelengkapan Halaman Detail Mod (`/mods/{slug}`):**
  * Galeri *screenshot* WebP (dengan *lightbox* ringan Alpine.js).
  * Pratinjau video *showcase* melalui embed YouTube aman (`youtube-nocookie.com`) bila tersedia.
  * Spesifikasi ringkas: nama kreator asli, versi gim yang didukung (`game_version`), kategori, tanggal kurasi, dan jumlah klik unduhan (`downloads_count`).
  * Ringkasan fitur dan panduan instalasi langkah demi langkah (*Markdown* aman).
  * **Tombol Unduh Eksternal (`Zero Direct Mod Hosting`):** Mengarahkan ke repositori eksternal terverifikasi (Google Drive, MediaFire, GitHub, Nexus Mods, dsb.) melalui rute pelacakan `/mods/{slug}/unduh` yang menaikkan `downloads_count` lalu mengarahkan (`302 Redirect`) dengan peringatan keamanan eksternal.
  * Formulir "Ajukan Mod" (`/mods/ajukan`, khusus user login): masuk ke antrean `pending` dengan unggahan maksimal 4 *screenshot* WebP.

### Modul E: Peta Interaktif Leonida (`/peta`)
* Dibangun menggunakan **Leaflet.js v1.9.4** (versi stabil produksi) dengan CRS sederhana (`L.CRS.Simple`) menggunakan *tile/overlay* peta kustom negara bagian Leonida beresolusi tinggi (WebP).
* **Filter Kategori Pin:** `misi_rahasia`, `toko`, `senjata`, `kendaraan_langka`, `easter_egg`, `collectible`, `lokasi_penting`.
* **Interaksi Pengguna:** Toggle kategori pin via Alpine.js, pencarian nama lokasi secara instan di sisi klien dari payload JSON *markers* yang sudah di-cache server (`/peta/markers.json`), klik pin menampilkan *popup* judul, deskripsi singkat, thumbnail WebP (opsional), dan tautan ke panduan terkait bila ada.
* **Fitur Tambahan Lokal (Client-Side):** Pengguna dapat menandai pin sebagai "Sudah Ditemukan" yang disimpan di `localStorage` browser (tanpa membebani database server).

### Modul F: Halaman Beranda (`/`), Pencarian (`/cari`), & Halaman Legal
* **Beranda (`/`):** Hero artikel unggulan (*featured*), grid berita/lore terbaru, daftar *thread* forum aktif & Q&A terbaru, sorotan 4 Mod terpopuler, sorotan 4 Fan Art terpopuler, dan banner ajakan eksplorasi Peta Leonida.
* **Pencarian Global (`/cari?q=...&tipe=...`):** Pencarian `LIKE` / `FULLTEXT` MySQL lintas Artikel, Thread Forum, Mod, dan Galeri dengan tab filter hasil.
* **Halaman Legal & Disclaimer:** `/tentang`, `/disclaimer`, `/kebijakan-privasi`, `/ketentuan-layanan`, `/kontak`, `/iklan`. Footer di seluruh halaman wajib mencantumkan *disclaimer* tegas bahwa **PusatGTA6.id** adalah situs penggemar independen (*unofficial fan site*) yang tidak berafiliasi dengan Rockstar Games atau Take-Two Interactive.

---

## 5. Model Akses (Gratis vs Monetisasi)

Seluruh fitur pembacaan, partisipasi forum, galeri, peta, dan direktori mod **100% gratis untuk pengunjung dan anggota komunitas** demi memaksimalkan trafik organik dan nilai komunitas.

| Pilar Monetisasi | Penempatan | Aturan Kepatuhan & Pengelolaan |
| :--- | :--- | :--- |
| **1. Google AdSense** | Slot iklan responsif (CLS-safe dengan `min-height`) pada halaman Artikel/Lore/Panduan, daftar & detail Thread Forum, dan katalog/detail Mod. | **Dilarang tampil** pada halaman Login/Register, Dashboard, Admin, halaman Error, atau halaman dengan konten tipis (`< 300` kata). Semua UGC gambar/mod wajib `approved` sebelum terindeks publik. |
| **2. Afiliasi Gaming & Top-Up** | Komponen kartu rekomendasi terkurasi di sidebar/akhir halaman Panduan, Cheat, dan kategori Forum *Diskusi Teknis & Spesifikasi PC* (voucher PSN/Steam/Xbox, periferal, komponen PC). | Wajib memakai atribut `rel="sponsored nofollow noopener noreferrer"` dan label transparan **"Rekomendasi / Tautan Afiliasi"**. |
| **3. Sponsored Slot Komunitas (Berbayar)** | (a) Banner komunitas di beranda/sidebar; (b) *Pinned Sponsored Thread* di forum (mis. promosi server Roleplay GTA 6 Indonesia, turnamen, atau toko aksesoris gaming lokal). | Dikelola via tabel `sponsored_slots` (untuk banner) dan kolom `threads.is_sponsored` (untuk thread berbayar). Wajib memiliki masa berlaku (`starts_at`–`ends_at`), label jelas **"Sponsor"**, dan atribut `rel="sponsored"`. |

---

## 6. Persyaratan Non-Fungsional

1. **Bahasa & Lokalisasi:** Seluruh antarmuka, validasi error, format tanggal (`id_ID`), dan konten utama berbahasa Indonesia.
2. **Desain Visual & Aksesibilitas:** Tema *dark mode* konsisten dengan kontras teks WCAG 2.1 AA, navigasi *mobile-first* yang nyaman dengan satu ibu jari, dan *design system* terdokumentasi di `docs/DESIGN_SYSTEM.md` (di-generate oleh skill `ui-ux-pro-max`).
3. **Kinerja:** Tanpa N+1 query (`Model::preventLazyLoading()` aktif di lingkungan lokal/staging), *pagination* wajib di semua daftar, *lazy loading* gambar (`loading="lazy"` + `width`/`height` eksplisit), serta pemanfaatan **LiteSpeed Cache** untuk tamu (*guest*).
4. **Kepatuhan Batasan Hostinger Business:**
   * Menggunakan PHP 8.3/8.4+ (direkomendasikan PHP 8.4), Laravel versi stabil terbaru (Laravel 13), Tailwind CSS v4+, Alpine.js v3+.
   * `SESSION_DRIVER=database` dan `CACHE_STORE=database`.
   * Tidak menjalankan proses Node.js *standby* di server produksi.
   * Tidak menyimpan file arsip mod (`.zip`/`.rar`) secara langsung di server.
