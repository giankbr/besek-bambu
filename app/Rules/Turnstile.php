<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Verifies a Cloudflare Turnstile token (free bot check).
 *
 * Skipped when no secret key is configured, and during tests, so local
 * development keeps working without Cloudflare keys.
 */
class Turnstile implements ValidationRule
{
    /**
     * Run even when the token is missing, so bots can't skip the check by
     * leaving the field out.
     */
    public bool $implicit = true;

    public static function enabled(): bool
    {
        return filled(config('services.turnstile.site_key'))
            && filled(config('services.turnstile.secret_key'))
            && ! app()->runningUnitTests();
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! self::enabled()) {
            return;
        }

        if (! is_string($value) || $value === '') {
            $fail(__('Centang verifikasi "Saya bukan robot" terlebih dulu.'));

            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => config('services.turnstile.secret_key'),
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);
        } catch (Throwable $e) {
            // Cloudflare unreachable: let the request through rather than block
            // real customers. Honeypot and rate limits still apply.
            Log::warning('Turnstile verification unavailable', ['error' => $e->getMessage()]);

            return;
        }

        if (! $response->json('success')) {
            $fail(__('Verifikasi gagal. Muat ulang halaman lalu coba lagi.'));
        }
    }
}
