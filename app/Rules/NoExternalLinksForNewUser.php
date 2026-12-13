<?php

namespace App\Rules;

use App\Enums\UserRole;
use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoExternalLinksForNewUser implements ValidationRule
{
    public function __construct(private readonly ?User $user) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $this->user === null) {
            return;
        }

        if ($this->user->role !== UserRole::User) {
            return;
        }

        $restrictionDays = (int) config('moderation.new_user_link_restriction_days', 3);

        if ($this->user->created_at === null || $this->user->created_at->lte(now()->subDays($restrictionDays))) {
            return;
        }

        $allowedHosts = config('moderation.allowed_internal_hosts', ['pusatgta6.id', 'www.pusatgta6.id']);

        // Tangkap URL eksplisit (http/https/www) maupun domain pendek (contoh: spam.xyz/abc)
        preg_match_all(
            '/(?:https?:\/\/|www\.)[^\s<>()"\']+|(?<![a-z0-9@._-])(?:[a-z0-9-]+\.)+(?:com|net|org|id|xyz|site|online|vip|top|cc|gg|io|me|ly|co|info|biz|shop|link|click|club)(?:\/[^\s<>()"\']*)?/i',
            $value,
            $matches
        );

        foreach ($matches[0] ?? [] as $candidate) {
            $url = preg_match('/^https?:\/\//i', $candidate) ? $candidate : 'https://'.$candidate;
            $host = strtolower((string) parse_url($url, PHP_URL_HOST));

            if ($host !== '' && ! in_array($host, $allowedHosts, true)) {
                $fail('Akun baru (< 3 hari) belum diizinkan menyertakan tautan eksternal untuk mencegah spam.');

                return;
            }
        }
    }
}
