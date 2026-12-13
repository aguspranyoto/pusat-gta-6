<?php

namespace App\Http\Controllers;

use App\Enums\ModCategory;
use App\Enums\ModerationStatus;
use App\Http\Requests\Mod\StoreModRequest;
use App\Models\Mod;
use App\Rules\TrustedModHostUrl;
use App\Services\ImageOptimizationService;
use App\Services\MarkdownSanitizerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ModController extends Controller
{
    public function index(Request $request): View
    {
        $categoryFilter = (string) $request->query('kategori', '');
        $sort = (string) $request->query('urut', 'terbaru');
        $search = trim((string) $request->query('q', ''));

        $validCategory = ModCategory::tryFrom($categoryFilter);

        $modsQuery = Mod::query()
            ->approved()
            ->with('submitter:id,name,username,reputation_points')
            ->when($validCategory !== null, fn ($q) => $q->where('category', $validCategory))
            ->when($search !== '', function ($q) use ($search): void {
                $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%';
                $q->where(function ($sub) use ($like): void {
                    $sub->where('title', 'like', $like)
                        ->orWhere('summary', 'like', $like)
                        ->orWhere('creator_name', 'like', $like);
                });
            });

        if ($sort === 'populer') {
            $modsQuery->orderByDesc('downloads_count');
        } else {
            $modsQuery->orderByDesc('approved_at')->orderByDesc('created_at');
        }

        $mods = $modsQuery->paginate(12)->withQueryString();
        $hasMultiFilter = ($validCategory !== null && ($sort !== 'terbaru' || $search !== '')) || $search !== '';

        return view('mods.index', [
            'mods' => $mods,
            'categories' => ModCategory::cases(),
            'activeCategory' => $validCategory,
            'sort' => $sort,
            'search' => $search,
            'robots' => $hasMultiFilter ? 'noindex, follow' : 'index, follow',
            'jsonLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Direktori Mod GTA 6', 'item' => route('mods.index')],
                ],
            ],
        ]);
    }

    public function show(Request $request, Mod $mod, MarkdownSanitizerService $sanitizer): View
    {
        abort_unless($request->user()?->can('view', $mod) ?? ($mod->status === ModerationStatus::Approved), 404);

        $mod->load(['submitter:id,name,username,avatar,reputation_points', 'approver:id,name,username']);

        $relatedMods = Mod::query()
            ->approved()
            ->where('category', $mod->category)
            ->whereKeyNot($mod->id)
            ->orderByDesc('downloads_count')
            ->limit(4)
            ->get();

        $coverUrl = $mod->coverUrl() ?: asset('images/og-default.jpg');
        $canonicalUrl = route('mods.show', $mod);

        $jsonLd = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Direktori Mod', 'item' => route('mods.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $mod->title, 'item' => $canonicalUrl],
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'SoftwareApplication',
                'name' => $mod->title,
                'description' => $mod->summary,
                'applicationCategory' => 'GameModification',
                'operatingSystem' => 'Windows',
                'softwareVersion' => $mod->game_version,
                'image' => $coverUrl,
                'url' => $canonicalUrl,
                'author' => [
                    '@type' => 'Person',
                    'name' => $mod->creator_name,
                ],
                'offers' => [
                    '@type' => 'Offer',
                    'price' => '0',
                    'priceCurrency' => 'IDR',
                ],
            ],
        ];

        return view('mods.show', [
            'mod' => $mod,
            'installGuideHtml' => $sanitizer->toHtml($mod->install_guide),
            'screenshots' => $mod->screenshotItems(),
            'youtubeVideoId' => $mod->youtubeVideoId(),
            'relatedMods' => $relatedMods,
            'coverUrl' => $coverUrl,
            'jsonLd' => $jsonLd,
        ]);
    }

    public function download(Mod $mod): RedirectResponse
    {
        abort_unless($mod->status === ModerationStatus::Approved, 404);

        $mod->increment('downloads_count');

        return redirect()->away($mod->external_download_url, 302);
    }

    public function create(): View
    {
        return view('mods.create', [
            'categories' => ModCategory::cases(),
            'trustedHosts' => array_unique(array_values(config('mods.trusted_hosts', []))),
        ]);
    }

    public function store(StoreModRequest $request, ImageOptimizationService $images): RedirectResponse
    {
        $validated = $request->validated();
        $screenshots = [];

        foreach ($request->file('screenshots', []) as $index => $file) {
            $processed = $images->storeAsWebp($file, 'mods', maxWidth: 1600, maxBytes: 512000);
            $screenshots[] = [
                'path' => $processed['path'],
                'alt' => trim($validated['title']).' — Screenshot '.($index + 1),
                'width' => $processed['width'],
                'height' => $processed['height'],
                'size_kb' => $processed['size_kb'],
                'is_cover' => $index === 0,
            ];
        }

        $slug = $this->generateUniqueSlug($validated['title']);

        $mod = new Mod([
            'submitted_by' => $request->user()->id,
            'slug' => $slug,
            'title' => trim($validated['title']),
            'creator_name' => trim($validated['creator_name']),
            'category' => ModCategory::from($validated['category']),
            'game_version' => trim($validated['game_version']),
            'summary' => trim($validated['summary']),
            'install_guide' => trim($validated['install_guide']),
            'youtube_url' => ! empty($validated['youtube_url']) ? trim((string) $validated['youtube_url']) : null,
            'external_download_url' => trim($validated['external_download_url']),
            'external_host' => TrustedModHostUrl::resolveHostLabel($validated['external_download_url']),
            'screenshots_json' => $screenshots,
        ]);

        // Semua pengajuan mod member wajib melewati status pending
        $mod->forceFill(['status' => ModerationStatus::Pending])->save();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Pengajuan mod Anda diterima dan masuk antrean moderasi. Anda akan memperoleh +25 poin reputasi setelah disetujui.');
    }

    private function generateUniqueSlug(string $title): string
    {
        $reserved = config('reserved_slugs.slugs', []);
        $base = Str::limit(Str::slug($title) ?: 'mod-leonida', 165, '');
        $candidate = $base;
        $counter = 2;

        while (in_array($candidate, $reserved, true) || Mod::query()->where('slug', $candidate)->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }
}
