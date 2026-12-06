@extends('layouts.storefront')

@php
  $shopTitle = default_shop_meta_title();
  $shopDescription = default_shop_meta_description();
  $shopUrl = route('shop.index');
@endphp
@section('title', $shopTitle)
@section('meta_description', $shopDescription)
@section('canonical', $shopUrl)
@section('schema_graph_extra')
@php
  $itemList = $products->values()->map(function ($product, $index) {
    return [
      '@type' => 'ListItem',
      'position' => $index + 1,
      'url' => route('shop.product', $product),
      'name' => $product->name,
    ];
  })->all();

  $schemaNodes = [
    seo_webpage_node($shopUrl, $shopTitle, $shopDescription, default_og_image_url()),
    [
      '@type' => 'ItemList',
      '@id' => $shopUrl.'#itemlist',
      'name' => __('Katalog Besek Bambu'),
      'numberOfItems' => count($itemList),
      'itemListElement' => $itemList,
    ],
  ];

  if ($searchTerm) {
    $schemaNodes[] = [
      '@type' => 'CollectionPage',
      '@id' => $shopUrl.'#collectionpage',
      'name' => __('Hasil pencarian: :term', ['term' => $searchTerm]),
      'url' => $shopUrl,
      'numberOfItems' => $products->total(),
      'description' => __('Menampilkan :count produk untuk pencarian ":term".', ['count' => $products->total(), 'term' => $searchTerm]),
    ];
  }
