<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Product;
use App\Rules\NoSpamContent;
use App\Rules\PersonName;
use App\Rules\Turnstile;
use App\Support\MathCaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class PageController extends Controller
{
    public function gallery()
    {
        $items = GalleryItem::orderBy('sort_order')->get();

        return view('pages.gallery', [
            'items' => $items,
        ]);
    }

    public function about()
    {
        return view('pages.about', ['photos' => $this->storyPhotos()]);
    }

    public function faq()
    {
        return view('pages.faq');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function wholesale()
    {
        return view('pages.wholesale', ['photos' => $this->storyPhotos()]);
    }

    /**
     * Product and gallery photos used to illustrate the about / wholesale pages.
     *
     * @return Collection<int, string>
     */
    protected function storyPhotos()
    {
        $products = Product::query()
            ->where('is_active', true)
            ->whereNotNull('image_url')
            ->where('image_url', '!=', '')
            ->orderBy('sort_order')
            ->limit(4)
            ->pluck('image_url');

        $gallery = GalleryItem::query()
            ->whereNotNull('image_url')
            ->where('image_url', '!=', '')
            ->orderBy('sort_order')
            ->limit(4)
            ->pluck('image_url');

        return $products->concat($gallery)->unique()->values();
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function terms()
    {
        return view('pages.terms');
    }

    public function contactSubmit(Request $request)
    {
        // Honeypot: humans never see or fill the "website" field. Bots that
        // auto-fill every input get the success page but nothing is stored.
        if (filled($request->input('website'))) {
            return redirect()->route('contact')->with('status', 'Thanks! We received your message and will reply soon.');
        }

        $request->validate(['cf-turnstile-response' => [new Turnstile]]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', new PersonName],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150', new NoSpamContent(maxLinks: 0)],
            'message' => ['required', 'string', 'min:10', 'max:5000', new NoSpamContent],
        ]);

        if (MathCaptcha::enabled() && ! $request->user()) {
            $error = MathCaptcha::check('contact', $request->input('captcha_token'), $request->input('captcha_answer'));

            if ($error !== null) {
                throw ValidationException::withMessages(['captcha_answer' => $error]);
            }
        }

        $message = ContactMessage::create($data);

        $adminEmail = config('mail.admin_address') ?: config('mail.from.address');

        if ($adminEmail) {
            try {
                Mail::to($adminEmail)->send(new ContactMessageReceived($message));
            } catch (\Throwable $e) {
                Log::warning('Failed to send contact notification', ['error' => $e->getMessage()]);
            }
        }

        return redirect()->route('contact')->with('status', 'Thanks! We received your message and will reply soon.');
    }
}
