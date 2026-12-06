<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use App\Rules\PersonName;
use App\Rules\Turnstile;
use App\Support\MathCaptcha;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'name' => ['required', 'string', 'max:60', new PersonName],
            'password' => $this->passwordRules(),
            'cf-turnstile-response' => [new Turnstile],
        ])->validate();

        if (MathCaptcha::enabled()) {
            $error = MathCaptcha::check('register', $input['captcha_token'] ?? null, $input['captcha_answer'] ?? null);

            if ($error !== null) {
                throw ValidationException::withMessages(['captcha_answer' => $error]);
            }
        }

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
        ]);
    }
}
