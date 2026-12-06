<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Rules\NoSpamContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactSpamProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_real_enquiries_pass(): void
    {
        foreach ([
            'Mau pesan 200 besek 15x15 untuk hampers, kirim ke Bandung tanggal 20.',
            'Halo kak, harga grosir besek 10x10 berapa ya untuk 500 pcs?',
            'Ini contoh yang saya mau: https://shopee.co.id/contoh',
        ] as $text) {
            $this->assertFalse(NoSpamContent::looksLikeSpam($text), $text);
        }
    }

    public function test_spam_seen_in_admin_inbox_is_caught(): void
    {
        foreach ([
            'Read the news and earn $50,000,000 per month maximally',
            'READ THE NEWS AND EARN $50,000,000 PER MONTH EXCITED',
            'Hi i am wrote about your prices',
            'We offer SEO services and backlinks for your website',
            'Daftar slot gacor maxwin hari ini',
        ] as $text) {
            $this->assertTrue(NoSpamContent::looksLikeSpam($text), $text);
        }
    }

    public function test_spam_submission_is_rejected_and_not_stored(): void
    {
        Mail::fake();

        $this->post(route('contact.submit'), [
            'name' => 'Richardgrepe',
            'email' => 'bot@example.com',
            'subject' => 'Read the news and earn $50,000,000 per month maximally',
            'message' => 'Click https://a.example https://b.example https://c.example now',
        ])->assertSessionHasErrors(['subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_requires_captcha_for_guests_when_enabled(): void
    {
        config(['services.math_captcha.enabled' => true]);

        $this->post(route('contact.submit'), [
            'name' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'subject' => 'Pesan besek 15x15',
            'message' => 'Mau pesan 100 pcs untuk hampers lebaran.',
        ])->assertSessionHasErrors('captcha_answer');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_purge_command_removes_only_spam(): void
    {
        ContactMessage::create(['name' => 'Siti Rahma', 'email' => 's@example.com', 'subject' => 'Pesan besek', 'message' => 'Mau pesan 100 pcs ya kak.']);
        ContactMessage::create(['name' => 'Richardgrepe', 'email' => 'r@example.com', 'subject' => 'READ THE NEWS AND EARN $50,000,000 PER MONTH', 'message' => 'Earn money now.']);

        $this->artisan('messages:purge-spam')->assertSuccessful();
        $this->assertDatabaseCount('contact_messages', 2);

        $this->artisan('messages:purge-spam --force')->assertSuccessful();
        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_security_headers_are_sent(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }
}
