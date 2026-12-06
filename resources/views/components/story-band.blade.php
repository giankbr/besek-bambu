@php
  $values = [
    [
      'title' => __('Dianyam tangan'),
      'body' => __('Setiap besek dikerjakan pengrajin dengan teknik anyaman tradisi Jawa dan Sunda.'),
      'icon' => '<path d="M4 8h16M4 12h16M4 16h16" /><path d="M8 4v16M12 4v16M16 4v16" opacity=".55" /><rect x="3" y="3" width="18" height="18" rx="3" />',
    ],
    [
      'title' => __('Aman & alami'),
      'body' => __('Bambu pilihan tanpa pelapis plastik. Aman untuk makanan dan bisa terurai di tanah.'),
      'icon' => '<path d="M5 19c0-8 5-13 14-14-1 9-6 14-14 14z" /><path d="M5 19l7-7" />',
    ],
    [
      'title' => __('Siap untuk usaha'),
      'body' => __('Harga grosir bertingkat mulai 25 pcs, plus opsi sablon logo untuk brand Anda.'),
      'icon' => '<path d="M4 9l1.5-5h13L20 9" /><path d="M4 9h16v2a2.5 2.5 0 0 1-4 2 2.5 2.5 0 0 1-4 0 2.5 2.5 0 0 1-4 0 2.5 2.5 0 0 1-4-2z" /><path d="M5 13v7h14v-7M10 20v-4h4v4" />',
    ],
  ];
@endphp

<section class="bb-values" aria-labelledby="values-title">
  <div class="bb-wrap">
    <h2 id="values-title" class="bb-h2 bb-values__title">{{ __('Kenapa pilih besek kami') }}</h2>
    <div class="bb-values__grid">
      @foreach ($values as $value)
        <div class="bb-value">
          <span class="bb-value__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $value['icon'] !!}</svg>
          </span>
          <h3>{{ $value['title'] }}</h3>
          <p>{{ $value['body'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
