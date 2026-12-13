<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TrustedModHostUrl implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || trim($value) === '') {
            $fail('URL unduhan eksternal wajib diisi.');

            return;
        }

        $parts = parse_url(trim($value));

        if (! is_array($parts) || ($parts['scheme'] ?? '') !== 'https') {
            $fail('URL unduhan mod wajib menggunakan protokol HTTPS yang aman.');

            return;
        }

        $host = strtolower((string) ($parts['host'] ?? ''));

        if ($host === '' || in_array($host, config('mods.blocked_shorteners', []), true)) {
            $fail('URL shortener tidak diizinkan demi keamanan pengguna. Gunakan tautan langsung dari host tepercaya.');

            return;
        }

        $trustedHosts = config('mods.trusted_hosts', []);

        if (! array_key_exists($host, $trustedHosts)) {
            $allowed = implode(', ', array_unique(array_values($trustedHosts)));
            $fail("Host unduhan tidak termasuk daftar tepercaya. Gunakan tautan dari: {$allowed}.");
        }
    }

    public static function resolveHostLabel(string $url): string
    {
        $host = strtolower((string) parse_url(trim($url), PHP_URL_HOST));
        $trustedHosts = config('mods.trusted_hosts', []);

        return (string) ($trustedHosts[$host] ?? 'Sumber Eksternal');
    }
}
