<?php

namespace Tests\Feature;

use App\Mail\NewsletterWelcome;
use App\Models\NewsletterSubscriber;
use App\Support\MathCaptcha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewsletterSpamProtectionTest extends TestCase
{
    use RefreshDatabase;

    private function token(int $sum, int $secondsAgo = 10, string $form = 'newsletter'): string
    {
        return Crypt::encryptString(json_encode([
            'f' => $form,
            's' => $sum,
            't' => now()->subSeconds($secondsAgo)->getTimestamp(),
            'n' => bin2hex(random_bytes(8)),
        ]));
    }

    public function test_name_with_link_is_rejected_and_no_email_is_sent(): void
    {
        Mail::fake();

        $this->post(route('newsletter.subscribe'), [
            'name' => 'Sofia_zone invited you: https://share.google/abc',
            'email' => 'victim@example.com',
        ])->assertSessionHasErrors('name');

        $this->assertDatabaseCount('newsletter_subscribers', 0);
        Mail::assertNothingSent();
        Mail::assertNothingQueued();
    }

    public function test_captcha_is_required_when_enabled(): void
    {
        config(['services.math_captcha.enabled' => true]);
        Mail::fake();

        $this->post(route('newsletter.subscribe'), ['name' => 'Siti Rahma', 'email' => 'siti@example.com'])
            ->assertSessionHasErrors('captcha_answer');

        $this->post(route('newsletter.subscribe'), [
            'name' => 'Siti Rahma', 'email' => 'siti@example.com',
            'captcha_token' => $this->token(8), 'captcha_answer' => '7',
        ])->assertSessionHasErrors('captcha_answer');

        $this->post(route('newsletter.subscribe'), [
            'name' => 'Siti Rahma', 'email' => 'siti@example.com',
            'captcha_token' => $this->token(8, 0), 'captcha_answer' => '8',
        ])->assertSessionHasErrors('captcha_answer');

        $this->assertDatabaseCount('newsletter_subscribers', 0);
    }

    public function test_correct_captcha_subscribes_once_and_token_cannot_be_reused(): void
    {
        config(['services.math_captcha.enabled' => true]);
        Mail::fake();
        $token = $this->token(8);

        $this->post(route('newsletter.subscribe'), [
            'name' => 'Siti Rahma', 'email' => 'siti@example.com',
            'captcha_token' => $token, 'captcha_answer' => '8',
        ])->assertSessionHasNoErrors();

        $this->post(route('newsletter.subscribe'), [
            'name' => 'Budi', 'email' => 'budi@example.com',
            'captcha_token' => $token, 'captcha_answer' => '8',
        ])->assertSessionHasErrors('captcha_answer');

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'siti@example.com']);
        $this->assertDatabaseMissing('newsletter_subscribers', ['email' => 'budi@example.com']);
    }

    public function test_question_is_written_in_words(): void
    {
        $captcha = MathCaptcha::issue('newsletter');

        $this->assertMatchesRegularExpression('/^Berapa [a-z]+ tambah [a-z]+\?$/', $captcha['question']);
    }

    public function test_welcome_email_never_shows_a_spam_name(): void
    {
        $subscriber = new NewsletterSubscriber([
            'name' => 'Chat request: https://share.google/xyz',
            'email' => 'victim@example.com',
        ]);

        $html = (new NewsletterWelcome($subscriber))->render();

        $this->assertStringNotContainsString('share.google', $html);
    }

    public function test_purge_command_lists_then_deletes_spam_only(): void
    {
        NewsletterSubscriber::create(['name' => 'Siti Rahma', 'email' => 'siti@example.com']);
        NewsletterSubscriber::create(['name' => '@sofia_view started a chat: https://share.google/x', 'email' => 'v@example.com']);

        $this->artisan('newsletter:purge-spam')->assertSuccessful();
        $this->assertDatabaseCount('newsletter_subscribers', 2);

        $this->artisan('newsletter:purge-spam --force')->assertSuccessful();
        $this->assertDatabaseCount('newsletter_subscribers', 1);
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'siti@example.com']);
    }
}
