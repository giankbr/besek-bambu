@php
  $brandLogo = store_logo_url();
  $brandName = store_name();
  $navTagline = \Illuminate\Support\Str::limit(
    (string) (setting('store_tagline') ?: __('Besek bambu handmade untuk Hantaran, hampers & kemasan.')),
    90,
  );
  $isHome = request()->routeIs('home');
  $isShop = request()->routeIs('shop.*');
  $isGallery = request()->routeIs('gallery');
  $isAbout = request()->routeIs('about');
  $isContact = request()->routeIs('contact');
  $isWholesale = request()->routeIs('wholesale');
  $isBlog = request()->routeIs('blog.*');
  $isAccountArea = request()->routeIs(
    'account.*',
    'profile.*',
    'appearance.*',
    'security.*',
    'login',
    'register',
    'password.request',
    'password.reset',
    'password.confirm',
    'verification.notice',
    'two-factor.*',
  );
  $isCartFlow = request()->routeIs('cart.*', 'checkout.*', 'payment.pay');
  $cartCount = app(\App\Services\CartService::class)->count();
  $locales = ['id' => 'Indonesia', 'en' => 'English'];
  $activeLocale = app()->getLocale();

  $mobileNavLinks = [
    ['route' => 'shop.index', 'label' => __('nav.shop'), 'active' => $isShop],
    ['route' => 'wholesale', 'label' => __('Grosir'), 'active' => $isWholesale],
    ['route' => 'blog.index', 'label' => __('Blog'), 'active' => $isBlog],
    ['route' => 'gallery', 'label' => __('nav.gallery'), 'active' => $isGallery],
    ['route' => 'about', 'label' => __('nav.about'), 'active' => $isAbout],
    ['route' => 'contact', 'label' => __('nav.contact'), 'active' => $isContact],
  ];

  $brandWords = array_values(array_filter(preg_split('/\s+/', trim($brandName)) ?: []));
  $brandLineCount = count($brandWords);
  $brandLineSplit = $brandLineCount > 1 ? max(1, (int) floor($brandLineCount / 2)) : $brandLineCount;
  $brandLineOne = \Illuminate\Support\Str::lower(implode(' ', array_slice($brandWords, 0, $brandLineSplit)));
  $brandLineTwo = $brandLineCount > 1
      ? \Illuminate\Support\Str::lower(implode(' ', array_slice($brandWords, $brandLineSplit)))
      : null;
@endphp

<div class="bb-promo">
  <span class="bb-promo__long">{{ __('Pesan mulai 25 pcs, harga per pcs makin murah.') }}</span>
  <span class="bb-promo__short">{{ __('Grosir mulai 25 pcs.') }}</span>
  <a href="{{ route('wholesale') }}">{{ __('Lihat harga grosir') }}</a>
</div>

<header class="site-header bb-header">
  <div class="bb-wrap">
    <nav class="navbar bb-header__bar" aria-label="{{ __('Navigasi utama') }}">
      <button
        type="button"
        class="nav-mobile__btn bb-iconbtn"
        data-nav-mobile-toggle
        aria-expanded="false"
        aria-controls="nav-mobile-panel"
        aria-label="{{ __('Menu') }}"
      >
        <span class="nav-mobile__icon nav-mobile__icon--menu" aria-hidden="true"><x-icons.menu /></span>
        <span class="nav-mobile__icon nav-mobile__icon--close" aria-hidden="true"><x-icons.close /></span>
      </button>

      <a
        class="bb-brand @if ($isHome) is-active @endif"
        href="{{ route('home') }}"
        aria-label="{{ $brandName }}"
        @if ($isHome) aria-current="page" @endif
      >
  <x-brand-logo :size="44" />
      </a>

      <ul class="bb-nav">
        @foreach ($mobileNavLinks as $link)
          <li>
            <a
              href="{{ route($link['route']) }}"
              class="@if ($link['active']) is-active @endif"
              @if ($link['active']) aria-current="page" @endif
            >{{ $link['label'] }}</a>
          </li>
        @endforeach
      </ul>

      <div class="bb-actions">
        <a href="{{ route('shop.index') }}#shop-search" class="bb-iconbtn bb-iconbtn--search" aria-label="{{ __('Cari produk') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
        </a>
        @auth
          <a
            href="{{ route('account.index') }}"
            class="bb-iconbtn @if ($isAccountArea) is-active @endif"
            aria-label="{{ __('nav.account') }}"
            rel="nofollow"
            @if ($isAccountArea) aria-current="page" @endif
          ><x-icons.user /></a>
        @else
          <a
            href="{{ route('login') }}"
            class="bb-iconbtn @if ($isAccountArea) is-active @endif"
            aria-label="{{ __('nav.login_register') }}"
            rel="nofollow"
            @if ($isAccountArea) aria-current="page" @endif
          ><x-icons.user /></a>
        @endauth
        <x-theme-toggle />
        <details class="nav-lang" data-nav-lang>
          <summary class="nav-lang__toggle" aria-label="{{ __('nav.language') }}">
            <span class="nav-lang__current">{{ strtoupper($activeLocale) }}</span>
            <svg class="nav-lang__caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
          </summary>
          <div class="nav-lang__menu" role="menu">
            @foreach ($locales as $code => $label)
              <a
                href="{{ route('locale.switch', $code) }}" rel="nofollow" hreflang="{{ $code }}"
                class="nav-lang__item @if ($activeLocale === $code) is-active @endif"
                role="menuitem"
                @if ($activeLocale === $code) aria-current="true" @endif
              >
                <span class="nav-lang__dot" aria-hidden="true"></span>
                {{ $label }}
              </a>
            @endforeach
          </div>
        </details>
        <a
          href="{{ route('cart.show') }}"
          class="bb-cartpill @if ($isCartFlow) is-active @endif"
          aria-label="{{ __('nav.cart') }} ({{ $cartCount }})"
          rel="nofollow"
          @if ($isCartFlow) aria-current="page" @endif
        >
          <x-icons.cart />
          <span class="bb-cartpill__label">{{ __('nav.cart') }}</span><span class="bb-cartpill__count">{{ $cartCount }}</span>
        </a>
      </div>
    </nav>
  </div>
