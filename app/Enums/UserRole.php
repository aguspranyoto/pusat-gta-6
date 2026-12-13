<?php

namespace App\Enums;

enum UserRole: string
{
    case User = 'user';
    case Moderator = 'moderator';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::User => 'Anggota',
            self::Moderator => 'Moderator',
            self::Admin => 'Admin',
        };
    }

    public function isStaff(): bool
    {
        return $this === self::Admin || $this === self::Moderator;
    }
}
