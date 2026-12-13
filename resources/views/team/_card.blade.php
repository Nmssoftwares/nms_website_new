@php
  $directory = $directory ?? false;
  $featured = $featured ?? false;
  $initials = collect(explode(' ', $m->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->join('');
@endphp
<article @class(['kt-card', 'is-featured' => $featured])>
  <div class="kt-photo">
    @if($m->photo_path)
      <img src="{{ $m->photoUrl() }}" alt="" loading="lazy" decoding="async">
    @else
      <div class="kt-initials" aria-hidden="true">{{ mb_strtoupper($initials) }}</div>
    @endif
    @include('team._social', ['m' => $m])
  </div>
  <div class="kt-body">
    @if($directory)
      <h4>{{ $m->name }}</h4>
      <p class="kt-role">{{ $m->role }}</p>
      @if($m->bio)
        <p class="kt-bio">{{ $m->bio }}</p>
      @endif
    @else
      <h3>{{ $m->name }}</h3>
      <div class="kt-role">({{ $m->role }})</div>
    @endif
  </div>
</article>
