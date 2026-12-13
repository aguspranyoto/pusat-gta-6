<?php

namespace App\Http\Controllers;

use App\Models\SponsoredSlot;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function sponsoredClick(SponsoredSlot $sponsoredSlot): RedirectResponse
    {
        abort_unless($sponsoredSlot->is_active, 404);

        $sponsoredSlot->increment('clicks_count');

        return redirect()->away($sponsoredSlot->target_url, 302);
    }

    public function show(string $page): View
    {
        $pages = [
            'tentang' => [
                'title' => 'Tentang PusatGTA6.id',
                'description' => 'Mengenal visi, misi, dan standar editorial komunitas PusatGTA6.id sebagai pusat rujukan GTA 6 berbahasa Indonesia.',
            ],
            'disclaimer' => [
                'title' => 'Disclaimer Resmi (Unofficial Fan Site)',
                'description' => 'Pernyataan independensi hak cipta, kebijakan Zero Direct Mod Hosting, dan batasan tanggung jawab PusatGTA6.id.',
            ],
            'kebijakan-privasi' => [
                'title' => 'Kebijakan Privasi',
                'description' => 'Penjelasan pengumpulan data minimal, autentikasi Google OAuth, cookie sesi, dan layanan Google AdSense di PusatGTA6.id.',
            ],
            'ketentuan-layanan' => [
                'title' => 'Ketentuan Layanan & Aturan Komunitas',
                'description' => 'Pedoman perilaku forum, pengajuan mod, unggahan fan art, anti-spam, dan kebijakan moderasi PusatGTA6.id.',
            ],
            'kontak' => [
                'title' => 'Kontak Redaksi & Moderasi',
                'description' => 'Hubungi tim redaksi PusatGTA6.id untuk laporan hak cipta, koreksi artikel lore, atau pertanyaan komunitas.',
            ],
            'iklan' => [
                'title' => 'Pasang Iklan & Sponsored Slot Komunitas',
                'description' => 'Informasi penempatan banner komunitas, promosi server Roleplay GTA 6 Indonesia, dan kerja sama sponsor di PusatGTA6.id.',
            ],
        ];

        abort_unless(array_key_exists($page, $pages), 404);

        return view('pages.show', [
            'pageKey' => $page,
            'meta' => $pages[$page],
        ]);
    }
}
