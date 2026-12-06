@extends('layouts.storefront')

@section('title', meta_title(__('Grosir & Custom Besek Bambu'), store_name()))
@section('meta_description', __('Pesan besek bambu grosir mulai 25 pcs, custom logo & ukuran untuk UMKM, toko oleh-oleh, hampers, dan acara. Pengrajin di :location, kirim seluruh Indonesia.', ['location' => store_location_area()]))

@section('content')
  @php
    $photos = collect($photos ?? []);
    $waDigits = whatsapp_digits();
    $waUrl = $waDigits ? 'https://wa.me/'.$waDigits.'?text='.rawurlencode(__('Halo, saya mau tanya pesanan grosir besek bambu.')) : null;
    $quoteUrl = route('contact').'?subject='.urlencode(__('Pertanyaan grosir / custom besek bambu'));
    $steps = [
      ['title' => __('Pilih model & jumlah'), 'body' => __('Lihat katalog, tentukan ukuran dan jumlah. Pesanan grosir mulai 25 buah per model.')],
      ['title' => __('Konsultasi custom'), 'body' => __('Ceritakan kebutuhan Anda: ukuran khusus, stiker logo, atau pita. Konsultasi gratis sebelum produksi.')],
      ['title' => __('Produksi & kirim'), 'body' => __('Produksi 2 sampai 7 hari per item, tergantung ukuran dan jumlah. Lalu kami kirim ke seluruh Indonesia.')],
    ];
    $audiences = [
      ['label' => __('UMKM kuliner & F&B yang ingin kemasan premium'), 'icon' => '<path d="M4 11h16a8 8 0 0 1-16 0z" /><path d="M8 7c0-1.5 1-2 1-3M12 7c0-1.5 1-2 1-3M16 7c0-1.5 1-2 1-3" />'],
      ['label' => __('Penyelenggara hampers & parcel hari raya'), 'icon' => '<rect x="3" y="8" width="18" height="13" rx="2" /><path d="M12 8v13M3 12h18M12 8c-2-4-6-4-6-1.5S10 8 12 8zm0 0c2-4 6-4 6-1.5S14 8 12 8z" />'],
      ['label' => __('Wedding planner & seserahan pernikahan'), 'icon' => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z" />'],
      ['label' => __('Corporate gifting & merchandise ramah lingkungan'), 'icon' => '<rect x="3" y="7" width="18" height="13" rx="2" /><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18" />'],
    ];
  @endphp
  <x-navbar />
  <main id="main-content" class="page-main">
    <div class="bb-wrap bb-page">
      <x-page-head
        :crumbs="[
            ['label' => __('Beranda'), 'url' => route('home')],
            ['label' => __('Grosir & Custom')],
        ]"
        compact
      />

      <header class="bb-page__hero">
        <div class="bb-page__intro">
          <h1 class="bb-page__title">{{ __('Grosir & custom besek bambu') }}</h1>
          <p class="bb-page__lead">{{ __('Butuh besek bambu dalam jumlah banyak untuk hampers brand, seserahan, parcel Lebaran, atau kemasan produk UMKM? Kami siap melayani pesanan grosir dan custom langsung dari pengrajin di :location.', ['location' => store_location_area()]) }}</p>
          <div class="bb-page__ctas">
            <a href="{{ $quoteUrl }}" class="bb-btn bb-btn--primary">{{ __('Minta penawaran') }}</a>
            @if ($waUrl)
              <a href="{{ $waUrl }}" class="bb-btn bb-btn--wa" target="_blank" rel="noopener nofollow">{{ __('Chat WhatsApp') }}</a>
            @endif
            <a href="{{ route('shop.index') }}" class="bb-btn bb-btn--ghost">{{ __('Lihat katalog') }}</a>
          </div>
          <dl class="bb-facts">
            <div><dt>{{ __('Minimal pesan') }}</dt><dd>{{ __('25 pcs per model') }}</dd></div>
            <div><dt>{{ __('Produksi') }}</dt><dd>{{ __('2 sampai 7 hari') }}</dd></div>
            <div><dt>{{ __('Pengiriman') }}</dt><dd>{{ __('Seluruh Indonesia') }}</dd></div>
          </dl>
        </div>
        <div class="bb-page__photo bb-media bb-ph">
          @if ($photos->first())
            <img src="{{ image_src($photos->first()) }}" alt="{{ __('Besek bambu untuk pesanan grosir') }}" width="720" height="720" fetchpriority="high" decoding="async" />
          @endif
        </div>
      </header>

      <section class="bb-block" aria-labelledby="steps-title">
        <h2 id="steps-title" class="bb-h2">{{ __('Cara pesan grosir') }}</h2>
        <ol class="bb-steps">
          @foreach ($steps as $step)
            <li class="bb-step">
              <span class="bb-step__num" aria-hidden="true">{{ $loop->iteration }}</span>
              <h3>{{ $step['title'] }}</h3>
              <p>{{ $step['body'] }}</p>
            </li>
          @endforeach
        </ol>
      </section>

      <section class="bb-block bb-duo">
        <div class="bb-panel">
          <span class="bb-value__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h18v13H3z" /><path d="M3 7l3-4h12l3 4M9 11h6" /></svg></span>
          <h2 class="bb-panel__title">{{ __('Pesanan grosir') }}</h2>
          <p>{{ __('Minimal pesanan grosir mulai 25 buah per model. Harga unit menyesuaikan volume: semakin banyak, semakin hemat. Cocok untuk toko oleh-oleh, event organizer, catering, dan brand yang rutin butuh kemasan ramah lingkungan.') }}</p>
          <ul class="bb-checks">
            <li>{{ __('Harga tier otomatis di katalog untuk pembelian volume') }}</li>
            <li>{{ __('Produksi 2 sampai 7 hari per item, tergantung ukuran dan jumlah') }}</li>
            <li>{{ __('Pengiriman aman ke seluruh Indonesia') }}</li>
          </ul>
        </div>
        <div class="bb-panel">
          <span class="bb-value__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l2.5 5 5.5.8-4 3.9.9 5.5L12 15.6 7.1 18.2l.9-5.5-4-3.9 5.5-.8z" /></svg></span>
          <h2 class="bb-panel__title">{{ __('Custom logo & ukuran') }}</h2>
          <p>{{ __('Ingin besek dengan logo brand, pita khusus, atau ukuran di luar katalog? Tim kami bisa diskusikan kebutuhan Anda, mulai dari mockup sederhana hingga pesanan khusus untuk pernikahan atau acara korporat.') }}</p>
          <ul class="bb-checks">
            <li>{{ __('Ukuran custom sesuai brief') }}</li>
            <li>{{ __('Branding: stiker logo, pita, atau hiasan tambahan') }}</li>
            <li>{{ __('Konsultasi gratis sebelum produksi') }}</li>
          </ul>
        </div>
      </section>

      <section class="bb-block" aria-labelledby="audience-title">
        <h2 id="audience-title" class="bb-h2">{{ __('Siapa yang cocok') }}</h2>
        <ul class="bb-tiles">
          @foreach ($audiences as $audience)
            <li class="bb-tile">
              <span class="bb-value__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $audience['icon'] !!}</svg></span>
              <span>{{ $audience['label'] }}</span>
            </li>
          @endforeach
        </ul>
      </section>

      <section class="bb-news bb-cta-panel" aria-labelledby="cta-title">
        <div class="bb-news__media bb-media bb-ph" aria-hidden="true">
          @if ($photos->get(1) ?? $photos->first())
            <img src="{{ image_src($photos->get(1) ?? $photos->first()) }}" alt="" width="640" height="640" loading="lazy" decoding="async" />
          @endif
        </div>
        <div class="bb-news__body">
          <h2 id="cta-title">{{ __('Ceritakan kebutuhan Anda, kami kirim penawarannya.') }}</h2>
          <p>{{ __('Sebutkan model, jumlah, dan tanggal butuh. Kami balas di jam kerja.') }}</p>
          <div class="bb-page__ctas">
            <a href="{{ $quoteUrl }}" class="bb-btn bb-btn--primary">{{ __('Minta penawaran') }}</a>
            @if ($waUrl)
              <a href="{{ $waUrl }}" class="bb-btn bb-btn--wa" target="_blank" rel="noopener nofollow">{{ __('Chat WhatsApp') }}</a>
            @endif
          </div>
          <x-store-contact-sidebar class="bb-cta-panel__contact" />
        </div>
      </section>
    </div>

    <x-site-footer />
  </main>
@endsection
