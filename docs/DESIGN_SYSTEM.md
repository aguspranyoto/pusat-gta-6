# Design System — PusatGTA6.id ("Leonida Dusk Noir")

**Versi:** 1.0 (Desember 2026)  
**Dihasilkan melalui:** `ui-ux-pro-max` Design Intelligence + prinsip tipografi & struktur visual `frontend-design`  
**Implementasi:** Tailwind CSS v4 CSS-First (`resources/css/app.css` via `@theme`) + Laravel Blade Components (`<x-...>`) + Alpine.js v3.17+

---

## 1. Filosofi Visual & Identitas

**PusatGTA6.id** mengusung arah estetika **Leonida Dusk Noir**: atmosfer malam pesisir Vice City yang tajam, editorial, dan mudah dibaca berlama-lama pada perangkat mobile maupun desktop — bukan sekadar tema gelap generik.

* **Kontras Editorial Pertama:** Latar malam biru-obsidian pekat (`#090A14`) berpadu teks putih-sejuk (`#F1F5F9`) menghasilkan rasio kontras **> 15:1** untuk bacaan artikel panjang, forum diskusi, dan panduan misi.
* **Aksen Terukur ("Spend Boldness in One Place"):** Warna **Vice Rose (`#F43F5E`)** dan **Leonida Cyan (`#22D3EE`)** digunakan secara terarah untuk CTA utama, indikator *Best Answer*, dan penanda navigasi aktif — tidak memenuhi seluruh halaman dengan gradasi berlebihan.
* **Nol Emoji sebagai Ikon UI:** Seluruh ikon navigasi, status, kategori forum, dan aksi menggunakan **SVG stroke presisi** (20–24px, `aria-hidden="true"` untuk ikon dekoratif).
* **Ramah Core Web Vitals & CLS-Safe:** Semua gambar wajib memiliki rasio aspek eksplisit (`aspect-video`, `aspect-[4/3]`) dan `loading="lazy"`, serta slot iklan AdSense memiliki reservasi `min-height` tetap.

---

## 2. Palet Warna & Token Semantik (WCAG 2.1 AA/AAA)

| Peran Token | Nama Warna | Nilai Hex | Token CSS (`@theme`) | Rasio Kontras di `#090A14` / `#121424` |
| :--- | :--- | :--- | :--- | :--- |
| **Canvas Utama** | Midnight Leonida | `#090A14` | `--color-canvas` | Base |
| **Surface Kartu** | Deep Dusk | `#121424` | `--color-surface` | Elevasi 1 |
| **Surface Elevasi** | Elevated Dusk | `#1A1D33` | `--color-surface-elevated` | Elevasi 2 (hover/dropdown/modal) |
| **Border Halus** | Hairline Indigo | `#262A47` | `--color-border-subtle` | Pemisah struktural |
| **Border Fokus** | Neon Violet Rim | `#5B3CE8` | `--color-border-strong` | Border aktif & highlight |
| **Teks Utama** | Crisp Slate | `#F1F5F9` | `--color-ink` | **16.5:1** (AAA) |
| **Teks Sekunder** | Cool Mist | `#CBD5E1` | `--color-ink-secondary` | **12.4:1** (AAA) |
| **Teks Redup / Meta** | Muted Steel | `#94A3B8` | `--color-ink-muted` | **6.4:1** (AA+) |
| **Aksen Primer (CTA)** | Vice Rose | `#F43F5E` | `--color-vice` | **5.1:1** (AA Large / putih `#FFFFFF` teks) |
| **Aksen Primer Hover** | Vice Rose Bright | `#FB7185` | `--color-vice-light` | State hover / link aksen |
| **Aksen Brand** | Leonida Violet | `#7C3AED` | `--color-brand` | Badge kategori, ring fokus |
| **Aksen Sekunder** | Ocean Cyan | `#22D3EE` | `--color-cyan` | **11.1:1** — tautan teknis, peta, HUD |
| **Aksen Emas / Rank** | Sunset Amber | `#FBBF24` | `--color-amber` | Pangkat Kingpin, pin sponsor, sorotan |
| **Sukses / Best Answer** | Palm Emerald | `#10B981` | `--color-emerald` | **8.3:1** — Best Answer, status Approved |
| **Bahaya / Tolak** | Alert Crimson | `#EF4444` | `--color-danger` | Status Rejected, ban, validasi error |

### Skala Warna Pangkat Leonida (`<x-badge-rank>`)
1. **Warga Baru Leonida** (`0–49` pts): Slate `#94A3B8` di atas `#1E293B`
2. **Pengintai Vice Beach** (`50–199` pts): Cyan `#22D3EE` di atas `#083344`
3. **Informan Vice City** (`200–499` pts): Violet `#A78BFA` di atas `#2E1065`
4. **Kapten Kartel** (`500–1.499` pts): Vice Rose `#FB7185` di atas `#4C0519`
5. **Kingpin** (`1.500+` pts): Sunset Amber `#FBBF24` di atas `#451A03`

---

## 3. Sistem Tipografi

