<?php

namespace App\Enums;

enum ModCategory: string
{
    case Kendaraan = 'kendaraan';
    case Grafis = 'grafis';
    case Script = 'script';
    case Map = 'map';
    case Qol = 'qol';

    public function label(): string
    {
        return match ($this) {
            self::Kendaraan => 'Kendaraan',
            self::Grafis => 'Grafis & Visual',
            self::Script => 'Script & Gameplay',
            self::Map => 'Map & Lokasi',
            self::Qol => 'Quality of Life (QoL)',
        };
    }
}
