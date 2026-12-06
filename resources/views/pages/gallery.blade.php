@extends('layouts.storefront')

@section('title', meta_title(__('Galeri Inspirasi Besek Bambu — Hantaran & Hampers'), store_name()))
@section('meta_description', __('Inspirasi penggunaan besek bambu handmade: hampers, seserahan pernikahan, dekorasi acara, dan kemasan produk brand lokal ramah lingkungan.'))

@section('content')
  <x-navbar />
  <main id="main-content" class="page-main">
    <div class="bb-wrap bb-page">
      <x-page-head
        :crumbs="[
            ['label' => __('Beranda'), 'url' => route('home')],
            ['label' => __('Galeri')],
        ]"
        compact
      />

      <header class="bb-page__header">
        <h1 class="bb-page__title">{{ __('Galeri') }}</h1>
        <p class="bb-page__lead">{{ __('Suasana, drop, dan momen yang menampilkan produk bambu buatan tangan kami.') }}</p>
      </header>

      @if ($items->isEmpty())
        <div class="bb-empty">
          <h2>{{ __('Belum ada item galeri.') }}</h2>
          <p>{{ __('Sementara itu, lihat produk kami di katalog.') }}</p>
          <a href="{{ route('shop.index') }}" class="bb-btn bb-btn--primary">{{ __('Lihat katalog') }}</a>
        </div>
      @else
        <ul class="bb-gallery">
          @foreach ($items as $item)
            <li class="bb-gallery__item">
              <figure>
                <div class="bb-gallery__img bb-media bb-ph">
                  @if (filled($item->image_url))
                    <img src="{{ image_src($item->image_url) }}" alt="{{ $item->title }}" width="600" height="600" loading="{{ $loop->index < 6 ? 'eager' : 'lazy' }}" decoding="async" />
                  @endif
                </div>
                <figcaption>
                  <strong>{{ $item->title }}</strong>
                  @if ($item->subtitle)<span>{{ $item->subtitle }}</span>@endif
                </figcaption>
              </figure>
            </li>
          @endforeach
        </ul>
      @endif
    </div>

    <x-site-footer />
  </main>
@endsection
