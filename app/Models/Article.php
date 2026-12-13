<?php

namespace App\Models;

use App\Enums\ArticleCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Article extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'author_id',
        'slug',
        'title',
        'category',
        'excerpt',
        'content_html',
        'thumbnail_path',
        'meta_json',
        'is_featured',
        'status',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => ArticleCategory::class,
            'meta_json' => 'array',
            'views_count' => 'integer',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * @param  Builder<Article>  $query
     * @return Builder<Article>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->where(function (Builder $q): void {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function publicUrl(): string
    {
        return route('articles.show', [
            'section' => $this->category->urlSection(),
            'slug' => $this->slug,
        ]);
    }

    public function thumbnailUrl(): ?string
    {
        if ($this->thumbnail_path === null || $this->thumbnail_path === '') {
            return null;
        }

        if (str_starts_with($this->thumbnail_path, '/images/')) {
            return asset(ltrim($this->thumbnail_path, '/'));
        }

        return Storage::disk('public')->url($this->thumbnail_path);
    }

    public function readingTimeMinutes(): int
    {
        $configured = $this->meta_json['reading_time_minutes'] ?? null;

        if (is_numeric($configured) && (int) $configured > 0) {
            return (int) $configured;
        }

        $wordCount = str_word_count(strip_tags((string) $this->content_html));

        return max(1, (int) ceil($wordCount / 200));
    }
}
