@extends('layouts.storefront')

@section('title', meta_title(__('Tentang Pengrajin Besek Bambu'), store_name()))
@section('meta_description', __('Kenali cerita besek bambu handmade dari :location: anyaman tradisi Jawa & Sunda, bambu berkelanjutan, dan kualitas dari pengrajin lokal Indonesia.', ['location' => store_location_area()]))

@section('content')
  @php
    $photos = collect($photos ?? []);
    $standards = [
      ['label' => __('Bahan 100% alami dan mudah terurai'), 'icon' => '<path d="M5 19c0-8 5-13 14-14-1 9-6 14-14 14z" /><path d="M5 19l7-7" />'],
      ['label' => __('Pengemasan aman untuk pengiriman ke seluruh Indonesia'), 'icon' => '<path d="M3 7h11v10H3zM14 10h4l3 3v4h-7" /><circle cx="7" cy="18" r="2" /><circle cx="17" cy="18" r="2" />'],
      ['label' => __('Kualitas anyaman dicek sebelum dikirim ke pelanggan'), 'icon' => '<path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z" /><path d="M8.5 12l2.5 2.5 4.5-5" />'],
    ];
  @endphp
  <x-navbar />
  <main id="main-content" class="page-main">
    <div class="bb-wrap bb-page">
      <x-page-head
        :crumbs="[
            ['label' => __('Beranda'), 'url' => route('home')],
            ['label' => __('Tentang kami')],
        ]"
        compact
      />

      <header class="bb-page__hero">
        <div class="bb-page__intro">
          <h1 class="bb-page__title">{{ __('Besek bambu, dibuat dengan tradisi') }}</h1>
          <p class="bb-page__lead">{{ __('Besek Bambu adalah studio kriya asli Indonesia yang menganyam benda sehari-hari dari bambu yang dipanen secara berkelanjutan. Setiap produk dibuat tangan oleh pengrajin yang keluarganya telah menekuni kerajinan ini turun-temurun.') }}</p>
          <div class="bb-page__ctas">
            <a href="{{ route('shop.index') }}" class="bb-btn bb-btn--primary">{{ __('Lihat katalog') }}</a>
            <a href="{{ route('wholesale') }}" class="bb-btn bb-btn--ghost">{{ __('Pesan grosir') }}</a>
          </div>
        </div>
        <div class="bb-page__photo bb-media bb-ph">
          @if ($photos->get(1))
            <x-img :src="$photos->get(1)" :alt="__('Besek bambu anyaman tangan')" sizes="(max-width: 900px) 100vw, 600px" width="720" height="720" :priority="true" />
          @endif
        </div>
      </header>

      <section class="bb-story">
        <div class="bb-story__photo bb-media bb-ph">
          @if ($photos->get(2))
            <x-img :src="$photos->get(2)" :alt="__('Besek bambu anyaman tangan')" sizes="(max-width: 900px) 100vw, 600px" width="640" height="480" />
          @endif
        </div>
        <div class="bb-story__copy">
          <h2 class="bb-h2">{{ __('Kerajinan kami') }}</h2>
          <p>{{ __('Bambu hanya dipanen setelah matang minimal tiga tahun. Kami bekerja sama dengan petani koperasi yang menanam ulang setiap selesai panen. Bilah bambu dibelah, dikeringkan, dan dianyam dengan tangan, tanpa mesin, tanpa bahan kimia, tanpa jalan pintas.') }}</p>
        </div>
      </section>

      <section class="bb-story bb-story--flip">
        <div class="bb-story__photo bb-media bb-ph">
          @if ($photos->get(3))
            <x-img :src="$photos->get(3)" :alt="__('Besek bambu anyaman tangan')" sizes="(max-width: 900px) 100vw, 600px" width="640" height="480" />
          @endif
        </div>
        <div class="bb-story__copy">
          <h2 class="bb-h2">{{ __('Mengapa bambu') }}</h2>
          <p>{{ __('Bambu tumbuh kembali dalam hitungan bulan, bukan dekade. Tidak butuh pupuk, hampir tanpa air, dan menyerap lebih banyak CO₂ daripada kebanyakan kayu keras. Saat sebuah besek akhirnya kembali ke tanah, ia tidak meninggalkan jejak.') }}</p>
        </div>
      </section>

      <section class="bb-block" aria-labelledby="standards-title">
        <h2 id="standards-title" class="bb-h2">{{ __('Standar kami') }}</h2>
        <ul class="bb-tiles bb-tiles--3">
          @foreach ($standards as $standard)
            <li class="bb-tile">
              <span class="bb-value__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $standard['icon'] !!}</svg></span>
              <span>{{ $standard['label'] }}</span>
            </li>
          @endforeach
        </ul>
      </section>

      <section class="bb-news bb-cta-panel" aria-labelledby="about-cta-title">
        <div class="bb-news__media bb-media bb-ph" aria-hidden="true">
          @if ($photos->get(0))
            <x-img :src="$photos->get(0)" :alt="__('Besek bambu anyaman tangan')" sizes="(max-width: 900px) 100vw, 600px" width="640" height="640" />
          @endif
        </div>
        <div class="bb-news__body">
          <h2 id="about-cta-title">{{ __('Mampir atau hubungi kami.') }}</h2>
          <p>{{ __('Kami senang membantu memilih besek yang pas untuk acara atau usaha Anda.') }}</p>
          <div class="bb-page__ctas">
            <a href="{{ route('contact') }}" class="bb-btn bb-btn--primary">{{ __('Hubungi kami') }}</a>
            <a href="{{ route('shop.index') }}" class="bb-btn bb-btn--ghost">{{ __('Lihat katalog') }}</a>
          </div>
          <x-store-contact-sidebar class="bb-cta-panel__contact" />
        </div>
      </section>
    </div>

    <x-site-footer />
  </main>
@endsection
