<section class="band band-muted light-section" id="services" aria-labelledby="services-title">
  <img class="light-section-photo" src="{{ asset('images/backgrounds/embedded-services-daylight.webp') }}" alt="" width="1774" height="887" loading="lazy" decoding="async">
  <div class="shell">
    <div class="section-heading">
      <h2 id="services-title">Our Premium Services</h2>
      <p class="section-lead">Embedded systems consulting and development for industrial clients and product teams, from firmware and PCB design through board bring-up, Linux integration, and troubleshooting.</p>
    </div>

    <div class="service-grid">
      @foreach($engineeringServices as $service)
        <article class="content-card service-card" id="{{ $service['id'] }}">
          <div class="service-card-heading">
            <span class="icon-tile"><x-landing-icon :name="$service['icon']" /></span>
            <h3 id="{{ $service['id'] }}-title">{{ $service['title'] }}</h3>
          </div>
          <p>{{ $service['description'] }}</p>
          <ul class="check-list">
            @foreach($service['highlights'] as $highlight)
              <li><x-landing-icon name="check" />{{ $highlight }}</li>
            @endforeach
          </ul>
          <details class="service-details">
            <summary class="text-link" aria-labelledby="{{ $service['id'] }}-details-label {{ $service['id'] }}-title">
              <span id="{{ $service['id'] }}-details-label">View Details</span>
              <x-landing-icon name="chevron-right" />
            </summary>
            <div class="service-details-body">
              @foreach($service['details'] as $title => $description)
                <div>
                  <h4>{{ $title }}</h4>
                  <p>{{ $description }}</p>
                </div>
              @endforeach
            </div>
          </details>
          <a href="{{ route('contact', ['service' => $service['title']]) }}#contact-form" class="text-link service-inquiry" data-service-interest="{{ $service['title'] }}" aria-label="Discuss {{ $service['title'] }}">
            Discuss your project <x-landing-icon name="arrow-right" />
          </a>
        </article>
      @endforeach
    </div>

    <section class="service-subsection technology-section" aria-labelledby="technologies-title">
      <img class="technology-backdrop" src="{{ asset('images/backgrounds/embedded-displays-neutral.webp') }}" alt="" width="1774" height="887" loading="lazy" decoding="async">
      <div class="section-heading">
        <h3 id="technologies-title">Technologies &amp; Platforms</h3>
      </div>
      <dl class="technology-grid">
        @foreach([
          'Processors & controllers' => 'STM32 microcontrollers, STM32MP13, NXP i.MX93, NXP i.MX8',
          'Embedded software' => 'Embedded C/C++, bare-metal firmware, RTOS, embedded Linux, Yocto Project, Linux Device Tree and drivers',
          'Interfaces & protocols' => 'I2C, SPI, UART, USB, Ethernet, RMII/RGMII, Modbus RTU/TCP, Zigbee, OCPP 1.6J, OCPP 2.0',
          'Applications' => 'Industrial IoT gateways, POS devices, smart metering, CMOS cameras, image processing, EV charging, BLDC motors, industrial automation and robotics',
        ] as $label => $technologies)
          <div class="content-card technology-item" data-detail-motion>
            <dt>{{ $label }}</dt>
            <dd>{{ $technologies }}</dd>
          </div>
        @endforeach
      </dl>
    </section>

    <section class="service-subsection software-section light-section" aria-labelledby="software-services-title">
      <img class="light-section-photo" src="{{ asset('images/backgrounds/digital-services-daylight.webp') }}" alt="" width="1774" height="887" loading="lazy" decoding="async">
      <div class="section-heading heading-with-link">
        <h3 id="software-services-title">Software &amp; Digital Services</h3>
        <a href="tel:+919558488409" class="text-link">Talk to us <x-landing-icon name="phone" /></a>
      </div>
      <div class="software-service-list">
        @foreach($services as [$icon, $title, $description, $items])
          <details class="software-service" name="software-services" id="service-{{ $loop->iteration }}" tabindex="-1">
            <summary>
              <h4>
                <span class="icon-tile"><x-landing-icon :name="$icon" /></span>
                <span>{{ $title }}</span>
                <x-landing-icon class="software-chevron" name="chevron-right" />
              </h4>
            </summary>
            <div class="software-service-body">
              <p>{{ $description }}</p>
              <ul class="check-list">
                @foreach($items as $item)
                  <li><x-landing-icon name="check" />{{ $item }}</li>
                @endforeach
              </ul>
              <a href="{{ route('contact', ['service' => $title]) }}#contact-form" class="text-link service-inquiry" data-service-interest="{{ $title }}" aria-label="Get started with {{ $title }}">
                Get Started <x-landing-icon name="arrow-right" />
              </a>
            </div>
          </details>
        @endforeach
      </div>
    </section>
  </div>
</section>
