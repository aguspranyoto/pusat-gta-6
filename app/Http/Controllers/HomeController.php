<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\FanArt;
use App\Models\ForumCategory;
use App\Models\Mod;
use App\Models\SponsoredSlot;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredArticles = Cache::remember('home.featured_articles', 600, function () {
            return Article::query()
                ->published()
                ->where('is_featured', true)
                ->with('author:id,name,username,avatar,reputation_points')
                ->latest('published_at')
                ->limit(3)
                ->get();
        });

        $latestArticles = Cache::remember('home.latest_articles', 600, function () {
            return Article::query()
                ->published()
                ->with('author:id,name,username,avatar,reputation_points')
                ->latest('published_at')
                ->limit(8)
                ->get();
        });

        $activeThreads = Cache::remember('home.active_threads', 300, function () {
            return Thread::query()
                ->with([
                    'user:id,name,username,avatar,reputation_points',
                    'category:id,name,slug,allow_best_answer',
                ])
                ->orderByDesc('is_pinned')
                ->orderByDesc('last_activity_at')
                ->limit(6)
                ->get();
        });

        $popularMods = Cache::remember('home.popular_mods', 600, function () {
            return Mod::query()
                ->approved()
                ->with('submitter:id,name,username')
                ->orderByDesc('downloads_count')
                ->limit(4)
                ->get();
        });

        $popularFanArts = Cache::remember('home.popular_fan_arts', 600, function () {
            return FanArt::query()
                ->approved()
                ->with('user:id,name,username,avatar,reputation_points')
                ->orderByDesc('likes_count')
                ->limit(4)
                ->get();
        });

        $homeBanner = Cache::remember('sponsored.active_slots', 600, function () {
            return SponsoredSlot::query()->activeNow('home_banner')->latest()->first();
        });

        $stats = Cache::remember('home.stats', 600, function (): array {
            return [
                'articles' => Article::query()->published()->count(),
                'threads' => Thread::query()->count(),
                'mods' => Mod::query()->approved()->count(),
                'members' => User::query()->where('is_banned', false)->count(),
                'categories' => ForumCategory::query()->count(),
            ];
        });

        $jsonLd = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => 'PusatGTA6.id',
                'url' => route('home'),
                'inLanguage' => 'id-ID',
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => route('search.index').'?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'PusatGTA6.id',
                'url' => route('home'),
                'logo' => asset('images/og-default.jpg'),
            ],
        ];

        return view('home', [
            'leadArticle' => $featuredArticles->first() ?? $latestArticles->first(),
            'secondaryFeatured' => $featuredArticles->slice(1, 2),
            'latestArticles' => $latestArticles,
            'activeThreads' => $activeThreads,
            'popularMods' => $popularMods,
            'popularFanArts' => $popularFanArts,
            'homeBanner' => $homeBanner,
            'stats' => $stats,
            'jsonLd' => $jsonLd,
        ]);
    }
}
