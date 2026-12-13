<section class="band band-muted" id="home-services" aria-labelledby="home-services-title">
  <div class="shell">
    <div class="section-heading heading-with-link">
      <div>
        <p class="eyebrow">What we do</p>
        <h2 id="home-services-title">Our Premium Services</h2>
        <p class="section-lead">Embedded systems consulting and development for industrial clients and product teams, from firmware and PCB design through Linux integration and troubleshooting.</p>
      </div>
      <a href="{{ route('services') }}" class="text-link">View all services <x-landing-icon name="arrow-right" /></a>
    </div>
    <div class="home-service-grid">
      @foreach($engineeringServices as $service)
        <article class="home-service-card">
          <span class="icon-tile"><x-landing-icon :name="$service['icon']" /></span>
          <h3>{{ $service['title'] }}</h3>
          <p>{{ $service['description'] }}</p>
          <a href="{{ route('services') }}#{{ $service['id'] }}" class="text-link">Learn more <x-landing-icon name="arrow-right" /></a>
        </article>
      @endforeach
    </div>
  </div>
</section>