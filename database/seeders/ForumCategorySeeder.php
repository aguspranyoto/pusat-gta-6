<?php

namespace Database\Seeders;

use App\Models\ForumCategory;
use Illuminate\Database\Seeder;

class ForumCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'teori-bedah-story',
                'name' => 'Teori & Bedah Story',
                'description' => 'Diskusi alur cerita GTA 6, latar belakang Lucia & Jason, trailer breakdown, serta teori faksi Leonida.',
                'icon' => 'sparkles',
                'allow_best_answer' => false,
                'sort_order' => 1,
            ],
            [
                'slug' => 'tanya-jawab-panduan',
                'name' => 'Tanya Jawab & Panduan',
                'description' => 'Ajukan pertanyaan misi, lokasi collectibles, cheat, dan dapatkan solusi terbaik berlabel Best Answer.',
                'icon' => 'help-circle',
                'allow_best_answer' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'cari-mabar-kru',
                'name' => 'Cari Mabar & Kru Online',
                'description' => 'Rekrutmen crew, cari teman mabar PS5/Xbox/PC, info komunitas balap, dan server Roleplay Indonesia.',
                'icon' => 'users',
                'allow_best_answer' => false,
                'sort_order' => 3,
            ],
            [
                'slug' => 'teknis-spesifikasi-pc',
                'name' => 'Diskusi Teknis & Spesifikasi PC',
                'description' => 'Bahas spesifikasi PC, optimasi FPS, troubleshooting crash, serta panduan instalasi mod yang aman.',
                'icon' => 'cpu',
                'allow_best_answer' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'obrolan-bebas-leonida',
                'name' => 'Obrolan Bebas Leonida',
                'description' => 'Obrolan santai seputar budaya pop Vice City, musik radio in-game, meme, dan diskusi komunitas.',
                'icon' => 'message-square',
                'allow_best_answer' => false,
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            ForumCategory::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category,
            );
        }
    }
}
