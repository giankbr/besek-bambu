@extends('layouts.storefront')

@php
  $homeTitle = trim((string) setting('seo_home_meta_title', ''));
  $homeDescription = trim((string) setting('seo_home_meta_description', ''));
  $resolvedHomeTitle = $homeTitle !== '' ? $homeTitle : default_home_meta_title();
  $resolvedHomeDescription = $homeDescription !== '' ? $homeDescription : default_meta_description();
@endphp
@section('title', $resolvedHomeTitle)
@section('meta_description', $resolvedHomeDescription)
@section('schema_graph_extra')
@php
  $schemaGraphExtra = [
    seo_webpage_node(url('/'), $resolvedHomeTitle, $resolvedHomeDescription, default_og_image_url()),
  ];

  foreach ($products as $product) {
    $schemaGraphExtra[] = seo_product_schema_node($product);
  }
@endphp
{!! json_encode($schemaGraphExtra, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
@endsection

@section('content')
  <x-navbar />
  <main id="main-content" class="page-main">
    <div class="bb-wrap">
      <x-hero :gallery-items="$galleryItems" :products="$products" />
      <x-categories-section :categories="$categories ?? collect()" />
      <x-products-section :products="$products->take(8)" />
    </div>
    <x-story-band />
    <div class="bb-wrap">
      <x-reviews-section :reviews="$reviews" />
      <x-newsletter :photo="optional($products->firstWhere('image_url', '!=', null))->image_url" />
    </div>
    <x-site-footer />
  </main>
@endsection
