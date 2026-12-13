# Design System — PusatGTA6.id ("Koval Monochrome / agusp.com")

**Versi:** 2.0 (Revisi 1 — Pure Black & White Only mengikuti `agusp.com`)  
**Implementasi:** Tailwind CSS v4 (`resources/css/app.css`) + Laravel Blade Components (`<x-...>`) + Alpine.js v3.17+

---

## 1. Filosofi Visual
* **100% Black & White Only:** Seluruh antarmuka menggunakan palet monokrom murni (`#FFFFFF`, `#F4F4F2`, `#111110`, `#3A3A38`, `#656561`) tanpa warna aksen neon.
* **No Rounded Corners (`border-radius: 0`):** Seluruh kartu, tombol, input, badge, modal, gambar, dan tabel bersudut siku tegas (`0px`).
* **Tipografi Arsitektural:** `Instrument Sans` untuk judul & bacaan panjang, `IBM Plex Mono` untuk navigasi berawalan slash (`/berita`, `/forum`, dst.), label seksi bernomor (`01 / ...`), angka tabular, dan tombol CTA.
* **Struktur Kartu Berhirarki:**
  * `.koval-sheet` — garis solid `1px solid var(--border)` untuk konten utama.
  * `.koval-sheet--dashed` — garis putus-putus `1px dashed var(--border)` untuk *quick index*, sidebar, dossier infobox, dan *empty state*.
  * `.koval-sheet--tinted` — bidang abu kertas `#F4F4F2` dengan hairline untuk kotak metrik dan blok metadata.
* **Konvensi Link & CTA Khas `agusp.com`:**
  * Header memakai kotak brand hitam `[ www / pusatgta6.id ]` dan tautan navigasi berawalan slash (`/berita`, `/lore`, `/guides`, `/cheats`, `/forum`, `/mods`, `/galeri`, `/peta`).
  * Judul yang bertindak sebagai URL selalu menggunakan garis bawah animasi (`.koval-link`).
  * Baris daftar tautan/indeks menampilkan panah diagonal atas-kanan (`↗`) di sisi kanan berlawanan dari teks judul.
  * Tombol CTA utama memakai `.cut-button` dengan potongan sudut diagonal (`clip-path: polygon(...)`) kanan-atas & kiri-bawah `10px`.
