<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentReport;
use App\Models\Thread;
use App\Services\LiteSpeedPurgeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ForumModerationController extends Controller
{
    public function index(): View
    {
        $threads = Thread::query()
            ->with(['user:id,name,username', 'category:id,name,slug'])
            ->latest('last_activity_at')
            ->paginate(15, ['*'], 'threads_page');

        $reports = ContentReport::query()
            ->with(['reporter:id,name,username', 'resolver:id,name'])
            ->orderByRaw("CASE WHEN status = 'open' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(15, ['*'], 'reports_page');

        return view('admin.forum.index', [
            'threads' => $threads,
            'reports' => $reports,
        ]);
    }

    public function togglePin(Thread $thread, LiteSpeedPurgeService $purge): RedirectResponse
    {
        $thread->forceFill(['is_pinned' => ! $thread->is_pinned])->save();
        $purge->forgetAppCaches('home.active_threads');
        $purge->purgeTags(['home', 'module_forum']);

        return back()->with('success', $thread->is_pinned ? 'Thread disematkan.' : 'Semat thread dilepas.');
    }

    public function toggleLock(Thread $thread, LiteSpeedPurgeService $purge): RedirectResponse
    {
        $thread->forceFill(['is_locked' => ! $thread->is_locked])->save();
        $purge->purgeTags(['module_forum']);

        return back()->with('success', $thread->is_locked ? 'Thread dikunci.' : 'Kunci thread dibuka.');
    }

    public function toggleSponsored(Request $request, Thread $thread, LiteSpeedPurgeService $purge): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $thread->forceFill(['is_sponsored' => ! $thread->is_sponsored])->save();
        $purge->forgetAppCaches('home.active_threads');
        $purge->purgeTags(['home', 'module_forum']);

        return back()->with('success', $thread->is_sponsored ? 'Thread ditandai sebagai Sponsor.' : 'Label Sponsor dicabut.');
    }

    public function destroyThread(Thread $thread, LiteSpeedPurgeService $purge): RedirectResponse
    {
        $thread->delete();
        $purge->forgetAppCaches('home.active_threads', 'home.stats', 'forum.categories_with_counts');
        $purge->purgeTags(['home', 'module_forum']);

        return back()->with('success', 'Thread berhasil dihapus (soft-delete).');
    }

    public function resolveReport(Request $request, ContentReport $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['resolved', 'dismissed'])],
        ]);

        $report->forceFill([
            'status' => $validated['status'],
            'resolved_by' => $request->user()->id,
        ])->save();

        return back()->with('success', 'Status laporan diperbarui.');
    }
}
