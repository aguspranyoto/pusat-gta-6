<?php

namespace App\Models;

use App\Enums\FanArtStyle;
use App\Enums\ModerationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Storage;

class FanArt extends Model
{
    use HasFactory;

    protected $table = 'fan_arts';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'style_category',
        'image_path',
        'caption',
        'social_link',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'style_category' => FanArtStyle::class,
            'status' => ModerationStatus::class,
            'likes_count' => 'integer',
            'approved_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(ContentReport::class, 'reportable');
    }

    /**
     * @param  Builder<FanArt>  $query
     * @return Builder<FanArt>
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', ModerationStatus::Approved);
    }

    public function imageUrl(): string
    {
        if (str_starts_with($this->image_path, '/images/')) {
            return asset(ltrim($this->image_path, '/'));
        }

        return Storage::disk('public')->url($this->image_path);
    }
}