@endphp
{!! json_encode($schemaNodes, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
@endsection

@section('content')
  <x-navbar />
  <main id="main-content" class="page-main">
    <section class="bb-wrap bb-shop shop-page">
      <x-page-head
        :crumbs="[
            ['label' => __('Beranda'), 'url' => route('home')],
            ['label' => __('Produk Besek Bambu')],
        ]"
        :schema="false"
        compact
      />

      <div class="bb-shop__top">
        <div>
          <h1 class="section-title shop-title">{{ __('Produk Besek Bambu') }}</h1>
          <p class="bb-shop__lead">{{ __('Jelajahi katalog besek bambu handmade berbagai ukuran') }}. {{ __('Harga grosir otomatis berlaku mulai 25 pcs.') }}</p>
        </div>
        <form method="get" action="{{ route('shop.index') }}" class="bb-shop__sort">
          @foreach (['q' => $searchTerm, 'category' => $activeCategory, 'min_price' => $minPrice ?: null, 'max_price' => $maxPrice ?: null, 'min_rating' => $minRating ?: null] as $key => $value)
            @if (filled($value))
              <input type="hidden" name="{{ $key }}" value="{{ $value }}" />
            @endif
          @endforeach
          <label for="shop-sort">{{ __('Urutkan') }}</label>
          <select id="shop-sort" name="sort" onchange="this.form.submit()">
            <option value="featured" @selected($sort === 'featured')>{{ __('Unggulan') }}</option>
            <option value="newest" @selected($sort === 'newest')>{{ __('Terbaru') }}</option>
            <option value="price-asc" @selected($sort === 'price-asc')>{{ __('Harga: rendah ke tinggi') }}</option>
            <option value="price-desc" @selected($sort === 'price-desc')>{{ __('Harga: tinggi ke rendah') }}</option>
            <option value="rating" @selected($sort === 'rating')>{{ __('Rating tertinggi') }}</option>
          </select>
          <noscript><button type="submit" class="bb-btn bb-btn--ghost bb-btn--sm">{{ __('Terapkan') }}</button></noscript>
        </form>
      </div>

      @if (($categories ?? collect())->isNotEmpty())
        <nav class="bb-chips" aria-label="{{ __('Kategori') }}">
          <a href="{{ route('shop.index', array_filter(['q' => $searchTerm, 'sort' => $sort !== 'featured' ? $sort : null])) }}" @class(['bb-chip', 'is-active' => blank($activeCategory)]) @if (blank($activeCategory)) aria-current="page" @endif>{{ __('Semua') }}</a>
          @foreach ($categories->filter(fn ($c) => $c->products_count > 0 || $activeCategory === $c->slug) as $category)
            <a href="{{ route('shop.index', array_filter(['category' => $category->slug, 'q' => $searchTerm, 'sort' => $sort !== 'featured' ? $sort : null])) }}" @class(['bb-chip', 'is-active' => $activeCategory === $category->slug]) @if ($activeCategory === $category->slug) aria-current="page" @endif>{{ $category->title }}</a>
          @endforeach
        </nav>
      @endif

      <div class="bb-shop__layout">
        <aside class="bb-filters" aria-label="{{ __('Filter') }}">
          <details class="bb-filters__toggle" data-bb-filters open>
            <summary class="bb-btn bb-btn--ghost">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4" /></svg>
              {{ __('Cari & filter') }}
              @if ($searchTerm || $minPrice || $maxPrice || $minRating)
                <span class="bb-cartpill__count">{{ collect([$searchTerm, $minPrice || $maxPrice, $minRating])->filter()->count() }}</span>
              @endif
            </summary>
          <form method="get" action="{{ route('shop.index') }}" class="bb-filters">
            @if (filled($activeCategory))
              <input type="hidden" name="category" value="{{ $activeCategory }}" />
            @endif
            <input type="hidden" name="sort" value="{{ $sort }}" />
            <fieldset>
              <legend><label for="shop-search">{{ __('Cari produk') }}</label></legend>
              <input id="shop-search" type="search" name="q" value="{{ $searchTerm }}" placeholder="{{ __('Cari produk…') }}" />
            </fieldset>
            <fieldset>
              <legend>{{ __('Harga') }}</legend>
              <div class="bb-filters__range">
                <label class="bb-visually-hidden" for="min-price">{{ __('Harga min (Rp)') }}</label>
                <input id="min-price" type="number" name="min_price" value="{{ $minPrice ?: '' }}" min="0" placeholder="{{ __('Min') }}" />
                <span aria-hidden="true">–</span>
                <label class="bb-visually-hidden" for="max-price">{{ __('Harga maks (Rp)') }}</label>
                <input id="max-price" type="number" name="max_price" value="{{ $maxPrice ?: '' }}" min="0" placeholder="{{ __('Maks') }}" />
              </div>
            </fieldset>
            <fieldset>
              <legend><label for="min-rating">{{ __('Rating minimum') }}</label></legend>
              <select id="min-rating" name="min_rating">
                <option value="">{{ __('Semua') }}</option>
                @for ($i = 1; $i <= 5; $i++)
                  <option value="{{ $i }}" @selected($minRating === $i)>{{ str_repeat('★', $i) }} {{ __('ke atas') }}</option>
                @endfor
              </select>
            </fieldset>
            <div class="bb-filters__actions">
              <button type="submit" class="bb-btn bb-btn--dark bb-btn--sm">{{ __('Terapkan filter') }}</button>
              @if ($searchTerm || $minPrice || $maxPrice || $minRating)
                <a class="cart-link-btn" href="{{ route('shop.index', array_filter(['category' => $activeCategory ?: null, 'sort' => $sort !== 'featured' ? $sort : null])) }}">{{ __('Hapus filter') }}</a>
              @endif
            </div>
          </form>
          </details>
          <div class="bb-filters__help">
            <strong>{{ __('Butuh ratusan pcs?') }}</strong>
            <span>{{ __('Konsultasi grosir & custom logo dengan tim kami.') }}</span>
            <a href="{{ route('wholesale') }}">{{ __('Lihat harga grosir') }}</a>
          </div>
        </aside>

        <section class="bb-shop__results" aria-label="{{ __('Produk') }}">
          @if ($searchTerm)
            <p class="bb-shop__count shop-search-notice">
              @if ($products->total() > 0)
                {!! __('Menampilkan :count hasil untuk :term.', ['count' => '<strong>'.$products->total().'</strong>', 'term' => '«<strong>'.e($searchTerm).'</strong>»']) !!}
              @else
                {!! __('Tidak ada hasil untuk :term. Coba kata lain atau', ['term' => '«<strong>'.e($searchTerm).'</strong>»']) !!}
              @endif
              <a href="{{ route('shop.index') }}">{{ __('hapus pencarian') }}</a>.
            </p>
          @else
            <p class="bb-shop__count">{{ __('Menampilkan :count produk', ['count' => $products->total()]) }}</p>
          @endif

          @if ($products->count() === 0)
            <p class="shop-empty sf-empty">{{ __('Tidak ada produk.') }}</p>
          @else
            <div class="bb-grid shop-grid">
              @foreach ($products as $product)
                <x-product-card :product="$product" />
              @endforeach
            </div>

            <div class="pagination-wrap">
              {{ $products->links() }}
            </div>
          @endif
        </section>
      </div>
    </section>

    @if ($products->onFirstPage() && ! $searchTerm && ! $activeCategory && ! $minPrice && ! $maxPrice && ! $minRating)
      <x-catalog-guide />
    @endif

    <x-site-footer />
  </main>
  <script>
    (() => {
      const filters = document.querySelector('[data-bb-filters]');
      if (filters && window.matchMedia('(max-width: 860px)').matches) filters.removeAttribute('open');
    })();
  </script>
@endsection
