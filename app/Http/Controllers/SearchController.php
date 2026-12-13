<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\FanArt;
use App\Models\Mod;
use App\Models\Thread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $type = (string) $request->query('tipe', 'semua');

        if (! in_array($type, ['semua', 'artikel', 'forum', 'mod', 'galeri'], true)) {
            $type = 'semua';
        }

        $articles = collect();
        $threads = collect();
        $mods = collect();
        $fanArts = collect();

        if (mb_strlen($query) >= 2) {
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $query).'%';
            $useFullText = mb_strlen($query) >= 3
                && in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true);

            if ($type === 'semua' || $type === 'artikel') {
                $articles = Article::query()
                    ->published()
                    ->where(function ($q) use ($query, $like, $useFullText): void {
                        if ($useFullText) {
                            $q->whereFullText(['title', 'excerpt'], $query)
                                ->orWhere('title', 'like', $like);
                        } else {
                            $q->where('title', 'like', $like)->orWhere('excerpt', 'like', $like);
                        }
                    })
                    ->with('author:id,name,username')
                    ->latest('published_at')
                    ->limit($type === 'artikel' ? 20 : 6)
                    ->get();
            }

            if ($type === 'semua' || $type === 'forum') {
                $threads = Thread::query()
                    ->where(function ($q) use ($query, $like, $useFullText): void {
                        if ($useFullText) {
                            $q->whereFullText(['title', 'body'], $query)
                                ->orWhere('title', 'like', $like);
                        } else {
                            $q->where('title', 'like', $like)->orWhere('body', 'like', $like);
                        }
                    })
                    ->with(['user:id,name,username,reputation_points', 'category:id,name,slug'])
                    ->latest('last_activity_at')
                    ->limit($type === 'forum' ? 20 : 6)
                    ->get();
            }

            if ($type === 'semua' || $type === 'mod') {
                $mods = Mod::query()
                    ->approved()
                    ->where(function ($q) use ($query, $like, $useFullText): void {
                        if ($useFullText) {
                            $q->whereFullText(['title', 'summary', 'creator_name'], $query)
                                ->orWhere('title', 'like', $like);
                        } else {
                            $q->where('title', 'like', $like)
                                ->orWhere('summary', 'like', $like)
                                ->orWhere('creator_name', 'like', $like);
                        }
                    })
                    ->latest('approved_at')
                    ->limit($type === 'mod' ? 20 : 6)
                    ->get();
            }

            if ($type === 'semua' || $type === 'galeri') {
                $fanArts = FanArt::query()
                    ->approved()
                    ->where(function ($q) use ($like): void {
                        $q->where('title', 'like', $like)->orWhere('caption', 'like', $like);
                    })
                    ->with('user:id,name,username')
                    ->latest('approved_at')
                    ->limit($type === 'galeri' ? 20 : 6)
                    ->get();
            }
        }

        return view('search.index', [
            'query' => $query,
            'type' => $type,
            'articles' => $articles,
            'threads' => $threads,
            'mods' => $mods,
            'fanArts' => $fanArts,
            'totalCount' => $articles->count() + $threads->count() + $mods->count() + $fanArts->count(),
        ]);
    }
}
