<?php

namespace App\Http\Controllers\Forum;

use App\Http\Controllers\Controller;
use App\Models\ContentReport;
use App\Models\FanArt;
use App\Models\Mod;
use App\Models\Thread;
use App\Models\ThreadReply;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'reportable_type' => ['required', Rule::in(['thread', 'thread_reply', 'mod', 'fan_art'])],
            'reportable_id' => ['required', 'integer', 'min:1'],
            'reason' => ['required', Rule::in(['spam', 'tautan_berbahaya', 'konten_tidak_pantas', 'duplikat', 'hak_cipta'])],
            'notes' => ['nullable', 'string', 'max:300'],
        ]);

        $modelClass = match ($validated['reportable_type']) {
            'thread' => Thread::class,
            'thread_reply' => ThreadReply::class,
            'mod' => Mod::class,
            'fan_art' => FanArt::class,
        };

        abort_unless($modelClass::query()->whereKey($validated['reportable_id'])->exists(), 404);

        ContentReport::query()->create([
            'reporter_id' => $request->user()->id,
            'reportable_type' => $validated['reportable_type'],
            'reportable_id' => (int) $validated['reportable_id'],
            'reason' => $validated['reason'],
            'notes' => isset($validated['notes']) ? trim((string) $validated['notes']) : null,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Laporan Anda telah dikirim ke tim moderator. Terima kasih!'], 201);
        }

        return back()->with('success', 'Laporan Anda telah dikirim ke antrean moderator. Terima kasih!');
    }
}
