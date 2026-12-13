<?php

namespace App\Http\Controllers\Forum;

use App\Http\Controllers\Controller;
use App\Http\Requests\Forum\StoreThreadRequest;
use App\Http\Requests\Forum\UpdateThreadRequest;
use App\Models\ForumCategory;
use App\Models\Like;
use App\Models\Thread;
use App\Models\ThreadReply;
use App\Services\LiteSpeedPurgeService;
use App\Services\MarkdownSanitizerService;
use App\Services\ReputationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ThreadController extends Controller
{
    public function show(
        Request $request,
        MarkdownSanitizerService $sanitizer,
        ForumCategory $category,
        Thread $thread,
        ?string $slug = null,
    ): View|RedirectResponse {
        // Pastikan kategori URL sesuai dengan kategori asli thread & canonical slug 301
        if ($thread->category_id !== $category->id || $slug !== $thread->slug) {
            $thread->loadMissing('category:id,slug');

            return redirect()->to($thread->canonicalUrl(), 301);
        }

        $thread->load([
            'user:id,name,username,avatar,reputation_points,role',
            'category:id,name,slug,allow_best_answer',
            'bestAnswer.user:id,name,username,avatar,reputation_points,role',
        ]);

        $sessionKey = "viewed_thread_{$thread->id}";
        if ($request->hasSession() && ! $request->session()->has($sessionKey)) {
            $thread->increment('views_count');
            $request->session()->put($sessionKey, true);
        }

        $topLevelReplies = $thread->replies()
            ->whereNull('parent_id')
            ->with([
                'user:id,name,username,avatar,reputation_points,role',
                'children.user:id,name,username,avatar,reputation_points,role',
            ])
            ->orderByDesc('is_best_answer')
            ->orderBy('created_at')
            ->paginate(20);

        $likedReplyIds = [];
        if ($request->user() !== null) {
            $replyIds = $topLevelReplies->getCollection()
                ->flatMap(fn ($reply) => [$reply->id, ...$reply->children->pluck('id')->all()])
                ->all();

            if ($replyIds !== []) {
                $likedReplyIds = Like::query()
                    ->where('user_id', $request->user()->id)
                    ->where('likeable_type', 'thread_reply')
                    ->whereIn('likeable_id', $replyIds)
                    ->pluck('likeable_id')
                    ->all();
            }
        }

        $canonicalUrl = $thread->canonicalUrl();
        $plainExcerpt = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($sanitizer->toHtml($thread->body)))), 155);

        $jsonLd = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Forum', 'item' => route('forum.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $category->name, 'item' => route('forum.category', $category)],
                    ['@type' => 'ListItem', 'position' => 4, 'name' => $thread->title, 'item' => $canonicalUrl],
                ],
            ],
            $this->buildThreadSchema($thread, $topLevelReplies->getCollection(), $canonicalUrl, $sanitizer),
        ];

        return view('forum.show', [
            'category' => $category,
            'thread' => $thread,
            'threadHtml' => $sanitizer->toHtml($thread->body),
            'replies' => $topLevelReplies,
            'likedReplyIds' => $likedReplyIds,
            'sanitizer' => $sanitizer,
            'description' => $plainExcerpt,
            'canonicalUrl' => $canonicalUrl,
            'jsonLd' => $jsonLd,
        ]);
    }

    public function create(Request $request): View
    {
        $categories = ForumCategory::query()->orderBy('sort_order')->get();
        $selectedSlug = (string) $request->query('kategori', '');

        return view('forum.create', [
            'categories' => $categories,
            'selectedCategoryId' => $categories->firstWhere('slug', $selectedSlug)?->id,
        ]);
    }

    public function store(
        StoreThreadRequest $request,
        ReputationService $reputation,
        LiteSpeedPurgeService $purge,
    ): RedirectResponse {
        $validated = $request->validated();
        $slug = Str::slug($validated['title']);

        if ($slug === '' || in_array($slug, config('reserved_slugs.slugs', []), true)) {
            $slug = 'diskusi-'.Str::lower(Str::random(6));
        }

        $thread = DB::transaction(function () use ($request, $validated, $slug, $reputation): Thread {
            $created = Thread::query()->create([
                'user_id' => $request->user()->id,
                'category_id' => (int) $validated['category_id'],
                'title' => trim($validated['title']),
                'slug' => Str::limit($slug, 190, ''),
                'body' => trim($validated['body']),
                'last_activity_at' => now(),
            ]);

            $reputation->award($request->user(), ReputationService::POINTS_CREATE_THREAD);

            return $created;
        });

        $purge->forgetAppCaches('home.active_threads', 'home.stats', 'forum.categories_with_counts');
        $purge->purgeTags(['home', 'module_forum']);

        $thread->load('category:id,slug');

        return redirect()
            ->to($thread->canonicalUrl())
            ->with('success', 'Thread berhasil dipublikasikan! Anda memperoleh +5 poin reputasi.');
    }

    public function edit(Thread $thread): View
    {
        $this->authorize('update', $thread);

        return view('forum.edit', [
            'thread' => $thread->load('category:id,name,slug'),
            'categories' => ForumCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(
        UpdateThreadRequest $request,
        Thread $thread,
        LiteSpeedPurgeService $purge,
    ): RedirectResponse {
        $validated = $request->validated();
        $slug = Str::slug($validated['title']);

        if ($slug === '' || in_array($slug, config('reserved_slugs.slugs', []), true)) {
            $slug = $thread->slug;
        }

        $thread->update([
            'category_id' => (int) $validated['category_id'],
            'title' => trim($validated['title']),
            'slug' => Str::limit($slug, 190, ''),
            'body' => trim($validated['body']),
        ]);

        $purge->forgetAppCaches('home.active_threads', 'forum.categories_with_counts');
        $purge->purgeTags(['home', 'module_forum']);

        $thread->load('category:id,slug');

        return redirect()
            ->to($thread->canonicalUrl())
            ->with('success', 'Perubahan thread berhasil disimpan.');
    }

    public function destroy(Thread $thread, LiteSpeedPurgeService $purge): RedirectResponse
    {
        $this->authorize('delete', $thread);

        $categorySlug = $thread->category()->value('slug');
        $thread->delete();

        $purge->forgetAppCaches('home.active_threads', 'home.stats', 'forum.categories_with_counts');
        $purge->purgeTags(['home', 'module_forum']);

        return redirect()
            ->route('forum.category', $categorySlug)
            ->with('success', 'Thread telah dihapus.');
    }

    /**
     * @param  Collection<int, ThreadReply>  $replies
     * @return array<string, mixed>
     */
    private function buildThreadSchema(
        Thread $thread,
        $replies,
        string $canonicalUrl,
        MarkdownSanitizerService $sanitizer,
    ): array {
        $plainBody = trim(preg_replace('/\s+/', ' ', strip_tags($sanitizer->toHtml($thread->body))));

        if ($thread->category->allow_best_answer) {
            $question = [
                '@type' => 'Question',
                'name' => $thread->title,
                'text' => Str::limit($plainBody, 600),
                'answerCount' => $thread->replies_count,
                'datePublished' => $thread->created_at?->toIso8601String(),
                'author' => [
                    '@type' => 'Person',
                    'name' => $thread->user->name,
                    'url' => route('profile.show', $thread->user->username),
                ],
            ];

            if ($thread->bestAnswer !== null) {
                $question['acceptedAnswer'] = [
                    '@type' => 'Answer',
                    'text' => Str::limit(trim(strip_tags($sanitizer->toHtml($thread->bestAnswer->body))), 600),
                    'upvoteCount' => $thread->bestAnswer->likes_count,
                    'datePublished' => $thread->bestAnswer->created_at?->toIso8601String(),
                    'url' => $canonicalUrl.'#balasan-'.$thread->bestAnswer->id,
                    'author' => [
                        '@type' => 'Person',
                        'name' => $thread->bestAnswer->user->name,
                    ],
                ];
            }

            $suggested = $replies
                ->filter(fn ($r): bool => ! $r->is_best_answer)
                ->take(5)
                ->map(fn ($r): array => [
                    '@type' => 'Answer',
                    'text' => Str::limit(trim(strip_tags($sanitizer->toHtml($r->body))), 400),
                    'upvoteCount' => $r->likes_count,
                    'datePublished' => $r->created_at?->toIso8601String(),
                    'url' => $canonicalUrl.'#balasan-'.$r->id,
                    'author' => [
                        '@type' => 'Person',
                        'name' => $r->user->name,
                    ],
                ])
                ->values()
                ->all();

            if ($suggested !== []) {
                $question['suggestedAnswer'] = $suggested;
            }

            return [
                '@context' => 'https://schema.org',
                '@type' => 'QAPage',
                'mainEntity' => $question,
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'DiscussionForumPosting',
            'headline' => $thread->title,
            'text' => Str::limit($plainBody, 600),
            'url' => $canonicalUrl,
            'datePublished' => $thread->created_at?->toIso8601String(),
            'author' => [
                '@type' => 'Person',
                'name' => $thread->user->name,
                'url' => route('profile.show', $thread->user->username),
            ],
            'interactionStatistic' => [
                '@type' => 'InteractionCounter',
                'interactionType' => 'https://schema.org/CommentAction',
                'userInteractionCount' => $thread->replies_count,
            ],
        ];
    }
}
