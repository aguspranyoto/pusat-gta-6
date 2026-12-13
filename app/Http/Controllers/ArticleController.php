<?php

namespace App\Http\Controllers;

use App\Enums\ArticleCategory;
use App\Models\Article;
use App\Models\SponsoredSlot;
use App\Services\MarkdownSanitizerService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(string $section): View
    {
        $category = ArticleCategory::fromSection($section);

        $articles = Article::query()
            ->published()
            ->where('category', $category)
            ->with('author:id,name,username,avatar,reputation_points')
            ->latest('published_at')
            ->paginate(12);

        $sidebarSlot = SponsoredSlot::query()->activeNow('sidebar_card')->latest()->first();

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $category->label(), 'item' => route('articles.index', $section)],
            ],
        ];

        return view('articles.index', [
            'section' => $section,
            'category' => $category,
            'articles' => $articles,
            'sidebarSlot' => $sidebarSlot,
            'jsonLd' => $jsonLd,
        ]);
    }

    public function show(Request $request, string $section, string $slug, MarkdownSanitizerService $sanitizer): View
    {
        $category = ArticleCategory::fromSection($section);

        $article = Article::query()
            ->published()
            ->where('category', $category)
            ->where('slug', $slug)
            ->with('author:id,name,username,avatar,reputation_points,bio')
            ->firstOrFail();

        // Increment views_count hemat per sesi
        $sessionKey = "viewed_article_{$article->id}";
        if ($request->hasSession() && ! $request->session()->has($sessionKey)) {
            $article->increment('views_count');
            $request->session()->put($sessionKey, true);
        }

        $safeHtml = $sanitizer->sanitizeArticleHtml($article->content_html);
        $processed = $sanitizer->extractTocAndAddHeadingIds($safeHtml);

        $relatedArticles = Article::query()
            ->published()
            ->where('category', $category)
            ->whereKeyNot($article->id)
            ->with('author:id,name,username')
            ->latest('published_at')
            ->limit(4)
            ->get();

        $sidebarSlot = SponsoredSlot::query()->activeNow('sidebar_card')->latest()->first();

        $meta = $article->meta_json ?? [];
        $seoTitle = $meta['seo_title'] ?? $article->title;
        $seoDescription = $meta['seo_description'] ?? $article->excerpt;
        $ogImage = $article->thumbnailUrl() ?: asset('images/og-default.jpg');

        $articleSchemaType = $category === ArticleCategory::News ? 'NewsArticle' : 'Article';
        $jsonLd = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $category->label(), 'item' => route('articles.index', $section)],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $article->title, 'item' => $article->publicUrl()],
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => $articleSchemaType,
                'headline' => $article->title,
                'description' => $seoDescription,
                'image' => [$ogImage],
                'datePublished' => ($article->published_at ?? $article->created_at)?->toIso8601String(),
                'dateModified' => $article->updated_at?->toIso8601String(),
                'inLanguage' => 'id-ID',
                'author' => [
                    '@type' => 'Person',
                    'name' => $article->author->name,
                    'url' => route('profile.show', $article->author->username),
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => 'PusatGTA6.id',
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => asset('images/og-default.jpg'),
                    ],
                ],
                'mainEntityOfPage' => [
                    '@type' => 'WebPage',
                    '@id' => $article->publicUrl(),
                ],
            ],
        ];

        return view('articles.show', [
            'section' => $section,
            'category' => $category,
            'article' => $article,
            'contentHtml' => $processed['html'],
            'toc' => $processed['toc'],
            'infobox' => is_array($meta['infobox'] ?? null) ? $meta['infobox'] : [],
            'sources' => is_array($meta['sources'] ?? null) ? $meta['sources'] : [],
            'relatedArticles' => $relatedArticles,
            'sidebarSlot' => $sidebarSlot,
            'seoTitle' => $seoTitle,
            'seoDescription' => $seoDescription,
            'ogImage' => $ogImage,
            'jsonLd' => $jsonLd,
        ]);
    }
}
