<?php

namespace App\Policies;

use App\Models\Thread;
use App\Models\ThreadReply;
use App\Models\User;

class ThreadPolicy
{
    public function update(User $user, Thread $thread): bool
    {
        if ($user->isStaff()) {
            return true;
        }

        return $thread->user_id === $user->id && ! $thread->is_locked;
    }

    public function delete(User $user, Thread $thread): bool
    {
        return $user->isStaff() || $thread->user_id === $user->id;
    }

    public function moderate(User $user): bool
    {
        return $user->isStaff();
    }

    public function markBestAnswer(User $user, Thread $thread, ThreadReply $reply): bool
    {
        if ($reply->thread_id !== $thread->id) {
            return false;
        }

        if (! $thread->category?->allow_best_answer) {
            return false;
        }

        if ($user->isStaff()) {
            return true;
        }

        // Pembuat thread dilarang memilih balasannya sendiri sebagai Best Answer
        return $thread->user_id === $user->id && $reply->user_id !== $user->id;
    }
}
