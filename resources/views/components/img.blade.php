@props([
  'src' => null,
  'alt' => '',
  'sizes' => '(max-width: 640px) 100vw, 50vw',
  'width' => null,
  'height' => null,
  'priority' => false,
  'display' => 800,
])

@php
  $responsiveSrc = \App\Support\ResponsiveImage::src($src, (int) $display);
  $responsiveSet = \App\Support\ResponsiveImage::srcset($src);
@endphp

@if ($responsiveSrc)
  <img
    src="{{ $responsiveSrc }}"
    @if ($responsiveSet) srcset="{{ $responsiveSet }}" sizes="{{ $sizes }}" @endif
    alt="{{ $alt }}"
    @if ($width) width="{{ $width }}" @endif
    @if ($height) height="{{ $height }}" @endif
    @if ($priority) fetchpriority="high" loading="eager" @else loading="lazy" @endif
    decoding="async"
    {{ $attributes }}
  />
@endif
