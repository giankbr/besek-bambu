@props(['galleryItems' => collect(), 'products' => collect()])

@php
  $heroPhotos = collect($galleryItems)
    ->filter(fn ($item) => filled($item->image_url ?? null))
    ->map(fn ($item) => ['src' => $item->image_url, 'alt' => $item->title])
    ->concat(collect($products)->filter(fn ($p) => filled($p->image_url ?? null))->map(fn ($p) => ['src' => $p->image_url, 'alt' => $p->name]))
    ->unique('src')
    ->take(3)
    ->values();
  $heroAlts = [__('Tumpukan besek bambu'), __('Detail anyaman bambu'), __('Besek berisi hantaran')];
@endphp

<section class="bb-hero">
  <div class="bb-hero__copy">
    <h1 class="bb-hero__title">{{ __('Besek bambu, dianyam tangan.') }}</h1>
    <p class="bb-hero__lead">{{ __('Untuk hantaran, hampers, dan nasi kotak. Dianyam dari bambu pilihan, aman untuk makanan, dan bisa terurai.') }}</p>
    <div class="bb-hero__ctas">
      <a href="{{ route('shop.index') }}" class="bb-btn bb-btn--primary">
        {{ __('Belanja sekarang') }}
      </a>
      <a href="{{ route('wholesale') }}" class="bb-btn bb-btn--ghost">{{ __('Pesan grosir') }}</a>
    </div>
    <ul class="bb-hero__ticks">
      @foreach ([__('Aman untuk makanan'), __('Bisa pakai stiker logo'), __('Kirim ke seluruh Indonesia')] as $tick)
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12l4 4L19 6" /></svg>
          {{ $tick }}
        </li>
      @endforeach
    </ul>
  </div>

  <div class="bb-hero__media" aria-hidden="{{ $heroPhotos->isEmpty() ? 'true' : 'false' }}">
    @for ($i = 0; $i < 3; $i++)
      <div class="bb-media bb-ph">
        @if ($photo = $heroPhotos->get($i))
          <x-img
            :src="$photo['src']"
            :alt="$photo['alt'] ?: $heroAlts[$i]"
            :sizes="$i === 0 ? '(max-width: 900px) 50vw, 300px' : '(max-width: 900px) 50vw, 300px'"
            :display="$i === 0 ? 800 : 400"
            :width="$i === 0 ? 600 : 400"
            :height="$i === 0 ? 800 : 400"
            :priority="$i === 0"
          />
        @endif
      </div>
    @endfor
  </div>
</section>
