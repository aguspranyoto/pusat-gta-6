<?php

namespace App\Enums;

enum UserRank: string
{
    case WargaBaruLeonida = 'warga_baru_leonida';
    case PengintaiViceBeach = 'pengintai_vice_beach';
    case InformanViceCity = 'informan_vice_city';
    case KaptenKartel = 'kapten_kartel';
    case Kingpin = 'kingpin';

    public static function fromPoints(int $points): self
    {
        return match (true) {
            $points >= 1500 => self::Kingpin,
            $points >= 500 => self::KaptenKartel,
            $points >= 200 => self::InformanViceCity,
            $points >= 50 => self::PengintaiViceBeach,
            default => self::WargaBaruLeonida,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::WargaBaruLeonida => 'Warga Baru Leonida',
            self::PengintaiViceBeach => 'Pengintai Vice Beach',
            self::InformanViceCity => 'Informan Vice City',
            self::KaptenKartel => 'Kapten Kartel',
            self::Kingpin => 'Kingpin',
        };
    }

    public function minPoints(): int
    {
        return match ($this) {
            self::WargaBaruLeonida => 0,
            self::PengintaiViceBeach => 50,
            self::InformanViceCity => 200,
            self::KaptenKartel => 500,
            self::Kingpin => 1500,
        };
    }

    public function nextThreshold(): ?int
    {
        return match ($this) {
            self::WargaBaruLeonida => 50,
            self::PengintaiViceBeach => 200,
            self::InformanViceCity => 500,
            self::KaptenKartel => 1500,
            self::Kingpin => null,
        };
    }
}
