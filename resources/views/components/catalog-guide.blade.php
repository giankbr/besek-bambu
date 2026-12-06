@props([
    'category' => null,
])

@php
  use App\Models\Category;
  use Illuminate\Support\Str;

  $location = store_location_area();

  // Size categories carry the size in their slug ("10x10"). Uses per size
  // drive the category intro and its first FAQ answer.
  $sizeUses = [
      7 => __('souvenir tamu, cokelat, permen, atau beberapa kue kering'),
      8 => __('souvenir, kue satuan, atau isian hampers kecil'),
      10 => __('kue satuan, sabun handmade, atau isian hampers kecil'),
      12 => __('snack box, kue kering, madu botol kecil, dan seserahan minimalis'),
      14 => __('hantaran sepasang, aneka jajan pasar, atau buah kecil'),
      15 => __('hantaran sepasang, snack box, dan hampers sedang'),
      16 => __('nasi kotak porsi biasa, hampers berlapis kain, dan parsel kecil'),
      20 => __('hantaran utama, nasi tumpeng mini, dan paket hadiah lengkap'),
  ];

  $sizeNumber = null;
  if ($category && preg_match('/(\d{1,2})\s*[x×]\s*\d{1,2}/u', $category->slug.' '.$category->title, $match)) {
      $sizeNumber = (int) $match[1];
  }
  $sizeLabel = $category?->title;
  $uses = $sizeNumber !== null ? ($sizeUses[$sizeNumber] ?? null) : null;

  if ($category) {
      $heading = __('Tentang besek bambu :size', ['size' => $sizeLabel]);
      $paragraphs = array_filter([
          $uses
              ? __('Besek bambu :size paling sering dipakai untuk :uses. Ukurannya diukur dari sisi dalam, jadi sisakan sekitar 1 cm di tiap sisi saat menghitung isi.', ['size' => $sizeLabel, 'uses' => $uses])
              : __('Besek bambu :size dianyam tangan dan cocok untuk hantaran, hampers, maupun kemasan usaha.', ['size' => $sizeLabel]),
          __('Semua besek dianyam tangan oleh pengrajin di :location dari bambu alami, tanpa pernis atau pewarna. Beli eceran di halaman ini, atau pesan grosir mulai 25 pcs per model.', ['location' => $location]),
      ]);
      $faqs = [
          [
              'q' => __('Besek bambu :size cocok untuk apa?', ['size' => $sizeLabel]),
              'a' => $uses
                  ? Str::ucfirst(__(':uses. Untuk isian makanan, lapisi dulu dengan daun atau kertas nasi.', ['uses' => $uses]))
                  : __('Untuk hantaran, hampers, souvenir, dan kemasan usaha. Untuk isian makanan, lapisi dulu dengan daun atau kertas nasi.'),
          ],
          [
              'q' => __('Kenapa ukuran besek bisa sedikit berbeda?'),
              'a' => __('Besek dianyam tangan, jadi tiap pcs bisa selisih beberapa milimeter. Itu ciri produk handmade, bukan cacat.'),
          ],
          [
              'q' => __('Apakah besek bambu aman untuk makanan?'),
              'a' => __('Ya. Kami tidak memakai pernis, pewarna, atau bahan finishing. Bambu dicuci, dikeringkan, dan dianyam tanpa bahan kimia tambahan.'),
          ],
          [
              'q' => __('Apakah ada harga grosir untuk besek :size?', ['size' => $sizeLabel]),
              'a' => __('Ada. Harga per pcs turun sesuai jumlah, lihat tier harga di halaman produk. Untuk 25 pcs atau lebih per model, minta penawaran lewat halaman grosir.'),
          ],
      ];
  } else {
      $heading = __('Besek bambu anyaman tangan dari :location', ['location' => Str::before($location, ',')]);
      $paragraphs = [
          __('Semua besek di katalog ini dianyam tangan oleh pengrajin di :location dari bambu alami, tanpa pernis atau pewarna. Ukurannya mulai dari 7×7 sampai 20×20 cm, untuk hantaran, hampers, nasi kotak, souvenir, dan kemasan usaha.', ['location' => $location]),
          __('Beli eceran langsung di katalog, atau pesan grosir mulai 25 pcs per model dengan harga per pcs yang turun sesuai jumlah.'),
      ];
      $faqs = [
          [
              'q' => __('Ukuran besek apa yang paling cocok untuk hantaran?'),
              'a' => __('Untuk hantaran sepasang, 14×14 atau 16×16 paling sering dipilih. 12×12 pas untuk snack dan kue kering, sedangkan 20×20 untuk hantaran utama atau parsel.'),
          ],
          [
              'q' => __('Apakah besek bambu aman untuk makanan?'),
              'a' => __('Ya. Kami tidak memakai pernis, pewarna, atau bahan finishing. Bambu dicuci, dikeringkan, dan dianyam tanpa bahan kimia tambahan.'),
          ],
          [
              'q' => __('Berapa minimal pesanan grosir?'),
              'a' => __('Eceran bisa langsung dibeli di katalog. Untuk 25 pcs atau lebih per model, hubungi kami lewat halaman grosir untuk harga khusus.'),
          ],
          [
              'q' => __('Berapa lama pengiriman?'),
              'a' => __('Di Jawa, 2–4 hari kerja. Luar Jawa, 4–7 hari kerja. Ongkir dihitung otomatis saat checkout.'),
          ],
          [
              'q' => __('Kenapa ukuran besek bisa sedikit berbeda?'),
              'a' => __('Besek dianyam tangan, jadi tiap pcs bisa selisih beberapa milimeter. Itu ciri produk handmade, bukan cacat.'),
          ],
          [
              'q' => __('Bisakah besek diberi logo usaha?'),
              'a' => __('Bisa, dengan stiker logo, pita, atau kartu ucapan. Ceritakan kebutuhan Anda lewat halaman grosir.'),
          ],
      ];
  }

  $hasSizeGuide = \App\Models\BlogPost::query()
      ->where('slug', 'ukuran-besek-bambu-lengkap')
      ->where('is_published', true)
      ->exists();

  $sizeLinks = Category::query()
      ->whereHas('products', fn ($q) => $q->where('is_active', true))
      ->when($category, fn ($q) => $q->whereKeyNot($category->getKey()))
      ->orderBy('sort_order')
      ->get(['id', 'title', 'slug']);
