@props(['product', 'badge' => null])

@php
  $isSaved = config('features.wishlist') && auth()->check()
    ? $product->isInWishlistOf(auth()->id())
    : false;
  $canQuickAdd = $product->stock > 0 && ! $product->hasVariants();
  $meta = $product->category?->title;
  if (($product->min_order_quantity ?? 1) > 1) {
    $meta = trim(($meta ? $meta.', ' : '').__('Min. :qty pcs', ['qty' => $product->min_order_quantity]));
  }
@endphp

<article class="bb-pcard" id="product-{{ $product->id }}">
  <a class="bb-pcard__img bb-media bb-ph" href="{{ route('shop.product', $product) }}" tabindex="-1" aria-hidden="true">
    @if ($product->image_url)
      <x-img :src="$product->image_url" :alt="$product->name" sizes="(max-width: 560px) 50vw, (max-width: 1024px) 33vw, 300px" :display="400" width="400" height="400" />
    @else
      <span aria-hidden="true">{{ $product->icon }}</span>
    @endif
  </a>
  @if ($badge)
    <span class="bb-pcard__badge">{{ $badge }}</span>
  @elseif ($product->stock <= 0)
    <span class="bb-pcard__badge">{{ __('Habis') }}</span>
  @endif

  <div class="bb-pcard__body">
    <a class="bb-pcard__name" href="{{ route('shop.product', $product) }}">{{ $product->name }}</a>
    @if ($meta)
      <span class="bb-pcard__meta">{{ $meta }}</span>
    @endif
  </div>

  <div class="bb-pcard__foot">
    <span class="bb-pcard__price">{{ idr($product->price) }}</span>
    @if ($canQuickAdd)
      <form method="post" action="{{ route('cart.add') }}">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" name="quantity" value="{{ $product->min_order_quantity ?? 1 }}">
        <input type="hidden" name="stay" value="1">
        <button type="submit" class="bb-btn bb-btn--ghost bb-pcard__add">{{ __('Tambah') }}</button>
      </form>
    @elseif ($product->stock > 0)
      <a href="{{ route('shop.product', $product) }}" class="bb-btn bb-btn--ghost bb-pcard__add">{{ __('Pilih') }}</a>
    @else
      <span class="bb-pcard__soldout">{{ __('Habis') }}</span>
    @endif
  </div>

  @if (config('features.wishlist'))
    @auth
      <form
        method="post"
        action="{{ route('wishlist.toggle', $product) }}"
        class="bb-pcard__wish"
        @if ($isSaved)
          data-confirm="{{ __('Produk ini akan dihapus dari wishlist Anda. Lanjutkan?') }}"
          data-confirm-title="{{ __('Hapus dari wishlist?') }}"
          data-confirm-ok="{{ __('Ya, hapus') }}"
        @endif
      >
        @csrf
        <button
          type="submit"
          @class(['bb-pcard__wishbtn', 'bb-pcard__wishbtn--on' => $isSaved])
          aria-label="{{ $isSaved ? __('Hapus dari wishlist') : __('Tambah ke wishlist') }}"
          aria-pressed="{{ $isSaved ? 'true' : 'false' }}"
        >{{ $isSaved ? '♥' : '♡' }}</button>
      </form>
    @else
      <a
        href="{{ route('login') }}"
        class="bb-pcard__wish bb-pcard__wishbtn"
        aria-label="{{ __('Masuk untuk simpan ke wishlist') }}"
      >♡</a>
    @endauth
  @endif
</article>
