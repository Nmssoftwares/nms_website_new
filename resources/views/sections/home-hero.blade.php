<section class="landing-hero" aria-labelledby="hero-title">
  <div class="hero-backgrounds" aria-hidden="true">
    <span class="hero-background-robotics"></span>
    <span class="hero-background-camera"></span>
    <span class="hero-background-gateway"></span>
  </div>
  <div class="shell hero-layout">
    <div class="hero-copy">
      <p class="hero-b-tag">Web · Mobile · AI · Embedded</p>
      <h1 id="hero-title">Transforming Ideas <span>Into Digital Reality</span></h1>
      <p class="hero-lead">We develop embedded firmware and software, integrate hardware, and build custom web and mobile applications. We also use data science and AI to turn survey data into reports and insights.</p>
      <div class="actions hero-actions">
        <a href="{{ route('contact') }}" class="button button-primary">Start a project <x-landing-icon name="arrow-right" /></a>
        <a href="{{ route('services') }}" class="button button-outline">View our services</a>
        <a href="{{ route('portfolio') }}" class="text-link">See our work <x-landing-icon name="arrow-right" /></a>
      </div>
    </div>
  </div>
  <a href="#home-about" class="hero-scroll" aria-label="Scroll to the next section"><span></span></a>
  <button type="button" class="hero-motion-toggle" data-hero-motion
    aria-label="Pause background animation" title="Pause background animation" hidden>
    <x-landing-icon name="pause" class="hero-pause-icon" />
    <x-landing-icon name="play" class="hero-play-icon" />
  </button>
</section>