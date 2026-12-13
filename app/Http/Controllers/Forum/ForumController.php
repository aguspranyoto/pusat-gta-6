<?php

namespace App\Http\Controllers\Forum;

use App\Http\Controllers\Controller;
use App\Models\ForumCategory;
use App\Models\SponsoredSlot;
use App\Models\Thread;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ForumController extends Controller
{
    public function index(Request $request): View
    {
        $sort = (string) $request->query('urut', 'terbaru');
        $search = trim((string) $request->query('q', ''));

        $categories = $this->categoriesWithCachedCounts();

        $threadsQuery = Thread::query()
            ->with([
                'user:id,name,username,avatar,reputation_points',
                'category:id,name,slug,allow_best_answer',
            ])
            ->when($search !== '', function ($q) use ($search): void {
                $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%';
                $q->where(function ($sub) use ($like): void {
                    $sub->where('title', 'like', $like)->orWhere('body', 'like', $like);
                });
            });

        if ($sort === 'populer') {
            $threadsQuery->orderByDesc('is_pinned')->orderByDesc('replies_count')->orderByDesc('views_count');
        } else {
            $threadsQuery->orderByDesc('is_pinned')->orderByDesc('is_sponsored')->orderByDesc('last_activity_at');
        }

        $threads = $threadsQuery->paginate(15)->withQueryString();
        $sidebarSlot = SponsoredSlot::query()->activeNow('forum_sidebar')->latest()->first()
            ?? SponsoredSlot::query()->activeNow('sidebar_card')->latest()->first();

        return view('forum.index', [
            'categories' => $categories,
            'threads' => $threads,
            'sort' => $sort,
            'search' => $search,
            'sidebarSlot' => $sidebarSlot,
            'robots' => ($search !== '' || $sort !== 'terbaru') ? 'noindex, follow' : 'index, follow',
            'jsonLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Forum Diskusi', 'item' => route('forum.index')],
                ],
            ],
        ]);
    }

    public function category(Request $request, ForumCategory $category): View
    {
        $sort = (string) $request->query('urut', 'terbaru');
        $filter = (string) $request->query('filter', 'semua');

        $categories = $this->categoriesWithCachedCounts();

        $threadsQuery = Thread::query()
            ->where('category_id', $category->id)
            ->with([
                'user:id,name,username,avatar,reputation_points',
                'category:id,name,slug,allow_best_answer',
            ]);

        if ($filter === 'belum-terjawab' && $category->allow_best_answer) {
            $threadsQuery->whereNull('best_answer_reply_id');
        }

        if ($sort === 'populer') {
            $threadsQuery->orderByDesc('is_pinned')->orderByDesc('replies_count')->orderByDesc('views_count');
        } else {
            $threadsQuery->orderByDesc('is_pinned')->orderByDesc('is_sponsored')->orderByDesc('last_activity_at');
        }

        $threads = $threadsQuery->paginate(15)->withQueryString();

        return view('forum.category', [
            'category' => $category,
            'categories' => $categories,
            'threads' => $threads,
            'sort' => $sort,
            'filter' => $filter,
            'robots' => ($filter !== 'semua' || $sort !== 'terbaru') ? 'noindex, follow' : 'index, follow',
            'jsonLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Forum', 'item' => route('forum.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $category->name, 'item' => route('forum.category', $category)],
                ],
            ],
        ]);
    }

    /**
     * @return Collection<int, ForumCategory>
     */
    private function categoriesWithCachedCounts(): Collection
    {
        /** @var array<int, int> $counts */
        $counts = Cache::remember('forum.categories_with_counts', 900, function (): array {
            return Thread::query()
                ->selectRaw('category_id, COUNT(*) as total')
                ->groupBy('category_id')
                ->pluck('total', 'category_id')
                ->map(fn ($v): int => (int) $v)
                ->all();
        });

        $categories = ForumCategory::query()->orderBy('sort_order')->get();

        foreach ($categories as $cat) {
            $cat->setAttribute('threads_count', $counts[$cat->id] ?? 0);
        }

        return $categories;
    }
}
