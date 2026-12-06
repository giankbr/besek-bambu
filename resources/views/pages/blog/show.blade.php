@extends('layouts.storefront')

@section('title', $post->resolvedMetaTitle())
@section('meta_description', $post->resolvedMetaDescription())
@section('og_type', 'article')
@if ($post->resolvedOgImage())
  @section('meta_image', $post->resolvedOgImage())
@endif

@push('head')
  @if ($post->published_at)
    <meta property="article:published_time" content="{{ $post->published_at->toAtomString() }}" />
  @endif
  @if ($post->updated_at)
    <meta property="article:modified_time" content="{{ $post->updated_at->toAtomString() }}" />
  @endif
  @if ($post->author_name)
    <meta property="article:author" content="{{ $post->author_name }}" />
  @endif
  <meta property="og:image:alt" content="{{ $post->localizedTitle() }}" />

  @php
    $articleSchema = [
      '@context' => 'https://schema.org',
      '@type' => 'Article',
      'headline' => $post->localizedTitle(),
      'description' => $post->resolvedMetaDescription(),
      'inLanguage' => app()->getLocale() === 'en' ? 'en-US' : 'id-ID',
      'datePublished' => optional($post->published_at)->toAtomString(),
      'dateModified' => optional($post->updated_at)->toAtomString(),
      'author' => [
        '@type' => 'Person',
        'name' => $post->author_name ?: store_name(),
        'url' => route('about'),
      ],
      'publisher' => [
        '@type' => 'Organization',
        'name' => store_name(),
        'logo' => store_logo_url() ? [
          '@type' => 'ImageObject',
          'url' => store_logo_url(),
          'width' => 200,
          'height' => 60,
        ] : null,
      ],
      'mainEntityOfPage' => route('blog.show', $post),
      'image' => $post->resolvedOgImage(),
    ];
    $articleSchema = array_filter($articleSchema, fn ($v) => $v !== null && $v !== '');
  @endphp
  <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  <x-navbar />
  <main id="main-content" class="page-main">
    <article class="bb-wrap bb-page bb-article">
      <x-page-head
        :crumbs="[
            ['label' => __('Beranda'), 'url' => route('home')],
            ['label' => __('Blog'), 'url' => route('blog.index')],
            ['label' => $post->localizedTitle()],
        ]"
        :schema="false"
        compact
      />

      <header class="bb-article__head">
        <h1 class="bb-page__title">{{ $post->localizedTitle() }}</h1>
        <p class="bb-article__meta">
          <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->translatedFormat('d F Y') }}</time>
          @if ($post->author_name)
            <span>{{ __('oleh :name', ['name' => $post->author_name]) }}</span>
          @endif
        </p>
        <x-blog-share :title="$post->localizedTitle()" :url="route('blog.show', $post)" />
      </header>

      @if ($post->og_image)
        <div class="bb-article__cover bb-media bb-ph">
          <img src="{{ image_src($post->og_image) }}" alt="" width="1200" height="630" decoding="async" />
        </div>
      @endif

      <div class="bb-article__body blog-article__body">
        {!! $post->localizedBody() !!}
      </div>

      <section class="bb-news bb-cta-panel bb-article__cta" aria-labelledby="article-cta-title">
        <div class="bb-news__media bb-media bb-ph" aria-hidden="true">
          @if ($ctaPhoto ?? null)
            <x-img :src="$ctaPhoto" alt="" sizes="(max-width: 860px) 100vw, 520px" width="640" height="640" />
          @endif
        </div>
        <div class="bb-news__body">
          <h2 id="article-cta-title">{{ __('Siap memilih besek untuk acara Anda?') }}</h2>
          <p>{{ __('Lihat semua ukuran di katalog, atau minta penawaran untuk pesanan grosir dan custom.') }}</p>
          <div class="bb-page__ctas">
            <a href="{{ route('shop.index') }}" class="bb-btn bb-btn--primary">{{ __('Lihat katalog besek') }}</a>
            <a href="{{ route('wholesale') }}" class="bb-btn bb-btn--ghost">{{ __('Pesan grosir / custom') }}</a>
          </div>
        </div>
      </section>

      @if ($related->isNotEmpty())
        <section class="bb-block bb-article__related" aria-labelledby="related-title">
          <h2 id="related-title" class="bb-h2">{{ __('Artikel lainnya') }}</h2>
          <div class="bb-posts bb-posts--compact">
            @foreach ($related as $item)
              <article class="bb-post">
                <div class="bb-post__body">
                  <time class="bb-post__date" datetime="{{ $item->published_at?->toDateString() }}">{{ $item->published_at?->translatedFormat('d F Y') }}</time>
                  <h3 class="bb-post__title"><a href="{{ route('blog.show', $item) }}">{{ $item->localizedTitle() }}</a></h3>
                </div>
              </article>
            @endforeach
          </div>
        </section>
      @endif
    </article>

    <x-site-footer />
  </main>
@endsection
