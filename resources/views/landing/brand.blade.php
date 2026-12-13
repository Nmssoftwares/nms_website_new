@php
  $isDefaultLogo = $landingLogo === asset(config('branding.logo'));
  $lockup = ($variant ?? 'dark') === 'white' ? 'nms-logo-full-white.png' : 'nms-logo-full.png';
@endphp
<a href="{{ route('home') }}" class="wordmark{{ $isDefaultLogo ? ' wordmark-lockup' : '' }}" aria-label="{{ config('branding.name') }} home">
  @if($isDefaultLogo)
    <img class="wordmark-lockup-img" src="{{ asset('images/logos/'.$lockup) }}" alt="" width="1397" height="266">
  @else
    <img src="{{ $landingLogo }}" alt="" width="44" height="44">
    <span class="wordmark-name">{{ config('branding.name') }}</span>
  @endif
</a>