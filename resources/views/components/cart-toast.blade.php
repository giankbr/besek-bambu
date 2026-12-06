@if ($added = session('cart_added'))
  <div class="bb-toast" role="status" data-bb-toast>
    <span class="bb-toast__icon" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l4.5 4.5L19 7" /></svg>
    </span>
    <p class="bb-toast__text">
      <strong>{{ $added['name'] ?? '' }}</strong>
      <span>{{ __('masuk keranjang (:qty pcs)', ['qty' => $added['quantity'] ?? 1]) }}</span>
    </p>
    <a href="{{ route('cart.show') }}" class="bb-btn bb-btn--primary bb-btn--sm" rel="nofollow">{{ __('Lihat keranjang') }}</a>
    <button type="button" class="bb-toast__close" data-bb-toast-close aria-label="{{ __('Tutup') }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
    </button>
  </div>
  <script>
    (() => {
      const toast = document.querySelector('[data-bb-toast]');
      if (!toast) return;
      const hide = () => toast.classList.add('is-hidden');
      toast.querySelector('[data-bb-toast-close]').addEventListener('click', hide);
      let timer = setTimeout(hide, 6000);
      toast.addEventListener('mouseenter', () => clearTimeout(timer));
      toast.addEventListener('focusin', () => clearTimeout(timer));
    })();
  </script>
@endif
