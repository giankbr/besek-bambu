@props(['photo' => null])

<section id="newsletter" class="bb-section" aria-labelledby="newsletter-title">
  <div class="bb-news">
    <div class="bb-news__media bb-media bb-ph" aria-hidden="true">
      @if ($photo)
        <x-img :src="$photo" alt="" sizes="(max-width: 860px) 100vw, 520px" width="640" height="640" />
      @endif
    </div>

    <div class="bb-news__body">
      <h2 id="newsletter-title">{{ __('Dapat kabar duluan soal produk baru dan harga grosir.') }}</h2>
      <p>{{ __('Kami kirim email sebulan sekali. Isinya produk baru, ide hantaran, dan promo grosir. Bisa berhenti kapan saja.') }}</p>

      @if (session('newsletter_status'))
        <p class="bb-news__flash" role="status">{{ session('newsletter_status') }}</p>
      @endif
      @if ($errors->hasAny(['name', 'email', 'captcha_answer', 'cf-turnstile-response']))
        <p class="bb-news__flash bb-news__flash--error" role="alert">{{ $errors->first('name') ?: ($errors->first('email') ?: ($errors->first('captcha_answer') ?: $errors->first('cf-turnstile-response'))) }}</p>
      @endif

      <form class="bb-news__form" action="{{ route('newsletter.subscribe') }}" method="post">
        @csrf
        <input type="text" name="company" value="" tabindex="-1" autocomplete="off" class="newsletter-honeypot" aria-hidden="true" />
        <label class="bb-news__field">
          <span>{{ __('Nama') }}</span>
          <input type="text" name="name" value="{{ old('name') }}" placeholder="{{ __('Contoh: Siti Rahma') }}" required autocomplete="name" />
        </label>
        <label class="bb-news__field">
          <span>{{ __('Email') }}</span>
          <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autocomplete="email" inputmode="email" />
        </label>
        <x-math-captcha form="newsletter" class="bb-news__field" />
        <x-turnstile />
        <button type="submit" class="bb-btn bb-btn--primary">{{ __('Daftar') }}</button>
      </form>
    </div>
  </div>
</section>
