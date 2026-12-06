@props(['reviews'])

@php
  $shown = collect($reviews)->sortByDesc('is_featured')->values();
@endphp

@if ($shown->isNotEmpty())
  <section class="bb-reviews" aria-labelledby="reviews-heading">
    <div class="bb-reviews__head">
      <h2 id="reviews-heading" class="bb-h2">{{ __('Kata pelanggan') }}</h2>
      <p>{{ __('Pengalaman pembeli yang memakai besek kami untuk acara dan usaha mereka.') }}</p>
      @if ($shown->count() > 3)
        <div class="bb-reviews__nav">
          <button type="button" class="bb-reviews__btn" data-bb-reviews-prev aria-label="{{ __('Ulasan sebelumnya') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m15 6-6 6 6 6" /></svg></button>
          <button type="button" class="bb-reviews__btn" data-bb-reviews-next aria-label="{{ __('Ulasan berikutnya') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg></button>
        </div>
      @endif
    </div>
    <div class="bb-reviews__grid" data-bb-reviews-track tabindex="0" aria-label="{{ __('Daftar ulasan, geser untuk melihat lainnya') }}">
      @foreach ($shown as $review)
        <figure class="bb-review">
          <svg class="bb-review__mark" viewBox="0 0 32 24" aria-hidden="true"><path d="M0 24V14C0 6 4 1.5 12 0l1.5 3.5C9 5 7 8 7 11h6v13H0Zm19 0V14c0-8 4-12.5 12-14l1 3.5C28 5 26 8 26 11h6v13H19Z" fill="currentColor" /></svg>
          <blockquote>{{ __($review->quote) }}</blockquote>
          <figcaption class="bb-review__author">
            <span class="bb-review__avatar" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8.5" r="3.5" /><path d="M5 20c.8-3.6 3.6-5.5 7-5.5s6.2 1.9 7 5.5" /></svg>
            </span>
            <span class="bb-review__who">
              <strong>{{ $review->author_name }}</strong>
              @if (filled($review->author_role))
                <span>{{ __($review->author_role) }}</span>
              @endif
            </span>
          </figcaption>
        </figure>
      @endforeach
    </div>
  </section>

  @once
    @push('scripts')
      <script>
        document.querySelectorAll('.bb-reviews').forEach((section) => {
          const track = section.querySelector('[data-bb-reviews-track]');
          const prev = section.querySelector('[data-bb-reviews-prev]');
          const next = section.querySelector('[data-bb-reviews-next]');
          if (!track || !prev || !next) return;
          const step = () => (track.querySelector('.bb-review')?.offsetWidth || 320) + 20;
          const sync = () => {
            prev.disabled = track.scrollLeft <= 2;
            next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
          };
          prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
          next.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
          track.addEventListener('scroll', sync, { passive: true });
          window.addEventListener('resize', sync);
          sync();
        });
      </script>
    @endpush
  @endonce
@endif
