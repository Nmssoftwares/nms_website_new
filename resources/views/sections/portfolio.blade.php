<section class="band band-muted" id="portfolio" aria-labelledby="portfolio-title">
  <div class="shell">
    @php
      $cards = $projects->map(fn ($project) => [
        'title' => $project->title,
        'type' => $project->type,
        'category' => $project->category,
        'description' => $project->description,
        'technologies' => $project->techStackList(),
        'image' => $project->cardImageUrl(),
        'website' => $project->website_url,
        'gallery' => rtrim($project->website_url ?? '', '/') === 'https://offnexa.com' ? [
          [asset('images/portfolio/offnexa-mobile.webp'), 'Offnexa public website on mobile'],
          [asset('images/portfolio/offnexa-modules.webp'), 'Offnexa public module overview on mobile'],
        ] : [],
      ])->concat([
        [
          'title' => 'UFACTORY xArm 6 Integration',
          'type' => 'hardware',
          'category' => 'Robotics',
          'description' => 'Hands-on experience with the UFACTORY xArm 6. We offer application programming, peripheral and tooling integration, and troubleshooting during bench tests.',
          'technologies' => ['xArm 6', 'Robot Programming', 'Peripheral Integration'],
          'image' => asset('images/ufactory-xarm-6.webp'),
          'imageSize' => [960, 540],
          'imageAlt' => 'UFACTORY xArm 6 articulated robotic arm with a vacuum gripper',
          'imageCredit' => 'Product image by UFACTORY',
          'imageSource' => 'https://www.ufactory.cc/en-us/applications/assembly',
          'interest' => 'Motor Control, Industrial Sensors & Robotics',
        ],
        [
          'title' => 'Embedded LCD Programming',
          'type' => 'hardware',
          'category' => 'Display Firmware',
          'description' => 'We bring up compact LCD and TFT modules and program startup screens, status views, and diagnostics. The gallery pairs real 1.28-inch, 1.8-inch, and 2.8-inch module photos with different display demos.',
          'technologies' => ['Compact LCD / TFT', 'Display Bring-Up', 'Embedded Firmware'],
          'lcdDemo' => true,
          'interest' => 'Embedded Firmware & Hardware Engineering',
        ],
      ]);
      $typesInUse = $cards->pluck('type')->unique();
    @endphp

    <div class="section-heading heading-with-link">
      <div>
        <h2 id="portfolio-title">Selected Work</h2>
        <p class="section-lead">Published software projects and hands-on embedded engineering capabilities.</p>
      </div>
      <div class="portfolio-tools">
        @if($typesInUse->count() > 1)
          <div class="portfolio-filters" role="group" aria-label="Filter selected work" data-project-filters hidden>
            <button type="button" class="button button-outline" data-project-filter="all" aria-pressed="true">All work</button>
            @foreach(\App\Models\Project::TYPES as $value => $label)
              @if($typesInUse->contains($value))
                <button type="button" class="button button-outline" data-project-filter="{{ $value }}" aria-pressed="false">{{ $label }}</button>
              @endif
            @endforeach
          </div>
        @endif
        <div class="portfolio-controls" role="group" aria-label="Portfolio carousel" data-project-controls hidden>
          <button type="button" class="icon-button" data-project-step="-1" aria-label="Previous projects" aria-controls="portfolio-track"><x-landing-icon name="chevron-left" /></button>
          <button type="button" class="icon-button" data-project-motion aria-label="Pause project scrolling" aria-controls="portfolio-track">
            <x-landing-icon name="pause" class="project-pause-icon" />
            <x-landing-icon name="play" class="project-play-icon" />
          </button>
          <button type="button" class="icon-button" data-project-step="1" aria-label="Next projects" aria-controls="portfolio-track"><x-landing-icon name="chevron-right" /></button>
        </div>
      </div>
    </div>

    <div class="project-track" id="portfolio-track" role="region" aria-label="Project cards. Scroll horizontally to browse." tabindex="0">
      @foreach($cards as $card)
        <article class="content-card project-card" data-project-type="{{ $card['type'] }}">
          @if(!empty($card['lcdDemo']))
            @include('sections.portfolio-lcd')
          @elseif(!empty($card['gallery']) && $card['image'])
            <div class="project-gallery" data-project-gallery>
              <figure class="project-media" data-gallery-slide>
                <img src="{{ $card['image'] }}" alt="Offnexa office management illustration" width="800" height="450" loading="lazy" decoding="async">
              </figure>
              @foreach($card['gallery'] as [$image, $caption])
                <figure class="project-media project-media-mobile" data-gallery-slide hidden>
                  <img src="{{ $image }}" alt="{{ $caption }}" width="390" height="700" loading="lazy" decoding="async">
                  <figcaption>{{ $caption }}</figcaption>
                </figure>
              @endforeach
              @include('sections.portfolio-gallery-controls', ['galleryName' => 'Offnexa', 'slideCount' => count($card['gallery']) + 1])
            </div>
          @elseif($card['image'])
            @php([$width, $height] = $card['imageSize'] ?? [800, 450])
            <figure class="project-media">
              <img src="{{ $card['image'] }}" alt="{{ $card['imageAlt'] ?? '' }}" width="{{ $width }}" height="{{ $height }}" loading="lazy" decoding="async">
              @isset($card['imageCredit'])
                <figcaption>
                  @isset($card['imageSource'])
                    <a href="{{ $card['imageSource'] }}" target="_blank" rel="noopener">{{ $card['imageCredit'] }}</a>
                  @else
                    {{ $card['imageCredit'] }}
                  @endisset
                </figcaption>
              @endisset
            </figure>
          @endif
          <div class="project-body">
            <p class="eyebrow">{{ \App\Models\Project::TYPES[$card['type']] ?? 'Software' }} @if($card['category']) &middot; {{ $card['category'] }} @endif</p>
            <h3>{{ $card['title'] }}</h3>
            @if($card['description'])
              <p>{{ $card['description'] }}</p>
            @endif
            @if($card['technologies'])
              <ul class="project-stack" aria-label="Technologies">
                @foreach($card['technologies'] as $technology)
                  <li>{{ $technology }}</li>
                @endforeach
              </ul>
            @endif
            <div class="project-links">
              @if(!empty($card['website']))
                <a href="{{ $card['website'] }}" class="text-link" target="_blank" rel="noopener" aria-label="Visit {{ $card['title'] }} website">Visit website <x-landing-icon name="arrow-up-right" /></a>
              @endif
              <a href="#contact-form" class="text-link" @isset($card['interest']) data-service-interest="{{ $card['interest'] }}" @endisset aria-label="Discuss {{ $card['title'] }}">Discuss a project <x-landing-icon name="arrow-right" /></a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
