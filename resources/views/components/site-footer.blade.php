@php
  $brandName = store_name();
  $tagline = setting('store_tagline') ?: __('Besek bambu handmade untuk Hantaran, hampers & kemasan.');
  $socials = store_socials();
  $socialLabels = [
    'instagram' => 'Instagram',
    'facebook' => 'Facebook',
    'tiktok' => 'TikTok',
    'whatsapp' => 'WhatsApp',
  ];
  $activeLocale = app()->getLocale();
@endphp
<footer class="site-footer bb-footer">
  <div class="bb-wrap">
    <div class="bb-footer__top">
      <div class="bb-footer__brand">
        <a href="{{ route('home') }}" class="bb-footer__logo" aria-label="{{ $brandName }}">
          <x-brand-logo :size="72" />
        </a>
        <p>{{ $tagline }}</p>
        <a href="{{ route('wholesale') }}" class="bb-btn bb-btn--dark bb-btn--sm">{{ __('Pesan grosir') }}</a>
      </div>
      <nav class="bb-footer__col" aria-label="{{ __('Belanja') }}">
        <strong>{{ __('Belanja') }}</strong>
        <a href="{{ route('shop.index') }}">{{ __('Semua produk') }}</a>
        <a href="{{ route('wholesale') }}">{{ __('Grosir & Custom') }}</a>
        <a href="{{ route('account.orders') }}" rel="nofollow">{{ __('Pesanan saya') }}</a>
      </nav>
      <nav class="bb-footer__col" aria-label="{{ __('Info') }}">
        <strong>{{ __('Info') }}</strong>
        <a href="{{ route('about') }}">{{ __('nav.about') }}</a>
        <a href="{{ route('blog.index') }}">{{ __('Blog') }}</a>
        <a href="{{ route('gallery') }}">{{ __('nav.gallery') }}</a>
        <a href="{{ route('faq') }}">{{ __('FAQ') }}</a>
        <a href="{{ route('contact') }}">{{ __('nav.contact') }}</a>
      </nav>
      @if (count($socials) > 0)
        <nav class="bb-footer__col" aria-label="{{ __('Media sosial') }}">
          <strong>{{ __('Ikuti kami') }}</strong>
          @foreach ($socials as $key => $url)
            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer{{ str_contains($url, 'wa.me') ? ' nofollow' : '' }}">{{ $socialLabels[$key] ?? ucfirst($key) }}</a>
          @endforeach
        </nav>
      @endif
    </div>
    <div class="bb-footer__bottom">
      <span>© {{ date('Y') }} {{ $brandName }}</span>
      <nav aria-label="{{ __('Legal') }}">
        <a href="{{ route('privacy') }}">{{ __('Kebijakan Privasi') }}</a>
        <a href="{{ route('terms') }}">{{ __('Syarat & Ketentuan') }}</a>
        <a href="{{ localized_url($activeLocale === 'en' ? 'id' : 'en') }}">{{ $activeLocale === 'en' ? 'Bahasa Indonesia' : 'English' }}</a>
      </nav>
    </div>
  </div>
</footer>
