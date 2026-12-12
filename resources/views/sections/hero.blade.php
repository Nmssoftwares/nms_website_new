<section class="landing-hero" aria-labelledby="hero-title">
  <div class="shell hero-layout">
    <div class="hero-copy">
      <p class="eyebrow">Software Engineering, Data Science &amp; AI</p>
      <h1 id="hero-title">Transforming Ideas <span>Into Digital Reality</span></h1>
      <p class="hero-lead">We turn survey data into clear reports and actionable insights with data science and AI. We also build custom software, web applications, and mobile apps.</p>
      <div class="actions hero-actions">
        <a href="#contact" class="button button-primary">Start a project <x-landing-icon name="arrow-right" /></a>
        <a href="#services" class="button button-outline">View our services</a>
        <a href="#portfolio" class="text-link">See our work <x-landing-icon name="arrow-right" /></a>
      </div>
    </div>
    <div class="hero-proof">
      <div class="proof-card">
        <p>Company at a glance</p>
        <dl>
          @foreach([
            ['calendar', '2024', 'Established'],
            ['layers', '15+', 'Projects Delivered'],
            ['users', '20+', 'Happy Clients'],
            ['globe', '5+', 'Global Partnerships'],
          ] as [$icon, $value, $label])
            <div>
              <span class="icon-tile" aria-hidden="true"><x-landing-icon :name="$icon" /></span>
              <dt>{{ $label }}</dt>
              <dd>{{ $value }}</dd>
            </div>
          @endforeach
        </dl>
      </div>
    </div>
  </div>
</section>
