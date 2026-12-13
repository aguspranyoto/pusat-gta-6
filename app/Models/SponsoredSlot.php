<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SponsoredSlot extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'placement',
        'slot_type',
        'title',
        'description',
        'image_path',
        'target_url',
        'badge_label',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'clicks_count' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<SponsoredSlot>  $query
     * @return Builder<SponsoredSlot>
     */
    public function scopeActiveNow(Builder $query, ?string $placement = null): Builder
    {
        $now = now();

        return $query
            ->where('is_active', true)
            ->when($placement !== null, fn (Builder $q): Builder => $q->where('placement', $placement))
            ->where(function (Builder $q) use ($now): void {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function (Builder $q) use ($now): void {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            });
    }

    public function imageUrl(): ?string
    {
        if ($this->image_path === null || $this->image_path === '') {
            return null;
        }

        if (str_starts_with($this->image_path, '/images/')) {
            return asset(ltrim($this->image_path, '/'));
        }

        return Storage::disk('public')->url($this->image_path);
    }
}
