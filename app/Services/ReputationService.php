<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReputationService
{
    public const POINTS_CREATE_THREAD = 5;

    public const POINTS_CREATE_REPLY = 2;

    public const POINTS_REPLY_LIKED = 3;

    public const POINTS_BEST_ANSWER = 15;

    public const POINTS_MOD_APPROVED = 25;

    public const POINTS_FAN_ART_APPROVED = 15;

    public const POINTS_FAN_ART_LIKED = 2;

    /**
     * Menambah atau mengurangi poin reputasi secara atomik (batas bawah 0).
     */
    public function adjust(User|int $user, int $delta): int
    {
        $userId = $user instanceof User ? $user->id : $user;

        return DB::transaction(function () use ($userId, $delta): int {
            /** @var User|null $locked */
            $locked = User::query()->whereKey($userId)->lockForUpdate()->first();

            if ($locked === null) {
                return 0;
            }

            $newPoints = max(0, (int) $locked->reputation_points + $delta);
            $locked->forceFill(['reputation_points' => $newPoints])->save();

            return $newPoints;
        });
    }

    public function award(User|int $user, int $points): int
    {
        return $this->adjust($user, abs($points));
    }

    public function deduct(User|int $user, int $points): int
    {
        return $this->adjust($user, -abs($points));
    }
}
