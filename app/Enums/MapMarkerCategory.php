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
            self::MisiRahasia => '#111110',
            self::Toko => '#3a3a38',
            self::Senjata => '#1f1f1d',
            self::KendaraanLangka => '#4f4f4b',
            self::EasterEgg => '#2b2b28',
            self::Collectible => '#656561',
            self::LokasiPenting => '#000000',
        };
    }

    public function code(): string
    {
        return match ($this) {
            self::MisiRahasia => 'MS',
            self::Toko => 'TK',
            self::Senjata => 'SJ',
            self::KendaraanLangka => 'KD',
            self::EasterEgg => 'EE',
            self::Collectible => 'CL',
            self::LokasiPenting => 'LP',
        };
    }
}
