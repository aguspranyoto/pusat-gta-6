<?php

namespace App\Policies;

use App\Enums\ModerationStatus;
use App\Models\FanArt;
use App\Models\User;

class FanArtPolicy
{
    public function view(?User $user, FanArt $fanArt): bool
    {
        if ($fanArt->status === ModerationStatus::Approved) {
            return true;
        }

        return $user !== null && ($user->isStaff() || $fanArt->user_id === $user->id);
    }

    public function moderate(User $user): bool
    {
        return $user->isStaff();
    }
}
