@extends('layouts.storefront')

@section('title', meta_title(__('Keranjang'), store_name()))
@section('meta_robots', 'noindex,follow')

@section('content')
  <x-navbar />
  <main id="main-content" class="page-main">
    <div class="bb-wrap bb-page bb-cart">
      <x-page-head
        :crumbs="[
            ['label' => __('Beranda'), 'url' => route('home')],
            ['label' => __('Keranjang')],
        ]"
        compact
      />

      <div class="bb-cart__head">
        <h1 class="bb-page__title">{{ __('Keranjang') }}</h1>
        <ol class="bb-progress" aria-label="{{ __('Langkah belanja') }}">
          <li class="is-current" aria-current="step"><span>1</span><b>{{ __('Keranjang') }}</b></li>
          <li><span>2</span><b>{{ __('Pengiriman') }}</b></li>
          <li><span>3</span><b>{{ __('Pembayaran') }}</b></li>
        </ol>
      </div>

      @if (session('status'))
        <p class="bb-flash" role="status">{{ session('status') }}</p>
      @endif

      @if ($items->isEmpty())
        <div class="bb-empty">
          <span class="bb-value__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 8h14l-1.2 11.2a2 2 0 0 1-2 1.8H8.2a2 2 0 0 1-2-1.8z" /><path d="M9 8V6a3 3 0 0 1 6 0v2" /></svg></span>
          <h2>{{ __('Keranjang Anda masih kosong') }}</h2>
          <p>{{ __('Pilih besek dari katalog, lalu kembali ke sini untuk checkout.') }}</p>
          <div class="bb-page__ctas">
            <a class="bb-btn bb-btn--primary" href="{{ route('shop.index') }}">{{ __('Lihat produk') }}</a>
            <a class="bb-btn bb-btn--ghost" href="{{ route('wholesale') }}">{{ __('Pesan grosir') }}</a>
          </div>
        </div>
      @else
        <div class="bb-cart__grid">
          <section class="bb-cart__items" aria-label="{{ __('Produk di keranjang') }}">
            <ul class="bb-lines">
              @foreach ($items as $item)
                @php
                  $itemStockCap = $item->variant ? (int) $item->variant->stock : (int) $item->product->stock;
                  $itemMoq = max(1, (int) ($item->product->min_order_quantity ?? 1));
                  $qtyMax = max($itemMoq, $itemStockCap);
                  $canDecrease = $item->quantity > $itemMoq;
                  $canIncrease = $item->quantity < $qtyMax;
                @endphp
                <li class="bb-line">
                  <a class="bb-line__media bb-media bb-ph" href="{{ route('shop.product', $item->product) }}" tabindex="-1" aria-hidden="true">
                    @if ($item->product->image_url)
                      <img src="{{ image_src($item->product->image_url) }}" alt="" loading="lazy" decoding="async" width="112" height="112" />
                    @endif
                  </a>

                  <div class="bb-line__info">
                    <a class="bb-line__name" href="{{ route('shop.product', $item->product) }}">{{ $item->product->name }}</a>
                    @if ($item->variant_label)
                      <span class="bb-line__meta">{{ __('Ukuran:') }} {{ $item->variant_label }}</span>
                    @endif
                    <span class="bb-line__meta">
                      {{ idr($item->unit_price) }} {{ __('/ item') }}
                      @if (! empty($item->tier_applied) && $item->base_price > $item->unit_price)
                        <span class="bb-line__save">{{ __('Hemat') }} {{ round((1 - $item->unit_price / $item->base_price) * 100) }}%</span>
                      @endif
                    </span>
                    @if ($itemMoq > 1)
                      <span class="bb-line__meta">{{ __('Min. :qty pcs', ['qty' => $itemMoq]) }}</span>
                    @endif
                  </div>

                  <form method="post" action="{{ route('cart.update', $item->key) }}" class="bb-line__qty">
                    @csrf
                    @method('PATCH')
                    <div class="bb-stepper" role="group" aria-label="{{ __('Jumlah') }}: {{ $item->product->name }}">
                      <button type="submit" name="quantity" value="{{ $item->quantity - 1 }}" @disabled(! $canDecrease) aria-label="{{ __('Kurangi jumlah') }}">−</button>
                      <span aria-live="polite">{{ $item->quantity }}</span>
                      <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" @disabled(! $canIncrease) aria-label="{{ __('Tambah jumlah') }}">+</button>
                    </div>
                  </form>

                  <div class="bb-line__end">
                    <strong class="bb-line__total">{{ idr($item->line_total) }}</strong>
                    <form
                      method="post"
                      action="{{ route('cart.destroy', $item->key) }}"
                      data-confirm="{{ __('Produk ini akan dihapus dari keranjang Anda. Lanjutkan?') }}"
                      data-confirm-title="{{ __('Hapus produk dari keranjang?') }}"
                      data-confirm-ok="{{ __('Ya, hapus') }}"
                    >
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="bb-line__remove">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3" /></svg>
                        {{ __('Hapus') }}
                      </button>
                    </form>
                  </div>
                </li>
              @endforeach
            </ul>
            <a class="bb-link-under bb-cart__continue" href="{{ route('shop.index') }}">{{ __('Lanjut belanja') }}</a>
          </section>

          <aside class="bb-summary" aria-labelledby="summary-title">
            <h2 id="summary-title" class="bb-summary__title">{{ __('Ringkasan') }}</h2>
            <div class="bb-summary__row">
              <span>{{ __('Subtotal') }}</span>
              <strong>{{ idr($subtotal) }}</strong>
            </div>

            @if ($coupon)
              <div class="bb-summary__row bb-summary__row--discount">
                <span>{{ __('Diskon') }} ({{ $coupon->code }})</span>
                <strong>− {{ idr($discount) }}</strong>
              </div>
              <form
                method="post"
                action="{{ route('cart.coupon.remove') }}"
                data-confirm="{{ __('Kode promo akan dihapus dari keranjang. Lanjutkan?') }}"
                data-confirm-title="{{ __('Hapus kupon?') }}"
                data-confirm-ok="{{ __('Ya, hapus') }}"
              >
                @csrf
                @method('DELETE')
                <button type="submit" class="bb-text-btn">{{ __('Hapus kupon') }}</button>
              </form>
            @else
              <form method="post" action="{{ route('cart.coupon.apply') }}" class="bb-coupon">
                @csrf
                <label for="coupon-code">{{ __('Kode promo') }}</label>
                <div class="bb-coupon__row">
                  <input id="coupon-code" type="text" name="code" placeholder="{{ __('Masukkan kode') }}" maxlength="64" />
                  <button type="submit" class="bb-btn bb-btn--ghost">{{ __('Terapkan') }}</button>
                </div>
                @error('code')<span class="form-error">{{ $message }}</span>@enderror
              </form>
            @endif

            @if ($tax > 0)
              <div class="bb-summary__row">
                <span>{{ $taxInclusive ? __('Termasuk pajak').' ('.rtrim(rtrim(number_format($taxRate, 2), '0'), '.').'%)' : __('Pajak').' ('.rtrim(rtrim(number_format($taxRate, 2), '0'), '.').'%)' }}</span>
                <strong>{{ $taxInclusive ? idr($tax) : '+ '.idr($tax) }}</strong>
              </div>
            @endif

            <div class="bb-summary__row bb-summary__row--muted">
              <span>{{ __('Pengiriman') }}</span>
              <span>{{ __('Dihitung saat checkout') }}</span>
            </div>
            <div class="bb-summary__total">
              <span>{{ __('Total') }}</span>
              <strong>{{ idr($preTotal) }}</strong>
            </div>
            <a class="bb-btn bb-btn--primary bb-btn--block" href="{{ route('checkout.show') }}">{{ __('Lanjut ke checkout') }}</a>
            <p class="bb-summary__note">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="2" /><path d="M8 10V7a4 4 0 0 1 8 0v3" /></svg>
              {{ __('Pembayaran aman lewat transfer bank, e-wallet, atau QRIS.') }}
            </p>
          </aside>
        </div>
      @endif
    </div>

    <x-site-footer />
  </main>
@endsection
