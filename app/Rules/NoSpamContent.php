<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Rejects the patterns seen in contact-form spam: money-making and
 * gambling pitches, SEO offers, shouting subjects, and link dumps.
 * Real customers asking about besek don't hit these.
 */
class NoSpamContent implements ValidationRule
{
    private const PATTERNS = [
        '/\$\s?\d{1,3}(?:[,.]\d{3})+/u',                       // $50,000,000
        '/\b(?:earn|earning|crypto|bitcoin|forex|casino|viagra|cialis|porn|nude|dating)\b/iu',
        '/\b(?:per month|passive income|make money|investment opportunity|read the news)\b/iu',
        '/\b(?:seo (?:service|agency|expert)s?|backlinks?|guest post|rank your (?:site|website)|web ?design services?)\b/iu',
        '/\b(?:slot (?:gacor|online)|judi|togel|maxwin|situs (?:slot|judi)|deposit pulsa)\b/iu',
        '/\b(?:i am wrote|i wrote about your prices)\b/iu',
    ];

    public function __construct(
        private int $maxLinks = 2,
    ) {}

    public static function looksLikeSpam(?string $value, int $maxLinks = 2): bool
    {
        $value = (string) $value;

        if (preg_match_all('~(?:https?://|www\.)~iu', $value) > $maxLinks) {
            return true;
        }

        foreach (self::PATTERNS as $pattern) {
            if (preg_match($pattern, $value) === 1) {
                return true;
            }
        }

        $letters = preg_replace('/[^\p{L}]/u', '', $value);

        // A long run of capital letters: "READ THE NEWS AND EARN ..."
        return mb_strlen($letters) >= 15 && $letters === mb_strtoupper($letters);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && self::looksLikeSpam($value, $this->maxLinks)) {
            $fail(__('Pesan ini terdeteksi sebagai spam. Kalau Anda pelanggan, hubungi kami lewat WhatsApp.'));
        }
    }
}
