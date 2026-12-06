@extends('layouts.storefront')

@section('title', seo_category_meta_title($category))
@section('meta_description', seo_category_meta_description($category))
@if ($products->total() === 0)
  @section('meta_robots', 'noindex,follow')
@endif
@section('canonical', route('shop.category', $category))

@push('head')
  @php
    $categoryItemList = $products->values()->map(function ($product, $index) {
      return [
        '@type' => 'ListItem',
        'position' => $index + 1,
        'url' => route('shop.product', $product),
        'name' => $product->name,
      ];
    })->all();

    $categoryItemListSchema = [
      '@context' => 'https://schema.org',
      '@type' => 'ItemList',
      'name' => 'Kategori '.$category->title,
      'numberOfItems' => count($categoryItemList),
      'itemListElement' => $categoryItemList,
    ];
  @endphp
  <script type="application/ld+json">{!! json_encode($categoryItemListSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  <x-navbar />
  <main id="main-content" class="page-main">
    <section class="bb-wrap">
      <x-page-head
        :crumbs="[
            ['label' => __('Beranda'), 'url' => route('home')],
            ['label' => __('Produk Besek Bambu'), 'url' => route('shop.index')],
            ['label' => $category->title],
        ]"
        :schema="false"
        compact
      />
      <div class="bb-shop__top">
        <div>
          <h1 class="section-title">{{ \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($category->title), 'besek') ? $category->title : __('Besek bambu :size', ['size' => $category->title]) }}</h1>
          <p class="bb-shop__lead">{{ $products->total() }} {{ __('produk') }}</p>
        </div>
      </div>
    </section>

    <section class="bb-wrap bb-shop">
      @if ($products->count() === 0)
        <p class="shop-empty sf-empty">{{ __('Belum ada produk di kategori ini.') }}</p>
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

    @if ($products->total() > 0 && $products->onFirstPage())
      <x-catalog-guide :category="$category" />
    @endif

    <x-site-footer />
  </main>
@endsection
