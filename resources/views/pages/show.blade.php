<x-app-layout
    :title="$meta['title']"
    :description="$meta['description']"
    :json-ld="[
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $meta['title'], 'item' => url()->current()],
        ],
    ]"
>
    <div class="mx-auto max-w-3xl">
        <x-breadcrumb :items="[['label' => $meta['title']]]" />

        <article class="koval-sheet p-6 sm:p-10">
            <p class="koval-label">/dokumen/{{ $pageKey }}</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">{{ $meta['title'] }}</h1>
            <p class="mt-2 border-b border-[var(--hairline)] pb-5 font-mono text-xs text-[var(--quiet)]">
                Diperbarui Desember 2026 &bull; PusatGTA6.id
            </p>

            <div class="prose-leonida mt-8 max-w-full overflow-x-auto break-words">
                @if ($pageKey === 'tentang')
                    <p><strong>PusatGTA6.id</strong> adalah portal komunitas, ensiklopedia lore, panduan misi, kode cheat, forum diskusi, direktori kurasi mod, galeri fan art, dan peta interaktif berbahasa Indonesia untuk para penggemar <em>Grand Theft Auto VI</em>.</p>
                    <h2>Mengapa PusatGTA6.id Dibangun?</h2>
                    <p>Diskusi komunitas di grup pesan instan sering kali tenggelam dan sulit dicari kembali. PusatGTA6.id hadir sebagai arsip terbuka yang terindeks rapi, cepat diakses dari jaringan seluler Indonesia, serta aman bagi seluruh pemain konsol maupun PC.</p>
                    <h2>Standar Kurasi &amp; Keamanan</h2>
                    <ul>
                        <li>Seluruh artikel lore dan panduan disusun berdasarkan materi resmi maupun analisis terverifikasi dengan pemisahan jelas antara fakta dan teori komunitas.</li>
                        <li>Direktori Mod menerapkan kebijakan <strong>Zero Direct Mod Hosting</strong> — kami hanya menautkan repositori eksternal tepercaya (GitHub, Nexus Mods, Google Drive, MediaFire, MEGA).</li>
                        <li>Semua kiriman Mod dan Fan Art melewati moderasi manual sebelum tampil publik.</li>
                    </ul>
                @elseif ($pageKey === 'disclaimer')
                    <h2>Independensi Situs Penggemar (Unofficial Fan Site)</h2>
                    <p>PusatGTA6.id adalah portal komunitas penggemar independen berbahasa Indonesia dan <strong>tidak berafiliasi, disponsori, didukung, atau disahkan</strong> oleh Rockstar Games maupun Take-Two Interactive Software, Inc.</p>
                    <p>Seluruh merek dagang, nama karakter, lokasi, logo, dan materi hak cipta <em>Grand Theft Auto</em> dan <em>Grand Theft Auto VI</em> sepenuhnya adalah milik Rockstar Games / Take-Two Interactive Software, Inc.</p>
                    <h2>Kebijakan Tautan Eksternal &amp; Mod</h2>
                    <p>PusatGTA6.id tidak menyimpan, mendistribusikan ulang, atau menyediakan hosting langsung atas file mod (<code>.zip</code>, <code>.rar</code>, <code>.7z</code>, <code>.oiv</code>, <code>.exe</code>, <code>.dll</code>). Pengguna bertanggung jawab penuh saat mengunduh dan memasang modifikasi dari situs pihak ketiga serta wajib membuat cadangan file gim terlebih dahulu.</p>
                @elseif ($pageKey === 'kebijakan-privasi')
                    <h2>Data yang Kami Kumpulkan</h2>
                    <p>Saat Anda mendaftar menggunakan email atau <strong>Masuk dengan Google</strong>, kami hanya menyimpan informasi minimal yang dibutuhkan untuk identitas komunitas: nama tampilan, alamat email, username, dan foto profil (opsional).</p>
                    <h2>Cookie, Sesi &amp; Layanan Pihak Ketiga</h2>
                    <ul>
                        <li>Cookie sesi dipakai untuk menjaga status login dan perlindungan keamanan CSRF.</li>
                        <li>Status lokasi &ldquo;Sudah Ditemukan&rdquo; pada Peta Interaktif Leonida disimpan secara lokal di <code>localStorage</code> browser Anda tanpa dikirim ke server kami.</li>
                        <li>Situs ini dapat menampilkan iklan Google AdSense dan tautan afiliasi yang diberi label transparan sesuai kebijakan periklanan Google.</li>
                    </ul>
                    <h2>Penghapusan Akun &amp; Permintaan Data</h2>
                    <p>Anda dapat memperbarui informasi profil kapan saja melalui menu Edit Profil atau menghubungi tim redaksi melalui halaman Kontak untuk permintaan penghapusan data.</p>
                @elseif ($pageKey === 'ketentuan-layanan')
                    <h2>Aturan Partisipasi Komunitas</h2>
                    <ul>
                        <li>Jaga diskusi tetap sopan, bebas ujaran kebencian, pelecehan, dan konten NSFW.</li>
                        <li>Dilarang keras menyebarkan spam, promosi judi online, phishing, tautan pemendek buram, atau materi bajakan.</li>
                        <li>Akun baru (&lt; 3 hari) secara otomatis dibatasi agar tidak menyertakan tautan eksternal di forum guna menjaga kualitas diskusi.</li>
                        <li>Pengunggah Fan Art dan pengaju Mod wajib mencantumkan kredit kreator asli secara jujur.</li>
                    </ul>
                    <h2>Sanksi Moderasi</h2>
                    <p>Moderator berhak mengunci, menyembunyikan, menolak kiriman, atau memblokir akun yang melanggar aturan komunitas maupun kebijakan keamanan Google AdSense.</p>
                @elseif ($pageKey === 'kontak')
                    <h2>Hubungi Tim Redaksi &amp; Moderasi</h2>
                    <p>Untuk koreksi data ensiklopedia, laporan hak cipta/DMCA, laporan tautan mod rusak, atau masukan fitur portal, silakan kirim email ke:</p>
                    <blockquote>
                        <strong>Email Redaksi &amp; Admin:</strong> <code>admin@pusatgta6.id</code><br>
                        <strong>Domain Resmi:</strong> <code>https://pusatgta6.id</code>
                    </blockquote>
                    <p>Jika Anda menemukan pelanggaran pada thread forum, balasan, mod, atau galeri, gunakan tombol <strong>Laporkan</strong> langsung di halaman terkait agar segera masuk ke antrean moderator.</p>
                @elseif ($pageKey === 'iklan')
                    <h2>Peluang Promosi &amp; Sponsored Slot Komunitas</h2>
                    <p>PusatGTA6.id membuka slot promosi transparan untuk komunitas gaming Indonesia, termasuk server Roleplay GTA 6 Indonesia, turnamen komunitas, toko aksesoris gaming, serta mitra top-up resmi.</p>
                    <h2>Format Penempatan Tersedia</h2>
                    <ul>
                        <li><strong>Home Sponsored Banner:</strong> Banner promosi eksklusif berlabel <em>Sponsor</em> di halaman utama portal.</li>
                        <li><strong>Pinned Sponsored Thread:</strong> Topik promosi komunitas/server RP yang disematkan pada kategori Forum terkait.</li>
                        <li><strong>Sidebar Recommendation Card:</strong> Kartu penawaran gaming berlabel transparan dengan atribut <code>rel=&quot;sponsored&quot;</code>.</li>
                    </ul>
                    <p>Hubungi <code>iklan@pusatgta6.id</code> dengan menyertakan profil komunitas/brand serta periode tayang yang diinginkan. Kami menolak segala bentuk promosi judi online, pinjol ilegal, dan situs ilegal.</p>
                @endif
            </div>
        </article>
    </div>
</x-app-layout>
