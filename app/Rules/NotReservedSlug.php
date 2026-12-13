<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NotReservedSlug implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return;
        }

        $normalized = strtolower(trim($value));
        $reserved = config('reserved_slugs.slugs', []);

        if (in_array($normalized, $reserved, true)) {
            $fail('Slug atau username ":input" dicadangkan oleh sistem dan tidak dapat digunakan.');
        }
    }
}
