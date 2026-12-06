@extends('layouts.storefront')

@section('title', meta_title(__('Kontak'), store_name()))
@section('meta_description', __('Hubungi :store untuk pemesanan besek bambu, kebutuhan grosir, custom logo, atau pertanyaan seputar produk dan pengiriman.', ['store' => store_name()]))

@section('content')
  @php
    $waDigits = whatsapp_digits();
    $waUrl = $waDigits ? 'https://wa.me/'.$waDigits.'?text='.rawurlencode(__('Halo, saya mau tanya tentang besek bambu.')) : null;
  @endphp
  <x-navbar />
  <main id="main-content" class="page-main">
    <div class="bb-wrap bb-page">
      <x-page-head
        :crumbs="[
            ['label' => __('Beranda'), 'url' => route('home')],
            ['label' => __('Kontak')],
        ]"
        compact
      />

      <header class="bb-page__header">
        <h1 class="bb-page__title">{{ __('Hubungi kami') }}</h1>
        <p class="bb-page__lead">{{ __('Punya pertanyaan tentang produk, ingin pesan dalam jumlah besar, atau sekadar menyapa? Kami senang mendengar dari Anda.') }}</p>
      </header>

      <div class="bb-contact">
        <section class="bb-contact__form" aria-labelledby="contact-form-title">
          <h2 id="contact-form-title" class="bb-panel__title">{{ __('Kirim pesan') }}</h2>

          @if (session('status'))
            <p class="bb-flash" role="status">{{ session('status') }}</p>
          @endif

          <form method="post" action="{{ route('contact.submit') }}" class="contact-form bb-form">
            @csrf
            {{-- Honeypot: hidden from humans; bots that fill it are dropped server-side. --}}
            <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden" aria-hidden="true">
              <label>Website
                <input type="text" name="website" tabindex="-1" autocomplete="off" />
              </label>
            </div>
            <div class="bb-form__row">
              <label class="bb-field">
                <span>{{ __('Nama') }}</span>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="{{ __('Contoh: Siti Rahma') }}" required autocomplete="name" />
                @error('name')<span class="form-error">{{ $message }}</span>@enderror
              </label>
              <label class="bb-field">
                <span>{{ __('Email') }}</span>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="nama@email.com" required autocomplete="email" />
                @error('email')<span class="form-error">{{ $message }}</span>@enderror
              </label>
            </div>
            <label class="bb-field">
              <span>{{ __('Subjek') }}</span>
              <input type="text" name="subject" value="{{ old('subject', request('subject')) }}" placeholder="{{ __('Contoh: Pesan 200 besek 15×15 untuk hampers') }}" required />
              @error('subject')<span class="form-error">{{ $message }}</span>@enderror
            </label>
            <label class="bb-field">
              <span>{{ __('Pesan') }}</span>
              <textarea name="message" rows="6" required minlength="10" maxlength="5000" placeholder="{{ __('Ceritakan ukuran, jumlah, tanggal butuh, dan kota tujuan pengiriman.') }}">{{ old('message') }}</textarea>
              @error('message')<span class="form-error">{{ $message }}</span>@enderror
            </label>
            @guest
              <x-math-captcha form="contact" class="bb-field">
                @error('captcha_answer')<span class="form-error">{{ $message }}</span>@enderror
              </x-math-captcha>
            @endguest
            <x-turnstile />
            @error('cf-turnstile-response')<span class="form-error">{{ $message }}</span>@enderror
            <button type="submit" class="bb-btn bb-btn--primary">{{ __('Kirim pesan') }}</button>
          </form>
        </section>

        <aside class="bb-contact__side" aria-label="{{ __('Info kontak') }}">
          @if ($waUrl)
            <div class="bb-contact__wa">
              <h2 class="bb-panel__title">{{ __('Butuh jawaban cepat?') }}</h2>
              <p>{{ __('Chat admin kami di WhatsApp. Kami balas di jam kerja.') }}</p>
              <a href="{{ $waUrl }}" class="bb-btn bb-btn--wa" target="_blank" rel="noopener nofollow">{{ __('Chat WhatsApp') }}</a>
            </div>
          @endif
          <x-store-contact-sidebar class="bb-contact__info" />
        </aside>
      </div>
    </div>

    <x-site-footer />
  </main>
@endsection
