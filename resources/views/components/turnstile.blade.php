@if (\App\Rules\Turnstile::enabled())
  <div class="bb-turnstile">
    <div
      class="cf-turnstile"
      data-sitekey="{{ config('services.turnstile.site_key') }}"
      data-language="{{ app()->getLocale() === 'en' ? 'en' : 'id' }}"
      data-theme="light"
      data-size="flexible"
    ></div>
    @error('cf-turnstile-response')
      <span class="form-error" role="alert">{{ $message }}</span>
    @enderror
  </div>
  @once
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  @endonce
@endif
