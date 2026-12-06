<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * A person's name: letters, spaces and . ' - only. Rejects links, handles
 * and digits, which spam bots put in the name field so that our own emails
 * ("Halo, <name>") carry their link to whoever owns the email address.
 */
class PersonName implements ValidationRule
{
    public static function looksValid(?string $value): bool
    {
        $value = trim((string) $value);

        return $value !== ''
            && mb_strlen($value) <= 60
            && preg_match("/^[\p{L}\p{M}][\p{L}\p{M}\s.'’-]*$/u", $value) === 1;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! self::looksValid($value)) {
            $fail(__('Tulis nama Anda dengan huruf saja, tanpa link atau angka.'));
        }
    }
}
