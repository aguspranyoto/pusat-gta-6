<?php

namespace App\Http\Controllers;

use App\Enums\FanArtStyle;
use App\Enums\ModerationStatus;
use App\Http\Requests\FanArt\StoreFanArtRequest;
use App\Models\FanArt;
use App\Models\Like;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FanArtController extends Controller
{
    public function index(Request $request): View
    {
        $styleFilter = (string) $request->query('gaya', '');
        $sort = (string) $request->query('urut', 'terbaru');
        $validStyle = FanArtStyle::tryFrom($styleFilter);

        $query = FanArt::query()
            ->approved()
            ->with('user:id,name,username,avatar,reputation_points')
            ->when($validStyle !== null, fn ($q) => $q->where('style_category', $validStyle));

        if ($sort === 'populer') {
            $query->orderByDesc('likes_count');
        } else {
            $query->orderByDesc('approved_at')->orderByDesc('created_at');
        }

        $fanArts = $query->paginate(16)->withQueryString();

        return view('gallery.index', [
            'fanArts' => $fanArts,
            'styles' => FanArtStyle::cases(),
            'activeStyle' => $validStyle,
            'sort' => $sort,
            'robots' => ($validStyle !== null && $sort !== 'terbaru') ? 'noindex, follow' : 'index, follow',
            'jsonLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Galeri Fan Art', 'item' => route('gallery.index')],
                ],
            ],
        ]);
    }

    public function show(Request $request, FanArt $fanArt): View
    {
        abort_unless($request->user()?->can('view', $fanArt) ?? ($fanArt->status === ModerationStatus::Approved), 404);

        $fanArt->load('user:id,name,username,avatar,reputation_points,bio');

        $isLiked = false;
        if ($request->user() !== null) {
            $isLiked = Like::query()
                ->where('user_id', $request->user()->id)
                ->where('likeable_type', 'fan_art')
                ->where('likeable_id', $fanArt->id)
                ->exists();
        }

        $related = FanArt::query()
            ->approved()
            ->whereKeyNot($fanArt->id)
            ->with('user:id,name,username')
            ->orderByDesc('likes_count')
            ->limit(4)
            ->get();

        $canonicalUrl = route('gallery.show', $fanArt);

        return view('gallery.show', [
            'fanArt' => $fanArt,
            'isLiked' => $isLiked,
            'related' => $related,
            'jsonLd' => [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Galeri Fan Art', 'item' => route('gallery.index')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $fanArt->title, 'item' => $canonicalUrl],
                    ],
                ],
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'VisualArtwork',
                    'name' => $fanArt->title,
                    'image' => $fanArt->imageUrl(),
                    'description' => $fanArt->caption ?: $fanArt->title.' — karya komunitas PusatGTA6.id',
                    'artform' => $fanArt->style_category->label(),
                    'creator' => [
                        '@type' => 'Person',
                        'name' => $fanArt->user->name,
                        'url' => route('profile.show', $fanArt->user->username),
                    ],
                ],
            ],
        ]);
    }

    public function create(): View
    {
        return view('gallery.create', [
            'styles' => FanArtStyle::cases(),
        ]);
    }

    public function store(StoreFanArtRequest $request, ImageOptimizationService $images): RedirectResponse
    {
        $validated = $request->validated();
        $processed = $images->storeAsWebp($request->file('image'), 'fan-arts', maxWidth: 1600, maxBytes: 512000);

        $slug = $this->generateUniqueSlug($validated['title']);

        $fanArt = new FanArt([
            'user_id' => $request->user()->id,
            'title' => trim($validated['title']),
            'slug' => $slug,
            'style_category' => FanArtStyle::from($validated['style_category']),
            'image_path' => $processed['path'],
            'caption' => ! empty($validated['caption']) ? trim((string) $validated['caption']) : null,
            'social_link' => ! empty($validated['social_link']) ? trim((string) $validated['social_link']) : null,
        ]);

        // Wajib masuk antrean moderasi pending
        $fanArt->forceFill(['status' => ModerationStatus::Pending])->save();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Karya berhasil diunggah & dikonversi ke WebP! Menunggu persetujuan moderator (+15 poin reputasi saat disetujui).');
    }

    private function generateUniqueSlug(string $title): string
    {
        $reserved = config('reserved_slugs.slugs', []);
        $base = Str::limit(Str::slug($title) ?: 'karya-leonida', 165, '');
        $candidate = $base;
        $counter = 2;

        while (in_array($candidate, $reserved, true) || FanArt::query()->where('slug', $candidate)->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }
}
