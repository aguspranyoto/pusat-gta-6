<?php

namespace App\Policies;

use App\Models\ThreadReply;
use App\Models\User;

class ThreadReplyPolicy
{
    public function delete(User $user, ThreadReply $reply): bool
    {
        return $user->isStaff() || $reply->user_id === $user->id;
    }
}
