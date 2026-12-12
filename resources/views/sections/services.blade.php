@php
  $total = sprintf('%02d', count($services));
@endphp

<section class="band band-muted" id="services" aria-labelledby="services-title">
  <div class="shell">
    <div class="section-heading service-heading">
      <h2 id="services-title">Our Premium Services</h2>
      <div class="service-controls" role="group" aria-label="Service navigation">
        <button class="icon-button" type="button" data-service-step="-1" aria-label="Previous service"><x-landing-icon name="chevron-left" /></button>
        <output class="service-count" aria-label="Selected service number"><strong data-service-count>02</strong> / {{ $total }}</output>
        <button class="icon-button" type="button" data-service-step="1" aria-label="Next service"><x-landing-icon name="chevron-right" /></button>
      </div>
    </div>

    <div class="service-tabs" role="tablist" aria-label="Our services">
      @foreach($services as $index => [$icon, $title])
        <button class="service-tab" type="button" role="tab" id="service-{{ $index + 1 }}" aria-controls="service-panel-{{ $index + 1 }}" aria-selected="{{ $index === 1 ? 'true' : 'false' }}" tabindex="{{ $index === 1 ? 0 : -1 }}">
          <span class="icon-tile"><x-landing-icon :name="$icon" /></span>
          <span>
            <span class="tab-index">{{ sprintf('%02d', $index + 1) }}/{{ $total }}</span>
            <span class="tab-title">{{ $title }}</span>
          </span>
        </button>
      @endforeach
    </div>

    @foreach($services as $index => [$icon, $title, $description, $items, $previewTitle, $previewSteps])
      <div class="service-panel" id="service-panel-{{ $index + 1 }}" role="tabpanel" aria-labelledby="service-{{ $index + 1 }}" tabindex="0" @if($index !== 1) hidden @endif>
        <div class="service-copy">
          <span class="icon-tile"><x-landing-icon :name="$icon" /></span>
          <h3>{{ $title }}</h3>
          <p>{{ $description }}</p>
          <h4>What's Included</h4>
          <ul class="check-list service-list">
            @foreach($items as $item)
              <li><x-landing-icon name="check" />{{ $item }}</li>
            @endforeach
          </ul>
          <div class="actions">
            <a href="#contact-form" class="button button-primary" data-service-interest="{{ $title }}">Get Started <x-landing-icon name="arrow-right" /></a>
            <a href="tel:+919558488409" class="button button-outline">Talk to us</a>
          </div>
        </div>
        <div class="preview-surface service-preview">
          <figure class="mock-window">
            <figcaption class="mock-toolbar">
              <span class="window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
              <span>{{ $previewTitle }}</span>
              <span class="mock-label">Preview</span>
            </figcaption>
            <div class="preview-body">
              <div class="preview-sidebar" aria-hidden="true">
                <x-landing-icon name="window" />
                <x-landing-icon name="layers" />
                <x-landing-icon name="chart" />
              </div>
              <div class="preview-main">
                <div class="preview-cover">
                  <strong>{{ $previewTitle }}</strong>
                  <x-landing-icon :name="$icon" />
                </div>
                <ul class="preview-modules">
                  @foreach($previewSteps as $step)
                    <li><x-landing-icon :name="['layers', 'workflow', 'chart'][$loop->index]" /><span>{{ $step }}</span></li>
                  @endforeach
                </ul>
              </div>
            </div>
          </figure>
        </div>
      </div>
    @endforeach
  </div>
</section>
