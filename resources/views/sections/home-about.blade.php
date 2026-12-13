<section class="band" id="home-about" aria-labelledby="home-about-title">
  <div class="shell home-about">
    <div class="home-about-copy">
      <p class="eyebrow">About Us</p>
      <h2 id="home-about-title">Who We Are</h2>
      <p class="section-lead">{{ config('branding.name') }} helps businesses build software, modernize systems, and turn survey data into reports they can act on.</p>
      <p>Our designers, engineers, and data specialists can own delivery from discovery through launch or work alongside your in-house team.</p>
      <ul class="check-list about-list">
        @foreach(['Custom Software Development', 'Websites & Web Applications', 'AI, Machine Learning & Data Science', 'End-to-End Digital Transformation'] as $capability)
          <li><x-landing-icon name="check" />{{ $capability }}</li>
        @endforeach
      </ul>
      <div class="actions">
        <a href="{{ route('about') }}" class="button button-primary">More about us <x-landing-icon name="arrow-right" /></a>
        <a href="{{ route('contact') }}" class="text-link">Talk to our team <x-landing-icon name="arrow-right" /></a>
      </div>
    </div>

    <div class="about-visual">
      <figure class="av-photo av-main">
        <img src="{{ asset('images/backgrounds/robotics-cell-navy.webp') }}" alt="Robotic arm working in an automation cell" width="1774" height="887" loading="lazy" decoding="async">
        <figcaption>Robotics cell</figcaption>
      </figure>
      <figure class="av-photo av-gate">
        <img src="{{ asset('images/industrial-gateway-hero.webp') }}" alt="Industrial gateway mounted on a DIN rail" width="1774" height="887" loading="lazy" decoding="async">
        <figcaption>Industrial gateway</figcaption>
      </figure>
      <figure class="av-photo av-disp">
        <img src="{{ asset('images/backgrounds/embedded-displays-neutral.webp') }}" alt="Embedded display modules on a development board" width="1774" height="887" loading="lazy" decoding="async">
        <figcaption>Embedded displays</figcaption>
      </figure>

      <div class="av-ai">
        <div class="av-ai-head"><span>AI vision, live</span><b>98% accuracy</b></div>
        <div class="av-ai-img">
          <img src="{{ asset('images/embedded-camera-hero.webp') }}" alt="Camera module on an embedded board being analysed by AI" width="1774" height="887" loading="lazy" decoding="async">
          <span class="av-box av-box-1"><i>Camera 98%</i></span>
          <span class="av-box av-box-2"><i>Board 96%</i></span>
          <span class="av-scan"></span>
        </div>
        <div class="av-ai-foot"><span>Inference 24 ms</span><span>2 objects</span></div>
      </div>

      <div class="av-badge">
        <strong>15+</strong>
        <span>Projects<br>delivered</span>
      </div>
    </div>
  </div>
</section>