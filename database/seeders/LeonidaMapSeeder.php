<?php

namespace Database\Seeders;

use App\Enums\MapMarkerCategory;
use App\Enums\UserRole;
use App\Models\MapMarker;
use App\Models\User;
use Illuminate\Database\Seeder;

class LeonidaMapSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', UserRole::Admin)->first()
            ?? User::query()->first();

        if ($admin === null) {
            return;
        }

        // Koordinat 1400x1400 terkalibrasi langsung terhadap public/images/map-tiles/ (dari Leonida_Map_Poster_Printable.jpg)
        $markers = [
            // === VICE CITY & VICE-DALE COUNTY ===
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Pusat Kota Vice City (Downtown)',
                'description' => 'Kawasan bisnis pencakar langit dengan akses cepat ke dermaga, helipad, dan jaringan jalan tol lintas Leonida.',
                'lat_coord' => 645.0,
                'lng_coord' => 912.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'landmark',
                    'related_article_slug' => 'ensiklopedia-wilayah-negara-bagian-leonida',
                    'related_article_section' => 'lore',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Bandara Internasional Vice City (VCIA)',
                'description' => 'Bandara utama dengan landasan pacu silang, hanggar kargo, dan jalur cepat menuju Interstate 404.',
                'lat_coord' => 590.0,
                'lng_coord' => 772.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'airport',
                    'unlock_requirement' => 'Akses area apron memicu status buronan',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Pelabuhan Kontainer Port Vice City',
                'description' => 'Terminal kargo internasional tempat kapal kontainer bersandar dengan jembatan penghubung ke Vice Beach.',
                'lat_coord' => 608.0,
                'lng_coord' => 1020.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'boat',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Safehouse Apartemen Little Cuba',
                'description' => 'Tempat persembunyian strategis di blok barat Downtown lengkap dengan garasi dan lemari perlengkapan.',
                'lat_coord' => 648.0,
                'lng_coord' => 868.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'safehouse',
                    'unlock_requirement' => 'Terbuka di Bab 1',
                ],
            ],
            [
                'category' => MapMarkerCategory::Toko,
                'title' => 'Ammu-Nation & Lapangan Tembak Rockridge',
                'description' => 'Toko senjata berlisensi di koridor Rockridge dengan opsi modifikasi laras, optik, dan armor berat.',
                'lat_coord' => 690.0,
                'lng_coord' => 862.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'weapon',
                    'reward' => 'Diskon Amunisi 10%',
                ],
            ],
            [
                'category' => MapMarkerCategory::Toko,
                'title' => 'Pay \'N\' Spray & Bengkel Stockyard',
                'description' => 'Bengkel cat ulang kilat untuk menghilangkan kejaran polisi serta pemasangan turbo di utara Crosstown.',
                'lat_coord' => 760.0,
                'lng_coord' => 932.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'shop',
                ],
            ],
            [
                'category' => MapMarkerCategory::Toko,
                'title' => 'Butik & Salon Mewah La Perle',
                'description' => 'Pusat pakaian desainer, aksesori jam tangan mewah, dan perubahan gaya rambut di distrik La Perle.',
                'lat_coord' => 708.0,
                'lng_coord' => 916.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'shop',
                ],
            ],
            [
                'category' => MapMarkerCategory::MisiRahasia,
                'title' => 'Perampokan Brankas Bank Bayside',
                'description' => 'Kontrak sisi gelap berisiko tinggi yang membutuhkan peretas sinyal dan jalur kabur cepat lewat Route 97.',
                'lat_coord' => 732.0,
                'lng_coord' => 938.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'restricted',
                    'reward' => '$45.000 + Reputasi Kriminal',
                    'unlock_requirement' => 'Bawa perlengkapan pembobol',
                ],
            ],
            [
                'category' => MapMarkerCategory::MisiRahasia,
                'title' => 'Sirkuit Balap Jalanan Tequesta & Tol 397',
                'description' => 'Titik temu pembalap liar setiap tengah malam melintasi simpang susun utama menuju pesisir selatan.',
                'lat_coord' => 560.0,
                'lng_coord' => 932.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'race',
                    'reward' => '$12.500 + Livery Eksklusif',
                    'unlock_requirement' => 'Pukul 22.00 – 03.00 waktu in-game',
                ],
            ],
            [
                'category' => MapMarkerCategory::MisiRahasia,
                'title' => 'Operasi Geng Breakwater Quarry',
                'description' => 'Markas kelompok bersenjata di tambang terbuka barat VCIA yang menyimpan peti selundupan bernilai tinggi.',
                'lat_coord' => 575.0,
                'lng_coord' => 632.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'restricted',
                    'reward' => '$18.000 + Senjata Berat',
                ],
            ],
            [
                'category' => MapMarkerCategory::KendaraanLangka,
                'title' => 'Jet Pribadi Hanggar Selatan VCIA',
                'description' => 'Pesawat jet kompak terparkir di hanggar ujung selatan landasan VCIA, ideal untuk melintas cepat ke utara.',
                'lat_coord' => 545.0,
                'lng_coord' => 798.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'airport',
                    'reward' => 'Jet Eksekutif',
                ],
            ],
            [
                'category' => MapMarkerCategory::KendaraanLangka,
                'title' => 'Ramp Stunt Jump Simpang Interstate 404',
                'description' => 'Lompatan spektakuler dari jalur layang Interstate 404 menuju atap gedung logistik barat Vice City.',
                'lat_coord' => 648.0,
                'lng_coord' => 705.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'stunt',
                    'reward' => 'Stunt Jump 1/30',
                ],
            ],
            [
                'category' => MapMarkerCategory::KendaraanLangka,
                'title' => 'Mobil Muscle Klasik Peacock Bay',
                'description' => 'Varian muscle klasik bermesin V8 supercharger sering muncul di area parkir marina Peacock Bay.',
                'lat_coord' => 515.0,
                'lng_coord' => 948.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'car',
                    'reward' => 'Muscle Car Langka',
                ],
            ],
            [
                'category' => MapMarkerCategory::Senjata,
                'title' => 'Peti Senjata Atap Parkiran Crosstown',
                'description' => 'Kotak amunisi taktis tersembunyi di balik unit AC lantai atap gedung parkir kawasan Crosstown.',
                'lat_coord' => 678.0,
                'lng_coord' => 902.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'weapon',
                    'reward' => 'SMG Taktis + Peredam',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Kartu Koleksi Mural Decor District',
                'description' => 'Kartu koleksi langka terselip di gang mural warna-warni di distrik desain kreatif utara Vice City.',
                'lat_coord' => 792.0,
                'lng_coord' => 938.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'card',
                    'reward' => 'Kartu Koleksi 4/50 + $2.000',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Spot Foto Panorama Hamlet & Southside',
                'description' => 'Titik foto virtual photography di pinggiran selatan Vice-Dale menghadap koridor Hamlet dan kanal selatan.',
                'lat_coord' => 425.0,
                'lng_coord' => 765.0,
                'metadata_json' => [
                    'region' => 'Vice City',
                    'icon' => 'camera',
                    'reward' => 'Tantangan Foto 2/20',
                ],
            ],
            [
                'category' => MapMarkerCategory::EasterEgg,
                'title' => 'Mural Nostalgia Starfish Island',
                'description' => 'Rujukan halus era klasik Vice City terlukis di tembok belakang vila tua di pulau mewah Starfish Island.',
                'lat_coord' => 670.0,
                'lng_coord' => 1005.0,
                'metadata_json' => [
                    'region' => 'Vice Beach',
                    'icon' => 'easter_egg',
                ],
            ],

            // === VICE BEACH ===
            [
                'category' => MapMarkerCategory::Senjata,
                'title' => 'Peti Perlengkapan Menara Pantai Utara',
                'description' => 'Terletak di belakang menara penjaga pantai Washington Beach di utara Vice Beach, ideal diambil di awal gim.',
                'lat_coord' => 778.0,
                'lng_coord' => 1082.0,
                'metadata_json' => [
                    'region' => 'Vice Beach',
                    'icon' => 'weapon',
                    'reward' => 'Senjata Taktis + Amunisi',
                    'unlock_requirement' => 'Terbuka sejak eksplorasi bebas',
                    'related_article_slug' => 'lokasi-senjata-rahasia-vice-beach',
                    'related_article_section' => 'guides',
                ],
            ],
            [
                'category' => MapMarkerCategory::KendaraanLangka,
                'title' => 'Supercar Klasik Parkiran Hotel Art Deco',
                'description' => 'Varian sport klasik berpalet neon kerap muncul di lantai atas parkiran Ocean Beach saat sore hari.',
                'lat_coord' => 658.0,
                'lng_coord' => 1078.0,
                'metadata_json' => [
                    'region' => 'Vice Beach',
                    'icon' => 'car',
                    'reward' => 'Kendaraan Sport Langka',
                    'unlock_requirement' => 'Jam 17.00 – 21.00 waktu in-game',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Ocean Drive Promenade & Glory Island',
                'description' => 'Koridor pantai paling ikonik di Vice Beach dipenuhi hotel Art Deco, supercar, dan kehidupan malam.',
                'lat_coord' => 745.0,
                'lng_coord' => 1068.0,
                'metadata_json' => [
                    'region' => 'Vice Beach',
                    'icon' => 'landmark',
                    'related_article_slug' => 'lokasi-senjata-rahasia-vice-beach',
                    'related_article_section' => 'guides',
                ],
            ],
            [
                'category' => MapMarkerCategory::KendaraanLangka,
                'title' => 'Marina Yacht Vespucci & Casanova Island',
                'description' => 'Dermaga kapal pesiar mewah di pulau-pulau teluk dengan akses jet ski dan speedboat berkecepatan tinggi.',
                'lat_coord' => 718.0,
                'lng_coord' => 1015.0,
                'metadata_json' => [
                    'region' => 'Vice Beach',
                    'icon' => 'boat',
                    'reward' => 'Speedboat Balap',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Peti Harta Rialto & Catalan Islands',
                'description' => 'Peti tahan air tersembunyi di dermaga kayu pulau pribadi di tengah teluk antara Vice City dan Vice Beach.',
                'lat_coord' => 735.0,
                'lng_coord' => 982.0,
                'metadata_json' => [
                    'region' => 'Vice Beach',
                    'icon' => 'chest',
                    'reward' => '$5.000 + Jam Tangan Kolektor',
                ],
            ],
            [
                'category' => MapMarkerCategory::KendaraanLangka,
                'title' => 'Stunt Jump Jembatan Dalton Island',
                'description' => 'Ramp konstruksi di ujung tenggara pelabuhan untuk melompati kanal menuju Dalton Island.',
                'lat_coord' => 558.0,
                'lng_coord' => 1090.0,
                'metadata_json' => [
                    'region' => 'Vice Beach',
                    'icon' => 'stunt',
                    'reward' => 'Stunt Jump 4/30',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Bangkai Kapal Terumbu Gloriana Key',
                'description' => 'Titik selam di perairan dangkal Gloriana Key dengan peti kargo era 80-an yang masih utuh.',
                'lat_coord' => 515.0,
                'lng_coord' => 1020.0,
                'metadata_json' => [
                    'region' => 'Vice Beach',
                    'icon' => 'chest',
                    'reward' => '$7.500 + Artefak Laut',
                    'unlock_requirement' => 'Gunakan perlengkapan selam',
                ],
            ],
            [
                'category' => MapMarkerCategory::EasterEgg,
                'title' => 'Sinyal Anomali Catalan Key',
                'description' => 'Radar kapal bergetar aneh di koordinat terumbu Catalan Key setiap malam badai.',
                'lat_coord' => 492.0,
                'lng_coord' => 948.0,
                'metadata_json' => [
                    'region' => 'Vice Beach',
                    'icon' => 'easter_egg',
                ],
            ],

            // === LEONARD COUNTY & LAKE LEONIDA ===
            [
                'category' => MapMarkerCategory::KendaraanLangka,
                'title' => 'Airboat Modifikasi Tepi Lake Leonida',
                'description' => 'Perahu rawa bertenaga turbo tertambat di dermaga selatan Danau Leonida.',
                'lat_coord' => 942.0,
                'lng_coord' => 822.0,
                'metadata_json' => [
                    'region' => 'Leonard County',
                    'icon' => 'boat',
                    'reward' => 'Turbo Airboat',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Kota Industri & Sirkuit Ambrosia',
                'description' => 'Pusat industri pertanian di tepi barat Danau Leonida yang terkenal dengan lintasan balap Ambrosia Raceway.',
                'lat_coord' => 912.0,
                'lng_coord' => 765.0,
                'metadata_json' => [
                    'region' => 'Leonard County',
                    'icon' => 'landmark',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Kapsul Rahasia Pulau Kecil Danau',
                'description' => 'Terletak di gugusan batu tepi Danau Leonida, terlihat jelas saat permukaan air surut.',
                'lat_coord' => 998.0,
                'lng_coord' => 810.0,
                'metadata_json' => [
                    'region' => 'Leonard County',
                    'icon' => 'chest',
                    'reward' => '$4.000 + Collectible',
                ],
            ],
            [
                'category' => MapMarkerCategory::MisiRahasia,
                'title' => 'Turnamen Balap Airboat Lake Leonida',
                'description' => 'Lomba ketangkasan melintasi rute apung mengelilingi garis pantai timur Danau Leonida.',
                'lat_coord' => 1018.0,
                'lng_coord' => 865.0,
                'metadata_json' => [
                    'region' => 'Leonard County',
                    'icon' => 'race',
                    'reward' => '$12.000 + Upgrade Mesin Airboat',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Resor Pesisir Waning Sands & Vinewood Beach',
                'description' => 'Kawasan pantai tenang di timur laut Leonard County dengan dermaga memancing dan vila pesisir.',
                'lat_coord' => 948.0,
                'lng_coord' => 965.0,
                'metadata_json' => [
                    'region' => 'Leonard County',
                    'icon' => 'landmark',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Spot Foto Richard Barebone State Park',
                'description' => 'Jalur pendakian pesisir di utara Waning Sands dengan panorama Samudra Atlantik.',
                'lat_coord' => 1042.0,
                'lng_coord' => 938.0,
                'metadata_json' => [
                    'region' => 'Leonard County',
                    'icon' => 'camera',
                    'reward' => 'Tantangan Foto 7/20',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Klub Golf Leaf Links',
                'description' => 'Lapangan golf eksklusif di utara Vice Beach dengan lapangan hijau luas dan helipad anggota.',
                'lat_coord' => 825.0,
                'lng_coord' => 995.0,
                'metadata_json' => [
                    'region' => 'Leonard County',
                    'icon' => 'landmark',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Peti Harta Little Hardin Island',
                'description' => 'Pulau kecil lepas pantai utara Leonard County yang menyimpan peti antik di balik mercusuar mini.',
                'lat_coord' => 1080.0,
                'lng_coord' => 992.0,
                'metadata_json' => [
                    'region' => 'Leonard County',
                    'icon' => 'chest',
                    'reward' => '$6.500 + Collectible',
                ],
            ],
            [
                'category' => MapMarkerCategory::Toko,
                'title' => 'Pusat Perbelanjaan & Bengkel Belville',
                'description' => 'Kota transit strategis di Route 62 lengkap dengan bengkel kendaraan dan toko kebutuhan bertahan hidup.',
                'lat_coord' => 855.0,
                'lng_coord' => 865.0,
                'metadata_json' => [
                    'region' => 'Leonard County',
                    'icon' => 'shop',
                ],
            ],

            // === LUMMOX COUNTY (MOUNT KALAGA & UTARA) ===
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Taman Nasional Mount Kalaga',
                'description' => 'Kawasan pegunungan, hutan pinus, sungai deras, dan jalur berburu paling luas di utara Leonida.',
                'lat_coord' => 1110.0,
                'lng_coord' => 695.0,
                'metadata_json' => [
                    'region' => 'Lummox County',
                    'icon' => 'landmark',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Kota Pelabuhan Utara Millport',
                'description' => 'Kota pesisir timur laut dengan dermaga kayu, galangan kapal, dan jalan utama menuju Mount Kalaga.',
                'lat_coord' => 1105.0,
                'lng_coord' => 872.0,
                'metadata_json' => [
                    'region' => 'Lummox County',
                    'icon' => 'boat',
                ],
            ],
            [
                'category' => MapMarkerCategory::MisiRahasia,
                'title' => 'Ekspedisi Tambang Emas Tua Bonanza',
                'description' => 'Terowongan tambang terbengkalai di perbukitan utara Bonanza & Moreau yang dijaga bandit lokal.',
                'lat_coord' => 1218.0,
                'lng_coord' => 685.0,
                'metadata_json' => [
                    'region' => 'Lummox County',
                    'icon' => 'mission',
                    'reward' => '$16.000 + Batangan Emas',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Peti Rahasia Hyde Island',
                'description' => 'Pulau paling utara Leonida dengan tebing berbatu dan kotak artefak tersembunyi di ujung dermaga.',
                'lat_coord' => 1265.0,
                'lng_coord' => 775.0,
                'metadata_json' => [
                    'region' => 'Lummox County',
                    'icon' => 'chest',
                    'reward' => '$8.000 + Collectible',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Spot Foto Kepulauan Frampton Islands',
                'description' => 'Gugusan pulau hijau di muara Sungai Moreau dengan pemandangan matahari terbit terbaik.',
                'lat_coord' => 1218.0,
                'lng_coord' => 850.0,
                'metadata_json' => [
                    'region' => 'Lummox County',
                    'icon' => 'camera',
                    'reward' => 'Tantangan Foto 10/20',
                ],
            ],
            [
                'category' => MapMarkerCategory::EasterEgg,
                'title' => 'Misteri Kabut Featherstone Islands',
                'description' => 'Pulau terpencil barat laut yang memunculkan penampakan kapal hantu saat kabut dini hari.',
                'lat_coord' => 1200.0,
                'lng_coord' => 572.0,
                'metadata_json' => [
                    'region' => 'Lummox County',
                    'icon' => 'easter_egg',
                ],
            ],
            [
                'category' => MapMarkerCategory::MisiRahasia,
                'title' => 'Arena Balap Off-Road Grayson (Route 628)',
                'description' => 'Lintasan reli tanah di kaki barat Mount Kalaga khusus mobil 4x4 dan motor trail.',
                'lat_coord' => 1120.0,
                'lng_coord' => 575.0,
                'metadata_json' => [
                    'region' => 'Lummox County',
                    'icon' => 'race',
                    'reward' => '$14.000 + Suspensi Reli',
                ],
            ],

            // === KELLY COUNTY ===
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Pos Penjaga Rawa Buckskin Swamp',
                'description' => 'Stasiun ranger di jantung rawa Buckskin Swamp lengkap dengan menara pandang dan dermaga airboat.',
                'lat_coord' => 738.0,
                'lng_coord' => 678.0,
                'metadata_json' => [
                    'region' => 'Kelly County',
                    'icon' => 'landmark',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Desa Nelayan Frogswater',
                'description' => 'Permukiman pedalaman di utara Kelly County dengan kedai umpan, bengkel perahu, dan rumor harta lokal.',
                'lat_coord' => 922.0,
                'lng_coord' => 635.0,
                'metadata_json' => [
                    'region' => 'Kelly County',
                    'icon' => 'landmark',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Spot Foto Mata Air Emerald Springs',
                'description' => 'Sumber mata air jernih di tengah hutan Kelly County yang menyimpan kartu koleksi di tepi jembatan kayu.',
                'lat_coord' => 815.0,
                'lng_coord' => 648.0,
                'metadata_json' => [
                    'region' => 'Kelly County',
                    'icon' => 'camera',
                    'reward' => 'Tantangan Foto 8/20',
                ],
            ],
            [
                'category' => MapMarkerCategory::MisiRahasia,
                'title' => 'Arena Balap Liar Malam Kelly County',
                'description' => 'Kompetisi balap lintasan Gellhorn Raceway dan jalan lurus perkebunan barat Kelly County.',
                'lat_coord' => 790.0,
                'lng_coord' => 492.0,
                'metadata_json' => [
                    'region' => 'Kelly County',
                    'icon' => 'race',
                    'reward' => '$20.000 + Suku Cadang Kustom',
                    'unlock_requirement' => 'Gunakan kendaraan kelas Muscle/Sport',
                ],
            ],
            [
                'category' => MapMarkerCategory::MisiRahasia,
                'title' => 'Zona Terlarang Leonida State Prison',
                'description' => 'Lembaga pemasyarakatan berkeamanan maksimum di selatan Gellhorn — titik awal kisah Lucia di GTA 6.',
                'lat_coord' => 745.0,
                'lng_coord' => 525.0,
                'metadata_json' => [
                    'region' => 'Kelly County',
                    'icon' => 'restricted',
                    'related_article_slug' => 'profil-lengkap-lucia-protagonis-gta-6',
                    'related_article_section' => 'lore',
                ],
            ],

            // === PORT GELLHORN ===
            [
                'category' => MapMarkerCategory::MisiRahasia,
                'title' => 'Kontrak Penyelundup Dermaga Port Gellhorn',
                'description' => 'Temui kontak lokal di belakang gudang kontainer Port Gellhorn untuk membuka misi sampingan berhadiah besar.',
                'lat_coord' => 902.0,
                'lng_coord' => 488.0,
                'metadata_json' => [
                    'region' => 'Port Gellhorn',
                    'icon' => 'mission',
                    'reward' => '$15.000 + Reputasi Jalanan',
                    'unlock_requirement' => 'Selesaikan Misi Pembuka Bab 1',
                ],
            ],
            [
                'category' => MapMarkerCategory::Toko,
                'title' => 'Pegadaian & Pasar Perlengkapan Gellhorn',
                'description' => 'Lokasi jual-beli barang jarahan, peralatan pembobol, serta kebutuhan penyamaran dekat Interstate 404.',
                'lat_coord' => 855.0,
                'lng_coord' => 515.0,
                'metadata_json' => [
                    'region' => 'Port Gellhorn',
                    'icon' => 'shop',
                    'reward' => 'Diskon Peralatan 15%',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Motel Safehouse Draper Island',
                'description' => 'Titik singgah aman di pulau pesisir barat laut Port Gellhorn jauh dari kejaran aparat Vice City.',
                'lat_coord' => 992.0,
                'lng_coord' => 425.0,
                'metadata_json' => [
                    'region' => 'Port Gellhorn',
                    'icon' => 'safehouse',
                ],
            ],
            [
                'category' => MapMarkerCategory::KendaraanLangka,
                'title' => 'Motor Off-Road Wild Hog Point',
                'description' => 'Sepeda motor trail bertenaga tinggi terparkir di jalur pasir semenanjung Wild Hog Point.',
                'lat_coord' => 860.0,
                'lng_coord' => 428.0,
                'metadata_json' => [
                    'region' => 'Port Gellhorn',
                    'icon' => 'car',
                    'reward' => 'Dirt Bike Kustom',
                ],
            ],
            [
                'category' => MapMarkerCategory::Senjata,
                'title' => 'Gudang Senjata Kota Pantai Capri',
                'description' => 'Kontainer terkunci di pelabuhan selatan Capri menyimpan shotgun taktis dan granat asap.',
                'lat_coord' => 642.0,
                'lng_coord' => 472.0,
                'metadata_json' => [
                    'region' => 'Port Gellhorn',
                    'icon' => 'weapon',
                    'reward' => 'Shotgun Taktis',
                ],
            ],
            [
                'category' => MapMarkerCategory::KendaraanLangka,
                'title' => 'Stunt Jump Crude Islands & Sandbars',
                'description' => 'Gunakan dermaga pasir di gugusan Crude Islands untuk lompatan jauh melintasi perairan Borrachero Sound.',
                'lat_coord' => 785.0,
                'lng_coord' => 368.0,
                'metadata_json' => [
                    'region' => 'Port Gellhorn',
                    'icon' => 'stunt',
                    'reward' => 'Stunt Jump 9/30',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Peti Penyelundup Mercusuar Belpoint',
                'description' => 'Tersembunyi di tepi tebing pulau penghalang Belpoint di selatan Capri Sound.',
                'lat_coord' => 618.0,
                'lng_coord' => 355.0,
                'metadata_json' => [
                    'region' => 'Port Gellhorn',
                    'icon' => 'chest',
                    'reward' => '$5.500 + Collectible',
                ],
            ],

            // === GRASSRIVERS & MARIANA COUNTY ===
            [
                'category' => MapMarkerCategory::EasterEgg,
                'title' => 'Pos Kayu & Siaran Radio Misterius Grassrivers',
                'description' => 'Pos pengamatan tua di tengah rawa Grassrivers yang memancarkan siaran aneh menjelang tengah malam.',
                'lat_coord' => 458.0,
                'lng_coord' => 642.0,
                'metadata_json' => [
                    'region' => 'Grassrivers',
                    'icon' => 'easter_egg',
                    'related_article_slug' => 'rahasia-easter-egg-rawa-grassrivers',
                    'related_article_section' => 'cheats',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Pelabuhan Nelayan Watson Bay',
                'description' => 'Kota teluk di pesisir Mariana County tempat penyewaan perahu bakau dan pasar tangkapan laut.',
                'lat_coord' => 400.0,
                'lng_coord' => 625.0,
                'metadata_json' => [
                    'region' => 'Grassrivers',
                    'icon' => 'boat',
                ],
            ],
            [
                'category' => MapMarkerCategory::MisiRahasia,
                'title' => 'Perburuan Buaya Albino Pelican Valley',
                'description' => 'Misi sampingan pemburu lokal melacak predator rawa berukuran raksasa di pedalaman bakau Pelican Valley.',
                'lat_coord' => 345.0,
                'lng_coord' => 722.0,
                'metadata_json' => [
                    'region' => 'Grassrivers',
                    'icon' => 'mission',
                    'reward' => '$10.000 + Trofi Pemburu',
                ],
            ],
            [
                'category' => MapMarkerCategory::Senjata,
                'title' => 'Senapan Berburu Big Pine & Bobcat Key',
                'description' => 'Pondok panggung terbengkalai di pesisir Big Pine dengan senapan jarak jauh dan kotak amunisi.',
                'lat_coord' => 475.0,
                'lng_coord' => 520.0,
                'metadata_json' => [
                    'region' => 'Grassrivers',
                    'icon' => 'weapon',
                    'reward' => 'Sniper Rifle Klasik',
                ],
            ],

            // === LEONIDA KEYS ===
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Safehouse Pondok Pantai Key Lento',
                'description' => 'Rumah kayu tropis di pulau terbesar Leonida Keys lengkap dengan dermaga pribadi menghadap lautan.',
                'lat_coord' => 208.0,
                'lng_coord' => 775.0,
                'metadata_json' => [
                    'region' => 'Leonida Keys',
                    'icon' => 'safehouse',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Kapsul Arsip Jembatan Leonida Keys',
                'description' => 'Tersembunyi di pilar beton di bawah jembatan lintas pulau utama Route 1A Leonida Keys.',
                'lat_coord' => 145.0,
                'lng_coord' => 695.0,
                'metadata_json' => [
                    'region' => 'Leonida Keys',
                    'icon' => 'card',
                    'reward' => 'Collectible 1/50 + $2.500',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Pelabuhan Wisata & Marina Leonida Keys',
                'description' => 'Titik sewa speedboat di Shoeless & Corsair Key untuk penyelaman terumbu karang dan eksplorasi bangkai kapal.',
                'lat_coord' => 325.0,
                'lng_coord' => 825.0,
                'metadata_json' => [
                    'region' => 'Leonida Keys',
                    'icon' => 'boat',
                ],
            ],
            [
                'category' => MapMarkerCategory::LokasiPenting,
                'title' => 'Pangkalan Udara Mile Zero Air Station',
                'description' => 'Pangkalan udara militer di ujung paling barat daya Leonida Keys dekat Goose Key — akses terbatas.',
                'lat_coord' => 152.0,
                'lng_coord' => 455.0,
                'metadata_json' => [
                    'region' => 'Leonida Keys',
                    'icon' => 'airport',
                    'unlock_requirement' => 'Zona militer — memicu respons cepat',
                ],
            ],
            [
                'category' => MapMarkerCategory::Collectible,
                'title' => 'Peti Harta Atol Riquezas Keys',
                'description' => 'Pulau karang terpencil di sebelah barat Goose Key yang hanya bisa dicapai dengan perahu atau helikopter.',
                'lat_coord' => 205.0,
                'lng_coord' => 392.0,
                'metadata_json' => [
                    'region' => 'Leonida Keys',
                    'icon' => 'chest',
                    'reward' => '$12.000 + Artefak Bajak Laut',
                ],
            ],
            [
                'category' => MapMarkerCategory::KendaraanLangka,
                'title' => 'Stunt Jump Jembatan Southwind & Permit Keys',
                'description' => 'Ramp di ujung jalan Southwind menuju Permit Keys — gunakan kecepatan penuh melompati kanal dangkal.',
                'lat_coord' => 175.0,
                'lng_coord' => 515.0,
                'metadata_json' => [
                    'region' => 'Leonida Keys',
                    'icon' => 'stunt',
                    'reward' => 'Stunt Jump 14/30',
                ],
            ],
            [
                'category' => MapMarkerCategory::EasterEgg,
                'title' => 'Pelampung Sinyal Abismo & Maroon Key',
                'description' => 'Pelampung cuaca misterius di selat antara Maroon Key dan Abismo Key dengan pesan kode morse bawah air.',
                'lat_coord' => 122.0,
                'lng_coord' => 645.0,
                'metadata_json' => [
                    'region' => 'Leonida Keys',
                    'icon' => 'easter_egg',
                ],
            ],
        ];

        $validTitles = [];
        foreach ($markers as $marker) {
            $validTitles[] = $marker['title'];
            MapMarker::query()->updateOrCreate(
                ['title' => $marker['title']],
                [
                    ...$marker,
                    'created_by' => $admin->id,
                    'is_active' => true,
                ],
            );
        }

        // Remove legacy seeded pins superseded by calibrated 1400x1400 official poster coordinates
        $legacyTitles = [
            'Ammu-Nation & Lapangan Tembak Midtown',
            'Pay \'N\' Spray & Bengkel Modifikasi Vice North',
            'Butik & Salon Mewah Starlight Plaza',
            'Perampokan Brankas Bank Sentral Downtown',
            'Sirkuit Balap Jalanan Malam Tol Timur',
            'Operasi Geng Gudang Barat Bandara',
            'Ramp Stunt Jump Simpang Susun Midtown',
            'Mobil Muscle Klasik Parkiran Stadion Utara',
            'Peti Senjata Atap Parkiran Financial District',
            'Spot Foto Panorama Lapangan Golf Selatan',
            'Mural Nostalgia Tommy & Era 80-an',
            'Ocean Drive Promenade & Klub Neon',
            'Marina Yacht & Jet Ski Vice Bay',
            'Peti Harta Pulau Resor Tengah Teluk',
            'Stunt Jump Jembatan Causeway Selatan',
            'Bangkai Kapal Terumbu Karang Timur',
            'Sinyal Anomali Karang Lepas Pantai',
            'Perburuan Buaya Albino Legendaris',
            'Peti Penyelundup Kanal Bakau Barat',
            'Senapan Berburu Pondok Pemancing Rawa',
            'Spot Foto Satwa Liar Delta Selatan',
            'Bangkai Pesawat Kargo Era 1986',
            'Motel Safehouse Route 27 Gellhorn',
            'Motor Off-Road Semenanjung Gellhorn',
            'Gudang Senjata Bekas Pelabuhan Utara',
            'Kartu Koleksi Stasiun Lama Gellhorn',
            'Stunt Jump Jembatan Pelabuhan Gellhorn',
            'Lapangan Terbang Perintis Kelly Airstrip',
            'Bengkel Truk & SPBU Simpang Kelly',
            'Spot Foto Menara Api Bukit Kelly',
            'Lingkaran Misterius Ladang Jagung Utara',
            'Peti Harta Atol Karang Barat Jauh',
            'Stunt Jump Jembatan Putus Upper Keys',
            'Pelampung Sinyal Laut Dalam Selatan',
        ];

        MapMarker::query()
            ->where(function ($query) use ($legacyTitles, $validTitles): void {
                $query->whereIn('title', $legacyTitles)
                    ->orWhere(function ($q) use ($validTitles): void {
                        $q->where('lng_coord', '>', 1400)
                            ->whereNotIn('title', $validTitles);
                    });
            })
            ->delete();
    }
}
