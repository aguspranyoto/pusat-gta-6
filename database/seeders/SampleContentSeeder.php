<?php

namespace Database\Seeders;

use App\Enums\ArticleCategory;
use App\Enums\FanArtStyle;
use App\Enums\MapMarkerCategory;
use App\Enums\ModCategory;
use App\Enums\ModerationStatus;
use App\Enums\UserRole;
use App\Models\Article;
use App\Models\FanArt;
use App\Models\ForumCategory;
use App\Models\MapMarker;
use App\Models\Mod;
use App\Models\SponsoredSlot;
use App\Models\Thread;
use App\Models\ThreadReply;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleContentSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $admin = User::query()->where('role', UserRole::Admin)->firstOrFail();

        $moderator = $this->seedUser(
            email: 'moderator@pusatgta6.id',
            name: 'Raka Pratama',
            username: 'raka_mod',
            role: UserRole::Moderator,
            reputation: 680,
            bio: 'Moderator forum & pengkurasi lore Vice City serta mod lokal Indonesia.',
            social: [
                'x' => 'https://x.com/rakapratama_id',
                'discord' => 'rakapratama',
                'gamertag' => ['platform' => 'psn', 'id' => 'RakaLeonida_ID'],
            ],
        );

        $kingpin = $this->seedUser(
            email: 'kingpin@pusatgta6.id',
            name: 'Dimas Mahendra',
            username: 'dimas_vice',
            role: UserRole::User,
            reputation: 1680,
            bio: 'Virtual photographer & lore hunter GTA sejak era Vice City PS2.',
            social: [
                'instagram' => 'https://instagram.com/dimasvice_vp',
                'youtube' => 'https://youtube.com/@dimasvice',
                'gamertag' => ['platform' => 'steam', 'id' => 'DimasVice'],
            ],
        );

        $informan = $this->seedUser(
            email: 'informan@pusatgta6.id',
            name: 'Nadia Kusuma',
            username: 'nadia_keys',
            role: UserRole::User,
            reputation: 310,
            bio: 'Penjelajah Leonida Keys, pemburu easter egg, dan penulis panduan misi.',
            social: [
                'x' => 'https://x.com/nadiakeys_id',
                'gamertag' => ['platform' => 'xbox', 'id' => 'NadiaKeysID'],
            ],
        );

        $wargaBaru = $this->seedUser(
            email: 'warga@pusatgta6.id',
            name: 'Bima Santoso',
            username: 'bima_leonida',
            role: UserRole::User,
            reputation: 20,
            bio: 'Baru mendarat di Vice Beach, sedang mencari kru mabar santai malam hari.',
            social: null,
        );

        $this->seedArticles($admin, $moderator);
        $this->seedForum($admin, $moderator, $kingpin, $informan, $wargaBaru);
        $this->seedMods($admin, $kingpin, $informan);
        $this->seedFanArts($admin, $kingpin, $informan, $wargaBaru);
        $this->seedMapMarkers($admin);
        $this->seedSponsoredSlots();
    }

    /**
     * @param  array<string, mixed>|null  $social
     */
    private function seedUser(
        string $email,
        string $name,
        string $username,
        UserRole $role,
        int $reputation,
        string $bio,
        ?array $social,
    ): User {
        $existing = User::query()->where('email', $email)->first();

        if ($existing !== null) {
            return $existing;
        }

        $user = new User([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => Hash::make('password123'),
            'bio' => $bio,
            'social_links_json' => $social,
        ]);
        $user->forceFill([
            'email_verified_at' => now(),
            'role' => $role,
            'reputation_points' => $reputation,
            'is_banned' => false,
            'created_at' => now()->subDays(15),
            'updated_at' => now()->subDays(15),
        ])->save();

        return $user;
    }

    private function seedArticles(User $admin, User $moderator): void
    {
        $articles = [
            [
                'author_id' => $admin->id,
                'slug' => 'bedah-trailer-gta-6-detail-vice-city-dan-leonida',
                'title' => 'Bedah Lengkap Trailer GTA 6: 12 Detail Tersembunyi di Vice City & Leonida',
                'category' => ArticleCategory::News,
                'excerpt' => 'Rangkuman detail teknis, dinamika keramaian pantai Vice Beach, sistem media sosial in-game, serta peta jalan menuju rilis besar Grand Theft Auto VI.',
                'thumbnail_path' => '/images/samples/article-news-1.webp',
                'is_featured' => true,
                'views_count' => 4820,
                'published_at' => now()->subDays(2),
                'content_html' => '<h2>Skala Baru Negara Bagian Leonida</h2><p>Negara bagian Leonida menampilkan lompatan visual terbesar dalam sejarah seri Grand Theft Auto. Kepadatan NPC di garis pantai Vice Beach, refleksi ray-tracing di permukaan air, serta perilaku fauna liar di Grassrivers memperlihatkan ambisi RAGE generasi baru.</p><h3>Sistem Media Sosial Vertikal</h3><p>Salah satu sorotan paling kuat adalah hadirnya ekosistem klip video vertikal di dalam dunia gim yang memicu rumor kota, kejadian viral, hingga petunjuk misi sampingan secara organik.</p><h2>Apa Artinya Bagi Pemain Konsol &amp; PC?</h2><p>Rockstar memfokuskan optimalisasi konsol generasi kini terlebih dahulu sebelum menyusul pembaruan teknis berikutnya. Komunitas Indonesia sudah mulai menyiapkan panduan eksplorasi lengkap sejak hari pertama.</p>',
                'meta_json' => [
                    'seo_title' => 'Bedah Lengkap Trailer GTA 6: 12 Detail Vice City & Leonida',
                    'seo_description' => 'Analisis 12 detail tersembunyi di trailer GTA 6 mulai dari pantai Vice Beach, Grassrivers, hingga sistem media sosial in-game Leonida.',
                    'reading_time_minutes' => 5,
                    'entity_type' => null,
                    'sources' => [
                        ['label' => 'Rockstar Games Newswire', 'url' => 'https://www.rockstargames.com/newswire'],
                    ],
                ],
            ],
            [
                'author_id' => $moderator->id,
                'slug' => 'ekosistem-multiplayer-gta-6-online-dan-komunitas-rp',
                'title' => 'Membedah Masa Depan GTA 6 Online & Peluang Server Roleplay Indonesia',
                'category' => ArticleCategory::News,
                'excerpt' => 'Bagaimana integrasi kreator komunitas dan sistem kru baru diprediksi mengubah peta server roleplay serta sesi mabar pemain Indonesia.',
                'thumbnail_path' => '/images/samples/article-news-2.webp',
                'is_featured' => false,
                'views_count' => 2390,
                'published_at' => now()->subDays(4),
                'content_html' => '<h2>Evolusi Kru dan Ekonomi Online</h2><p>Pengalaman multiplayer modern menuntut keseimbangan antara misi kooperatif berisiko tinggi dan aktivitas sosial yang ramah pemain baru. Fitur manajemen kru diperkirakan akan terintegrasi lebih dalam dengan properti pantai dan bisnis lokal.</p><h2>Dampak Terhadap Komunitas Roleplay Lokal</h2><p>Komunitas RP Indonesia yang tumbuh pesat pada generasi sebelumnya kini bersiap menyusun standar cerita baru dengan latar tropis Leonida.</p>',
                'meta_json' => [
                    'reading_time_minutes' => 4,
                    'entity_type' => null,
                ],
            ],
            [
                'author_id' => $admin->id,
                'slug' => 'profil-lengkap-lucia-protagonis-gta-6',
                'title' => 'Profil Lengkap Lucia: Latar Belakang, Motif, & Peran di Alur Cerita GTA 6',
                'category' => ArticleCategory::Lore,
                'excerpt' => 'Arsip ensiklopedia mendalam tentang Lucia, protagonis utama GTA 6, dari fasilitas pemasyarakatan Leonida hingga dinamika kemitraannya dengan Jason.',
                'thumbnail_path' => '/images/samples/article-lore-1.webp',
                'is_featured' => true,
                'views_count' => 6140,
                'published_at' => now()->subDays(3),
                'content_html' => '<h2>Awal Kisah di Lembaga Pemasyarakatan Leonida</h2><p>Lucia diperkenalkan dalam balutan seragam oranye di Leonida Department of Corrections. Kalimat singkatnya tentang "nasib buruk" membuka misteri mengenai rangkaian kejadian yang menjeratnya sebelum cerita utama dimulai.</p><h3>Dinamika Kepercayaan dengan Jason</h3><p>Berbeda dengan trio protagonis sebelumnya, hubungan personal Lucia dan Jason menempatkan kepercayaan sebagai inti keputusan naratif—baik saat merencanakan perampokan kecil maupun saat melarikan diri dari kejaran aparat Vice City.</p><h2>Fakta Terverifikasi dari Materi Resmi</h2><ul><li>Mengenakan gelang pemantau pergelangan kaki pada karya seni kunci resmi.</li><li>Beroperasi melintasi koridor Vice City hingga kawasan pinggiran Port Gellhorn.</li><li>Menjadi protagonis perempuan utama pertama dalam era HD seri Grand Theft Auto.</li></ul>',
                'meta_json' => [
                    'seo_title' => 'Profil Lengkap Lucia GTA 6: Fakta, Lore & Analisis Karakter',
                    'seo_description' => 'Ensiklopedia lengkap Lucia di GTA 6: latar belakang penjara Leonida, hubungan dengan Jason, lokasi kunci, dan teori alur cerita.',
                    'reading_time_minutes' => 6,
                    'entity_type' => 'character',
                    'infobox' => [
                        'Nama Lengkap' => 'Lucia',
                        'Peran' => 'Protagonis Utama',
                        'Wilayah Utama' => 'Vice City & Port Gellhorn, Leonida',
                        'Afiliasi' => 'Kemitraan Kriminal bersama Jason',
                        'Status' => 'Aktif (Pembebasan Bersyarat)',
                        'Kemunculan Pertama' => 'Trailer Resmi 1 GTA 6',
                    ],
                    'sources' => [
                        ['label' => 'Rockstar Games Official VI Page', 'url' => 'https://www.rockstargames.com/VI'],
                    ],
                ],
            ],
            [
                'author_id' => $moderator->id,
                'slug' => 'ensiklopedia-wilayah-negara-bagian-leonida',
                'title' => 'Ensiklopedia Wilayah Negara Bagian Leonida: Dari Vice Beach hingga Grassrivers',
                'category' => ArticleCategory::Lore,
                'excerpt' => 'Panduan geografis lengkap tujuh kawasan utama negara bagian Leonida beserta ciri khas budaya, faksi jalanan, dan ikon arsitekturnya.',
                'thumbnail_path' => '/images/samples/article-lore-2.webp',
                'is_featured' => false,
                'views_count' => 3910,
                'published_at' => now()->subDays(5),
                'content_html' => '<h2>Vice City &amp; Vice Beach</h2><p>Jantung neon Leonida memadukan hotel Art Deco klasik, jalan pesisir penuh supercar, serta klub malam megah yang menjadi pusat perekonomian legal maupun bawah tanah.</p><h2>Grassrivers &amp; Leonida Keys</h2><p>Di sebelah barat dan selatan, lanskap berubah drastis menjadi rawa air tawar dengan perahu airboat dan gugusan pulau tropis yang dihubungkan jembatan panjang lintas samudra.</p><h3>Port Gellhorn &amp; Kelly County</h3><p>Kawasan pesisir barat dan pedalaman menghadirkan motel pinggir jalan, pegadaian, arena balap liar, serta aktivitas penyelundupan lintas pelabuhan.</p>',
                'meta_json' => [
                    'reading_time_minutes' => 5,
                    'entity_type' => 'location',
                    'infobox' => [
                        'Nama Wilayah' => 'State of Leonida',
                        'Kota Terbesar' => 'Vice City',
                        'Kawasan Utama' => 'Vice Beach, Grassrivers, Leonida Keys, Port Gellhorn',
                        'Iklim' => 'Tropis Pesisir & Rawa Subtropis',
                        'Inspirasi Dunia Nyata' => 'Florida, Amerika Serikat',
                    ],
                ],
            ],
            [
                'author_id' => $admin->id,
                'slug' => 'panduan-pemula-ekonomi-dan-strategi-awal-leonida',
                'title' => 'Panduan Pemula GTA 6: Strategi Ekonomi, Safehouse & Persiapan Misi Awal',
                'category' => ArticleCategory::Guide,
                'excerpt' => 'Langkah praktis membangun modal awal, mengelola perlengkapan di bagasi kendaraan, dan menghindari kesalahan umum saat baru menjelajahi Leonida.',
                'thumbnail_path' => '/images/samples/article-guide-1.webp',
                'is_featured' => false,
                'views_count' => 3120,
                'published_at' => now()->subDays(6),
                'content_html' => '<h2>1. Prioritaskan Akses Transportasi &amp; Safehouse</h2><p>Pada jam-jam awal permainan, mobilitas adalah kunci. Kenali jaringan jalan tol penghubung Vice City dan Port Gellhorn untuk memotong waktu tempuh misi sekaligus jalur pelarian tercepat.</p><h2>2. Manajemen Inventaris &amp; Persenjataan</h2><p>Biasakan memeriksa kelengkapan perlengkapan sebelum memasuki area dengan tingkat pengawasan polisi tinggi. Simpan senjata cadangan di kendaraan pribadi agar fleksibel di misi penyergapan.</p><h3>3. Manfaatkan Peta Interaktif Leonida</h3><p>Gunakan fitur penanda lokasi pada halaman Peta Interaktif PusatGTA6.id untuk mencatat titik toko, senjata rahasia, dan collectibles yang sudah Anda ambil.</p>',
                'meta_json' => [
                    'reading_time_minutes' => 5,
                    'entity_type' => 'mission',
                    'infobox' => [
                        'Tingkat Kesulitan' => 'Pemula',
                        'Estimasi Durasi' => '2–3 Jam Awal',
                        'Platform' => 'PS5, Xbox Series X|S, PC',
                        'Fokus Utama' => 'Modal Awal & Mobilitas',
                    ],
                ],
            ],
            [
                'author_id' => $moderator->id,
                'slug' => 'lokasi-senjata-rahasia-vice-beach',
                'title' => 'Panduan Lokasi Senjata & Collectibles Awal di Sepanjang Vice Beach',
                'category' => ArticleCategory::Guide,
                'excerpt' => 'Rute tercepat mengumpulkan item koleksi tersembunyi dan perlengkapan langka di sepanjang garis pantai Vice Beach tanpa memicu bintang polisi.',
                'thumbnail_path' => '/images/samples/article-guide-2.webp',
                'is_featured' => false,
                'views_count' => 2740,
                'published_at' => now()->subDays(7),
                'content_html' => '<h2>Rute Utara ke Selatan Vice Beach</h2><p>Mulailah dari dermaga utara saat fajar untuk memudahkan pencarian peti tersembunyi di bawah jembatan penyeberangan pantai. Sebagian besar titik dapat dijangkau menggunakan jet ski maupun sepeda motor.</p><h3>Daftar Titik Kunci</h3><ul><li><strong>Menara Penjaga Pantai Utara:</strong> Di balik ruang penyimpanan perlengkapan air.</li><li><strong>Parkiran Hotel Art Deco:</strong> Lantai atap bagian timur menghadap lautan.</li><li><strong>Dermaga Selatan Keys:</strong> Ujung pelabuhan perahu nelayan.</li></ul>',
                'meta_json' => [
                    'reading_time_minutes' => 4,
                    'entity_type' => 'weapon',
                    'infobox' => [
                        'Wilayah' => 'Vice Beach',
                        'Total Titik' => '7 Lokasi Kunci',
                        'Hadiah Utama' => 'Perlengkapan Taktis + Bonus Uang',
                    ],
                ],
            ],
            [
                'author_id' => $admin->id,
                'slug' => 'daftar-kode-cheat-gta-6-ps5-xbox-pc',
                'title' => 'Daftar Kode Cheat GTA 6 Lengkap (PS5, Xbox Series X|S & PC) — Panduan Aman',
                'category' => ArticleCategory::Cheat,
                'excerpt' => 'Kompilasi format kode cheat konsol dan PC, aturan dampak terhadap Trophy/Achievement, serta cara aman membuat save slot terpisah sebelum bereksperimen.',
                'thumbnail_path' => '/images/samples/article-cheat-1.webp',
                'is_featured' => false,
                'views_count' => 5490,
                'published_at' => now()->subDays(1),
                'content_html' => '<h2>Aturan Penting Sebelum Mengaktifkan Cheat</h2><p>Seperti tradisi gim Rockstar Games, mengaktifkan kode cheat pada sesi aktif akan menonaktifkan perolehan <strong>Trophy / Achievement</strong> hingga Anda memuat ulang file simpanan bersih. Selalu buat manual save terpisah terlebih dahulu.</p><h2>Kategori Kode yang Paling Dicari</h2><table><thead><tr><th>Kategori</th><th>Efek Utama</th><th>Catatan Keamanan Save</th></tr></thead><tbody><tr><td>Kesehatan &amp; Armor</td><td>Memulihkan bar darah &amp; pelindung penuh</td><td>Nonaktifkan Trophy di sesi aktif</td></tr><tr><td>Level Wanted</td><td>Menurunkan / menaikkan tingkat buronan</td><td>Aman dicoba di slot sandbox</td></tr><tr><td>Cuaca &amp; Kendaraan</td><td>Mengubah cuaca tropis atau memunculkan kendaraan</td><td>Tidak permanen setelah restart</td></tr></tbody></table><h3>Pembaruan Berkelanjutan</h3><p>Halaman ini diperbarui secara rutin oleh tim editorial PusatGTA6.id segera setelah kombinasi resmi terbaru terverifikasi pada setiap platform.</p>',
                'meta_json' => [
                    'reading_time_minutes' => 4,
                    'entity_type' => 'cheat',
                    'infobox' => [
                        'Platform' => 'PS5 / Xbox Series X|S / PC',
                        'Status Verifikasi' => 'Diperbarui Berkala',
                        'Dampak Trophy' => 'Menonaktifkan Trophy Sesi Aktif',
                    ],
                ],
            ],
            [
                'author_id' => $moderator->id,
                'slug' => 'rahasia-easter-egg-rawa-grassrivers',
                'title' => '5 Rahasia & Easter Egg Misterius di Kawasan Rawa Grassrivers',
                'category' => ArticleCategory::Cheat,
                'excerpt' => 'Kumpulan misteri lingkungan, rujukan klasik Vice City, dan fenomena malam hari di kawasan rawa Grassrivers yang wajib ditelusuri pemburu rahasia.',
                'thumbnail_path' => '/images/samples/article-cheat-2.webp',
                'is_featured' => false,
                'views_count' => 1980,
                'published_at' => now()->subDays(8),
                'content_html' => '<h2>Jejak Nostalgia Era Vice City</h2><p>Di beberapa pos kayu terpencil tepi Grassrivers, pemain dapat menemukan poster klasik, bangkai perahu bermerek lawas, serta siaran radio gelap pada frekuensi tertentu menjelang tengah malam.</p><h2>Tips Eksplorasi Malam Hari</h2><p>Gunakan kendaraan airboat dengan lampu sorot depan dan bawa persediaan medis yang cukup karena visibilitas kabut rawa turun drastis setelah pukul 22.00 waktu in-game.</p>',
                'meta_json' => [
                    'reading_time_minutes' => 3,
                    'entity_type' => 'cheat',
                ],
            ],
        ];

        foreach ($articles as $data) {
            Article::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    ...$data,
                    'status' => 'published',
                ],
            );
        }
    }

    private function seedForum(User $admin, User $moderator, User $kingpin, User $informan, User $wargaBaru): void
    {
        if (Thread::query()->exists()) {
            return;
        }

        $categories = ForumCategory::query()->get()->keyBy('slug');

        // 1. Pinned welcome thread
        $pinned = Thread::query()->create([
            'user_id' => $admin->id,
            'category_id' => $categories['obrolan-bebas-leonida']->id,
            'title' => '[WAJIB BACA] Peraturan Komunitas, Sistem Pangkat Leonida & Panduan Anti-Spam',
            'slug' => 'peraturan-komunitas-sistem-pangkat-leonida-dan-panduan-anti-spam',
            'body' => "Selamat datang di **Forum PusatGTA6.id**!\n\nAgar diskusi tetap nyaman, informatif, dan aman bagi semua penggemar GTA 6 di Indonesia, mohon patuhi aturan berikut:\n\n1. Gunakan kategori yang sesuai (khusus pertanyaan misi/teknis gunakan kategori Q&A agar bisa menandai **Best Answer**).\n2. Dilarang mengirim tautan spam, promosi ilegal, atau file bajakan.\n3. Akun baru (< 3 hari) belum dapat menyertakan tautan eksternal.\n4. Kumpulkan poin reputasi dari **Warga Baru Leonida** hingga **Kingpin** (1.500+ poin) dengan membantu sesama anggota!",
            'last_activity_at' => now()->subHours(2),
        ]);
        $pinned->forceFill(['is_pinned' => true, 'views_count' => 1240])->save();

        // 2. Q&A Thread with 3 replies + nested reply + Best Answer
        $qaThread = Thread::query()->create([
            'user_id' => $wargaBaru->id,
            'category_id' => $categories['tanya-jawab-panduan']->id,
            'title' => 'Apakah kode cheat GTA 6 menonaktifkan Trophy PS5 secara permanen?',
            'slug' => 'apakah-kode-cheat-gta-6-menonaktifkan-trophy-ps5-secara-permanen',
            'body' => "Halo rekan-rekan Leonida, saya baru mulai main di PS5 dan ingin mencoba mode bebas pakai cheat untuk eksplorasi Vice Beach.\n\nKalau kita aktifkan cheat, apakah **Trophy** jadi terkunci permanen di seluruh save game, atau hanya di sesi itu saja?",
            'last_activity_at' => now()->subHours(1),
        ]);
        $qaThread->forceFill(['views_count' => 685])->save();

        $bestReply = ThreadReply::query()->create([
            'thread_id' => $qaThread->id,
            'user_id' => $kingpin->id,
            'body' => "Tidak permanen kok! Kuncinya ada di **slot manual save terpisah**:\n\n1. Simpan progres bersih Anda di **Slot 1** sebelum memasukkan cheat.\n2. Aktifkan cheat sesuka hati untuk bersenang-senang — selama sesi itu aktif, Trophy memang dimatikan.\n3. **Jangan menimpa Slot 1** setelah cheat aktif. Cukup *load* kembali Slot 1 (atau restart gim) maka perolehan Trophy kembali normal 100%.",
        ]);
        $bestReply->forceFill(['is_best_answer' => true, 'likes_count' => 14])->save();

        $nestedReply = ThreadReply::query()->create([
            'thread_id' => $qaThread->id,
            'user_id' => $wargaBaru->id,
            'parent_id' => $bestReply->id,
            'body' => 'Mantap penjelasannya bang! Jadi aman selama auto-save tidak menimpa slot manual ya. Langsung saya tandai Best Answer!',
        ]);
        $nestedReply->forceFill(['likes_count' => 3])->save();

        $extraReply = ThreadReply::query()->create([
            'thread_id' => $qaThread->id,
            'user_id' => $informan->id,
            'body' => 'Tambahan tipis: matikan fitur *Auto-Save* sementara dari menu Pengaturan sebelum tes cheat supaya tidak sengaja menimpa progres utama.',
        ]);
        $extraReply->forceFill(['likes_count' => 7])->save();

        $qaThread->forceFill([
            'best_answer_reply_id' => $bestReply->id,
            'replies_count' => 3,
        ])->save();

        // 3. Theory thread
        $theory = Thread::query()->create([
            'user_id' => $kingpin->id,
            'category_id' => $categories['teori-bedah-story']->id,
            'title' => 'Teori: Hubungan Gelang Pemantau Lucia dengan Pembukaan Wilayah Map Bertahap',
            'slug' => 'teori-hubungan-gelang-pemantau-lucia-dengan-pembukaan-wilayah-map',
            'body' => "Perhatikan artwork resmi yang memperlihatkan **ankle monitor** di kaki kanan Lucia.\n\nMenurut saya ini cara cerdas Rockstar menghidupkan kembali mekanisme klasik pembatasan wilayah awal di era Vice City tanpa alasan badai buatan—kalau keluar zona pembebasan bersyarat di Bab 1, langsung memicu respons aparat Leonida!",
            'last_activity_at' => now()->subHours(4),
        ]);
        $theory->forceFill(['views_count' => 910, 'replies_count' => 1])->save();
        ThreadReply::query()->create([
            'thread_id' => $theory->id,
            'user_id' => $moderator->id,
            'body' => 'Masuk akal banget! Bisa juga jadi mekanik misi tersendiri di mana Jason harus meretas sinyal tracker sebelum mereka kabur ke Leonida Keys.',
        ]);

        // 4. Mabar / Crew (Sponsored thread example)
        $crew = Thread::query()->create([
            'user_id' => $informan->id,
            'category_id' => $categories['cari-mabar-kru']->id,
            'title' => '[REKRUTMEN KRU] Nusantara Vice Syndicate — Cari Anggota Mabar Malam WIB',
            'slug' => 'rekrutmen-kru-nusantara-vice-syndicate-cari-anggota-mabar-malam-wib',
            'body' => "Kami membuka rekrutmen kru santai untuk persiapan heist, konvoi mobil klasik Vice Beach, dan sesi foto bareng.\n\n- Jadwal aktif: **20.00 – 23.30 WIB**\n- Platform: PS5 & lintas komunitas Discord\n- Syarat: Anti-toxic dan siap main kooperatif.",
            'last_activity_at' => now()->subHours(6),
        ]);
        $crew->forceFill(['is_sponsored' => true, 'views_count' => 540])->save();

        // 5. Tech / PC Q&A
        $tech = Thread::query()->create([
            'user_id' => $informan->id,
            'category_id' => $categories['teknis-spesifikasi-pc']->id,
            'title' => 'Prediksi Kebutuhan VRAM & SSD NVMe untuk GTA 6 PC (1080p vs 1440p 60 FPS)',
            'slug' => 'prediksi-kebutuhan-vram-dan-ssd-nvme-untuk-gta-6-pc',
            'body' => 'Melihat kepadatan aset dan ray-tracing global illumination di trailer, apakah GPU 8GB VRAM masih kuat untuk 1080p High, atau sebaiknya mulai upgrade ke kelas 12GB–16GB VRAM?',
            'last_activity_at' => now()->subHours(8),
        ]);
        $tech->forceFill(['views_count' => 775, 'replies_count' => 1])->save();
        ThreadReply::query()->create([
            'thread_id' => $tech->id,
            'user_id' => $kingpin->id,
            'body' => 'Untuk 1440p dengan ray tracing aktif, kelas **12GB–16GB VRAM** plus **SSD NVMe PCIe Gen 4** hampir pasti jadi sweet spot agar streaming tekstur kota tidak stutter.',
        ]);

        // 6. Casual chat
        $casual = Thread::query()->create([
            'user_id' => $moderator->id,
            'category_id' => $categories['obrolan-bebas-leonida']->id,
            'title' => 'Stasiun Radio & Genre Musik Impian Kalian Saat Cruising di Ocean Drive?',
            'slug' => 'stasiun-radio-dan-genre-musik-impian-saat-cruising-ocean-drive',
            'body' => 'Kalau dulu Vice City identik banget dengan synth-pop 80-an di Flash FM dan Emotion 98.3, menurut kalian genre apa yang wajib balik di GTA 6?',
            'last_activity_at' => now()->subHours(12),
        ]);
        $casual->forceFill(['views_count' => 420])->save();
    }

    private function seedMods(User $admin, User $kingpin, User $informan): void
    {
        $mods = [
            [
                'submitted_by' => $kingpin->id,
                'approved_by' => $admin->id,
                'slug' => 'paket-livery-angkot-dan-ojol-vice-city',
                'title' => 'Paket Livery Angkot & Ojol Nusantara — Vice Beach Edition',
                'creator_name' => 'GarasiModIndo',
                'category' => ModCategory::Kendaraan,
                'game_version' => 'v1.0.x PC (Modding Ready)',
                'summary' => 'Koleksi tekstur livery lokal Indonesia beresolusi 4K lengkap dengan pelat nomor kustom dan varian kendaraan penumpang jalanan Vice City.',
                'install_guide' => "### Langkah Instalasi Aman\n1. Unduh arsip resmi melalui tautan **GitHub Releases** di atas.\n2. Pastikan Anda sudah membuat *backup* folder `mods/`.\n3. Ekstrak file tekstur ke direktori `mods/vehicles/livery_nusantara/`.\n4. Jalankan gim dan muat kendaraan dari menu garasi atau *trainer*.",
                'youtube_url' => 'https://www.youtube.com/watch?v=QdBZY2fkU-0',
                'external_download_url' => 'https://github.com/pusatgta6-community/vice-nusantara-livery/releases',
                'external_host' => 'GitHub',
                'screenshots_json' => [
                    [
                        'path' => '/images/samples/mod-angkot.webp',
                        'alt' => 'Tampilan Paket Livery Nusantara di jalanan Vice Beach',
                        'width' => 1280,
                        'height' => 720,
                        'size_kb' => 12,
                        'is_cover' => true,
                    ],
                ],
                'downloads_count' => 1420,
                'status' => ModerationStatus::Approved,
                'approved_at' => now()->subDays(2),
            ],
            [
                'submitted_by' => $informan->id,
                'approved_by' => $admin->id,
                'slug' => 'leonida-neon-realism-reshade-preset',
                'title' => 'Leonida Neon Realism — ReShade Preset Siang & Malam',
                'creator_name' => 'ViceVisuals',
                'category' => ModCategory::Grafis,
                'game_version' => 'v1.0.x PC',
                'summary' => 'Preset warna sinematik ringan (penurunan FPS < 3%) yang mempertajam kontras lampu neon malam hari dan warna air laut tropis Leonida Keys.',
                'install_guide' => "### Cara Pasang\n1. Pasang ReShade terbaru terlebih dahulu.\n2. Unduh file `.ini` preset dari tautan Nexus Mods.\n3. Salin ke folder utama gim dan pilih preset melalui overlay `Home`.",
                'youtube_url' => null,
                'external_download_url' => 'https://www.nexusmods.com/gta6/mods/101',
                'external_host' => 'Nexus Mods',
                'screenshots_json' => [
                    [
                        'path' => '/images/samples/mod-grafis.webp',
                        'alt' => 'Perbandingan pencahayaan neon Leonida Realism ReShade',
                        'width' => 1280,
                        'height' => 720,
                        'size_kb' => 11,
                        'is_cover' => true,
                    ],
                ],
                'downloads_count' => 2180,
                'status' => ModerationStatus::Approved,
                'approved_at' => now()->subDays(3),
            ],
            [
                'submitted_by' => $kingpin->id,
                'approved_by' => $admin->id,
                'slug' => 'realistic-fuel-dan-traffic-ai-leonida',
                'title' => 'Realistic Fuel & Smart Traffic AI Overhaul',
                'creator_name' => 'ScriptForgeID',
                'category' => ModCategory::Script,
                'game_version' => 'v1.0.x PC',
                'summary' => 'Menambahkan sistem konsumsi bahan bakar realistis di SPBU Leonida serta perilaku lampu sein dan kepadatan lalu lintas jam sibuk.',
                'install_guide' => "### Cara Pasang\n1. Pastikan *Script Hook* versi kompatibel sudah terpasang.\n2. Unduh skrip dari Google Drive terverifikasi.\n3. Letakkan file ke folder `scripts/` dan atur opsi konsumsi di `fuel_config.ini`.",
                'youtube_url' => null,
                'external_download_url' => 'https://drive.google.com/file/d/1ExampleRealisticFuelModID/view',
                'external_host' => 'Google Drive',
                'screenshots_json' => [
                    [
                        'path' => '/images/samples/mod-script.webp',
                        'alt' => 'Antarmuka HUD bahan bakar dan kepadatan lalu lintas',
                        'width' => 1280,
                        'height' => 720,
                        'size_kb' => 13,
                        'is_cover' => true,
                    ],
                ],
                'downloads_count' => 890,
                'status' => ModerationStatus::Approved,
                'approved_at' => now()->subDays(5),
            ],
            [
                'submitted_by' => $informan->id,
                'approved_by' => null,
                'slug' => 'warung-nusantara-vice-beach-map-addon',
                'title' => 'Warung Nusantara & Pos Ronda Pinggir Pantai Vice Beach',
                'creator_name' => 'MapperLeonida',
                'category' => ModCategory::Map,
                'game_version' => 'v1.0.x PC',
                'summary' => 'Add-on map kustom menghadirkan area nongkrong bergaya warung pesisir Nusantara lengkap dengan properti interaktif dan pencahayaan malam.',
                'install_guide' => "### Cara Pasang\n1. Unduh paket XML/YMAP dari MediaFire.\n2. Muat menggunakan Map Editor di folder `addons/maps/`.",
                'youtube_url' => null,
                'external_download_url' => 'https://www.mediafire.com/file/examplewarungnusantara/info',
                'external_host' => 'MediaFire',
                'screenshots_json' => [
                    [
                        'path' => '/images/samples/mod-map.webp',
                        'alt' => 'Preview map add-on Warung Nusantara Vice Beach',
                        'width' => 1280,
                        'height' => 720,
                        'size_kb' => 10,
                        'is_cover' => true,
                    ],
                ],
                'downloads_count' => 0,
                'status' => ModerationStatus::Pending,
                'approved_at' => null,
            ],
        ];

        foreach ($mods as $data) {
            if (Mod::query()->where('slug', $data['slug'])->exists()) {
                continue;
            }

            $mod = new Mod(collect($data)->except(['approved_by', 'downloads_count', 'status', 'approved_at'])->all());
            $mod->forceFill([
                'approved_by' => $data['approved_by'],
                'downloads_count' => $data['downloads_count'],
                'status' => $data['status'],
                'approved_at' => $data['approved_at'],
            ])->save();
        }
    }

    private function seedFanArts(User $admin, User $kingpin, User $informan, User $wargaBaru): void
    {
        $items = [
            [
                'user_id' => $kingpin->id,
                'approved_by' => $admin->id,
                'title' => 'Neon Sunset Over Ocean Drive',
                'slug' => 'neon-sunset-over-ocean-drive',
                'style_category' => FanArtStyle::Ilustrasi,
                'image_path' => '/images/samples/fanart-1.webp',
                'caption' => 'Ilustrasi digital terinspirasi atmosfer matahari terbenam Vice Beach dengan palet magenta-cyan klasik.',
                'social_link' => 'https://instagram.com/dimasvice_vp',
                'likes_count' => 48,
                'status' => ModerationStatus::Approved,
                'approved_at' => now()->subDays(1),
            ],
            [
                'user_id' => $informan->id,
                'approved_by' => $admin->id,
                'title' => 'Midnight Drift di Port Gellhorn',
                'slug' => 'midnight-drift-di-port-gellhorn',
                'style_category' => FanArtStyle::VirtualPhotography,
                'image_path' => '/images/samples/fanart-2.webp',
                'caption' => 'Eksplorasi pencahayaan basah pascahujan di ruas pelabuhan Port Gellhorn menggunakan lensa tele 85mm.',
                'social_link' => 'https://x.com/nadiakeys_id',
                'likes_count' => 35,
                'status' => ModerationStatus::Approved,
                'approved_at' => now()->subDays(2),
            ],
            [
                'user_id' => $kingpin->id,
                'approved_by' => $admin->id,
                'title' => 'Lucia & Jason: Leonida Nights Poster',
                'slug' => 'lucia-dan-jason-leonida-nights-poster',
                'style_category' => FanArtStyle::Poster,
                'image_path' => '/images/samples/fanart-3.webp',
                'caption' => 'Konsep poster kolektor bergaya retro Art Deco untuk dinding kamar penggemar GTA 6.',
                'social_link' => 'https://instagram.com/dimasvice_vp',
                'likes_count' => 62,
                'status' => ModerationStatus::Approved,
                'approved_at' => now()->subDays(3),
            ],
            [
                'user_id' => $wargaBaru->id,
                'approved_by' => null,
                'title' => 'Vice City Skyline 2026 — Blender Cycles',
                'slug' => 'vice-city-skyline-2026-blender-cycles',
                'style_category' => FanArtStyle::Render3d,
                'image_path' => '/images/samples/fanart-4.webp',
                'caption' => 'Eksperimen render 3D gedung pencakar langit pesisir Vice City dengan kabut neon.',
                'social_link' => null,
                'likes_count' => 0,
                'status' => ModerationStatus::Pending,
                'approved_at' => null,
            ],
        ];

        foreach ($items as $data) {
            if (FanArt::query()->where('slug', $data['slug'])->exists()) {
                continue;
            }

            $art = new FanArt(collect($data)->except(['approved_by', 'likes_count', 'status', 'approved_at'])->all());
            $art->forceFill([
                'approved_by' => $data['approved_by'],
                'likes_count' => $data['likes_count'],
                'status' => $data['status'],
                'approved_at' => $data['approved_at'],
            ])->save();
        }
    }

    private function seedMapMarkers(User $admin): void
    {
        if (MapMarker::query()->exists()) {
            return;
        }

        // Koordinat [lat_coord (Y: 0 bawah -> 1400 atas), lng_coord (X: 0 kiri -> 2000 kanan)]
        $markers = [
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Pusat Kota Vice City (Downtown)',
                'description' => 'Kawasan bisnis pencakar langit dengan akses cepat ke dermaga, helipad, dan jaringan tol lintas Leonida.',
                'lat_coord' => 780.0,
                'lng_coord' => 1450.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'related_article_slug' => 'ensiklopedia-wilayah-negara-bagian-leonida',
                    'related_article_section' => 'lore',
                ],
            ],
            [
                'category' => MapMarkerCategory::Senjata,
                'title' => 'Peti Perlengkapan Menara Pantai Utara',
                'description' => 'Terletak di belakang menara penjaga pantai utara Vice Beach, ideal diambil di awal permainan.',
                'lat_coord' => 910.0,
                'lng_coord' => 1730.0,
                'metadata_json' => [
                    'region' => 'Vice Beach',
                    'reward' => 'Senjata Taktis + Amunisi',
                    'unlock_requirement' => 'Terbuka sejak eksplorasi bebas',
                    'related_article_slug' => 'lokasi-senjata-rahasia-vice-beach',
                    'related_article_section' => 'guides',
                ],
            ],
            [
                'category' => MapMarkerCategory::KendaraanLangka,
                'title' => 'Supercar Klasik Parkiran Hotel Art Deco',
                'description' => 'Varian sport klasik berpalet neon kerap muncul di lantai atas parkiran saat sore hari.',
                'lat_coord' => 690.0,
                'lng_coord' => 1740.0,
                'metadata_json' => [
                    'region' => 'Vice Beach',
                    'reward' => 'Kendaraan Sport Langka',
                    'unlock_requirement' => 'Jam 17.00 – 21.00 waktu in-game',
                ],
            ],
            [
                'category' => MapMarkerCategory::EasterEgg,
                'title' => 'Pos Kayu & Siaran Radio Misterius Grassrivers',
                'description' => 'Pos pengamatan tua di tengah rawa yang memancarkan siaran aneh menjelang tengah malam.',
                'lat_coord' => 610.0,
                'lng_coord' => 950.0,
                'metadata_json' => [
                    'region' => 'Grassrivers',
                    'related_article_slug' => 'rahasia-easter-egg-rawa-grassrivers',
                    'related_article_section' => 'cheats',
                ],
            ],
            [
                'category' => MapMarkerCategory::MisiRahasia,
                'title' => 'Kontrak Penyelundup Dermaga Port Gellhorn',
                'description' => 'Temui kontak lokal di belakang gudang kontainer barat untuk membuka misi sampingan berhadiah besar.',
                'lat_coord' => 760.0,
                'lng_coord' => 480.0,
                'metadata_json' => [
                    'region' => 'Port Gellhorn',
                    'reward' => '$15.000 + Reputasi Jalanan',
                    'unlock_requirement' => 'Selesaikan Misi Pembuka Bab 1',
                ],
            ],
            [
                'category' => MapMarkerCategory::Toko,
                'title' => 'Pegadaian & Pasar Perlengkapan Gellhorn',
                'description' => 'Lokasi jual-beli barang jarahan, peralatan pembobol, serta kebutuhan penyamaran.',
                'lat_coord' => 840.0,
                'lng_coord' => 560.0,
                'metadata_json' => [
                    'region' => 'Port Gellhorn',
                    'reward' => 'Diskon Peralatan 15%',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Kapsul Arsip Jembatan Leonida Keys',
                'description' => 'Tersembunyi di pilar beton di bawah jembatan lintas pulau utama Leonida Keys.',
                'lat_coord' => 230.0,
                'lng_coord' => 1220.0,
                'metadata_json' => [
                    'region' => 'Leonida Keys',
                    'reward' => 'Collectible 1/50 + $2.500',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Pelabuhan Wisata & Marina Leonida Keys',
                'description' => 'Titik sewa speedboat dan penyelaman terumbu karang untuk eksplorasi bangkai kapal.',
                'lat_coord' => 155.0,
                'lng_coord' => 900.0,
                'metadata_json' => [
                    'region' => 'Leonida Keys',
                ],
            ],
            [
                'category' => MapMarkerCategory::KendaraanLangka,
                'title' => 'Airboat Modifikasi Tepi Lake Leonida',
                'description' => 'Perahu rawa bertenaga turbo tertambat di dermaga selatan Danau Leonida.',
                'lat_coord' => 1010.0,
                'lng_coord' => 980.0,
                'metadata_json' => [
                    'region' => 'Lake Leonida',
                    'reward' => 'Turbo Airboat',
                ],
            ],
            [
                'category' => MapMarkerCategory::MisiRahasia,
                'title' => 'Arena Balap Liar Malam Kelly County',
                'description' => 'Kompetisi drag race bawah tanah di jalan lurus perkebunan utara Kelly County.',
                'lat_coord' => 1160.0,
                'lng_coord' => 680.0,
                'metadata_json' => [
                    'region' => 'Kelly County',
                    'reward' => '$20.000 + Suku Cadang Kustom',
                    'unlock_requirement' => 'Gunakan kendaraan kelas Muscle/Sport',
                ],
            ],
        ];

        foreach ($markers as $marker) {
            MapMarker::query()->create([
                ...$marker,
                'created_by' => $admin->id,
                'is_active' => true,
            ]);
        }
    }

    private function seedSponsoredSlots(): void
    {
        if (SponsoredSlot::query()->exists()) {
            return;
        }

        SponsoredSlot::query()->create([
            'placement' => 'home_banner',
            'slot_type' => 'sponsored',
            'title' => 'Server Komunitas Leonida RP Indonesia — Open Whitelist Musim Perdana',
            'description' => 'Gabung ratusan pemain Indonesia dengan skenario roleplay terkurasi, ekonomi seimbang, dan staf aktif 24/7.',
            'target_url' => 'https://pusatgta6.id/iklan',
            'badge_label' => 'Sponsor',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonths(3),
            'is_active' => true,
        ]);

        SponsoredSlot::query()->create([
            'placement' => 'sidebar_card',
            'slot_type' => 'affiliate',
            'title' => 'Rekomendasi Top-Up PlayStation Store & Steam Wallet Resmi',
            'description' => 'Siapkan saldo untuk pre-order GTA 6 dan langganan PS Plus melalui mitra voucher resmi Indonesia.',
            'target_url' => 'https://pusatgta6.id/iklan',
            'badge_label' => 'Tautan Afiliasi',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonths(6),
            'is_active' => true,
        ]);
    }
}
