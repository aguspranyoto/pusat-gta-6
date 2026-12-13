<?php

namespace App\Policies;

use App\Enums\ModerationStatus;
use App\Models\Mod;
use App\Models\User;

class ModPolicy
{
    public function view(?User $user, Mod $mod): bool
    {
        if ($mod->status === ModerationStatus::Approved) {
            return true;
        }

        return $user !== null && ($user->isStaff() || $mod->submitted_by === $user->id);
    }

    public function moderate(User $user): bool
    {
        return $user->isStaff();
    }
}
