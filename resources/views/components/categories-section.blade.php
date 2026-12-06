@props(['categories' => collect()])

@if (collect($categories)->isNotEmpty())
  <section class="bb-cats" aria-label="{{ __('Kategori') }}">
    @foreach ($categories as $category)
      <a class="bb-cat" href="{{ route('shop.category', $category) }}">
        <span class="bb-cat__img bb-media bb-ph">
          @if (filled($category->image_url))
            <img src="{{ image_src($category->image_url) }}" alt="" width="400" height="300" loading="lazy" decoding="async" />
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
