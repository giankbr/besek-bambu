@extends('layouts.storefront')

@php
  $blogTitle = meta_title(__('Tips & Panduan Besek Bambu'), store_name());
  $blogDescription = __('Artikel tentang besek bambu: panduan ukuran seserahan, ide isi hantaran, perawatan anyaman, dan tips kemasan ramah lingkungan untuk UMKM.');
@endphp
@section('title', $blogTitle)
@section('meta_description', $blogDescription)

@section('content')
  @php
    $fallbackPhotos = \App\Models\Product::query()->where('is_active', true)->whereNotNull('image_url')->where('image_url', '!=', '')->orderBy('sort_order')->limit(6)->pluck('image_url')->values();
    $coverFor = fn ($post, $i) => $post->og_image ?: $fallbackPhotos->get($i % max(1, $fallbackPhotos->count()));
  @endphp
  <x-navbar />
  <main id="main-content" class="page-main">
    <div class="bb-wrap bb-page">
      <x-page-head
        :crumbs="[
            ['label' => __('Beranda'), 'url' => route('home')],
            ['label' => __('Blog')],
        ]"
        compact
      />

      <header class="bb-page__header">
        <h1 class="bb-page__title">{{ __('Panduan & inspirasi besek') }}</h1>
        <p class="bb-page__lead">{{ __('Tips memilih ukuran, ide hantaran, dan cara merawat besek bambu.') }}</p>
      </header>

      @if ($posts->count() === 0)
        <div class="bb-empty">
          <h2>{{ __('Belum ada artikel.') }}</h2>
          <p>{{ __('Kembali lagi nanti untuk tips dan inspirasi terbaru.') }}</p>
        </div>
      @else
        <div class="bb-posts">
          @foreach ($posts as $post)
            @php $cover = $coverFor($post, $loop->index); @endphp
            <article @class(['bb-post', 'bb-post--lead' => $loop->first && $posts->currentPage() === 1])>
              <a href="{{ route('blog.show', $post) }}" class="bb-post__img bb-media bb-ph" tabindex="-1" aria-hidden="true">
                @if ($cover)
                  <x-img :src="$cover" :alt="$post->localizedTitle()" sizes="(max-width: 900px) 100vw, 640px" width="640" height="400" :priority="$loop->first" />
                @endif
              </a>
              <div class="bb-post__body">
                <time class="bb-post__date" datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->translatedFormat('d F Y') }}</time>
                <h2 class="bb-post__title"><a href="{{ route('blog.show', $post) }}">{{ $post->localizedTitle() }}</a></h2>
                <p class="bb-post__excerpt">{{ $post->localizedExcerpt() ?: \Illuminate\Support\Str::limit(strip_tags($post->localizedBody()), 140) }}</p>
              </div>
            </article>
          @endforeach
        </div>

        <div class="pagination-wrap">
          {{ $posts->links() }}
        </div>
      @endif
    </div>

    <x-site-footer />
  </main>
@endsection
