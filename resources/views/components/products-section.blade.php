@props(['products'])

<section class="bb-section" aria-labelledby="home-products-title">
  <div class="bb-section__head">
    <h2 id="home-products-title" class="bb-h2">{{ __('Paling sering dipesan') }}</h2>
    <a href="{{ route('shop.index') }}" class="bb-link-under">{{ __('Lihat semua produk') }}</a>
  </div>

  <div class="bb-grid">
    @foreach ($products as $product)
      <x-product-card :product="$product" :badge="$loop->first ? __('Terlaris') : null" />
    @endforeach
  </div>
</section>
