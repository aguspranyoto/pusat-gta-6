<?php

namespace App\Http\Controllers;

use App\Enums\ModerationStatus;
use App\Models\FanArt;
use App\Models\Like;
use App\Models\ThreadReply;
use App\Services\ReputationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LikeController extends Controller
{
    public function toggle(Request $request, ReputationService $reputation): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['thread_reply', 'fan_art'])],
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $user = $request->user();
        $type = $validated['type'];
        $id = (int) $validated['id'];

        $result = DB::transaction(function () use ($user, $type, $id, $reputation): array {
            if ($type === 'thread_reply') {
                $target = ThreadReply::query()->lockForUpdate()->findOrFail($id);
                $ownerId = $target->user_id;
                $points = ReputationService::POINTS_REPLY_LIKED;
            } else {
                $target = FanArt::query()->lockForUpdate()->findOrFail($id);
                abort_unless($target->status === ModerationStatus::Approved, 404);
                $ownerId = $target->user_id;
                $points = ReputationService::POINTS_FAN_ART_LIKED;
            }

            if ($ownerId === $user->id) {
                return ['error' => 'Anda tidak dapat menyukai konten milik sendiri.', 'status' => 422];
            }

            $existing = Like::query()
                ->where('user_id', $user->id)
                ->where('likeable_type', $type)
                ->where('likeable_id', $id)
                ->first();

            if ($existing !== null) {
                $existing->delete();
                $newCount = max(0, (int) $target->likes_count - 1);
                $target->forceFill(['likes_count' => $newCount])->save();
                $reputation->deduct($ownerId, $points);

                return ['liked' => false, 'likes_count' => $newCount, 'status' => 200];
            }

            Like::query()->create([
                'user_id' => $user->id,
                'likeable_type' => $type,
                'likeable_id' => $id,
            ]);

            $newCount = (int) $target->likes_count + 1;
            $target->forceFill(['likes_count' => $newCount])->save();
            $reputation->award($ownerId, $points);

            return ['liked' => true, 'likes_count' => $newCount, 'status' => 200];
        });

        if (isset($result['error'])) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['error']], $result['status']);
            }

            return back()->with('error', $result['error']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => $result['liked'],
                'likes_count' => $result['likes_count'],
            ]);
        }

        return back();
    }
}
