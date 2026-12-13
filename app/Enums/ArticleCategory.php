<?php

namespace App\Enums;

enum ArticleCategory: string
{
    case News = 'news';
    case Lore = 'lore';
    case Guide = 'guide';
    case Cheat = 'cheat';

    public function label(): string
    {
        return match ($this) {
            self::News => 'Berita',
            self::Lore => 'Ensiklopedia Lore',
            self::Guide => 'Panduan & Walkthrough',
            self::Cheat => 'Kode Cheat & Rahasia',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::News => 'Berita',
            self::Lore => 'Lore',
            self::Guide => 'Panduan',
            self::Cheat => 'Cheat',
        };
    }

    public function urlSection(): string
    {
        return match ($this) {
            self::News => 'berita',
            self::Lore => 'lore',
            self::Guide => 'guides',
            self::Cheat => 'cheats',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::News => 'Berita terbaru, pengumuman resmi Rockstar, catatan patch, dan update komunitas GTA 6 Indonesia.',
            self::Lore => 'Ensiklopedia karakter, faksi, lokasi negara bagian Leonida, kendaraan, senjata, dan bedah cerita GTA 6.',
            self::Guide => 'Panduan misi utama & sampingan, tips ekonomi, lokasi collectibles, dan panduan multiplayer GTA 6.',
            self::Cheat => 'Daftar kode cheat GTA 6 konsol PS5, Xbox Series X|S, PC, serta daftar rahasia & easter egg Leonida.',
        };
    }

    public static function fromSection(string $section): self
    {
        return match ($section) {
            'berita' => self::News,
            'lore' => self::Lore,
            'guides' => self::Guide,
            'cheats' => self::Cheat,
            default => abort(404),
        };
    }
}
