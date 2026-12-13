<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoBlockedKeywords implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || trim($value) === '') {
            return;
        }

        $normalized = self::normalize($value);
        $compact = preg_replace('/\s+/', '', $normalized) ?? $normalized;

        foreach (config('moderation.blocked_keywords', []) as $keyword) {
            $normalizedKeyword = self::normalize((string) $keyword);
            $compactKeyword = preg_replace('/\s+/', '', $normalizedKeyword) ?? $normalizedKeyword;

            if ($normalizedKeyword === '') {
                continue;
            }

            if (str_contains($normalized, $normalizedKeyword) || str_contains($compact, $compactKeyword)) {
                $fail('Konten mengandung kata kunci terlarang atau indikasi spam yang melanggar aturan komunitas.');

                return;
            }
        }
    }

    public static function normalize(string $text): string
    {
        // Hapus karakter zero-width dan format tersembunyi
        $clean = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}\x{00AD}]/u', '', $text) ?? $text;
        $clean = mb_strtolower($clean, 'UTF-8');

        // Normalisasi leetspeak umum agar tidak mudah diakali spammer
        $clean = strtr($clean, [
            '0' => 'o',
            '1' => 'i',
            '3' => 'e',
            '4' => 'a',
            '5' => 's',
            '7' => 't',
            '@' => 'a',
            '$' => 's',
        ]);

        // Ganti tanda baca pemisah dengan spasi tunggal
        $clean = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $clean) ?? $clean;

        return trim(preg_replace('/\s+/u', ' ', $clean) ?? $clean);
    }
}
