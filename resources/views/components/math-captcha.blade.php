@props(['form'])

@if (\App\Support\MathCaptcha::enabled())
  @php($captcha = \App\Support\MathCaptcha::issue($form))
  <label {{ $attributes->merge(['class' => 'bb-captcha']) }}>
    <span>{{ $captcha['question'] }}</span>
    <input type="text" name="captcha_answer" inputmode="numeric" pattern="[0-9]*" maxlength="3" required autocomplete="off" placeholder="{{ __('Tulis angka') }}" />
    <input type="hidden" name="captcha_token" value="{{ $captcha['token'] }}" />
    {{ $slot }}
  </label>
@endif