@endphp

@push('head')
  <script type="application/ld+json">{!! json_encode(faq_page_schema($faqs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

<section class="bb-wrap bb-guide" aria-labelledby="catalog-guide-title">
  <div class="bb-guide__intro">
    <h2 id="catalog-guide-title" class="bb-h2">{{ $heading }}</h2>
    @foreach ($paragraphs as $paragraph)
      <p>{{ $paragraph }}</p>
    @endforeach
    <p class="bb-guide__links">
      <a href="{{ route('wholesale') }}">{{ __('Harga grosir & custom') }}</a>
      @if ($hasSizeGuide)
        <a href="{{ route('blog.show', 'ukuran-besek-bambu-lengkap') }}">{{ __('Panduan ukuran besek') }}</a>
      @endif
    </p>
    @if ($sizeLinks->isNotEmpty())
      <nav class="bb-guide__sizes" aria-label="{{ $category ? __('Ukuran lainnya') : __('Pilih ukuran') }}">
        <span>{{ $category ? __('Ukuran lainnya') : __('Pilih ukuran') }}</span>
        <div class="bb-chips">
          @foreach ($sizeLinks as $link)
            <a class="bb-chip" href="{{ route('shop.category', $link) }}">{{ $link->title }}</a>
          @endforeach
        </div>
      </nav>
    @endif
  </div>

  <div class="bb-guide__faq">
    <h2 class="bb-h3">{{ __('Pertanyaan umum') }}</h2>
    @foreach ($faqs as $faq)
      <details class="bb-faq">
        <summary>{{ $faq['q'] }}</summary>
        <p>{{ $faq['a'] }}</p>
      </details>
    @endforeach
  </div>
</section>
