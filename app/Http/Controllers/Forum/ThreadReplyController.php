<?php

namespace App\Http\Controllers\Forum;

use App\Http\Controllers\Controller;
use App\Http\Requests\Forum\StoreReplyRequest;
use App\Models\Thread;
use App\Models\ThreadReply;
use App\Services\LiteSpeedPurgeService;
use App\Services\ReputationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ThreadReplyController extends Controller
{
    public function store(
        StoreReplyRequest $request,
        Thread $thread,
        ReputationService $reputation,
        LiteSpeedPurgeService $purge,
    ): RedirectResponse {
        $validated = $request->validated();

        $reply = DB::transaction(function () use ($request, $thread, $validated, $reputation): ThreadReply {
            $created = ThreadReply::query()->create([
                'thread_id' => $thread->id,
                'user_id' => $request->user()->id,
                'parent_id' => ! empty($validated['parent_id']) ? (int) $validated['parent_id'] : null,
                'body' => trim($validated['body']),
            ]);

            $thread->forceFill([
                'replies_count' => $thread->replies()->count(),
                'last_activity_at' => now(),
            ])->save();

            $reputation->award($request->user(), ReputationService::POINTS_CREATE_REPLY);

            return $created;
        });

        $purge->forgetAppCaches('home.active_threads');
        $purge->purgeTags(['home', 'module_forum']);

        $thread->loadMissing('category:id,slug');

        return redirect()
            ->to($thread->canonicalUrl().'#balasan-'.$reply->id)
            ->with('success', 'Balasan berhasil dikirim! Anda memperoleh +2 poin reputasi.');
    }

    public function markBestAnswer(
        ThreadReply $reply,
        ReputationService $reputation,
        LiteSpeedPurgeService $purge,
    ): RedirectResponse {
        $reply->load(['thread.category', 'user']);
        $thread = $reply->thread;

        $this->authorize('markBestAnswer', [$thread, $reply]);

        DB::transaction(function () use ($thread, $reply, $reputation): void {
            $previousBestId = $thread->best_answer_reply_id;

            if ($previousBestId === $reply->id) {
                return;
            }

            if ($previousBestId !== null) {
                $previous = ThreadReply::query()->find($previousBestId);
                if ($previous !== null) {
                    $previous->forceFill(['is_best_answer' => false])->save();
                    $reputation->deduct($previous->user_id, ReputationService::POINTS_BEST_ANSWER);
                }
            }

            $reply->forceFill(['is_best_answer' => true])->save();
            $thread->forceFill(['best_answer_reply_id' => $reply->id])->save();

            $reputation->award($reply->user_id, ReputationService::POINTS_BEST_ANSWER);
        });

        $purge->purgeTags(['module_forum']);

        return redirect()
            ->to($thread->canonicalUrl().'#balasan-'.$reply->id)
            ->with('success', 'Balasan ditandai sebagai Best Answer! Penulis jawaban memperoleh +15 poin reputasi.');
    }

    public function destroy(ThreadReply $reply, LiteSpeedPurgeService $purge): RedirectResponse
    {
        $this->authorize('delete', $reply);

        $reply->load('thread.category');
        $thread = $reply->thread;

        DB::transaction(function () use ($thread, $reply): void {
            if ($thread->best_answer_reply_id === $reply->id) {
                $thread->forceFill(['best_answer_reply_id' => null])->save();
            }

            $reply->delete();

            $thread->forceFill([
                'replies_count' => $thread->replies()->count(),
            ])->save();
        });

        $purge->purgeTags(['module_forum']);

        return redirect()
            ->to($thread->canonicalUrl())
            ->with('success', 'Balasan berhasil dihapus.');
    }
}
