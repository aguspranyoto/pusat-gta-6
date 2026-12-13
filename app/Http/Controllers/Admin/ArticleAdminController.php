<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArticleCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreArticleRequest;
use App\Http\Requests\Admin\UpdateArticleRequest;
use App\Models\Article;
use App\Services\ImageOptimizationService;
use App\Services\LiteSpeedPurgeService;
use App\Services\MarkdownSanitizerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleAdminController extends Controller
{
    public function index(Request $request): View
    {
        $category = ArticleCategory::tryFrom((string) $request->query('category', ''));

        $articles = Article::query()
            ->with('author:id,name,username')
            ->when($category !== null, fn ($q) => $q->where('category', $category))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.articles.index', [
            'articles' => $articles,
            'categories' => ArticleCategory::cases(),
            'activeCategory' => $category,
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.form', [
            'article' => null,
            'categories' => ArticleCategory::cases(),
        ]);
    }

    public function store(
        StoreArticleRequest $request,
        MarkdownSanitizerService $sanitizer,
        ImageOptimizationService $images,
        LiteSpeedPurgeService $purge,
    ): RedirectResponse {
        $validated = $request->validated();
        $slug = ! empty($validated['slug'])
            ? strtolower(trim((string) $validated['slug']))
            : $this->generateUniqueSlug($validated['title']);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $stored = $images->storeAsWebp($request->file('thumbnail'), 'articles', maxWidth: 1600, maxBytes: 512000);
            $thumbnailPath = $stored['path'];
        }

        $safeHtml = $sanitizer->sanitizeArticleHtml($validated['content_html']);

        Article::query()->create([
            'author_id' => $request->user()->id,
            'slug' => $slug,
            'title' => trim($validated['title']),
            'category' => ArticleCategory::from($validated['category']),
            'excerpt' => trim($validated['excerpt']),
            'content_html' => $safeHtml,
            'thumbnail_path' => $thumbnailPath,
            'meta_json' => $this->buildMetaJson($validated),
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published'
                ? ($validated['published_at'] ?? now())
                : ($validated['published_at'] ?? null),
        ]);

        $purge->forgetAppCaches('home.featured_articles', 'home.latest_articles', 'home.stats');
        $purge->purgeTags(['home', 'module_articles']);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil disimpan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', [
            'article' => $article,
            'categories' => ArticleCategory::cases(),
        ]);
    }

    public function update(
        UpdateArticleRequest $request,
        Article $article,
        MarkdownSanitizerService $sanitizer,
        ImageOptimizationService $images,
        LiteSpeedPurgeService $purge,
    ): RedirectResponse {
        $validated = $request->validated();

        $thumbnailPath = $article->thumbnail_path;
        if ($request->hasFile('thumbnail')) {
            $old = $article->thumbnail_path;
            $stored = $images->storeAsWebp($request->file('thumbnail'), 'articles', maxWidth: 1600, maxBytes: 512000);
            $thumbnailPath = $stored['path'];
            $images->deleteIfExists($old);
        }

        $safeHtml = $sanitizer->sanitizeArticleHtml($validated['content_html']);

        $article->update([
            'slug' => strtolower(trim((string) $validated['slug'])),
            'title' => trim($validated['title']),
            'category' => ArticleCategory::from($validated['category']),
            'excerpt' => trim($validated['excerpt']),
            'content_html' => $safeHtml,
            'thumbnail_path' => $thumbnailPath,
            'meta_json' => $this->buildMetaJson($validated, $article->meta_json ?? []),
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published'
                ? ($validated['published_at'] ?? $article->published_at ?? now())
                : ($validated['published_at'] ?? null),
        ]);

        $purge->forgetAppCaches('home.featured_articles', 'home.latest_articles', 'home.stats');
        $purge->purgeTags(['home', 'module_articles']);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(
        Article $article,
        ImageOptimizationService $images,
        LiteSpeedPurgeService $purge,
    ): RedirectResponse {
        $images->deleteIfExists($article->thumbnail_path);
        $article->delete();

        $purge->forgetAppCaches('home.featured_articles', 'home.latest_articles', 'home.stats');
        $purge->purgeTags(['home', 'module_articles']);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel telah dihapus.');
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array<string, mixed>  $existing
     * @return array<string, mixed>
     */
    private function buildMetaJson(array $validated, array $existing = []): array
    {
        $infobox = [];
        $lines = preg_split('/\r\n|\r|\n/', (string) ($validated['infobox_text'] ?? '')) ?: [];

        foreach ($lines as $line) {
            if (count($infobox) >= 12) {
                break;
            }
            if (! str_contains($line, ':')) {
                continue;
            }
            [$key, $val] = explode(':', $line, 2);
            $cleanKey = trim($key);
            $cleanVal = mb_substr(trim($val), 0, 160);
            if ($cleanKey !== '' && $cleanVal !== '') {
                $infobox[$cleanKey] = $cleanVal;
            }
        }

        return array_filter([
            'seo_title' => ! empty($validated['seo_title']) ? trim((string) $validated['seo_title']) : null,
            'seo_description' => ! empty($validated['seo_description']) ? trim((string) $validated['seo_description']) : null,
            'entity_type' => $validated['entity_type'] ?? null,
            'infobox' => $infobox !== [] ? $infobox : null,
            'sources' => $existing['sources'] ?? null,
        ], fn ($v): bool => $v !== null);
    }

    private function generateUniqueSlug(string $title): string
    {
        $reserved = config('reserved_slugs.slugs', []);
        $base = Str::limit(Str::slug($title) ?: 'artikel-gta-6', 165, '');
        $candidate = $base;
        $counter = 2;

        while (in_array($candidate, $reserved, true) || Article::query()->where('slug', $candidate)->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }
}
