<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ModerationStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContentReport;
use App\Models\FanArt;
use App\Models\MapMarker;
use App\Models\Mod;
use App\Models\Thread;
use App\Models\User;
use App\Services\LiteSpeedPurgeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'metrics' => [
                'pending_mods' => Mod::query()->where('status', ModerationStatus::Pending)->count(),
                'pending_fan_arts' => FanArt::query()->where('status', ModerationStatus::Pending)->count(),
                'open_reports' => ContentReport::query()->where('status', 'open')->count(),
                'published_articles' => Article::query()->published()->count(),
                'threads' => Thread::query()->count(),
                'users' => User::query()->count(),
                'map_markers' => MapMarker::query()->active()->count(),
            ],
            'recentPendingMods' => Mod::query()
                ->where('status', ModerationStatus::Pending)
                ->with('submitter:id,name,username')
                ->oldest()
                ->limit(5)
                ->get(),
            'recentPendingFanArts' => FanArt::query()
                ->where('status', ModerationStatus::Pending)
                ->with('user:id,name,username')
                ->oldest()
                ->limit(5)
                ->get(),
        ]);
    }

    public function generateSitemap(): RedirectResponse
    {
        Artisan::call('sitemap:generate');

        return back()->with('success', 'File sitemap.xml berhasil diperbarui dari database.');
    }

    public function clearCache(LiteSpeedPurgeService $purge): RedirectResponse
    {
        $purge->purgeAllPortalCaches();

        return back()->with('success', 'Cache aplikasi dan sinyal purge LiteSpeed berhasil dikirim.');
    }
}
