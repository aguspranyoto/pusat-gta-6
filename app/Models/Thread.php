<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Thread extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Field moderasi (is_pinned, is_locked, is_sponsored, best_answer_reply_id)
     * diubah eksplisit melalui forceFill() di aksi moderasi/otorisasi.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'body',
        'last_activity_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'is_locked' => 'boolean',
            'is_sponsored' => 'boolean',
            'views_count' => 'integer',
            'replies_count' => 'integer',
            'last_activity_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ForumCategory::class, 'category_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ThreadReply::class);
    }

    public function bestAnswer(): BelongsTo
    {
        return $this->belongsTo(ThreadReply::class, 'best_answer_reply_id');
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(ContentReport::class, 'reportable');
    }

    public function canonicalUrl(): string
    {
        $categorySlug = $this->relationLoaded('category') && $this->category !== null
            ? $this->category->slug
            : $this->category()->value('slug');

        return route('forum.threads.show', [
            'category' => $categorySlug,
            'thread' => $this->id,
            'slug' => $this->slug,
        ]);
    }
}
