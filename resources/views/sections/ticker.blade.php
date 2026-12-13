@php
  $tickerItems = $tickerItems ?? [
    'Embedded Firmware', 'PCB Design', 'Embedded Linux', 'Industrial IoT', 'Custom Software',
    'Web Development', 'Mobile Apps', 'Cloud & DevOps', 'AI & Machine Learning', 'Robotics & Automation',
  ];
@endphp
<section class="ticker {{ $tickerClass ?? '' }}" aria-label="Our areas of expertise">
  <div class="ticker-track">
    @foreach([false, true] as $isCopy)
      <ul class="ticker-set" @if($isCopy) aria-hidden="true" @endif>
        @foreach($tickerItems as $item)
          <li>
            <svg class="ticker-star" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3v18M3 12h18M5.6 5.6l12.8 12.8M18.4 5.6 5.6 18.4"/></svg>
            {{ $item }}
          </li>
        @endforeach
      </ul>
    @endforeach
  </div>
</section>