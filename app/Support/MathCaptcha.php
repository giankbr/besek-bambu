<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Throwable;

/**
 * Self-hosted captcha: a small sum written in words ("tiga tambah lima").
 *
 * The answer travels in an encrypted token, so no session is needed and the
 * form keeps working across tabs. Each token works once, and only between
 * MIN_SECONDS and MAX_SECONDS after the form was shown, which also stops bots
 * that submit instantly.
 */
class MathCaptcha
{
    public const MIN_SECONDS = 3;

    public const MAX_SECONDS = 7200;

    public static function enabled(): bool
    {
        return (bool) config('services.math_captcha.enabled', true);
    }

    /**
     * @return array{question: string, token: string}
     */
    public static function issue(string $form): array
    {
        $a = random_int(1, 9);
        $b = random_int(1, 9);

        $token = Crypt::encryptString(json_encode([
            'f' => $form,
            's' => $a + $b,
            't' => now()->getTimestamp(),
            'n' => bin2hex(random_bytes(8)),
        ]));

        return [
            'question' => __('Berapa :a tambah :b?', ['a' => self::word($a), 'b' => self::word($b)]),
            'token' => $token,
        ];
    }

    /**
     * @return string|null Null when valid, otherwise a user-facing error.
     */
    public static function check(string $form, mixed $token, mixed $answer): ?string
    {
        if (! is_string($token) || $token === '') {
            return __('Muat ulang halaman, lalu jawab pertanyaan pengecekannya.');
        }

        try {
            $data = json_decode(Crypt::decryptString($token), true, 4, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            return __('Muat ulang halaman, lalu jawab pertanyaan pengecekannya.');
        }

        $age = now()->getTimestamp() - (int) ($data['t'] ?? 0);

        if (($data['f'] ?? null) !== $form || $age > self::MAX_SECONDS) {
            return __('Pertanyaan pengecekan sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.');
        }

        if ($age < self::MIN_SECONDS) {
            return __('Terlalu cepat. Tunggu sebentar, lalu kirim lagi.');
        }

        $given = preg_replace('/\D+/', '', (string) $answer);

        if ($given === '' || (int) $given !== (int) ($data['s'] ?? -1)) {
            return __('Jawaban pengecekan belum tepat. Hitung lagi, lalu tulis dengan angka.');
        }

        // One use per token: a replayed form post is rejected.
        if (! Cache::add('math-captcha:'.($data['n'] ?? ''), true, self::MAX_SECONDS)) {
            return __('Muat ulang halaman, lalu jawab pertanyaan pengecekannya.');
        }

        return null;
    }

    private static function word(int $n): string
    {
        $words = app()->getLocale() === 'en'
            ? [1 => 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine']
            : [1 => 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan'];

        return $words[$n];
    }
}
