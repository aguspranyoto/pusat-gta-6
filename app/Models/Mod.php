<?php

namespace App\Models;

use App\Enums\ModCategory;
use App\Enums\ModerationStatus;
use App\Rules\ValidYoutubeUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Storage;

class Mod extends Model
{
    use HasFactory;

    /**
     * Status moderasi (status, approved_by, approved_at, rejection_reason)
     * tidak dimasukkan ke $fillable demi anti mass-assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'submitted_by',
        'slug',
        'title',
        'creator_name',
        'category',
        'game_version',
        'summary',
        'install_guide',
        'youtube_url',
        'external_download_url',
        'external_host',
        'screenshots_json',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => ModCategory::class,
            'status' => ModerationStatus::class,
            'screenshots_json' => 'array',
            'downloads_count' => 'integer',
            'approved_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(ContentReport::class, 'reportable');
    }

    /**
     * @param  Builder<Mod>  $query
     * @return Builder<Mod>
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', ModerationStatus::Approved);
    }

    public function coverUrl(): ?string
    {
        $screenshots = $this->screenshots_json ?? [];

        if ($screenshots === []) {
            return null;
        }

        $cover = collect($screenshots)->firstWhere('is_cover', true) ?? $screenshots[0];
        $path = $cover['path'] ?? null;

        if (! is_string($path) || $path === '') {
            return null;
        }

        if (str_starts_with($path, '/images/')) {
            return asset(ltrim($path, '/'));
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * @return list<array{url: string, alt: string, width: int, height: int, size_kb: int, is_cover: bool}>
     */
    public function screenshotItems(): array
    {
        $items = [];

        foreach ($this->screenshots_json ?? [] as $shot) {
            $path = (string) ($shot['path'] ?? '');

            if ($path === '') {
                continue;
            }

            $url = str_starts_with($path, '/images/')
                ? asset(ltrim($path, '/'))
                : Storage::disk('public')->url($path);

            $items[] = [
                'url' => $url,
                'alt' => (string) ($shot['alt'] ?? $this->title),
                'width' => (int) ($shot['width'] ?? 1280),
                'height' => (int) ($shot['height'] ?? 720),
                'size_kb' => (int) ($shot['size_kb'] ?? 0),
                'is_cover' => (bool) ($shot['is_cover'] ?? false),
            ];
        }

        return $items;
    }

    public function youtubeVideoId(): ?string
    {
        return ValidYoutubeUrl::extractVideoId($this->youtube_url);
    }
}
