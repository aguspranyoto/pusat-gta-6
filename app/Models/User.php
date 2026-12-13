<?php

namespace App\Models;

use App\Enums\UserRank;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Hanya field profil aman yang boleh diisi secara mass-assignment.
     * Field sensitif (role, is_banned, banned_until, reputation_points, google_id)
     * wajib diubah eksplisit lewat forceFill() atau ReputationService.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'avatar',
        'bio',
        'social_links_json',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'google_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'social_links_json' => 'array',
            'role' => UserRole::class,
            'reputation_points' => 'integer',
            'is_banned' => 'boolean',
            'banned_until' => 'datetime',
        ];
    }

    /**
     * @return Attribute<UserRank, never>
     */
    protected function rank(): Attribute
    {
        return Attribute::make(
            get: fn (): UserRank => UserRank::fromPoints((int) $this->reputation_points),
        );
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isModerator(): bool
    {
        return $this->role === UserRole::Moderator;
    }

    public function isStaff(): bool
    {
        return $this->role !== null && $this->role->isStaff();
    }

    public function isCurrentlyBanned(): bool
    {
        if (! $this->is_banned) {
            return false;
        }

        if ($this->banned_until !== null && $this->banned_until->isPast()) {
            return false;
        }

        return true;
    }

    public function avatarUrl(): ?string
    {
        if ($this->avatar === null || $this->avatar === '') {
            return null;
        }

        if (str_starts_with($this->avatar, 'https://') || str_starts_with($this->avatar, 'http://')) {
            return $this->avatar;
        }

        return Storage::disk('public')->url($this->avatar);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $letters = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $letters .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $letters !== '' ? $letters : 'PG';
    }

    public static function generateUniqueUsername(string $seed): string
    {
        $reserved = config('reserved_slugs.slugs', []);
        $base = Str::slug($seed, '_');
        $base = preg_replace('/[^a-z0-9_-]/', '', strtolower($base)) ?? '';

        if (strlen($base) < 3) {
            $base = 'warga_leonida';
        }

        $base = substr($base, 0, 24);
        $candidate = $base;

        while (in_array($candidate, $reserved, true) || self::query()->where('username', $candidate)->exists()) {
            $suffix = '_'.random_int(100, 9999);
            $candidate = substr($base, 0, 30 - strlen($suffix)).$suffix;
        }

        return $candidate;
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function threads(): HasMany
    {
        return $this->hasMany(Thread::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ThreadReply::class);
    }

    public function mods(): HasMany
    {
        return $this->hasMany(Mod::class, 'submitted_by');
    }

    public function fanArts(): HasMany
    {
        return $this->hasMany(FanArt::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(ContentReport::class, 'reporter_id');
    }
}
