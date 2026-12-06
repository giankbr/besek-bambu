@props(['categories' => collect()])

@php
  // Only show categories that actually have products (empty ones are thin pages).
  $categories = collect($categories)->filter(fn ($c) => ! isset($c->products_count) || $c->products_count > 0)->values();
@endphp

@if (collect($categories)->isNotEmpty())
  <section class="bb-cats" aria-label="{{ __('Kategori') }}">
    @foreach ($categories as $category)
      <a class="bb-cat" href="{{ route('shop.category', $category) }}">
        <span class="bb-cat__img bb-media bb-ph">
          @php($catImage = $category->cover_image ?? $category->image_url)
          @if (filled($catImage))
            <x-img :src="$catImage" :alt="__('Besek bambu :size', ['size' => $category->title])" sizes="(max-width: 560px) 50vw, 300px" :display="400" width="400" height="300" />
          @endif
        </span>
        <span class="bb-cat__row">
          <span class="bb-cat__name">{{ $category->title }}</span>
          @if (($category->products_count ?? 0) > 0)
            <span class="bb-cat__note">{{ __(':count produk', ['count' => $category->products_count]) }}</span>
          @endif
        </span>
      </a>
    @endforeach
  </section>
@endif
