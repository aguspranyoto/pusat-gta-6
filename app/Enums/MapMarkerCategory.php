<?php

namespace App\Enums;

enum MapMarkerCategory: string
{
    case MisiRahasia = 'misi_rahasia';
    case Toko = 'toko';
    case Senjata = 'senjata';
    case KendaraanLangka = 'kendaraan_langka';
    case EasterEgg = 'easter_egg';
    case Collectible = 'collectible';
    case LokasiPenting = 'lokasi_penting';

    public function label(): string
    {
        return match ($this) {
            self::MisiRahasia => 'Misi Rahasia',
            self::Toko => 'Toko & Bisnis',
            self::Senjata => 'Senjata',
            self::KendaraanLangka => 'Kendaraan Langka',
            self::EasterEgg => 'Easter Egg',
            self::Collectible => 'Collectible',
            self::LokasiPenting => 'Lokasi Penting',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::MisiRahasia => '#ff2e93',
            self::Toko => '#22d3ee',
            self::Senjata => '#f97316',
            self::KendaraanLangka => '#facc15',
            self::EasterEgg => '#a855f7',
            self::Collectible => '#10b981',
            self::LokasiPenting => '#38bdf8',
        };
    }
}