| Peran | Jenis Huruf | Token CSS | Bobot | Penggunaan |
| :--- | :--- | :--- | :--- | :--- |
| **Display & Heading** | `Space Grotesk` | `--font-display` | 600, 700 | H1–H3, judul artikel hero, judul bagian |
| **Body & Editorial** | `Plus Jakarta Sans` | `--font-sans` | 400, 500, 600, 700 | Teks paragraf, balasan forum, formulir, UI |
| **Tactical HUD / Badge** | `Chakra Petch` | `--font-hud` | 500, 600, 700 | Lencana pangkat, angka statistik, label koordinat peta |
| **Monospace / Cheat** | `JetBrains Mono` | `--font-mono` | 400, 500 | Kode cheat, perintah instalasi mod, path file |

### Skala Ukuran & Keterbacaan
* **Base Body:** `16px` (`1rem`), `line-height: 1.65`, lebar kolom artikel/forum maksimal `68ch–74ch`.
* **H1 Halaman:** `clamp(1.75rem, 3.2vw, 2.75rem)`, `line-height: 1.15`, `letter-spacing: -0.025em`. Tepat **satu `<h1>` per halaman**.
* **H2 Seksi:** `1.375rem–1.75rem`, `line-height: 1.25`.
* **Meta / Caption:** Minimal `12px–13px` (`0.75rem–0.8125rem`) dengan warna minimal `--color-ink-muted` (`#94A3B8`) agar tidak pernah melanggar kontras AA.

---

## 4. Spasi, Radius, Elevasi & Gerak

* **Container Utama:** `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8` (1280px).
* **Target Sentuh Mobile:** Semua tombol, tautan aksi, dan tab filter memiliki tinggi minimal **`44px`** (`min-h-11`) dengan jarak antar tombol ≥ `8px`.
* **Hierarki Radius:**
  * Badge / Pill / Tombol kecil: `rounded-md` (`6px`) atau `rounded-full`
  * Input / Tombol standar: `rounded-lg` (`8px`)
  * Kartu konten / Panel: `rounded-xl` (`12px`)
  * Hero fitur / Modal: `rounded-2xl` (`16px`)
* **Focus Indicator (WCAG 2.2):** Semua elemen interaktif menggunakan `focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-400`.
* **Motion & Reduced Motion:** Transisi cepat & tenang (`150ms–200ms ease-out`) hanya pada `color`, `background-color`, `border-color`, `opacity`, dan `transform`. Menghormati `@media (prefers-reduced-motion: reduce)`.

---

## 5. Spesifikasi Variasi Visual Modul Publik (`frontend-design`)

Agar setiap modul memiliki karakter unik yang sesuai fungsinya namun tetap dalam satu bahasa desain:

1. **Beranda (`/`):** Tata letak majalah editorial asimetris — 1 *Featured Lead Story* lebar penuh di kiri (rasio 16:9 dengan overlay gelap terbaca) + *Leonida Dispatch* (daftar cepat berita & thread aktif) di sisi kanan, dilanjutkan strip kurasi Mod, Galeri Darkroom, dan ajakan eksplorasi Peta Leonida.
2. **Ensiklopedia Lore, Panduan & Cheat (`/lore`, `/guides`, `/cheats`):** Tata letak 2-kolom editorial dengan *Dossier Infobox* bergaya arsip intelijen di samping artikel (untuk data karakter/lokasi/senjata dari `meta_json`) dan *Sticky Table of Contents* otomatis.
3. **Forum Diskusi Komunitas (`/forum`):** Tata letak kepadatan tinggi yang bersih — baris *thread* menampilkan status *Pinned*/*Sponsor*, indikator *Best Answer* hijau zamrud, lencana pangkat penulis, dan counter balasan tabular (`tabular-nums`).
4. **Direktori Kurasi Mod (`/mods`):** Kartu *spec-sheet* dengan preview 16:9, badge sumber eksternal terverifikasi (`GitHub`, `Nexus Mods`, `Google Drive`, `MediaFire`), versi gim, jumlah klik unduh, serta peringatan transparansi *Zero Direct Mod Hosting*.
5. **Galeri Fan Art (`/galeri`):** Presentasi *darkroom exhibition* tanpa bingkai berat — karya menjadi pusat perhatian dengan overlay judul & tombol upvote halus.
6. **Peta Interaktif Leonida (`/peta`):** Kanvas peta gelap penuh dengan panel filter kategori *tactical dock* di sisi kiri (desktop) / *bottom sheet* (mobile) dan pelacak progres penemuan lokal (`localStorage`).

---

## 6. Kepatuhan Komponen Monetisasi & Legal

* **Slot AdSense (`<x-ad-slot>`):** Wajib memiliki `min-h-[100px]` (banner horizontal) atau `min-h-[250px]` (sidebar) untuk menjaga CLS < 0.1. Hanya dirender pada halaman publik konten (dilarang di `/login`, `/register`, `/dashboard`, `/admin/*`, dan halaman error).
* **Afiliasi & Sponsor (`<x-affiliate-card>`, `<x-sponsored-banner>`):** Wajib mencantumkan label transparan **"Sponsor"** atau **"Tautan Afiliasi"** dan atribut `rel="sponsored nofollow noopener noreferrer" target="_blank"`.
* **Footer (`<x-footer>`):** Wajib menampilkan *Disclaimer Unofficial Fan Site* di seluruh halaman publik.
