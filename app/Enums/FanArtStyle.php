<?php

namespace App\Enums;

enum FanArtStyle: string
{
    case Ilustrasi = 'ilustrasi';
    case Poster = 'poster';
    case VirtualPhotography = 'virtual_photography';
    case Render3d = '3d_render';
    case Komik = 'komik';

    public function label(): string
    {
        return match ($this) {
            self::Ilustrasi => 'Ilustrasi Digital',
            self::Poster => 'Poster & Key Art',
            self::VirtualPhotography => 'Virtual Photography',
            self::Render3d => '3D Render',
            self::Komik => 'Komik & Strip',
        };
    }
}
