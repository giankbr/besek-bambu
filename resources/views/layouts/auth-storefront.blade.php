<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
  @include('partials.theme-init')
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)" />
  <meta name="theme-color" content="#09090b" media="(prefers-color-scheme: dark)" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />

  <title>
    @hasSection('title')
      @yield('title')
    @else
      {{ store_name() }}
    @endif
  </title>

  @include('partials.favicon')

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  />

  @vite(['resources/css/storefront.css', 'resources/js/storefront.js'])
</head>
<body class="storefront-body auth-storefront-page">
  <div class="bb-auth">
    <header class="bb-wrap bb-auth__top">
      <a href="{{ route('home') }}" class="bb-brand" aria-label="{{ store_name() }}">
        <x-brand-logo :size="44" />
      </a>
      <div class="auth-theme-bar"><x-theme-toggle /></div>
    </header>
    <main id="main-content" class="page-main bb-wrap bb-auth__grid">
      @php
        $authPhoto = \App\Models\Product::query()
            ->where('is_active', true)
            ->whereNotNull('image_url')
            ->where('image_url', '!=', '')
            ->orderBy('sort_order')
            ->value('image_url');
      @endphp
      <div class="bb-auth__aside bb-media bb-ph">
        @if ($authPhoto)
          <x-img :src="$authPhoto" alt="" sizes="(max-width: 900px) 0px, 50vw" width="720" height="900" :priority="true" />
        @endif
        <p>{{ __('Simpan wishlist, lacak pesanan, pesan ulang dalam sekali klik.') }}</p>
      </div>
      <div class="bb-auth__main">
        @if (request()->routeIs('login', 'register'))
          <nav class="bb-auth__tabs" aria-label="{{ __('Masuk atau daftar') }}">
            <a href="{{ route('login') }}" @class(['is-active' => request()->routeIs('login')]) @if (request()->routeIs('login')) aria-current="page" @endif>{{ __('Masuk') }}</a>
            <a href="{{ route('register') }}" @class(['is-active' => request()->routeIs('register')]) @if (request()->routeIs('register')) aria-current="page" @endif>{{ __('Daftar') }}</a>
          </nav>
        @endif
        <div class="auth-storefront-card">
          @yield('auth')
        </div>
      </div>
    </main>
  </div>
  <x-floating-whatsapp />
</body>
</html>
