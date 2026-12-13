<div class="project-gallery" data-project-gallery>
  @foreach([
    ['logo', 'lcd-round-128.webp', '1.28″ · Logo splash', 'https://learn.adafruit.com/assets/135089', 'Liz Clark / Adafruit'],
    ['status', 'lcd-tft-180.webp', '1.8″ · Device status', 'https://www.adafruit.com/product/358', 'Adafruit'],
    ['ticker', 'lcd-tft-280.webp', '2.8″ · Scrolling startup text', 'https://www.adafruit.com/product/1770', 'Adafruit'],
  ] as [$demo, $photo, $label, $source, $credit])
    <figure class="lcd-slide" data-gallery-slide @unless($loop->first) hidden @endunless>
      <div class="project-media lcd-preview">
        <div class="lcd-photo">
          <img class="lcd-hardware" src="{{ asset('images/portfolio/' . $photo) }}" alt="" width="480" height="360" loading="lazy" decoding="async">
          <div class="lcd-screen lcd-screen-{{ $demo }}">
            @switch($demo)
              @case('logo')
                <img src="{{ asset(config('branding.logo')) }}" alt="NMS logo" width="100" height="100" loading="lazy" decoding="async">
                @break
              @case('status')
                <strong>READY</strong>
                <span>SPI OK</span>
                @break
              @case('ticker')
                <strong>BOOT INFO</strong>
                <div class="lcd-ticker"><span>{{ config('branding.name') }}</span></div>
                @break
            @endswitch
          </div>
        </div>
      </div>
      <figcaption class="lcd-caption">
        <strong>{{ $label }}</strong>
        <a href="{{ $source }}" target="_blank" rel="noopener">Photo by {{ $credit }}</a>
      </figcaption>
    </figure>
  @endforeach
  @include('sections.portfolio-gallery-controls', ['galleryName' => 'LCD', 'slideCount' => 3])
</div>