</header>

<div
  class="nav-mobile__backdrop"
  data-nav-mobile-backdrop
  hidden
  aria-hidden="true"
></div>

<div
  id="nav-mobile-panel"
  class="nav-mobile__panel bb-mnav"
  data-nav-mobile-panel
  role="dialog"
  aria-modal="true"
  aria-label="{{ __('Menu') }}"
  hidden
>
  <div class="bb-mnav__head">
    <a href="{{ route('home') }}" class="bb-mnav__brand" aria-label="{{ $brandName }}" @if ($isHome) aria-current="page" @endif>
      <x-brand-logo :size="40" />
    </a>
    <button
      type="button"
      class="bb-mnav__close"
      data-nav-mobile-toggle
      aria-expanded="false"
      aria-controls="nav-mobile-panel"
      aria-label="{{ __('nav.close_menu') }}"
    >
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
    </button>
  </div>

  <nav class="bb-mnav__nav" aria-label="{{ __('Navigasi utama') }}">
    <ul>
      <li>
        <a href="{{ route('home') }}" @class(['is-active' => $isHome]) @if ($isHome) aria-current="page" @endif>
          {{ __('Beranda') }}
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
        </a>
      </li>
      @foreach ($mobileNavLinks as $link)
        <li>
          <a href="{{ route($link['route']) }}" @class(['is-active' => $link['active']]) @if ($link['active']) aria-current="page" @endif>
            {{ $link['label'] }}
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
          </a>
        </li>
      @endforeach
    </ul>
  </nav>

  <div class="bb-mnav__quick">
    @auth
      <a href="{{ route('account.index') }}" class="bb-mnav__tile" rel="nofollow">
        <x-icons.user />
        <span>{{ __('nav.account') }}</span>
      </a>
    @else
      <a href="{{ route('login') }}" class="bb-mnav__tile" rel="nofollow">
        <x-icons.user />
        <span>{{ __('Masuk') }}</span>
      </a>
    @endauth
    <a href="{{ route('cart.show') }}" class="bb-mnav__tile" rel="nofollow">
      <x-icons.cart />
      <span>{{ __('nav.cart') }}</span>
      <span class="bb-cartpill__count">{{ $cartCount }}</span>
    </a>
  </div>

  <div class="bb-mnav__bottom">
    <a href="{{ route('shop.index') }}" class="bb-btn bb-btn--primary bb-btn--block">{{ __('Belanja sekarang') }}</a>
    <div class="bb-mnav__prefs">
      <div class="bb-mnav__lang" role="group" aria-label="{{ __('nav.language') }}">
        @foreach ($locales as $code => $label)
          <a href="{{ route('locale.switch', $code) }}" rel="nofollow" hreflang="{{ $code }}" @class(['is-active' => $activeLocale === $code]) @if ($activeLocale === $code) aria-current="true" @endif>{{ strtoupper($code) }}</a>
        @endforeach
      </div>
      <x-theme-toggle class="bb-mnav__theme" />
    </div>
  </div>
</div>
