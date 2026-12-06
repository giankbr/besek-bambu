@props(['size' => 44])
@php($w = (int) round($size * 244 / 168))
<img src="{{ asset('images/logo.svg') }}" alt="{{ store_name() }}" class="bb-logo bb-logo--light" height="{{ $size }}" width="{{ $w }}" decoding="async" />
<img src="{{ asset('images/logo-dark.svg') }}" alt="" aria-hidden="true" class="bb-logo bb-logo--dark" height="{{ $size }}" width="{{ $w }}" decoding="async" />
